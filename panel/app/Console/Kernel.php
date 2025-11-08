<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
     
        protected $commands = [

        Commands\BusinessUpdateMatching::class,
        Commands\MatchingDistribution::class,
        Commands\CheckPayment::class,
        Commands\MonthlyMatching::class,
        Commands\MatchingCron::class,
        Commands\DistributeDirectMonthlyIncome::class,
        Commands\DistributeTeamMonthlyIncome::class,
        
         ];
    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('businessmatchingupdate:execute')->cron('* * * * *')->appendOutputTo(storage_path('logs/cron.log'));
        $schedule->command('matchingdistribution:execute')->cron('* * * * *')->appendOutputTo(storage_path('logs/cron.log'));
        $schedule->command('check_payment:execute')->cron('* * * * *')->appendOutputTo(storage_path('logs/cron.log'));
        $schedule->command('monthly_matching:execute')->cron('* * * * *')->appendOutputTo(storage_path('logs/cron.log'));
        $schedule->command('matching:execute')->cron('* * * * *')->appendOutputTo(storage_path('logs/cron.log'));
        $schedule->command('distributedirectmonthlyIncome:execute')->cron('* * * * *')->appendOutputTo(storage_path('logs/cron.log'));
        $schedule->command('distributeteammonthlyincome:execute')->cron('* * * * *')->appendOutputTo(storage_path('logs/cron.log'));
        
        
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
