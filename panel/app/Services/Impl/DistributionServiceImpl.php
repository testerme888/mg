<?php

namespace App\Services\Impl;

use App\Models\User;
use App\Services\DistributionService;
use App\Services\MLMService;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DistributionServiceImpl implements DistributionService
{
    private MLMService $mlmService;
   
    public function __construct(MLMService $mlmService){
        $this->mlmService = $mlmService;
       
    }

    /* -----------------------------------------------------------------------
    - START - Instant Matching Distribution
    -------------------------------------------------------------------------- */


  
    
    public function distributeActivationIncomes($userPackageId)
    {
        $userPackage = DB::table('user_package')->where('id', $userPackageId)->first();
        if (!$userPackage) return;
    
        $user_id = $userPackage->user_id;
        $user = DB::table('user')->where('id', $user_id)->first();
        $refferal = DB::table('user')->where('userid', $user->referal)->first();
    
        $package_id = $userPackage->package_id;
        $upline = $this->getUplineUsers($userPackage->user_id);
       
        $type = 'team_matching';
        $carry_table = "carry_forward";
        $level = 1;
    
        foreach ($upline as $position) {
            // ✅ Get previous carry
            $lastCarryForward = DB::table($carry_table)
                ->where('user_id', $position->id)
                ->where("type", $type)
                ->orderBy('id', 'DESC')
                ->first();
                
             $star_user=DB::table('star_user')->where('userid', $position->id)->first();
             $leftuserAmount=DB::table('user_package')->where('user_id', $star_user->left_user)->orderBy('id', 'desc')->where('status', 'approved')->value('amount');
             $rightuserAmount=DB::table('user_package')->where('user_id', $star_user->right_user)->orderBy('id', 'desc')->where('status', 'approved')->value('amount');
                
            $total_left_carry = $total_right_carry = 0;
            if ($lastCarryForward) {
                $total_right_carry = $lastCarryForward->right_carry;
                $total_left_carry = $lastCarryForward->left_carry;
            }
            
            // ✅ Determine new business
            $newleftbusiness = $newrightbusiness = $investmentamount =0;
             if ($position->position === 'left') {
                   $newleftbusiness = 50;
                } else {
                     $newrightbusiness = 50;
                }
    
                 $totalAmount= $leftuserAmount+$rightuserAmount;
            if($leftuserAmount ==$rightuserAmount){
                if($leftuserAmount==60){
                $investmentamount = 100;
                }else{
                $investmentamount = $leftuserAmount+50;
                }
            }
            
            
            // ✅ Calculate new total business
            $left_business = $total_left_carry + $newleftbusiness;
            $right_business = $total_right_carry + $newrightbusiness;
    
            // ✅ Count downlines
            $leftCount = $this->getDownlineCount($position->id, 'left');
            $rightCount = $this->getDownlineCount($position->id, 'right');
    
            // ✅ Binary level logic
            $expectedUsers = pow(2, $level);
            $expectedEachSide = $expectedUsers / 2;
    
            // Default carry values
            $left_carry = $left_business;
            $right_carry = $right_business;
            
           
    
            // ✅ Check if binary is complete AND both sides equal in business
            if (
                $leftCount >= $expectedEachSide &&
                $rightCount >= $expectedEachSide &&
                $left_business == $right_business
            ) {
                $common_business = $left_business; // since both equal
    
                // ✅ Reset carries after match
                $left_carry = 0;
                $right_carry = 0;
    
                $credit_debit = 'lapse';
                $message = "User is inactive.";
                $total_income = 0;
    
                if (DB::table('user_package')->where('user_id', $position->id)->where('status', 'approved')->exists()) {
                    $credit_debit = 'credit';
                    $message = "Amount credited successfully.";
                    $total_income = $common_business * 2;
                }
    
                // ✅ Insert into matching_history
                $matching_data = [
                    'type' => $type,
                    'user_id' => $position->id,
                    'amount' => $total_income,
                    'date' => date("Y-m-d"),
                    'left_business' => $left_business,
                    'right_business' => $right_business,
                    'created_at' => now(),
                ];
                $matchingID = DB::table('matching_history')->insertGetId($matching_data);
    
                // ✅ Income Distribution
                if ($common_business == 50) {
                    $insert_package = [
                        'amount' => $total_income,
                        'user_id' => $position->id,
                        'package_id' => $userPackage->package_id,
                        'status' => 'approved',
                        'matching_status' => 'pending',
                        'payment_type' => 'activation_wallet',
                        'activated_by' => $position->id,
                        'activated_date' => now(),
                    ];
                    DB::table('user_package')->insert($insert_package);
                } else {
                   if ($totalAmount <= 250) {
                        $registration = 10;
                    } elseif ($totalAmount <= 500) {
                        $registration = 20;
                    } elseif ($totalAmount <= 1000) {
                        $registration = 30;
                    } elseif ($totalAmount <= 1500) {
                        $registration = 40;
                    } elseif ($totalAmount <= 2000) {
                        $registration = 50;
                    }
                    $investamount = $investmentamount;
                    $withdralincome = $totalAmount - ($investamount + $registration);
    
                    $insert_package = [
                        'amount' => $investamount,
                        'user_id' => $position->id,
                        'package_id' => $userPackage->package_id,
                        'status' => 'approved',
                        'matching_status' => 'pending',
                        'payment_type' => 'activation_wallet',
                        'activated_by' => $position->id,
                        'activated_date' => now(),
                    ];
                    DB::table('user_package')->insert($insert_package);
    
                    if ($withdralincome > 0) {
                        $insert_data = [
                            'type' => $type,
                            'level_no' => $level,
                            'joined_user' => $position->id,
                            'received_user' => $position->id,
                            'amount' => $withdralincome,
                            'credit_debit' => $credit_debit,
                            'discription' => $message,
                            'user_package_id' => $userPackageId,
                           
                        ];
                        $insertedId = DB::table('income_history')->insertGetId($insert_data);
    
                        DB::table('income_history')
                            ->where('id', $insertedId)
                            ->update([
                                'income_self_id' => $insertedId,
                                'matching_history_id' => $matchingID,
                            ]);
    
                        DB::table('user')->where('id', $position->id)->increment('withdrawl_wallet', $withdralincome);
                    }
                }
            }
    
            // ✅ Carry Forward Logic
            if ($lastCarryForward) {
                $total_left_business = $lastCarryForward->left_business + $newleftbusiness;
                $total_right_business = $lastCarryForward->right_business + $newrightbusiness;
    
                DB::table($carry_table)
                    ->where('id', $lastCarryForward->id)
                    ->update([
                        'left_carry' => $left_carry,
                        'right_carry' => $right_carry,
                        'left_business' => $total_left_business,
                        'right_business' => $total_right_business,
                        'updated_at' => now(),
                    ]);
            } else {
                DB::table($carry_table)->insert([
                    'type' => $type,
                    'package_id' => $userPackage->package_id,
                    'user_id' => $position->id,
                    'left_carry' => $left_carry,
                    'right_carry' => $right_carry,
                    'left_business' => $newleftbusiness,
                    'right_business' => $newrightbusiness,
                    'created_at' => now(),
                ]);
            }
    
            $level++;
        }
    }
    
    
  
    
    

    
    /**
     * ✅ Recursive Downline Counter (based on star_user table)
     */
    public function getDownlineCount($userId, $side)
    {
        if (!in_array($side, ['left', 'right'])) {
            throw new \InvalidArgumentException("Side must be 'left' or 'right'.");
        }
    
        $sideColumn = $side === 'left' ? 'left_user' : 'right_user';
    
        $result = DB::selectOne("
            WITH RECURSIVE downline AS (
                SELECT $sideColumn AS id
                FROM star_user
                WHERE userid = ? AND $sideColumn IS NOT NULL
    
                UNION ALL
    
                SELECT su.left_user AS id
                FROM star_user su
                INNER JOIN downline d ON su.userid = d.id
                WHERE su.left_user IS NOT NULL
    
                UNION ALL
    
                SELECT su.right_user AS id
                FROM star_user su
                INNER JOIN downline d ON su.userid = d.id
                WHERE su.right_user IS NOT NULL
            )
            SELECT COUNT(u.id) AS cnt
            FROM downline d
            INNER JOIN user u ON u.id = d.id
            INNER JOIN user_package up ON up.user_id = u.id
            WHERE up.status = 'approved'
        ", [$userId]);
    
        return $result ? (int)$result->cnt : 0;
    }
    
    // upline star_suer active 
  public function getUplineUsers($userId)
{
    $result = DB::select("
        WITH RECURSIVE upline AS (
            SELECT 
                su.userid,
                su.left_user,
                su.right_user,
                CASE 
                    WHEN su.left_user = ? THEN 'left'
                    WHEN su.right_user = ? THEN 'right'
                    ELSE NULL
                END AS position,
                1 AS level
            FROM star_user su
            WHERE su.left_user = ? OR su.right_user = ?

            UNION ALL

            SELECT 
                su.userid,
                su.left_user,
                su.right_user,
                CASE 
                    WHEN su.left_user = upline.userid THEN 'left'
                    WHEN su.right_user = upline.userid THEN 'right'
                    ELSE NULL
                END AS position,
                upline.level + 1
            FROM star_user su
            JOIN upline 
                ON su.left_user = upline.userid 
                OR su.right_user = upline.userid
        )
        SELECT 
            upline.userid AS id, 
            u.userid AS userid,
            u.name AS full_name,
            upline.position AS position,
            upline.level AS level
        FROM upline
        INNER JOIN user u ON upline.userid = u.id
        ORDER BY upline.level ASC
    ", [$userId, $userId, $userId, $userId]);

    $uplineUsers = collect($result);

    // // 🧩 Optional: Debug output
    // echo "<pre>=== UPLINE TRACE for User ID {$userId} ===\n";
    // foreach ($uplineUsers as $row) {
    //     echo sprintf(
    //         "Level %d | UserID: %s | Name: %s | Position: %s\n",
    //         $row->level,
    //         $row->userid ?? 'N/A',
    //         $row->full_name ?? 'N/A',
    //         ucfirst($row->position ?? '-')
    //     );
    // }
    // echo "==========================================\n</pre>";

    return $uplineUsers;
}

// upline star_suer active  
public function getactiveUplineUsers($userId)
{
    $result = DB::select("
        WITH RECURSIVE upline AS (
            SELECT 
                su.userid,
                su.left_user,
                su.right_user,
                CASE 
                    WHEN su.left_user = ? THEN 'left'
                    WHEN su.right_user = ? THEN 'right'
                    ELSE NULL
                END AS position,
                1 AS level
            FROM star_user su
            WHERE su.left_user = ? OR su.right_user = ?

            UNION ALL

            SELECT 
                su.userid,
                su.left_user,
                su.right_user,
                CASE 
                    WHEN su.left_user = upline.userid THEN 'left'
                    WHEN su.right_user = upline.userid THEN 'right'
                    ELSE NULL
                END AS position,
                upline.level + 1
            FROM star_user su
            JOIN upline 
                ON su.left_user = upline.userid 
                OR su.right_user = upline.userid
        )
        SELECT 
            upline.userid AS id, 
            u.userid AS userid,
            u.name AS full_name,
            upline.position AS position,
            upline.level AS level,
            MAX(up.amount) AS amount
        FROM upline
        INNER JOIN user u ON upline.userid = u.id
        LEFT JOIN user_package up 
            ON up.user_id = u.id AND up.status = 'approved'
        GROUP BY 
            upline.userid, u.userid, u.name, upline.position, upline.level
        ORDER BY upline.level ASC
    ", [$userId, $userId, $userId, $userId]);

    $uplineUsers = collect($result);

    // 🧩 Optional: Debug output (print once per user)
    echo "<pre>=== UPLINE TRACE for User ID {$userId} ===\n";
    foreach ($uplineUsers as $row) {
        echo sprintf(
            "Level %d | UserID: %s | Name: %s | Position: %s | Amount: %s\n",
            $row->level,
            $row->userid ?? 'N/A',
            $row->full_name ?? 'N/A',
            ucfirst($row->position ?? '-'),
            $row->amount ?? 0
        );
    }
    echo "==========================================\n</pre>";

    return $uplineUsers;
}





    /* -----------------------------------------------------------------------
    - END - Instant Matching Distribution
    -------------------------------------------------------------------------- */
    
    
    /* -----------------------------------------------------------------------
    - BEGIN - Monthly Matching Distribution
    -------------------------------------------------------------------------- */
    
    public function monthly_income_release() {
        $current_date = date("Y-m-d");
        $previous_date = date("Y-m-d", strtotime("-1 month", strtotime($current_date)));
        $matching_history = DB::table("matching_history")->where("date",$previous_date)->where('paid_status', false)->get();
        $firstDayOfMonth = Carbon::now()->startOfMonth();
        foreach ($matching_history as $ih){
            
            $currentMonthIncome = DB::table('income_history')
                ->where('received_user', $ih->user_id)
                ->where('date', '>=', $firstDayOfMonth)
                ->sum('amount');
            
            $credit_debit = "credit";
            $amount = $ih->amount;
            $lapse_amount = 0;
            $message = "Successfully Credited";
            
            $remainingLimit = 4000 - $currentMonthIncome;
            
            if ($remainingLimit <= 0) {
                $credit_debit = "lapse";
                $amount = 0;
                $lapse_amount = $ih->amount;
                $message = "Your Income Has Already Crossed ₹4000 This Month.";
            } elseif ($ih->amount > $remainingLimit) {
                $credit_debit = "credit";
                $amount = $remainingLimit;
                $lapse_amount = $ih->amount - $remainingLimit;
                $message = "₹{$amount} Credited, ₹{$lapse_amount} Lapsed Due To ₹4000 Monthly Limit.";
            } else {
                $credit_debit = "credit";
                $amount = $ih->amount;
                $lapse_amount = 0;
                $message = "Successfully Credited ₹{$amount}.";
            }
            
            DB::table('income_history')->insert([
                "type" => $ih->type,
                "amount" => $amount,
                "laps_amount" => $lapse_amount,
                "received_user" => $ih->user_id,
                "joined_user" => $ih->user_id,
                "credit_debit" => $credit_debit,
                "discription" => $message,
                "matching_history_id" => $ih->id,
            
            ]);

      
            if ($ih->type == "direct_matching") {
                DB::table('user')->where('id',  $ih->user_id)->increment('withdrawl_wallet', $ih->amount);
            } elseif ($ih->type == "team_matching") {
                  DB::table('user')->where('id',  $ih->user_id)->increment('current_team_wallet',  $ih->amount);
        
                $this->handleTeamMatchingBonus($ih->user_id);
            }

                    
            $totalIncomeRecived=DB::table("income_history")->where("income_self_id",$ih->id)->count();
            if(($totalIncomeRecived)>=60){
                DB::table('matching_history')->where('id',$ih->id)->update([
                    'paid_status'=> true
                ]);
            }   
        }
    }
    
    /* -----------------------------------------------------------------------
    - END - Monthly Matching Distribution
    -------------------------------------------------------------------------- */
    
    public function addMatchingJobToQueue($userPackageId){
        dispatch(new \App\Jobs\MatchingDistributionProcess($userPackageId));
    }
    
    /* -----------------------------------------------------------------------
    - Wallet - Only Team Matching
    -------------------------------------------------------------------------- */
    public function handleTeamMatchingBonus($userId){
        
       
        $user = DB::table('user')->where('id', $userId)->first();
        $currentTeamWallet = $user->current_team_wallet;
        $totalTeamWallet = $user->incentive_wallet;
    
        $maxTeamWallet = 20;
        $teamWalletInserts = [];
        $times = floor($currentTeamWallet / $maxTeamWallet); 
    
        if ($times > 0) {
            for ($i = 0; $i < $times; $i++) {
                $teamWalletInserts[] = [
                    'user_id' => $userId,
                    'amount' => $maxTeamWallet,
                    'current_team_wallet' => $currentTeamWallet,
                    'incentive_wallet' => $totalTeamWallet,
                    'created_at' => now(),
                    'updated_at' => now()
                ];
            }
                DB::table('team_wallet')->insert($teamWalletInserts);

    // Optionally, update group_id for each inserted row
    foreach ($teamWalletInserts as $inserted) {
        DB::table('team_wallet')->where('user_id', $inserted['user_id'])->update(['group_id' => $inserted['user_id']]);
    }
            
                // $teamWalletId = DB::table('team_wallet')->insertGetId($teamWalletInserts);
                // DB::table('team_wallet')->where('id', $teamWalletId)->update(['group_id' => $teamWalletId]);
                
                
                DB::table('user')
                    ->where('id', $userId)
                    ->decrement('current_team_wallet', $maxTeamWallet * $times);
                DB::table('user')
                    ->where('id', $userId)
                    ->increment('incentive_wallet', $maxTeamWallet * $times);
            
        }
    }

    
}
