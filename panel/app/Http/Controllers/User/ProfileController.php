<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\IncomeHistory;
use App\Models\User;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Auth;
use Hash;

class ProfileController extends Controller
{
   
    public function profile(Request $request){
 
        $id=$request->id;
        $ps= DB::table('user')->where('id',"=",$id)->get();
 
        return view('user.profile',compact('ps'));
    }
    public function idcard(Request $request){
         return view("user.id-card");
    }
   public function profile_update(Request $request)
{
    $userId = Auth::id();
    $current = DB::table('user')->where('id', $userId)->first();

    // Input values
    $first_name = $request->input('first_name');
    $last_name = $request->input('last_name');
    $contact = $request->input('contact');
    $password = $request->input('password');
    $email = $request->input('email');
    $bank_name = $request->input('bank_name');
    $account_no = $request->input('account_no');
    $ifsc_code = $request->input('ifsc_code');
    $account_holder_name = $request->input('account_holder_name');
    $nomini_name = $request->input('nomini_name');
    $nomini_contact = $request->input('nomini_contact');
    $nomini_relation = $request->input('nomini_relation');
    $pan = $request->input('pan');
    $g_pay = $request->input('g_pay');
    $paytm_no = $request->input('paytm_no');
    $phone_pay = $request->input('phone_pay');
    $branch_details = $request->input('branch_detail');
    $address = $request->input('address');
    $city = $request->input('city');
    $state = $request->input('state');
    $country = $request->input('country');
    $pincode = $request->input('zip');
    $address = $request->input('address');
    $aadhar_no = $request->input('aadhar_no'); // ✅ Added line
    // $tron_address = !empty($current->tron_address) ? $current->tron_address : $request->input('tron_address');

    $updateData = [
        'first_name' => $first_name,
        'last_name' => $last_name,
        'contact' => $contact,
        'email' => $email,
        'bank_name' => $bank_name,
        'account_no' => $account_no,
        'ifsc_code' => $ifsc_code,
        'account_holder_name' => $account_holder_name,
        // 'tron_address' => $tron_address,
        'nomini_name' => $nomini_name,
        'nomini_contact' => $nomini_contact,
        'nomini_relation' => $nomini_relation,
        'g_pay' => $g_pay,
        'paytm_no' => $paytm_no,
        'phone_pay' => $phone_pay,
        'branch_detail' => $branch_details,
        'pan' => $pan,
        'address' => $address,
        'city' => $city,
        'state' => $state,
        'country' => $country,
        'zip' => $pincode,
        'address' => $address,
        'aadhar_no' => $aadhar_no, // ✅ Added this in update
    ];

    // Handle image uploads
    if ($request->file('pan_img')) {
        $pan_img = $request->file('pan_img');
        $filenames = 'IMG_' . time() . "." . $pan_img->getClientOriginalExtension();
        $path = 'profileupload/';
        $pan_img->storeAs($path, $filenames);
        $updateData['pan_img'] = $filenames;
    }

    if ($request->file('file')) {
        $file = $request->file('file');
        $filename = 'IMG_' . time() . "." . $file->getClientOriginalExtension();
        $path = 'profileupload/';
        $file->storeAs($path, $filename);
        $updateData['image'] = $filename;
    }

    // Update user table
    DB::table('user')->where('id', $userId)->update($updateData);

    // // If tron_address is being set for first time, insert into history
    // if (empty($current->tron_address)) {
    //     DB::table('usdt_update_history')->insert([
    //         'user_id' => $userId,
    //         'change_by' => Auth::id(),
    //         'new_usdt' => $tron_address,
    //         'created_at' => now(),
    //         'updated_at' => now(),
    //     ]);
    // }

    // Handle password update
    if ($request->password) {
        $hashedPassword = Hash::make($request->password);
        $data = DB::table('user')->where('id', $userId)->update(['password' => $hashedPassword]);
        if ($data) {
            $request->session()->flash('success', 'Password Updated Successfully');
        } else {
            $request->session()->flash('error', 'Password Not Updated Successfully');
        }
    }

    $request->session()->flash('success', 'Profile Updated Successfully');
    return redirect()->back();
}

// PASSWORD UPDATE
    public function passwordUpdate(Request $request){
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required',
            'confirm_password' => 'required|same:new_password',
        ]);
        
        $user = User::find(Auth::user()->id);
        if (!Hash::check($request->old_password, $user->password)) {
            return back()->withErrors(['old_password' => 'The old password is incorrect.']);
            }
        $user->password = Hash::make($request->new_password);
        $user->decrypted_password = $request->new_password;
        $user->save();
            
        // $data=DB::table('user')->where('id',$userId)->update(array('password' => $password));
        if($user){
            $msg="Password Updated Successfully";
            $request->session()->flash('success',$msg); 
        }else{
            $msg1="Password Not Updated Successfully";
            $request->session()->flash('error',$msg1);
        }
        return back()->with('success', 'Password updated successfully.');
    }
    

public function updateTransactionPassword(Request $request)
{
    $request->validate([
        'old_transaction_password' => 'required',
        'new_transaction_password' => 'required|min:6',
        'confirm_transaction_password' => 'required|same:new_transaction_password',
    ]);

    $user = Auth::user();

    if ($user->transaction_password && $request->old_transaction_password != $user->transaction_password) {
        return back()->withErrors(['old_transaction_password' => 'Old transaction password is incorrect'])->withInput();
    }

    $user->transaction_password = $request->new_transaction_password;
    $user->save();

    return back()->with('success', 'Transaction password updated successfully');
}
public function addusdt(Request $request)
{
     $userId = Auth::id();
    $current = DB::table('user')->where('id', $userId)->first();
    if(empty($current->tron_address)){
       $tron_address = !empty($current->tron_address) ? $current->tron_address : $request->input('tron_address');
         $updateData =[
             'tron_address' => $tron_address
             ];
         DB::table('user')->where('id', $userId)->update($updateData);

    if (empty($current->tron_address)) {
        DB::table('usdt_update_history')->insert([
            'user_id' => $userId,
            'change_by' => Auth::id(),
            'new_usdt' => $tron_address,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
       $request->session()->flash('success', 'USDT Address Added Successfully');
    }
    return redirect()->back();
}

}

