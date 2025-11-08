<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
 
 

class RoyalityCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'royality:execute';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Royality Cron';

    /**
     * Execute the console command.
     */
    public function handle()
    {
       
         echo "current Date=".date("d-m-Y H:i:s");
         $current_day=date("D");
        if($current_day=="Sat"){
              echo "Today Saturday";
        }elseif($current_day=="Sun"){
             echo "Today Sunday";
        }else{
        $current_date=date("Y-m-d");
        $roi_date=DB::table("income_history")->where("type","roi")->orderBy("id","desc")->first();
        if(!empty($roi_date)){
            $previus_date=$roi_date->date;
        }else{
            $previus_date=date("Y-m-d",strtotime("-1 day",strtotime(date("Y-m-d"))));
        }
        if($current_date!=$previus_date){
            // update code with sanchit singh 26/10/2024
        // $roi_percent=0.5;
       $user_package=DB::table("user_package")->groupBy("user_id")->get();
       if(!empty($user_package[0])){
          
       foreach($user_package as $up){
           $recived_roi_percent=DB::table("user_package")->where("user_id",$up->user_id)->where("recived_roi_percent",">",0)->first();
           if(!empty($recived_roi_percent)){
                $roi_percent=$recived_roi_percent->recived_roi_percent;
           }else{
                $roi_percent=0.5;
           }
           $total_invest_amount=DB::table("user_package")->where("user_id",$up->user_id)->where("status","approved")->sum('amount');
           if($total_invest_amount>0){
          $total_invest_amount3=$total_invest_amount*3;
           $paying_amount=$total_invest_amount*$roi_percent/100;
                
                $current_recived_direct=DB::table("income_history")->where("received_user",$up->user_id)->where("credit_debit","credit")->where("type","direct")->sum('amount');
                $current_recived_level=DB::table("income_history")->where("received_user",$up->user_id)->where("credit_debit","credit")->where("type","level")->sum('amount');
                $current_recived_roi=DB::table("income_history")->where("received_user",$up->user_id)->where("credit_debit","credit")->where("type","roi")->sum('amount');
                $current_recived_club=DB::table("income_history")->where("received_user",$up->user_id)->where("credit_debit","credit")->where("type","club_income")->sum('amount');
                        
                        
            $current_recived_amount=$current_recived_direct+$current_recived_level+$current_recived_roi+$current_recived_club;
            $total_income=$current_recived_amount+$paying_amount;
           echo "user id=".$up->user_id." |||| Total Amount=".$total_invest_amount." |||| Total Amount 3 Guna=".$total_invest_amount3." |||| Paying Amount=".$paying_amount." |||| Current Recived Amount=".$current_recived_amount."<br>";
           if($total_invest_amount3>$current_recived_amount){
               if($total_invest_amount3>=$total_income){
                    $insert_income=[
                            "credit_debit"=>'credit',
                            "received_user"=>$up->user_id,
                            "joined_user"=>$up->user_id,
                            "laps_amount"=>0,
                            "amount"=>$paying_amount,
                            "type"=>'roi',
                            "invest_amount"=>$total_invest_amount, 
                           ];
                             DB::table("income_history")->insert($insert_income);
                             DB::table("user")->where("id",$up->user_id)->increment("withdrawl_wallet",$paying_amount);
               }else{
                 $paying_amount2=$total_invest_amount3-$current_recived_amount;
                 $laps_amount=$paying_amount-$paying_amount2;
                  $insert_income=[
                            "credit_debit"=>'credit',
                            "received_user"=>$up->user_id,
                            "joined_user"=>$up->user_id,
                            "laps_amount"=>$laps_amount,
                            "amount"=>$paying_amount2,
                            "type"=>'roi',
                             "invest_amount"=>$total_invest_amount,
                           
                           ];
                             DB::table("income_history")->insert($insert_income);
                             DB::table("user")->where("id",$up->user_id)->increment("withdrawl_wallet",$paying_amount2);
               }
           }else{
               $insert_income=[
                            "credit_debit"=>'laps',
                            "received_user"=>$up->user_id,
                            "joined_user"=>$up->user_id,
                            "laps_amount"=>$paying_amount,
                            "amount"=>0,
                            "type"=>'roi',
                             "invest_amount"=>$total_invest_amount,
                           ];
                   DB::table("income_history")->insert($insert_income);
           }
           
       }  
       }}else{
           echo "not found roi";
       }
    }
    else{
      echo "Today Already Genrated";
    }
    }
    
    $this->DirectIncomeCron();
    
    }
    
     public function DirectIncomeCron(){
        $direct_income=DB::table("income_history")->where( "type",'direct')->where( "credit_debit","inactive")->get();
        if(!empty($direct_income[0])){
       foreach($direct_income as $di){
           
           $total_invest_amount=DB::table("user_package")->where("user_id",$di->received_user)->where("status","approved")->sum('amount');
           if($total_invest_amount>0){
               $total_invest_amount3=$total_invest_amount*3;
                 $paying_amount=$di->amount;
               $current_recived_direct=DB::table("income_history")->where("received_user",$di->received_user)->where("credit_debit","credit")->where("type","direct")->sum('amount');
                $current_recived_level=DB::table("income_history")->where("received_user",$di->received_user)->where("credit_debit","credit")->where("type","level")->sum('amount');
                $current_recived_roi=DB::table("income_history")->where("received_user",$di->received_user)->where("credit_debit","credit")->where("type","roi")->sum('amount');
                $current_recived_club=DB::table("income_history")->where("received_user",$di->received_user)->where("credit_debit","credit")->where("type","club_income")->sum('amount');
                 
            $current_recived_amount=$current_recived_direct+$current_recived_level+$current_recived_roi + $current_recived_club;
            $total_income=$current_recived_amount+$paying_amount;
            if($total_invest_amount3>$current_recived_amount){
                 if($total_invest_amount3>=$total_income){
                       DB::table("income_history")->where("id",$di->id)->update(["credit_debit"=>"credit","laps_amount"=>"0","amount"=>$paying_amount]);
                      DB::table("user")->where("id",$di->received_user)->increment("incentive_wallet",$paying_amount);
                      
                  }else{
                 $paying_amount2=$total_invest_amount3-$current_recived_amount;
                 $laps_amount=$paying_amount-$paying_amount2;
                   DB::table("income_history")->where("id",$di->id)->update(["credit_debit"=>"credit","laps_amount"=>$laps_amount,"amount"=>$paying_amount2]);
                      DB::table("user")->where("id",$di->received_user)->increment("incentive_wallet",$paying_amount2);
               }
            }else{
                 DB::table("income_history")->where("id",$di->id)->update(["credit_debit"=>"laps"]);
            }
           }else{
               DB::table("income_history")->where("id",$di->id)->update(["credit_debit"=>"laps"]);
           }
           
       }}else{
           echo "not found direct";
       }
    }
    
  
      
      
        
     
  
    
    
    
    
}
