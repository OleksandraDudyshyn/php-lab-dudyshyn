<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Prescription\StorePrescriptionRequest;
use App\Models\Prescription;
use App\Services\PrescriptionService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class PrescriptionController extends Controller
{
    public function __construct(
        private readonly PrescriptionService $prescriptionService
    ) {}

    public function index(): View
    {
        $prescriptions = $this->prescriptionService->getAll();

        return view('prescriptions.index', compact('prescriptions'));
    }

    public function create(): View
    {
        return view('prescriptions.create', $this->prescriptionService->getFormOptions());
    }

    public function store(StorePrescriptionRequest $request): RedirectResponse
    {
        $this->prescriptionService->createPrescription($request->validated());

        return redirect()->route('prescriptions.index')->with('success', 'Електронний рецепт додано!');
    }

    public function destroy(Prescription $prescription): RedirectResponse
    {
        $this->prescriptionService->deletePrescription($prescription);

        return redirect()->route('prescriptions.index')->with('success', 'Рецепт видалено!');
    }
}
