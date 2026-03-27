<!-- resources/views/task1.blade.php -->

@extends('layout')

@section('content')

<h2 class="text-2xl font-bold mb-4">Task 1 - String Compression</h2>

<form method="POST" action="/task1" class="space-y-4">
    @csrf

    <input 
        name="input" 
        placeholder="Masukkan string (contoh: aaabbccc)"
        class="w-full border p-3 rounded-lg"
    >

    <button class="bg-blue-500 text-white px-4 py-2 rounded-lg">
        Process
    </button>
</form>

@if(session('result'))
    <div class="mt-4 p-4 bg-green-100 rounded-lg">
        <strong>Result:</strong> {{ session('result') }}
    </div>
@endif

@endsection