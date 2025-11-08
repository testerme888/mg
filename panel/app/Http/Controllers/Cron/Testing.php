<?php

namespace App\Http\Controllers\Cron;
use Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\BtreeController;
use App\Http\Controllers\MLMController;
use App\Models\User;
use Carbon\Carbon;
class Testing extends Controller
{
    //public function testing(){
    //   $this->roiDistribution();
        // $btree= new BtreeController();
        // $leftRightUsers = $btree->getLeftRightUsersWithDate(6129, "2025-04-02 18:32:03");
    //   dd($btree->activeUsersInDateRangeOfUsers($leftRightUsers['left'], "2025-04-01 18:31:03", "2025-04-02 18:32:03"));
    //   $this->matchingDistribution("2025-04-04 00:01:03");
    //      $this->dailyMatchingDistribution("2025-04-04 00:01:03");
        //  dd('testing-z');
         
        // $this->removeMatchings();
         
        // $startDate = '2025-04-01 00:01:02'; // Start date in Y-m-d H:i:s format
        // $endDate = '2025-04-03 00:01:02';   // End date in Y-m-d H:i:s format
        
        // $start = new \DateTime($startDate);
        // $end = new \DateTime($endDate);
        // $end->modify('+1 day'); // To include the end date in the loop
        
        // $interval = new \DateInterval('P1D'); // 1-day interval
        // $period = new \DatePeriod($start, $interval, $end);
        
        // foreach ($period as $date) {
        //     echo $date->format('Y-m-d H:i:s') . "<br>";
        //     $this->matchingDistribution($date->format('Y-m-d H:i:s'));
        //     $this->dailyMatchingDistribution($date->format('Y-m-d H:i:s'));
        // }

        // echo "done";
         
         
    //}
    
    public function removeMatchings(){
        
        $matchings = DB::table('matching_history')->get();
        
        foreach($matchings as $matching){
            $incomes = DB::table('income_history')->where('matching_history_id', $matching->id)->get();
            
            foreach($incomes as $income){
                if($income->credit_debit == "credit"){
                    DB::table('user')->where('id', $income->received_user)->decrement('withdrawl_wallet', $income->amount);
                }
                DB::table('income_history')->where('id', $income->id)->delete();
            }
            
            DB::table('matching_history')->where('id', $matching->id)->delete();
            
            
        }
        
        DB::table('carry_forward')->delete();
        DB::table('payout_report')->delete();
        
    }
    
    public function testing_checking(){
      
      dd("dont't run this...");
    
        $this->removeMatchings();
        $businessStartTime = '2025-03-27 00:00:00';
        // $businessEndTime = date('Y-m-d H:i:s');
        $businessEndTime = '2025-04-22 11:58:00';
        
        date_default_timezone_set('Asia/Kolkata');
          
        $currentDate = new \DateTime($businessStartTime);
        $endDate = new \DateTime($businessEndTime);
        $day = 1;
        while ($currentDate <= $endDate) {
              $this->matchingDistribution($currentDate->format('Y-m-d H:i:s'));
              $this->dailyMatchingDistribution($currentDate->format('Y-m-d H:i:s'));
              echo "Day ".$day++."<br>";
              $currentDate->modify('+1 day');
        }
         
    }
  
    public function matchingDistribution($todayDate = null){
        
        if(!$todayDate){
            $todayDate = now()->format('Y-m-d H:i:s');
        }
        
        $previous_date = DB::table('payout_report')->where('type', 'matching')->orderBy('id', 'DESC')->value('date_time');
        if(!$previous_date){
            $previous_date = (new \DateTime(date('Y-m-d H:i:s')))->modify('-1 month')->format('Y-m-d H:i:s');
        }
        
        // $allActiveUsers = DB::table('user_package')->where('status', 'approved')->groupBy('user_id')->get();
        $allActiveUsers = DB::table('user')->where('role','user')->get();
        
        $totalPayingAmount = 0;
        $totalCollection = 0;
        $btree= new BtreeController();
        
        foreach($allActiveUsers as $user_package){
            
            $leftRightUsers = $btree->getLeftRightUsersWithDate($user_package->id, $todayDate);
           
            $carry_forward=DB::table("carry_forward")->where("user_id",$user_package->id)->orderBy('id', 'desc')->first();
            $total_left_power=DB::table("add_power")->where("user_id",$user_package->id)->where("date_time",">",$previous_date)->where('date_time', '<=', $todayDate)->where("position","left")->sum("business");
            $total_right_power=DB::table("add_power")->where("user_id",$user_package->id)->where("date_time",">",$previous_date)->where('date_time', '<=', $todayDate)->where("position","right")->sum("business");
            
            if(!empty($carry_forward)){
                $current_right_carry=$carry_forward->right_carry;
                $current_left_carry=$carry_forward->left_carry;
            }else{
                $current_left_carry=0;
                $current_right_carry=0;
            }
             
            // check for firstly 2:1
            $newleftActive = $btree->activeUsersInDateRangeOfUsers($leftRightUsers['left'], $previous_date, $todayDate);
            $newrightActive = $btree->activeUsersInDateRangeOfUsers($leftRightUsers['right'], $previous_date, $todayDate);
            
            $leftBusiness = $btree->businessInDateRangeOfUsers($leftRightUsers['left'], $previous_date, $todayDate);
            $rightBusiness = $btree->businessInDateRangeOfUsers($leftRightUsers['right'], $previous_date, $todayDate);
            
            $leftActive = $newleftActive + $current_left_carry + $total_left_power;
            $rightActive =  $newrightActive + $current_right_carry + $total_right_power;
            
            
            echo "userid : $user_package->id 
                ||| new left : $newleftActive 
                ||| new right : $newrightActive 
                ||| left carry : $current_left_carry 
                ||| right carry : $current_right_carry 
                ||| total left : $leftActive 
                ||| total right: $rightActive  
                <br>";
            
            $hasPreviousMatching = DB::table('matching_history')->where('user_id', $user_package->id)->exists();
            if($hasPreviousMatching){
                if(!(max($leftActive, $rightActive) >= 1 && min($leftActive, $rightActive) >= 1)){
                    
                    DB::table('carry_forward')->insert([
                        'user_id' => $user_package->id,
                        'left_carry' => $leftActive,
                        'left_business' => $leftActive,
                        'right_carry' => $rightActive,
                        'right_business' => $rightActive,
                    ]);
                    
                    continue;
                }
            }else{
                if(!(max($leftActive, $rightActive) >= 2 && min($leftActive, $rightActive) >= 1)){
                
                    DB::table('carry_forward')->insert([
                        'user_id' => $user_package->id,
                        'left_carry' => $leftActive,
                        'left_business' => $leftActive,
                        'right_carry' => $rightActive,
                        'right_business' => $rightActive,
                    ]);
                    continue;
                }
            }
           
            // distribute matching
            $matching = min($leftActive, $rightActive);
            
            $leftCarry = $leftActive - $matching ;
            $rightCarry = $rightActive - $matching;
            
            if(!$hasPreviousMatching){
                $leftCarry = $leftActive > $rightActive ? ($leftCarry - 1) : $leftCarry ;
                $rightCarry = $rightActive > $leftActive ? ($rightCarry - 1) : $rightActive ;
                
                if($leftActive == $rightActive){
                    $matching -= 1;
                    $rightCarry += 1;
                }
            }
            
            
            DB::table('carry_forward')->insert([
                'user_id' => $user_package->id,
                'left_carry' => $leftCarry,
                'left_business' => $leftActive,
                'right_carry' => $rightCarry,
                'right_business' => $rightActive,
            ]);
            
            DB::table('matching_history')->insert([
                'user_id' => $user_package->id,
                'package_id' => 1,
                'user_package_id' => 0,
                'amount' => $matching * 90,
                'matching' => $matching,
                'left_business' => $leftBusiness,
                'right_business' => $rightBusiness,
                'left_user_count' => $leftActive,
                'right_user_count' => $rightActive,
                'created_at' => $todayDate,
            ]);
            
            $totalPayingAmount += $matching;
            $totalCollection = $leftActive + $rightActive;
            
        }
        
        DB::table("payout_report")->insert([
                "type"=>"matching",
                "total_distribution" => $totalPayingAmount,
                "total_collection" => $totalCollection,
                "date_time"=> $todayDate
        ]);
        
    }
    
