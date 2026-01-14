<?php

namespace App\Http\Controllers;

use App\Http\Requests\Expense\StoreExpenseRequest;
use App\Http\Requests\Expense\UpdateExpenseRequest;
use App\Http\Requests\Income\StoreIncomeRequest;
use App\Http\Requests\Income\UpdateIncomeRequest;
use App\Services\ExpenseService;
use App\Services\ProviderService;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function __construct(
        private ExpenseService $expense,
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

        $expenses = $this->expense->findAll(
            filters: $filters
        );

        $providers = $this->providerService->findAll();

        return view('expenses.list', compact('expenses', 'providers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $providers = $this->providerService->findAll();

        return view('expenses.create', compact('providers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreExpenseRequest $request)
    {
        $this->expense->create($request->validated());

        return redirect()->route('expenses.index')->with('success', 'Gasto creado exitosamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $expense = $this->expense->findOne($id);

        if (!$expense) {
            abort(404);
        }

        return view('expenses.show', compact('expense'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $expense = $this->expense->findOne($id);

        if (!$expense) {
            abort(404);
        }

        $providers = $this->providerService->findAll();

        return view('expenses.edit', compact('expense', 'providers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateExpenseRequest $request, string $id)
    {
        $this->expense->update($id, $request->validated());

        return redirect()->route('expenses.index')->with('success', 'Gasto actualizado exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this->expense->delete($id);

        return redirect()->route('expenses.index')->with('success', 'Gasto eliminado exitosamente');
    }
}
