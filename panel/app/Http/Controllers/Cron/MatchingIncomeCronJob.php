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
use App\Services\DistributionService;
use Carbon\Carbon;
class MatchingIncomeCronJob extends Controller
{
   
      private DistributionService $distributionService;
    
    public function __construct(DistributionService $distributionService){
        $this->distributionService = $distributionService;
    } 
    public function testingBySanchit(){
        //  $user_package=DB::table("user_package")->groupBy('created_at2')->take(5)->skip(40)->get();
        // foreach ($user_package as $user_package2){
        //     echo " Date=".$user_package2->created_at2."<br>";
        //       $this->insertMatchingIncome($user_package2->created_at2);
        // }
        // $this->distributeTeamMonthlyIncome();
        // $this->distributeDiretMonthlyIncome();
        // $this->matchwalletincome();
        // $this->findDataCarray();
        // $this->insertbulkpackage();
        dd("hello");
    }
    
    // public function insertbulkpackage(){
    //   $user=DB::table("user")->where("role",'user')->get();
    //   foreach ($user as $user2){
    //       if(!DB::table("user_package")->where("user_id",$user2->id)->exists()){
    //               echo $user2->id."<br>";
    //                  $insert_package = [
    //                 'amount' => 60,
    //                 'user_id' => $user2->id,
    //                 'package_id' =>1,
    //                 'status' => 'approved',
    //                 'matching_status' => 'pending',
    //                 'payment_type' => 'activation_wallet',
    //                 'activated_by' => $user2->id,
    //                 'activated_date' => now(),
    //             ];
    //           $userPackageId= DB::table('user_package')->insertGetId($insert_package);
    //           $this->distributionService->distributeActivationIncomes($userPackageId);
    //       }
       
    //   }
    // }
    
    public function findDataCarray(){
        die;
          $user=DB::table("user")->where("role",'user')->get();
          $totalId=0;
          foreach ($user as $user2){
            $packageExist=DB::table("user_package")->where("user_id",$user2->id)->where("status",'approved')->exists();
             if($packageExist){
                 $chaildParent=DB::table("user")->where("referal",$user2->userid)->first();
                  if(!empty($chaildParent)){
                 $star_user=DB::table("star_user")->where("userid",$user2->id)->first();
                     $btree=new BtreeController;
                     $team_check= $btree->getLeftRightUsers($star_user,$star_user);
                     $leftRightActive= $btree->leftRightActive($user2);
                     $left_right_business= $btree->getLeftRightBusinessDate($team_check,date("Y-m-d H:i:d",strtotime("-1 days",strtotime($user2->created_at))));
                     if($left_right_business['left']>0 || $left_right_business['right']>0){
                         
                        //  $totalLeftId=$leftRightActive['left']/60;
                        //  $totalrightId=$leftRightActive['right']/60;
                         $totalLeftId=($left_right_business['left']-$leftRightActive['left'])/60;
                         $totalrightId=($left_right_business['right']-$leftRightActive['right'])/60;
                           $totalId++;
                         
                         if(DB::table('matching_history')->where('type','team_matching')->where('user_id',$user2->id)->count()<1){
                            //   DB::table('matching_history')->insert(['user_id'=>$user2->id,"left_business"=>$totalLeftId,"total_left_user"=>$totalLeftId,"right_business"=>$totalrightId,"total_right_user"=>$totalrightId,'type'=>'team_matching']);
                            //   echo $user2->userid." ||| Left Busines=".$totalLeftId." || Right Business=".$totalrightId."<br>";
                         }else{
                             $matchingHistory=DB::table('matching_history')->where('type','team_matching')->where('user_id',$user2->id)->first();
                             if($totalLeftId<$matchingHistory->total_left_user || $totalrightId<$matchingHistory->total_right_user){
                                $leftCarry=max($totalLeftId-$totalrightId,0);
                                $rightCarry=max($totalrightId-$totalLeftId,0);
                                  echo "user id=".$user2->userid."|||". $user2->id." ||| Left Busines=".$totalLeftId." ///".$matchingHistory->total_left_user." || Right Business=".$totalrightId."//".$matchingHistory->total_right_user."<br>";
                                  echo "left carry=".$leftCarry." ||| Right carry=".$rightCarry."<br>";
                                //   DB::table("matching_history")->where('id',$matchingHistory->id)->update(['total_right_user'=>$totalrightId,"total_left_user"=>$totalLeftId,'right_business'=>$rightCarry,'left_business'=>$leftCarry]);
                             }
                            
                         }
                     }
                   
                    //  dump($left_right_business);
             }
              }
       
              
          }
          dump($totalId);
       
    }
     public function matchwalletincome(){
        dd(13121);
        $user=DB::table("user")->where("role","user")->get();
        foreach ($user as $user2){
            $totalRecvivedAmount=DB::table("income_history")->where('type','direct_matching')->where("received_user",$user2->id)->where('credit_debit','credit')->sum('amount');
           $team_walletAmount= DB::table("team_wallet")->where("user_id",$user2->id)->sum('amount');
            $total_withdrwalwallet = DB::table('withdrawl_request')->where('wallet_type','withdrawal_wallet')->where('user_id',$user2->id)->where('status','Approved')->sum('amount');
            //  $allTotalIncome=$team_walletAmount+$totalRecvivedAmount;
             $allTotalIncome=$totalRecvivedAmount;
             $remaningtotalAmount = $allTotalIncome-$total_withdrwalwallet;
            if($user2->withdrawl_wallet<0){
               
                // if($remaningtotalAmount<$user2->withdrawl_wallet){
                    
               
              echo $user2->id." ||| Amount Withdrwal =".$total_withdrwalwallet." ||| Total Recived amount=".$totalRecvivedAmount." ||| Total Remaning Amount=".$remaningtotalAmount." ||| current Withdrwal wallet Amount=".$user2->withdrawl_wallet."<br>";
            //   DB::table("user")->where("id",$user2->id)->update(['incentive_wallet'=>$remaningtotalAmount]);
                // }
            }
        }
    }
    
