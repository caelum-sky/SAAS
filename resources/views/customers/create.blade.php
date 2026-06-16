{{-- resources/views/customers/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Add Customer')
@section('page-title', 'Add Customer')

@section('content')
<form method="POST" action="{{ route('customers.store') }}" class="max-w-2xl space-y-6">
    @csrf
    @include('customers._form')
    <div class="flex justify-end gap-3">
        <a href="{{ route('customers.index') }}" class="px-5 py-2.5 text-sm border border-steel-200 rounded-lg hover:bg-steel-50">Cancel</a>
        <button type="submit" class="px-6 py-2.5 bg-brand-500 hover:bg-brand-600 text-white text-sm font-medium rounded-lg">Add Customer</button>
    </div>
</form>
@endsection
