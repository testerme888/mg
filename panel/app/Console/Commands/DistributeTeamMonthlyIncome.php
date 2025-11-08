<?php

namespace App\Console\Commands;
use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\BtreeController;
use App\Http\Controllers\MLMController;
 use Carbon\Carbon;

class DistributeTeamMonthlyIncome extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'distributeteammonthlyincome:execute';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Team Monthly Income Distribution Cron';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        echo "current Date=".date("Y-m-d H:i:s");
         $teamWallet=DB::table("team_wallet")->where('distribution_status',1)->where("roi_status",'pending')->get();
         foreach ($teamWallet as $tw){
             $previousDate = Carbon::parse($tw->created_at);
             $today = Carbon::today();
             $currentDate=date("Y-m-d",strtotime($today));
               echo $currentDate."<br>";
             $totalDays = $previousDate->diffInDays($today);
             $modulusResult=$totalDays%30;
             if($modulusResult==0){
                 $checkExiset=DB::table("team_wallet")->where("user_id",$tw->user_id)->where("group_id",$tw->id)->where("created_at",$currentDate)->exists();
                 if(!$checkExiset){
                       DB::table("team_wallet")->insert([
                             "user_id"=>$tw->user_id,
                             "amount"=>$tw->amount,
                             "current_team_wallet"=>0,
                             "incentive_wallet"=>$tw->amount,
                             "group_id"=>$tw->id
                         ]);
                        DB::table("user")->where("id",$tw->user_id)->increment('incentive_wallet',$tw->amount);
                       $totalRecivedMonth=DB::table("team_wallet")->where("group_id",$tw->id)->count();
                        if($totalRecivedMonth>=60){
                            DB::table("team_wallet")->where("id",$tw->id)->update(['roi_status'=>'paid']);
                        }
                 } 
             }
             echo $tw->user_id." || Amount=".$tw->amount." || Date=".$tw->created_at." || Total Days=".$totalDays." || Modulus Result=".$modulusResult."<br>";
         }
    
         echo " Completely Done";
    }   
    
     
}
