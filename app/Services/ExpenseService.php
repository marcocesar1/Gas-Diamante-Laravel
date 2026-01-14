<?php

namespace App\Services;

use App\Models\Expense;
use App\Utils\FilterDateRange;

class ExpenseService
{
    public function findAll(array $filters = [])
    {
        $rangeDates = $filters['daterange'] ?? null;
        $providerId = $filters['provider_id'] ?? null;
        $withPagination = $filters['withPagination'] ?? false;

        $filterRange = new FilterDateRange($rangeDates);
        $dates = $filterRange->getDates();
        
        $expenses = Expense::query()
                        ->when(count($dates), function ($query) use ($dates) {
                            return $query->whereBetween('date', $dates);
                        })
                        ->when($providerId, function ($query) use ($providerId) {
                            return $query->where('provider_id', $providerId);
                        })
                        ->orderBy('date', 'desc');

        if ($withPagination) {
            return $expenses->paginate(10);
        }

        return $expenses->get();
    }

    public function findOne(string $id): Expense
    {
        return Expense::find($id);
    }

    public function create(array $data): Expense
    {
        return Expense::create($data);
    }

    public function update($id, array $data): Expense
    {
        $expense = $this->findOne($id);
        if (!$expense) {
            abort(404);
        }

        $expense->update($data);

        return $expense;
    }

    public function delete($id): Expense
    {
        $expense = $this->findOne($id);
        if (!$expense) {
            abort(404);
        }
        
        $expense->delete();

        return $expense;
    }
}