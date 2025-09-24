<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class BkashPaymentService
{
    private $config;
    private $token;

    public function __construct()
    {
        $this->config = config('payments.bkash');
    }

    /**
     * Get bKash access token
     */
    public function getAccessToken()
    {
        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->post($this->config['base_url'] . '/tokenized/checkout/token/grant', [
                'app_key' => $this->config['app_key'],
                'app_secret' => $this->config['app_secret'],
                'username' => $this->config['username'],
                'password' => $this->config['password'],
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $this->token = $data['id_token'];
                return $this->token;
            }

            throw new Exception('Failed to get bKash access token: ' . $response->body());
        } catch (Exception $e) {
            Log::error('bKash token error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Create payment
     */
    public function createPayment($amount, $currency = 'BDT', $intent = 'sale')
    {
        try {
            $token = $this->getAccessToken();
            
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'Authorization' => $token,
                'X-APP-Key' => $this->config['app_key'],
            ])->post($this->config['base_url'] . '/tokenized/checkout/payment/create', [
                'mode' => '0011',
                'payerReference' => 'customer_' . time(),
                'callbackURL' => $this->config['callback_url'],
                'amount' => $amount,
                'currency' => $currency,
                'intent' => $intent,
                'merchantInvoiceNumber' => 'INV_' . time(),
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            throw new Exception('Failed to create bKash payment: ' . $response->body());
        } catch (Exception $e) {
            Log::error('bKash payment creation error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Execute payment
     */
    public function executePayment($paymentID)
    {
        try {
            $token = $this->getAccessToken();
            
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'Authorization' => $token,
                'X-APP-Key' => $this->config['app_key'],
            ])->post($this->config['base_url'] . '/tokenized/checkout/payment/execute/' . $paymentID);

            if ($response->successful()) {
                return $response->json();
            }

            throw new Exception('Failed to execute bKash payment: ' . $response->body());
        } catch (Exception $e) {
            Log::error('bKash payment execution error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Query payment status
     */
    public function queryPayment($paymentID)
    {
        try {
            $token = $this->getAccessToken();
            
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'Authorization' => $token,
                'X-APP-Key' => $this->config['app_key'],
            ])->get($this->config['base_url'] . '/tokenized/checkout/payment/query/' . $paymentID);

            if ($response->successful()) {
                return $response->json();
            }

            throw new Exception('Failed to query bKash payment: ' . $response->body());
        } catch (Exception $e) {
            Log::error('bKash payment query error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Refund payment
     */
    public function refundPayment($paymentID, $amount, $trxID, $sku = 'sku', $reason = 'Refund')
    {
        try {
            $token = $this->getAccessToken();
            
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'Authorization' => $token,
                'X-APP-Key' => $this->config['app_key'],
            ])->post($this->config['base_url'] . '/tokenized/checkout/payment/refund', [
                'paymentID' => $paymentID,
                'amount' => $amount,
                'trxID' => $trxID,
                'sku' => $sku,
                'reason' => $reason,
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            throw new Exception('Failed to refund bKash payment: ' . $response->body());
        } catch (Exception $e) {
            Log::error('bKash payment refund error: ' . $e->getMessage());
            throw $e;
        }
    }
}
