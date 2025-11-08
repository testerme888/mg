<?php

namespace App\Services\Impl;

use App\Models\User;
use App\Services\MLMService;
use App\Services\PowerService;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

class PowerServiceImpl implements PowerService
{
   protected MLMService $mlmService;
   public function __construct(MLMService $mlmService){
       $this->mlmService = $mlmService;
   }    
  
  public function addPower($userid, $position, $package, $powerBusiness, $addedBy = null){
      
        if(!$addedBy){
            $addedBy = Auth::id();
        }
      
        DB::table('add_power')->insert([
            'user_id' => $userid,
            'package_id' => $package,
            'business' => $powerBusiness,
            'position' => $position,
            'added_by' => $addedBy
        ]);
  }
  
    public function addStreamPower($userId, $position, $package, $powerBusiness, $streamId){
      
        if(!($position == 'left' || $position == 'right')){
            return;
        }
        $column = $position == 'left' ? 'left_user' :  'right_user';
        
        $extreamUsers = $this->mlmService->getExtremeUser($userId, $position);
        $powers = [];
       
        $extreamUsers[]=$userId;
       
        foreach($extreamUsers as $user){
            $powers[] = [
                'user_id' => $user,
                'package_id' => $package,
                'business' => $powerBusiness,
                'position' => $position,
                'added_by' => $userId,
                'stream_power_id' => $streamId
            ];
        }
      
      DB::table('add_power')->insert($powers);
    }
  
  public function addPowerAtActivation($userId, $packageId){
      
    if($packageId == 3){
       $this->addPowerAtActivation($userId, 1);
       $this->addPowerAtActivation($userId, 2);
       return; 
    }
      
    $upline = $this->mlmService->starUplineWithPosition($userId);
    
    $uplineIds = array_keys($upline);
    
    $streamPowers =  DB::table('add_stream_power')
                    ->whereIn('user_id', $uplineIds)
                    ->where('status', 'active')
                    ->where('package_id', $packageId)
                    ->get();
    
    $powers = [];
    foreach($streamPowers as $streamPower){
      
        if(strtolower($streamPower->position) == strtolower($upline[$streamPower->user_id])){
            $powers[] = [
                'user_id' => $userId,
                'package_id' => $packageId,
                'business' => $streamPower->business,
                'position' => $streamPower->position,
                'added_by' => $streamPower->user_id
            ];
        }
    }
    
    if(count($powers) > 0){
        DB::table('add_power')->insert($powers);
    }
      
  }
  
    
}
