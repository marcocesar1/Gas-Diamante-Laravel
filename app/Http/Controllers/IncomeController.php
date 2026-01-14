<?php

namespace App\Http\Controllers;

use App\Http\Requests\Income\StoreIncomeRequest;
use App\Http\Requests\Income\UpdateIncomeRequest;
use App\Services\IncomeService;
use App\Services\ProviderService;
use Illuminate\Http\Request;

class IncomeController extends Controller
{
    public function __construct(
        private IncomeService $incomeService,
        private ProviderService $providerService
    )
    {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filters = $request->all();
        $filters['withPagination'] = true;

        $incomes = $this->incomeService->findAll(
            filters: $filters
        );

        $providers = $this->providerService->findAll();

        return view('incomes.list', compact('incomes', 'providers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $providers = $this->providerService->findAll();

        return view('incomes.create', compact('providers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreIncomeRequest $request)
    {
        $this->incomeService->create($request->validated());

        return redirect()->route('incomes.index')->with('success', 'Ingreso creado exitosamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $income = $this->incomeService->findOne($id);

        if (!$income) {
            abort(404);
        }

        return view('incomes.show', compact('income'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $income = $this->incomeService->findOne($id);

        if (!$income) {
            abort(404);
        }

        $providers = $this->providerService->findAll();

        return view('incomes.edit', compact('income', 'providers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateIncomeRequest $request, string $id)
    {
        $this->incomeService->update($id, $request->validated());

        return redirect()->route('incomes.index')->with('success', 'Ingreso actualizado exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this->incomeService->delete($id);

        return redirect()->route('incomes.index')->with('success', 'Ingreso eliminado exitosamente');
    }
}
