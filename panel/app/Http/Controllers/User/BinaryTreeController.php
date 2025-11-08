<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\tree_setting;
use Auth;
use DB;
use App\Helpers\Helper;
use App\Services\MLMService;
use App\Http\Controllers\BtreeController;
use Storage;
class BinaryTreeController extends Controller
{
 
    private MLMService $mlmService;
  
    public function __construct( MLMService $mlmService){
        $this->mlmService = $mlmService;
    }
    

    public function binary_tree(Request $request){

         $btree=new BtreeController;
          
         $direct_this_id=NULL;
         $direct_upline_userids=NULL;
       
             
             
             
                if(isset($request->user_id)){
                     $direct_upline_userids=array();
                     $main_user=DB::table('user')->where('id',$request->user_id)->first();
                    
                                 
                        $btree->execStarUpline($request->user_id);
                     
                        
                      $star_upline=$btree->getStarUpline();
                        
                         
                        
                              foreach($star_upline as $su){
                                                      if(Auth::user()->id==$su->id){
                                           $push="<a href='?'>$su->key</a>";
                                       }else{
                                       $push="<a href='?user_id=$su->id'>$su->key</a>";
                                       
                                       }
                                       array_push($direct_upline_userids,$push);
                                       if(Auth::user()->id==$su->id){
                                           break;
                                       }
                                  
                              }
                   $direct_upline_userids =array_reverse($direct_upline_userids);
                 
                }else{
                    
                     $main_user=Auth::user(); 
                    
                }
     
           
       

        $main_data = [];
        $data = [];
        $id_array = [];
      
        $auth_user=DB::table('user_package')->select('status')->where('user_id',$main_user->id)->first();
         $main_star_user=DB::table('star_user')->where('userid',$main_user->id)->first();
        
        if(empty($auth_user)){
            
         $icon=" <i class='lni lni-ban' aria-hidden='true' style='background:white;  font-weight:900; color:#9D3145; padding:3px; border-radius:10px; '></i>";
        }else{
        
                if($auth_user->status=='approved'){
                                    
                    $icon=" <i class='lni lni-checkmark-circle' aria-hidden='true' style='background:white; font-weight:900; color:green; padding:3px; border-radius:10px;'  ></i>";
                }else{
                    
                    $icon=" <i class='lni lni-ban' aria-hidden='true' style='background:white;  font-weight:900; color:#9D3145; padding:3px; border-radius:10px; '></i>";
                }
        
        }
        
                              $total_team=$btree->countUser($main_star_user,$main_star_user);
                     
                              $path=Storage::url('app/profileupload/').$main_user->image;
                  
                               $img_path="<img src=".$path." height=60 width=60 class=rounded-circle> 
                              <br>Name:<b> ".ucwords($main_user->first_name)." ".ucwords($main_user->last_name)."</b>
                              
                              <br>Total Left:<b> ".$total_team['left']."</b>
                              <br>Total Right:<b> ".$total_team['right']."</b>
                              <br>Withdrawl Wallet:<b> ".Helper::get_currency() . $main_user->withdrawl_wallet."</b>";
                              
                   
                    //  echo  $img_path;
                    //   echo "<br>";
                      //  $img_path="<i>test</i>";
           $info="<button   style='background:none;font-weight:900;    border:none;' data-bs-toggle='tooltip'   data-bs-placement='left' data-bs-html='true' data-bs-title='".$img_path."'  class='bx bx-info-circle'> ".ucwords($main_user->first_name)." ".ucwords($main_user->last_name)." </button>  ";

                       


        $data['id'] = $main_user->id;  
        $data['contents'] = $info;
        $data['head'] =$main_user->userid.$icon;
        $data['parent'] = 0;

        array_push($main_data, $data);
        array_push($id_array,$main_user->id);




        $k = $j = 1;
        for($i=0; $i<count($id_array); $i++) {
            
            $parent =DB::table('user')->select('id','userid')->where('id',$id_array[$i])->first();
            $parent_star_user=DB::table('star_user')->where('userid',$id_array[$i])->first();
           
            if($parent_star_user){
                        if($parent_star_user->left_user==0){
                            
                            
                              $data['id']='EMPTY';
                              $data['contents'] = '---';
                              $data['head'] = "<button  style='width:100%;' type='button' class='btn btn-dark'>EMPTY</button>";
                              $data['parent'] = $parent->id;
                         
                               array_push($main_data, $data);
                                
                        }else{
                            
                              
                              $left_user =DB::table('user')->select('id','userid','first_name','last_name','withdrawl_wallet','image')->where('id',$parent_star_user->left_user)->first();
                            
                            
                              $status=DB::table('user_package')->select('status')->where('user_id',$parent_star_user->left_user)->first();
                              
                               $left_star_user=DB::table('star_user')->where('userid',$parent_star_user->left_user)->first();
                              $btree=new BtreeController;
                                $total_team=$btree->countUser($left_star_user,$left_star_user);
                              
                              
                                  if(empty($status)){
            
         $icon=" <i class='lni lni-ban' aria-hidden='true' style='background:white;  font-weight:900; color:#9D3145; padding:3px; border-radius:10px; '></i>";
        }else{
        
                if($status->status=='approved'){
                                    
                    $icon=" <i class='lni lni-checkmark-circle' aria-hidden='true' style='background:white; font-weight:900; color:green; padding:3px; border-radius:10px;'  ></i>";
                }else{
                    
                    $icon=" <i class='lni lni-ban' aria-hidden='true' style='background:white;  font-weight:900; color:#9D3145; padding:3px; border-radius:10px; '></i>";
                }
        
        }
        
        
          $path=Storage::url('app/profileupload/').$left_user->image;
                  
                    $img_path="<img src=".$path." height=60 width=60 class=rounded-circle> 
                              <br>Name:<b> ".ucwords($left_user->first_name)." ".ucwords($left_user->last_name)."</b>
                              
                             <br>Total Left:<b> ".$total_team['left']."</b>
                              <br>Total Right:<b> ".$total_team['right']."</b>
                              <br>Withdrawl Wallet:<b> ".Helper::get_currency() . $left_user->withdrawl_wallet."</b>";
                              
                   
                    //  echo  $img_path;
                    //   echo "<br>";
                      //  $img_path="<i>test</i>";
           $info="<button   style='background:none;font-weight:900;    border:none;' data-bs-toggle='tooltip'   data-bs-placement='left' data-bs-html='true' data-bs-title='".$img_path."'  class='bx bx-info-circle'> ".ucwords($left_user->first_name)." ".ucwords($left_user->last_name)." </button>  ";
        
        
                              
                              
                            
                              $data['id']=$left_user->id;
                              $data['contents'] = $info;
                              $data['head'] = $left_user->userid.$icon;
                              $data['parent'] = $parent->id;
                              
                              
                             array_push($main_data, $data);
                                
                            array_push($id_array,$left_user->id);
                               
                               
                            
                            
                        }
                        
                        
                        
                        
                        
                        
                        
                         if($parent_star_user->right_user==0){
                            
                            
                              $data['id']='EMPTY';
                              $data['contents'] = '---';
                              $data['head'] = "<button style='width:100%;' type='button' class='btn btn-dark'>EMPTY</button>";
                              $data['parent'] = $parent->id;
                         
                              array_push($main_data, $data);
                                
                        }else{
                            
                            
                            
                            
                           $right_user =DB::table('user')->select('id','userid','first_name','last_name','withdrawl_wallet','image')->where('id',$parent_star_user->right_user)->first();
                            
                                
                              $status=DB::table('user_package')->select('status')->where('user_id',$parent_star_user->right_user)->first();
                              
                              $right_star_user=DB::table('star_user')->where('userid',$parent_star_user->right_user)->first();
                          $btree=new BtreeController;
                                $total_team=$btree->countUser($right_star_user,$right_star_user);
                                  if(empty($status)){
            
         $icon=" <i class='lni lni-ban' aria-hidden='true' style='background:white;  font-weight:900; color:#9D3145; padding:3px; border-radius:10px; '></i>";
        }else{
        
                if($status->status=='approved'){
                                    
                    $icon=" <i class='lni lni-checkmark-circle' aria-hidden='true' style='background:white; font-weight:900; color:green; padding:3px; border-radius:10px;'  ></i>";
                }else{
                    
                    $icon=" <i class='lni lni-ban' aria-hidden='true' style='background:white;  font-weight:900; color:#9D3145; padding:3px; border-radius:10px; '></i>";
                }
        
        }
        
        
        
           $path=Storage::url('app/profileupload/').$right_user->image;
                  
                    $img_path="<img src=".$path." height=60 width=60 class=rounded-circle> 
                              <br>Name:<b> ".ucwords($right_user->first_name)." ".ucwords($right_user->last_name)."</b>
                                <br>Total Left:<b> ".$total_team['left']."</b>
                              <br>Total Right:<b> ".$total_team['right']."</b>
                            
                              <br>Withdrawl Wallet:<b> ".Helper::get_currency() . $right_user->withdrawl_wallet."</b>";
                              
                   
                    //  echo  $img_path;
                    //   echo "<br>";
                      //  $img_path="<i>test</i>";
           $info="<button   style='background:none;font-weight:900;    border:none;' data-bs-toggle='tooltip'   data-bs-placement='left' data-bs-html='true' data-bs-title='".$img_path."'  class='bx bx-info-circle'> ".ucwords($right_user->first_name)." ".ucwords($right_user->last_name)." </button>  ";
        
                              
                              $data['id']=$right_user->id;
                              $data['contents'] = $info;
                              $data['head'] = $right_user->userid.$icon;
                              $data['parent'] = $parent->id;
                              array_push($main_data, $data);
                            
                             array_push($id_array,$right_user->id);
                        }
                        
                        
                        
                
                
                
                
            }

     
           
        }


//dd($main_data);
                      
$new = array();
foreach ($main_data as $a){
$new[$a['parent']][] = $a;
}
$tree = $this->createTree($new, array($main_data[0]));

// echo "<pre>";
// print_r($tree);
// echo "</pre>";
 
// die;            
$final_tree=json_encode($tree,JSON_PRETTY_PRINT);        

$tree_setting=tree_setting::first();

$send_data=compact('final_tree','tree_setting','direct_this_id','direct_upline_userids','main_star_user');



return view('user.binary-tree')->with($send_data);

    }

