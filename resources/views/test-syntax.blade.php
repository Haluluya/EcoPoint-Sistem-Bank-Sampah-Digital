@extends('layouts.app')

@section('title', 'Test Syntax')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-4">Test Layout</h1>
        <p class="text-gray-600">This is a test page to check if the layout works correctly.</p>
        
        @auth
            <div class="mt-4 p-4 bg-green-50 rounded-lg">
                <p class="text-green-800">User: {{ auth()->user()->name }}</p>
                <p class="text-green-800">Role: {{ auth()->user()->role }}</p>
                <p class="text-green-800">Points: {{ auth()->user()->points_balance }}</p>
            </div>
        @else
            <div class="mt-4 p-4 bg-blue-50 rounded-lg">
                <p class="text-blue-800">Not logged in</p>
            </div>
        @endauth
    </div>
</div>
@endsection
