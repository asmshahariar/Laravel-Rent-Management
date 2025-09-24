<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class NagadPaymentService
{
    private $config;

    public function __construct()
    {
        $this->config = config('payments.nagad');
    }

    /**
     * Generate signature for Nagad API
     */
    private function generateSignature($data)
    {
        $privateKey = $this->config['merchant_private_key'];
        $signature = '';
        
        if (openssl_sign($data, $signature, $privateKey, OPENSSL_ALGO_SHA256)) {
            return base64_encode($signature);
        }
        
        throw new Exception('Failed to generate signature');
    }

    /**
     * Create payment
     */
    public function createPayment($amount, $orderId, $currency = 'BDT')
    {
        try {
            $datetime = date('YmdHis');
            $merchantId = $this->config['merchant_id'];
            $merchantNumber = $this->config['merchant_number'];
            
            // Generate order ID if not provided
            if (!$orderId) {
                $orderId = 'ORDER_' . time() . '_' . rand(1000, 9999);
            }

            $postData = [
                'merchantId' => $merchantId,
                'orderId' => $orderId,
                'datetime' => $datetime,
                'amount' => $amount,
                'currencyCode' => $currency,
                'merchantCallbackURL' => $this->config['callback_url'],
                'merchantAccountDetails' => [
                    'merchantNumber' => $merchantNumber,
                    'merchantName' => 'RentHub',
                    'merchantAddress' => 'Dhaka, Bangladesh',
                ],
            ];

            $jsonData = json_encode($postData);
            $signature = $this->generateSignature($jsonData);

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'X-KM-IP-V4' => request()->ip(),
                'X-KM-Client-Type' => 'PC_WEB',
                'X-KM-Api-Version' => 'v-0.2.0',
                'X-KM-Signature' => $signature,
            ])->post($this->config['base_url'] . '/check-out/initialize/' . $merchantId . '/' . $orderId, $postData);

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'status' => 'success',
                    'data' => $data,
                    'orderId' => $orderId,
                ];
            }

            throw new Exception('Failed to create Nagad payment: ' . $response->body());
        } catch (Exception $e) {
            Log::error('Nagad payment creation error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Complete payment
     */
    public function completePayment($paymentRefId, $orderId)
    {
        try {
            $merchantId = $this->config['merchant_id'];
            $datetime = date('YmdHis');
            
            $postData = [
                'merchantId' => $merchantId,
                'orderId' => $orderId,
                'paymentRefId' => $paymentRefId,
                'datetime' => $datetime,
            ];

            $jsonData = json_encode($postData);
            $signature = $this->generateSignature($jsonData);

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'X-KM-IP-V4' => request()->ip(),
                'X-KM-Client-Type' => 'PC_WEB',
                'X-KM-Api-Version' => 'v-0.2.0',
                'X-KM-Signature' => $signature,
            ])->post($this->config['base_url'] . '/check-out/complete/' . $paymentRefId, $postData);

            if ($response->successful()) {
                return $response->json();
            }

            throw new Exception('Failed to complete Nagad payment: ' . $response->body());
        } catch (Exception $e) {
            Log::error('Nagad payment completion error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Query payment status
     */
    public function queryPayment($orderId)
    {
        try {
            $merchantId = $this->config['merchant_id'];
            $datetime = date('YmdHis');
            
            $postData = [
                'merchantId' => $merchantId,
                'orderId' => $orderId,
                'datetime' => $datetime,
            ];

            $jsonData = json_encode($postData);
            $signature = $this->generateSignature($jsonData);

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'X-KM-IP-V4' => request()->ip(),
                'X-KM-Client-Type' => 'PC_WEB',
                'X-KM-Api-Version' => 'v-0.2.0',
                'X-KM-Signature' => $signature,
            ])->get($this->config['base_url'] . '/check-out/query/' . $merchantId . '/' . $orderId);

            if ($response->successful()) {
                return $response->json();
            }

            throw new Exception('Failed to query Nagad payment: ' . $response->body());
        } catch (Exception $e) {
            Log::error('Nagad payment query error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Refund payment
     */
    public function refundPayment($orderId, $amount, $reason = 'Refund')
    {
        try {
            $merchantId = $this->config['merchant_id'];
            $datetime = date('YmdHis');
            
            $postData = [
                'merchantId' => $merchantId,
                'orderId' => $orderId,
                'amount' => $amount,
                'reason' => $reason,
                'datetime' => $datetime,
            ];

            $jsonData = json_encode($postData);
            $signature = $this->generateSignature($jsonData);

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'X-KM-IP-V4' => request()->ip(),
                'X-KM-Client-Type' => 'PC_WEB',
                'X-KM-Api-Version' => 'v-0.2.0',
                'X-KM-Signature' => $signature,
            ])->post($this->config['base_url'] . '/check-out/refund', $postData);

            if ($response->successful()) {
                return $response->json();
            }

            throw new Exception('Failed to refund Nagad payment: ' . $response->body());
        } catch (Exception $e) {
            Log::error('Nagad payment refund error: ' . $e->getMessage());
            throw $e;
        }
    }
}
