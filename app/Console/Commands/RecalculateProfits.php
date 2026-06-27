<?php

namespace App\Console\Commands;

use App\Models\MonthlyProfit;
use Illuminate\Console\Command;

class RecalculateProfits extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'profits:recalculate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Recalculate all monthly profits';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $profits = MonthlyProfit::all();
        
        foreach ($profits as $profit) {
            MonthlyProfit::calculateForMonth($profit->tahun, $profit->bulan);
        }
        
        $this->info("Recalculated {$profits->count()} monthly profit records");
    }
}
