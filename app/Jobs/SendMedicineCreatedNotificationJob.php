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
        public Medicine $medicine
    ) {}

    public function handle(): void
    {
        Log::info('Новий лікарський засіб додано до каталогу аптеки', [
            'medicine_id' => $this->medicine->id,
            'name' => $this->medicine->name,
            'owner_id' => $this->medicine->user_id,
        ]);
    }
}
