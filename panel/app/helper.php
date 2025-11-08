<?php // Code within app\Helpers\Helper.php

namespace App\Helpers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class Helper
{
    public $leftUsers = array();
    public $rightUsers = array();
    public $centerUsers = array();
    public $isRightSide = false;
    public $isRightSide2 = false;
    
    
    public static function get_currency(){
   $currency=DB::table('business_setup')->select('currency_symbol')->first()->currency_symbol;
        if($currency){
   return $currency;
        }else{
            return '$';
        }

    }
    
      public static function get_business_unit(){
   $unit=DB::table('business_setup')->select('business_unit')->first()->business_unit;
        if($unit){
   return $unit;
        }else{
            return 'BV';
        }

    }
    public static function no_of_record($table,$last_7='all_record')
    {
        
        $date7ago=date('Y-m-d',strtotime('-7days'));

        if($table=='user'){
                        if($last_7=='last7days'){

                
                            $response=DB::table($table)->where('role','user')->where('created_at','>=',$date7ago)->count();
                            return $response;
                            
                        }else{
                        $response=DB::table($table)->where('role','user')->count();
                        return $response;

                        }
        }else{


                    if($last_7=='last7days'){

                        
                        $response=DB::table($table)->where('created_at','>=',$date7ago)->count();
                        return $response;
                        
                    }else{
                    $response=DB::table($table)->count();
                    return $response;

                    } 
        } 
    }


        public static function active_inactive_users($status='active',$last_7='all_record'){ 
       $active_users=array();
        $inactive_users=array();
        $date7ago=date('Y-m-d',strtotime('-7days'));
            $user= DB::table('user')->where('role','user')->get();
             foreach($user as $u){ 

                        if($last_7=='last7days'){ 

                                if(DB::table('user_package')->where('status','approved')->where('user_id',$u->id)->where('created_at','>=',$date7ago)->exists()){

                                    array_push($active_users,$u);
                                }else{
                                    array_push($inactive_users,$u);

                                }

                            }else{

                                        if(DB::table('user_package')->where('status','approved')->where('user_id',$u->id)->exists()){

                                            array_push($active_users,$u);
                                        }else{
                                            array_push($inactive_users,$u);

                                        } 
                            } 

                        }

              
              
                        if($status=='active'){
                        return $active_users;
                        }else{
                        return $inactive_users;

                        } 
        }

        public static function total_collection($last_7='all_record'){
            $date7ago=date('Y-m-d',strtotime('-7days'));

            if($last_7=='last7days'){


                $total_collection=DB::table('user_package')->join('package', 'user_package.package_id', '=', 'package.id')->where('user_package.activated_date','>=',$date7ago)
                ->sum('package.cost');
                return $total_collection;
                 

            }else{
                $total_collection=DB::table('user_package')->join('package', 'user_package.package_id', '=', 'package.id')
                ->sum('package.cost');
                return $total_collection; 
             } 
        } 
        

        public static function total_distribution($last_7='all_record'){
            $date7ago=date('Y-m-d',strtotime('-7days')); 
            if($last_7=='last7days'){  
                $total_distribution=DB::table('income_history')->where('date','>=',$date7ago)
                ->sum('amount'); 
                return $total_distribution; 
            }else{

                $total_distribution=DB::table('income_history')->sum('amount'); 
                return $total_distribution;
                
             }
          
        } 


        public static function fund_request($last_7='all_record'){

            $date7ago=date('Y-m-d',strtotime('-7days'));

            if($last_7=='last7days'){


                $fund_request=DB::table('fund_request')->where('status','pending')->where('created_at','>=',$date7ago)
                ->count();

                return $fund_request;  
            }else{

                $fund_request=DB::table('fund_request')->where('status','pending')->count(); 
                return $fund_request; 
             } 
        } 

        
        public static function withdrawl_request($last_7='all_record'){

            $date7ago=date('Y-m-d',strtotime('-7days'));

            if($last_7=='last7days'){


                $withdrawl_request=DB::table('withdrawl_request')->where('status','pending')->where('created_at','>=',$date7ago)
                ->count();

                return $withdrawl_request;
                 

            }else{

                $withdrawl_request=DB::table('withdrawl_request')->where('status','pending')->count();

                return $withdrawl_request;
                
             }
          
        } 

