<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUnitRequest;
use App\Http\Requests\UpdateUnitRequest;
use App\Models\Item;
use App\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class UnitController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Units/Index', [
            'units' => Unit::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreUnitRequest $request): RedirectResponse
    {
Unit::create($request->validated());

        return back()->with('success', 'Satuan berhasil ditambahkan.');
    }

    public function update(UpdateUnitRequest $request, Unit $unit): RedirectResponse
    {
$unit->update($request->validated());

        return back()->with('success', 'Satuan berhasil diperbarui.');
    }

    public function destroy(Unit $unit): RedirectResponse
    {
$unit->delete();

        return back()->with('success', 'Satuan berhasil dihapus.');
    }
}
