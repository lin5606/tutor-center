<?php

namespace Tests\Feature;

use Tests\TestCase;

class SecurityHeadersTest extends TestCase
{
    public function test_pages_and_error_pages_send_security_headers(): void
    {
        foreach (['/dang-nhap' => 200, '/khong-ton-tai' => 404] as $url => $status) {
            $response = $this->get($url)
                ->assertStatus($status)
                ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
                ->assertHeader('X-Content-Type-Options', 'nosniff');

            $this->assertStringContainsString("default-src 'self'", $response->headers->get('Content-Security-Policy'));
        }
    }

    public function test_cdn_files_in_login_page_have_integrity_hash(): void
    {
        preg_match_all('/<(?:link|script)[^>]+cdn\.jsdelivr\.net[^>]+>/', $this->get('/dang-nhap')->getContent(), $tags);

        $this->assertNotEmpty($tags[0]);
        foreach ($tags[0] as $tag) {
            $this->assertStringContainsString('integrity="sha384-', $tag);
        }
    }
}
