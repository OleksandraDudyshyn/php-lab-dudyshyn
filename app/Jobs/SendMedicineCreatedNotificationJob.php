<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\Medicine;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendMedicineCreatedNotificationJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly Medicine $medicine
    ) {}

    public function handle(): void
    {
        Log::info('Створено новий лікарський засіб у каталозі аптеки', [
            'medicine_id' => $this->medicine->id,
            'name' => $this->medicine->name,
            'price' => $this->medicine->price,
        ]);
    }
}