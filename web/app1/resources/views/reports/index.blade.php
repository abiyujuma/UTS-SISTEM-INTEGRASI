@extends('layouts.app')

@section('content')

<h2>Laporan Inventory</h2>

<div class="row">

<div class="col-md-3">

<div class="card shadow">

<div class="card-body">

<h5>Total Barang</h5>

<h2>{{ $products }}</h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card shadow">

<div class="card-body">

<h5>Kategori</h5>

<h2>{{ $categories }}</h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card shadow">

<div class="card-body">

<h5>Barang Masuk</h5>

<h2>{{ $stockins }}</h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card shadow">

<div class="card-body">

<h5>Barang Keluar</h5>

<h2>{{ $stockouts }}</h2>

</div>

</div>

</div>

</div>

@endsection