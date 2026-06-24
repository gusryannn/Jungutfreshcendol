<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\ChatMessageModel;

class Order extends BaseController
{
    public function track($invoice)
    {
        $orderModel = new OrderModel();
        $order = $orderModel->where('invoice_number', $invoice)->first();

        if (!$order) {
            return view('errors/html/error_404', ['message' => 'Pesanan tidak ditemukan']);
        }

        $customerId = session()->get('customer_id');
        if ($order['customer_id'] !== null && $order['customer_id'] != $customerId) {
            return view('errors/html/error_404', ['message' => 'Anda tidak memiliki akses ke pesanan ini']);
        }

        $data = [
            'title' => 'Lacak Pesanan',
            'order' => $order
        ];

        return view('pages/order_track', $data);
    }

    public function courierUpdate($invoice)
    {
        $orderModel = new OrderModel();
        $order = $orderModel->where('invoice_number', $invoice)->first();

        if (!$order) {
            return view('errors/html/error_404', ['message' => 'Pesanan tidak ditemukan']);
        }

        if (strtoupper($this->request->getMethod()) === 'POST') {
            $status = $this->request->getPost('status');
            $updateData = ['status' => $status];

            // Proses upload foto jika status DIAMBIL atau SELESAI dan ada file foto
            $photo = $this->request->getFile('proof_photo');
            $photoUrl = $order['proof_photo_url'];

            if ($photo && $photo->isValid() && !$photo->hasMoved()) {
                $newName = $photo->getRandomName();
                $photo->move(FCPATH . 'uploads', $newName);
                $photoUrl = base_url('uploads/' . $newName);
                $updateData['proof_photo_url'] = $photoUrl;
            }

            $orderModel->update($order['id'], $updateData);

            // Auto-post system message to chat room
            $statusLabels = [
                'SEDANG_DIKIRIM' => '🚴 Pesanan sedang dikirim oleh kurir.',
                'DIAMBIL'        => '📦 Pesanan telah tiba & diserahkan kepada penerima.',
                'SELESAI'        => '✅ Pesanan selesai. Terima kasih sudah memesan!',
            ];
            if (isset($statusLabels[$status])) {
                $chatModel = new ChatMessageModel();
                $chatModel->insert([
                    'order_id'    => (int) $order['id'],
                    'sender_type' => 'system',
                    'sender_name' => 'Sistem',
                    'message'     => $statusLabels[$status],
                ]);
            }

            return redirect()->to(base_url("order/courierUpdate/{$invoice}"))->with('success', 'Status pesanan berhasil diperbarui!');
        }

        $data = [
            'title' => 'Update Status Kurir',
            'order' => $order
        ];

        return view('pages/courier_update', $data);
    }

    public function history()
    {
        $data = [
            'title' => 'Pesanan Saya'
        ];
        return view('pages/order_history', $data);
    }

    public function getHistory()
    {
        $customerId = session()->get('customer_id');
        
        if (!$customerId) {
            return $this->response->setJSON(['status' => 'success', 'data' => []]);
        }

        $orderModel = new OrderModel();
        // Fetch orders descending by created_at for this customer
        $orders = $orderModel->where('customer_id', $customerId)->orderBy('created_at', 'DESC')->findAll();

        return $this->response->setJSON([
            'status' => 'success',
            'data' => $orders
        ]);
    }
}
