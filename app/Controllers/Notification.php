<?php

namespace App\Controllers;

use App\Models\OrderModel;

class Notification extends BaseController
{
    public function getUpdates()
    {
        $customerId = session()->get('customer_id');
        
        if (!$customerId) {
            return $this->response->setJSON(['status' => 'success', 'data' => []]);
        }

        $orderModel = new OrderModel();
        // Cek data order untuk customer ini
        $orders = $orderModel->where('customer_id', $customerId)->findAll();

        $notifications = [];
        foreach ($orders as $order) {
            $msg = '';
            $status = $order['status'];
            if ($status === 'DIBAYAR') {
                $msg = "Pesanan {$order['invoice_number']} telah dibayar dan menunggu konfirmasi.";
            } elseif ($status === 'DIPROSES') {
                $msg = "Pesanan {$order['invoice_number']} sedang disiapkan.";
            } elseif ($status === 'SEDANG_DIKIRIM') {
                $msg = "Pesanan {$order['invoice_number']} sedang dikirim oleh kurir.";
            } elseif ($status === 'DIAMBIL') {
                $msg = "Pesanan {$order['invoice_number']} telah siap diambil.";
            } elseif ($status === 'SELESAI') {
                $msg = "Pesanan {$order['invoice_number']} telah selesai. Terima kasih!";
            }

            if (!empty($msg)) {
                $notifications[] = [
                    'invoice_number' => $order['invoice_number'],
                    'status' => $status,
                    'message' => $msg,
                    'time' => $order['updated_at'] ?? $order['created_at']
                ];
            }
        }

        // Urutkan notifikasi dari yang terbaru
        usort($notifications, function($a, $b) {
            return strtotime($b['time']) - strtotime($a['time']);
        });

        return $this->response->setJSON([
            'status' => 'success',
            'data' => $notifications
        ]);
    }
}
