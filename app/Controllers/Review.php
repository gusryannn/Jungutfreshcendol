<?php

namespace App\Controllers;

use App\Models\ReviewModel;

class Review extends BaseController
{
    /**
     * AJAX GET — Ambil semua ulasan (JSON)
     */
    public function getAll()
    {
        $model   = new ReviewModel();
        $reviews = $model->getAll();
        $avg     = $model->avgRating();
        $total   = count($reviews);

        return $this->response->setJSON([
            'status'  => 'success',
            'avg'     => $avg,
            'total'   => $total,
            'reviews' => $reviews,
        ]);
    }

    /**
     * AJAX POST — Submit ulasan baru
     */
    public function submit()
    {
        $session = session();

        // Harus login sebagai customer
        if (!$session->get('customer_logged_in')) {
            return $this->response->setStatusCode(401)->setJSON([
                'status'  => 'error',
                'message' => 'Anda harus login untuk memberi ulasan.',
            ]);
        }

        $customerId = (int) $session->get('customer_id');
        $model      = new ReviewModel();

        // Cek apakah sudah pernah ulasan
        if ($model->hasReviewed($customerId)) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Anda sudah pernah memberi ulasan. Terima kasih! 🙏',
            ]);
        }

        $rating  = (int) $this->request->getPost('rating');
        $comment = trim($this->request->getPost('comment'));

        if ($rating < 1 || $rating > 5) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Pilih rating bintang terlebih dahulu.',
            ]);
        }

        if (mb_strlen($comment) < 5) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Ulasan minimal 5 karakter.',
            ]);
        }

        if (mb_strlen($comment) > 500) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Ulasan maksimal 500 karakter.',
            ]);
        }

        $model->insert([
            'customer_id' => $customerId,
            'rating'      => $rating,
            'comment'     => $comment,
        ]);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Terima kasih atas ulasanmu! 🌿',
        ]);
    }
}
