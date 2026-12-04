@extends('layouts.app')

@section('title', 'Add Address')

@section('content')
<div class="max-w-md mx-auto bg-white rounded shadow p-6">
    <h1 class="text-xl font-bold mb-4">Add address</h1>
    <form method="POST" action="{{ route('addresses.store') }}" class="space-y-4">
        @csrf
        @include('users::addresses._fields')
        <button class="w-full bg-gray-900 text-white rounded py-2">Save address</button>
    </form>
</div>
@endsection