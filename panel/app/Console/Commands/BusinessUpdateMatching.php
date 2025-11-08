<?php

namespace App\Console\Commands;
use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\BtreeController;
use App\Http\Controllers\MLMController;
 use Carbon\Carbon;

class BusinessUpdateMatching extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'businessmatchingupdate:execute';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Matching Update Cron';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        date_default_timezone_set('UTC');
        echo "current Date=".date("Y-m-d H:i:s");
        $this->matchingupdate();
         echo " Completely Done";
    }
    
    
    public function matchingupdate(){
        echo date('Y-m-d H:i:s')."<br>";
        $user_activate=DB::table("user_package")->where('matching_status','pending')->get();
        foreach ($user_activate as $key=>$activate_user){
            $total_amount=$activate_user->amount;
            $user_id=$activate_user->user_id;
            $user=DB::table('user')->where('id',$user_id)->first();
            $refferal=DB::table('user')->where('userid',$user->referal)->first();
                echo " User id=".$user->id." Refferal Id =" .$refferal->id. " Package id=".$activate_user->package_id."<br>";
            //   $mlm=new MLMController();
            //   $mlm->uplineByStarUser($user);
            //   $upline=$mlm->getUplineByStarUser();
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
    
}
