@extends('layouts.app')

@section('content')

<h2>Barang Keluar</h2>

<form action="/stock-out" method="POST">

    @csrf

    <div class="mb-3">
        <label>Barang</label>

        <select name="product_id" class="form-control">

            @foreach($products as $product)
                <option value="{{ $product->id }}">
                    {{ $product->name }}
                </option>
            @endforeach

        </select>
    </div>

    <div class="mb-3">
        <label>Jumlah</label>

        <input
            type="number"
            name="qty"
            class="form-control">
    </div>

    <button class="btn btn-danger">
        Simpan
    </button>

</form>

@endsection