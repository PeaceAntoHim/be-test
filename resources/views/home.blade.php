@extends('layout')

@section('content')

<h1 class="text-3xl font-bold mb-6">Welcome to the Backend Test</h1>

<div class="space-y-3">
    <a href="/task1" class="block bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition">Task 1 String Compression</a>
    <a href="/task2" class="block bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition">Task 2 Sorting array</a>
    <a href="/task3" class="block bg-purple-500 text-white px-4 py-2 rounded-lg hover:bg-purple-600 transition">Task 3 Pricing Calculator</a>
</div>

@endsection