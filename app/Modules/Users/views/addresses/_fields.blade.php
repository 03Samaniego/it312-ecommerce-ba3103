@php
    $fields = [
        'recipient'   => 'Recipient name',
        'phone'       => 'Phone',
        'street'      => 'Street',
        'barangay'    => 'Barangay (optional)',
        'city'        => 'City',
        'province'    => 'Province',
        'region'      => 'Region (optional)',
        'postal_code' => 'Postal code (optional)',
    ];
@endphp

@foreach ($fields as $name => $label)
    <div>
        <label class="block text-sm mb-1">{{ $label }}</label>
        <input name="{{ $name }}" value="{{ old($name, $address->$name) }}" class="w-full border rounded px-3 py-2">
    </div>
@endforeach

<label class="flex items-center gap-2 text-sm">
    <input type="checkbox" name="is_default" value="1" @checked(old('is_default', $address->is_default))>
    Set as default address
</label>