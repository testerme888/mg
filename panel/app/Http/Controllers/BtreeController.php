<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
class BtreeController extends Controller
{
    public $countLeft = 0;
    public $countRight = 0;
    public $leftUsers = array();
    public $rightUsers = array();
    public $isRightSide = false;
    public $isRightSide2 = false;
    public $tempUser;
    public $levellist = array();
    public $uplinelist = array();
    public $star_users_new = array();
    public $i;
    public $sequence_array=array();
 
   public $key=0;
   public $max_left_level=0;
   public $max_right_level=0;
     public $star_user_send=false;
    
    
    function findPlaceNew($star_parent, $side = '', $joining_user, $user_package)
    {
        $temp_parent = $star_parent;
        // dd($temp_parent);
        if ($side == "left") {

            if ($temp_parent != NULL) {

                if ($temp_parent->left_user > 0) {
                    // echo "parent has left user";
                    $left_user_id = $temp_parent->left_user;
                    $temp_parent=DB::table('star_user')->where('userid',$left_user_id)->first();
                   // $temp_parent = $conn->query("select * from star_user where userid=" . $left_user_id)->fetch_assoc();
                    $this->findPlaceNew($temp_parent, $side, $joining_user, $user_package);
                } else {
                    //  echo "parent has no left user";

                   $data=array();
                   $update_data=array();
                   $data['userid']=$joining_user->id;
                   $data['package_id']=1;
                   DB::table('star_user')->insert($data);
                   $update_data['left_user']=$joining_user->id;
                   $id=$temp_parent->id;
                   DB::table('star_user')->where('id' , $id)->update($update_data);
                   DB::table('user')->where('id' , $joining_user->id)->update(['position'=>$side]);
    // $sql = "insert into star_user(userid,package_id,left_user,right_user,left_count,right_count,matching_count,is_active) values(" . $joining_user["id"] . "," . $user_package["package_id"] . ",'0','0','0','0','0','0'); ";
    //                 $conn->query($sql);
                    // $sql = "update star_user set left_user=" . $joining_user["id"] . " where id=" . $temp_parent["id"];
                    // $conn->query($sql);
                }
            } else {
                // echo "In outer else blanck";
                // $sql = "insert into star_user(userid,package_id,left_user,right_user,left_count,right_count,matching_count,is_active) values(" . $joining_user["id"] . "," . $user_package["package_id"] . ",'0','0','0','0','0','0'); ";
                // $conn->query($sql);
                $data=array();
                $data['userid']=$joining_user->id;
                $data['package_id']=1;
                DB::table('star_user')->insert($data);
            }
            echo "In outer "  ;
        } elseif ($side == "right") {
            if ($temp_parent != NULL) {
                if ($temp_parent->right_user > 0) {
                    echo "parent has right user";
                    $right_user_id = $temp_parent->right_user;

                    $temp_parent=DB::table('star_user')->where('userid',$right_user_id)->first();
                    //$temp_parent = $conn->query("select * from star_user where userid=" . $right_user_id)->fetch_assoc();
                    $this->findPlaceNew($temp_parent, $side, $joining_user, $user_package);
                    
                } else {

                    $data=array();
                    $update_data=array();
                    $data['userid']=$joining_user->id;
                    $data['package_id']=1;
                    DB::table('star_user')->insert($data);
                    $update_data['right_user']=$joining_user->id;
                    $id=$temp_parent->id;
                    DB::table('star_user')->where('id' , $id)->update($update_data);
                    DB::table('user')->where('id' , $joining_user->id)->update(['position'=>$side]);

                    // echo "parent has no right user";
                    // $sql = "insert into star_user(userid,package_id,left_user,right_user,left_count,right_count,matching_count,is_active) values(" . $joining_user["id"] . "," . $user_package["package_id"] . ",'0','0','0','0','0','0'); ";
                    // $conn->query($sql);
                    // $sql = "update star_user set right_user=" . $joining_user["id"] . " where id=" . $temp_parent["id"];
                    // $conn->query($sql);
                }
            } else {
                echo "In outer else blanck";


                $data=array();
              
                $data['userid']=$joining_user->id;
                $data['package_id']=1;
                DB::table('star_user')->insert($data);
                // $sql = "insert into star_user(userid,package_id,left_user,right_user,left_count,right_count,matching_count,is_active) values(" . $joining_user["id"] . "," . $user_package["package_id"] . ",'0','0','0','0','0','0'); ";

                // $conn->query($sql);
            }
            echo "In outer "  ;
        }
    }



    function getDirect($user){
        $referal=DB::table("user")->where("referal",$user->userid)->get();
        $total_left_direct=0;
        $total_right_direct=0;
        foreach ($referal as $referals){
            if($referals->position=="left"){
                if(DB::table("user_package")->where("user_id",$referals->id)->where('status','approved')->count()>0){
                    $total_left_direct++;
                }
            }elseif($referals->position=="right"){
                if(DB::table("user_package")->where("user_id",$referals->id)->where('status','approved')->count()>0){
                    $total_right_direct++;
                }
            }
        }
        
        return array("left" => $total_left_direct,"right" => $total_right_direct);
    }











