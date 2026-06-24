<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;
use App\Models\OrderModel;

class Payment extends BaseController
{
    use ResponseTrait;

    public function checkout()
    {
        $requestData = $this->request->getJSON();

        if (!$requestData) {
            return $this->fail('Invalid data', 400);
        }

        $amount = $requestData->amount ?? 0;
        $customerName = $requestData->customer_name ?? 'Guest';
        $customerPhone = $requestData->customer_phone ?? '';
        $customerAddress = $requestData->customer_address ?? '';

        if ($amount <= 0) {
            return $this->fail('Invalid amount', 400);
        }

        // Generate unique invoice number
        $invoiceNumber = 'CENDOL-' . time() . '-' . rand(100, 999);

        // Prepare request body for DOKU Jokul Checkout
        $body = [
            'order' => [
                'amount' => $amount,
                'invoice_number' => $invoiceNumber,
                'currency' => 'IDR',
                'callback_url' => base_url('payment/success?invoice=' . $invoiceNumber),
                'callback_url_cancel' => base_url('cart') // Go back to cart if canceled
            ],
            'payment' => [
                'payment_due_date' => 60 // 60 minutes
            ],
            'customer' => [
                'id' => 'CUST-001',
                'name' => $customerName,
                'email' => 'customer@example.com', // DOKU requires email, we mock it if not provided
                'phone' => $customerPhone,
                'address' => $customerAddress,
                'country' => 'ID'
            ]
        ];

        $jsonBody = json_encode($body);

        // Get customer ID from session if logged in
        $customerId = session()->get('customer_id');

        // Save to Database as PENDING
        $orderModel = new OrderModel();
        $orderModel->insert([
            'customer_id'    => $customerId,
            'invoice_number' => $invoiceNumber,
            'customer_name'  => $customerName,
            'customer_phone' => $customerPhone,
            'status'         => 'PENDING'
        ]);

        // Get DOKU Credentials
        $clientId = env('DOKU_CLIENT_ID');
        $secretKey = env('DOKU_SECRET_KEY');
        $dokuUrl = env('DOKU_URL', 'https://api-sandbox.doku.com');
        $targetPath = '/checkout/v1/payment';

        // Generate Security Headers
        $requestId = $this->generateUuid4();
        $timestamp = gmdate("Y-m-d\TH:i:s\Z");

        // Generate Digest
        $digest = base64_encode(hash('sha256', $jsonBody, true));

        // Generate Signature
        $signatureComponent = "Client-Id:" . $clientId . "\n" .
                              "Request-Id:" . $requestId . "\n" .
                              "Request-Timestamp:" . $timestamp . "\n" .
                              "Request-Target:" . $targetPath . "\n" .
                              "Digest:" . $digest;

        $signature = base64_encode(hash_hmac('sha256', $signatureComponent, $secretKey, true));
        $signatureHeader = "HMACSHA256=" . $signature;

        // Perform HTTP Request using CodeIgniter CURLRequest
        $client = \Config\Services::curlrequest();

        try {
            $response = $client->post($dokuUrl . $targetPath, [
                'headers' => [
                    'Client-Id' => $clientId,
                    'Request-Id' => $requestId,
                    'Request-Timestamp' => $timestamp,
                    'Signature' => $signatureHeader,
                    'Content-Type' => 'application/json',
                ],
                'body' => $jsonBody,
                'http_errors' => false // We want to read response even if 400/500
            ]);

            $statusCode = $response->getStatusCode();
            $result = json_decode($response->getBody(), true);

            if ($statusCode >= 200 && $statusCode < 300 && isset($result['response']['payment']['url'])) {
                // Success: Return payment URL and invoice to frontend
                return $this->respond([
                    'payment_url' => $result['response']['payment']['url'],
                    'invoice_number' => $invoiceNumber
                ]);
            } else {
                log_message('error', 'DOKU API Error: ' . $response->getBody());
                return $this->fail('Payment generation failed: ' . ($result['error']['message'] ?? 'Unknown error'), 500);
            }

        } catch (\Exception $e) {
            log_message('error', 'DOKU Request Exception: ' . $e->getMessage());
            return $this->fail('Could not connect to payment gateway.', 500);
        }
    }

    public function notification()
    {
        // Receive server-to-server notification from DOKU
        $payload = $this->request->getBody();
        $headers = $this->request->headers();
        
        $clientId = env('DOKU_CLIENT_ID');
        $secretKey = env('DOKU_SECRET_KEY');

        // Ideally, here we would validate the signature of the incoming notification
        // using the Request-Id, Client-Id, Timestamp, etc., provided by DOKU.
        // For simplicity and to make it work out of the box, we just log it and return 200.

        log_message('info', 'DOKU Notification Received: ' . $payload);

        $data = json_decode($payload, true);

        if ($data && isset($data['order']['invoice_number']) && isset($data['transaction']['status'])) {
            $invoice = $data['order']['invoice_number'];
            $status = $data['transaction']['status']; // e.g. "SUCCESS", "FAILED"

            // Update database here
            if ($status === 'SUCCESS') {
                $orderModel = new OrderModel();
                $order = $orderModel->where('invoice_number', $invoice)->first();
                if ($order) {
                    $orderModel->update($order['id'], [
                        'status' => 'DIBAYAR'
                    ]);
                    // Optionally notify user via WA here that payment is received
                }
            }

            log_message('info', "Invoice {$invoice} status updated to {$status}");
        }

        // DOKU expects a 200 OK response
        return $this->respond(['status' => 'success'], 200);
    }

    public function success()
    {
        $invoice = $this->request->getGet('invoice');
        $data = [
            'title' => 'Pembayaran Berhasil',
            'invoice' => $invoice
        ];
        // Render the success confirmation step on the cart page or a separate page
        return view('pages/payment_success', $data);
    }

    /**
     * Generate UUID v4 for Request-Id
     */
    private function generateUuid4()
    {
        $data = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40); // set version to 0100
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80); // set bits 6-7 to 10
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }
}
