<?php

namespace App\Utils;

use Carbon\Carbon;
use Illuminate\Support\Str;

class FilterDateRange
{
    public function __construct(
        private ?string $rangeDates
    ) {}

    public function getDates(): array
    {
        if (empty($this->rangeDates)) {
            return [];
        }

        if (!Str::contains($this->rangeDates, ' a ')) {
            return [];
        }

        [$start, $end] = array_map('trim', explode(' a ', $this->rangeDates));

        try {
            $startDate = Carbon::createFromFormat('Y-m-d', $start)->startOfDay();
            $endDate   = Carbon::createFromFormat('Y-m-d', $end)->endOfDay();
        } catch (\Exception $e) {
            return [];
        }

        return [
            $startDate->toDateString(),
            $endDate->toDateString()
        ];
    }
}
