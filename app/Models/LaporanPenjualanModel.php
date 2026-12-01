<?php namespace App\Models;
use CodeIgniter\Model;

class LaporanpenjualanModel extends Model {
    protected $table = 'penjualan_laptop';

    // 1. Mengambil data relasi 3 tabel dengan filter merk
    public function getLaporanpenjualan($merk = null) {
        $builder = $this->db->table('penjualan_laptop');
        $builder->select('penjualan_laptop.*, pelanggan.nama_pelanggan, pelanggan.no_hp, pelanggan.alamat,
                          laptop.kode_laptop, laptop.nama_laptop, laptop.merk, laptop.processor, laptop.harga');

        // JOIN 3 Tabel
        $builder->join('pelanggan', 'pelanggan.id_pelanggan = penjualan_laptop.id_pelanggan');
        $builder->join('laptop', 'laptop.id_laptop = penjualan_laptop.id_laptop');

        // Filter Hanya Berdasarkan Merk
        if (!empty($merk)) {
            $builder->where('laptop.merk', $merk);
        }

        $builder->orderBy('penjualan_laptop.tgl_penjualan', 'DESC');
        return $builder->get()->getResultArray();
    }

    // 2. Mengambil daftar merk unik untuk opsi dropdown filter di view
    public function getDaftarMerk() {
        return $this->db->table('laptop')->select('merk')->distinct()->orderBy('merk', 'ASC')->get()->getResultArray();
    }
}