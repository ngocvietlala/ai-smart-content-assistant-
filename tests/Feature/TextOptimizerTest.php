<?php

namespace Tests\Feature;

use OpenAI\Laravel\Facades\OpenAI;
use OpenAI\Responses\Chat\CreateResponse;
use Tests\TestCase;

class TextOptimizerTest extends TestCase
{
    public function test_home_page_loads(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('AI Text Optimizer');
    }

    public function test_optimize_returns_both_sections(): void
    {
        OpenAI::fake([
            CreateResponse::fake([
                'choices' => [
                    [
                        'message' => [
                            'content' => json_encode([
                                'corrected' => 'I received your message.',
                                'professional' => 'Thank you, I have received your message.',
                            ]),
                        ],
                    ],
                ],
            ]),
        ]);

        $this->postJson('/optimize', ['text' => 'i recieved you mesage'])
            ->assertOk()
            ->assertExactJson([
                'corrected' => 'I received your message.',
                'professional' => 'Thank you, I have received your message.',
            ]);
    }

    public function test_text_is_required(): void
    {
        $this->postJson('/optimize', ['text' => ''])
            ->assertStatus(422)
            ->assertJsonValidationErrors('text');
    }

    public function test_text_is_limited_to_8000_characters(): void
    {
        $this->postJson('/optimize', ['text' => str_repeat('a', 8001)])
            ->assertStatus(422)
            ->assertJsonValidationErrors('text');
    }
}
