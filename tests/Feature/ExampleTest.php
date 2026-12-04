<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * The home page redirects to the property listings.
     */
    public function test_home_page_redirects_to_listings(): void
    {
        $this->get('/')->assertRedirect('/properties');
    }
}
