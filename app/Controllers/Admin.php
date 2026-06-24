<?php

namespace App\Controllers;

use App\Models\OrderModel;

class Admin extends BaseController
{
    public function index()
    {
        $orderModel = new OrderModel();
        // Ambil semua data pesanan dari terbaru
        $orders = $orderModel->orderBy('created_at', 'DESC')->findAll();

        $data = [
            'title' => 'Admin Dashboard',
            'orders' => $orders
        ];

        return view('admin/index', $data);
    }
}
