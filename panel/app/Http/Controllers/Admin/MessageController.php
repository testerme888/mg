<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Models\SupportMessage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

use App\Models\NotificationMessage;
use Brian2694\Toastr\Facades\Toastr;
use Carbon\Carbon;


use App\Models\User;

class MessageController extends Controller{
  public function messages(Request $request){
      $allUser=DB::table('user')->where('role','user')->get();
      $allMsg=DB::table('messages')->get();
    //   dd($allMsg);
    return view('admin.messages.messages',compact('allUser','allMsg'));
  }
  
   public function messagesPost(Request $request){
    //   $request->validate([
    //       'userid'=>'required',
    //       'message'=>'required',
    //       ]);
    if($request->users == 'all'){
         $data=DB::table('user')->get();
    foreach($data as $key=>$d){
    //   dd($d);
          $data=[
              'userid'=>$d->id,
              'message'=>$request->message,
              'status'=>'unseen',
              'msg_id'=>rand(000,999),
              'created_at'=>date('Y-m-d H:i:s'),
              'updated_at'=>date('Y-m-d H:i:s'),
              ] ;
           
          DB::table('messages')->insert($data);
    }
    }
    else{
           $data=[
              'userid'=>$request->users,
              'message'=>$request->message,
              'status'=>'unseen',
              'msg_id'=>rand(000,999),
              'created_at'=>date('Y-m-d H:i:s'),
              'updated_at'=>date('Y-m-d H:i:s'),
              ] ;
          
          DB::table('messages')->insert($data);
    }
    
   
    return redirect()->back();
  }
  
public function delete($id)
{
    $deleted = DB::table('messages')->where('id', $id)->delete();
    if ($deleted){
        return redirect()->back()->with('success',"Message deleted successfully");
    } 
}




    // Show all complaints
    public function complaint()
    {
        $supportMessages = SupportMessage::latest()->get();
        return view('admin.support', compact('supportMessages'));
    }

    // Update complaint with reply + status
    public function updateComplaint(Request $request, $id)
    {
        $request->validate([
            'reply' => 'nullable|string',
            'status' => 'required|in:pending,processing,resolved,closed'
        ]);

        $supportMessage = SupportMessage::findOrFail($id);
        $supportMessage->reply = $request->reply;
        $supportMessage->status = $request->status;
        $supportMessage->replied_at = now();
        $supportMessage->save();

        return redirect()->route('user_complaint')
                         ->with('success', 'Complaint updated successfully.');
}

    }

?>