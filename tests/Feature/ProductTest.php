<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
        $this->travelTo('2026-06-15 12:00:00');
    }

    private function data(array $overrides = []): array
    {
        return array_merge([
            'category_id' => Category::firstOrCreate(['name' => 'Geral'])->id,
            'name' => 'Produto Alfa',
            'manufacturer' => 'Lab Aurora',
            'batch' => 'L-001',
            'expiration_date' => '2027-06-15',
            'quantity' => 50,
            'min_quantity' => 10,
            'price' => 9.90,
        ], $overrides);
    }

    public function test_lists_products(): void
    {
        Product::create($this->data());

        $this->get(route('products.index'))->assertOk()->assertSee('Produto Alfa');
    }

    #[DataProvider('searchTerms')]
    public function test_searches_by_name_manufacturer_and_batch(string $term): void
    {
        Product::create($this->data());
        Product::create($this->data(['name' => 'Outro Item', 'manufacturer' => 'Lab Boreal', 'batch' => 'Z-999']));

        $this->get(route('products.index', ['search' => $term]))
            ->assertSee('Produto Alfa')
            ->assertDontSee('Outro Item');
    }

    public static function searchTerms(): array
    {
        return ['nome' => ['Alfa'], 'fabricante' => ['Aurora'], 'lote' => ['L-001']];
    }

    public function test_stores_a_valid_product(): void
    {
        $this->post(route('products.store'), $this->data())
            ->assertRedirect(route('products.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('products', ['name' => 'Produto Alfa', 'batch' => 'L-001']);
    }

    public function test_rejects_invalid_product(): void
    {
        $this->post(route('products.store'), $this->data(['name' => '', 'quantity' => -1, 'category_id' => 999]))
            ->assertSessionHasErrors(['name', 'quantity', 'category_id']);

        $this->assertDatabaseCount('products', 0);
    }

    public function test_updates_a_product(): void
    {
        $product = Product::create($this->data());

        $this->get(route('products.edit', $product))->assertOk()->assertSee('value="2027-06-15"', false);

        $this->put(route('products.update', $product), $this->data(['name' => 'Produto Beta']))
            ->assertRedirect(route('products.index'));

        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'Produto Beta']);
    }

    public function test_rejects_invalid_update(): void
    {
        $product = Product::create($this->data());

        $this->put(route('products.update', $product), $this->data(['price' => -5]))
            ->assertSessionHasErrors('price');

        $this->assertEquals(9.90, $product->fresh()->price);
    }

    public function test_deletes_a_product(): void
    {
        $product = Product::create($this->data());

        $this->delete(route('products.destroy', $product))->assertRedirect(route('products.index'));

        $this->assertSoftDeleted($product);
    }

    #[DataProvider('stockLevels')]
    public function test_low_stock_alert(int $quantity, bool $alert): void
    {
        Product::create($this->data(['quantity' => $quantity]));

        $response = $this->get(route('products.index'));

        $alert ? $response->assertSee('data-status="low"', false) : $response->assertDontSee('data-status="low"', false);
    }

    public static function stockLevels(): array
    {
        return ['abaixo' => [9, true], 'no mínimo' => [10, false], 'acima' => [11, false]];
    }

    #[DataProvider('expirationDates')]
    public function test_expiration_alerts(string $date, bool $expired, bool $soon): void
    {
        Product::create($this->data(['expiration_date' => $date]));

        $response = $this->get(route('products.index'));

        $expired ? $response->assertSee('data-status="expired"', false) : $response->assertDontSee('data-status="expired"', false);
        $soon ? $response->assertSee('data-status="soon"', false) : $response->assertDontSee('data-status="soon"', false);
    }

    public static function expirationDates(): array
    {
        return [
            'ontem' => ['2026-06-14', true, false],
            'hoje' => ['2026-06-15', false, true],
            'em 30 dias' => ['2026-07-15', false, true],
            'em 31 dias' => ['2026-07-16', false, false],
        ];
    }

    public function test_shows_validation_errors_in_portuguese(): void
    {
        $this->from(route('products.create'))
            ->followingRedirects()
            ->post(route('products.store'), $this->data(['name' => '', 'quantity' => -1]))
            ->assertSee('O campo nome do medicamento é obrigatório.')
            ->assertSee('O campo quantidade deve ser no mínimo 0.');
    }

    public function test_pagination_uses_bootstrap_in_portuguese(): void
    {
        foreach (range(1, 11) as $i) {
            Product::create($this->data(['batch' => "L-$i"]));
        }

        $this->get(route('products.index'))
            ->assertSee('page-item', false)
            ->assertSee('Mostrando')
            ->assertSee('Próxima');
    }

    #[DataProvider('filters')]
    public function test_filters_by_status_combined_with_search(string $status, string $expected): void
    {
        Product::create($this->data(['name' => 'Item Baixo', 'quantity' => 1]));
        Product::create($this->data(['name' => 'Item Vencendo', 'expiration_date' => '2026-06-20']));
        Product::create($this->data(['name' => 'Item Vencido', 'expiration_date' => '2026-06-01']));
        Product::create($this->data(['name' => 'Diferente', 'manufacturer' => 'Lab Boreal', 'quantity' => 1, 'expiration_date' => '2026-06-01']));

        $response = $this->get(route('products.index', ['status' => $status, 'search' => 'Item']))->assertDontSee('Diferente');

        foreach (['Item Baixo', 'Item Vencendo', 'Item Vencido'] as $name) {
            $name === $expected ? $response->assertSee($name) : $response->assertDontSee($name);
        }
    }

    public static function filters(): array
    {
        return [['estoque-baixo', 'Item Baixo'], ['vencendo', 'Item Vencendo'], ['vencidos', 'Item Vencido']];
    }

    public function test_sorts_by_column_and_ignores_unknown_column(): void
    {
        Product::create($this->data(['name' => 'Bravo', 'price' => 1]));
        Product::create($this->data(['name' => 'Alfa', 'price' => 2]));

        $this->get(route('products.index', ['sort' => 'name']))->assertSeeInOrder(['Alfa', 'Bravo']);
        $this->get(route('products.index', ['sort' => 'price', 'direction' => 'desc']))->assertSeeInOrder(['Alfa', 'Bravo']);
        $this->get(route('products.index', ['sort' => 'category']))->assertOk();
        $this->get(route('products.index', ['sort' => 'xyz']))->assertOk();
    }

    public function test_validity_labels(): void
    {
        foreach (['2026-06-14' => 'Vencido há 1 dia', '2026-06-15' => 'Vence hoje', '2026-07-18' => 'Vence em 33 dias', '2027-03-15' => 'Válido por 9 meses'] as $date => $label) {
            $this->assertSame($label, (new Product(['expiration_date' => $date]))->validityLabel());
        }
    }
}
