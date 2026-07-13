<!DOCTYPE html>
<html>
<head>
    <title>Data Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h1>Data Barang</h1>

    <a href="<?php echo site_url('barang/tambah_barang'); ?>" class="btn btn-success mb-3">
        Tambah Barang
    </a>

    <table class="table table-bordered">
        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Stok</th>
            <th>Harga</th>
        </tr>

        <?php
        $no = 1;
        foreach($barang as $brg) :
        ?>

        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $brg->nama_barang; ?></td>
            <td><?php echo $brg->stok; ?></td>
            <td><?php echo $brg->harga; ?></td>
             <td>
            <a href="<?php echo site_url('barang/edit/'.$brg->id_barang); ?>" class="btn btn-warning btn-sm">
                Edit
            </a>

            <a href="<?php echo site_url('barang/hapus/'.$brg->id_barang); ?>"
               class="btn btn-danger btn-sm"
               onclick="return confirm('Yakin ingin menghapus data ini?')">
                Hapus
            </a>
        </td>
        </tr>

        <?php endforeach; ?>

    </table>

</div>

</body>
</html>
