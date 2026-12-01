<?php namespace App\Models;
use CodeIgniter\Model;

class LaporanPenjualanModel extends Model {
    protected $table = 'penjualan';

    // 1. Mengambil data relasi 3 tabel dengan filter merk
    public function getLaporanPenjualan($merk = null) {
        $builder = $this->db->table('penjualan');
        $builder->select('penjualan.*, pelanggan.nama_pelanggan, pelanggan.no_hp, pelanggan.alamat,
                          motor.kode_motor, motor.nama_motor, motor.merk, motor.tipe, motor.harga');

        // JOIN 3 Tabel
        $builder->join('pelanggan', 'pelanggan.id_pelanggan = penjualan.id_pelanggan');
        $builder->join('motor', 'motor.id_motor = penjualan.id_motor');

        // Filter Hanya Berdasarkan Merk
        if (!empty($merk)) {
            $builder->where('motor.merk', $merk);
        }

        $builder->orderBy('penjualan.tanggal_penjualan', 'DESC');
        return $builder->get()->getResultArray();
    }

    // 2. Mengambil daftar merk unik untuk opsi dropdown filter di view
    public function getDaftarMerk() {
        return $this->db->table('motor')->select('merk')->distinct()->orderBy('merk', 'ASC')->get()->getResultArray();
    }
}