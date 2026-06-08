@extends('layouts.app')

@section('content')

<h2 class="mb-4">
    Dashboard
</h2>

<div class="row">

    <div class="col-md-3">

        <div class="card card-dashboard">

            <div class="card-body">

                <h6>Total Barang</h6>

                <h2>
                    {{ $products }}
                </h2>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card card-dashboard">

            <div class="card-body">

                <h6>Total Kategori</h6>

                <h2>
                    {{ $categories }}
                </h2>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card card-dashboard">

            <div class="card-body">

                <h6>Barang Masuk</h6>

                <h2>
                    150
                </h2>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card card-dashboard">

            <div class="card-body">

                <h6>Barang Keluar</h6>

                <h2>
                    80
                </h2>

            </div>

        </div>

    </div>

</div>

<div class="card shadow mt-4">
    <div class="card-header">
        Statistik Inventory
    </div>

    <div class="card-body">
        <canvas id="inventoryChart"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('inventoryChart');

new Chart(ctx,{
    type:'bar',
    data:{
        labels:['Barang','Kategori','Masuk','Keluar'],
        datasets:[{
            label:'Data Inventory',
            data:[120,15,230,100]
        }]
    }
});
</script>

@endsection