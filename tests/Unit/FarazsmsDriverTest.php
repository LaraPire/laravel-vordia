<?php

namespace Rayiumir\Vordia\Tests\Unit;

use Illuminate\Http\Client\Factory;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Facade;
use Illuminate\Support\Facades\Http;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Rayiumir\Vordia\Http\Channels\Drivers\Farazsms\Farazsms;
use RuntimeException;

class FarazsmsDriverTest extends TestCase
{
    private Factory $http;

    protected function setUp(): void
    {
        parent::setUp();

        $this->http = new Factory();

        Facade::clearResolvedInstances();
        Http::swap($this->http);
    }

    protected function tearDown(): void
    {
        Facade::clearResolvedInstances();
        Facade::setFacadeApplication(null);

        parent::tearDown();
    }

    public function test_constructor_rejects_missing_configuration(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Farazsms configuration is invalid.');

        new Farazsms([
            'api_key' => 'test-key',
            'line_number' => '3000505',
        ]);
    }

    public function test_send_posts_pattern_otp_payload(): void
    {
        Http::fake([
            'https://api.iranpayamak.com/ws/v1/sms/pattern' => Http::response([
                'status' => 'success',
                'data' => 123,
                'messages' => null,
            ], 201),
        ]);

        $driver = new Farazsms($this->validConfig());
        $driver->send('09120000000', ['code' => '12345']);

        Http::assertSent(function (Request $request) {
            return $request->url() === 'https://api.iranpayamak.com/ws/v1/sms/pattern'
                && $request->hasHeader('Api-Key', 'test-api-key')
                && $request->hasHeader('Accept', 'application/json')
                && $request->hasHeader('Content-Type', 'application/json')
                && $request['code'] === 'pattern_code'
                && $request['recipient'] === '09120000000'
                && $request['attributes'] === ['code' => '12345']
                && $request['line_number'] === '3000505'
                && $request['number_format'] === 'english';
        });
    }

    public function test_send_uses_configured_base_url(): void
    {
        Http::fake([
            'https://example.test/ws/v1/sms/pattern' => Http::response([
                'status' => 'success',
                'data' => 123,
                'messages' => null,
            ], 201),
        ]);

        $driver = new Farazsms($this->validConfig([
            'base_url' => 'https://example.test/',
        ]));
        $driver->send('09120000000', ['code' => '12345']);

        Http::assertSent(function (Request $request) {
            return $request->url() === 'https://example.test/ws/v1/sms/pattern';
        });
    }

    public function test_send_throws_when_api_returns_error(): void
    {
        Http::fake([
            'https://api.iranpayamak.com/ws/v1/sms/pattern' => Http::response([
                'status' => 'error',
                'data' => null,
                'messages' => 'invalid api key',
            ], 401),
        ]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Farazsms error:');

        $driver = new Farazsms($this->validConfig());
        $driver->send('09120000000', ['code' => '12345']);
    }

    private function validConfig(array $overrides = []): array
    {
        return array_merge([
            'api_key' => 'test-api-key',
            'line_number' => '3000505',
            'pattern_code' => 'pattern_code',
            'base_url' => 'https://api.iranpayamak.com',
        ], $overrides);
    }
}
