<?php

namespace App\Controllers;

use App\Models\ChatMessageModel;
use App\Models\OrderModel;

class Chat extends BaseController
{
    /**
     * GET /chat/getMessages/:invoice
     * Ambil pesan chat untuk pesanan tertentu.
     * Query param: after_id (int) — hanya ambil pesan baru setelah ID ini
     */
    public function getMessages(string $invoice)
    {
        $orderModel = new OrderModel();
        $order = $orderModel->where('invoice_number', $invoice)->first();

        if (!$order) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Pesanan tidak ditemukan']);
        }

        // Validasi akses: customer login harus punya order ini, atau kurir/admin session
        $customerId = session()->get('customer_id');
        $staffRole  = session()->get('role') ? strtolower(trim(session()->get('role'))) : '';

        $isCustomerOwner = $customerId && $order['customer_id'] == $customerId;
        $isStaff         = in_array($staffRole, ['kurir', 'admin']);

        if (!$isCustomerOwner && !$isStaff) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Akses ditolak']);
        }

        $afterId = (int) $this->request->getGet('after_id');

        $chatModel = new ChatMessageModel();
        $messages  = $chatModel->getMessagesByOrderId((int) $order['id'], $afterId);

        return $this->response->setJSON([
            'status'   => 'success',
            'messages' => $messages,
        ]);
    }

    /**
     * POST /chat/sendMessage
     * Kirim pesan chat baru.
     * Body JSON: invoice, message
     */
    public function sendMessage()
    {
        $contentType = $this->request->getHeaderLine('Content-Type');
        $isJson = strpos($contentType, 'application/json') !== false;

        if ($isJson) {
            $json    = $this->request->getJSON(true);
            $invoice = $json['invoice'] ?? '';
            $text    = trim($json['message'] ?? '');
            $file    = null;
        } else {
            $invoice = $this->request->getPost('invoice') ?? '';
            $text    = trim($this->request->getPost('message') ?? '');
            $file    = $this->request->getFile('image');
        }

        if (!$invoice || (!$text && (!$file || !$file->isValid()))) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Data tidak lengkap']);
        }

        $orderModel = new OrderModel();
        $order = $orderModel->where('invoice_number', $invoice)->first();

        if (!$order) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Pesanan tidak ditemukan']);
        }

        // Tentukan siapa yang mengirim pesan
        $customerId  = session()->get('customer_id');
        $customerName = session()->get('customer_name');
        $staffRole   = session()->get('role') ? strtolower(trim(session()->get('role'))) : '';
        $staffName   = session()->get('name') ?? 'Kurir';

        $isCustomerOwner = $customerId && $order['customer_id'] == $customerId;
        $isStaff         = in_array($staffRole, ['kurir', 'admin']);

        if (!$isCustomerOwner && !$isStaff) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Akses ditolak']);
        }

        if ($isStaff) {
            $senderType = 'kurir';
            $senderName = $staffName;
        } else {
            $senderType = 'customer';
            $senderName = $customerName ?: 'Customer';
        }

        $imageName = null;
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $imageName = $file->getRandomName();
            if (!is_dir(FCPATH . 'uploads/chat')) {
                mkdir(FCPATH . 'uploads/chat', 0777, true);
            }
            $file->move(FCPATH . 'uploads/chat', $imageName);
        }

        $chatModel = new ChatMessageModel();
        $chatModel->insert([
            'order_id'    => (int) $order['id'],
            'sender_type' => $senderType,
            'sender_name' => $senderName,
            'message'     => $text,
            'image'       => $imageName,
        ]);

        return $this->response->setJSON(['status' => 'success', 'message' => 'Pesan terkirim']);
    }
}
