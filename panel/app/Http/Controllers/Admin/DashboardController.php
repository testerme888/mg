<?php

namespace App\Http\Controllers\Admin;
use Auth;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use App\Models\Image;
use App\Http\Controllers\BtreeController;
use Storage;
use App\Http\Controllers\MLMController;
use App\Services\DistributionService;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Services\MLMService;
class DashboardController extends Controller
{
    private DistributionService $distributionService;
    
    public function __construct(DistributionService $distributionService){
        $this->distributionService = $distributionService;
    }
    
     public function request_approved(Request $request)
    {
        $user = DB::table('gift_request')->where('user_id', $request->id)->first();
        
        if($user)
        {
            DB::table('gift_request')->where('user_id', $request->id)->update(['status' => 'approved']);
            return true;
        }else{
            return false;
        }
    }  
    
    public function request_filter(Request $request){
    $query = DB::table('gift_request')
        ->join('user', 'user.id', '=', 'gift_request.user_id')  
        ->select('gift_request.*', 'user.userid', 'user.first_name', 'user.last_name'); 
    if ($request->id !== 'all') {
        $query->whereRaw("LOWER(TRIM(gift_request.status)) = ?", [strtolower(trim($request->id))]);
    }
    if ($request->fromDate) {
        $query->whereDate('gift_request.date', '>=', $request->fromDate);
    }
    if ($request->toDate) {
        $query->whereDate('gift_request.date', '<=', $request->toDate);
    }
    return $query->get();
}


public function downloadPDF(Request $request)
{
    $query = DB::table('gift_request')
        ->join('user', 'user.id', '=', 'gift_request.user_id')  // join user table
        ->select('gift_request.*', 'user.userid', 'user.first_name', 'user.last_name');

    if ($request->status !== 'all') {
        $query->whereRaw("LOWER(TRIM(gift_request.status)) = ?", [strtolower(trim($request->status))]);
    }

    if ($request->fromDate) {
        $query->whereDate('gift_request.date', '>=', $request->fromDate);
    }

    if ($request->toDate) {
        $query->whereDate('gift_request.date', '<=', $request->toDate);
    }

    $data = $query->get();

    $pdf = Pdf::loadView('pdf.filtered_data', ['data' => $data]);

    return $pdf->download('filtered_data.pdf');
}

    
   public function Dashboard()
    {
        $endDate=date("Y-m-d");
        $startDate=date('Y-m-d', strtotime('-7 days'));
        // echo $endDate; die;
        $data = User::where('role', '=', 'user')->get();
        $userData= DB::table('user')->where("role","user")->get();
        $last_sevenDays_user = DB::table('user')->whereBetween('created_at', ["$startDate", "$endDate"])->count();
        $last_sevenDays_userpackage = DB::table('user_package')->whereBetween('created_at', ["$startDate", "$endDate"])->count();
        $check_activeuser2 = DB::table('user_package')->where("status","approved")->groupBy('user_id')->get();
       $check_activeuser=count($check_activeuser2);
        $total_user=count($userData);
        $inactiveuser=$total_user-$check_activeuser;
        $last_sevenDays_inactiveuser=$last_sevenDays_user- $last_sevenDays_userpackage;
        $datas=compact('data','total_user','last_sevenDays_user','check_activeuser','last_sevenDays_userpackage','inactiveuser','last_sevenDays_inactiveuser');
        return view('admin/Dashboard')->with($datas);
    }
    public function weight()
    {
        return view('admin.weight');
    }
    
    
    public function approvedPackage(Request $request){
        
     $user_package_id=$request->id;
     $data['status']='approved';
     $data['activated_date']=date('Y-m-d H:i:s');
     $res=DB::table('user_package')->where('id', $user_package_id)->update($data);
     if($res>0){
            Session::flash('message', '<p class="alert alert-success" style="text-align:center">PURCHASE PACKAGE  has been successfully approved.</p>');
            return redirect()->route('purchase_package');  
     }else{
            Session::flash('message', '<p class="alert alert-success" style="text-align:center">PURCHASE PACKAGE has been failed approve to approval time.</p>');
            return redirect()->route('purchase_package');  
     }
    }
     // +++++++++++++++++code of  all user page
    public function user_list()
    {
        $data = DB::table('user')->where('role', '=', 'user')->get();
        // dd($data);
       
        return view('admin.user_list', compact('data'));
    } 
     public function request_gift()
    {
        
        $data = DB::table('gift_request')->get();
        
        return view('admin.request_gift', compact('data'));
    }
    
    // code by ajendra
    
    public function switch_status(Request $request)
    {
        $isBlocked = $request->has('block_status');
        
        DB::table('user')->where('id', $request->id)->update([
            'block_withdrawl_wallet' => $isBlocked ? 1 : 0,
            'user_status' => $isBlocked ? 'block' : null
        ]);
    
        DB::table('user_package')->where('user_id', $request->id)->update([
            'status' => $isBlocked ? 'pending' : 'approved',
            'active_status' => $isBlocked ? 0 : 1
        ]);
    
        return redirect()->back();
    }
    
      public function only_inactive_user_list()
    {
        
       
        $data = DB::table('user')->where('role', '=', 'user')->get()->filter(function($value,$key) {
                           
                           if(DB::table('user_package')->where('user_id',$value->id)->where('status','approved')->exists()){
	                          return null;
                           }else{
                               return $value;
                           }
                 });

      
      
        
        
       
        return view('admin.inactive_user', compact('data'));
    }
      // +++++++++++++++++code of edit all user page
    
      public function user_edit(Request $request){
        $id=$request->id;
        // echo $id;die;
        $edit_user=DB::table('user')->where('id',"=",$id)->get();
        // dd($edit_user);
        return view('admin.user_edit',compact('edit_user'));
    }
     // +++++++++++++++++code of edit all user detials page
    public function user_details(Request $request)
    {
      
        $id=$request->id;
        $user_login=Auth::user();
        $user_details=DB::table('user')->where('id',"=",$id)->get();
         $user=DB::table('user')->find($id);
           $mlm=new MLMController;
       $mlm->recurseUserLevelListAll($user);
        
         $mlm->downline($user, false, true);
         $team = $mlm->getDownline();  
       
        $total_team=0;
        $total_active=0;
        $total_inactive=0;
        $total_team_investment=0;
        foreach($team as $teams){
            foreach($teams as $teams2){
                $total_team++;
              $check_count=DB::table("user_package")->where("user_id",$teams2->id)->where("status","approved")->count();
             $total_team_investment += DB::table("user_package")->where("user_id",$teams2->id)->where("status","approved")->sum("amount");
       
         if($check_count>0){
                  $total_active++;
              }else{
                  $total_inactive++;
              }
            }
        }
       
       
       
         $total_team=count($mlm->getLevelUsersAll());
        return view('admin.user_details',compact('user_details','total_team','total_team_investment','total_inactive','total_active','total_team', 'user'));
    }
    
