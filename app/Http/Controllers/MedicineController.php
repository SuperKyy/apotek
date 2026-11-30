<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMedicineRequest;
use App\Http\Requests\UpdateMedicineRequest;
use App\Models\Category;
use App\Models\Medicine;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class MedicineController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): Response
    {
        $medicines = Medicine::query()
            ->with('category')
            ->latest()
            ->get();

        $categories = Category::query()
            ->orderBy('name')
            ->get(['uuid', 'name']);

        return Inertia::render('medicines/Index', [
            'medicines' => $medicines,
            'categories' => $categories,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Medicine $medicine): Response
    {
        $medicine->load('category');

        return Inertia::render('medicines/Show', [
            'medicine' => $medicine,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMedicineRequest $request): RedirectResponse
    {
        Medicine::create($request->validated());

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Obat berhasil ditambahkan.',
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMedicineRequest $request, Medicine $medicine): RedirectResponse
    {
        $medicine->update($request->validated());

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Obat berhasil diperbarui.',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Medicine $medicine): RedirectResponse
    {
        $medicine->delete();

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Obat berhasil dihapus.',
        ]);
    }
}
