<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailCucianModel extends Model
{
    protected $table            = 'detail_cucian';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['cucian_id', 'layanan_id', 'jumlah', 'harga_satuan', 'subtotal'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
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

    public function getItemsByCucian($cucian_id)
    {
        return $this->select('detail_cucian.*, layanan.nama_layanan, layanan.kode_layanan')
            ->join('layanan', 'layanan.id = detail_cucian.layanan_id')
            ->where('detail_cucian.cucian_id', $cucian_id)
            ->findAll();
    }
}
