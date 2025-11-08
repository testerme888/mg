<?php

namespace App\Services\Impl;

use App\Models\User;
use App\Services\MLMService;
use App\Services\IncomeService;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

class IncomeServiceImpl implements IncomeService
{
    public function getSponserIncome($userId, $packageId){
        
        $amount = DB::table('income_history')->where('received_user', $userId)->where('type', 'direct')->where('package_id', $packageId)->sum('amount');
        
        $thirdPackageAmount = DB::table('income_history')->where('received_user', $userId)->where('type', 'direct')->where('package_id', 3)->sum('amount');
        
        
        if($packageId == 1){
            $amount += $thirdPackageAmount / 5;
        }else if($packageId == 2){
            $amount += (($thirdPackageAmount / 5) * 4);
        }
        return $amount;
    }
    
    public function getSponserIncomeWithRetopup($userId, $packageId){
        
        $amount = DB::table('income_history')->where('received_user', $userId)->where('type', 'direct')->where('package_id', $packageId)->sum('amount');
        $amountRetopupSaving = DB::table('income_history')->where('received_user', $userId)->where('type', 'direct')->where('package_id', $packageId)->sum('saving');
        
        $amount = $amount + $amountRetopupSaving;
        
        $thirdPackageAmount = DB::table('income_history')->where('received_user', $userId)->where('type', 'direct')->where('package_id', 3)->sum('amount');
        $thirdPackageRetopupSavingAmount = DB::table('income_history')->where('received_user', $userId)->where('type', 'direct')->where('package_id', 3)->sum('saving');
        
        $thirdPackageAmount += $thirdPackageRetopupSavingAmount;
        
        
        if($packageId == 1){
            $amount += $thirdPackageAmount / 5;
        }else if($packageId == 2){
            $amount += (($thirdPackageAmount / 5) * 4);
        }
        return $amount;
    }
    
    public function getSponserIncomeWithRetopupIncome($userId, $packageId){
        
        $amount = DB::table('income_history')->where('received_user', $userId)->where('type', 'direct')->where('package_id', $packageId)->sum('amount');
        $retopupAmount = DB::table('income_history')->where('received_user', $userId)->where('type', 'direct')->where('package_id', $packageId)->sum('saving');
        
        $amount += $retopupAmount;
        
        $thirdPackageAmount = DB::table('income_history')->where('received_user', $userId)->where('type', 'direct')->where('package_id', 3)->sum('amount');
        $thirdPackageRetopupAmount = DB::table('income_history')->where('received_user', $userId)->where('type', 'direct')->where('package_id', 3)->sum('saving');
        
        if($packageId == 1){
            $thirdPackageAmount += $thirdPackageRetopupAmount;
            $amount += $thirdPackageAmount / 5;
        }else if($packageId == 2){
            $thirdPackageAmount += $thirdPackageRetopupAmount;
            $amount += (($thirdPackageAmount / 5) * 4);
        }
        return $amount ;
    }
    
    public function getAutopoolIncome($userId, $packageId){
        
        $table = $packageId == 1 ? 'autopool_1' : 'autopool_2';
        
        $amount = DB::table('income_history')->where('received_user', $userId)->where('type', 'autopool')->where('package_id', $packageId)->where('credit_debit', 'credit')->where('autopool_table', $table)->sum('amount');
        
        $thirdPackageAmount = DB::table('income_history')->where('received_user', $userId)->where('type', 'autopool')->where('package_id', 3)->where('credit_debit', 'credit')->where('autopool_table', $table)->sum('amount');
        
        
        return $amount + $thirdPackageAmount;
        
    }
    
