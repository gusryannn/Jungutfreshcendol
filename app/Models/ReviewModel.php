<?php

namespace App\Models;

use CodeIgniter\Model;

class ReviewModel extends Model
{
    protected $table            = 'reviews';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['customer_id', 'rating', 'comment'];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Ambil semua ulasan beserta nama customer, terbaru di atas
     */
    public function getAll(): array
    {
        return $this->db->table('reviews r')
            ->select('r.id, r.rating, r.comment, r.created_at, c.name AS customer_name')
            ->join('customers c', 'c.id = r.customer_id')
            ->orderBy('r.created_at', 'DESC')
            ->get()
            ->getResultArray();
    }

    /**
     * Cek apakah customer sudah pernah memberi ulasan
     */
    public function hasReviewed(int $customerId): bool
    {
        return $this->where('customer_id', $customerId)->countAllResults() > 0;
    }

    /**
     * Hitung rata-rata rating
     */
    public function avgRating(): float
    {
        $result = $this->db->table('reviews')->selectAvg('rating', 'avg')->get()->getRowArray();
        return round((float)($result['avg'] ?? 0), 1);
    }
}
