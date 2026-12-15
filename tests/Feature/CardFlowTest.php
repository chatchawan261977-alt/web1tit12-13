<?php

namespace Tests\Feature;

use Tests\TestCase;

class CardFlowTest extends TestCase
{
    public function test_card_form_is_displayed(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('name="to"', false)
            ->assertSee('name="from"', false)
            ->assertSee('name="wish"', false);
    }

    public function test_submitting_card_redirects_to_the_show_page(): void
    {
        $card = [
            'to' => 'มะลิ',
            'from' => 'นก',
            'wish' => 'สุขสันต์วันสงกรานต์',
        ];

        $this->get(route('card.index', $card))
            ->assertRedirect(route('card.show', $card));
    }

    public function test_show_page_renders_card_details(): void
    {
        $card = [
            'to' => 'มะลิ',
            'from' => 'นก',
            'wish' => 'สุขสันต์วันสงกรานต์',
        ];

        $this->get(route('card.show', $card))
            ->assertOk()
            ->assertSeeText('มะลิ')
            ->assertSeeText('นก')
            ->assertSeeText('สุขสันต์วันสงกรานต์');
    }
}
