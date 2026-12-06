<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\MedicineService;
use App\Services\OrderService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class MedicineServiceTest extends TestCase
{
    private MedicineService $medicineService;

    private OrderService $orderService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->medicineService = new MedicineService;
        $this->orderService = new OrderService;
    }

    public function test_calculates_discounted_price_correctly(): void
    {
        $result = $this->medicineService->calculateDiscountedPrice(1000.00, 15.0);

        $this->assertSame(850.00, $result);
    }

    public function test_zero_discount_keeps_original_price(): void
    {
        $result = $this->medicineService->calculateDiscountedPrice(345.50, 0.0);

        $this->assertSame(345.50, $result);
    }

    public function test_throws_exception_for_discount_above_100_percent(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->medicineService->calculateDiscountedPrice(500.00, 120.0);
    }

    public function test_throws_exception_for_negative_discount(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->medicineService->calculateDiscountedPrice(500.00, -5.0);
    }

    public function test_order_total_is_calculated_from_price_and_quantity(): void
    {
        $total = $this->orderService->calculateTotal([
            ['unit_price' => 100.00, 'quantity' => 2],
            ['unit_price' => 49.50, 'quantity' => 1],
        ]);

        $this->assertSame(249.50, $total);
    }

    public function test_order_total_rejects_zero_quantity(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->orderService->calculateTotal([
            ['unit_price' => 100.00, 'quantity' => 0],
        ]);
    }
}
