<?php

namespace App\Modules\Users\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Users\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AddressController extends Controller
{
    public function index(Request $request)
    {
        $addresses = $request->user()->addresses()->latest('id')->get();

        return view('users::addresses.index', compact('addresses'));
    }

    public function create()
    {
        return view('users::addresses.create', ['address' => new Address()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $user = $request->user();

        $makeDefault = $request->boolean('is_default') || ! $user->addresses()->exists();

        DB::transaction(function () use ($user, $data, $makeDefault) {
            if ($makeDefault) {
                $user->addresses()->update(['is_default' => false]);
            }

            $user->addresses()->create($data + ['is_default' => $makeDefault]);
        });

        return redirect()->route('addresses.index')->with('success', 'Address added.');
    }

        public function edit(Request $request, Address $address)
    {
        $this->ownOrFail($request, $address);

        return view('users::addresses.edit', compact('address'));
    }

    public function update(Request $request, Address $address)
    {
        $this->ownOrFail($request, $address);

        $data = $request->validate($this->rules());
        $makeDefault = $request->boolean('is_default') || $address->is_default;

        DB::transaction(function () use ($request, $address, $data, $makeDefault) {
            if ($makeDefault) {
                $request->user()->addresses()->update(['is_default' => false]);
            }

            $address->update($data + ['is_default' => $makeDefault]);
        });

        return redirect()->route('addresses.index')->with('success', 'Address updated.');
    }

    public function destroy(Request $request, Address $address)
    {
        $this->ownOrFail($request, $address);

        $wasDefault = $address->is_default;
        $address->delete();

        if ($wasDefault) {
            $request->user()->addresses()->latest('id')->first()?->update(['is_default' => true]);
        }

        return redirect()->route('addresses.index')->with('success', 'Address deleted.');
    }

    private function ownOrFail(Request $request, Address $address): void
    {
        abort_unless($address->user_id === $request->user()->id, 404);
    }

    private function rules(): array
    {
        return [
            'recipient'   => ['required', 'string', 'max:255'],
            'phone'       => ['required', 'string', 'max:20'],
            'street'      => ['required', 'string', 'max:255'],
            'barangay'    => ['nullable', 'string', 'max:255'],
            'city'        => ['required', 'string', 'max:255'],
            'province'    => ['required', 'string', 'max:255'],
            'region'      => ['nullable', 'string', 'max:255'],
            'postal_code' => ['nullable', 'string', 'max:10'],
        ];
    }
}