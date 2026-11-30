<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupportChatTest extends TestCase
{
    use RefreshDatabase;

    public function test_customers_and_admins_can_exchange_private_messages(): void
    {
        $customer = User::factory()->create()->refresh();
        $anotherCustomer = User::factory()->create()->refresh();
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $adminThread = route('admin.support-chat', $customer);

        $this->actingAs($customer)->get('/support-chat')->assertOk()->assertSee('Store support');
        $this->actingAs($customer)->postJson('/support-chat', ['body' => 'Hello'])->assertNoContent();
        $this->getJson($adminThread)->assertForbidden();

        $this->actingAs($admin)->getJson(route('admin.support-chat'))->assertJsonPath('0.id', $customer->id);
        $this->get(route('admin.support-chat'))->assertOk()->assertSee('Select a conversation to reply.');
        $this->get($adminThread)->assertOk()->assertSee($customer->name);
        $this->getJson($adminThread)->assertJsonPath('0.body', 'Hello');
        $this->postJson($adminThread, ['body' => 'How can we help?'])->assertNoContent();

        $this->actingAs($customer)->getJson('/support-chat')->assertJsonPath('1.body', 'How can we help?');
        $this->actingAs($anotherCustomer)->getJson('/support-chat')->assertExactJson([]);
    }
}
