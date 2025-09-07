@extends('layouts.app-simple')

@section('content')
<div class="max-w-4xl mx-auto px-4">
    <h1 class="text-2xl font-bold text-gray-900 mb-4">Test Page</h1>
    
    <div class="bg-white rounded-lg shadow p-6">
        <p class="text-gray-600">This is a test page to check if navigation works.</p>
        
        @auth
            <div class="mt-4">
                <p class="text-sm text-gray-500">Logged in as: {{ auth()->user()->name }}</p>
                <p class="text-sm text-gray-500">Role: {{ auth()->user()->role }}</p>
                
                <div class="mt-4 space-y-2">
                    <a href="{{ route('transactions.index') }}" class="inline-block bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                        Test Transactions Route
                    </a>
                    <a href="{{ route('dashboard') }}" class="inline-block bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 ml-2">
                        Test Dashboard Route  
                    </a>
                </div>
            </div>
        @else
            <div class="mt-4">
                <p class="text-gray-500">Not logged in.</p>
                <a href="{{ route('login') }}" class="inline-block bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                    Login
                </a>
            </div>
        @endauth
    </div>
</div>
@endsection
