<?php

namespace App\Http\Controllers;

use App\Services\ProviderService;

use Illuminate\Http\Request;

class UtilitiesController extends Controller
{
    public function __construct(private ProviderService $providerService)
    {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filters = $request->all();
        $filters['withPagination'] = true;

        $providers = $this->providerService->findAll(
            filters: $filters
        );
        
        $allProviders = $this->providerService->findAll(
            filters: $request->all()
        );

        $totalIncomes = $allProviders->sum('incomes_sum_amount');
        $totalExpenses = $allProviders->sum('expenses_sum_amount');
        $totalUtilities = $totalIncomes - $totalExpenses;

        $totals = [
            'incomes' => $totalIncomes,
            'expenses' => $totalExpenses,
            'utilities' => $totalUtilities,
        ];

        return view('utilities.list', compact('providers', 'totals', 'allProviders'));
    }
}
