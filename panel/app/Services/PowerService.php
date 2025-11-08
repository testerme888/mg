<?php
namespace App\Services;

use App\Models\User;

interface PowerService
{
  public function addPower($userid, $position, $package, $powerBusiness, $addedBy = null);
  
  public function addStreamPower($userId, $position, $package, $powerBusiness, $streamId);
  
  public function addPowerAtActivation($userId, $packageId);
  
}
