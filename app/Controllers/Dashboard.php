<?php
namespace App\Controllers;

use App\Models\PelangganModel;
use App\Models\KendaraanModel;
use App\Models\CucianModel;
use App\Models\LayananModel;
use App\Models\PembayaranModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $pelanggan  = new PelangganModel();
        $kendaraan  = new KendaraanModel();
        $cucian     = new CucianModel();
        $layanan    = new LayananModel();
        $pembayaran = new PembayaranModel();

        // Rentang hari ini (zona waktu aplikasi: lihat Config\App::$appTimezone)
        $awalHari  = date('Y-m-d 00:00:00');
        $awalBesok = date('Y-m-d 00:00:00', strtotime('+1 day'));

        $pendapatan = $pembayaran->selectSum('total_tagihan', 'total')
            ->where('status_bayar', 'lunas')
            ->where('created_at >=', $awalHari)
            ->where('created_at <', $awalBesok)
            ->first();

        $selesaiHariIni = $cucian->where('status', 'selesai')
            ->where('updated_at >=', $awalHari)
            ->where('updated_at <', $awalBesok)
            ->countAllResults();

        $data = [
            'title'             => 'Dashboard Overview',
            'total_pelanggan'   => $pelanggan->countAllResults(),
            'total_kendaraan'   => $kendaraan->countAllResults(),
            'total_cucian'      => $cucian->where('status', 'proses')->countAllResults(),
            'total_layanan'     => $layanan->where('status', 'aktif')->countAllResults(),
            'pendapatan_hari'   => (float) ($pendapatan['total'] ?? 0),
            'selesai_hari_ini'  => $selesaiHariIni,
            'cucian_aktif'      => $cucian->getAktif(5),
        ];

        return view('dashboard/index', $data);
    }
}
