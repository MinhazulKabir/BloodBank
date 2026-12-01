<?php

namespace Tests\Unit;

use App\Support\BloodGroup;
use App\Support\HtmlSanitizer;
use PHPUnit\Framework\TestCase;

class BloodBankHelpersTest extends TestCase
{
    public function test_blood_group_formatting_and_search_normalization(): void
    {
        $this->assertSame('A+', BloodGroup::format('Aplus'));
        $this->assertSame('AB-', BloodGroup::format('ABminus'));
        $this->assertSame('Oplus', BloodGroup::normalizeSearch('o+'));
        $this->assertSame('ABminus', BloodGroup::normalizeSearch('AB negative'));
        $this->assertSame('Aplus', BloodGroup::normalizeSearch('a positive'));
        $this->assertNull(BloodGroup::normalizeSearch('Sylhet'));
    }

    public function test_html_sanitizer_strips_xss_and_validates_urls(): void
    {
        $dirty = '<p onclick="alert(1)">Hello <strong>Donor</strong></p><script>alert(1)</script><a href="javascript:evil()">Click</a><a href="https://example.com">Safe</a>';
        $clean = HtmlSanitizer::sanitize($dirty);

        $this->assertStringNotContainsString('<script', $clean);
        $this->assertStringNotContainsString('onclick', $clean);
        $this->assertStringNotContainsString('javascript:', $clean);
        $this->assertStringContainsString('<strong>Donor</strong>', $clean);
        $this->assertStringContainsString('https://example.com', $clean);

        $this->assertNull(HtmlSanitizer::sanitizeUrl('javascript:alert(1)'));
        $this->assertSame('https://facebook.com/minhaz', HtmlSanitizer::sanitizeUrl('facebook.com/minhaz'));
        $this->assertSame('https://www.facebook.com/MinhazulKabir', HtmlSanitizer::sanitizeUrl('https://www.facebook.com/MinhazulKabir'));
    }
}
