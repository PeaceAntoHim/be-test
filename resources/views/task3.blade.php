@extends('layout')

@section('content')

<h2 class="text-2xl font-bold mb-4">Task 3 - Pricing Calculator</h2>

<form method="POST" action="/task3" class="space-y-4">
    @csrf

    <!-- TYPE -->
    <div>
        <label class="block mb-1">Tipe Barang</label>
        <select name="type" class="w-full border p-2 rounded-lg">
            <option value="A">A - Rp 99.900</option>
            <option value="B">B - Rp 49.900</option>
        </select>
    </div>

    <!-- QTY -->
    <div>
        <label class="block mb-1">Jumlah</label>
        <input type="number" name="qty" class="w-full border p-2 rounded-lg">
    </div>

    <!-- DAY -->
    <div>
        <label class="block mb-1">Hari</label>
        <select name="day" class="w-full border p-2 rounded-lg">
            <option>Monday</option>
            <option>Tuesday</option>
            <option>Wednesday</option>
            <option>Thursday</option>
            <option>Friday</option>
            <option>Saturday</option>
            <option>Sunday</option>
        </select>
    </div>

    <button class="bg-purple-500 text-white px-4 py-2 rounded-lg">
        Hitung Harga
    </button>
</form>

@if ($errors->any())
    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
        <ul>
            @foreach ($errors->all() as $error)
                <li>• {{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if(session('result'))
<div class="mt-6 p-4 bg-green-100 rounded-lg">
    <div>Total: Rp {{ number_format(session('result.total'), 0, ',', '.') }}</div>
    <div>Discount: {{ session('result.discount') * 100 }}%</div>
    <div class="font-bold">
        Final: Rp {{ number_format(session('result.final'), 0, ',', '.') }}
    </div>
</div>
@endif

@endsection