    function createTree(&$list, $parent){
        $tree = array();
        foreach ($parent as $k=>$l){
          if(isset($list[$l['id']])){
              $l['children'] =$this->createTree($list, $list[$l['id']]);
          }
          $tree[] = $l;
        } 
        return $tree;
    }
    
    public function binary_tree2(Request $request){

         $btree=new BtreeController;
          
         $direct_this_id=NULL;
         $direct_upline_userids=NULL;
       
             
             
             
                if(isset($request->user_id)){
                     $direct_upline_userids=array();
                     $main_user=DB::table('user')->where('id',$request->user_id)->first();
                    
                                 
                        $btree->execStarUpline($request->user_id);
                     
                        
                      $star_upline=$btree->getStarUpline();
                        
                         
                        
                              foreach($star_upline as $su){
                                                      if(Auth::user()->id==$su->id){
                                           $push="<a href='?'>$su->key</a>";
                                       }else{
                                       $push="<a href='?user_id=$su->id'>$su->key</a>";
                                       
                                       }
                                       array_push($direct_upline_userids,$push);
                                       if(Auth::user()->id==$su->id){
                                           break;
                                       }
                                  
                              }
                   $direct_upline_userids =array_reverse($direct_upline_userids);
                 
                }else{
                    
                     $main_user=Auth::user(); 
                    
                }
     
           
       

        $main_data = [];
        $data = [];
        $id_array = [];
      
        $auth_user=DB::table('user_package')->select('status')->where('user_id',$main_user->id)->first();
         $main_star_user=DB::table('star_user')->where('userid',$main_user->id)->first();
        // $images=url('tree-assets/Images/active.jpeg');
       
        if(empty($auth_user)){
              $images= Storage::url('app/active.jpeg');
         $icon=" <i class='lni lni-ban' aria-hidden='true' style='background:white;  font-weight:900; color:#9D3145; padding:3px; border-radius:10px; '></i>";
         $img="<img src='".$images."' style='width: 50px; border-radius: 50%;'><br>";
        
        }else{
        
                if($auth_user->status=='approved'){
                                     $images= Storage::url('app/active.jpeg');
                    $icon=" <i class='lni lni-checkmark-circle' aria-hidden='true' style='background:white; font-weight:900; color:green; padding:3px; border-radius:10px;'  ></i>";
                    $img="<img src='".$images."' style='width: 50px; border-radius: 50%;'>><br>";
                }else{
                     $images= Storage::url('app/inactive.png');
                    $icon=" <i class='lni lni-ban' aria-hidden='true' style='background:white;  font-weight:900; color:#9D3145; padding:3px; border-radius:10px; '></i>";
                     $img="<img src=".$images." style='width: 50px; border-radius: 50%;'><br>";
                }
        
        }
        
                              $total_team=$btree->countUser($main_star_user,$main_star_user);
                     
                              $path=Storage::url('app/profileupload/').$main_user->image;
                  
                               $img_path="<img src=".$path." height=60 width=60 class=rounded-circle> 
                              <br>Name:<b> ".ucwords($main_user->first_name)." ".ucwords($main_user->last_name)."</b>
                              
                              <br>Total Left:<b> ".$total_team['left']."</b>
                              <br>Total Right:<b> ".$total_team['right']."</b>
                              <br>Withdrawl Wallet:<b> ".Helper::get_currency() . $main_user->withdrawl_wallet."</b>";
                              
                   
                    //  echo  $img_path;
                    //   echo "<br>";
                      //  $img_path="<i>test</i>";
           $info="<button   style='background:none;font-weight:900;    border:none;' data-bs-toggle='tooltip'   data-bs-placement='left' data-bs-html='true' data-bs-title='".$img_path."'  class='bx bx-info-circle'> ".ucwords($main_user->first_name)." ".ucwords($main_user->last_name)." </button>  ";

                       


        $data['id'] = $main_user->id;  
        $data['contents'] = $info;
        $data['head'] =$img.$main_user->userid.$icon;
        $data['parent'] = 0;

        array_push($main_data, $data);
        array_push($id_array,$main_user->id);




        $k = $j = 1;
        for($i=0; $i<count($id_array); $i++) {
            
            $parent =DB::table('user')->select('id','userid')->where('id',$id_array[$i])->first();
            $parent_star_user=DB::table('star_user')->where('userid',$id_array[$i])->first();
           
            if($parent_star_user){
                        if($parent_star_user->left_user==0){
                            
                             $images= Storage::url('app/blank.png');
                              $img="<img src=".$images." style='width: 50px; border-radius: 50%;'><br>";
                              $data['id']='EMPTY';
                              $data['contents'] = '---';
                              $data['head'] = $img."EMPTY";
                              $data['parent'] = $parent->id;
                         
                               array_push($main_data, $data);
                                
                        }else{
                            
                              
                              $left_user =DB::table('user')->select('id','userid','first_name','last_name','withdrawl_wallet','image')->where('id',$parent_star_user->left_user)->first();
                            
                            
                              $status=DB::table('user_package')->select('status')->where('user_id',$parent_star_user->left_user)->first();
                              
                               $left_star_user=DB::table('star_user')->where('userid',$parent_star_user->left_user)->first();
                              $btree=new BtreeController;
                                $total_team=$btree->countUser($left_star_user,$left_star_user);
                              
                              
                                  if(empty($status)){
             $images= Storage::url('app/inactive.png');
              $img="<img src=".$images." style='width: 50px; border-radius: 50%;'><br>";
         $icon=" <i class='lni lni-ban' aria-hidden='true' style='background:white;  font-weight:900; color:#9D3145; padding:3px; border-radius:10px; '></i>";
        }else{
        
                if($status->status=='approved'){
                    $images= Storage::url('app/active.jpeg');
                   $img="<img src=".$images." style='width: 50px; border-radius: 50%;'><br>";        
                    $icon=" <i class='lni lni-checkmark-circle' aria-hidden='true' style='background:white; font-weight:900; color:green; padding:3px; border-radius:10px;'  ></i>";
                }else{
                    $images= Storage::url('app/inactive.png');
                   $img="<img src=".$images." style='width: 50px; border-radius: 50%;'><br>";
                    $icon=" <i class='lni lni-ban' aria-hidden='true' style='background:white;  font-weight:900; color:#9D3145; padding:3px; border-radius:10px; '></i>";
                }
        
        }
        
        
          $path=Storage::url('app/profileupload/').$left_user->image;
                  
                    $img_path="<img src=".$path." height=60 width=60 class=rounded-circle> 
                              <br>Name:<b> ".ucwords($left_user->first_name)." ".ucwords($left_user->last_name)."</b>
                              
                             <br>Total Left:<b> ".$total_team['left']."</b>
                              <br>Total Right:<b> ".$total_team['right']."</b>
                              <br>Withdrawl Wallet:<b> ".Helper::get_currency() . $left_user->withdrawl_wallet."</b>";
                              
                   
                    //  echo  $img_path;
                    //   echo "<br>";
                      //  $img_path="<i>test</i>";
           $info="<button   style='background:none;font-weight:900;    border:none;' data-bs-toggle='tooltip'   data-bs-placement='left' data-bs-html='true' data-bs-title='".$img_path."'  class='bx bx-info-circle'> ".ucwords($left_user->first_name)." ".ucwords($left_user->last_name)." </button>  ";
        
        
                              
                              
                            
                              $data['id']=$left_user->id;
                              $data['contents'] = $info;
                              $data['head'] = $img.$left_user->userid.$icon;
                              $data['parent'] = $parent->id;
                              
                              
                             array_push($main_data, $data);
                                
                            array_push($id_array,$left_user->id);
                               
                               
                            
                            
                        }
                        
                        
                        
                        
                        
                        
                        
                         if($parent_star_user->center_user==0){
                            
                            $images= Storage::url('app/blank.png');
                              $img="<img src=".$images." style='width: 50px; border-radius: 50%;'><br>";
                              $data['id']='EMPTY';
                              $data['contents'] = '---';
                              $data['head'] = $img."EMPTY";
                              $data['parent'] = $parent->id;
                         
                              array_push($main_data, $data);
                                
                        }else{
                            
                            
                            
                            
                           $center_user =DB::table('user')->select('id','userid','first_name','last_name','withdrawl_wallet','image')->where('id',$parent_star_user->center_user)->first();
                            
                                
                              $status=DB::table('user_package')->select('status')->where('user_id',$parent_star_user->center_user)->first();
                              
                              $right_star_user=DB::table('star_user')->where('userid',$parent_star_user->center_user)->first();
                          $btree=new BtreeController;
                                $total_team=$btree->countUser($right_star_user,$right_star_user);
                                  if(empty($status)){
             $images= Storage::url('app/inactive.png');
              $img="<img src=".$images." style='width: 50px; border-radius: 50%;'><br>";
         $icon=" <i class='lni lni-ban' aria-hidden='true' style='background:white;  font-weight:900; color:#9D3145; padding:3px; border-radius:10px; '></i>";
        }else{
        
                if($status->status=='approved'){
                                  $images= Storage::url('app/active.jpeg');
              $img="<img src=".$images." style='width: 50px; border-radius: 50%;'><br>";   
                    $icon=" <i class='lni lni-checkmark-circle' aria-hidden='true' style='background:white; font-weight:900; color:green; padding:3px; border-radius:10px;'  ></i>";
                }else{
                     $images= Storage::url('app/inactive.png');
              $img="<img src=".$images." style='width: 50px; border-radius: 50%;'><br>";
                    $icon=" <i class='lni lni-ban' aria-hidden='true' style='background:white;  font-weight:900; color:#9D3145; padding:3px; border-radius:10px; '></i>";
                }
        
        }
        
        
        
           $path=Storage::url('app/profileupload/').$center_user->image;
                  
                    $img_path="<img src=".$path." height=60 width=60 class=rounded-circle> 
                              <br>Name:<b> ".ucwords($center_user->first_name)." ".ucwords($center_user->last_name)."</b>
                                <br>Total Left:<b> ".$total_team['left']."</b>
                              <br>Total Right:<b> ".$total_team['right']."</b>
                            
                              <br>Withdrawl Wallet:<b> ".Helper::get_currency() . $center_user->withdrawl_wallet."</b>";
                              
                   
                    //  echo  $img_path;
                    //   echo "<br>";
                      //  $img_path="<i>test</i>";
           $info="<button   style='background:none;font-weight:900;    border:none;' data-bs-toggle='tooltip'   data-bs-placement='left' data-bs-html='true' data-bs-title='".$img_path."'  class='bx bx-info-circle'> ".ucwords($center_user->first_name)." ".ucwords($center_user->last_name)." </button>  ";
        
                              
                              $data['id']=$center_user->id;
                              $data['contents'] = $info;
                              $data['head'] = $img.$center_user->userid.$icon;
                              $data['parent'] = $parent->id;
                              array_push($main_data, $data);
                            
                             array_push($id_array,$center_user->id);
                        }
                        if($parent_star_user->right_user==0){
                            
                            $images= Storage::url('app/blank.png');
                              $img="<img src=".$images." style='width: 50px; border-radius: 50%;'><br>";
                              $data['id']='EMPTY';
                              $data['contents'] = '---';
                              $data['head'] = $img."EMPTY";
                              $data['parent'] = $parent->id;
                         
                              array_push($main_data, $data);
                                
                        }else{
                            
                            
                            
                            
                           $right_user =DB::table('user')->select('id','userid','first_name','last_name','withdrawl_wallet','image')->where('id',$parent_star_user->right_user)->first();
                            
                                
                              $status=DB::table('user_package')->select('status')->where('user_id',$parent_star_user->right_user)->first();
                              
                              $right_star_user=DB::table('star_user')->where('userid',$parent_star_user->right_user)->first();
                          $btree=new BtreeController;
                                $total_team=$btree->countUser($right_star_user,$right_star_user);
                                  if(empty($status)){
             $images= Storage::url('app/inactive.png');
              $img="<img src=".$images." style='width: 50px; border-radius: 50%;'><br>";
         $icon=" <i class='lni lni-ban' aria-hidden='true' style='background:white;  font-weight:900; color:#9D3145; padding:3px; border-radius:10px; '></i>";
        }else{
        
                if($status->status=='approved'){
                                 $images= Storage::url('app/active.jpeg');
              $img="<img src=".$images." style='width: 50px; border-radius: 50%;'><br>";    
                    $icon=" <i class='lni lni-checkmark-circle' aria-hidden='true' style='background:white; font-weight:900; color:green; padding:3px; border-radius:10px;'  ></i>";
                }else{
                     $images= Storage::url('app/inactive.png');
              $img="<img src=".$images." style='width: 50px; border-radius: 50%;'><br>";
                    $icon=" <i class='lni lni-ban' aria-hidden='true' style='background:white;  font-weight:900; color:#9D3145; padding:3px; border-radius:10px; '></i>";
                }
        
        }
        
        
        
           $path=Storage::url('app/profileupload/').$right_user->image;
                  
                    $img_path="<img src=".$path." height=60 width=60 class=rounded-circle> 
                              <br>Name:<b> ".ucwords($right_user->first_name)." ".ucwords($right_user->last_name)."</b>
                                <br>Total Left:<b> ".$total_team['left']."</b>
                              <br>Total Right:<b> ".$total_team['right']."</b>
                            
                              <br>Withdrawl Wallet:<b> ".Helper::get_currency() . $right_user->withdrawl_wallet."</b>";
                              
                   
                    //  echo  $img_path;
                    //   echo "<br>";
                      //  $img_path="<i>test</i>";
           $info="<button   style='background:none;font-weight:900;    border:none;' data-bs-toggle='tooltip'   data-bs-placement='left' data-bs-html='true' data-bs-title='".$img_path."'  class='bx bx-info-circle'> ".ucwords($right_user->first_name)." ".ucwords($right_user->last_name)." </button>  ";
        
                              
                              $data['id']=$right_user->id;
                              $data['contents'] = $info;
                              $data['head'] = $img.$right_user->userid.$icon;
                              $data['parent'] = $parent->id;
                              array_push($main_data, $data);
                            
                             array_push($id_array,$right_user->id);
                        }
                        
                        
                        
                
                
                
                
            }

     
           
        }


// dd($main_data);
                      
$new = array();
foreach ($main_data as $a){
$new[$a['parent']][] = $a;
}
$tree = $this->createTree2($new, array($main_data[0]));

// echo "<pre>";
// print_r($tree);
// echo "</pre>";
 
// die;            
$final_tree=json_encode($tree,JSON_PRETTY_PRINT);        

$tree_setting=tree_setting::first();

$send_data=compact('final_tree','tree_setting','direct_this_id','direct_upline_userids','main_star_user');



return view('user.binary-tree2')->with($send_data);

    }

