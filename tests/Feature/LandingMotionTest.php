<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class LandingMotionTest extends TestCase
{
    use DatabaseTransactions;

    public function test_landing_is_wrapped_for_motion_and_keeps_final_numbers_without_js(): void
    {
        $html = $this->get(route('index.company.profile'))->assertOk()->getContent();

        $this->assertStringContainsString('<div data-motion>', $html);
        $this->assertStringContainsString('class="motion-hero', $html);
        // Tanpa JS angka tetap tampil final; JS hanya menghitung naik.
        $this->assertStringContainsString('<span data-count="500">500</span>', $html);
        $this->assertStringContainsString('<span data-count="4.9" data-decimals="1">4.9</span>', $html);
        // Konten tidak boleh disembunyikan dari HTML (reveal hanya ditambahkan JS).
        $this->assertStringNotContainsString('motion-reveal', $html);
        $this->assertStringNotContainsString('opacity-0 translate-y-8', $html);
    }

    public function test_motion_script_respects_reduced_motion(): void
    {
        $js = file_get_contents(resource_path('js/landing-motion.js'));
        $css = file_get_contents(resource_path('css/app.css'));

        $this->assertStringContainsString("prefers-reduced-motion: reduce", $js);
        $this->assertStringContainsString('prefers-reduced-motion: no-preference', $css);
        $this->assertStringContainsString("import './landing-motion';", file_get_contents(resource_path('js/app.js')));
    }
}