        public static function top_earners(){

            $top_earners=DB::table('income_history as i')
                            ->join('user', 'user.id', '=', 'i.received_user')
                            ->groupBy('i.received_user')
                            ->selectRaw('i.*,sum(amount) as sum,user.first_name,user.last_name,user.userid')
                            ->where('credit_debit', 'credit')
                            ->orderBy('sum','desc')->take(10)
                            ->get();
            
            return $top_earners;

        }


        public static function recent_joiners(){
             $recent_joiners=DB::table('user')->select('id','first_name','last_name','userid','role','created_at')->where('role','user')
            ->orderBy('created_at','desc')->take(10)->get();
              return $recent_joiners;
  }


        public static function check_active_inactive($user_id,$colorful=false){

            $user_package=DB::table('user_package')->where('user_id',$user_id)->where('status','approved')->exists();
               if($user_package){
                 if($colorful=='colorful'){
                    return "<span style='color:green; font-weight:bold;' >Active<span>";
                    
                 }else{

                 
                return "Active";
                 }


               }else{
                if($colorful=='colorful'){
                    return "<span style='color:red; font-weight:bold;' >Inactive<span>";
                    
                 }else{

                 
                return "Inactive";
                 }
               }


        }

public static function formatted_date($date){

  return date("d-M-Y",strtotime($date));

}
   public static function formatted_datetime($date){

  return date("d-M-Y H:i:s",strtotime($date));

}     
        
public static function filter_record_onedate_to_anotherdate($table,$fromdate, $todate){
        
     return $product_transfer_history=DB::table($table)->whereBetween('invoice_date', [$fromdate, $todate])->get();

}
    public static function getSelfBusiness($userid){
       $up=DB::table('user_package')->where('user_id', $userid)->where('status', 'approved')->get();
        $self_business=0;
        foreach($up as $ups){
            if($ups->package_id==1){
                // $ups->package_id=2;
            }
            $package=DB::table("package")->where('id',$ups->package_id)->first();
            $self_business +=$package->cost;
            }
        return  $self_business;      
    }
    
    public static function getTeamBusiness($userid, $includeSelf = false){
        $total = 0;
        
        $obj = new Helper();
        // $team = $obj->getDownlineUsers($userid);
        $star_user=DB::table("star_user")->where("userid",$userid)->first();
       
        $team= $obj->getLeftRightUsers($star_user,$star_user);
       $business=$obj->getLeftRightBusinessDate($team);
       $total= $business['left']+$business['right'];
       
        
        // if($includeSelf){
        //     $total += DB::table('user_package')->where('user_id', $userid)->where('status', 'approved')->sum('cost');
        // }
        
        // foreach($team as $member){
        //     $total += DB::table('user_package')->where('user_id', $member->id)->where('status', 'approved')->sum('cost');
        // }
        
        return $total;
    }
    
