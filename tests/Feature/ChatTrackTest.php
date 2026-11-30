<?php

namespace Tests\Feature;

use App\Models\ChatEvent;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/** POST /api/track: `messages` is optional. Rows are written inside a transaction and rolled back. */
class ChatTrackTest extends TestCase
{
    use DatabaseTransactions;

    private function track(array $extra = []): ChatEvent
    {
        $sid = 'test-' . uniqid();

        $this->postJson('/api/track', ['sid' => $sid, 'event' => 'open'] + $extra)
            ->assertOk()
            ->assertExactJson(['ok' => true]);

        return ChatEvent::where('sid', $sid)->sole();
    }

    public function test_messages_can_be_left_out(): void
    {
        $this->assertNull($this->track()->conversation);
    }

    public function test_null_messages_are_stored_as_no_conversation(): void
    {
        $this->assertNull($this->track(['messages' => null])->conversation);
    }

    public function test_messages_are_stored_as_the_conversation(): void
    {
        $messages = [['role' => 'user', 'content' => 'What does it cost?']];

        $this->assertSame($messages, json_decode($this->track(['messages' => $messages])->conversation, true));
    }
}