    function createTree2(&$list, $parent){
        $tree = array();
        foreach ($parent as $k=>$l){
          if(isset($list[$l['id']])){
              $l['children'] =$this->createTree($list, $list[$l['id']]);
          }
          $tree[] = $l;
        } 
        return $tree;
    }     
 
    // public function matrix_tree(Request $request){
                    
    //                  $btree=new BtreeController;
    //                  $direct_upline_userids=NULL;
       
    //                   $star_user=DB::table('star_user')->where('userid',"=", $request->user_id ?? Auth::user()->id)->first();
    //                   $left_right_user= $btree->getLeftRightUsers($star_user,$star_user);
    //                   $count_right = count($left_right_user['right']);
    //                   $count_left = count($left_right_user['left']);
    //                   $total_downline = $count_right + $count_left;
    //                   $date=date("Y-m-d");
    //                   $left_right_business=$btree->getLeftRightBusiness($left_right_user);
    //                   $repurchase_business=$btree->getLeftRightBusinessAll($left_right_user);
    //                  $today_left_right_business=$btree->getTodaysLeftRightBusiness($left_right_user,$date);

    //             if(isset($request->user_id)){
    //                  $direct_upline_userids=array();
    //                  $current_main_user=DB::table('user')->find($request->user_id);
    //             $btree->execStarUpline($request->user_id);

