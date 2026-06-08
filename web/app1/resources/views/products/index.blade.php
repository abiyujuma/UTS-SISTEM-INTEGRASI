@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">

    <h2>Data Barang</h2>

    <a href="/products/create" class="btn btn-primary">
    Tambah Barang
    </a>

</div>

<div class="card table-modern">

    <div class="card-header bg-primary text-white">
        Data Barang
    </div>

    <div class="card-body">

        <table class="table table-hover">

            <thead>
                <tr>
                    <th>Nama Barang</th>
                    <th>Stock</th>
                    <th>Harga</th>
                </tr>
            </thead>

            <tbody>

                @foreach($products as $product)

                <tr>
                    <td>{{ $product['name'] }}</td>
                    <td>{{ $product['stock'] }}</td>
                    <td>{{ $product['price'] }}</td>
                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection