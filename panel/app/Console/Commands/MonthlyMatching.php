<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\DB;
 
use App\Http\Controllers\MLMController;
use Carbon\Carbon;
 use Illuminate\Support\Facades\Http;

class MonthlyMatching extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'monthly_matching:execute';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Monthly Cron';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        echo "current Date=".date("Y-m-d H:i:s");
        $this->monthly_income_release();
        $this->distributeTeamIncome();
         echo " Completely Done";
    }
    
    
     public function monthly_income_release() {
        $currentDate = Carbon::now()->startOfDay();
        $firstDayOfMonth = Carbon::now()->startOfMonth();
        
        $matchingHistories = DB::table("matching_history")
            ->where('type', 'direct_matching')
            ->where('paid_status', false)
            ->get();
    
        foreach ($matchingHistories as $mh) {
            $matchingDate = Carbon::parse($mh->date)->startOfDay();
            $monthsSinceMatching = $matchingDate->diffInMonths($currentDate);
            
            if ($monthsSinceMatching < 1 || $mh->payout_count >= 60) {
                continue;
            }
    
            $expectedPayoutMonth = $mh->payout_count + 1;
            if ($monthsSinceMatching < $expectedPayoutMonth) {
                continue;
            }
    
            $monthlyAmount = $mh->amount;
            
            $currentMonthIncome = DB::table('income_history')
                ->where('received_user', $mh->user_id)
                ->where('date', '>=', $firstDayOfMonth)
                ->sum('amount');
            $remainingLimit = 4000 - $currentMonthIncome;
            $credit_debit = "credit";
            $amount = $monthlyAmount;
            $laps_amount = 0;
            $message = "Successfully Credited {$amount}.";
    
            if ($remainingLimit <= 0) {
                $credit_debit = "lapse";
                $amount = 0;
                $laps_amount = $monthlyAmount;
                $message = "Your Income Has Already Crossed ₹4000 This Month.";
            } elseif ($monthlyAmount > $remainingLimit) {
                $credit_debit = "credit";
                $amount = $remainingLimit;
                $laps_amount = $monthlyAmount - $remainingLimit;
                $message = "₹{$amount} Credited, {$laps_amount} Lapsed Due To ₹4000 Monthly Limit.";
            }
    
            // Insert income record
            $income_history_data = [
                "type" => $mh->type,
                "amount" => $amount,
                "laps_amount" => $laps_amount,
                "received_user" => $mh->user_id,
                "joined_user" => $mh->user_id,
                "credit_debit" => $credit_debit,
                "discription" => $message,
                "matching_history_id" => $mh->id,
                "income_self_id" => $mh->id,
                "date" => $currentDate->toDateString(),
                
            ];
            DB::table("income_history")->insert($income_history_data);
            
            // Credit to wallet if applicable
            if ($amount > 0) {
                if ($mh->type == "direct_matching") {
                    DB::table('user')->where('id', $mh->user_id)->increment('withdrawl_wallet', $amount);
                } elseif ($mh->type == "team_matching") {
                    DB::table('user')->where('id', $mh->user_id)->increment('current_team_wallet', $amount);
                    $this->handleTeamMatchingBonus($mh->user_id);
                }
            }
    
            // Update payout count
            DB::table("matching_history")->where("id", $mh->id)->update([
                'payout_count' => $mh->payout_count + 1,
                'paid_status' => ($mh->payout_count + 1) >= 60 ? true : false,
            ]);
            
            echo "UserID: {$mh->user_id} ||| Type: {$mh->type} ||| Amount: {$amount} |||| Lapsed: {$laps_amount} ||| Match ID: {$mh->id} |||| Message: {$message} ||| Total Month: " . ($mh->payout_count + 1) . "<br>";
        }
    }
    
    
     public function handleTeamMatchingBonus($userId){
        
        $user = DB::table('user')->where('id', $userId)->first();
        $currentTeamWallet = $user->current_team_wallet;
        $totalTeamWallet = $user->incentive_wallet;
    
        $maxTeamWallet = 20;
        $teamWalletInserts = [];
        $times = floor($currentTeamWallet / $maxTeamWallet); 
    
        if ($times > 0) {
            for ($i = 0; $i < $times; $i++) {
                $teamWalletInserts[] = [
                    'user_id' => $userId,
                    'amount' => $maxTeamWallet,
                    'current_team_wallet' => $currentTeamWallet,
                    'incentive_wallet' => $totalTeamWallet,
                    'created_at' => now(),
                    'updated_at' => now()
                ];
            }
    
           
                DB::table('team_wallet')->insert($teamWalletInserts);
                DB::table('user')
                    ->where('id', $userId)
                    ->decrement('current_team_wallet', $maxTeamWallet * $times);
                DB::table('user')
                    ->where('id', $userId)
                    ->increment('incentive_wallet', $maxTeamWallet * $times);
            
        }
    }
    
    
    public function distributeTeamIncome(){
        $team_wallet_data = DB::table("team_wallet")->where("count", '<', 60)->groupBy('group_id')->get();
        
        foreach($team_wallet_data as $data){
            $plus1Month = (new \DateTime($data->created_at))->modify("+1 month")->format("Y-m-d");
            
            if(date("Y-m-d") != $plus1Month){
                continue;
            }
            
            DB::table('team_wallet')->insert([
                'user_id' => $data->user_id,
                'amount' => $data->amount,
                'current_team_wallet' => $data->current_team_wallet,
                'incentive_wallet' => $data->incentive_wallet,
                'group_id' => $data->group_id,
                'count' => ($data->count ?? 0) + 1,
                'created_at' => now(),
                'updated_at' => now()
            ]);
            
            DB::table('user')->where('id', $data->user_id)->increment('incentive_wallet', $data->amount);
        }
    }
    
    
    
}
