<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="card">
        <div class="card-body">
            <h1>Dashboard</h1>
            <h3>Total Barang : <?php echo $jumlah_barang; ?></h3>

            <a href="<?php echo site_url('barang/data_barang'); ?>" class="btn btn-primary">
                Lihat Data Barang
            </a>
        </div>
    </div>
</div>

</body>
</html>
