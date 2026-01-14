<?php

namespace App\Services;

use App\Models\Provider;
use App\Utils\FilterDateRange;

class ProviderService
{
    public function findAll(array $filters = [])
    {
        $name = $filters['name'] ?? null;
        $rangeDates = $filters['daterange'] ?? null;
        $providerId = $filters['provider_id'] ?? null;
        $withPagination = $filters['withPagination'] ?? false;

        $filterRange = new FilterDateRange($rangeDates);
        $dates = $filterRange->getDates();
        
        $providersQuery = Provider::query()
                            ->withSum([
                                'incomes as incomes_sum_amount' => function ($query) use ($dates) {
                                    $query->when(count($dates), function ($query) use ($dates) {
                                        $query->whereBetween('date', $dates);
                                    });
                                }
                            ], 'amount')
                            ->withSum([
                                'expenses as expenses_sum_amount' => function ($query) use ($dates) {
                                    $query->when(count($dates), function ($query) use ($dates) {
                                        $query->whereBetween('date', $dates);
                                    });
                                }
                            ], 'amount')
                            ->with([
                                'incomes' => function ($query) use ($dates) {
                                    $query->when(count($dates), function ($query) use ($dates) {
                                        return $query->whereBetween('date', $dates);
                                    });
                                },
                                'expenses' => function ($query) use ($dates) {
                                    $query->when(count($dates), function ($query) use ($dates) {
                                        return $query->whereBetween('date', $dates);
                                    });
                                }
                            ])
                            ->when(count($dates), function ($query) use ($dates) {                                
                                return $query->whereHas('incomes', function ($query) use ($dates) {
                                    return $query->whereBetween('date', $dates);
                                })->orWhereHas('expenses', function ($query) use ($dates) {
                                    return $query->whereBetween('date', $dates);
                                });
                            })
                            ->when($name, function ($query) use ($name) {
                                return $query->where('name', 'like', "%{$name}%");
                            })
                            ->when($providerId, function ($query) use ($providerId) {
                                return $query->where('id', $providerId);
                            })                            
                            ->orderBy('name', 'asc');

        if ($withPagination) {
            return $providersQuery->paginate(10);
        }
            
        return $providersQuery->get();
        
    }

    public function findOne(string $id, array $filters = []): ?Provider
    {
        $rangeDates = $filters['daterange'] ?? null;

        $filterRange = new FilterDateRange($rangeDates);
        $dates = $filterRange->getDates();

        $provider = Provider::query()
                            ->withSum([
                                'incomes as incomes_sum_amount' => function ($query) use ($dates) {
                                    $query->when(count($dates), function ($query) use ($dates) {
                                        $query->whereBetween('date', $dates);
                                    });
                                }
                            ], 'amount')
                            ->withSum([
                                'expenses as expenses_sum_amount' => function ($query) use ($dates) {
                                    $query->when(count($dates), function ($query) use ($dates) {
                                        $query->whereBetween('date', $dates);
                                    });
                                }
                            ], 'amount')
                            ->with([
                                'incomes' => function ($query) use ($dates) {
                                    $query->when(count($dates), function ($query) use ($dates) {
                                        return $query->whereBetween('date', $dates);
                                    });
                                },
                                'expenses' => function ($query) use ($dates) {
                                    $query->when(count($dates), function ($query) use ($dates) {
                                        return $query->whereBetween('date', $dates);
                                    });
                                }
                            ])
                            ->find($id);
        
        return $provider;
    }

    public function create(array $data): Provider
    {
        return Provider::create($data);
    }

    public function update($id, array $data): Provider
    {
        $provider = $this->findOne($id);
        if (!$provider) {
            abort(404);
        }

        $provider->update($data);

        return $provider;
    }

    public function delete($id): Provider
    {
        $provider = $this->findOne($id);
        if (!$provider) {
            abort(404);
        }

        $provider->incomes()->delete();
        $provider->expenses()->delete();        
        $provider->delete();

        return $provider;
    }
}