    //Active User List
     public function active_User()
    {
         $data = DB::table('user_package')->join('user', 'user_package.user_id','=','user.id')->select('user_package.*','user.id as uid','user.userid','user.first_name','user.last_name','user.created_at')->where('user_package.status','=','approved')->where('user_package.active_status',1)->orderBy('user_package.id', 'desc')->get();
        return view('admin/active_user', compact('data'));
    }
    
    //Inactive User List
     public function inactive_user_list()
    {
        //  $inactive_user = DB::table('user')->where('role', '=', 'user')->where('package_status','=','pending')->get();
        // $data = DB::table('user_package')->join('user', 'user_package.user_id','=','user.id')->join('package', 'user_package.package_id','=','package.id')->select('user_package.*','user.userid','user.first_name','user.last_name','package.cost')->where('user_package.status','=','pending')->get();
        // dd($inactive_user);
        
        
        
        $inactive_user= DB::table('user')->where('role', '=', 'user')->get()->filter(function($value,$key) {
                           
                           if(DB::table('user_package')->where('user_id',$value->id)->where('status','approved')->exists()){
	                          return null;
                           }else{
                               return $value;
                           }
                 });

        return view('admin/inactive_user_list', compact('inactive_user'));
    }
    
    
    
    // active user conttroller

     public function active_user_list()
    {
    
        $active_user = DB::table('user_package')->join('user', 'user_package.user_id','=','user.id')->join('package', 'user_package.package_id','=','package.id')->select('user_package.*','user.id as uid','user.userid','user.first_name','user.last_name','package.cost')->where('user_package.status','=','approved')->get();
        dd($active_user);
        return view('admin/active_user', compact('active_user'));
    }
    
  
    
       public function profile(){
        return view('admin.profile');
    }
     
    public function joining_percentage()
    {
        // return view('joining_percentage');
        $jp = DB::table('app_config')->find(1);
        $data = compact('jp');
        return view('admin.joining_percentage')->with($data);
    }
    
    // ptop route start 
    public function p_to_p()
    {
        $id=Auth::user()->id;
        // dd($id);
         $ptop_transefer=DB::table('ptop_transefer')->join('user', 'ptop_transefer.receiver_id','=','user.id')->select('ptop_transefer.*','user.userid','user.first_name','user.last_name')->where('sender_id','=',$id)->get();
        //  dd($ptop_transefer);
        return view('admin.p_to_p',compact('ptop_transefer'));
    }
    public function admin_ptop_trancefer(Request $request){
          $sender_id=$request->sender_id;
                $receiver_id=$request->receiver_id;
                $amount=$request->amount;
                $data=array(
                        
                        'total_amount'=>$amount,
                        'sender_id'=>$sender_id,
                        'receiver_id'=>$receiver_id,
                        'date'=>date('Y-m-d'),
                        
                    );
                      if(Auth::user()->saving_wallet<$amount){
                        
                         $msg="!Insufficient fund.";
                             $request->session()->flash('error',$msg);
                            return redirect()->back(); 
                    }
                     $increment=DB::table('user')->where('id',$receiver_id)->increment('saving_wallet',$amount);
                $decrement=DB::table('user')->where('id',$sender_id)->decrement('saving_wallet',$amount);
                if(!empty($increment) and !empty($decrement)){
                $inserted=DB::table('ptop_transefer')->insert($data); 
                $msg="Fund has been successfully transfered.";
                $request->session()->flash('success',$msg);
                return redirect()->back();
                }else{
                  
                  $msg="Something went wrong.";
                  $request->session()->flash('success',$msg);
                  return redirect()->back(); 
                }
                   
    }
    
    // ptop route start 
    public function ptop_user(Request $request)
    {
        $userid=$request->userid;
        
       $user_table= DB::table('user')->where('userid',"=",$userid)->get();
       if(count($user_table)){
            return response()->json($user_table);
       }else{
            return response()->json("false");
       }
      
    }
    public function ptop_userrs(Request $request)
    {
        $userid=$request->userid;
        
       $user_table= DB::table('user')->where('userid',"=",$userid)->get();
       if(!empty($user_table[0])){
            return response()->json($user_table);
       }else{
            return response()->json(false);
       }
      
    }
    
    public function check_amount_ptops(Request $request){
        // print_r($request->all());
        $amount=$request->amount;
         $response = array();
        $saving_wallet=$request->saving_wallet;
        if($amount >$saving_wallet){
            $response['status'] =  201;
            $response['result'] = 'Insufficient Fund';
        }else if($amount <5){
            $response['status'] =  201;
            $response['result'] = 'Minmum withdrwal amount is 5';
        }
        return response()->json($response);
    }
    
    public function level(){
        return view('admin.level');
    }
    public function autopool(){
        return view('admin.autopool');
    }
    public function income_history(){
        $income_history =DB::table('income_history')->get();
        print_r($income_history);
        return view('admin.income_history', compact('income_history'));
    }
    public function withdrawl_request(Request $request){
        
        $currency = "dollar";
         
         if(!empty($request->query('currency'))){
             
             if($request->query('currency') == "dollar"){
                $currency = $request->query('currency'); 
             }else if($request->query('currency') == 'inr'){
                 $currency = "inr";
             }
        }
        
        $transaction=DB::table('withdrawl_request')->where('status','pending')->where('currency_type', $currency)->get();
        
        $totalDollarPaid = 0;
        $totalInrPaid = 0;
        
        if ($transaction->isNotEmpty()) {
            $totalDollarPaid = $transaction->pluck('amount')->sum();
            $totalInrPaid = $transaction->pluck('amount_inr')->sum();
        }

        return view('admin.withdrawl_request',compact('transaction', 'currency', 'totalDollarPaid', 'totalInrPaid'));
    }
    public function income_booster(){
        return view('admin.income_booster');
    }
  
    public function purchase_package(){
        $title='Packages';
        $subtitle='Purchase Package List';
        $packages=DB::table('user_package')->get();
        return view('admin.purchase-package-list' , compact('title', 'subtitle', 'packages'));
      
    }
    public function change_password(){
        return view('admin.change_password');
    }
    
    public function change_roi_percent(){
        return view('admin.change_roi_percent');
    }
    
