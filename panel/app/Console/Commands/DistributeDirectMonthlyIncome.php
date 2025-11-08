<?php

namespace App\Console\Commands;
use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\BtreeController;
use App\Http\Controllers\MLMController;
 use Carbon\Carbon;

class DistributeDirectMonthlyIncome extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'distributedirectmonthlyIncome:execute';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Direct Monthly Income Distribution Cron';

    /**
     * Execute the console command.
     */
    public function handle()
    {
          echo "current Date=".date("Y-m-d H:i:s");
            $income_history=DB::table("income_history")->where('type','direct_matching')->where('income_self_id',0)->where("roi_status",'pending')->where('credit_debit','credit')->get();
         foreach ($income_history as $ih){
             $previousDate = Carbon::parse($ih->date);
             $today = Carbon::today();
             $currentDate=date("Y-m-d",strtotime($today));
               echo $currentDate."<br>";
             $totalDays = $previousDate->diffInDays($today);
             $modulusResult=$totalDays%30;
             if($modulusResult==0){
                 $checkExiset=DB::table("income_history")->where("received_user",$ih->received_user)->where("income_self_id",$ih->id)->where("date",$currentDate)->exists();
                 if(!$checkExiset){
                       DB::table("income_history")->insert([
                             "received_user"=>$ih->received_user,
                             "joined_user"=>$ih->joined_user,
                             "type"=>$ih->type,
                             "amount"=>$ih->amount,
                             "invest_amount"=>$ih->invest_amount,
                             "income_self_id"=>$ih->id,
                             "credit_debit"=>'credit',
                             "matching_history_id"=>$ih->matching_history_id,
                             "user_package_id"=>$ih->user_package_id,
                         ]);
                        DB::table("user")->where("id",$ih->received_user)->increment('withdrawl_wallet',$ih->amount);
                       $totalRecivedMonth=DB::table("income_history")->where("income_self_id",$ih->id)->count();
                        if(($totalRecivedMonth+1)>=60){
                            DB::table("income_history")->where("id",$ih->id)->update(['roi_status'=>'paid']);
                        }
                 }
                
                
             }
             echo $ih->received_user." || Amount=".$ih->amount." || Date=".$ih->date." || Total Days=".$totalDays." || Modulus Result=".$modulusResult."<br>";
         }
    
         echo " Completely Done";
    }   
    
     
}
