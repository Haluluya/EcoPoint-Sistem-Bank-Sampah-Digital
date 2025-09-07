@extends('layouts.app')

@section('title', 'Debug Check')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-4">Debug Check</h1>
        
        <div class="space-y-4">
            <div class="p-4 bg-green-50 rounded-lg">
                <h3 class="font-bold text-green-800">Layout Test</h3>
                <p class="text-green-700">This page is successfully rendered with the updated layout.</p>
            </div>
            
            <div class="p-4 bg-blue-50 rounded-lg">
                <h3 class="font-bold text-blue-800">PHP Version</h3>
                <p class="text-blue-700">PHP Version: {{ phpversion() }}</p>
            </div>
            
            <div class="p-4 bg-yellow-50 rounded-lg">
                <h3 class="font-bold text-yellow-800">Laravel Version</h3>
                <p class="text-yellow-700">Laravel: {{ app()->version() }}</p>
            </div>
            
            @auth
            <div class="p-4 bg-purple-50 rounded-lg">
                <h3 class="font-bold text-purple-800">User Info</h3>
                <p class="text-purple-700">Name: {{ auth()->user()->name }}</p>
                <p class="text-purple-700">Role: {{ auth()->user()->role }}</p>
                <p class="text-purple-700">Points: {{ auth()->user()->points_balance }}</p>
            </div>
            @endauth
            
            <div class="p-4 bg-gray-50 rounded-lg">
                <h3 class="font-bold text-gray-800">Current Time</h3>
                <p class="text-gray-700">{{ now()->format('Y-m-d H:i:s') }}</p>
            </div>
            
            <div class="p-4 bg-red-50 rounded-lg">
                <h3 class="font-bold text-red-800">Test URLs</h3>
                <div class="space-y-2">
                    <a href="{{ route('dashboard') }}" class="block text-red-700 hover:underline">Dashboard</a>
                    @auth
                    <a href="{{ route('transactions.index') }}" class="block text-red-700 hover:underline">Transactions</a>
                    <a href="{{ route('waste-banks.index') }}" class="block text-red-700 hover:underline">Waste Banks</a>
                    <a href="{{ route('rewards.index') }}" class="block text-red-700 hover:underline">Rewards</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
