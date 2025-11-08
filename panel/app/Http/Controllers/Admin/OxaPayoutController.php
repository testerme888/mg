<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\IncomeHistory;
use Auth;

class OxaPayoutController extends Controller
{
    
    public function sendTransaction($to , $amount){
        
     
        $curl = curl_init();
        
        $amount =  floor($amount);
    
        $url = 'https://api.oxapay.com/api/send';
            
            $data = array(
              'key' => 'G9PQQX-M5PYPC-YEO2JH-BRJEIT',
              'address' => trim($to),
              'amount' => (float) $amount,
              'currency' => 'USDT',
              'network' => 'BNB',
              'callbackUrl' => 'https://panel.madeline.cloud/callback'
            );
            
            $options = array(
                'http' => array(
                    'header' => 'Content-Type: application/json',
                    'method'  => 'POST',
                    'content' => json_encode($data),
                ),
            );
            
            $context  = stream_context_create($options);
            $response = file_get_contents($url, false, $context);
            
       
        
        if ($response !== false) {
            
            $userid = DB::table('user')->where('tron_address', $to)->pluck('id')->first();
                
                DB::table('crypto_transaction')->insert([
                    'user_id' => $userid,
                    'metadata' => json_encode($response),
                    'withdrawal_id' => 0,
                    'status' => "starting"
                ]);
            
            $decodedResponse = json_decode($response, true);
            if (json_last_error() === JSON_ERROR_NONE 
                && isset($decodedResponse['result']) 
                && $decodedResponse['result'] == 100) {
                return $decodedResponse['trackId'];
            }
        }
        
        return null;
        
    }

    
    
 
}
