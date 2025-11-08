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
        echo "current Date=".date("Y-m-d H:i:s");
        $matching_history=DB::table('matching_history')->where("left_business",'>',0)->where("right_business",'>',0)->get();
        foreach ($matching_history as $mh){
                $currentPackage=DB::table("user_package")->where("user_id",$mh->user_id)->first();
                $commonBusiness = min($mh->left_business, $mh->right_business);
                $leftCarry = max(0, $mh->left_business - $mh->right_business);
                $rightCarry = max(0, $mh->right_business - $mh->left_business);
                $amountPermatching= ($mh->type == 'team_matching') ? 2 : 5;
                $payingAmount=$amountPermatching*$commonBusiness;
                if(!empty($currentPackage)){
                             DB::table("income_history")->insert([
                                      "type"=>$mh->type,
                                      "amount"=>$payingAmount,
                                      "invest_amount"=>$commonBusiness,
                                      "received_user"=>$mh->user_id,
                                      "joined_user"=>$mh->user_id,
                                      "matching_history_id"=>$mh->id,
                                      "credit_debit"=>'credit',
                                      "user_package_id"=>$currentPackage->package_id,
                            ]);
                        $columnName= ($mh->type == 'team_matching') ? 'current_team_wallet' :'withdrawl_wallet';
                        DB::table("user")->where("id",$mh->user_id)->increment($columnName,$payingAmount);
                         if($mh->type == 'team_matching'){
                              $user=DB::table("user")->where("id",$mh->user_id)->first();
                             if($user->current_team_wallet>=20){
                                  $this->checkMonthlyIncomeAmount($user);
                             }
                           
                          }
                }
               
          DB::table("matching_history")->where('id',$mh->id)->update(['left_business'=>$leftCarry,'right_business'=>$rightCarry]); 
          echo "user ID=".$mh->user_id." || Left Business=".$mh->left_business." || Right Business=".$mh->right_business."<br>";
        }
    
         echo " Completely Done";
    }   
    
          public function checkMonthlyIncomeAmount($user){
               $countNo=floor($user->current_team_wallet/20);
               $amount=$countNo*20;
              $lastInsertGetId=DB::table('team_wallet')->insertGetId([
                         "user_id"=>$user->id,
                         "amount"=>$amount,
                         "current_team_wallet"=>$user->current_team_wallet,
                         "incentive_wallet"=>$amount,
                         "distribution_status"=>1,
                         "roi_status"=>'pending',
                    ]);
                 DB::table("team_wallet")->where('id',$lastInsertGetId)->update(['group_id'=>$lastInsertGetId]);
                 DB::table("user")->where("id",$user->id)->increment('incentive_wallet',$amount);
                 DB::table("user")->where("id",$user->id)->decrement('current_team_wallet',$amount);   
            }
     
}
