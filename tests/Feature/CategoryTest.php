<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_creates_lists_updates_and_deletes_a_category(): void
    {
        $this->post(route('categories.store'), ['name' => 'Higiene'])->assertRedirect(route('categories.index'));
        $this->get(route('categories.index'))->assertOk()->assertSee('Higiene');

        $category = Category::firstOrFail();
        $this->get(route('categories.edit', $category))->assertOk();
        $this->put(route('categories.update', $category), ['name' => 'Higiene'])->assertSessionHasNoErrors();
        $this->put(route('categories.update', $category), ['name' => 'Cuidados']);
        $this->assertDatabaseHas('categories', ['name' => 'Cuidados']);

        $this->delete(route('categories.destroy', $category));
        $this->assertModelMissing($category);
    }

    public function test_rejects_empty_and_duplicate_names(): void
    {
        Category::create(['name' => 'Higiene']);

        $this->post(route('categories.store'), ['name' => ''])->assertSessionHasErrors('name');
        $this->post(route('categories.store'), ['name' => 'Higiene'])->assertSessionHasErrors('name');
        $this->assertDatabaseCount('categories', 1);
    }

    public function test_does_not_delete_category_with_products(): void
    {
        $category = Category::create(['name' => 'Higiene']);
        $category->products()->create([
            'name' => 'Item', 'manufacturer' => 'Lab', 'batch' => '1',
            'expiration_date' => '2030-01-01', 'quantity' => 1, 'min_quantity' => 1, 'price' => 1,
        ]);

        $this->delete(route('categories.destroy', $category))->assertSessionHas('error');

        $this->assertModelExists($category);
        $this->assertDatabaseCount('products', 1);
    }

    public function test_deleted_products_still_protect_the_category(): void
    {
        $product = Product::factory()->create();
        $product->delete();

        $this->delete(route('categories.destroy', $product->category))->assertSessionHas('error');

        $this->assertModelExists($product->category);
    }

    public function test_database_restricts_deleting_a_used_category(): void
    {
        $product = Product::factory()->create();

        $this->expectException(QueryException::class);

        $product->category->delete();
    }
}
