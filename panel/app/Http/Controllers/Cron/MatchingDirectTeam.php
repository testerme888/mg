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
class MatchingDirectTeam extends Controller
{
    public function matchingupdate(){
        echo date('Y-m-d H:i:s')."<br>";
        $user_activate=DB::table("user_package")->where('matching_status','pending')->get();
        foreach ($user_activate as $key=>$activate_user){
            $total_amount=$activate_user->amount;
            $user_id=$activate_user->user_id;
            $user=DB::table('user')->where('id',$user_id)->first();
            $refferal=DB::table('user')->where('userid',$user->referal)->first();
                echo " User id=".$user->id." Refferal Id =" .$refferal->id. " Package id=".$activate_user->package_id."<br>";
            //   $mlm=new MLMController();
            //   $mlm->uplineByStarUser($user);
            //   $upline=$mlm->getUplineByStarUser();
            $upline = $this->starUpline($user->id);
       
            foreach($upline as $up){
                $position=$up->position;
                if($refferal->id == $up->id){
                    $type = 'direct_matching';
                }else{
                    $type = 'team_matching';
                }
                // if(DB::table('user_package')->where('user_id',$up->id)->where('status','approved')->count()>0){
                    if($position=='left'){
                        if(DB::table('matching_history')->where('user_id',$up->id)->where("type",$type)->count()>0){
                            DB::table('matching_history')
                                ->where('user_id', $up->id)
                                ->where('type', $type)
                                ->update([
                                    'left_business' => DB::raw('left_business + 1'),
                                    // 'amount' => DB::raw('amount + '.$total_amount),
                                    'total_left_user' => DB::raw('total_left_user + 1')
                                ]);
                        }else{
                            DB::table('matching_history')->insert(['type'=>$type,'user_id'=>$up->id,"left_business"=>1,"total_left_user"=>1]);
                        }
                    }else{
                        if(DB::table('matching_history')->where('user_id',$up->id)->where("type",$type)->count()>0){
                            DB::table('matching_history')
                                ->where('user_id', $up->id)
                                ->where('type', $type)
                                ->update([
                                    'right_business' => DB::raw('right_business + 1'),
                                    // 'amount' => DB::raw('amount + '.$total_amount),
                                    'total_right_user' => DB::raw('total_right_user + 1')
                                ]);
                        }else{
                            DB::table('matching_history')->insert(['type'=>$type,'user_id'=>$up->id,"right_business"=>1,'total_right_user'=>1]);
                        }
                    }
                // }
               
             }
              DB::table("user_package")->where('id',$activate_user->id)->update(["matching_status"=>"paid"]);
        }
    }
    


