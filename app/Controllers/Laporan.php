<?php namespace App\Controllers;
use App\Models\LaporanPenjualanModel;

class Laporan extends BaseController {
    public function index() {
        $model = new LaporanPenjualanModel();

        // 1. Tangkap input filter merk dari request GET di URL
        $merk = $this->request->getGet('merk');

        // 2. Ambil data dari Model dan kirim langsung ke View (Sangat Ringkas!)
        $data = [
            'title'         => 'Laporan Penjualan Laptop',
            'laporan'       => $model->getLaporanPenjualan($merk),
            'daftar_merk'   => $model->getDaftarMerk(),
            'merk_terpilih' => $merk,
        ];

        return view('laporan/index', $data);
    }
}