    public function change_roi_percent_by_admin(Request $request){
        $request->validate([
            "roi_percent"=>"required|numeric",
            ]);
         DB::table("business_setup")->update(["roi_percent"=>$request->roi_percent]);
          return redirect()->back()->with('success', 'Roi percent change successfully');
    }
    
    public function change_bfi_percent_by_admin(Request $request){
        $request->validate([
            "bfi_percent"=>"required|numeric",
            ]);
         DB::table("business_setup")->update(["bfi_percent"=>$request->bfi_percent]);
          return redirect()->back()->with('happy', 'BFI percent change successfully');
    }
    
    public function change_password_transaction(){
        return view('admin.change_password_transaction');
    }
    public function notification(){
        // return view('notification');
        $nt = DB::table('notification')->find(1);
        $data=compact('nt');
        return view('admin.notification')->with($data);
    } 
    public function add_banner(){
        // return view('notification');
        $nt = DB::table('settings')->find(1);
        $data=compact('nt');
        return view('admin.add_banner')->with($data);
    } 

    public function business_setup(){
        // return $req->input();
       
        $bs= DB::table('business_setup')->find(1);

        $data=compact('bs');
        
    return view('admin.business_setup')->with($data);
    }
    
    
    public function package_detail(){
        $title='Packages';
        $subtitle='Add Package';
        return view('admin.package_detail' , compact('title', 'subtitle'));
    }
    
    public function package_list(){
        $title='Packages';
        $subtitle='Package List';
        $packages=DB::table('package')->get();
        return view('admin.package-list' , compact('title', 'subtitle', 'packages'));
    }
    
     public function purchase_package_list(){
        
        $title='Packages';
        $subtitle='Purchase Package List';
        $packages=DB::table('user_package')->get();
        return view('admin.purchase-package-list' , compact('title', 'subtitle', 'packages'));
    }
    
    
    
    
    public function update_package(Request $request){

        $id=$request->id;

        $request->validate([
            'package_name'=>'required',
            'cost'=>'required|numeric',
         ]);
         
        if(empty($request->image)){
                $data=array(
                'name'=>$request->package_name,
                'cost'=>$request->cost,
                );
                
                $result=DB::table('package')->where('id', $id)->update($data);
                
                if($result>0){
                                    $request->session()->flash('success',"Package has been successfully updated."); 

//Session::flash('message', '<p class="alert alert-success" style="text-align:center">Package has been successfully updated.</p>');
                return redirect()->route('package_list');
                }else{
                
                return redirect()->route('package_list'); 
                }
         }else{
             
            $imageName = time().'.'.$request->image->extension();
            $deletedImage=public_path('assets/packageImages').'/'.$request->oldimage;
            $request->image->move(public_path('assets/packageImages'), $imageName);
            
            $data['name']=$request->package_name;
            $data['cost']=$request->cost;
            $data['img']=$imageName;
            unlink($deletedImage);
            $result=DB::table('package')->where('id', $id)->update($data);
            if($result>0){
                    $request->session()->flash('success',"Package has been successfully updated."); 
           // Session::flash('message', '<p class="alert alert-success" style="text-align:center">Package has been successfully updated.</p>');
            return redirect()->route('package_list');
            }else{
             $request->session()->flash('success',"Check error has not been uploaded while uploading package."); 
            //Session::flash('message', '<p class="alert alert-success" style="text-align:center">Check error has not been uploaded while uploading package.</p>');
            return redirect()->route('package_list'); 
            }
         }
        
    
        
    }
    
//   public function changeStatus(Request $request)
// {
//     $user = User::find($request->user_id);
//     $user->status = $request->status;
//     $user->save();

//     return response()->json(['success'=>'Status change successfully.']);
// }  
    
    public function changeStatus(Request $request)
    {
        
        $categories = categories::find($request->id);
        $categories->status = $request->status;
        $categories->save();
        return response()->json(['success'=>'Status change successfully.']);
        $id=$request->id;
        $table=$request->table;
        $redirectUrl=$request->redirectUrl;
        if($request->status==0){
            $data['status']=1;
            $res=DB::table($table)->where('id', $id)->update($data);
            if($res>0){
                 return redirect()->route($redirectUrl);
          }else{
                 return redirect()->route($redirectUrl);
            }
            
        }else{
            $data['status']=0;
            $res=DB::table($table)->where('id', $id)->update($data);
            if($res>0){
                return redirect()->route($redirectUrl);
                }else{
                  return redirect()->route($redirectUrl);
            }
            
        }
     }

    
     public function delete_package(Request $request){
        $id=$request->id;
        // $cdata=DB::table('package')->where('id', $id)->get();
        // $cimage=$cdata['0']->category_image;
        // $deletedImage=public_path('assets/categoryImages').'/'.$cimage;
        // unlink($deletedImage);
        DB::table('package')->where('id', $id)->delete();
        $request->session()->flash('success',"Package has been successfully deleted."); 
        //Session::flash('message', '<p class="alert alert-success" style="text-align:center">Package has been successfully deleted.</p>');
        return redirect()->route('package_list');
    }