    public function matching_distribution() {
        echo "Current Date = " . date("d-m-Y H:i:s") . "<br>";
        $matching_history = DB::table("matching_history")
            ->where('left_business', '>', 0)
            ->where('right_business', '>', 0)
            ->get();
        foreach ($matching_history as $mh) {
            $left = $mh->left_business;
            $right = $mh->right_business;
            $common_business = min($left, $right);
            $leftCarry = max(0, $left - $right);
            $rightCarry = max(0, $right - $left);
            $total_income = 0;
    
            if ($mh->type == "direct_matching") {
                $total_income = $common_business * 5;
            } elseif ($mh->type == "team_matching") {
                $total_income = $common_business * 2; 
            }
            if ($total_income > 0) {
                $insert_data = [
                    "type" => $mh->type,
                    "amount" => $total_income,
                    "total_collection" => $common_business,
                    "received_user" => $mh->user_id,
                    "joined_user" => $mh->user_id,
                    "credit_debit" => "credit",
                    "matching_history_id" => $mh->id,
                    "months_paid" => 0,
                    "total_months" => 60,
                    "date_time" => now()
                ];
                $income_history_id = DB::table("income_history")->insertGetId($insert_data);
                DB::table("income_history")->where("id",$income_history_id)->update(['income_self_id' => $income_history_id ]);
                if($mh->type == "direct_matching"){
                    DB::table("user")->where("id",$mh->user_id)->increment('withdrawl_wallet',$total_income);
                }else{
                     DB::table("user")->where("id",$mh->user_id)->increment('current_team_wallet',$total_income);
                }
            }
            DB::table("matching_history")->where("id", $mh->id)->increment('amount',$total_income);
            DB::table("matching_history")->where("id", $mh->id)->update([
                'left_business' => $leftCarry,
                'right_business' => $rightCarry,
            ]);
            echo "user id= ".$mh->user_id. " ||| Common business= ".$common_business." |||  Paying amount= ".$total_income. " |||   Type= ".$mh->type. " ||| Left business= ".$mh->left_business. " ||| Right business= ".$mh->right_business. " ||| Left Carrry= ".$leftCarry. " ||| Right Carry= ".$rightCarry. "<br>";
        }
        // $this->monthly_income_release();
    }
    
    
    
    
    // code By mohammad Imran
    
    
     public function monthly_income_release() {
        $currentDate = Carbon::now()->startOfDay();
        $firstDayOfMonth = Carbon::now()->startOfMonth();
        
        $matchingHistories = DB::table("team_wallet")
            ->get();
    $rowcount = DB::table("team_wallet")
            ->count();
        foreach ($matchingHistories as $mh) {
            $matchingDate = Carbon::parse($mh->date)->startOfDay();
            $monthsSinceMatching = $matchingDate->diffInMonths($currentDate);
            
            if ($monthsSinceMatching < 1 || $rowcount >= 60) {
                continue;
            }
    
            $expectedPayoutMonth = $rowcount + 1;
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
           $type= "team_matching";
            // Insert income record
            $income_history_data = [
                "type" => $type,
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
               
                    DB::table('user')->where('id', $mh->user_id)->increment('incentive_wallet', $amount);
                    // $this->handleTeamMatchingBonus($mh->user_id);
                $teamWalletInserts = [
                    'user_id' => $mh->user_id,
                    'amount' => $amount,
                    'current_team_wallet' => $amount,
                   
                    'created_at' => now(),
                    'updated_at' => now()
                ];
            DB::table('team_wallet')->insert($teamWalletInserts);
            }
            
            echo "UserID: {$mh->user_id} ||| Type: {$type} ||| Amount: {$amount} |||| Lapsed: {$laps_amount} ||| Match ID: {$mh->id} |||| Message: {$message} ||| Total Month: " . ($mh->payout_count + 1) . "<br>";
        }
    }
    
    
    //  public function handleTeamMatchingBonus($userId){
        
    //     $user = DB::table('user')->where('id', $userId)->first();
    //     $currentTeamWallet = $user->current_team_wallet;
    //     $totalTeamWallet = $user->incentive_wallet;
    
    //     $maxTeamWallet = 20;
    //     $teamWalletInserts = [];
    //     $times = floor($currentTeamWallet / $maxTeamWallet); 
    
    //     if ($times > 0) {
    //         for ($i = 0; $i < $times; $i++) {
    //             $teamWalletInserts[] = [
    //                 'user_id' => $userId,
    //                 'amount' => $maxTeamWallet,
    //                 'current_team_wallet' => $currentTeamWallet,
    //                 'incentive_wallet' => $totalTeamWallet,
    //                 'created_at' => now(),
    //                 'updated_at' => now()
    //             ];
    //         }
    
           
    //             DB::table('team_wallet')->insert($teamWalletInserts);
    //             DB::table('user')
    //                 ->where('id', $userId)
    //                 ->decrement('current_team_wallet', $maxTeamWallet * $times);
    //             DB::table('user')
    //                 ->where('id', $userId)
    //                 ->increment('incentive_wallet', $maxTeamWallet * $times);
            
    //     }
    // }
    
    
    
    

