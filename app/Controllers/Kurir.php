<?php

namespace App\Controllers;

use App\Models\OrderModel;

class Kurir extends BaseController
{
    public function index()
    {
        $orderModel = new OrderModel();
        // Ambil data pesanan yang belum selesai
        $orders = $orderModel->where('status !=', 'SELESAI')->orderBy('created_at', 'DESC')->findAll();

        $data = [
            'title' => 'Kurir Dashboard',
            'orders' => $orders
        ];

        return view('kurir/index', $data);
    }
}
