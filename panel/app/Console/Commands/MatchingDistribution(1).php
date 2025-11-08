<?php

namespace App\Console\Commands;
use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\BtreeController;
use App\Http\Controllers\MLMController;
 use Carbon\Carbon;

class MatchingDistribution extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'matchingdistribution:execute';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Matching Distribution Cron';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        date_default_timezone_set('UTC');
        echo "current Date=".date("Y-m-d H:i:s");
        $this->matching_distribution();
         echo " Completely Done";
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
    
}