    // public function monthly_income_release() {
    //     $current_date = date("Y-m-d");
    //     $previous_date = date("Y-m-d", strtotime("-1 month", strtotime($current_date)));
    //     $matching_history = DB::table("matching_history")->where('paid_status', false)->get();
    //     $income_history=DB::table("income_history")->where("type","team_matching")->where("date",$previous_date)->orWhere("type","direct_matching")->where("date",$previous_date)->get();
    //     foreach ($income_history as $ih){
    //              $totalIncomeRecived=DB::table("income_history")->where("income_self_id",$ih->id)->count();
    //              if($totalIncomeRecived<60){
    //                  if ($ih->type == "direct_matching") {
    //                         $paid_status='paid';
    //                     }elseif ($ih->type == "team_matching") {
    //                         $paid_status='pending';
    //                     }
    //                     DB::table('income_history')->insert([
    //                         "type" => $ih->type,
    //                         "amount" => $ih->amount,
    //                         "total_collection" => $ih->total_collection,
    //                         "received_user" => $ih->received_user,
    //                         "joined_user" => $ih->joined_user,
    //                         "credit_debit" => "credit",
    //                         "discription" => "successfully",
    //                         "withdrawal_status" => $paid_status,
    //                         "matching_history_id" => $ih->matching_history_id,
    //                     ]);
                
    //                 // if($paid_status=="paid"){
    //                     if($ih->type == "direct_matching"){
    //                         DB::table("user")->where("id",$ih->received_user)->increment('withdrawl_wallet',$ih->amount);
    //                     }else{
    //                          DB::table("user")->where("id",$ih->received_user)->increment('incentive_wallet',$ih->amount);
    //                     }
    //                 // }
    //              }
    //     }
    // }


    
    public function starUpline($uid){
        $result = DB::select("
            WITH RECURSIVE star_upline AS (
                SELECT 
                    su.userid,
                    su.left_user,
                    su.right_user,
                    CASE 
                        WHEN su.left_user = ? THEN 'left'
                        WHEN su.right_user = ? THEN 'right'
                        ELSE NULL
                    END AS position
                FROM star_user su
                WHERE su.left_user = ? OR su.right_user = ?
    
                UNION ALL
        
                SELECT 
                    su.userid,
                    su.left_user,
                    su.right_user,
                    CASE 
                        WHEN su.left_user = star_upline.userid THEN 'left'
                        WHEN su.right_user = star_upline.userid THEN 'right'
                        ELSE NULL
                    END AS position
                FROM star_user su
                JOIN star_upline ON su.left_user = star_upline.userid OR su.right_user = star_upline.userid
            )
            SELECT star_upline.userid as id, user.userid as userid, star_upline.position as position 
            FROM star_upline
            INNER JOIN user ON star_upline.userid = user.id;
        ", [$uid, $uid, $uid, $uid]);
        
        $starUpline = collect($result)->toArray();
    
        return array_reverse($starUpline);
    }





    public static function getTeamMatchingWithdrawalAmount($id)
    {
    //     $pairs = DB::table('matching_history')
    //         ->where('type', 'team_matching')
    //         ->where('user_id', $id)
    //         ->select(DB::raw('SUM(total_left_user) as total_left_user'), DB::raw('SUM(total_right_user) as total_right_user'))
    //         ->first();
    //     if (!$pairs) {
    //         return 0;
    //     }
    //     $totalPairs = min($pairs->total_left_user, $pairs->total_right_user);
        
    // // dd(['user_id' => $id, 'left' => $pairs->total_left_user, 'right' => $pairs->total_right_user, 'pairs' => $totalPairs,]);
      
    //     if ($totalPairs < 10) {
    //         return 0;
    //     }
    //     $income = 0;
    //     // Block 1: 10 – 100 → 10 pairs = $20
    //     $block1 = floor(min($totalPairs, 100) / 10);
    //     $income += $block1 * 20;
    //     // Block 2: 101 – 200 → 20 pairs = $40
    //     if ($totalPairs >= 120) {
    //         $block2 = floor((min($totalPairs, 200) - 100) / 20);
    //         $income += $block2 * 40;
    //     }
    //     // Block 3: 201 – 600 → 30 pairs = $60
    //     if ($totalPairs >= 230) {
    //         $block3 = floor((min($totalPairs, 600) - 200) / 30);
    //         $income += $block3 * 60;
    //     }
    //     // Block 4: 601 – 1000 → 50 pairs = $100
    //     if ($totalPairs >= 650) {
    //         $block4 = floor((min($totalPairs, 1000) - 600) / 50);
    //         $income += $block4 * 100;
    //     }
    //     // Block 5: Above 1000 → $50 per pair
    //     if ($totalPairs > 1000) {
    //         $extraPairs = $totalPairs - 1000;
    //         $income = 'No limit';
    //     }
    //     return $income;
    }


}