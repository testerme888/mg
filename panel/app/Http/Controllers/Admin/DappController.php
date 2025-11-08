<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\rank_achiver;
use App\Models\User;
use App\Models\reward_vip;
use Illuminate\Support\Facades\DB;

class DappController extends Controller
{
    
    public function index(){
        $dappSettingsDB = DB::table('dapp_settings')->whereIn('setting_key', ['sender_address', 'private_key', 'reciever_address'])->get();
       
        $dappSettings = [];

        foreach ($dappSettingsDB as $setting) {
             $dappSettings["{$setting->setting_key}"] = "{$setting->setting_value}" ;
        }
        
      
        return view('admin.dapp_settings', compact('dappSettings'));
    }
    
    public function storeWithdrawalSettings(Request $request){
            
        $validated = $request->validate([
                'sender_address' => 'required|string',
                'private_key' => 'required|string'
            ]);
        
        
        if(DB::table('dapp_settings')->where('setting_key', 'sender_address')->exists()){
            DB::table('dapp_settings')->where('setting_key', 'sender_address')->update(['setting_value' => $validated['sender_address']]);
        }else{
            DB::table('dapp_settings')->insert([
                   'setting_key' => 'sender_address',
                   'setting_value' => $validated['sender_address'],
                   'last_updated' => now()
                ]);
        }
        
        if(DB::table('dapp_settings')->where('setting_key', 'private_key')->exists()){
            DB::table('dapp_settings')->where('setting_key', 'private_key')->update(['setting_value'=> $validated['private_key']]);
        }else{
            DB::table('dapp_settings')->insert([
                'setting_key' => 'private_key',
                'setting_value' => $validated['private_key'],
                'last_updated' => now()
                ]);
        }
        
        return redirect()->back()->with('success', 'Withdrawal Settigns Updated!');
        
    }
    
    public function saveReceiverSettings(Request $request){
        
        $validated = $request->validate([
                'reciever_address' => 'required|string'
            ]);
        
        if(DB::table('dapp_settings')->where('setting_key', 'reciever_address')->exists()){
                DB::table('dapp_settings')->where('setting_key', 'reciever_address')->update(['setting_value'=> $validated['reciever_address']]);
            }else{
                DB::table('dapp_settings')->insert([
                       'setting_key' => 'reciever_address',
                       'setting_value' => $validated['reciever_address'],
                       'last_updated' => now()
                    ]);
            }
           return redirect()->back()->with('success', 'Receiver Settigns Updated!');    
        
    }
    
    
} 
