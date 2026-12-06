<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PrescriptionController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $prescriptions = Prescription::with(['user:id,name', 'medicine:id,name,dosage'])->orderByDesc('id')->get();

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

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'medicine_id' => ['required', 'integer', 'exists:medicines,id'],
            'prescription_code' => ['required', 'string', 'unique:prescriptions,prescription_code'],
            'doctor_name' => ['required', 'string', 'max:255'],
            'issue_date' => ['required', 'date'],
            'expiry_date' => ['required', 'date', 'after:issue_date'],
        ]);

        $prescription = Prescription::create($validated);

        if ($request->wantsJson()) {
            return response()->json(['status' => 'created', 'data' => $prescription->load(['user:id,name', 'medicine:id,name,dosage'])], 201);
        }

        return redirect()->route('prescriptions.index')->with('success', 'Електронний рецепт додано!');
    }

    public function destroy(Prescription $prescription): RedirectResponse
    {
        $prescription->delete();

        return redirect()->route('prescriptions.index')->with('success', 'Рецепт видалено!');
    }
}
