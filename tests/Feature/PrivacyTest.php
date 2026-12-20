<?php

namespace Tests\Feature;

use Tests\TestCase;

class PrivacyTest extends TestCase
{
    public function test_privacy_page_loads(): void
    {
        $this->get('/privacy')->assertOk()->assertSee('Privacy Policy');
    }
}
