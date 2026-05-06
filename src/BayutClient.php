<?php
namespace Bayut;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BayutClient
{
    protected string $baseUrl;
    protected string $token;
    protected int $retries;
    protected int $retryDelay;

    public function __construct(?string $token = null)
    {
        $this->baseUrl = config('bayut.base_url');
        $this->token = $token ?? config('bayut.token');
        $this->retries = config('bayut.retries', 3);
        $this->retryDelay = config('bayut.retry_delay_ms', 500);
    }

    protected function request()
    {
        return Http::withToken($this->token)
            ->retry($this->retries, $this->retryDelay, function ($exception, $request) {
                return true; // retry on all failures
            });
    }

    protected function handleResponse($response, $endpoint)
    {
        if ($response->status() == 429) {
            $retryAfter = $response->header('Retry-After', 1);
            Log::warning('Bayut rate limited', [
                'endpoint' => $endpoint,
                'retry_after' => $retryAfter
            ]);
            usleep($retryAfter * 1000000);
            return null;
        }

        if ($response->failed()) {
            Log::error('Bayut API error', [
                'endpoint' => $endpoint,
                'status' => $response->status(),
                'body' => $response->body()
            ]);
        }

        return $response->json();
    }

    protected function get($endpoint, $params = [])
    {
        $response = $this->request()->get($this->baseUrl.$endpoint, $params);
        return $this->handleResponse($response, $endpoint);
    }

    protected function post($endpoint, $data = [])
    {
        $response = $this->request()->post($this->baseUrl.$endpoint, $data);
        return $this->handleResponse($response, $endpoint);
    }

    protected function put($endpoint, $data = [])
    {
        $response = $this->request()->put($this->baseUrl.$endpoint, $data);
        return $this->handleResponse($response, $endpoint);
    }

    protected function deleteRequest($endpoint, $data = [])
    {
        $response = $this->request()->delete($this->baseUrl.$endpoint, $data);
        return $this->handleResponse($response, $endpoint);
    }
}
