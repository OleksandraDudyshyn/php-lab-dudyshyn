<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\ActiveSubstance;
use App\Models\Category;
use App\Models\Manufacturer;
use App\Models\Medicine;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MedicineViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_page_displays_medicines(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['name' => 'Антибіотики']);
        $manufacturer = Manufacturer::factory()->create(['name' => 'Дарниця']);

        Medicine::factory()
            ->for($user)
            ->for($category)
            ->for($manufacturer)
            ->create([
                'name' => 'Унікальний Тестовий Препарат',
            ]);

        $response = $this->actingAs($user)->get('/medicines');

        $response->assertStatus(200)
            ->assertSee('Унікальний Тестовий Препарат')
            ->assertSee('Антибіотики')
            ->assertSee('Додати препарат');
    }

    public function test_create_form_validates_input(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/medicines', [
            'name' => '',
            'price' => 'invalid',
            'is_prescription' => false,
        ]);

        $response->assertSessionHasErrors(['name', 'price', 'category_id', 'manufacturer_id']);
    }

    public function test_create_update_and_delete_medicine_via_forms(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $manufacturer = Manufacturer::factory()->create();
        $substances = ActiveSubstance::factory()->count(2)->create();

        $createResponse = $this->actingAs($user)->post('/medicines', [
            'category_id' => $category->id,
            'manufacturer_id' => $manufacturer->id,
            'name' => 'Ібупрофен Форте',
            'dosage' => '400 мг',
            'price' => 145.50,
            'stock_quantity' => 50,
            'is_prescription' => false,
            'active_substances' => $substances->pluck('id')->toArray(),
        ]);

        $createResponse->assertRedirect(route('medicines.index'))
            ->assertSessionHas('success');

        $medicine = Medicine::where('name', 'Ібупрофен Форте')->firstOrFail();

        $updateResponse = $this->actingAs($user)->put("/medicines/{$medicine->id}", [
            'category_id' => $category->id,
            'manufacturer_id' => $manufacturer->id,
            'name' => 'Ібупрофен Експрес',
            'dosage' => '400 мг',
            'price' => 160.00,
            'stock_quantity' => 45,
            'is_prescription' => false,
            'active_substances' => [$substances->first()->id],
        ]);

        $updateResponse->assertRedirect(route('medicines.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseHas('medicines', ['id' => $medicine->id, 'name' => 'Ібупрофен Експрес']);

        $deleteResponse = $this->actingAs($user)->delete("/medicines/{$medicine->id}");
        $deleteResponse->assertRedirect(route('medicines.index'));
        $this->assertDatabaseMissing('medicines', ['id' => $medicine->id]);
    }
}