    //                   $star_upline=$btree->getStarUpline();

    //                           foreach($star_upline as $su){
    //                                                   if(Auth::user()->id==$su->id){
    //                                       $push="<a href='?'>$su->key</a>";
    //                                   }else{
    //                                   $push="<a href='?user_id=$su->id'>$su->key</a>";
                                       
    //                                   }
    //                                   array_push($direct_upline_userids,$push);
    //                                   if(Auth::user()->id==$su->id){
    //                                       break;
    //                                   }
    //                           }
    //               $direct_upline_userids =array_reverse($direct_upline_userids);
                 
    //             }else{
                    
    //                  $current_main_user=Auth::user(); 
                    
    //             }
    //                  $user_id=$current_main_user->id;  

    //                 $matrix_structure= $btree->matrix_tree($user_id);

    //                 $data=compact('matrix_structure','current_main_user','direct_upline_userids','today_left_right_business','left_right_business','repurchase_business','left_right_user','total_downline');
    //                 return view('user.matrix-tree')->with($data);
          
    // }
    
    public function matrix_tree(Request $request){
        if($request->user_id){
            $user_id=$request->user_id;
        }else{
            $user_id=Auth::user()->id;
            
        }
        $btree=new BtreeController;
        $direct_upline_userids=NULL;
        $star_user=DB::table('star_user')->where('userid',"=",$user_id)->first();
        $left_right_user= $btree->getLeftRightUsers($star_user,$star_user);
        $count_right = count($left_right_user['right']);
        $count_left = count($left_right_user['left']);
        $total_downline = $count_right + $count_left;
        $date=date("Y-m-d");
        $left_right_business=$btree->getLeftRightBusiness($left_right_user);
        $repurchase_business=$btree->getLeftRightBusinessAll($left_right_user);
        $today_left_right_business=$btree->getTodaysLeftRightBusiness($left_right_user,$date);
        
        if(isset($request->user_id)){
            $direct_upline_userids=array();
            $current_main_user=DB::table('user')->find($request->user_id);
            //  dd($current_main_user);
            $btree->execStarUpline($request->user_id);
            $star_upline=$btree->getStarUpline();
                foreach($star_upline as $su){
                    if(Auth::user()->id==$su->id){
                        $push="<a href='?'>$su->key</a>";
                    }else{
                        $push="<a href='?user_id=$su->id'>$su->key</a>";
                    }
                        array_push($direct_upline_userids,$push);
                    if(Auth::user()->id==$su->id){
                    break;
                    }
                          
                }
            $direct_upline_userids =array_reverse($direct_upline_userids);
        }else{
            $current_main_user=Auth::user(); 
        }
        $user_id=$current_main_user->id; 
        $matrix_structure= $btree->matrix_tree($user_id);
        $downline=$this->getBinaryDownline($current_main_user->id);
        $data=compact('matrix_structure','downline', 'current_main_user','direct_upline_userids','today_left_right_business','left_right_business','repurchase_business','left_right_user','total_downline');
        return view('user.matrix-tree')->with($data);
    }
   
