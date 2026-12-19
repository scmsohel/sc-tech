<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomeTest extends TestCase
{
    public function test_home_page_loads_with_header_and_footer(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Build Smarter.')
            ->assertSee('Grow Bigger.')
            ->assertSee('Toggle dark mode')
            ->assertSee('Quick Links');
    }
}
