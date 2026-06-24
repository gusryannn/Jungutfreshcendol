<?php

namespace App\Models;

use CodeIgniter\Model;

class ChatMessageModel extends Model
{
    protected $table            = 'chat_messages';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'order_id',
        'sender_type',
        'sender_name',
        'message',
        'image',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
    protected $deletedField  = '';

    /**
     * Ambil semua pesan untuk sebuah order, opsional hanya yang lebih baru dari after_id
     */
    public function getMessagesByOrderId(int $orderId, int $afterId = 0): array
    {
        $builder = $this->where('order_id', $orderId)
                        ->orderBy('id', 'ASC');

        if ($afterId > 0) {
            $builder = $builder->where('id >', $afterId);
        }

        return $builder->findAll();
    }
}
