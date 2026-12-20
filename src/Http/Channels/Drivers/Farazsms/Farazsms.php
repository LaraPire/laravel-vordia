<?php

namespace Rayiumir\Vordia\Http\Channels\Drivers\Farazsms;

use Illuminate\Support\Facades\Http;
use InvalidArgumentException;
use Rayiumir\Vordia\Http\Channels\Drivers\SmsDriverInterface;
use RuntimeException;

class Farazsms implements SmsDriverInterface
{
    private string $apiKey;
    private string $lineNumber;
    private string $patternCode;
    private string $baseUrl;

    public function __construct(array $config)
    {
        $this->apiKey = $config['api_key'] ?? '';
        $this->lineNumber = $config['line_number'] ?? '';
        $this->patternCode = $config['pattern_code'] ?? '';
        $this->baseUrl = rtrim($config['base_url'] ?? 'https://api.iranpayamak.com', '/');

        if (empty($this->apiKey) || empty($this->lineNumber) || empty($this->patternCode)) {
            throw new InvalidArgumentException('Farazsms configuration is invalid.');
        }
    }

    public function send(string $receptor, array $parameters): void
    {
        $code = $parameters['code'] ?? '';

        $response = Http::withHeaders([
            'Api-Key' => $this->apiKey,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])->post($this->baseUrl . '/ws/v1/sms/pattern', [
            'code' => $this->patternCode,
            'recipient' => $receptor,
            'attributes' => [
                'code' => $code,
            ],
            'line_number' => $this->lineNumber,
            'number_format' => 'english',
        ]);

        if (!$response->successful() || $response->json('status') === 'error') {
            throw new RuntimeException('Farazsms error: ' . $response->body());
        }
    }
}
