
@extends('layout')

@section('content')

<h2 class="text-2xl font-bold mb-4">Task 2 - Sorting Array</h2>

<div class="mb-4">
    <strong>Array:</strong> [9,3,7,8,2,6,1,4,10,2,2,3]
</div>

<form method="POST" action="/task2">
    @csrf

    <button class="bg-green-500 text-white px-4 py-2 rounded-lg">
        Sort Array
    </button>
</form>

@if(session('result'))
    <div class="mt-4 p-4 bg-blue-100 rounded-lg">
        <strong>Sorted Result:</strong> {{ session('result') }}
    </div>
@endif

@endsection