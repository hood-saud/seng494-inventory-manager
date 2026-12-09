<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InventoryTest extends TestCase
{
    use RefreshDatabase;

    private function supplier(): Supplier
    {
        return Supplier::create(['name' => 'Test Supplier', 'email' => 'supplier@example.com', 'phone' => '0501111111']);
    }

    private function data(array $changes = []): array
    {
        return array_replace(['name' => 'Test product', 'sku' => 'TEST-001', 'description' => 'Example', 'price' => '19.95', 'quantity' => 6, 'supplier_id' => $this->supplier()->id], $changes);
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    public function test_guests_cannot_read_or_modify_inventory(): void
    {
        foreach (['/products', '/products/create', '/suppliers', '/suppliers/create'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
        $this->post('/products', $this->data())->assertRedirect('/login');
        $this->assertDatabaseCount('products', 0);
    }

    public function test_regular_user_can_browse_but_cannot_access_any_admin_action(): void
    {
        $product = Product::create($this->data());
        $supplier = $product->supplier;
        $this->actingAs(User::factory()->create());
        foreach (['/products', '/products/'.$product->id, '/suppliers', '/suppliers/'.$supplier->id] as $url) {
            $this->get($url)->assertOk();
        }
        foreach (['/products/create', '/products/'.$product->id.'/edit', '/products/'.$product->id.'/delete',
            '/suppliers/create', '/suppliers/'.$supplier->id.'/edit', '/suppliers/'.$supplier->id.'/delete'] as $url) {
            $this->get($url)->assertForbidden();
        }
        $this->post('/products', $product->toArray())->assertForbidden();
        $this->put('/products/'.$product->id, ['quantity' => 0])->assertForbidden();
        $this->delete('/products/'.$product->id)->assertForbidden();
        $this->post('/suppliers', ['name' => 'Injected'])->assertForbidden();
        $this->put('/suppliers/'.$supplier->id, ['name' => 'Injected'])->assertForbidden();
        $this->delete('/suppliers/'.$supplier->id)->assertForbidden();
        $this->assertDatabaseHas('products', ['id' => $product->id, 'quantity' => 6]);
    }

    public function test_admin_completes_product_crud_and_deletion_get_is_safe(): void
    {
        $this->actingAs($this->admin());
        $data = $this->data();
        $this->get('/products/create')->assertOk();
        $this->post('/products', $data)->assertSessionHasNoErrors()->assertRedirect();
        $product = Product::firstOrFail();
        $this->get('/products/'.$product->id.'/edit')->assertOk();
        $this->put('/products/'.$product->id, array_replace($data, ['name' => 'Updated product', 'quantity' => 10]))->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'Updated product', 'quantity' => 10]);
        $this->get('/products/'.$product->id.'/delete')->assertOk();
        $this->assertDatabaseCount('products', 1);
        $this->delete('/products/'.$product->id)->assertRedirect('/products');
        $this->assertDatabaseCount('products', 0);
    }

    public function test_admin_supplier_crud_and_relationship_deletion_rule(): void
    {
        $this->actingAs($this->admin());
        $data = ['name' => 'New Supplier', 'email' => 'new@example.com', 'phone' => '0501234567'];
        $this->get('/suppliers/create')->assertOk();
        $this->post('/suppliers', $data)->assertSessionHasNoErrors()->assertRedirect();
        $supplier = Supplier::firstOrFail();
        $this->get('/suppliers/'.$supplier->id.'/edit')->assertOk();
        $this->put('/suppliers/'.$supplier->id, array_replace($data, ['name' => 'Updated Supplier']))->assertSessionHasNoErrors();
        $product = Product::create($this->data(['supplier_id' => $supplier->id]));
        $this->delete('/suppliers/'.$supplier->id)->assertSessionHas('error');
        $this->assertDatabaseHas('suppliers', ['id' => $supplier->id, 'name' => 'Updated Supplier']);
        $product->delete();
        $this->delete('/suppliers/'.$supplier->id)->assertRedirect('/suppliers');
        $this->assertDatabaseMissing('suppliers', ['id' => $supplier->id]);
    }

    public function test_invalid_fields_and_missing_supplier_preserve_old_input(): void
    {
        $this->actingAs($this->admin());
        $this->from('/products/create')->post('/products', $this->data(['quantity' => -1, 'price' => '1.234', 'supplier_id' => 999999]))
            ->assertRedirect('/products/create')->assertSessionHasErrors(['quantity', 'price', 'supplier_id'])
            ->assertSessionHasInput('name', 'Test product');
        $this->assertDatabaseCount('products', 0);
    }

    public function test_duplicate_sku_rejected_but_unchanged_sku_allowed_on_update(): void
    {
        $this->actingAs($this->admin());
        $data = $this->data();
        $product = Product::create($data);
        $this->post('/products', $data)->assertSessionHasErrors('sku');
        $this->put('/products/'.$product->id, array_replace($data, ['quantity' => 4]))->assertSessionHasNoErrors();
        $this->assertDatabaseCount('products', 1);
    }

    public function test_products_and_suppliers_are_paginated_and_search_returns_a_partial(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::factory()->create());
        $response = $this->get('/products');
        $response->assertOk()->assertViewHas('products', fn ($p) => $p->count() === 12 && $p->total() === 26);
        $this->get('/products?page=2')->assertOk()->assertViewHas('products', fn ($p) => $p->currentPage() === 2 && $p->count() === 12);
        $this->get('/products?q=Notebook', ['X-Requested-With' => 'XMLHttpRequest'])->assertOk()->assertSee('A5 Notebook')->assertDontSee('Wireless Mouse')->assertDontSee('<!doctype html>', false);
        for ($i = 0; $i < 11; $i++) {
            $this->supplier();
        }
        $this->get('/suppliers')->assertViewHas('suppliers', fn ($p) => $p->count() === 12 && $p->total() === 14);
    }

    public function test_relationships_and_foreign_keys_work(): void
    {
        $product = Product::create($this->data());
        $supplier = $product->supplier;
        $this->assertTrue($supplier->products->contains($product));
        $this->expectException(QueryException::class);
        $supplier->delete();
    }

    public function test_upload_replace_and_delete_use_storage_and_cleanup_old_files(): void
    {
        Storage::fake('local');
        $this->actingAs($this->admin());
        $data = $this->data();
        $this->post('/products', $data + ['image' => UploadedFile::fake()->image('cover.png')])->assertSessionHasNoErrors();
        $product = Product::firstOrFail();
        $old = $product->image_path;
        Storage::disk('local')->assertExists($old);
        $this->get('/products/'.$product->id.'/image')->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->put('/products/'.$product->id, $data + ['image' => UploadedFile::fake()->image('replacement.jpg')])->assertSessionHasNoErrors();
        $product->refresh();
        Storage::disk('local')->assertMissing($old);
        Storage::disk('local')->assertExists($product->image_path);
        $this->delete('/products/'.$product->id);
        Storage::disk('local')->assertMissing($product->image_path);
    }

    public function test_non_images_and_oversized_images_are_rejected(): void
    {
        Storage::fake('local');
        $this->actingAs($this->admin());
        $data = $this->data();
        $this->post('/products', $data + ['image' => UploadedFile::fake()->create('script.php', 1, 'text/x-php')])->assertSessionHasErrors('image');
        $this->post('/products', $data + ['image' => UploadedFile::fake()->image('big.png')->size(2049)])->assertSessionHasErrors('image');
        $this->assertDatabaseCount('products', 0);
        $this->assertCount(0, Storage::disk('local')->allFiles());
    }

    public function test_stored_html_is_escaped_and_sql_payloads_do_not_change_data(): void
    {
        $this->actingAs($this->admin());
        $product = Product::create($this->data(['name' => '<script>alert(1)</script>']));
        $this->get('/products/'.$product->id)->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)->assertDontSee('<script>alert(1)</script>', false);
        $this->get('/products?q='.urlencode("' OR 1=1 --"))->assertOk()->assertViewHas('products', fn ($p) => $p->total() === 0);
        $this->assertDatabaseCount('products', 1);
    }

    public function test_registration_cannot_choose_admin_role_and_password_is_hashed(): void
    {
        $this->post('/register', ['name' => 'Reader', 'email' => 'reader@example.com', 'password' => 'a-long-password-123',
            'password_confirmation' => 'a-long-password-123', 'role' => 'admin'])->assertSessionHasNoErrors();
        $user = User::where('email', 'reader@example.com')->firstOrFail();
        $this->assertSame('user', $user->role);
        $this->assertNotSame('a-long-password-123', $user->password);
        $this->assertTrue(password_verify('a-long-password-123', $user->password));
    }

    public function test_invalid_password_bytes_are_validation_errors_not_server_errors(): void
    {
        foreach ([str_repeat('a', 73), "valid-long\0password"] as $password) {
            $this->post('/register', ['name' => 'Reader', 'email' => 'reader@example.com', 'password' => $password, 'password_confirmation' => $password])->assertSessionHasErrors('password');
        }
        $this->assertDatabaseCount('users', 0);
    }

    public function test_missing_records_and_image_paths_fail_safely(): void
    {
        $this->actingAs($this->admin());
        $this->get('/products/999999')->assertNotFound();
        $this->get('/suppliers/999999')->assertNotFound();
        $product = Product::create($this->data());
        $this->get('/products/'.$product->id.'/image')->assertNotFound();
    }

    public function test_supplier_filter_and_low_stock_filter_are_combined(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::factory()->create());
        $supplier = Supplier::firstOrFail();
        $this->get('/products?supplier_id='.$supplier->id.'&stock=low')->assertOk()->assertViewHas('products',
            fn ($p) => $p->every(fn ($product) => $product->supplier_id === $supplier->id && $product->quantity <= 5));
    }

    public function test_seeders_are_repeatable_and_do_not_create_default_accounts(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);
        $this->assertDatabaseCount('products',26);
        $this->assertDatabaseCount('suppliers',3);
        $this->assertDatabaseCount('users',0);
    }
}
