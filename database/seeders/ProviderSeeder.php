<?php

namespace Database\Seeders;

use App\Models\Expense;
use App\Models\Income;
use App\Models\Provider;
use Carbon\Carbon;
use Database\Factories\ExpenseFactory;
use Database\Factories\IncomeFactory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProviderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $currentDate = Carbon::now();
        $threeMonthsAgo = $currentDate->copy()->subMonths(3);

        $providers = Provider::factory()->count(30)->create();

        foreach ($providers as $provider) {

            $totalIncomes = random_int(1, 10);
            $totalExpenses = random_int(1, 10);
            
            for ($i = 0; $i < $totalIncomes; $i++) {
                $randomDate = fake()->dateTimeBetween($threeMonthsAgo, $currentDate);

                $income = Income::factory()->make([
                    'date' => $randomDate,
                ]);

                $provider->expenses()->save($income);
            }
            
            for ($i = 0; $i < $totalExpenses; $i++) {
                $randomDate = fake()->dateTimeBetween($threeMonthsAgo, $currentDate);

                $expense = Expense::factory()->make([
                    'date' => $randomDate,
                ]);

                $provider->expenses()->save($expense);
            }

            $currentDate = $currentDate->subDay();
        }
    }
}
