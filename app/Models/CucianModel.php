<?php

namespace App\Models;

use CodeIgniter\Model;

class CucianModel extends Model
{
    protected $table            = 'cucian';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['kode_cucian', 'kendaraan_id', 'petugas_id', 'catatan', 'biaya_tambahan', 'total_layanan', 'total_biaya', 'status'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    /**
     * Data cucian lengkap (plat, pemilik, petugas) + id pembayaran bila sudah dibayar.
     * - $id diisi  : mengembalikan satu baris (atau null)
     * - $id kosong : mengembalikan semua baris, terbaru di atas
     */
    public function getFullCucian($id = null)
    {
        $builder = $this->select('cucian.*, kendaraan.no_plat, kendaraan.merek, kendaraan.tipe, kendaraan.warna, petugas.nama as nama_petugas, pelanggan.nama as nama_pelanggan, pembayaran.id as pembayaran_id, pembayaran.status_bayar')
                        ->join('kendaraan', 'kendaraan.id = cucian.kendaraan_id', 'left')
                        ->join('pelanggan', 'pelanggan.id = kendaraan.pelanggan_id', 'left')
                        ->join('petugas', 'petugas.id = cucian.petugas_id', 'left')
                        ->join('pembayaran', 'pembayaran.cucian_id = cucian.id', 'left');
        if ($id !== null) {
            return $builder->where('cucian.id', $id)->first();
        }
        return $builder->orderBy('cucian.id', 'DESC')->findAll();
    }

    /**
     * Cucian yang sedang dikerjakan (status proses), untuk dashboard.
     */
    public function getAktif(int $limit = 5)
    {
        return $this->select('cucian.*, kendaraan.no_plat, kendaraan.merek, kendaraan.tipe, petugas.nama as nama_petugas')
                    ->join('kendaraan', 'kendaraan.id = cucian.kendaraan_id', 'left')
                    ->join('petugas', 'petugas.id = cucian.petugas_id', 'left')
                    ->where('cucian.status', 'proses')
                    ->orderBy('cucian.id', 'ASC')
                    ->findAll($limit);
    }

    /**
     * Cucian berstatus selesai yang belum punya transaksi pembayaran.
     */
    public function getBelumDibayar()
    {
        return $this->select('cucian.*, kendaraan.no_plat, pelanggan.nama as nama_pelanggan')
                    ->join('kendaraan', 'kendaraan.id = cucian.kendaraan_id', 'left')
                    ->join('pelanggan', 'pelanggan.id = kendaraan.pelanggan_id', 'left')
                    ->join('pembayaran', 'pembayaran.cucian_id = cucian.id', 'left')
                    ->where('cucian.status', 'selesai')
                    ->where('pembayaran.id', null)
                    ->orderBy('cucian.id', 'DESC')
                    ->findAll();
    }
}
