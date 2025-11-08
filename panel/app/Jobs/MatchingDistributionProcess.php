<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Services\MLMService;
use App\Services\Impl\MLMServiceImpl;
use DB;

class MatchingDistributionProcess implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    protected $userPackageId; 
    private MLMService $mlmService;
     
    public function __construct($userPackageId)
    {
        
        $this->userPackageId = $userPackageId;
        $this->mlmService = new MLMServiceImpl();
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $this->distributeMatching($this->userPackageId);
    }
    // Here start code  update business 
    public function matchingupdate(){
        echo date('Y-m-d H:i:s')."<br>";
        $user_activate=DB::table("user_package")->where('matching_status','pending')->get();
        foreach ($user_activate as $key=>$activate_user){
            $total_amount=$activate_user->amount;
            $user_id=$activate_user->user_id;
            $user=DB::table('user')->where('id',$user_id)->first();
            $refferal=DB::table('user')->where('userid',$user->referal)->first();
                echo " User id=".$user->id." Refferal Id =" .$refferal->id. " Package id=".$activate_user->package_id."<br>";
          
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
                                    'amount' => DB::raw('amount + '.$total_amount),
                                    'total_left_user' => DB::raw('total_left_user + 1')
                                ]);
                        }else{
                            DB::table('matching_history')->insert(['type'=>$type,'amount'=>$total_amount,'user_id'=>$up->id,"left_business"=>1,"total_left_user"=>1]);
                        }
                    }else{
                        if(DB::table('matching_history')->where('user_id',$up->id)->where("type",$type)->count()>0){
                            DB::table('matching_history')
                                ->where('user_id', $up->id)
                                ->where('type', $type)
                                ->update([
                                    'right_business' => DB::raw('right_business + 1'),
                                    'amount' => DB::raw('amount + '.$total_amount),
                                    'total_right_user' => DB::raw('total_right_user + 1')
                                ]);
                        }else{
                            DB::table('matching_history')->insert(['type'=>$type,'amount'=>$total_amount,'user_id'=>$up->id,"right_business"=>1,'total_right_user'=>1]);
                        }
                    }
                // }
               
             }
              DB::table("user_package")->where('id',$activate_user->id)->update(["matching_status"=>"paid"]);
        }
    }
    
    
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
    
    // here end code to update business 
    // Here start code to Distribution
    
    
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
                     DB::table("user")->where("id",$mh->user_id)->increment('incentive_wallet',$total_income);
                }
            }
            DB::table("matching_history")->where("id", $mh->id)->update([
                'left_business' => $leftCarry,
                'right_business' => $rightCarry
            ]);
            echo "user id= ".$mh->user_id. " ||| Common business= ".$common_business." |||  Paying amount= ".$total_income. " |||   Type= ".$mh->type. " ||| Left business= ".$mh->left_business. " ||| Right business= ".$mh->right_business. " ||| Left Carrry= ".$leftCarry. " ||| Right Carry= ".$rightCarry. "<br>";
        }
        $this->monthly_income_release();
    }

    public function monthly_income_release() {
        $current_date = date("Y-m-d");
        $previous_date = date("Y-m-d", strtotime("-1 month", strtotime($current_date)));
        $matching_history = DB::table("matching_history")->where('paid_status', false)->get();
        $income_history=DB::table("income_history")->where("type","team_matching")->where("date",$previous_date)->orWhere("type","direct_matching")->where("date",$previous_date)->get();
        foreach ($income_history as $ih){
                 $totalIncomeRecived=DB::table("income_history")->where("income_self_id",$ih->id)->count();
                 if($totalIncomeRecived<60){
                     if ($ih->type == "direct_matching") {
                            $paid_status='paid';
                        }elseif ($ih->type == "team_matching") {
                            $paid_status='pending';
                        }
                        DB::table('income_history')->insert([
                            "type" => $ih->type,
                            "amount" => $ih->amount,
                            "total_collection" => $ih->total_collection,
                            "received_user" => $ih->received_user,
                            "joined_user" => $ih->joined_user,
                            "credit_debit" => "credit",
                            "discription" => "successfully",
                            "withdrawal_status" => $paid_status,
                            "matching_history_id" => $ih->matching_history_id,
                        ]);
                
                    // if($paid_status=="paid"){
                        if($ih->type == "direct_matching"){
                            DB::table("user")->where("id",$ih->received_user)->increment('withdrawl_wallet',$ih->amount);
                        }else{
                             DB::table("user")->where("id",$ih->received_user)->increment('incentive_wallet',$ih->amount);
                        }
                    // }
                 }
        }
    }
    
    // Here end code to Distribution 
     
    public function distributeMatching($userPackageId){
        
        $userPackage = DB::table('user_package')->where('id', $userPackageId)->first();
        
        if(!$userPackage) return;
        
        $package_id = $userPackage->package_id;
        $upline = $this->mlmService->starUplineWithPosition($userPackage->user_id);
        $total_paying_amount = 0;
        
        foreach($upline as $parent => $position){
            if($userPackage->package_id == 1 || $userPackage->package_id == 3){
                $carry_table = "carry_forward";
                
                // calculate carry
                $lastCarryForward = DB::table($carry_table)->where('user_id', $parent)->orderBy('id', 'DESC')->first();
                
                $total_left_carry = $total_right_carry = 0;
                if($lastCarryForward){
                    $total_right_carry = $lastCarryForward->right_carry;
                    $total_left_carry = $lastCarryForward->left_carry; 
                }
                
                // calculate business
                $newLeftBusiness = $newRightBusiness = 0;
                $amount = ($package_id < 3) ? $userPackage->amount : $userPackage->amount / 5;
                if ($position === 'left') {
                    $newLeftBusiness = $amount;
                } else {
                    $newRightBusiness = $amount;
                }

                // calculate power
                $total_left_power=DB::table("add_power")
                                ->where("user_id", $parent)
                                ->where('package_id', 1)
                                ->where("is_applied", false)
                                ->where("position","left")
                                ->sum('business');

                $total_right_power=DB::table("add_power")
                                ->where("user_id", $parent)
                                ->where('package_id', 1)
                                ->where("is_applied", false)
                                ->where("position","right")
                                ->sum('business');

               
                
                $left_business = $total_left_carry + $total_left_power + $newLeftBusiness;
                $right_business = $total_right_carry + $total_right_power + $newRightBusiness;
                
                $matching = min($left_business, $right_business);
                
                if($matching > 0){
                    
                    $income = $matching * 5 / 100;
                    
                    $credit_debit = 'lapse';
                    $message = "User is inactive.";
                    $saving = 0;
                    
                    if(DB::table('user_package')->where('user_id', $parent)->where('status', 'approved')->exists()){
                        $credit_debit = 'credit';
                        $message = "Amount credited successfully.";
                        
                        $matchingAmount = $income;
                        $income = $matchingAmount * 80 / 100;
                        $saving = $matchingAmount * 20 / 100;
                    }
                    
                    echo "userId : $parent 
                        ||| package id : $package_id
                        ||| Left : $left_business 
                        ||| Right : $right_business 
                        ||| Income : $income 
                        ||| $credit_debit 
                        <br>"; 
                    
                    DB::table('income_history')->insert([
                        'type' => 'matching',
                        'package_id' => $package_id,
                        'joined_user' => $userPackage->user_id,
                        'received_user' => $parent,
                        'amount' => $income,
                        'saving' => $saving,
                        'credit_debit' => $credit_debit,
                        'discription' =>  $message,
                        'income_package' => 1,
                        'user_package_id' => $userPackageId
                    ]);
                    
                    if($credit_debit == "credit" && $income > 0){
                        $total_paying_amount += $income + $saving;
                        DB::table('user')->where('id', $parent)->increment('withdrawl_wallet', $income);
                        
                        DB::table('user')->where('id', $parent)->increment('retopup_wallet_1', $saving);
                    }
                    
                   
                }
                
                DB::table($carry_table)->insert([
                    'user_id' => $parent,
                    'left_carry' => $left_business - $matching,
                    'right_carry' => $right_business - $matching
                ]);
                
                DB::table("add_power")
                    ->where("user_id", $parent)
                    ->where('package_id', 1)
                    ->where("is_applied", false)
                    ->update([
                        'is_applied' => true,
                        'applied_at' => now()
                    ]);
            }
            
            if($userPackage->package_id == 2 || $userPackage->package_id == 3){
               
                $carry_table = "carry_forward_2";
                
                // calculate carry
                $lastCarryForward = DB::table($carry_table)->where('user_id', $parent)->orderBy('id', 'DESC')->first();
                
                $total_left_carry = $total_right_carry = 0;
                if($lastCarryForward){
                    $total_right_carry = $lastCarryForward->right_carry;
                    $total_left_carry = $lastCarryForward->left_carry; 
                }
                
                // calculate business
                $newLeftBusiness = $newRightBusiness = 0;
                $amount = ($package_id < 3) ? $userPackage->amount : (($userPackage->amount / 5) * 4);
                if ($position === 'left') {
                    $newLeftBusiness = $amount;
                } else {
                    $newRightBusiness = $amount;
                }

                // calculate power
                $total_left_power=DB::table("add_power")
                                ->where("user_id", $parent)
                                ->where('package_id', 2)
                                ->where("is_applied", false)
                                ->where("position","left")
                                ->sum('business');

                $total_right_power=DB::table("add_power")
                                ->where("user_id", $parent)
                                ->where('package_id', 2)
                                ->where("is_applied", false)
                                ->where("position","right")
                                ->sum('business');

              
                $left_business = $total_left_carry + $total_left_power + $newLeftBusiness;
                $right_business = $total_right_carry + $total_right_power + $newRightBusiness;
                
                $matching = min($left_business, $right_business);
                
               
                if($matching > 0){
                     $income = $matching * 5 / 100;
                
                    $credit_debit = 'lapse';
                    $message = "User is inactive.";
                    $saving = 0;
                    
                        if(DB::table('user_package')->where('user_id', $parent)->where('status', 'approved')->exists()){
                            $credit_debit = 'credit';
                            $message = "Amount credited successfully.";
                            
                            $matchingAmount = $income;
                            $income = $matchingAmount * 80 / 100;
                            $saving = $matchingAmount * 20 / 100;
                        }
                    
                        echo "userId : $parent 
                            ||| package id : $package_id
                            ||| Left : $left_business 
                            ||| Right : $right_business 
                            ||| Income : $income 
                            ||| $credit_debit 
                         
                        <br>"; 
                    
                        $incomeId = DB::table('income_history')->insertGetId([
                            'type' => 'matching',
                            'package_id' => $package_id,
                            'joined_user' => $userPackage->user_id,
                            'received_user' => $parent,
                            'amount' => $income,
                            'saving' => $saving,
                            'credit_debit' => $credit_debit,
                            'discription' =>  $message,
                             'income_package' => 2,
                              'user_package_id' => $userPackageId
                        ]);
                        
                        DB::table('matching_details')->insert([
                            'income_history_id' => $incomeId,
                            'left_business' => $left_business,
                            'right_business' => $right_business,
                        ]);
                        
                        if($credit_debit == "credit" && $income > 0){
                            $total_paying_amount += $income + $saving;
                            DB::table('user')->where('id', $parent)->increment('withdrawl_wallet', $income);
                            
                            DB::table('user')->where('id', $parent)->increment('retopup_wallet_2', $saving);
                        }
                    }
                    
                DB::table($carry_table)->insert([
                    'user_id' => $parent,
                    'left_carry' => $left_business - $matching,
                    'right_carry' => $right_business - $matching
                ]);
                
                DB::table("add_power")
                    ->where("user_id", $parent)
                    ->where('package_id', 2)
                    ->where("is_applied", false)
                    ->update([
                        'is_applied' => true,
                        'applied_at' => now()
                ]);
            }
            
            DB::table('add_power')->where('user_id', $parent)->whereIn('package_id',[$userPackage->package_id ,3] )->update(['is_applied' => true]);
            
        }
    }
    

}