    public function AddPackages(Request $request){
        $request->validate([
           'package_name'=>'required',
           'cost'=>'required|numeric',
        ]);
       
        if(empty($request->image)){
                
                $data['name']=$request->package_name;
                $data['cost']=$request->cost;
                $result=DB::table('package')->insert($data);
                if($result==1){
                $request->session()->flash('success',"Package has been successfully deleted."); 

                   // Session::flash('message', '<p class="alert alert-success" style="text-align:center">Package has been successfully added.</p>');
                    return redirect()->route('package_list');
                }else{
                            $request->session()->flash('success',"Check error has not been uploaded while uploading package."); 

                    // Session::flash('message', '<p class="alert alert-success" style="text-align:center">Check error has not been uploaded while uploading package.</p>');
                    return redirect()->route('package_list'); 
                }
         }else{
            
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('assets/packageImages'), $imageName);
            
            $data['name']=$request->package_name;
            $data['cost']=$request->cost;
            $data['img']=$imageName;
            $result=DB::table('package')->insert($data);
            if($result==1){
            $request->session()->flash('success',"Package has been successfully added."); 
    
            //Session::flash('message', '<p class="alert alert-success" style="text-align:center">Package has been successfully added.</p>');
            return redirect()->route('package_list');
            }else{
            $request->session()->flash('success',"Check error has not been uploaded while uploading package."); 
           // Session::flash('message', '<p class="alert alert-success" style="text-align:center">Check error has not been uploaded while uploading package.</p>');
            return redirect()->route('package_list'); 
            }
         }
      
    }
    
    
    
    
    public function suspended_user_list(){
        
        $suspended_user=User::where('suspend_status','suspend')->get();
        $data=compact('suspended_user');
        
        return view('admin.suspended_users')->with($data);
        
        
        
    }
    
       public function activate_suspend_user($id){
        $user=User::find($id);
        $user->suspend_status='active';
        $user->save();
        $suspended_user=User::where('suspend_status','suspend')->get();
         $i=1;
         $html="";
         $html.='<table id="example" class="table table-bordered table-striped" ><thead><tr><th  class="text-center" >S.no</th><th  class="text-center"  >User</th><th  class="text-center"  >Status</th><th  class="text-center"  >Action</th></tr></thead><tbody>';
                            
                            foreach($suspended_user as $su){
            $html.='<tr><td align="center" style="vertical-align: middle;" >'.$i.'</td><td align="center" style="vertical-align: middle;" ><img src="'.Storage::url("app/profileupload/").$su->image.'" alt="user" class="rounded-circle p-1 bg-primary" width="60" ><br>'.ucwords($su->first_name).' '.ucwords($su->last_name).' <br><span class="badge bg-gradient-ohhappiness text-white shadow-sm">'.$su->userid.'</span></td><td align="center" style="vertical-align: middle;"><i class="fa-solid fa-ban text text-danger" style="font-size:50px;"></i><br><b class="text text-danger">Suspended</b></td><td align="center" style="vertical-align: middle;">  <button class="btn btn-secondary" onclick="activate_user('.$su->id.');">   Activate </button> </td></tr>';
                                    $i++;
                                 }
            $html.='</tbody></table>';
            return response($html);
         
    }
    
    
    
    
    public function mail_config(){
        // return view('mail_config');
        $mc = DB::table('mail_config')->find(1);
        $data = compact('mc');
        return view('admin.mail_config')->with($data);
    }
    public function sms_config(){
        $sc = DB::table('sms_config')->find(1);
        $data = compact('sc');
        return view('admin.sms_config')->with($data);
    }
    public function social_media(){
        // return view('social_media');
        $sm = DB::table('social_media')->find(1);
        $data = compact('sm');
        return view('admin.social_media')->with($data);
    }
    public function payment_config(){
        return view('admin.payment_method');
    }
    
    public function withdrawl_history1(Request $request){
         
         $currency = "dollar";
         
         if(!empty($request->query('currency'))){
             
             if($request->query('currency') == "dollar"){
                $currency = $request->query('currency'); 
             }else if($request->query('currency') == 'inr'){
                 $currency = "inr";
             }
        }
         
        $transaction = DB::table('withdrawl_request')
            ->whereIn('status', ['Approved', 'canceled','failed'])
            ->where('currency_type', $currency)
            ->get();
        
        $totalDollarPaid = 0;
        $totalInrPaid = 0;
        
        if ($transaction->isNotEmpty()) {
            $totalDollarPaid = $transaction->pluck('amount')->sum();
            $totalInrPaid = $transaction->pluck('amount_inr')->sum();
        }

        return view('admin.withdrawl_history',compact('transaction', 'currency', 'totalDollarPaid', 'totalInrPaid'));
    }
    
     public function change_status($id){
         
       
        $withdrawalRequest = DB::table('withdrawl_request')->where('id', $id)->first();
        $currency = $withdrawalRequest->currency_type;
        if($currency == "inr"){
            
            DB::table('withdrawl_request')->where('id', $id)->update(['status'=>'Approved']);
            // if($changestatus){
            //   $get_amount=DB::table('withdrawl_request')->where('id',$id)->first();
            // }
        }
        else if($currency == 'dollar'){
            $userId = $withdrawalRequest->user_id;
            $userTronAddress = DB::table('user')->where('id', $userId)->pluck('tron_address')->first();
            if(empty($userTronAddress)){
                return redirect()->back()->with('error', 'The USDT TRC20 Address is not set!');
            }
            if(str_starts_with(trim($userTronAddress), "0x")){
                
                $transaction1 = new TransactionController();
                
                $transaction1 = new OxaPayoutController();
                $trackID = $transaction1->sendTransaction($userTronAddress, $withdrawalRequest->paying_amount_dollor);
                
                if($trackID){
                    $changestatus = DB::table('withdrawl_request')->where('id', $id)->update(['status'=>'processing', 'track_id' => $trackID]);
                     DB::table('text_transaction')->insert(['user_id'=> $userId , 'amount' => $withdrawalRequest->paying_amount_dollor , 'tron_addres' =>$userTronAddress]);
                    return redirect()->back()->with('success', 'Success! Amount paid on - '. $userTronAddress );
                }else{
                    return redirect()->back()->with('success', 'Transaction Failed the hash is not generated!' );
                }

            }else{
                 return redirect()->back()->with('error', 'Invalid USDT TRC20 wallet address is given!');
            }
            
            
            return redirect()->back()->with('error', 'The USDT TRC20 Address is set!');
        }
        else{
            
                return redirect()->back()->with('error', "Invalid currency! " . $withdrawalRequest->currency_type);
        }
        
        return redirect()->route('withdrawl_history1')->with('success', "Paid Successfully!");
    }
 
    public function total_collection(Request $request)
    {
         $fromdate=$request->fromdate;
        $todate=$request->todate;
        if(empty($fromdate) and empty($todate))
        {
        $total_collection = DB::table('user')
            ->join('user_package', 'user.id', '=', 'user_package.user_id')
            ->select('user.*', 'user_package.amount', 'user_package.activated_date')
            ->where('status', 'approved')
            ->orderBy('activated_date', 'ASC')
            ->get();

        return view('admin.total_collection', compact('total_collection','fromdate','todate'));
    }
}
    public function collection_filter(Request $request)
    {
        $request->validate([
            'fromdate' => 'required|date',
            'todate' => 'required|date',
        ]);

        $fromdate = $request->fromdate;
        $todate = $request->todate;

        $total_collection = DB::table('user')
            ->join('user_package', 'user.id', '=', 'user_package.user_id')->select('user.*', 'user_package.amount', 'user_package.activated_date')
            ->where('status', 'approved')->whereDate('activated_date', '>=', $fromdate)->whereDate('activated_date', '<=', $todate)
            ->orderBy('activated_date', 'ASC')->get();

        $total_amount = DB::table('user')
            ->join('user_package', 'user.id', '=', 'user_package.user_id')->where('status', 'approved')->whereDate('activated_date', '>=', $fromdate)
            ->whereDate('activated_date', '<=', $todate)->sum('user_package.amount');

        return view('admin.total_collection', compact('total_collection', 'fromdate', 'todate', 'total_amount'));
    }
 
