<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\DB;
 use App\Http\Controllers\BtreeController;
use App\Http\Controllers\MLMController;
 use Carbon\Carbon;
 

class RoiCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'roi:execute';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Roi Cron';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        
        echo "current Date=".date("Y-m-d H:i:s");
        
        // die('died');
        $this->distributeRoi();
        
        echo " ------ Distribute roi income ----- ";
       
        
        echo "--end--";
        
    }
    
    
     public function distributeRoi(){
         
         
           date_default_timezone_set('UTC');
           $current_day=date("D");
            if($current_day=="Sat"){
                  echo "Today Saturday";
            }elseif($current_day=="Sun"){
                 echo "Today Sunday";
            }else{
                $this->roiDistribution();
            }
     }
    
    
  public function roiDistribution($todayDate = null){
    
    if(!$todayDate){
        $todayDate = now()->format('Y-m-d H:i:s');
    }  
       
    $user_packages = DB::table('user_package')
                        ->join('package', 'user_package.package_id', '=', 'package.id')
                        ->distinct('user_package.user_id')
                        ->where('roi_status', 'pending')
                        ->where('activated_date', '<=', $todayDate)
                        ->select('user_package.*', 'package.roi_amount', 'package.roi_count')
                        ->get();
                            
       foreach($user_packages as $user_package){
           
           $totalRoi = DB::table('income_history')
                        ->where('user_package_id', $user_package->id)
                        ->where('received_user', $user_package->user_id)
                        ->count();
                        
            if($totalRoi >= $user_package->roi_count){
                continue;
            }
            
            if(DB::table('income_history')->where('received_user', $user_package->user_id)->where('type', 'roi')->where('date', date('Y-m-d', strtotime($todayDate)))->exists()){
                echo "$user_package->user_id : already generated <br>";
                continue;
            }
            
            // Check status User active or not 
            
            $check_package=DB::table("user_package")->where('user_id',$user_package->user_id)->where('status','approved')->count();
            $credit_debit = "laps";
            if($check_package > 0){
                 $credit_debit = "credit";
                DB::table('user')->where('id', $user_package->user_id)->increment('withdrawl_wallet', $user_package->roi_amount);
            
            }
            
            
            
            
            DB::table('income_history')->insert([
                    'type' => 'roi',
                    'amount' => $user_package->roi_amount,
                    'credit_debit' => $credit_debit,
                    'invest_amount' => $user_package->amount,
                    'user_package_id' => $user_package->id,
                    'received_user' => $user_package->user_id,
                    'joined_user' => $user_package->user_id,
                     "date"=>date('Y-m-d', strtotime($todayDate)),
                    "date_time"=> $todayDate,
                    
            ]);
            if($totalRoi + 1 >= $user_package->roi_count){
                DB::table('user_package')->where('id', $user_package->id)->update([
                        'roi_status' => 'paid'
                ]);
            }
       }
   }


    
}
