@extends('layouts.app')

@section('content')

<h2>Barang Masuk</h2>

<form action="/stock-in" method="POST">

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

    <button class="btn btn-success">
        Simpan
    </button>

</form>

<hr>

<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Barang</th>
<th>Qty</th>
</tr>

@foreach($stockins as $item)

<tr>
<td>{{ $item->id }}</td>
<td>{{ $item->product->name }}</td>
<td>{{ $item->qty }}</td>
</tr>

@endforeach

</table>

@endsection