     public function getAutopoolIncomeWithRetopupAmount($userId, $packageId){
        
        $table = $packageId == 1 ? 'autopool_1' : 'autopool_2';
        
        $amount = DB::table('income_history')->where('received_user', $userId)->where('type', 'autopool')->where('credit_debit', 'credit')->where('package_id', $packageId)->where('autopool_table', $table)->sum('amount');
        $retopupAmout = DB::table('income_history')->where('received_user', $userId)->where('type', 'autopool')->where('credit_debit', 'credit')->where('package_id', $packageId)->where('autopool_table', $table)->sum('saving');
        
        $amount += $retopupAmout;
        
        $thirdPackageAmount = DB::table('income_history')->where('received_user', $userId)->where('type', 'autopool')->where('credit_debit', 'credit')->where('package_id', 3)->where('autopool_table', $table)->sum('amount');
        $thirdPackageRetopupAmount = DB::table('income_history')->where('received_user', $userId)->where('type', 'autopool')->where('credit_debit', 'credit')->where('package_id', 3)->where('autopool_table', $table)->sum('saving');
        
        $thirdPackageAmount += $thirdPackageRetopupAmount;
        
        return $amount + $thirdPackageAmount;
        
    }
    
    // public function getSponserIncomes($userId, $packageId){
    
    //     return DB::table('income_history')
    //         ->join('user', 'income_history.joined_user','=','user.id')
    //           ->join('package', 'income_history.package_id', '=', 'package.id')
    //         ->select('income_history.*','user.userid','user.name_prefix','user.name',  'package.name as package_name', 'package.cost as package_cost')
    //         ->where('received_user', $userId)
    //         ->where('type', 'direct')
    //         ->whereIn('package_id', [$packageId, 3])
    //         ->get()
    //         ->map(function ($income) use ($packageId) {
    //             if ($income->package_id == 3 && $packageId == 1) {
    //                 $income->amount = $income->amount / 5;
    //             } elseif ($income->package_id == 3  && $packageId == 2) {
    //                 $income->amount = ($income->amount / 5) * 4;
    //             }
    //             return $income;
    //         });
    // }
    
    
    
