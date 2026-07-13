<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Barang extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Barang_model');
        $this->load->helper('url');
    }

    public function index()
    {
        $data['jumlah_barang'] = $this->Barang_model->jumlah_barang();
        $this->load->view('dashboard', $data);
    }

    public function data_barang()
    {
        $data['barang'] = $this->Barang_model->tampil_data()->result();
        $this->load->view('data_barang', $data);
    }

    public function tambah_barang()
    {
        $this->load->view('tambah_barang');
    }

    public function tambah_aksi()
    {
        $nama_barang = $_POST['nama_barang'];
        $stok = $_POST['stok'];
        $harga = $_POST['harga'];

        $koneksi = mysqli_connect("localhost", "root", "", "manajemen_barang");

        $query = "INSERT INTO barang (nama_barang, stok, harga)
                  VALUES ('$nama_barang', '$stok', '$harga')";

        mysqli_query($koneksi, $query);

        echo "
        <script>
            alert('Data berhasil disimpan');
            window.location.href='http://localhost/manajemen_barang/index.php/barang/data_barang';
        </script>
        ";
    }

    public function edit($id)
    {
        $where = array('id_barang' => $id);
        $data['barang'] = $this->Barang_model->edit_data($where, 'barang')->result();

        $this->load->view('edit_barang', $data);
    }

    public function update()
    {
        $id = $this->input->post('id_barang');
        $nama_barang = $this->input->post('nama_barang');
        $stok = $this->input->post('stok');
        $harga = $this->input->post('harga');

        $data = array(
            'nama_barang' => $nama_barang,
            'stok' => $stok,
            'harga' => $harga
        );

        $where = array(
            'id_barang' => $id
        );

        $this->Barang_model->update_data($where, $data, 'barang');

        redirect('barang/data_barang');
    }

    public function hapus($id)
    {
        $where = array(
            'id_barang' => $id
        );

        $this->Barang_model->hapus_data($where, 'barang');

        redirect('barang/data_barang');
    }
}