    public function distributeDiretMonthlyIncome(){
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
    }
    public function distributeTeamMonthlyIncome(){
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
    }
    
    
    public function insertMatchingIncome(){
       $user_package=DB::table("user_package")->where('matching_status','pending')->where('status','approved')->get();
       foreach ($user_package as $up){
            $totalId=1;
            $user=DB::table("user")->where("id",$up->user_id)->first();
            $parent=DB::table("user")->where("userid",$user->referal)->first();
            $mlm= new MLMController();
            $mlm->starUpline($user);
           $getUpline=$mlm->getStarUpline();
           foreach ($getUpline as $getUpline2){
                   $position=$getUpline2->left_right;
                   $checkPairentActive=DB::table("user_package")->where('user_id',$getUpline2->id)->where('status','approved')->exists();
                   if($checkPairentActive){
                       if($parent->id==$getUpline2->id){
                           echo "this user parent <br>";
                            echo $getUpline2->userid." || Potion=".$getUpline2->left_right."<br>";
                             if($position=='left'){
                                     if(DB::table('matching_history')->where('type','direct_matching')->where('user_id',$getUpline2->id)->count()>0){
                                         DB::table('matching_history')->where('user_id',$getUpline2->id)->where('type','direct_matching')->increment('left_business',$totalId);
                                         DB::table('matching_history')->where('user_id',$getUpline2->id)->where('type','direct_matching')->increment('total_left_user',$totalId);
                                     }else{
                                         DB::table('matching_history')->insert(['user_id'=>$getUpline2->id,"left_business"=>$totalId,"total_left_user"=>$totalId,'type'=>'direct_matching']);
                                     }
                                 }else{
                                      if(DB::table('matching_history')->where('type','direct_matching')->where('user_id',$getUpline2->id)->count()>0){
                                         DB::table('matching_history')->where('user_id',$getUpline2->id)->where('type','direct_matching')->increment('right_business',$totalId);
                                         DB::table('matching_history')->where('user_id',$getUpline2->id)->where('type','direct_matching')->increment('total_right_user',$totalId);
                                     }else{
                                         DB::table('matching_history')->insert(['user_id'=>$getUpline2->id,"right_business"=>$totalId,"total_right_user"=>$totalId,'type'=>'direct_matching']);
                                     }
                                 }
                       }else{
                            echo $getUpline2->userid." || Potion=".$getUpline2->left_right."<br>";
                            if($position=='left'){
                                     if(DB::table('matching_history')->where('type','team_matching')->where('user_id',$getUpline2->id)->count()>0){
                                         DB::table('matching_history')->where('user_id',$getUpline2->id)->where('type','team_matching')->increment('left_business',$totalId);
                                         DB::table('matching_history')->where('user_id',$getUpline2->id)->where('type','team_matching')->increment('total_left_user',$totalId);
                                     }else{
                                         DB::table('matching_history')->insert(['user_id'=>$getUpline2->id,"left_business"=>$totalId,"total_left_user"=>$totalId,'type'=>'team_matching']);
                                     }
                                 }else{
                                      if(DB::table('matching_history')->where('type','team_matching')->where('user_id',$getUpline2->id)->count()>0){
                                         DB::table('matching_history')->where('user_id',$getUpline2->id)->where('type','team_matching')->increment('right_business',$totalId);
                                         DB::table('matching_history')->where('user_id',$getUpline2->id)->where('type','team_matching')->increment('total_right_user',$totalId);
                                     }else{
                                         DB::table('matching_history')->insert(['user_id'=>$getUpline2->id,"right_business"=>$totalId,"total_right_user"=>$totalId,'type'=>'team_matching']);
                                     }
                                 }
                       }
                      
                   }
           }
            echo $user->userid."<br>";
            DB::table("user_package")->where("id",$up->id)->update(['matching_status'=>'paid']);
       }
    //   $this->distributeMatchingIncome($date);
    }
    
    public function distributeMatchingIncome(){
        $matching_history=DB::table('matching_history')->where("left_business",'>',0)->where("right_business",'>',0)->get();
        foreach ($matching_history as $mh){
                $currentPackage=DB::table("user_package")->where("user_id",$mh->user_id)->first();
                $commonBusiness = min($mh->left_business, $mh->right_business);
                $leftCarry = max(0, $mh->left_business - $mh->right_business);
                $rightCarry = max(0, $mh->right_business - $mh->left_business);
                $amountPermatching= ($mh->type == 'team_matching') ? 2 : 5;
                $payingAmount=$amountPermatching*$commonBusiness;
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
          DB::table("matching_history")->where('id',$mh->id)->update(['left_business'=>$leftCarry,'right_business'=>$rightCarry]);          
        }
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