@extends('layouts.app')

@section('content')

<h2>Tambah Barang</h2>

<form>

<div class="mb-3">
<label>Nama Barang</label>
<input type="text" class="form-control">
</div>

<div class="mb-3">
<label>Stock</label>
<input type="number" class="form-control">
</div>

<div class="mb-3">
<label>Harga</label>
<input type="number" class="form-control">
</div>

<button class="btn btn-primary">
Simpan
</button>

</form>

@endsection