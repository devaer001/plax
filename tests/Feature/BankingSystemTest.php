<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Account;
use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

class BankingSystemTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_can_register()
    {
        $response = $this->post(route('register'), [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard'));
    }

    /** @test */
    public function user_can_view_dashboard()
    {
        $user = User::factory()->create();
        $account = Account::factory()->create(['user_id' => $user->id]);
        
        $response = $this->actingAs($user)->get(route('dashboard'));
        
        $response->assertStatus(200);
        $response->assertSee($account->balance);
    }

    /** @test */
    public function user_can_make_transfer()
    {
        $sender = User::factory()->create();
        $senderAccount = Account::factory()->create([
            'user_id' => $sender->id,
            'balance' => 1000
        ]);
        
        $recipient = User::factory()->create();
        $recipientAccount = Account::factory()->create([
            'user_id' => $recipient->id,
            'balance' => 500
        ]);

        $response = $this->actingAs($sender)->post(route('transactions.transfer'), [
            'from_account' => $senderAccount->id,
            'to_account' => $recipientAccount->id,
            'amount' => 100,
            'description' => 'Test transfer'
        ]);

        $response->assertSessionHasNoErrors();
        
        $this->assertDatabaseHas('transactions', [
            'user_id' => $sender->id,
            'amount' => 100,
            'type' => 'debit'
        ]);
        
        $this->assertEquals(900, $senderAccount->fresh()->balance);
        $this->assertEquals(600, $recipientAccount->fresh()->balance);
    }

    /** @test */
    public function public_pages_are_accessible()
    {
        $pages = ['home', 'about', 'services', 'contact', 'faq'];
        
        foreach ($pages as $page) {
            $response = $this->get(route($page));
            $response->assertStatus(200);
        }
    }

    /** @test */
    public function app_subdomain_routes_are_protected()
    {
        $response = $this->get(route('dashboard'));
        $response->assertRedirect(route('login'));
    }

    /** @test */
    public function dark_mode_preference_is_saved()
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)
            ->withSession(['theme' => 'dark'])
            ->get(route('dashboard'));
            
        $response->assertSee('dark', false);
    }

    /** @test */
    public function search_functionality_works()
    {
        $user = User::factory()->create();
        $transaction = Transaction::factory()->create([
            'user_id' => $user->id,
            'description' => 'Grocery Store Purchase'
        ]);

        $response = $this->actingAs($user)
            ->get(route('transactions', ['search' => 'Grocery']));
            
        $response->assertSee('Grocery Store Purchase');
    }
}