<?php

namespace Tests\Feature;

use Tests\TestCase;

class PageRoutesTest extends TestCase
{
    public function test_all_required_pages_are_available(): void
    {
        $this->get('/')->assertOk()->assertSee('Rooted in tradition');
        $this->get('/about')->assertOk()->assertSee('A coffeehouse with an old soul');
        $this->get('/customers')->assertOk()->assertSee('Customer accounts')->assertSee('Mikaela Santos');
        $this->get('/users')->assertOk()->assertSee('User accounts')->assertSee('gerard.doroja');
    }
}
