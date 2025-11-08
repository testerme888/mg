<?php
namespace App\Services;

use App\Models\User;

interface IncomeService
{
  public function getSponserIncome($userId, $packageId);
   
  public function getSponserIncomeWithRetopupIncome($userId, $packageId);
  
  public function getAutopoolIncomeWithRetopupAmount($userId, $packageId); 
  
  public function totalDistributedIncomes();
  
}
