<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>Edit Barang</h2>

    <?php foreach($barang as $brg){ ?>

    <form action="<?php echo site_url('barang/update'); ?>" method="post">

        <input type="hidden" name="id_barang" value="<?php echo $brg->id_barang; ?>">

        <div class="mb-3">
            <label class="form-label">Nama Barang</label>
            <input type="text"
                   name="nama_barang"
                   class="form-control"
                   value="<?php echo $brg->nama_barang; ?>"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Stok</label>
            <input type="number"
                   name="stok"
                   class="form-control"
                   value="<?php echo $brg->stok; ?>"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number"
                   name="harga"
                   class="form-control"
                   value="<?php echo $brg->harga; ?>"
                   required>
        </div>

        <button type="submit" class="btn btn-primary">
            Update
        </button>

        <a href="<?php echo site_url('barang/data_barang'); ?>" class="btn btn-secondary">
            Batal
        </a>

    </form>

    <?php } ?>

</div>

</body>
</html>