    public function getBinaryDownline($id){
        $b = new BtreeController();
        $star_user=DB::table('star_user')->where('userid',"=",$id)->first();
        $leftRight = $b->getLeftRightUsers($star_user, $star_user);
        
       $users = [];
       
       foreach($leftRight['left'] as $user){
           array_push($users, DB::table('user')->where('id', $user)->first());
       }
       foreach($leftRight['right'] as $user){
           array_push($users, DB::table('user')->where('id', $user)->first());
           
       }
      
       return $users;
        
    }
    
    
    // New For fast Loading binary tree 
    public function binaryTree(Request $request){
        $userId = Auth::id();
        $currentUserid = Auth::user()->userid;
        $user = null;
        if($request->user_id){
            $user = DB::table('user')->where('id', $request->user_id)->orWhere('userid', $request->user_id)->first();
            if(!$user){
               return view('user.binary_tree');
            }
            $userId = $user->id;
            $currentUserid = $user->userid;
        }
        if($request->search){
            $searchUser = DB::table('user')->where('id', $request->search)->orWhere('userid', $request->search)->first();
            $prevSearchUser = DB::table('user')->where('id', $request->prev_search)->orWhere('userid', $request->prev_search)->first();
            
            // dd($request->all(), $searchUser, $prevSearchUser);
            if(!$searchUser || !$this->mlmService->isInUpline($searchUser?->id, $prevSearchUser?->id)){
               return view('user.binary_tree');
            }
            $userId = $searchUser->id;
            $currentUserid = $searchUser->userid;
        }
        $level_users = $this->mlmService->getLevelStarDownline($userId, 4);
        $metadata = $this->mlmService->getLeftAndRightUsersCount($userId);
        $metadata['total'] = $metadata['left'] + $metadata['right'];
         
        $upline = [];
        if(Auth::id() != $userId){
            $upline = $this->mlmService->starUplineWithStopId($userId, Auth::id());
            // $upline = array_reverse($upline);
        }
        $colors = [
            0 => '#ff6e6e',
            1 => '#4ad075',
            2 => '#4ad075',
            3 => '#7aa2ff'
        ];
        //  dd($upline);
        return view('user.binary_tree')->with([
                'level_users' => $level_users,
                'metadata' => $metadata,
                'upline' => $upline,
                'colors' => $colors,
                'current_userid' => $currentUserid,
                'current_user_primary_id' => $userId
            ]);
    }
    