// public function collection_filter(Request $request)
// {
//     $request->validate([
//         'fromdate' => 'nullable|date',
//         'todate' => 'nullable|date',
//     ]);

//     $fromdate = $request->fromdate;
//     $todate = $request->todate;

//     if ($fromdate && $todate) {
//         // If both fromdate and todate are provided, filter by date range
//         $total_collection = DB::table('user')
//             ->join('user_package', 'user.id', '=', 'user_package.user_id')
//             ->select('user.*', 'user_package.amount', 'user_package.activated_date')
//             ->where('status', 'approved')
//             ->whereDate('activated_date', '>=', $fromdate)
//             ->whereDate('activated_date', '<=', $todate)
//             ->orderBy('activated_date', 'ASC')
//             ->get();

//         $filtered_total_amount = DB::table('user')
//             ->join('user_package', 'user.id', '=', 'user_package.user_id')
//             ->where('status', 'approved')
//             ->whereDate('activated_date', '>=', $fromdate)
//             ->whereDate('activated_date', '<=', $todate)
//             ->sum('user_package.amount');
//     } else {
//         // If no date filter applied, fetch all records and total amount
//         $total_collection = DB::table('user')
//             ->join('user_package', 'user.id', '=', 'user_package.user_id')
//             ->select('user.*', 'user_package.amount', 'user_package.activated_date')
//             ->where('status', 'approved')
//             ->orderBy('activated_date', 'ASC')
//             ->get();

//         $filtered_total_amount = null; // Set to null when no filter is applied
//     }

//     $total_amount = DB::table('user')
//         ->join('user_package', 'user.id', '=', 'user_package.user_id')
//         ->where('status', 'approved')
//         ->sum('user_package.amount');

