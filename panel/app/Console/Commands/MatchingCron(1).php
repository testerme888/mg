<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\DB;
 
use App\Http\Controllers\BtreeController;
use App\Http\Controllers\MLMController;
 use Carbon\Carbon;

class MatchingCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'matching:execute';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Matching Cron';

    /**
     * Execute the console command.
     */
    public function handle()
    {
          date_default_timezone_set('UTC');
          echo "current Date=".date("Y-m-d H:i:s");
        
        
        /* --------------------------------------------------------------------------------------------------------------------
        - Sun for Saturaday / Mon for Sunday       => because the cron is running at 12:00 which means next days is right there
        --------------------------------------*/
        if(date("D") == "Sat"){
            echo "today is Saturday !"; 
            return;
        }elseif(date("D") == "Sun"){
            echo "today is sunday";
            return;
        }
     
    $current_date=date("Y-m-d H:i:s");
    $user_tbl=DB::table("user")->where('role','user')->get();
    $payout_report=DB::table("payout_report")->where("type","matching")->orderBy("id","DESC")->first();
    if(!empty($payout_report)){
        $previous_date=$payout_report->date_time;
    }else{
       $previous_date=date("Y-m-d H:i:s",strtotime("-40 days",strtotime($current_date)));
   }
   echo "Current Date=".$current_date."<br>";
   echo "Previous Date=".$previous_date."<br>";
    $total_paying_amount=0;
    foreach($user_tbl as $users){
        $star_user=DB::table("star_user")->where("userid",$users->id)->first();
        $btree= new BtreeController();
        $direct=$btree->getDirect($users);
        $left_right_user= $btree->getLeftRightUsers($star_user,$star_user);
        $business=$btree->getLeftRightBusinessDate($left_right_user,$previous_date);
        $carry_forward=DB::table("carry_forward")->where("user_id",$users->id)->orderBy("id","DESC")->first();
        $total_left_power=DB::table("add_power")->where("user_id",$users->id)->where("date_time",">",$previous_date)->where("position","left")->sum("business");
        $total_right_power=DB::table("add_power")->where("user_id",$users->id)->where("date_time",">",$previous_date)->where("position","right")->sum("business");
        if(!empty($carry_forward)){
            $current_right_carry=$carry_forward->right_carry;
            $current_left_carry=$carry_forward->left_carry;
        }else{
            $current_left_carry=0;
            $current_right_carry=0;
        }
      $current_right_business=$business['right'];
      $current_left_business=$business['left'];
      $right_business=$business['right']+$current_right_carry+$total_right_power;
      $left_business=$business['left']+$current_left_carry+$total_left_power;

            $package=DB::table("package")->first();
           $package_id=$package->id;
           $capping=$package->matching_capping;
                if($right_business>$left_business){
                  $common_business=$left_business;
                    $right_carry=$right_business-$left_business;
                     $left_carry=0;
                  }else{
                   $common_business=$right_business;
                    $left_carry=$left_business-$right_business;
                    $right_carry=0;
                  }
                  
                  
                  if($common_business>0){
                      $total_pair=$common_business/$package->cost;
                      $paying_amount=$total_pair*90;
                  }else{
                      $paying_amount=0;
                      $total_pair=0;
                  }
                  $insert_carry=[
                           "right_carry"=>$right_carry,
                           "left_carry"=>$left_carry,
                           "user_id"=>$users->id,
                      ];
                      
                      if($paying_amount>$capping){
                          $paying_amount2=$capping;
                          $caping_laps=$paying_amount-$capping;
                      }else{
                          $paying_amount2=$paying_amount;
                          $caping_laps=0;
                      }
                      $total_paying_amount += $paying_amount2;
                      if($paying_amount2>0){
                          DB::table('matching_history')->insert([
                            'user_id' =>$users->id,
                            'package_id' =>$package_id,
                            'user_package_id' => $package->id,
                            'amount' => $paying_amount2,
                            'total_pair' => $total_pair,
                            'laps_amount' => $caping_laps,
                            'left_business' => $left_business,
                            'right_business' => $right_business,
                            'credit_debit'=>'credit',
                            'msg'=>'credit successfully'
                            ]);
                    
                     }
                      DB::table("carry_forward")->insert($insert_carry);
                     
                      
                 echo $users->id." ||| Current Package=".$package_id." |||  Caping This Package=".$capping." ||| left Business =".$current_left_business." ||| Right Business=".$current_right_business." ||| left Carry =".$current_left_carry." ||| Right Carry= ".$current_right_carry."||| Left Direct=".$direct['left']."||| right Direct=".$direct['right']."<br>"; 
      
     
   }
   $all_total_business=DB::table("user_package")->where("date_time",'>',$previous_date)->sum('amount');
   $payout_report=[
              "type"=>"matching",
              "total_distribution"=>$total_paying_amount,
              "total_business"=>$all_total_business,
              "total_collection"=>0,
               
       ];
     DB::table("payout_report")->insert($payout_report);

    $this->matchinIncomeDistribute();
    }   
    
        public function matchinIncomeDistribute(){
           $matching_history=DB::table("matching_history")->where("credit_debit",'credit')->where('payment_status','pending')->get();
           foreach($matching_history as $matching_history2){
           $check_package=DB::table("user_package")->where('user_id',$matching_history2->user_id)->where('status','approved')->count();
        //   $perDayIncomeAmount=$matching_history2->amount/30; change condtion 26-05-2025
             $perDayIncomeAmount=$matching_history2->amount/90;
           $total_paid_amount=DB::table("income_history")->where("received_user",$matching_history2->user_id)->where( "matching_history_id", $matching_history2->id)->sum('amount');
           if($check_package<1){
                DB::table('income_history')->insert([
                "received_user"=>$matching_history2->user_id,
                "joined_user"=>$matching_history2->user_id,
                "total_collection"=>$matching_history2->amount,
                "amount"=> $perDayIncomeAmount,
                "type"=>"matching",
                "laps_amount"=>0,
                "credit_debit"=>"hold",
                "discription"=>"successfully",
                "matching_history_id"=> $matching_history2->id,
                ]);
           }else{
               if($total_paid_amount<$matching_history2->amount){
                $total_hold_amount_income_history=DB::table("income_history")->where("received_user",$matching_history2->user_id)->where( "matching_history_id", $matching_history2->id)->where( "credit_debit","hold")->sum('amount');
                 if($total_hold_amount_income_history>0){
                     DB::table('user')->where('id', $matching_history2->user_id)->increment('withdrawl_wallet', $total_hold_amount_income_history);
                     DB::table("income_history")->where("received_user",$matching_history2->user_id)->where( "matching_history_id", $matching_history2->id)->where( "credit_debit","hold")->update(["credit_debit"=>"credit"]);
                   }
               DB::table('income_history')->insert([
                "received_user"=>$matching_history2->user_id,
                "joined_user"=>$matching_history2->user_id,
                "total_collection"=>$matching_history2->amount,
                "amount"=> $perDayIncomeAmount,
                "type"=>"matching",
                "laps_amount"=>0,
                "credit_debit"=>"credit",
                "discription"=>"successfully",
                "matching_history_id"=> $matching_history2->id,
                ]);
                  DB::table('user')->where('id', $matching_history2->user_id)->increment('withdrawl_wallet', $perDayIncomeAmount);
               }else{
                   DB::table("matching_history")->where('id',$matching_history2->id)->update(['payment_status'=>'paid']);
               }
               
           }
       }
    }
    
}
