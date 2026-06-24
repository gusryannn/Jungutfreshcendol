<?php

namespace App\Controllers;

class Pages extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Beranda'
        ];
        return view('pages/home', $data);
    }

    public function menu()
    {
        $data = [
            'title' => 'Menu'
        ];
        return view('pages/menu', $data);
    }

    public function about()
    {
        $data = [
            'title' => 'Tentang Kami'
        ];
        return view('pages/about', $data);
    }

    public function kontak()
    {
        $data = [
            'title' => 'Kontak'
        ];
        return view('pages/kontak', $data);
    }

    public function cart()
    {
        $data = [
            'title' => 'Keranjang & Pesanan'
        ];
        return view('pages/cart', $data);
    }
}
