<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Jobs\SendMedicineCreatedNotificationJob;
use App\Jobs\SendOrderCreatedNotificationJob;
use App\Models\ActiveSubstance;
use App\Models\Category;
use App\Models\Manufacturer;
use App\Models\Medicine;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class MedicineCrudRefactoringTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_medicine_with_substances_and_dispatch_job(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $category = Category::factory()->create();
        $manufacturer = Manufacturer::factory()->create();
        $substances = ActiveSubstance::factory()->count(2)->create();

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/v1/medicines', [
            'category_id' => $category->id,
            'manufacturer_id' => $manufacturer->id,
            'name' => 'Парацетамол Експрес',
            'dosage' => '500 мг',
            'price' => 89.90,
            'stock_quantity' => 40,
            'is_prescription' => false,
            'active_substances' => $substances->pluck('id')->toArray(),
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'Парацетамол Експрес')
            ->assertJsonPath('data.owner_id', $user->id)
            ->assertJsonCount(2, 'data.active_substances');

        $this->assertDatabaseHas('medicines', [
            'name' => 'Парацетамол Експрес',
            'user_id' => $user->id,
        ]);

        $this->assertDatabaseCount('active_substance_medicine', 2);

        Queue::assertPushed(
            SendMedicineCreatedNotificationJob::class,
            fn (SendMedicineCreatedNotificationJob $job): bool => $job->medicine->name === 'Парацетамол Експрес'
        );
    }

    public function test_web_and_api_controllers_produce_identical_database_state(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $category = Category::factory()->create();
        $manufacturer = Manufacturer::factory()->create();

        $payload = fn (string $name): array => [
            'category_id' => $category->id,
            'manufacturer_id' => $manufacturer->id,
            'name' => $name,
            'dosage' => '400 мг',
            'price' => 150.00,
            'stock_quantity' => 25,
            'is_prescription' => false,
        ];

        // 1. Створення через Web-маршрут (сесійна автентифікація)
        $webResponse = $this->actingAs($user)->post('/medicines', $payload('Ібупрофен через Web'));

        $webResponse->assertRedirect(route('medicines.index'));

        // 2. Створення через API-маршрут (токен Sanctum)
        Sanctum::actingAs($user);

        $apiResponse = $this->postJson('/api/v1/medicines', $payload('Ібупрофен через API'));

        $apiResponse->assertStatus(201);

        $this->assertDatabaseCount('medicines', 2);

        $webMedicine = Medicine::where('name', 'Ібупрофен через Web')->firstOrFail();
        $apiMedicine = Medicine::where('name', 'Ібупрофен через API')->firstOrFail();

        // Обидва контролери використовують один MedicineService, тож стан БД ідентичний
        foreach (['user_id', 'category_id', 'manufacturer_id', 'dosage', 'price', 'stock_quantity', 'is_prescription'] as $field) {
            $this->assertEquals($webMedicine->{$field}, $apiMedicine->{$field}, "Поле {$field} відрізняється");
        }

        Queue::assertPushed(SendMedicineCreatedNotificationJob::class, 2);
    }

    public function test_order_is_created_in_transaction_with_total_and_dispatches_job(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $first = Medicine::factory()->create(['price' => 100.00]);
        $second = Medicine::factory()->create(['price' => 49.50]);

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/v1/orders', [
            'items' => [
                ['medicine_id' => $first->id, 'quantity' => 2],
                ['medicine_id' => $second->id, 'quantity' => 1],
            ],
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.user_id', $user->id)
            ->assertJsonPath('data.total_amount', 249.5);

        $this->assertDatabaseCount('order_items', 2);

        Queue::assertPushed(SendOrderCreatedNotificationJob::class);
    }
}
