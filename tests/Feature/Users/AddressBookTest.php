<?php

namespace Tests\Feature\Users;

use App\Models\User;
use App\Modules\Users\Models\Address;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AddressBookTest extends TestCase
{
    use RefreshDatabase;

    private function validData(array $overrides = []): array
    {
        return array_merge([
            'recipient' => 'Juan Dela Cruz',
            'phone' => '09123456789',
            'street' => '123 Rizal St',
            'city' => 'Batangas City',
            'province' => 'Batangas',
        ], $overrides);
    }

    private function makeAddress(User $user, string $street, bool $isDefault = false): Address
    {
        return Address::create($this->validData([
            'user_id' => $user->id,
            'street' => $street,
            'is_default' => $isDefault,
        ]));
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('addresses.index'))->assertRedirect(route('login'));
    }

    public function test_user_sees_only_their_own_addresses(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $this->makeAddress($user, 'Mine St');
        $this->makeAddress($other, 'Other St');

        $this->actingAs($user)->get(route('addresses.index'))
            ->assertOk()
            ->assertSee('Mine St')
            ->assertDontSee('Other St');
    }

    public function test_user_can_add_an_address(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('addresses.store'), $this->validData())
            ->assertRedirect(route('addresses.index'));

        $this->assertDatabaseHas('addresses', ['user_id' => $user->id, 'street' => '123 Rizal St']);
    }

    public function test_first_address_becomes_default(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('addresses.store'), $this->validData());

        $this->assertTrue($user->addresses()->first()->is_default);
    }

    public function test_required_fields_are_validated(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('addresses.store'), [])
            ->assertSessionHasErrors(['recipient', 'phone', 'street', 'city', 'province']);
    }

    public function test_setting_a_new_default_unsets_the_old_one(): void
    {
        $user = User::factory()->create();
        $old = $this->makeAddress($user, 'Old St', true);

        $this->actingAs($user)->post(route('addresses.store'), $this->validData([
            'street' => 'New St',
            'is_default' => '1',
        ]));

        $this->assertFalse($old->fresh()->is_default);
        $this->assertTrue($user->addresses()->where('street', 'New St')->first()->is_default);
    }

    public function test_user_can_update_their_address(): void
    {
        $user = User::factory()->create();
        $address = $this->makeAddress($user, 'Old St', true);

        $this->actingAs($user)->put(route('addresses.update', $address), $this->validData(['street' => 'Updated St']))
            ->assertRedirect(route('addresses.index'));

        $this->assertDatabaseHas('addresses', ['id' => $address->id, 'street' => 'Updated St']);
    }

    public function test_user_cannot_touch_another_users_address(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $theirs = $this->makeAddress($other, 'Other St', true);

        $this->actingAs($user)->get(route('addresses.edit', $theirs))->assertNotFound();
        $this->actingAs($user)->put(route('addresses.update', $theirs), $this->validData())->assertNotFound();
        $this->actingAs($user)->delete(route('addresses.destroy', $theirs))->assertNotFound();

        $this->assertDatabaseHas('addresses', ['id' => $theirs->id, 'street' => 'Other St']);
    }

    public function test_deleting_the_default_promotes_another_address(): void
    {
        $user = User::factory()->create();
        $default = $this->makeAddress($user, 'Default St', true);
        $other = $this->makeAddress($user, 'Other St');

        $this->actingAs($user)->delete(route('addresses.destroy', $default));

        $this->assertDatabaseMissing('addresses', ['id' => $default->id]);
        $this->assertTrue($other->fresh()->is_default);
    }
}