//     return view('admin.total_collection', compact('total_collection', 'fromdate', 'todate', 'total_amount', 'filtered_total_amount'));
// }

      
   
    
    
    public function pending_users(Request $request){
        
        $user_pending=DB::table('user_package')->where('status','pending')->get();
       
        return view('admin.pending_users',compact('user_pending'));
        
    }
    public function active_package(Request $request,$id){
        $activated_by=Auth::user()->id;
       $user_package=DB::table('user_package')->where('id',$id)->first();
       if($user_package->status=="pending"){
        $user_id=$user_package->user_id;
       $user_tbl= DB::table("user")->where("id",$user_id)->first();
       $pairent_user= DB::table("user")->where("userid",$user_tbl->referal)->first();
        $amount=$user_package->amount;
        $app_config=DB::table("app_config")->first();
        $pairent_amount=DB::table("user_package")->where("user_id",$pairent_user->id)->where("status","approved")->sum('amount');
        $paying_amount=$amount*$app_config->joining_percentage/100;
        $date=date('Y-m-d H:i:s');
        $data=array(
            'status'=>'approved',
            'activated_date'=>$date,
            'activated_by'=>$activated_by
            );
            if($pairent_amount>0){
                $enevest_amount3guna=$pairent_amount*3;
                $current_recived_direct=DB::table("income_history")->where("received_user",$pairent_user->id)->where("credit_debit","credit")->where("type","direct")->sum('amount');
                $current_recived_level=DB::table("income_history")->where("received_user",$pairent_user->id)->where("credit_debit","credit")->where("type","level")->sum('amount');
                $current_recived_roi=DB::table("income_history")->where("received_user",$pairent_user->id)->where("credit_debit","credit")->where("type","roi")->sum('amount');
                $current_recived_amount=$current_recived_direct+$current_recived_level+$current_recived_roi;
               $current_amount2=$current_recived_amount+$paying_amount;
               if($enevest_amount3guna>$current_recived_amount){
                   if($enevest_amount3guna>=$current_amount2){
                       $insert_income=[
                            "credit_debit"=>'credit',
                            "received_user"=>$pairent_user->id,
                            "joined_user"=>$user_id,
                            "laps_amount"=>0,
                            "amount"=>$paying_amount,
                            "type"=>'direct',
                            "invest_amount"=>$amount,
                           
                           ];
                             DB::table("income_history")->insert($insert_income);
                             DB::table("user")->where("id",$pairent_user->id)->increment("incentive_wallet",$paying_amount);
                   }else{
                       $paying_amount2=$enevest_amount3guna-$current_recived_amount;
                       $laps_amount=$paying_amount-$paying_amount2;
                        $insert_income=[
                            "credit_debit"=>'credit',
                            "received_user"=>$pairent_user->id,
                            "joined_user"=>$user_id,
                            "laps_amount"=>$laps_amount,
                            "amount"=>$paying_amount2,
                            "type"=>'direct',
                             "invest_amount"=>$amount,
                           
                           ];
                             DB::table("income_history")->insert($insert_income);
                             DB::table("user")->where("id",$pairent_user->id)->increment("incentive_wallet",$paying_amount2);
                   }
               }else{
                    $insert_income=[
                            "credit_debit"=>'laps',
                            "received_user"=>$pairent_user->id,
                            "joined_user"=>$user_id,
                            "laps_amount"=>$paying_amount,
                            "amount"=>0,
                            "type"=>'direct',
                             "invest_amount"=>$amount,
                           ];
                   DB::table("income_history")->insert($insert_income);
               }
            }else{
                 $insert_income=[
                            "credit_debit"=>'inactive',
                            "received_user"=>$pairent_user->id,
                            "joined_user"=>$user_id,
                            "laps_amount"=>$paying_amount,
                            "amount"=>0,
                            "type"=>'direct',
                            "invest_amount"=>$amount,
                           
                           ];
                           DB::table("income_history")->insert($insert_income);
            }
        DB::table('user_package')->where('id',$id)->update($data);
        $request->session()->flash('success','Approved Successfully');
       return redirect()->back();
       }else{
            $request->session()->flash('error','Already Approved This  Package');
            return redirect()->back();
       }
    }
    
    
    
        public function calculation_income($user_id){
         
                   
                    $user=DB::table('user')->find($user_id);
                    $parent_user=DB::table('user')->where('userid',$user->referal)->first();
                    
                    
        if($user->global_star_status=='yes'){
                        
                                  $array=array(
                                        'type'=>'direct',
                                        'joined_user'=>$user->id,
                                        'received_user'=>$parent_user->id,
                                        'amount'=>10,
                                        'date'=>date('Y-m-d'),
                                        'date_time'=>date("Y-m-d H:i:s"),
                                        'credit_debit'=>'credit',
                                        'global_star_status'=>'yes'
                                 );
                                
                                 DB::table('income_history')->insert($array);
                                 
                                 $income_history_direct_sum=DB::table('income_history')->where('type','direct')->where('received_user',$parent_user->id)->sum('amount');
                                 
                        if($income_history_direct_sum==20){
                                
 
                   
                   $global_star_plan=DB::table("global_star_plan")->get();
                    $mlm=new MLMController;
                     $mlm->autopool_placement($parent_user);
                     $autopool_user=DB::table('autopool_user')->where('userid',$parent_user->id)->first();
                     
                     
                     $mlm->recurseUserReferaCheckForAutopool($autopool_user);
                     
                    
                     $upline=$mlm->getAutoPoolUserList();
                    
                            // $mlm->upline($user);
                            // $upline= $mlm->getUpline();
                            // echo "<pre>";
                            // print_r($mlm->getUpline());
                            // echo "</pre>";
                            
                   foreach($global_star_plan as $gsp){
                       
                      if(isset($upline[$gsp->upper_level_given_id])){
                               
                                 $array=array(
                                        'type'=>'global_star',
                                        'joined_user'=>$user->id,
                                        'received_user'=>$upline[$gsp->upper_level_given_id]->userid,
                                        'amount'=>$gsp->helping_amount,
                                        'level_no'=>$gsp->id,
                                        'date'=>date('Y-m-d'),
                                        'date_time'=>date("Y-m-d H:i:s"),
                                        'credit_debit'=>'credit',
                                        'global_star_status'=>'yes'
                                        );
                                
                                  DB::table('income_history')->insert($array);
                                   
                                  //global sponser
                                  
                                     $this_user=DB::table('user')->find($upline[$gsp->upper_level_given_id]->userid);
                                     $global_sponser=DB::table('user')->where('userid',$this_user->referal)->where('role','user')->first();
                                     
                                     if($gsp->sponser_income>0){
                                     
                                             if($global_sponser){
                                          
                                               $array=array(
                                                'type'=>'global_sponser',
                                                'joined_user'=>$user->id,
                                                'received_user'=>$global_sponser->id,
                                                'amount'=>$gsp->sponser_income,
                                                'level_no'=>$gsp->id,
                                                'date'=>date('Y-m-d'),
                                                'date_time'=>date("Y-m-d H:i:s"),
                                                'credit_debit'=>'credit',
                                                'global_star_status'=>'yes'
                                                );
                                                
                                                
                                                DB::table('income_history')->insert($array);
                                             } 
                                             
                                              
                                  
                                     }
                                  
                                  //global sponser end
                                  
                                   //global level
                                   $mlm=new MLMController;
                                $mlm->recurseUserReferaCheckForAutopool($upline[$gsp->upper_level_given_id]);
                                   $global_current_upline= $mlm->getAutoPoolUserList();
                                   
                                   for($i=0; $i<5; $i++){
                                       
                                       
                                       if($gsp->level_income>0){
                                               if(isset($global_current_upline[$i])){
                                                   
                                                    $array=array(
                                                'type'=>'global_level',
                                                'joined_user'=>$user->id,
                                                'received_user'=>$global_current_upline[$i]->userid,
                                                'amount'=>$gsp->level_income,
                                                'level_no'=>$gsp->id,
                                                'date'=>date('Y-m-d'),
                                                'date_time'=>date("Y-m-d H:i:s"),
                                                'credit_debit'=>'credit',
                                                'global_star_status'=>'yes',
                                                 'global_star_level'=>$i+1
                                                );
                                                
                                                
                                                DB::table('income_history')->insert($array);
                                                   
                                                   
                                               }
                                       }
                                   }
                                   
                                   
                                   
                                   //global_level_end
                                  
                                  
                                   
                                   
                       }
                             
                       
                       
                    }
                    
            }  //income_history_direct_sum_end
 
        }else{
                     $array=array(
                            'type'=>'direct',
                            'joined_user'=>$user->id,
                            'received_user'=>$parent_user->id,
                            'amount'=>5,
                            'date'=>date('Y-m-d'),
                            'date_time'=>date("Y-m-d H:i:s"),
                            'credit_debit'=>'credit'
                            );
                     DB::table('income_history')->insert($array);
                     
                      //level
                                   $mlm=new MLMController;
                                $mlm->upline($user);
                                $upline= $mlm->getUpline();
                                
                                $levels=DB::table('levels')->get();
                                
                     foreach($levels as $l){
                         
                         
                         if(isset($upline[$l->id-1])){
                                     $array=array(
                                        'type'=>'level',
                                        'joined_user'=>$user->id,
                                        'received_user'=>$upline[$l->id-1]->id,
                                        'level_no'=>$l->id,
                                        'amount'=>$l->amount,
                                        'date'=>date('Y-m-d'),
                                        'date_time'=>date("Y-m-d H:i:s"),
                                        'credit_debit'=>'credit'
                                        );
                                        
                                        
                            if(DB::table('user')->leftJoin('user_package','user.id','=','user_package.user_id')->where('user.id',$upline[$l->id-1]->id)->where('user_package.status','approved')->count()>=2){
                       
                                    DB::table('income_history')->insert($array);
                               
                            }
                
                
                         }
                         
                     }
                     
                     
        }
                            
                
  
         
     }
     
     public function self_fund(Request $request){
     
         return view('admin.add_self_fund');
     }
     public function add_self_fund(Request $request){
    //  dd($request->all());
    $date=date('Y-m-d');
     DB::table('user')->where('id',Auth::user()->id)->increment('saving_wallet',$request->amount);
     $data=array(
         'amount'=>$request->amount,
         'created_at'=>$date,
         );
     DB::table('admin_fund_self')->insert($data);
         return redirect()->back();
     }
      public function update_upi(Request $request){
     
         return view('admin.update_upi');
     }
      public function update_barcode(Request $request){
         
          if(isset($request->image)){
                $imageName = 'USDT_'.time().'.'.$request->image->extension();
            // $deletedImage=public_path('upibarcode').'/'.$request->oldimage;
            $request->image->move(public_path('upibarcode'), $imageName);
    
              $data=array(
                      'image'=>$imageName,
                      'address'=>$request->address
                      );
             DB::table('crypto_type')->where('id','4')->update($data);
          }else{
               $data=array(
                      'address'=>$request->address
                      );
             DB::table('crypto_type')->where('id','4')->update($data);
          }
         $request->session()->flash('success','Update Successfully');
         return redirect()->back();
     
}

