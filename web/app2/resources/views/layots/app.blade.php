<!DOCTYPE html>
<html>
<head>
    <title>Inventory System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>

<div class="d-flex">

    <div class="bg-dark text-white p-3 vh-100" style="width:250px">

        <h3>Inventory</h3>

        <hr>

        <ul class="nav flex-column">

            <li class="nav-item">
                <a class="nav-link text-white" href="#">
                    <i class="bi bi-speedometer2"></i>
                    Dashboard
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-white" href="#">
                    <i class="bi bi-box"></i>
                    Barang
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-white" href="#">
                    <i class="bi bi-truck"></i>
                    Supplier
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-white" href="#">
                    <i class="bi bi-arrow-down-circle"></i>
                    Barang Masuk
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-white" href="#">
                    <i class="bi bi-arrow-up-circle"></i>
                    Barang Keluar
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-white" href="#">
                    <i class="bi bi-file-earmark-bar-graph"></i>
                    Laporan
                </a>
            </li>

        </ul>

    </div>

    <div class="container-fluid p-4">

        @yield('content')

    </div>

</div>

</body>
</html>