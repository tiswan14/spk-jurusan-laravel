<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCriterionRequest;
use App\Http\Requests\UpdateCriterionRequest;
use App\Models\Criterion;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CriterionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $kriteria = Criterion::latest()->get();

        return view(
            'dashboard.kriteria.index',
            compact('kriteria'),
        );
    }

    /**
     * Show the form for creating a new resource.
     */


    /**
     * Store a newly created resource in storage.
     */
    public function store(
        StoreCriterionRequest $request,
    ): RedirectResponse {

        Criterion::create(
            $request->validated(),
        );

        return redirect()
            ->route('dashboard.kriteria.index')
            ->with('success', 'Kriteria berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(
        Criterion $criterion,
    ): View {

        return view(
            'dashboard.kriteria.edit',
            compact('criterion'),
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        UpdateCriterionRequest $request,
        Criterion $criterion,
    ): RedirectResponse {

        $validated = $request->validated();

        $criterion->update(
            $validated,
        );

        return redirect()
            ->route('dashboard.kriteria.index')
            ->with('success', 'Kriteria berhasil diperbarui');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(
        Criterion $criterion,
    ): RedirectResponse {

        $criterion->delete();

        return redirect()
            ->route('dashboard.kriteria.index')
            ->with('success', 'Kriteria berhasil dihapus');
    }
}