    public function dailyMatchingDistribution($todayDate = null){
       
        if(!$todayDate){
            $todayDate = now()->format('Y-m-d H:i:s');
        }
       
        $matchings = DB::table('matching_history')
                    ->join('package', 'matching_history.package_id', '=', 'package.id')
                    ->where('is_total_paid', false)
                    ->select('matching_history.*', 'package.matching_capping', 'package.matching_perday_amount', 'package.total_matching_count')
                    ->get();
        
        foreach($matchings as $matching){
            $credit_debit = 'hold';
            $active_user = DB::table('user_package')->where('user_id',$matching->user_id)->where('status','approved')->where('created_at',  '<=', $todayDate)->exists();
            
            if($active_user){
                $credit_debit = 'credit';
            }
            
            
            $perDayCapping = $matching->matching_capping;
            
            $perDayIncomeAmount = $matching->matching_perday_amount;
            $totalReceivedIncomes = DB::table('income_history')
                                            ->where('type', 'matching')
                                            ->where('matching_history_id', $matching->id)
                                            ->where('received_user', $matching->user_id)
                                            ->count();
            
            if($totalReceivedIncomes >= $matching->total_matching_count){
                continue;
            }
            
            $todayIncome = DB::table('income_history')
                                ->where('received_user', $matching->user_id)
                                ->where('credit_debit', 'credit')
                                ->where('date', date('Y-m-d', strtotime($todayDate)))
                                ->sum('amount');

            $caping_laps = 0;
            if(($todayIncome + $perDayIncomeAmount) > $perDayCapping){
                $flag = $perDayIncomeAmount;
                $perDayIncomeAmount = $todayIncome >= $perDayCapping ? 0 : $perDayCapping - $todayIncome;
                $caping_laps = $flag - $perDayIncomeAmount;
            }
            
            DB::table('income_history')->insert([
                "received_user"=>$matching->user_id,
                "joined_user"=>$matching->user_id,
                "total_collection"=>$matching->amount,
                "amount"=> $perDayIncomeAmount,
                "type"=>"matching",
                "laps_amount"=>$caping_laps,
                "credit_debit"=>$credit_debit,
                "discription"=>"successfully",
                "matching_history_id"=> $matching->id,
                "date"=>date('Y-m-d', strtotime($todayDate)),
                "date_time"=> $todayDate,
            ]);
            
            if($perDayIncomeAmount > 0 && $credit_debit =='credit'){
                DB::table('user')->where('id', $matching->user_id)->increment('withdrawl_wallet', $perDayIncomeAmount);
            }
            
            if(($totalReceivedIncomes + 1) >= $matching->total_matching_count){
                DB::table('matching_history')->where('id', $matching->id)->update(['is_total_paid' => true]);
            }
            
        }
           
    }    
    
    
    /* -----------------------------------------------------------------------
    - BEGIN - Monthly Matching Distribution
    -------------------------------------------------------------------------- */
    
    
    public function monthly_income_release() {
        dd(533);
        $currentDate = Carbon::now()->startOfDay();
        $firstDayOfMonth = Carbon::now()->startOfMonth();
        
        $matchingHistories = DB::table("matching_history")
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
    
            // $monthlyAmount = round($mh->amount / 60, 2);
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
                "date_time" => $mh->created_at,
                // "date" => $currentDate->toDateString(),
                "date" => $mh->date,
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

    /* -----------------------------------------------------------------------
    - END - Monthly Matching Distribution
    -------------------------------------------------------------------------- */
    
    
    /* -----------------------------------------------------------------------
    -BEGIN -  Wallet - Only Team Matching
    -------------------------------------------------------------------------- */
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
    
    /* -----------------------------------------------------------------------
    -END -  Wallet - Only Team Matching
    -------------------------------------------------------------------------- */
  
}


 
