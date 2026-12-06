<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Prescription\StorePrescriptionRequest;
use App\Models\Medicine;
use App\Models\Prescription;
use App\Models\User;
use App\Services\PrescriptionService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PrescriptionController extends Controller
{
    public function __construct(
        private readonly PrescriptionService $prescriptionService
    ) {}

    public function index(Request $request): View|JsonResponse
    {
        $prescriptions = $this->prescriptionService->getAll();

        if ($request->wantsJson()) {
            return response()->json(['status' => 'success', 'data' => $prescriptions], 200);
        }

        return view('prescriptions.index', compact('prescriptions'));
    }

    public function create(): View
    {
        $users = User::orderBy('name')->get();
        $medicines = Medicine::orderBy('name')->get();

        return view('prescriptions.create', compact('users', 'medicines'));
    }

    public function store(StorePrescriptionRequest $request): RedirectResponse|JsonResponse
    {
        $prescription = $this->prescriptionService->create($request->validated());

        if ($request->wantsJson()) {
            return response()->json(['status' => 'created', 'data' => $prescription], 201);
        }

        return redirect()->route('prescriptions.index')
            ->with('success', 'Електронний рецепт додано!');
    }

    public function destroy(Prescription $prescription): RedirectResponse
    {
        $this->prescriptionService->delete($prescription);

        return redirect()->route('prescriptions.index')
            ->with('success', 'Рецепт видалено!');
    }
}