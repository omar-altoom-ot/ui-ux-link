<?php

namespace Tests\Unit;

use App\Services\GeminiService;
use Tests\TestCase;

class GeminiConfigTest extends TestCase
{
    public function test_gemini_config_has_a_default_model_and_usable_auth_key(): void
    {
        config(['services.gemini.key' => '', 'services.gemini.model' => 'gemini-2.5-flash']);
        $service = app(GeminiService::class);

        $this->assertSame('', $service->authKey());
        $this->assertFalse($service->isConfigured());
        $this->assertSame('gemini-2.5-flash', $service->model());

        config(['services.gemini.key' => 'test-key']);
        $this->assertSame('test-key', $service->authKey());
        $this->assertTrue($service->isConfigured());
    }
}
