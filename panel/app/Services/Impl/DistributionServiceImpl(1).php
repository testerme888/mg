<?php

namespace App\Services\Impl;

use App\Models\User;
use App\Services\DistributionService;
use App\Services\MLMService;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DistributionServiceImpl implements DistributionService
{
    private MLMService $mlmService;
   
    public function __construct(MLMService $mlmService){
        $this->mlmService = $mlmService;
       
    }

    /* -----------------------------------------------------------------------
    - START - Instant Matching Distribution
    -------------------------------------------------------------------------- */


    public function distributeActivationIncomes($userPackageId){
        $userPackage = DB::table('user_package')->where('id', $userPackageId)->first();
        if(!$userPackage) return;
        $user_id=$userPackage->user_id;
        $user=DB::table('user')->where('id',$user_id)->first();
        $refferal=DB::table('user')->where('userid',$user->referal)->first();
        $package_id = $userPackage->package_id;
        $upline = $this->mlmService->starUpline($userPackage->user_id);
        foreach($upline as $parent => $position){
                    // if($refferal->id == $position->id){
                    //     $type = 'direct_matching';
                    // }else{
                    //     $type = 'team_matching';
                    // }   
                $type = 'team_matching';
            // if($userPackage->package_id == 1 ){
                $carry_table = "carry_forward";
                $lastCarryForward = DB::table($carry_table)->where('user_id', $position->id)->where("type",$type)->orderBy('id', 'DESC')->first();
                
                $total_left_carry = $total_right_carry = 0;
                if($lastCarryForward){
                    $total_right_carry = $lastCarryForward->right_carry;
                    $total_left_carry = $lastCarryForward->left_carry;
                }
                
                $newUserPosition = $position->position;
                $newleftbusiness = $newrightbusiness = 0;
                if ($newUserPosition === 'left') {
                    $newleftbusiness =50;
                } else {
                   $newrightbusiness=  50;
                }
              
                $left_business = $total_left_carry  + $newleftbusiness;
                $right_business = $total_right_carry  + $newrightbusiness;
                $common_business = min($left_business, $right_business);
                $left_carry = max(0, $left_business - $right_business);
                $right_carry = max(0, $right_business - $left_business);
                
                // dd($userPackage->user_id, $position->id,$left_business,$right_business,$common_business,$left_carry,$right_carry);
                
                if($common_business > 0){
                    $credit_debit = 'lapse';
                    $message = "User is inactive.";
                    if(DB::table('user_package')->where('user_id', $position->id)->where('status', 'approved')->exists()){
                        $credit_debit = 'credit';
                        $message = "Amount credited successfully.";
                        // $total_income = 0;
        
                            // if ($type == "direct_matching") {
                            //     $total_income = $common_business * 2;
                            // } elseif ($type == "team_matching") {
                                // $total_income = $common_business * 2; 
                            // }
                        $total_income = $common_business * 2; 
                    }
                    
                    $matching_data =[
                        'type' => $type,
                         'user_id' => $position->id,
                         'amount' => $total_income,
                         'date' => date("Y-m-d"),
                         'left_business' => $left_business,
                         'right_business' => $right_business,
                    ];
                    $matchingID = DB::table('matching_history')->insertGetId($matching_data);
                      
                    if($common_business ==50){
                        $insert_package = [
                            'amount' => $total_income,
                            'user_id' => $position->id,
                            'package_id' => $userPackage->package_id,
                            'status' => 'approved',
                            'matching_status' => 'pending',
                            'payment_type' => 'activation_wallet',
                            'activated_by' => $position->id,
                            'activated_date' => now(),
                        ];
                
                       $userPackageId2= DB::table('user_package')->insertGetId($insert_package);
                        $this->distributeActivationIncomes($userPackageId2);
                    }else{
                        $registration=10;
                        $investamount=$common_business +50;
                       $withdralincome= $total_income-($investamount+$registration);
                       $insert_package = [
                            'amount' => $investamount,
                            'user_id' => $position->id,
                            'package_id' => $userPackage->package_id,
                            'status' => 'approved',
                            'matching_status' => 'pending',
                            'payment_type' => 'activation_wallet',
                            'activated_by' => $position->id,
                            'activated_date' => now(),
                        ];
                
                       $userPackageId2= DB::table('user_package')->insertGetId($insert_package);
                       if($withdralincome>0){
                            $insert_data = [
                                    'type' => $type,
                                    'joined_user' => $position->id,
                                    'received_user' => $position->id,
                                    'amount' => $withdralincome,
                                    'credit_debit' => $credit_debit,
                                    'discription' =>  $message,
                                    'user_package_id' => $userPackageId
                                ];
                                $insertedId = DB::table('income_history')->insertGetId($insert_data);
                                
                                DB::table('income_history')
                                    ->where('id', $insertedId)
                                    ->update([
                                        'income_self_id' => $insertedId,
                                        'matching_history_id' => $matchingID,
                                    ]);
                        
                           DB::table('user')->where('id', $position->id)->increment('withdrawl_wallet', $withdralincome);
                       }
                        $this->distributeActivationIncomes($userPackageId2); 
                    }    
                    
                    
                }
                
                DB::table($carry_table)->insert([
                    'type' =>$type,
                    'package_id' => $userPackage->package_id,
                    'user_id' => $position->id,
                    'left_carry' => $left_carry,
                    'right_carry' => $right_carry
                ]);
            // }
        }
    }
   

    /* -----------------------------------------------------------------------
    - END - Instant Matching Distribution
    -------------------------------------------------------------------------- */
    
    
    /* -----------------------------------------------------------------------
    - BEGIN - Monthly Matching Distribution
    -------------------------------------------------------------------------- */
    
    public function monthly_income_release() {
        $current_date = date("Y-m-d");
        $previous_date = date("Y-m-d", strtotime("-1 month", strtotime($current_date)));
        $matching_history = DB::table("matching_history")->where("date",$previous_date)->where('paid_status', false)->get();
        $firstDayOfMonth = Carbon::now()->startOfMonth();
        foreach ($matching_history as $ih){
            
            $currentMonthIncome = DB::table('income_history')
                ->where('received_user', $ih->user_id)
                ->where('date', '>=', $firstDayOfMonth)
                ->sum('amount');
            
            $credit_debit = "credit";
            $amount = $ih->amount;
            $lapse_amount = 0;
            $message = "Successfully Credited";
            
            $remainingLimit = 4000 - $currentMonthIncome;
            
            if ($remainingLimit <= 0) {
                $credit_debit = "lapse";
                $amount = 0;
                $lapse_amount = $ih->amount;
                $message = "Your Income Has Already Crossed ₹4000 This Month.";
            } elseif ($ih->amount > $remainingLimit) {
                $credit_debit = "credit";
                $amount = $remainingLimit;
                $lapse_amount = $ih->amount - $remainingLimit;
                $message = "₹{$amount} Credited, ₹{$lapse_amount} Lapsed Due To ₹4000 Monthly Limit.";
            } else {
                $credit_debit = "credit";
                $amount = $ih->amount;
                $lapse_amount = 0;
                $message = "Successfully Credited ₹{$amount}.";
            }
            
            DB::table('income_history')->insert([
                "type" => $ih->type,
                "amount" => $amount,
                "laps_amount" => $lapse_amount,
                "received_user" => $ih->user_id,
                "joined_user" => $ih->user_id,
                "credit_debit" => $credit_debit,
                "discription" => $message,
                "matching_history_id" => $ih->id,
            
            ]);

      
            if ($ih->type == "direct_matching") {
                DB::table('user')->where('id',  $ih->user_id)->increment('withdrawl_wallet', $ih->amount);
            } elseif ($ih->type == "team_matching") {
                  DB::table('user')->where('id',  $ih->user_id)->increment('current_team_wallet',  $ih->amount);
        
                $this->handleTeamMatchingBonus($ih->user_id);
            }

                    
            $totalIncomeRecived=DB::table("income_history")->where("income_self_id",$ih->id)->count();
            if(($totalIncomeRecived)>=60){
                DB::table('matching_history')->where('id',$ih->id)->update([
                    'paid_status'=> true
                ]);
            }   
        }
    }
    
    /* -----------------------------------------------------------------------
    - END - Monthly Matching Distribution
    -------------------------------------------------------------------------- */
    
    public function addMatchingJobToQueue($userPackageId){
        dispatch(new \App\Jobs\MatchingDistributionProcess($userPackageId));
    }
    
    /* -----------------------------------------------------------------------
    - Wallet - Only Team Matching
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

    // Optionally, update group_id for each inserted row
    foreach ($teamWalletInserts as $inserted) {
        DB::table('team_wallet')->where('user_id', $inserted['user_id'])->update(['group_id' => $inserted['user_id']]);
    }
            
                // $teamWalletId = DB::table('team_wallet')->insertGetId($teamWalletInserts);
                // DB::table('team_wallet')->where('id', $teamWalletId)->update(['group_id' => $teamWalletId]);
                
                
                DB::table('user')
                    ->where('id', $userId)
                    ->decrement('current_team_wallet', $maxTeamWallet * $times);
                DB::table('user')
                    ->where('id', $userId)
                    ->increment('incentive_wallet', $maxTeamWallet * $times);
            
        }
    }

    
}
