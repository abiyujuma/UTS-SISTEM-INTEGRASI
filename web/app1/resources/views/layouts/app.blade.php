<!DOCTYPE html>
<html>
    <style>

body{
    background:#f4f6f9;
}

.sidebar{
    width:250px;
    min-height:100vh;
    background:#1f2937;
}

.sidebar h2{
    color:white;
    font-weight:bold;
}

.sidebar a{
    color:#d1d5db;
    text-decoration:none;
    display:block;
    padding:12px 15px;
    border-radius:10px;
    margin-bottom:5px;
}

.sidebar a:hover{
    background:#374151;
    color:white;
}

.sidebar a.active{
    background:#2563eb;
    color:white;
}

.content{
    flex:1;
}

.topbar{
    background:white;
    padding:15px 20px;
    border-radius:15px;
    margin-bottom:20px;
    box-shadow:0 2px 10px rgba(0,0,0,.08);
}

.card-dashboard{
    border:none;
    border-radius:20px;
    box-shadow:0 4px 15px rgba(0,0,0,.08);
}

.card-dashboard h2{
    font-weight:bold;
}

.table-modern{
    background:white;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 2px 10px rgba(0,0,0,.08);
}

</style>

<head>
    <title>Inventory System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>

<div class="d-flex">

    <div class="sidebar p-3">

        <h2>Inventory</h2>

        <hr class="text-secondary">

        <a class="nav-link text-white" href="/">
                Dashboard
            </a>

            <a class="nav-link text-white" href="/products">
                Barang
            </a>

            <a class="nav-link text-white" href="/categories">
            Kategori
            </a>

            <a class="nav-link text-white" href="/stock-in">
            Barang Masuk
            </a>

            <a class="nav-link text-white" href="/stock-out">
            Barang Keluar
            </a>

            <a class="nav-link text-white" href="/reports">
            Laporan
            </a>

    </div>

    <div class="content p-4">

        <div class="topbar">

            <div class="d-flex justify-content-between">

                <h4>Inventory Management System</h4>

                <span>
                    Admin
                </span>

            </div>

        </div>

        @yield('content')

    </div>

</div>

</body>
</html>