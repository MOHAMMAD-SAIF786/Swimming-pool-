<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LegalPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_legal_pages_are_public_and_linked_from_the_footer(): void
    {
        $this->get(route('terms.conditions'))
            ->assertOk()
            ->assertSeeText('Terms & Conditions')
            ->assertSeeText('Ranchi, Jharkhand')
            ->assertSee(route('privacy.policy'), false)
            ->assertSeeText('Official Admin Login')
            ->assertDontSeeText('Brochure');

        $this->get(route('privacy.policy'))
            ->assertOk()
            ->assertSeeText('Privacy Policy')
            ->assertSeeText('WhatsApp')
            ->assertSeeText('info@gauravinternational.in')
            ->assertSee(route('terms.conditions'), false)
            ->assertSeeText('Official Admin Login')
            ->assertDontSeeText('Brochure');
    }
}
