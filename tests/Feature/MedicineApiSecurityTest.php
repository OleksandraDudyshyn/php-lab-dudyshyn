<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Manufacturer;
use App\Models\Medicine;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class MedicineApiSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_cannot_create_medicine_via_api(): void
    {
        $response = $this->postJson('/api/v1/medicines', [
            'name' => 'Test Medicine',
        ]);

        $response->assertStatus(401);
    }

    public function test_user_cannot_delete_another_users_medicine_via_api(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $category = Category::factory()->create();
        $manufacturer = Manufacturer::factory()->create();

        $medicine = Medicine::factory()->create([
            'user_id' => $owner->id,
            'category_id' => $category->id,
            'manufacturer_id' => $manufacturer->id,
        ]);

        Sanctum::actingAs($intruder);

        $response = $this->deleteJson("/api/v1/medicines/{$medicine->id}");

        $response->assertStatus(403);
    }

    public function test_owner_can_create_update_and_delete_medicine_via_api(): void
    {
        $owner = User::factory()->create();
        $category = Category::factory()->create();
        $manufacturer = Manufacturer::factory()->create();

        Sanctum::actingAs($owner);

        $createResponse = $this->postJson('/api/v1/medicines', [
            'category_id' => $category->id,
            'manufacturer_id' => $manufacturer->id,
            'name' => 'Аспірин Кардіо',
            'dosage' => '100 мг',
            'price' => 120.50,
            'stock_quantity' => 25,
            'is_prescription' => false,
        ]);

        $createResponse->assertStatus(201)
            ->assertJsonPath('data.owner_id', $owner->id);

        $medicineId = $createResponse->json('data.id');

        $this->putJson("/api/v1/medicines/{$medicineId}", [
            'category_id' => $category->id,
            'manufacturer_id' => $manufacturer->id,
            'name' => 'Аспірин Кардіо Форте',
            'dosage' => '100 мг',
            'price' => 135.00,
            'stock_quantity' => 20,
            'is_prescription' => false,
        ])->assertStatus(200);

        $this->deleteJson("/api/v1/medicines/{$medicineId}")
            ->assertStatus(200);
    }

    public function test_guest_is_redirected_to_login_when_accessing_create_page(): void
    {
        $response = $this->get('/medicines/create');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_cannot_edit_another_users_medicine_via_web(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $category = Category::factory()->create();
        $manufacturer = Manufacturer::factory()->create();

        $medicine = Medicine::factory()->create([
            'user_id' => $owner->id,
            'category_id' => $category->id,
            'manufacturer_id' => $manufacturer->id,
        ]);

        $response = $this->actingAs($intruder)
            ->get("/medicines/{$medicine->id}/edit");

        $response->assertStatus(403);
    }
}