    public function getSponserIncomes($userId, $packageId, $start_date = null, $end_date = null)
{
    $query = DB::table('income_history')
        ->join('user', 'income_history.joined_user', '=', 'user.id')
        ->join('package', 'income_history.package_id', '=', 'package.id')
        ->select(
            'income_history.*',
            'user.userid',
            'user.name_prefix',
            'user.name',
            'package.name as package_name',
            'package.cost as package_cost'
        )
        ->where('income_history.received_user', $userId)
        ->where('income_history.type', 'direct')
        ->whereIn('income_history.package_id', [$packageId, 3]);

    if ($start_date) {
        $query->whereDate('income_history.date', '>=', $start_date);
    }

    if ($end_date) {
        $query->whereDate('income_history.date', '<=', $end_date);
    }


    $results = $query->orderBy('income_history.date', 'desc')->get();

    $results = $results->map(function ($income) use ($packageId) {
        if ($income->package_id == 3 && $packageId == 1) {
            $income->amount = $income->amount / 5;
        } elseif ($income->package_id == 3 && $packageId == 2) {
            $income->amount = ($income->amount / 5) * 4;
        }
        return $income;
    });

    return $results;
}

    
    public function retopupAmount($user, $package_id = 1){
      
        if($package_id == 1){
            $bySponserIncome = DB::table('income_history')->where('received_user', $user->user_id)->where('type', 'direct')
                            ->selectRaw('
                                SUM(CASE WHEN package_id = 1 THEN saving ELSE 0 END) +
                                (SUM(CASE WHEN package_id = 3 THEN saving ELSE 0 END) * 0.2) as total
                            ')
                            ->value('total') ?? 0;
            
            $byGlobalAutopool = DB::table('income_history')->where('received_user', $user->user_id)->where('autopool_table', 'autopool_1')->where('type', 'autopool')->where('credit_debit', 'credit')->selectRaw('SUM(saving) as total')->value('total') ?? 0;
            
            $byBinaryAutopool = DB::table('income_history')->where('received_user', $user->user_id)->where('type', 'matching')->where('credit_debit', 'credit')->where('income_package', 1)->selectRaw('SUM(saving) as total')->value('total') ?? 0;
            
            $byBonanza = DB::table('income_history')->where('received_user', $user->user_id)->where('type', 'bonanza')->selectRaw('SUM(saving) as total')->value('total') ?? 0;
            
            $byRetopupReferal = DB::table('income_history')->where('received_user', $user->user_id)->where('package_id', 1)->where('type', 'retopup_referal')->selectRaw('SUM(saving) as total')->value('total') ?? 0;
            
            return $bySponserIncome + $byGlobalAutopool + $byBinaryAutopool + $byRetopupReferal + $byBonanza;
        }else{
            $bySponserIncome = DB::table('income_history')->where('received_user', $user->user_id)->where('type', 'direct')
                        ->selectRaw('
                            SUM(CASE WHEN package_id = 2 THEN  saving ELSE 0 END) +
                            (SUM(CASE WHEN package_id = 3 THEN saving ELSE 0 END) * 0.8) as total
                        ')
                        ->value('total') ?? 0;
            
            $byGlobalAutopool = DB::table('income_history')->where('received_user', $user->user_id)->where('autopool_table', 'autopool_2')->where('type', 'autopool')->where('credit_debit', 'credit')->selectRaw('SUM(saving) as total')->value('total') ?? 0;
            
            $byBinaryAutopool = DB::table('income_history')->where('received_user', $user->user_id)->where('type', 'matching')->where('credit_debit', 'credit')->where('income_package', 2)->selectRaw('SUM(saving) as total')->value('total') ?? 0;
            
            $byRoyality = DB::table('income_history')->where('received_user', $user->user_id)->where('type', 'royality')->selectRaw('SUM(saving) as total')->value('total') ?? 0;
            
            $byRetopupReferal = DB::table('income_history')->where('received_user', $user->user_id)->where('package_id', 2)->where('type', 'retopup_referal')->selectRaw('SUM(saving) as total')->value('total') ?? 0;
            
            return $bySponserIncome + $byGlobalAutopool + $byBinaryAutopool + $byRoyality;
        }
        
        
    }
    
    public function totalDistributedIncomes(){
        
        $default = [
            'direct' => 0,
            'matching' => 0,
            'autopool' => 0,
            'retopup_referal' => 0,
            'bonanza' => 0,
            'royality' => 0,
            'bbf' => 0
        ];
        $incomes = DB::table('income_history')
                    ->groupBy('type')
                    ->select('type', DB::raw('SUM(amount + saving) as total'))
                    ->pluck('total', 'type')
                    ->toArray();
                    
       return array_merge($default, $incomes);
        
    }
    
     public function getTotalDistributionsPackageWise(){
        
        $totalDirectIncome_25 = $this->getTotalDirectIncome(1);
        $totalDirectIncome_100 = $this->getTotalDirectIncome(2);
        
        $totalMatchingIncome_25 = $this->getTotalMatchingIncome(1);
        $totalMatchingIncome_100 = $this->getTotalMatchingIncome(2);
        
        $totalAutopoolIncome_25 = $this->getTotalAutopoolIncome(1);
        $totalAutopoolIncome_100 = $this->getTotalAutopoolIncome(2);
        
        $totalRetopupReferal_25 = $this->getTotalRetopupReferalIncome(1);
        $totalRetopupReferal_100 = $this->getTotalRetopupReferalIncome(2);
        
        $bonanza = $this->getTotalBonanzaIncome();
        $royality = $this->getTotalRoyalityIncome();
        
        $bbf = $this->getTotalBbfIncome();
        
        return [
            'total_direct_income_25' => $totalDirectIncome_25 ?? 0,
            'total_direct_income_100' => $totalDirectIncome_100 ?? 0, 
            
            'total_matching_income_25' => $totalMatchingIncome_25 ?? 0,
            'total_matching_income_100' => $totalMatchingIncome_100 ?? 0,
            
            'total_autopool_income_25' => $totalAutopoolIncome_25 ?? 0,
            'total_autopool_income_100' => $totalAutopoolIncome_100 ?? 0,
            
            'total_retopup_referal_25' => $totalRetopupReferal_25 ?? 0,
            'total_retopup_referal_100' => $totalRetopupReferal_100 ?? 0,
            
            'bonanza' => $bonanza ?? 0, 
            'royality' => $royality ?? 0,
            'bbf' => $bbf ?? 0,
        ];
        
    }
    
    
    private function getTotalDirectIncome($packageId){
        $directAmount = DB::table('income_history')->where('type', 'direct')->where('package_id', $packageId)->sum('amount');
        $directRetopupAmount = DB::table('income_history')->where('type', 'direct')->where('package_id', $packageId)->sum('saving');
        
        $directAmount += $directRetopupAmount;
        
        $thirdPackageDirectAmount = DB::table('income_history')->where('type', 'direct')->where('package_id', 3)->sum('amount');
        $thirdPackageDirectRetopupAmount = DB::table('income_history')->where('type', 'direct')->where('package_id', 3)->sum('saving');
        
        if($packageId == 1){
            $thirdPackageDirectAmount += $thirdPackageDirectRetopupAmount;
            $directAmount += $thirdPackageDirectAmount / 5;
        }else if($packageId == 2){
            $thirdPackageDirectAmount += $thirdPackageDirectRetopupAmount;
            $directAmount += (($thirdPackageDirectAmount / 5) * 4);
        }
        return $directAmount ;
    }
    
    private function getTotalMatchingIncome($packageId){
        
        return  DB::table('income_history')
                ->where('type', 'matching')
                ->where('credit_debit', 'credit')
                ->where('income_package', $packageId)
                ->selectRaw('SUM(amount + saving) as total')
                  ->value('total');
        
    }
    
    private function getTotalAutopoolIncome($packageId){
        $table = $packageId == 1 ? 'autopool_1' : 'autopool_2';
        
        $amount = DB::table('income_history')->where('type', 'autopool')->where('package_id', $packageId)->where('credit_debit', 'credit')->where('autopool_table', $table)->sum('amount');
        $retopupAmout = DB::table('income_history')->where('type', 'autopool')->where('package_id', $packageId)->where('credit_debit', 'credit')->where('autopool_table', $table)->sum('saving');
        
        $amount += $retopupAmout;
        
        $thirdPackageAmount = DB::table('income_history')->where('type', 'autopool')->where('package_id', 3)->where('credit_debit', 'credit')->where('autopool_table', $table)->sum('amount');
        $thirdPackageRetopupAmount = DB::table('income_history')->where('type', 'autopool')->where('package_id', 3)->where('credit_debit', 'credit')->where('autopool_table', $table)->sum('saving');
        
        $thirdPackageAmount += $thirdPackageRetopupAmount;
        
        return $amount + $thirdPackageAmount;
    }
    
    private function getTotalRetopupReferalIncome($packageId){
        return  DB::table('income_history')
                ->where('type', 'retopup_referal')
                ->where('credit_debit', 'credit')
                ->where('income_package', $packageId)
                ->selectRaw('SUM(amount + saving) as total')
                ->value('total');
    }
    
    private function getTotalBonanzaIncome(){
        return DB::table('income_history')
            ->where('type', 'bonanza')
            ->selectRaw('SUM(amount + saving) as total')
            ->value('total'); 
    }
    
    private function getTotalRoyalityIncome(){
        return DB::table('income_history')
               ->where('type', 'royality')
               ->where('credit_debit', 'credit')
               ->sum('amount');
    }
    
    private function getTotalBbfIncome(){
         return DB::table('income_history')
               ->where('type', 'bbf')
               ->where('credit_debit', 'credit')
               ->sum('amount');
    }
    
    
}