    /* BEGIN - replaced by shubham at 31-3-2025 */
    // function getLeftRightUsers($temp_parent, $user, $debug = false)
    // {
    //     echo $debug ? "<br>checking iteration:" . $temp_parent->left_user . "----" . $temp_parent->right_user . "<br>" : "";
        
    //     if ($temp_parent->left_user > 0) {
    //         if ($this->isRightSide2 === true) {
    //             // echo $temp_parent["right_user"]."-- 1 if";
    //             array_push($this->rightUsers, $temp_parent->left_user);
              
    //         } else {
            
    //             array_push($this->leftUsers, $temp_parent->left_user);
    //         }
    //         // $this->countLeft++;
    //         $left_user_id = $temp_parent->left_user;
    //         // echo $debug ? "<br>Counted Left ID---" . $conn->query("select * from user where id=" . $left_user_id)->fetch_assoc()["userid"] . "<br>" : "";
    //         $temp_parent1=DB::table('autopool_user')->where('userid',$left_user_id)->first();
           
    //       // $temp_parent1 = $conn->query("select * from star_user where userid=" . $left_user_id)->fetch_assoc();
    //         $this->getLeftRightUsers($temp_parent1, $user);
    //     }
    //     if ($temp_parent->right_user > 0) {
    //         echo $debug ? $temp_parent->id . "==" . $user->id : "";
    //         if ($temp_parent->id == $user->id) {
    //             echo $debug ? "making true" : "";

    //             $this->isRightSide2 = true;
    //         }
    //         if ($this->isRightSide2 === true) {

    //             array_push($this->rightUsers, $temp_parent->right_user);
    //         } else {
    //             array_push($this->leftUsers, $temp_parent->right_user);
    //         }
    //         $right_user_id = $temp_parent->right_user;
    //         //echo $debug ? "<br>Counted Right ID---" . $conn->query("select * from user where id=" . $right_user_id)->fetch_assoc()["userid"] . "<br>" : "";
    //         $temp_parent2=DB::table('autopool_user')->where('userid',$right_user_id)->first();
    //         //$temp_parent2 = $conn->query("select * from star_user where userid=" . $right_user_id)->fetch_assoc();
    //         $this->getLeftRightUsers($temp_parent2, $user);
    //     }

    //     return array("left" => $this->leftUsers, "right" => $this->rightUsers);
    // }
    //  function getLeftRightUsers($temp_parent, $user, $debug = false)
    // {
        
    //     if($temp_parent == null){
    //         return;
    //     }
    //     echo $debug ? "<br>checking iteration:" . $temp_parent->left_user . "----" . $temp_parent->right_user . "<br>" : "";
    //     // if(!empty($temp_parent)){
    //     if ($temp_parent->left_user > 0) {
    //         if ($this->isRightSide2 === true) {
    //             array_push($this->rightUsers, $temp_parent->left_user);
              
    //         } else {
            
    //             array_push($this->leftUsers, $temp_parent->left_user);
    //         }
    //         $left_user_id = $temp_parent->left_user;
    //         $temp_parent1=DB::table('star_user')->where('userid',$left_user_id)->first();
    //         $this->getLeftRightUsers($temp_parent1, $user);
    //     }
    //     if ($temp_parent->right_user > 0) {
    //         echo $debug ? $temp_parent->id . "==" . $user->id : "";
    //         if ($temp_parent->id == $user->id) {
    //             echo $debug ? "making true" : "";

    //             $this->isRightSide2 = true;
    //         }
    //         if ($this->isRightSide2 === true) {

    //             array_push($this->rightUsers, $temp_parent->right_user);
    //         } else {
    //             array_push($this->leftUsers, $temp_parent->right_user);
    //         }
    //         $right_user_id = $temp_parent->right_user;
    //         $temp_parent2=DB::table('star_user')->where('userid',$right_user_id)->first();
    //         $this->getLeftRightUsers($temp_parent2, $user);
    //     }
    //     // if ($temp_parent->center_user > 0) {
    //     //     echo $debug ? $temp_parent->id . "==" . $user->id : "";
    //     //     if ($temp_parent->id == $user->id) {
    //     //         echo $debug ? "making true" : "";

    //     //         $this->isRightSide2 = true;
    //     //     }
    //     //     if ($this->isRightSide2 === true) {

