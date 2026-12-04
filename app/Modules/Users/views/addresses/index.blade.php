@extends('layouts.app')

@section('title', 'My Addresses')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-bold">My Addresses</h1>
        <a href="{{ route('addresses.create') }}" class="bg-gray-900 text-white rounded px-4 py-2 text-sm">Add address</a>
    </div>

    @forelse ($addresses as $address)
        <div class="bg-white rounded shadow p-4 mb-3">
            <p class="font-semibold">
                {{ $address->recipient }} · {{ $address->phone }}
                @if ($address->is_default)
                    <span class="ml-2 text-xs bg-green-100 text-green-800 rounded px-2 py-0.5">Default</span>
                @endif
            </p>
            <p class="text-sm text-gray-600">{{ $address->fullAddress() }}</p>

            <div class="mt-2 flex gap-3 text-sm">
                <a href="{{ route('addresses.edit', $address) }}" class="underline">Edit</a>

                <form method="POST" action="{{ route('addresses.destroy', $address) }}"
                      onsubmit="return confirm('Delete this address?')">
                    @csrf
                    @method('DELETE')
                    <button class="underline text-red-600">Delete</button>
                </form>
            </div>
        </div>
    @empty
        <p class="text-gray-500">You have no saved addresses yet.</p>
    @endforelse
</div>
@endsection