public function cto_achievers(){
     
    $cto=DB::table('rank_achivers')->select('rank_achivers.*','user.first_name','user.last_name','user.userid','user.contact')->join('user','user.id','=','rank_achivers.userid')->get();
    
   
    $data=compact('cto');
   return view('admin.cto_achievers')->with($data);
}


public function global_star_user_list(){
    $autopool_user=DB::table('autopool_user')->select('user.*')->join('user','autopool_user.userid','=','user.id')->get();
    $data=compact('autopool_user');
    return view('admin.global_star_user_list')->with($data);
}

public function user_login(Request $request){
    if (DB::table('user')->where('userid', $request->id)->exists()) {
        $user = DB::table('user')->where('userid', $request->id)->first();
       
        $user = User::find($user->id);
        
        if ($user->role == 'user') {
           $request->session()->put('admin_session', 'admin_session');
          
            Auth::login($user);
        return redirect()->route('user-dashboard')->with([ 'login_user_id'=>$user->id ]);
        }
    }
    dd("NO");
}
 
 public function reward_achiever_user(){
     $reward_vip=DB::table("reward_vip")->get();
     return view('admin.reward_achiever_user',compact('reward_vip'));
 }
 public function view_reward_achiver_user_list($id){
     $reward_vip=DB::table("reward_vip")->where("id",$id)->first();
   $reward_achieved_user=DB::table("reward_achieved_user")->where("level_no",$id)->get();
    return view('admin.view_reward_achiver_user_list',compact('reward_achieved_user','reward_vip'));
 }
 public function change_reward_status($id){
     DB::table("reward_achieved_user")->where("id",$id)->update(['delivery_status'=>"delivered"]);
      session()->flash('success','Delivered Successfully');
      return redirect()->back();
 }
 public function club_achiever_user(){
     $club_level=DB::table("club_level")->get();
     return view('admin.club_achiever_user',compact('club_level'));
 }


public function admin_invest_amount(){
    $user_packages = DB::table('user_package')
                    ->join('user', 'user_package.user_id', '=', 'user.id')
                    ->where('activated_by', 1)
                    ->select('user_package.*', 'user.first_name', 'user.last_name', 'user.userid')
                    ->get();
    
    return view("admin.admin_invest_amount", compact('user_packages'));
}


public function activate_user_invest(Request $request)
{
    $id = Auth::user()->id;

    $tbl_user = DB::table("user")->where("userid", $request->user_id)->first();
    $package = DB::table("package")->where("id", $request->package_id)->first();

    if (empty($tbl_user)) {
        return redirect()->back()->with('error', 'User Not Found');
    }

    if (empty($package)) {
        return redirect()->back()->with('error', 'Package Not Found');
    }

    $exists_user = DB::table("user_package")->where("user_id", $tbl_user->id)->exists();
    if ($exists_user) {
        return redirect()->back()->with('error', 'User Package Already Bought');
    }

    try {
        // Start database transaction
        DB::beginTransaction();

        $insert_package = [
            "payment_type" => "Cash",
            "amount" => $package->cost,
            "user_id" => $tbl_user->id,
            "matching_status" => 'pending',
            "status" => 'approved',
            "activated_by" => $id,
            "recived_roi_percent" => $package->roi_percent,
        ];

        // Insert user package record
        $userPackageId = DB::table("user_package")->insertGetId($insert_package);

        // Distribute activation incomes
        $this->distributionService->distributeActivationIncomes($userPackageId);

        // Commit transaction
        DB::commit();

        $request->session()->flash('success', 'Amount Added Successfully');
        return redirect()->route("active_user_list");
    } catch (\Exception $e) {
        // Rollback if something goes wrong
        DB::rollBack();

        \Log::error('activate_user_invest failed: ' . $e->getMessage());

        return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
    }
}



     public function madeline_token($user_id)
     {
        $launchDate = Carbon::parse('2025-06-30');
        
         $user = DB::table('user')->where('id', $user_id)->first();
            if (!$user) {
                return "User not found.";
            }
        
            $activationData = DB::table('user_package')
                ->where('user_id', $user_id)
                ->orderBy('created_at')
                ->first();
        
            if (!$activationData) {
                return "No activation data found.";
            }
    
        $activationDate = Carbon::parse($activationData->created_at);
    
        $range600 = $activationDate->gte($launchDate) && $activationDate->lt($launchDate->copy()->addMonths(3));
        $range300 = $activationDate->gte($launchDate->copy()->addMonths(3)) && $activationDate->lt($launchDate->copy()->addMonths(6));
        $range150 = $activationDate->gte($launchDate->copy()->addMonths(6)) && $activationDate->lt($launchDate->copy()->addMonths(12));
    
        $tokenAmount = 0;
        if ($range600) {
            $tokenAmount = 600;
        } elseif ($range300) {
            $tokenAmount = 300;
        } elseif ($range150) {
            $tokenAmount = 150;
        }
    
        if ($tokenAmount > 0 && ($user->your_tokens === null || $user->your_tokens == 0)) {
            DB::table('user')->where('id', $user_id)->update([
                'your_tokens' => $tokenAmount
            ]);
             DB::table('madeline_token')->insert([
            'user_id'        => $user_id,
            'token_amount'   => $tokenAmount,
            'activation_date'=> $activationDate->toDateString(),
            'created_at'     => now(),
            'updated_at'     => now()
           ]);
            return "Granted {$tokenAmount} tokens.";
        }
    
        return "Skipped. Already granted or not in range.";
    }

public function withdrawal_request_manually_by_admin(){
     return view('admin.withdrawal_request_manually_by_admin');
}