    function getLeftRightUsers($temp_parent, $user, $debug = false){
        echo $debug ? "<br>checking iteration:" . $temp_parent->left_user . "----" . $temp_parent->right_user . "<br>" : "";
        if(!empty($temp_parent)){
        if ($temp_parent->left_user >0) {
            if ($this->isRightSide2 === true) {
                array_push($this->rightUsers, $temp_parent->left_user);
            } else {
                array_push($this->leftUsers, $temp_parent->left_user);
            }
            $left_user_id = $temp_parent->left_user;
            $temp_parent1=DB::table('star_user')->where('userid',$left_user_id)->first();
            $this->getLeftRightUsers($temp_parent1, $user);
        }
        if ($temp_parent->right_user > 0) {
            echo $debug ? $temp_parent->id . "==" . $user->id : "";
            if ($temp_parent->id == $user->id) {
                echo $debug ? "making true" : "";
                $this->isRightSide2 = true;
            }
            if ($this->isRightSide2 === true) {
                array_push($this->rightUsers, $temp_parent->right_user);
            } else {
                array_push($this->leftUsers, $temp_parent->right_user);
            }
            $right_user_id = $temp_parent->right_user;
            $temp_parent2=DB::table('star_user')->where('userid',$right_user_id)->first();
            $this->getLeftRightUsers($temp_parent2, $user);
        }
        if ($temp_parent->center_user > 0) {
            echo $debug ? $temp_parent->id . "==" . $user->id : "";
            if ($temp_parent->id == $user->id) {
                echo $debug ? "making true" : "";
                $this->isRightSide2 = true;
            }
            if ($this->isRightSide2 === true) {
                array_push($this->centerUsers, $temp_parent->center_user);
            } else {
                array_push($this->leftUsers, $temp_parent->center_user);
            }
            $center_user_id = $temp_parent->center_user;
            //echo $debug ? "<br>Counted Right ID---" . $conn->query("select * from user where id=" . $right_user_id)->fetch_assoc()["userid"] . "<br>" : "";
            $temp_parent3=DB::table('star_user')->where('userid',$center_user_id)->first();
            //$temp_parent2 = $conn->query("select * from star_user where userid=" . $right_user_id)->fetch_assoc();
            $this->getLeftRightUsers($temp_parent3, $user);
        }
        }
        return array("left" => $this->leftUsers, "right" => $this->rightUsers,"center" => $this->centerUsers);
    }
    
    function getLeftRightBusinessDate($user_all){
        $total_left_business=0;
        $total_right_business=0;
        $left_user=$user_all['left']; 
        $right_user=$user_all['right'];   
        foreach($right_user as $right_users){
            $up=DB::table("user_package")->where("user_id",$right_users)->get();
            foreach($up as $ups){
            $package=DB::table("package")->where('id',$ups->package_id)->first();
            $total_right_business +=$package->cost;
            }
        }
        foreach($left_user as $left_users){
            $up=DB::table("user_package")->where("user_id",$left_users)->get();
            foreach($up as $ups){
            $package=DB::table("package")->where('id',$ups->package_id)->first();
            $total_left_business +=$package->cost;
            }
        }
        return array("left" => $total_left_business,"right" => $total_right_business);
    }
    
    public static function getrightTeamBusiness($userid, $includeSelf = false){
        $total = 0;
        
        $obj = new Helper();
        // $team = $obj->getDownlineUsers($userid);
        $star_user=DB::table("star_user")->where("userid",$userid)->first();
       
        $team= $obj->getLeftRightUsers($star_user,$star_user);
       $business=$obj->getLeftRightBusinessDate($team);
       $total= $business['right'];
       
        
        // if($includeSelf){
        //     $total += DB::table('user_package')->where('user_id', $userid)->where('status', 'approved')->sum('cost');
        // }
        
        // foreach($team as $member){
        //     $total += DB::table('user_package')->where('user_id', $member->id)->where('status', 'approved')->sum('cost');
        // }
        
        return $total;
    }
    
    public static function getleftTeamBusiness($userid, $includeSelf = false){
        $total = 0;
        
        $obj = new Helper();
        // $team = $obj->getDownlineUsers($userid);
        $star_user=DB::table("star_user")->where("userid",$userid)->first();
       
        $team= $obj->getLeftRightUsers($star_user,$star_user);
       $business=$obj->getLeftRightBusinessDate($team);
       $total= $business['left'];
       
        
        // if($includeSelf){
        //     $total += DB::table('user_package')->where('user_id', $userid)->where('status', 'approved')->sum('cost');
        // }
        
        // foreach($team as $member){
        //     $total += DB::table('user_package')->where('user_id', $member->id)->where('status', 'approved')->sum('cost');
        // }
        
        return $total;
    }
    
// public static function filter_record_onedate($table,$fromdate, $todate){
        
//      return $product_transfer=DB::table($table)->whereBetween('dat_time', [$fromdate, $todate])->get();

// }
}

 