    public function userMetadata($userId, Request $request){
        $user = DB::table('user')->where('id', $userId)->select('user.id', 'user.userid', 'user.name', 'user.first_name','user.last_name','user.referal')->first();
        if(!$user){
            abort(404);
        }
        
        $metadata = $this->mlmService->getLeftAndRightUsersCount($userId);
        $activedata = $this->mlmService->getLeftAndRightActiveUsersCount($userId);
        
        $directdata = $this->mlmService->getLeftAndRightDirectUsersCount($userId);
        
        $metadata['total'] = $metadata['left'] + $metadata['right'];
        $activedata['total_active'] = $activedata['left_active'] + $activedata['right_active'];
        $activedata['left_inactive'] =  $metadata['left'] - $activedata['left_active'];
        $activedata['right_inactive'] =  $metadata['right'] - $activedata['right_active'];
        $activedata['total_inactive'] = $activedata['left_inactive'] + $activedata['right_inactive'];
        
        $directdata['total_direct'] = $directdata['left_direct'] + $directdata['right_direct'];
        
        $activationDate = DB::table('user_package')->where('user_id', $userId)->where('status', 'approved')->value('activated_date') ?? date('Y-m-d H:i:s');
    
        $teamBusiness = $this->mlmService->getLeftAndRightBusiness($userId);
        $teamBusiness['team_business'] = $teamBusiness['left_business'] +  $teamBusiness['right_business'] ;
         $teamBusiness['self_business'] = DB::table('user_package')->where('user_id', $userId)->where('status', 'approved')->sum('amount');
        $teamBusiness['self_and_team'] = $teamBusiness['self_business'] +  $teamBusiness['team_business'] ;
        $userData = [
                'userid' => $user->userid,
                'name' => $user->first_name . ' ' . $user->last_name,
                'referral' => $user->referal
                
        ];
        
        // dd($userData,$metadata,$teamBusiness,$activedata,$directdata);
        return [...$userData, ...$metadata, ...$teamBusiness,...$activedata,...$directdata];
        
    }

}
                     