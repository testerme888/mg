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
        echo "current Date=".date("d-m-Y H:i:s");
       $user_package=DB::table("user_package")->where('status','approved')->where('matching_status','pending')->get();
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
                //   if($checkPairentActive){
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
                      
                //   }
           }
            echo "user id=".$user->userid."<br>";
            DB::table("user_package")->where("id",$up->id)->update(['matching_status'=>'paid']);
       }
    
    }   
    
}
