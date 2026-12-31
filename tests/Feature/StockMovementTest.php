<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockMovementTest extends TestCase
{
    use RefreshDatabase;

    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create(['name' => 'Ana']));
        $this->product = Category::create(['name' => 'Geral'])->products()->create($this->data());
    }

    private function data(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Item', 'manufacturer' => 'Lab', 'batch' => '1', 'expiration_date' => '2030-01-01',
            'quantity' => 10, 'min_quantity' => 1, 'price' => 1,
        ], $overrides);
    }

    private function move(string $type, int $quantity)
    {
        return $this->post(route('products.movements.store', $this->product), compact('type', 'quantity') + ['reason' => 'Teste']);
    }

    public function test_entry_and_exit_update_stock_and_history(): void
    {
        $this->move('in', 5)->assertSessionHasNoErrors();
        $this->move('out', 15)->assertSessionHasNoErrors();

        $this->assertSame(0, $this->product->fresh()->quantity);
        $this->assertDatabaseCount('stock_movements', 2);
        $this->get(route('products.movements.index', $this->product))->assertOk()->assertSee('Entrada')->assertSee('Saída')->assertSee('Ana');
    }

    public function test_exit_cannot_exceed_stock(): void
    {
        $this->move('out', 11)->assertSessionHasErrors('quantity');

        $this->assertSame(10, $this->product->fresh()->quantity);
        $this->assertDatabaseCount('stock_movements', 0);
    }

    public function test_rejects_zero_quantity(): void
    {
        $this->move('in', 0)->assertSessionHasErrors('quantity');
        $this->assertDatabaseCount('stock_movements', 0);
    }

    public function test_new_product_records_initial_stock_and_edit_keeps_it(): void
    {
        $data = $this->data(['name' => 'Novo', 'category_id' => $this->product->category_id]);
        $this->post(route('products.store'), $data);
        $new = Product::where('name', 'Novo')->firstOrFail();
        $this->assertDatabaseHas('stock_movements', ['product_id' => $new->id, 'quantity' => 10, 'reason' => 'Estoque inicial']);

        $this->get(route('products.edit', $new))->assertOk();
        $this->put(route('products.update', $new), ['quantity' => 999] + $data)->assertSessionHasNoErrors();
        $this->assertSame(10, $new->fresh()->quantity);
    }

    public function test_deleting_a_product_keeps_read_only_history(): void
    {
        $this->move('in', 5);

        $this->delete(route('products.destroy', $this->product));

        $this->assertSoftDeleted($this->product);
        $this->assertDatabaseCount('stock_movements', 1);
        $this->get(route('products.index'))->assertDontSee('Item');
        $this->get(route('products.trashed'))->assertOk()->assertSee('Item');
        $this->get(route('products.movements.index', $this->product))->assertOk()->assertSee('somente leitura');
        $this->move('in', 1)->assertNotFound();
    }

    public function test_restores_a_deleted_product_with_stock_and_history(): void
    {
        $this->move('in', 5);
        $this->product->delete();

        $this->patch(route('products.restore', $this->product))->assertRedirect(route('products.trashed'));

        $this->assertNotSoftDeleted($this->product);
        $this->assertSame(15, $this->product->fresh()->quantity);
        $this->assertDatabaseCount('stock_movements', 1);
        $this->get(route('products.index'))->assertSee('Item');
        $this->move('out', 1)->assertSessionHasNoErrors();
    }
}
