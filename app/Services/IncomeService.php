<?php

namespace App\Services;

use App\Models\Income;
use App\Utils\FilterDateRange;

class IncomeService
{
    public function findAll(array $filters = [])
    {
        $rangeDates = $filters['daterange'] ?? null;
        $providerId = $filters['provider_id'] ?? null;
        $withPagination = $filters['withPagination'] ?? false;

        $filterRange = new FilterDateRange($rangeDates);
        $dates = $filterRange->getDates();
        
        $providers = Income::query()
                        ->when(count($dates), function ($query) use ($dates) {
                            return $query->whereBetween('date', $dates);
                        })
                        ->when($providerId, function ($query) use ($providerId) {
                            return $query->where('provider_id', $providerId);
                        })
                        ->orderBy('date', 'desc');

        if ($withPagination) {
            return $providers->paginate(10);
        }

        return $providers->get();
    }

    public function findOne(string $id): Income
    {
        return Income::find($id);
    }

    public function create(array $data): Income
    {
        return Income::create($data);
    }

    public function update($id, array $data): Income
    {
        $income = $this->findOne($id);
        if (!$income) {
            abort(404);
        }

        $income->update($data);

        return $income;
    }

    public function delete($id): Income
    {
        $income = $this->findOne($id);
        if (!$income) {
            abort(404);
        }
        
        $income->delete();

        return $income;
    }
}