    //     //         array_push($this->centerUsers, $temp_parent->center_user);
    //     //     } else {
    //     //         array_push($this->leftUsers, $temp_parent->center_user);
    //     //     }
    //     //     $center_user_id = $temp_parent->center_user;
    //     //     //echo $debug ? "<br>Counted Right ID---" . $conn->query("select * from user where id=" . $right_user_id)->fetch_assoc()["userid"] . "<br>" : "";
    //     //     $temp_parent3=DB::table('star_user')->where('userid',$center_user_id)->first();
    //     //     //$temp_parent2 = $conn->query("select * from star_user where userid=" . $right_user_id)->fetch_assoc();
    //     //     $this->getLeftRightUsers($temp_parent3, $user);
    //     // }

            
    //     // }
    //     return array("left" => $this->leftUsers, "right" => $this->rightUsers,"center" => []);
    // }
    public function leftRightActive($user2){
         $chaildParent=DB::table("user")->where("referal",$user2->userid)->get();
         $total_right_business=0;
         $total_left_business=0;
         foreach ($chaildParent as $chaildParent2){
             if($chaildParent2->position=="left"){
                    $up=DB::table("user_package")->where("user_id",$chaildParent2->id)->where('matching_status','paid')->first();
               if(!empty($up)){
                   $package=DB::table("package")->where('id',$up->package_id)->first();
                   $total_left_business +=$package->cost;
               }
             }else{
                  $up=DB::table("user_package")->where("user_id",$chaildParent2->id)->where('matching_status','paid')->first();
               if(!empty($up)){
                   $package=DB::table("package")->where('id',$up->package_id)->first();
                   $total_right_business +=$package->cost;
               }
             }
         }
         return array("left" => $total_left_business,"right" => $total_right_business);
    }
    function getLeftRightUsers($temp_parent, $user, $debug = false)
    {
        if ($temp_parent->left_user > 0) {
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
            if ($temp_parent->id == $user->id) {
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
           
            if ($temp_parent->id == $user->id) {
                $this->isRightSide2 = true;
            }
            if ($this->isRightSide2 === true) {

                array_push($this->centerUsers, $temp_parent->center_user);
            } else {
                array_push($this->leftUsers, $temp_parent->center_user);
            }
            $center_user_id = $temp_parent->center_user;
            $temp_parent3=DB::table('star_user')->where('userid',$center_user_id)->first();
            $this->getLeftRightUsers($temp_parent3, $user);
        }
        // return array("left" => $this->leftUsers, "right" => $this->rightUsers,"center" => $this->centerUsers);
        return array("left" => $this->leftUsers, "right" => $this->rightUsers);
    }

    /* END - replaced by shubham at 31-3-2025 */
    
    
       function getLeftRightBusinessDate2($user_all,$previous_date)
        {
         $total_left_business=0;
         $total_right_business=0;
         $left_user=$user_all['left']; 
         $right_user=$user_all['right']; 
        foreach($right_user as $right_users){
           $up=DB::table("user_package")->where("created_at2",$previous_date)->where("user_id",$right_users)->first();
               if(!empty($up)){
                   $package=DB::table("package")->where('id',$up->package_id)->first();
                   $total_right_business +=$package->cost;
               }
        }
        foreach($left_user as $left_users){
               $up=DB::table("user_package")->where("created_at2",$previous_date)->where("user_id",$left_users)->first();
               if(!empty($up)){
                   $package=DB::table("package")->where('id',$up->package_id)->first();
                   $total_left_business +=$package->cost;
               }
        }
          return array("left" => $total_left_business,"right" => $total_right_business);
    }
    
    
    function getLeftRightBusinessDate($user_all,$previous_date)
        {
         $total_left_business=0;
         $total_right_business=0;
         $left_user=$user_all['left']; 
         $right_user=$user_all['right']; 
        foreach($right_user as $right_users){
              $up=DB::table("user_package")->where("date_time",">",$previous_date)->where("user_id",$right_users)->first();
               if(!empty($up)){
                   $package=DB::table("package")->where('id',$up->package_id)->first();
                   $total_right_business +=$package->cost;
               }
        }
        foreach($left_user as $left_users){
            
               $up=DB::table("user_package")->where("date_time",">",$previous_date)->where("user_id",$left_users)->first();
               if(!empty($up)){
                   $package=DB::table("package")->where('id',$up->package_id)->first();
                   $total_left_business +=$package->cost;
               }
           
        }
        
         return array("left" => $total_left_business,"right" => $total_right_business);
    }
    

  function getLeftRightBusinessAll($user_all)
    {
         $total_left_business=0;
         $total_right_business=0;
         $left_user=$user_all['left']; 
         $right_user=$user_all['right']; 
        foreach($right_user as $right_users){
              $right_bv=DB::table("user_package")->where("user_id",$right_users)->sum('amount');
               $total_right_business +=$right_bv;
        }
        foreach($left_user as $left_users){
              $left_bv=DB::table("user_package")->where("user_id",$left_users)->sum('amount');
               $total_left_business +=$left_bv;
        }
            return array("left" => $total_left_business,"right" => $total_right_business);
    }










function findPlaceDirectNew($conn,$direct_star_parent,$joining_user,$direct_user){
    //parameter info
               // $direct_star_parent ----> is the row data of direct star user table  where user_id and direct_user is equal
               
               //  joining_user ----> is  joining_user_id
                //  direct_user ----> is  direct_user_id
    
     //parameter info end 
     
     
    if($direct_star_parent['left_user']==0){
        
      
        
        //"UPDATE `direct_star_user` SET  `left_user`='$joining_user'  WHERE id='".$direct_star_parent['id']."'";
        
        $conn->query("UPDATE `direct_star_user` SET  `left_user`='$joining_user'  WHERE id='".$direct_star_parent['id']."'");
        
       $conn->query("INSERT INTO `direct_star_user`(`user_id`, `left_user`, `right_user`,`direct_user`) VALUES ('".$joining_user."','0','0','".$direct_user."')");
       return true;
       
        
    }elseif($direct_star_parent['right_user']==0){
        
       $conn->query("UPDATE `direct_star_user` SET  `right_user`='$joining_user'  WHERE id='".$direct_star_parent['id']."'");
          
    $conn->query("INSERT INTO `direct_star_user`(`user_id`, `left_user`, `right_user`,`direct_user`) VALUES ('".$joining_user."','0','0','".$direct_user."')");
      return true;
    
    }else{
        
            array_push($this->sequence_array,$direct_star_parent['left_user']);
            array_push($this->sequence_array,$direct_star_parent['right_user']);
         
        
        
        
          $direct_star_parent1=$conn->query("select * from direct_star_user where user_id='".$this->sequence_array[$this->key]."' and direct_user='$direct_user' ")->fetch_assoc();
          $this->key++;
          $this->findPlaceDirectNew($conn,$direct_star_parent1,$joining_user,$direct_user);
        
    }
    
    
    return true;
    
    
}

     function countUser($temp_parent, $user, $debug = false)
    {

        echo $debug ? "<br>checking iteration:" . $temp_parent->left_user . "----" . $temp_parent->right_user . "<br>" : "";
        
        if ($temp_parent->left_user > 0) {
            // $this->countLeft++;
            if ($this->isRightSide === true) {
                $this->countRight++;
                echo $debug ? "<br>in true" : "";
            } else {
                $this->countLeft++;
                echo $debug ? "<br>in false" : "";
            }
            $left_user_id = $temp_parent->left_user;
          //  echo $debug ? "<br> l: " . $this->countLeft . " r: " . $this->countRight . " Counted Left ID---" . $conn->query("select * from user where id=" . $left_user_id)->fetch_assoc()["userid"] . "<br>" : "";
          $temp_parent1=   DB::table('autopool_user')->where('userid',$left_user_id)->first();
          //$temp_parent1 = $conn->query("select * from star_user where userid=" . $left_user_id)->fetch_assoc();
            $this->countUser($temp_parent1, $user);
        }
        if ($temp_parent->right_user > 0) {
            echo $debug ? "right check " . $temp_parent->id . "==" . $user->id : "";
            if ($temp_parent->id == $user->id) {
                echo $debug ? "making true" : "";
                $this->isRightSide = true;
            }

            if ($this->isRightSide === true) {
                $this->countRight++;
                echo $debug ? "<br>in true" : "";
            } else {
                $this->countLeft++;
                echo $debug ? "<br>in false" : "";
            }
            $right_user_id = $temp_parent->right_user;
           // echo $debug ? "<br>l: " . $this->countLeft . " r: " . $this->countRight . "Counted Right ID---" . $conn->query("select * from user where id=" . $right_user_id)->fetch_assoc()["userid"] . "<br>" : "";
            
           $temp_parent2=   DB::table('autopool_user')->where('userid',$right_user_id)->first();

          //  $temp_parent2 = $conn->query("select * from star_user where userid=" . $right_user_id)->fetch_assoc();
            $this->countUser($temp_parent2, $user);
        }

        return array("left" => $this->countLeft, "right" => $this->countRight);
    }

   
    function findLevels($conn, $star_users_array, $numberOfLevels)
    {
        $this->star_users_new = array();

        $this->i++;
        foreach ($star_users_array as $value) {
            if ($value["left_user"] > 0) {
                $star_users = $conn->query("select * from autopool_user where userid=" . $value["left_user"]);
                if ($star_users->num_rows > 0) {
                    array_push($this->star_users_new, $star_users->fetch_assoc());
                }
            }
            if ($value["right_user"] > 0) {
                $star_users = $conn->query("select * from autopool_user where userid=" . $value["right_user"]);
                if ($star_users->num_rows > 0) {
                    array_push($this->star_users_new, $star_users->fetch_assoc());
                }
            }
        }
        array_push($this->levellist, $this->star_users_new);
        if ($this->i < $numberOfLevels) {
            $this->findLevels($conn, $this->star_users_new, $numberOfLevels);
        }
        return $this->levellist;
    }

    function getLeftRightBusiness($array)
    {
        $leftArray = $array["left"];
        $rightArray = $array["right"];
        $totalleft = 0;
        $totalright = 0;
        foreach ($leftArray as $userid) {
        $totalleft+=DB::table('package')->join('user_package', 'package.id', '=', 'user_package.package_id')->where('user_package.user_id',$userid)->where('user_package.status','approved')->sum('package.cost');
            //$totalleft += $conn->query("select sum(p.cost) totalleft from package p inner join user_package up on p.id=up.package_id where up.user_id=$userid and status='approved'")->fetch_assoc()["totalleft"];
        }
        foreach ($rightArray as $userid) {

            $totalright+=DB::table('package')->join('user_package', 'package.id', '=', 'user_package.package_id')->where('user_package.user_id',$userid)->where('user_package.status','approved')->sum('package.cost');
   
          //  $totalright += $conn->query("select sum(p.cost) totalright from package p inner join user_package up on p.id=up.package_id where up.user_id=$userid and status='approved'")->fetch_assoc()["totalright"];
        }
        return array("left" => $totalleft, "right" => $totalright);
    }

    function getTodaysLeftRightBusiness($array,$date)
    {
        $leftArray = $array["left"];
        $rightArray = $array["right"];
        $totalleft = 0;
        $totalright = 0;
        
    
        foreach ($leftArray as $userid) {

    $totalleft+=DB::table('package')->join('user_package', 'package.id', '=', 'user_package.package_id')->where('user_package.user_id',$userid)->where('user_package.status','approved')->where('user_package.activated_date',$date)->sum('package.cost');

           // $totalleft += $conn->query("select sum(p.cost) totalleft from package p inner join user_package up on p.id=up.package_id where  up.user_id=$userid and activated_date='$date' and status='approved'")->fetch_assoc()["totalleft"];
        }
        foreach ($rightArray as $userid) {
            $totalright+=DB::table('package')->join('user_package', 'package.id', '=', 'user_package.package_id')->where('user_package.user_id',$userid)->where('user_package.status','approved')->where('user_package.activated_date',$date)->sum('package.cost');

          //  $totalright += $conn->query("select sum(p.cost) totalright from package p inner join user_package up on p.id=up.package_id where up.user_id=$userid and activated_date='$date' and status='approved'")->fetch_assoc()["totalright"];
        }
        return array("left" => $totalleft, "right" => $totalright);
    }
    
    
     function getTodaysLeftRightPV($array,$date)
    {
        $leftArray = $array["left"];
        $rightArray = $array["right"];
        $totalleft = 0;
        $totalright = 0;
        foreach ($leftArray as $userid) {
            $totalleft+=DB::table('package')->join('user_package', 'package.id', '=', ' user_package.package_id')->where('user_package.user_id',$userid)->where('status','approved')->where('activated_date',$date)->sum('package.bv');

           // $totalleft += $conn->query("select sum(p.coin) totalleft from package p inner join user_package up on p.id=up.package_id where  up.user_id=$userid and activated_date='$date' and up.status='approved'")->fetch_assoc()["totalleft"];
        }
        foreach ($rightArray as $userid) {

            $totalright+=DB::table('package')->join('user_package', 'package.id', '=', ' user_package.package_id')->where('user_package.user_id',$userid)->where('status','approved')->where('activated_date',$date)->sum('package.bv');

           // $totalright += $conn->query("select sum(p.coin) totalright from package p inner join user_package up on p.id=up.package_id where up.user_id=$userid and activated_date='$date' and up.status='approved'")->fetch_assoc()["totalright"];
        }
        return array("left" => $totalleft, "right" => $totalright);
    }
    
    
    
    function setStarUserApproved()
    {
        $ups = DB::table('user_package')->where('status','approved')->get();
      //  $ups = $conn->query("select * from user_package where status='approved'");
      foreach($ups as $up){
            DB::table('autopool_user')->where('userid',$up->user_id)->update(array('is_active'=>1));
      }
         
    }
      function sponserIncomeTranseferToWithdrawl($conn)
    {
        $income_history = $conn->query("select * from income_history where type='direct'");
        while ($income = $income_history->fetch_assoc()) {
            $amount=$income["amount"];
            $received_user=$income["received_user"];
            $sql = "update user set withdrawl_wallet=withdrawl_wallet+$amount where id=" . $received_user;
            echo "<br>".$sql;
            $conn->query($sql);
        }
    }
    
    
//      function execStarUpline($user_id){
         
// $data=DB::table('autopool_user')->select('autopool_user.*','user.id','user.first_name','user.last_name','user.userid as key')->join('user','autopool_user.userid','=','user.id')->where('autopool_user.left_user',$user_id)->orWhere('autopool_user.right_user',$user_id)->first();
     
//           if(!empty($data)){
              
//               array_push($this->uplinelist,$data);
//               $this->execStarUpline($data->userid);
              
//           }
         
         
//      }
     
     function execStarUpline($user_id){
         
$data=DB::table('star_user')->select('star_user.*','user.id','user.first_name','user.last_name','user.userid as key')->join('user','star_user.userid','=','user.id')->where('star_user.left_user',$user_id)->orWhere('star_user.center_user',$user_id)->orWhere('star_user.right_user',$user_id)->first();
     
          if(!empty($data)){
              
               array_push($this->uplinelist,$data);
               $this->execStarUpline($data->userid);
              
          }
         
         
     }
     
     
     function getStarUpline(){
         return $this->uplinelist;
     }
    
    
    
    public function getMaxNumberOfLevels($user_id,$star_user_send){
        
        
             
              $star_user=DB::table('autopool_user')->where('userid',$user_id)->first();  
              
                if($star_user->left_user>0){
                 
                     if($this->star_user_send){
                         
                          $this->max_right_level++;
                     }else{
                     $this->max_left_level++;
                     
                     }
                     $this->getMaxNumberOfLevels($star_user->left_user,$star_user_send);
                 
                }
                
                if($star_user_send->right_user==$star_user->right_user){
                    
                    $this->star_user_send=true;
                     if($star_user->right_user>0){
                         $this->max_right_level++;
                     }
                    
                }
                     
                if($star_user->right_user>0){
                          
                     
                     if($star_user->left_user==0){
                           if($this->star_user_send){
                         
                          $this->max_right_level++;
                     }else{
                     $this->max_left_level++;
                     
                     }
                     
                     }
                          $this->getMaxNumberOfLevels($star_user->right_user,$star_user_send);
                     
                }
         
         
         
         
                  
         return     array('left_max_level'=>$this->max_left_level,'right_max_level'=>$this->max_right_level);
         
     }
     
     
   
    /* begin for profit-point by shubham */
  
    protected $team = [
                'left' => [],
                'right' => []
            ];
  
    public function getLeftRightUsersWithDate($id, $todayDate){
        
        $this->team = [
                'left' => [],
                'right' => []
            ];
        
        $this->helperForDownlineTraverser($id, $todayDate);
        
        return $this->team;
    }
    
            
    private function teamTraverser($id, $position = null, $todayDate){
        
        $starUser = DB::table('star_user')->where('userid', $id)->where('created_at', '<=', $todayDate)->first();
        if(!$starUser){
            return;
        }
        
        if(!empty($starUser->left_user)){
            $this->team[$position][] = $starUser->left_user;
            $this->teamTraverser($starUser->left_user, $position, $todayDate);
         }
         
        if(!empty($starUser->right_user)){
            $this->team[$position][]  = $starUser->right_user;
            $this->teamTraverser($starUser->right_user, $position,  $todayDate);
         }
    }
  
    private function helperForDownlineTraverser($id, $todayDate){
        $starUser = DB::table('star_user')->where('userid', $id)->first();
        if(!$starUser){
            return;
        }
        
        if(!empty($starUser->left_user)){
            $this->team['left'][] = $starUser->left_user;
            $this->teamTraverser($starUser->left_user, 'left', $todayDate);
         }
        if(!empty($starUser->right_user)){
            $this->team['right'][]  = $starUser->right_user;
            $this->teamTraverser($starUser->right_user, 'right', $todayDate);
         }
        
    }
  
    public function activeUsersInDateRangeOfUsers($userList, $startDate, $endDate){
        return DB::table('user_package')->where('status', 'approved')->whereIn('user_id', $userList)->whereBetween('activated_date', [$startDate, $endDate])->count();
    }
    public function businessInDateRangeOfUsers($userList, $startDate, $endDate){
        // dd($userList);
        return DB::table('user_package')->where('status', 'approved')->whereIn('user_id', $userList)->whereBetween('activated_date', [$startDate, $endDate])->sum('amount');
    }
  
    /* end for profit-point by shubham */

    //  public function matrix_tree(int $user_id){
         
    //       $main_array=array();
           
    //       $star_main_user=DB::table('star_user')->where('userid',$user_id);
           
    //       if($star_main_user->exists()){
               
                 
    //              //first level
                
    //                               $star_main_user_data=$star_main_user->first();
               
    //                               if($star_main_user_data->left_user>0){
                                       
    //                                   $star_main_user_left=DB::table('user')->find($star_main_user_data->left_user);
                                       
                                    
    //                                   array_push($main_array,$star_main_user_left);
    //                               }else{
                                       
    //                                     array_push($main_array,null);
    //                               }
                                   
                                   
    //                             //     if($star_main_user_data->center_user>0){
                                       
    //                             //       $star_main_user_center=DB::table('user')->find($star_main_user_data->center_user);
    //                             //       array_push($main_array,$star_main_user_center);
    //                             //   }else{
    //                             //          array_push($main_array,null);
    //                             //   }
                                   
                                   
    //                                  if($star_main_user_data->right_user>0){
                                       
    //                                   $star_main_user_right=DB::table('user')->find($star_main_user_data->right_user);
    //                                   array_push($main_array,$star_main_user_right);
    //                               }else{
    //                                      array_push($main_array,null);
                                       
    //                               }
    //           //first level end
               
               
    //              //second level
    //                     //left
    //                         if(!empty($star_main_user_left)){
                         
    //                               $left_star_main_user=DB::table('star_user')->where('userid',$star_main_user_left->id)->first();
                                   
               
    //                               if($left_star_main_user){
    //                                   if($left_star_main_user->left_user>0){
                                       
    //                                   $left_star_main_user_left=DB::table('user')->find($left_star_main_user->left_user);
    //                                   array_push($main_array,$left_star_main_user_left);
    //                                   }else{
                                           
    //                                         array_push($main_array,null);
    //                                   }
                                       
                                       
                                       
    //                                   if($left_star_main_user->right_user>0){
                                           
    //                                     $left_star_main_user_right=DB::table('user')->find($left_star_main_user->right_user);
    //                                       array_push($main_array,$left_star_main_user_right);
    //                                   }else{
    //                                         array_push($main_array,null);
    //                                   }
    //                               }
                                   
    //                         }else{
    //                              array_push($main_array,null);
    //                               array_push($main_array,null);
    //                               array_push($main_array,null);
                                
    //                         }    
    //                          //left end       
                                   
                                   
                                   
    //                 //center
                            
    //                         // if(!empty($star_main_user_center)){
    //                         //       $center_star_main_user=DB::table('star_user')->where('userid',$star_main_user_center->id)->first();
                                   
               
    //                         //       if($center_star_main_user->left_user>0){
                                       
    //                         //           $center_star_main_user_left=DB::table('user')->find($center_star_main_user->left_user);
    //                         //           array_push($main_array,$center_star_main_user_left);
    //                         //       }else{
                                       
    //                         //             array_push($main_array,null);
    //                         //       }
                                   
                                   
    //                         //         if($center_star_main_user->center_user>0){
                                       
    //                         //         $center_star_main_user_center=DB::table('user')->find($center_star_main_user->center_user);
    //                         //           array_push($main_array,$center_star_main_user_center);
    //                         //       }else{
                                       
    //                         //             array_push($main_array,null);
    //                         //       }
                                   
                                   
                                   
    //                         //         if($center_star_main_user->right_user>0){
                                       
    //                         //         $center_star_main_user_right=DB::table('user')->find($center_star_main_user->right_user);
    //                         //           array_push($main_array,$center_star_main_user_right);
    //                         //       }else{
                                       
    //                         //             array_push($main_array,null);
    //                         //       }
                                   
                                   
    //                         // }else{
    //                         //      array_push($main_array,null);
    //                         //       array_push($main_array,null);
    //                         //       array_push($main_array,null);
                                
    //                         // }    
    //                         //center end 
                                   
                                   
                                   
    //                         //right
                            
    //                          if(!empty($star_main_user_right)){
    //                               $right_star_main_user=DB::table('star_user')->where('userid',$star_main_user_right->id)->first();
                                   
               
    //                               if($right_star_main_user->left_user>0){
                                       
    //                                   $center_star_main_user_left=DB::table('user')->find($right_star_main_user->left_user);
    //                                   array_push($main_array,$center_star_main_user_left);
    //                               }else{
                                       
    //                                     array_push($main_array,null);
    //                               }
                                   
                                   
    //                             //     if($right_star_main_user->center_user>0){
                                       
    //                             //     $center_star_main_user_center=DB::table('user')->find($right_star_main_user->center_user);
                                    
                                    
                                    
    //                             //       array_push($main_array,$center_star_main_user_center);
    //                             //   }else{
                                       
    //                             //         array_push($main_array,null);
    //                             //   }
                                   
                                   
                                   
    //                                 if($right_star_main_user->right_user>0){
                                       
                                       
                                     
    //                                 $center_star_main_user_right=DB::table('user')->find($right_star_main_user->right_user);
    //                                   array_push($main_array,$center_star_main_user_right);
    //                               }else{
                                       
    //                                     array_push($main_array,null);
    //                               }
                                  
                                  
    //                          }else{
    //                              array_push($main_array,null);
    //                               array_push($main_array,null);
    //                               array_push($main_array,null);
                                
    //                         }     
    //                         //right end 
                                   
                                   
                                   
    //           //second level end
               
               
               
               
                
               
    //       }else{
               
    //           $main_array=array(null,null,null,null,null,null,null,null,null,null,null,null);
               
    //       }
           
           
          
           
          
    //   if(request()->has('test')){
    //          dd($main_array);
    //   }
    //       return $main_array;
         
         
         
         
         
         
         
    //  }
     
     
     public function matrix_tree(int $user_id){
         
           $main_array=array();
           
           $star_main_user=DB::table('star_user')->where('userid',$user_id);
           
           if($star_main_user->exists()){
               
                 
                 //first level
                
                                   $star_main_user_data=$star_main_user->first();
               
                                   if($star_main_user_data->left_user>0){
                                       
                                       $star_main_user_left=DB::table('user')->find($star_main_user_data->left_user);
                                       
                                    
                                       array_push($main_array,$star_main_user_left);
                                   }else{
                                       
                                        array_push($main_array,null);
                                   }
                                   
                                   
                                    if($star_main_user_data->center_user>0){
                                       
                                       $star_main_user_center=DB::table('user')->find($star_main_user_data->center_user);
                                       array_push($main_array,$star_main_user_center);
                                   }else{
                                         array_push($main_array,null);
                                   }
                                   
                                   
                                     if($star_main_user_data->right_user>0){
                                       
                                       $star_main_user_right=DB::table('user')->find($star_main_user_data->right_user);
                                       array_push($main_array,$star_main_user_right);
                                   }else{
                                         array_push($main_array,null);
                                       
                                   }
               //first level end
               
               
                 //second level
                        //left
                            if(!empty($star_main_user_left)){
                         
                                   $left_star_main_user=DB::table('star_user')->where('userid',$star_main_user_left->id)->first();
                                   
               
                                   if($left_star_main_user->left_user>0){
                                       
                                       $left_star_main_user_left=DB::table('user')->find($left_star_main_user->left_user);
                                       array_push($main_array,$left_star_main_user_left);
                                   }else{
                                       
                                        array_push($main_array,null);
                                   }
                                   
                                   
                                    if($left_star_main_user->center_user>0){
                                       
                                    $left_star_main_user_center=DB::table('user')->find($left_star_main_user->center_user);
                                       array_push($main_array,$left_star_main_user_center);
                                   }else{
                                       
                                        array_push($main_array,null);
                                   }
                                   
                                   
                                   
                                    if($left_star_main_user->right_user>0){
                                       
                                    $left_star_main_user_right=DB::table('user')->find($left_star_main_user->right_user);
                                       array_push($main_array,$left_star_main_user_right);
                                   }else{
                                       
                                        array_push($main_array,null);
                                   }
                                   
                           
                            }else{
                                 array_push($main_array,null);
                                  array_push($main_array,null);
                                   array_push($main_array,null);
                                
                            }    
                             //left end       
                                   
                                   
                                   
                    //center
                            
                            if(!empty($star_main_user_center)){
                                   $center_star_main_user=DB::table('star_user')->where('userid',$star_main_user_center->id)->first();
                                   
               
                                   if($center_star_main_user->left_user>0){
                                       
                                       $center_star_main_user_left=DB::table('user')->find($center_star_main_user->left_user);
                                       array_push($main_array,$center_star_main_user_left);
                                   }else{
                                       
                                        array_push($main_array,null);
                                   }
                                   
                                   
                                    if($center_star_main_user->center_user>0){
                                       
                                    $center_star_main_user_center=DB::table('user')->find($center_star_main_user->center_user);
                                       array_push($main_array,$center_star_main_user_center);
                                   }else{
                                       
                                        array_push($main_array,null);
                                   }
                                   
                                   
                                   
                                    if($center_star_main_user->right_user>0){
                                       
                                    $center_star_main_user_right=DB::table('user')->find($center_star_main_user->right_user);
                                       array_push($main_array,$center_star_main_user_right);
                                   }else{
                                       
                                        array_push($main_array,null);
                                   }
                                   
                                   
                            }else{
                                 array_push($main_array,null);
                                  array_push($main_array,null);
                                   array_push($main_array,null);
                                
                            }    
                            //center end 
                                   
                                   
                                   
                            //right
                            
                             if(!empty($star_main_user_right)){
                                   $right_star_main_user=DB::table('star_user')->where('userid',$star_main_user_right->id)->first();
                                   
               
                                   if($right_star_main_user->left_user>0){
                                       
                                       $center_star_main_user_left=DB::table('user')->find($right_star_main_user->left_user);
                                       array_push($main_array,$center_star_main_user_left);
                                   }else{
                                       
                                        array_push($main_array,null);
                                   }
                                   
                                   
                                    if($right_star_main_user->center_user>0){
                                       
                                    $center_star_main_user_center=DB::table('user')->find($right_star_main_user->center_user);
                                    
                                    
                                    
                                       array_push($main_array,$center_star_main_user_center);
                                   }else{
                                       
                                        array_push($main_array,null);
                                   }
                                   
                                   
                                   
                                    if($right_star_main_user->right_user>0){
                                       
                                       
                                     
                                    $center_star_main_user_right=DB::table('user')->find($right_star_main_user->right_user);
                                       array_push($main_array,$center_star_main_user_right);
                                   }else{
                                       
                                        array_push($main_array,null);
                                   }
                                  
                                  
                             }else{
                                 array_push($main_array,null);
                                  array_push($main_array,null);
                                   array_push($main_array,null);
                                
                            }     
                            //right end 
                                   
                                   
                                   
               //second level end
               
               
               
               
                
               
           }else{
               
               $main_array=array(null,null,null,null,null,null,null,null,null,null,null,null);
               
           }
           
           
          
           
          
          
          return $main_array;
         
         
         
         
         
         
         
     }
    
    
    
    
}
 







