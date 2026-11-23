<?php

namespace Tests\Feature;

use App\Mail\OrderCreated;
use App\Models\Game;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class StoreCheckoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->artisan('migrate', [
            '--database' => 'audit',
            '--path' => 'database/migrations/audit',
            '--force' => true,
        ]);
    }

    public function test_guest_can_create_an_order_with_tax_server_and_email_and_view_demo_payment(): void
    {
        Mail::fake();
        $game = Game::where('slug', 'genshin-impact')->firstOrFail();
        $package = $game->packages()->where('name', '60 Genesis Crystal')->firstOrFail();
        $stockBefore = $package->stock;

        $this->get(route('game.show', $game->slug))
            ->assertOk()
            ->assertSee('Pilih server')
            ->assertSee('TW,HK,MO')
            ->assertSee('Harga yang ditampilkan belum termasuk pajak 11%')
            ->assertSee('Rp 14.414');

        $response = $this->post(route('orders.store', $game->slug), [
            'player_id' => '812345678',
            'server' => 'TW,HK,MO',
            'email' => 'buyer@example.test',
            'package' => $game->packages->search(fn ($item) => $item->id === $package->id),
            'payment_method' => 'GoPay',
        ])->assertRedirect();

        $order = \App\Models\Order::firstOrFail();
        $this->assertSame(14414, $order->original_amount);
        $this->assertSame(0, $order->discount_amount);
        $this->assertSame(1586, $order->tax_amount);
        $this->assertSame(16000, $order->amount);
        $this->assertSame('TW,HK,MO', $order->server);
        $this->assertSame('buyer@example.test', $order->email);
        $this->assertSame($stockBefore - 1, $package->fresh()->stock);
        $this->assertSame($order->transaction_id, \App\Models\Order::whereKey($order->id)->value('transaction_id'));
        $this->assertStringContainsString($order->transaction_id, $response->headers->get('Location'));

        $this->get(route('orders.payment', $order->transaction_id))
            ->assertOk()
            ->assertSee('Pembayaran melalui GoPay')
            ->assertSee('Bayar dengan GoPay')
            ->assertSee('Harga produk (belum pajak)')
            ->assertSee('Rp 14.414')
            ->assertSee('Rp 1.586')
            ->assertSee('Rp 16.000')
            ->assertSee('DEMO')
            ->assertSee('bukan kode pembayaran')
            ->assertDontSee('Diskon 11%');

        Mail::assertSent(OrderCreated::class, fn (OrderCreated $mail) => $mail->hasTo('buyer@example.test')
            && $mail->order->transaction_id === $order->transaction_id);
    }

    public function test_guest_cannot_checkout_hoyoverse_game_without_a_valid_server(): void
    {
        $this->from(route('game.show', 'honkai-star-rail'))
            ->post(route('orders.store', 'honkai-star-rail'), [
                'player_id' => '801234567',
                'server' => 'Asia 2',
                'email' => 'buyer@example.test',
                'package' => 0,
                'payment_method' => 'QRIS',
            ])
            ->assertRedirect(route('game.show', 'honkai-star-rail'))
            ->assertSessionHasErrors('server');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_email_transport_failure_keeps_order_and_shows_payment_details(): void
    {
        Mail::shouldReceive('to')
            ->once()
            ->with('buyer@example.test')
            ->andThrow(new TransportException('mail server unavailable'));

        $game = Game::where('slug', 'free-fire')->firstOrFail();
        $response = $this->post(route('orders.store', $game->slug), [
            'player_id' => '1234567890',
            'email' => 'buyer@example.test',
            'package' => 0,
            'payment_method' => 'QRIS',
        ]);
        $order = \App\Models\Order::firstOrFail();

        $response->assertRedirect(route('orders.payment', $order->transaction_id))
            ->assertSessionHas('warning');
        $this->get(route('orders.payment', $order->transaction_id))
            ->assertOk()
            ->assertSee('Pesanan berhasil dibuat, tetapi email belum terkirim')
            ->assertSee($order->transaction_id);
    }

    public function test_sample_order_seeding_reduces_stock_once(): void
    {
        $this->seed();
        $this->seed();

        $this->assertSame(
            99,
            Game::where('slug', 'genshin-impact')->firstOrFail()
                ->packages()->where('name', 'Blessing of the Welkin Moon')->value('stock')
        );
        $this->assertSame(
            99,
            Game::where('slug', 'honkai-star-rail')->firstOrFail()
                ->packages()->where('name', 'Express Supply Pass')->value('stock')
        );
        $this->assertSame(
            16000,
            Game::where('slug', 'genshin-impact')->firstOrFail()
                ->packages()->where('name', '60 Genesis Crystal')->value('price')
        );
        $this->assertSame(
            16000,
            Game::where('slug', 'honkai-star-rail')->firstOrFail()
                ->packages()->where('name', '60 Oneiric Shard')->value('price')
        );
    }
}
