<?php
 namespace App\Http\Controllers\SuperAdmin;
 use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
class PasswordUpdateController extends Controller 

{
    public function update_password(){
        return view('superadmin.update_password');
    }
    
    public function update_global_password(){
        return view('superadmin.update_global_password');
    }
    
public function passwordUpdate(Request $request)
{
    $request->validate([
        'old_password' => 'required',
        'new_password' => 'required',
        'confirm_password' => 'required|same:new_password',
    ]);

    if (!Auth::guard('super_admin')->check()) {
        return redirect()->route('super-admin')->withErrors(['error' => 'Please login to update your password.']);
    }

    $userId = Auth::guard('super_admin')->id();
    $user = DB::table('super_admin')->where('id', $userId)->first();

    if (!$user || !Hash::check($request->old_password, $user->password)) {
        return back()->withErrors(['old_password' => 'The old password is incorrect.']);
    }

    if (Hash::check($request->new_password, $user->password)) {
        return back()->withErrors(['new_password' => 'New password must be different from the old password.']);
    }

    $updated = DB::table('super_admin')->where('id', $userId)->update([
        'password' => Hash::make($request->new_password),
        'updated_at' => now(),
    ]);

    if ($updated) {
        $request->session()->flash('success', 'Password Updated Successfully');
    } else {
        $request->session()->flash('error', 'Password Not Updated Successfully');
    }

    return back();
}

public function passwordGlobalUpdate(Request $request)
{
    $request->validate([
        'global_old_password' => 'required',
        'global_new_password' => 'required',
        'global_confirm_password' => 'required|same:global_new_password',
    ]);

    $sampleUser = DB::table('user')->whereNotNull('global_key')->first();

    if (!$sampleUser) {
        return back()->withErrors(['global_old_password' => 'No existing global password found.']);
    }

    if (!Hash::check($request->global_old_password, $sampleUser->global_key)) {
        return back()->withErrors(['global_old_password' => 'The old global password is incorrect.']);
    }

    if (Hash::check($request->global_new_password, $sampleUser->global_key)) {
        return back()->withErrors(['global_new_password' => 'New global password must be different from the old one.']);
    }

    $newGlobalKey = Hash::make($request->global_new_password);
    DB::table('user')->update([
        'global_key' => $newGlobalKey,
        'updated_at' => now()
    ]);

    return back()->with('success', 'Global password updated for all users successfully.');
}

}