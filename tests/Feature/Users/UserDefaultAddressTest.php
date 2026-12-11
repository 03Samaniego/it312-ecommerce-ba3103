<?php

namespace Tests\Feature\Users;

use App\Contracts\UserServiceInterface;
use App\Models\User;
use App\Modules\Users\Models\Address;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserDefaultAddressTest extends TestCase
{
    use RefreshDatabase;

    private function makeAddress(User $user, string $street, bool $isDefault = false): Address
    {
        return Address::create([
            'user_id' => $user->id,
            'recipient' => 'Test Recipient',
            'phone' => '09123456789',
            'street' => $street,
            'city' => 'Batangas City',
            'province' => 'Batangas',
            'is_default' => $isDefault,
        ]);
    }

    public function test_returns_null_when_user_has_no_addresses(): void
    {
        $user = User::factory()->create();

        $result = app(UserServiceInterface::class)->getDefaultAddress($user->id);

        $this->assertNull($result);
    }

    public function test_returns_newest_address_when_none_is_default(): void
    {
        $user = User::factory()->create();
        $this->makeAddress($user, 'First St');
        $this->makeAddress($user, 'Second St');

        $result = app(UserServiceInterface::class)->getDefaultAddress($user->id);

        $this->assertSame('Second St', $result->street);
    }

    public function test_returns_default_address_even_when_it_is_not_the_newest(): void
    {
        $user = User::factory()->create();
        $this->makeAddress($user, 'First St', true);
        $this->makeAddress($user, 'Second St');

        $result = app(UserServiceInterface::class)->getDefaultAddress($user->id);

        $this->assertSame('First St', $result->street);
    }

    public function test_does_not_return_another_users_address(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $this->makeAddress($other, 'Other St', true);

        $result = app(UserServiceInterface::class)->getDefaultAddress($user->id);

        $this->assertNull($result);
    }
}