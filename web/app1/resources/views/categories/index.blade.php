@extends('layouts.app')

@section('content')

<h2>Jumlah Data: {{ $categories->count() }}</h2>

<h2>Data Kategori</h2>

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Nama</th>
    </tr>

    @foreach($categories as $category)
    <tr>
        <td>{{ $category->id }}</td>
        <td>{{ $category->name }}</td>
    </tr>
    @endforeach

</table>

<a href="/categories/create" class="btn btn-success">
    Tambah Kategori
</a>

@endsection