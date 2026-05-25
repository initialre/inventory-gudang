<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\StockMasuk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockMasukApprovalTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_stock_masuk_is_approved_without_manual_approval(): void
    {
        $user = User::factory()->create([
            'permissions' => ['input_stock' => true],
        ]);
        $barang = Barang::create([
            'name' => 'Gula Pasir',
            'unit' => 'kg',
        ]);

        $this->actingAs($user)
            ->post(route('inventory.stock-masuks.store'), [
                'existing_barang_id' => $barang->id,
                'quantity' => 10,
                'price_per_unit' => 12000,
                'entry_date' => '2026-05-23',
            ])
            ->assertRedirect(route('inventory.stock-masuks.index'));

        $stockMasuk = StockMasuk::first();

        $this->assertSame('approved', $stockMasuk->status);
        $this->assertSame($user->id, $stockMasuk->approved_by);
        $this->assertNotNull($stockMasuk->approved_at);
        $this->assertNull($stockMasuk->pending_changes);
    }

    public function test_stock_masuk_edit_by_regular_input_user_waits_for_approval(): void
    {
        $user = User::factory()->create([
            'permissions' => ['input_stock' => true],
        ]);
        $barang = Barang::create([
            'name' => 'Gula Pasir',
            'unit' => 'kg',
        ]);
        $stockMasuk = StockMasuk::create([
            'barang_id' => $barang->id,
            'quantity' => 10,
            'price_per_unit' => 12000,
            'total_price' => 120000,
            'entry_date' => '2026-05-23',
            'user_id' => $user->id,
            'status' => 'approved',
            'approved_by' => $user->id,
            'approved_at' => now(),
        ]);

        $this->actingAs($user)
            ->put(route('inventory.stock-masuks.update', $stockMasuk), [
                'quantity' => 12,
                'price_per_unit' => 12500,
            ])
            ->assertRedirect(route('inventory.stock-masuks.index'));

        $stockMasuk->refresh();

        $this->assertSame('approved', $stockMasuk->status);
        $this->assertSame(10, $stockMasuk->quantity);
        $this->assertSame(12, $stockMasuk->pending_changes['quantity']);
        $this->assertSame(150000, $stockMasuk->pending_changes['total_price']);
    }

    public function test_once_approver_applies_pending_edit_changes(): void
    {
        $editor = User::factory()->create([
            'permissions' => ['input_stock' => true],
        ]);
        $approver = User::factory()->create([
            'permissions' => ['approve_stock_once' => true],
        ]);
        $barang = Barang::create([
            'name' => 'Gula Pasir',
            'unit' => 'kg',
        ]);
        $stockMasuk = StockMasuk::create([
            'barang_id' => $barang->id,
            'quantity' => 10,
            'price_per_unit' => 12000,
            'total_price' => 120000,
            'entry_date' => '2026-05-23',
            'user_id' => $editor->id,
            'status' => 'approved',
            'approved_by' => $editor->id,
            'approved_at' => now(),
            'pending_changes' => [
                '_original_status' => 'approved',
                '_edited_by' => $editor->id,
                'quantity' => 12,
                'total_price' => 144000,
            ],
        ]);

        $this->actingAs($approver)
            ->put(route('inventory.stock-masuks.update', $stockMasuk), [
                'status' => 'approved',
            ])
            ->assertRedirect();

        $stockMasuk->refresh();

        $this->assertSame('approved', $stockMasuk->status);
        $this->assertSame(12, $stockMasuk->quantity);
        $this->assertSame('approved', $stockMasuk->approval_action);
        $this->assertSame($approver->id, $stockMasuk->approved_by);
        $this->assertNull($stockMasuk->pending_changes);
    }

    public function test_once_approver_rejects_pending_edit_changes(): void
    {
        $editor = User::factory()->create([
            'permissions' => ['input_stock' => true],
        ]);
        $approver = User::factory()->create([
            'permissions' => ['approve_stock_once' => true],
        ]);
        $barang = Barang::create([
            'name' => 'Gula Pasir',
            'unit' => 'kg',
        ]);
        $stockMasuk = StockMasuk::create([
            'barang_id' => $barang->id,
            'quantity' => 10,
            'price_per_unit' => 12000,
            'total_price' => 120000,
            'entry_date' => '2026-05-23',
            'user_id' => $editor->id,
            'status' => 'approved',
            'approved_by' => null,
            'approved_at' => null,
            'pending_changes' => [
                '_original_status' => 'approved',
                '_edited_by' => $editor->id,
                'quantity' => 12,
                'total_price' => 144000,
            ],
        ]);

        $this->actingAs($approver)
            ->put(route('inventory.stock-masuks.update', $stockMasuk), [
                'status' => 'rejected',
            ])
            ->assertRedirect();

        $stockMasuk->refresh();

        $this->assertSame('approved', $stockMasuk->status);
        $this->assertSame(10, $stockMasuk->quantity);
        $this->assertSame('rejected', $stockMasuk->approval_action);
        $this->assertSame($approver->id, $stockMasuk->approved_by);
        $this->assertNull($stockMasuk->pending_changes);
    }

    public function test_once_approver_edit_waits_for_approval(): void
    {
        $approver = User::factory()->create([
            'permissions' => ['approve_stock_once' => true],
        ]);
        $barang = Barang::create([
            'name' => 'Gula Pasir',
            'unit' => 'kg',
        ]);
        $stockMasuk = StockMasuk::create([
            'barang_id' => $barang->id,
            'quantity' => 10,
            'price_per_unit' => 12000,
            'total_price' => 120000,
            'entry_date' => '2026-05-23',
            'user_id' => $approver->id,
            'status' => 'approved',
            'approved_by' => $approver->id,
            'approved_at' => now(),
        ]);

        $this->actingAs($approver)
            ->put(route('inventory.stock-masuks.update', $stockMasuk), [
                'quantity' => 12,
                'price_per_unit' => 12500,
            ])
            ->assertRedirect(route('inventory.stock-masuks.index'));

        $stockMasuk->refresh();

        $this->assertSame('approved', $stockMasuk->status);
        $this->assertSame(10, $stockMasuk->quantity);
        $this->assertNull($stockMasuk->approval_action);
        $this->assertNull($stockMasuk->approved_by);
        $this->assertSame($approver->id, $stockMasuk->pending_changes['_edited_by']);
        $this->assertTrue($stockMasuk->pending_changes['_requires_repeat_approval']);
        $this->assertSame(12, $stockMasuk->pending_changes['quantity']);
        $this->assertSame(150000, $stockMasuk->pending_changes['total_price']);
    }

    public function test_once_approver_cannot_approve_edit_from_once_approver(): void
    {
        $editor = User::factory()->create([
            'permissions' => ['approve_stock_once' => true],
        ]);
        $approver = User::factory()->create([
            'permissions' => ['approve_stock_once' => true],
        ]);
        $barang = Barang::create([
            'name' => 'Gula Pasir',
            'unit' => 'kg',
        ]);
        $stockMasuk = StockMasuk::create([
            'barang_id' => $barang->id,
            'quantity' => 10,
            'price_per_unit' => 12000,
            'total_price' => 120000,
            'entry_date' => '2026-05-23',
            'user_id' => $editor->id,
            'status' => 'approved',
            'approved_by' => null,
            'approved_at' => null,
            'pending_changes' => [
                '_original_status' => 'approved',
                '_edited_by' => $editor->id,
                '_requires_repeat_approval' => true,
                'quantity' => 12,
                'total_price' => 144000,
            ],
        ]);

        $this->actingAs($approver)
            ->put(route('inventory.stock-masuks.update', $stockMasuk), [
                'status' => 'approved',
            ])
            ->assertRedirect();

        $stockMasuk->refresh();

        $this->assertSame('approved', $stockMasuk->status);
        $this->assertSame(10, $stockMasuk->quantity);
        $this->assertNull($stockMasuk->approval_action);
        $this->assertNull($stockMasuk->approved_by);
        $this->assertNotNull($stockMasuk->pending_changes);
    }

    public function test_repeat_approver_applies_pending_edit_changes(): void
    {
        $editor = User::factory()->create([
            'permissions' => ['input_stock' => true],
        ]);
        $onceApprover = User::factory()->create([
            'permissions' => ['approve_stock_once' => true],
        ]);
        $repeatApprover = User::factory()->create([
            'permissions' => ['approve_stock_repeat' => true],
        ]);
        $barang = Barang::create([
            'name' => 'Gula Pasir',
            'unit' => 'kg',
        ]);
        $stockMasuk = StockMasuk::create([
            'barang_id' => $barang->id,
            'quantity' => 10,
            'price_per_unit' => 12000,
            'total_price' => 120000,
            'entry_date' => '2026-05-23',
            'user_id' => $editor->id,
            'status' => 'approved',
            'approved_by' => null,
            'approved_at' => null,
            'approval_action' => null,
            'pending_changes' => [
                '_original_status' => 'approved',
                '_edited_by' => $editor->id,
                'quantity' => 12,
                'total_price' => 144000,
            ],
        ]);

        $this->actingAs($repeatApprover)
            ->put(route('inventory.stock-masuks.update', $stockMasuk), [
                'status' => 'approved',
            ])
            ->assertRedirect();

        $stockMasuk->refresh();

        $this->assertSame('approved', $stockMasuk->status);
        $this->assertSame(12, $stockMasuk->quantity);
        $this->assertSame('approved', $stockMasuk->approval_action);
        $this->assertSame($repeatApprover->id, $stockMasuk->approved_by);
        $this->assertNull($stockMasuk->pending_changes);
    }
}
