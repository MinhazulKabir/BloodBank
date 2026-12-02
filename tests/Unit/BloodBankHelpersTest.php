<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\BloodGroup;
use App\Enums\DonorStatus;
use App\Enums\UserRole;
use App\Models\Profile;
use App\Support\HtmlSanitizer;
use PHPUnit\Framework\TestCase;

class BloodBankHelpersTest extends TestCase
{
    public function test_blood_group_enum_formatting_and_search_normalization(): void
    {
        $this->assertSame('A+', BloodGroup::format(BloodGroup::APlus));
        $this->assertSame('AB-', BloodGroup::format('ABminus'));
        $this->assertSame(BloodGroup::OPlus, BloodGroup::fromSearch('o+'));
        $this->assertSame(BloodGroup::ABMinus, BloodGroup::fromSearch('AB negative'));
        $this->assertSame(BloodGroup::APlus, BloodGroup::fromSearch('a positive'));
        $this->assertNull(BloodGroup::fromSearch('Sylhet'));

        $this->assertCount(8, BloodGroup::options());
        $this->assertTrue(DonorStatus::Available->isAvailable());
        $this->assertFalse(DonorStatus::Unavailable->isAvailable());
        $this->assertSame(1, UserRole::Admin->value);
        $this->assertSame(2, UserRole::User->value);
    }

    public function test_html_sanitizer_strips_xss_preserves_bengali_and_validates_urls(): void
    {
        $dirty = '<p onclick="alert(1)">স্বেচ্ছায় <strong>রক্তদান</strong></p><script>alert(1)</script><a href="javascript:evil()">Click</a><a href="https://example.com">Safe</a>';
        $clean = HtmlSanitizer::sanitize($dirty);

        $this->assertStringNotContainsString('<script', $clean);
        $this->assertStringNotContainsString('onclick', $clean);
        $this->assertStringNotContainsString('javascript:', $clean);
        $this->assertStringContainsString('স্বেচ্ছায়', $clean);
        $this->assertStringContainsString('<strong>রক্তদান</strong>', $clean);
        $this->assertStringContainsString('https://example.com', $clean);
        $this->assertStringContainsString('noopener noreferrer', $clean);

        $this->assertNull(HtmlSanitizer::sanitizeUrl('javascript:alert(1)'));
        $this->assertSame('https://facebook.com/minhaz', HtmlSanitizer::sanitizeUrl('facebook.com/minhaz'));
        $this->assertSame('https://www.facebook.com/MinhazulKabir', HtmlSanitizer::sanitizeUrl('https://www.facebook.com/MinhazulKabir'));
    }

    public function test_strict_date_parser_rejects_overflow_calendar_dates(): void
    {
        $this->assertNotNull(Profile::parseStrictDate('15-05-2026', ['d-m-Y', 'Y-m-d']));
        $this->assertNotNull(Profile::parseStrictDate('2026-05-15', ['d-m-Y', 'Y-m-d']));
        $this->assertNull(Profile::parseStrictDate('31-02-2026', ['d-m-Y', 'Y-m-d']));
        $this->assertNull(Profile::parseStrictDate('99-99-2026', ['d-m-Y', 'Y-m-d']));
    }
}
