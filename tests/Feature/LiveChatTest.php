<?php

namespace Tests\Feature;

use App\Models\ChatConversation;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LiveChatTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_visitor_and_customer_support_agent_can_chat_live(): void
    {
        // 1. Visitor starts a conversation from storefront widget
        $startRes = $this->postJson('/chat/start', [
            'visitor_name' => 'Miguel Santos',
            'visitor_email' => 'miguel@example.pt',
            'body' => 'Qual a diferença entre briquetes de dia e de noite?',
            'page_url' => 'http://127.0.0.1:8000/collections/briquetes',
        ]);

        $startRes->assertOk()
            ->assertJsonPath('active', true)
            ->assertJsonPath('messages.0.body', 'Qual a diferença entre briquetes de dia e de noite?');

        $conversation = ChatConversation::firstOrFail();
        $this->assertSame(1, $conversation->unread_for_agent);

        // 2. Customer support agent opens /admin/chat and replies
        $support = User::where('email', 'suporte@marioefelix.pt')->firstOrFail();
        $this->actingAs($support)
            ->get('/admin/chat')
            ->assertOk()
            ->assertSee('Miguel Santos');

        $replyRes = $this->actingAs($support)
            ->postJson(route('admin.chat.reply', $conversation), [
                'body' => 'Os briquetes de noite EO2 mantêm a brasa até 8 horas!',
            ]);

        $replyRes->assertOk()
            ->assertJsonPath('messages.1.sender_type', 'agent')
            ->assertJsonPath('messages.1.body', 'Os briquetes de noite EO2 mantêm a brasa até 8 horas!');

        $this->assertSame(1, $conversation->fresh()->unread_for_client);

        // 3. Regular customer cannot access admin chat console
        $customer = User::where('email', 'cliente@lobolenha.pt')->firstOrFail();
        $this->actingAs($customer)
            ->get('/admin/chat')
            ->assertForbidden();
    }
}