public function withdrawal_request_manually_by_admin2(Request $request){
     $request->validate([
            'amount'=>'required',
            'wallet'=>'required',
            'user_id'=>'required',
            'currency'=>'required',
           
        ]);
         $datetime = date('Y-m-d H:i:s');
        $currency=$request->currency;
        $wallet=$request->wallet;
        $user_id=$request->user_id;
        $amount=$request->amount;
        $user_tbl=DB::table("user")->where("role","user")->where("userid",$user_id)->first();
        if(!empty($user_tbl)){
            
            if($request->currency == "dollar" ){
                if(empty($user_tbl->tron_address)){
                    return redirect()->back()->with('error', 'The USDT TRC20 Address is not set on your profile');
                }else if(!str_starts_with($user_tbl->tron_address, "0x")){
                    return redirect()->back()->with('error', 'Invalid USDT TRC20 Address is set on your profile');
                }
            }
            
             if($request->wallet=="club_wallet"){
                     $withdrawl_wallet=$user_tbl->club_wallet;
                     $wallet_name="club_wallet";
               }else if($request->wallet=="roi_wallet"){
                   $withdrawl_wallet=$user_tbl->withdrawl_wallet;
                   $wallet_name="withdrawl_wallet";
                   
               }elseif($request->wallet=="incentive_wallet"){
                    $withdrawl_wallet=$user_tbl->incentive_wallet;
                     $wallet_name="incentive_wallet";
               }
               if($amount>$withdrawl_wallet){
                   $request->session()->flash('error',"Insufficient Balance");
                   return redirect()->back();
                    }else{
                            $inr=$amount*90;
                            $inr_less=$inr*10/100;
                            $paying_amount_inr=$inr-$inr_less;
                            $less=$amount*10/100;
                            $paying_amount_dollor=$amount-$less;
                            
                             $insert_data=[
                                 'user_id'=>$user_tbl->id,
                                 'amount'=>$amount,
                                 'amount_inr'=>$inr,
                                 "currency_type"=>$request->currency,
                                 "wallet_type"=>$request->wallet,
                                 "paying_amount_inr"=>$paying_amount_inr,
                                 "paying_amount_dollor"=>$paying_amount_dollor,
                                 'status'=>'pending',
                                 "cut_point"=>0,
                              ];
                            DB::table('withdrawl_request')->insert($insert_data);
                            DB::table('user')->where('id',$user_tbl->id)->decrement($wallet_name,$amount); 
                          
                            // ----------------------------------------
                            // start : pay to user by admin
                            // ----------------------------------------
                                // $userId = $user_tbl->id;
                                // $userTronAddress = DB::table('user')->where('id', $userId)->pluck('tron_address')->first();
                                // if(empty($userTronAddress)){
                                //     return redirect()->back()->with('error', 'The USDT TRC20 Address is not set!');
                                // }
                                // if(str_starts_with(trim($userTronAddress), "0x")){
                                    
                                //     $transaction1 = new TransactionControllerNew();
                                //     $data = $transaction1->sendTransaction($userTronAddress, $paying_amount_dollor);
                                   
                                    
                                //      if(count($data) > 0){
                          
                                //           if(isset($data['status']) && isset($data['hash'])){
                                              
                                //               if(!empty($data['hash'])){
                                                  
                                //                   if($data['status'] == "success"){
                                                      
                                //                         $insert_data=[
                                //                              'user_id'=>$user_tbl->id,
                                //                              'sender_id'=>Auth::user()->id,
                                //                              'amount'=>$amount,
                                //                              'amount_inr'=>$inr,
                                //                              "currency_type"=>$request->currency,
                                //                              "wallet_type"=>$request->wallet,
                                //                              "paying_amount_inr"=>$paying_amount_inr,
                                //                              "paying_amount_dollor"=>$paying_amount_dollor,
                                //                              'created_at'=> $datetime,
                                //                              'status'=>'Approved',
                                //                              "cut_point"=>0,
                                //                              "transaction_hash" => $data['hash']
                                //                         ];
                                //                         DB::table('withdrawl_request')->insert($insert_data);
                                //                         DB::table('user')->where('id',$user_tbl->id)->decrement($wallet_name,$amount); 
                                                        
                                //                         return redirect()->back()->with('success', 'Withdrawal Successful! To Your Account !');
                                //                   }else if($data['status'] == "error"){
                                //                       $insert_data=[
                                //                              'user_id'=>$user_tbl->id,
                                //                              'sender_id'=>Auth::user()->id,
                                //                              'amount'=>$amount,
                                //                              'amount_inr'=>$inr,
                                //                              "currency_type"=>$request->currency,
                                //                              "wallet_type"=>$request->wallet,
                                //                              "paying_amount_inr"=>$paying_amount_inr,
                                //                              "paying_amount_dollor"=>$paying_amount_dollor,
                                //                              'created_at'=> $datetime,
                                //                              'status'=>'failed',
                                //                              "cut_point"=>0,
                                //                              "transaction_hash" => $data['hash']
                                //                         ];
                                //                         DB::table('withdrawl_request')->insert($insert_data);
                                                        
                                //                         return redirect()->back()->with('error', 'Transaction Failed! - ' . $data['hash']);
                                                        
                                //                   }
                                                  
                                                    
                                //               }
                                              
                                              
                                //           }
                                //           elseif(isset($data['message']) && $data['status'] == "error"){
                                //               return redirect()->back()->with('error', $data['message']);
                                //           }
                                          
                                //       }
                                //      return redirect()->back()->with('error', 'Something went wrong! No Transaction made!');
                                   
                    
                                // }else{
                                //      return redirect()->back()->with('error', 'Invalid Users USDT TRC20 wallet address is given!');
                                // }
                                
                                
                                // return redirect()->back()->with('error', 'The USDT TRC20 Address is Invalid!');
                            // ----------------------------------------
                            // end : pay to this user by admin
                            // ----------------------------------------
                        
                        $request->session()->flash('success',"Request Sent Successfully"); 
                        return redirect()->back();
                    } 
        }else{
            $request->session()->flash('error',"User Not Found"); 
             return redirect()->back();
            
        }
}

    public function block_user(){
        $blockUser = User::where('user_status', 'block')->get();
        return view('admin.block_user', compact('blockUser'));
    }
     public function blockUserStore(Request $request){
        $request->validate([
           'user_id'=>'required',
        ]);
        try {
        // dd($request->all());
            $user =  User::where('userid', $request->user_id)->update(['user_status' => $request->user_status]);
            
                $id= User::where('userid', $request->user_id)->value('id');
            if($request->user_status=='unblock'){
                
                DB::table('user_package')->where('user_id',$id)->update(['status' => 'approved']);
            }else{
                DB::table('user_package')->where('user_id',$id)->update(['status' => 'pending']);
                
            }
            
            if($user == 0){
                  $msg="User Not Found";
                  $request->session()->flash('error',$msg);
                  return redirect()->back();
            }
            if($user > 0){
                // return view('admin.block_user', compact('user'));
                  $msg = "User status updated successfully.";
                  $request->session()->flash('success',$msg);
                  return redirect()->back(); 
            }else{
              $msg="Something went wrong.";
              $request->session()->flash('error',$msg);
              return redirect()->back(); 
            }
        } catch (Exception $ex) {
            Log::error('Error Updating user status', $ex->getMessage());
        }
        
    }


}

















 