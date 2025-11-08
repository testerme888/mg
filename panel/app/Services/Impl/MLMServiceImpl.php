<?php

namespace App\Services\Impl;

use App\Models\User;
use App\Services\MLMService;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

class MLMServiceImpl implements MLMService
{
    private $allDownlineUser = array();
    private $allActiveDownlineUser = array();
    private $straightUpline = array();
    protected $allAutopoolUsers = [];
    private $levelStarDownline = [];


    public  function getParentUser($id): User
    {
        $user = DB::table('user')->where('id', $id)->first();
        $parent = DB::table('user')->where('id', $user->referal)->first();
        return $parent;
    }

    public function getUplineUsers($id): array
        {
            $uplineUsers = [];
            
            $user = DB::table('user')->where('id', $id)->where('role', 'user')->first();
        
            if (!$user) {
                return $uplineUsers;
            }
        
            $parentId = $user->referal;
          
            while (!empty($parentId)) {
                $parent = DB::table('user')->where('userid', $parentId)->first();
               
                if ($parent) {
                    array_push($uplineUsers, $parent);
                    $parentId = $parent->referal;
                    
                } else {
                    break;
                }
                
               
            }
        
            return $uplineUsers;
        }


    public  function getDownlineUsers($id): array
    {
        $user = DB::table('user')->where('id', $id)->first();
        $this->allDownlineUser = [];
        $this->downlineTraverser($user->id);
        return $this->allDownlineUser;
    }

    public  function downlineTraverser($id){
        $user = DB::table('user')->where('id', $id)->first();
        
        $children = DB::table('user')->where('referal', $user->userid)->get();

        foreach($children as $child){
            array_push($this->allDownlineUser, $child);
            $this->downlineTraverser($child->id);
        }
        return;
    }
    
    public  function getDownlineTree($id): array
    {
        $user = DB::table('user')->where('id', $id)->first();
        $downlineTree = [];

        $children = User::where('referal', $user->userid)->get();

        foreach ($children as $child) {
            $downlineTree[] = [
                'user' => $child->toArray(),
                'downline' => $this->getDownlineTree($child)
            ];
        }

        return $downlineTree;
    }


    public  function getDirectUsers($id): array
    {
        $user = DB::table('user')->where('id', $id)->first();
        $children = DB::table('user')->where('referal', $user->userid)->get();
        return $children->toArray();
    }


    public  function getDownlineLevel($parentId, $childId){
        if(!$parentId || !$childId){
            return -1;
        }
        $user = DB::table('user')->where('id', $childId)->first();
        $parent = DB::table('user')->where('userid', $user->referal)->first();
        $level = 1;
        while($parent->id != $parentId || !$parent){
            $parent = DB::table('user')->where('userid', $parent->referal)->first();
            $level++;
        }
        if(!$parent){
            return -1;
        }
        return $level;
    }
    
     public function isActive($id){
         
         $count = DB::table('user_package')->where('user_id', $id)->where('status', 'approved')->orderBy('id', 'desc')->count();
         
         if($count > 0){
             return true;
         }
         return false;
     }
    
    function getLeftAndRightUsersCount(int $userId): array
    {
        $query = "
            WITH RECURSIVE left_tree(userid) AS (
                SELECT s.left_user
                FROM star_user s
                WHERE s.userid = ? AND s.left_user != 0
    
                UNION ALL
    
                SELECT s.left_user
                FROM star_user s
                JOIN left_tree lt ON s.userid = lt.userid
                WHERE s.left_user != 0
    
                UNION ALL
    
                SELECT s.right_user
                FROM star_user s
                JOIN left_tree lt ON s.userid = lt.userid
                WHERE s.right_user != 0
            ),
            right_tree(userid) AS (
                SELECT s.right_user
                FROM star_user s
                WHERE s.userid = ? AND s.right_user != 0
    
                UNION ALL
    
                SELECT s.left_user
                FROM star_user s
                JOIN right_tree rt ON s.userid = rt.userid
                WHERE s.left_user != 0
    
                UNION ALL
    
                SELECT s.right_user
                FROM star_user s
                JOIN right_tree rt ON s.userid = rt.userid
                WHERE s.right_user != 0
            )
            SELECT 
                (SELECT COUNT(DISTINCT userid) FROM left_tree) AS total_left_users,
                (SELECT COUNT(DISTINCT userid) FROM right_tree) AS total_right_users
        ";
    
        $result = DB::select($query, [$userId, $userId]);
    
        return [
            'left' => (int) ($result[0]->total_left_users ?? 0),
            'right' => (int) ($result[0]->total_right_users ?? 0),
        ];
    } 
    
    function getLeftAndRightActiveUsersCount(int $userId): array
    {
        $query = "
            WITH RECURSIVE left_tree(userid) AS (
                SELECT s.left_user
                FROM star_user s
                WHERE s.userid = ? AND s.left_user != 0
    
                UNION ALL
    
                SELECT s.left_user
                FROM star_user s
                JOIN left_tree lt ON s.userid = lt.userid
                WHERE s.left_user != 0
    
                UNION ALL
    
                SELECT s.right_user
                FROM star_user s
                JOIN left_tree lt ON s.userid = lt.userid
                WHERE s.right_user != 0
            ),
            right_tree(userid) AS (
                SELECT s.right_user
                FROM star_user s
                WHERE s.userid = ? AND s.right_user != 0
    
                UNION ALL
    
                SELECT s.left_user
                FROM star_user s
                JOIN right_tree rt ON s.userid = rt.userid
                WHERE s.left_user != 0
    
                UNION ALL
    
                SELECT s.right_user
                FROM star_user s
                JOIN right_tree rt ON s.userid = rt.userid
                WHERE s.right_user != 0
            )
            SELECT 
                (SELECT COUNT(DISTINCT userid) FROM left_tree 
                INNER JOIN  user_package ON left_tree.userid = user_package.user_id  WHERE status = 'approved') AS total_left_users,
                (SELECT COUNT(DISTINCT userid) FROM right_tree INNER JOIN  user_package ON right_tree.userid = user_package.user_id WHERE status = 'approved') AS total_right_users
                  
        ";
    
        $result = DB::select($query, [$userId, $userId]);
    
        return [
            'left_active' => (int) ($result[0]->total_left_users ?? 0),
            'right_active' => (int) ($result[0]->total_right_users ?? 0),
        ];
    } 
    
    // public function getLeftAndRightDirectUsersCount(int $userId): array{
    //     $query = "
    //         SELECT 
    //             (SELECT COUNT(DISTINCT u.id)
    //              FROM star_user s
    //              JOIN user_package up ON s.left_user = up.user_id
    //              JOIN user u ON u.id = up.user_id
    //              WHERE s.userid = ? AND up.status = 'approved' AND s.left_user != 0
    //             ) AS direct_left_users,
    
    //             (SELECT COUNT(DISTINCT u.id)
    //              FROM star_user s
    //              JOIN user_package up ON s.right_user = up.user_id
    //              JOIN user u ON u.id = up.user_id
    //              WHERE s.userid = ? AND up.status = 'approved' AND s.right_user != 0
    //             ) AS direct_right_users
    //     ";
    
    //     $result = DB::select($query, [$userId, $userId]);
    
    //     return [
    //         'left_direct'  => (int) ($result[0]->direct_left_users ?? 0),
    //         'right_direct' => (int) ($result[0]->direct_right_users ?? 0),
    //     ];
    // }
    public function getLeftAndRightDirectUsersCount(int $userId): array{
        $user = DB::table('user')->where('id', $userId)->value('userid');
        $query = "
            SELECT 
                SUM(CASE WHEN u.position = 'left' THEN 1 ELSE 0 END)  AS direct_left_users,
                SUM(CASE WHEN u.position = 'right' THEN 1 ELSE 0 END) AS direct_right_users
            FROM user u
            JOIN user_package up ON u.id = up.user_id
            WHERE up.status = 'approved'
              AND u.referal = ?
        ";
        $result = DB::select($query, [$user]);
        return [
            'left_direct'  => (int) ($result[0]->direct_left_users ?? 0),
            'right_direct' => (int) ($result[0]->direct_right_users ?? 0),
        ];
    }
    




     public function getActiveDownlineUsers($id){
        $user = DB::table('user')->where('id', $id)->first();
        $this->allActiveDownlineUser = [];
        $this->activeDownlineTraverser($user->id);
        return $this->allActiveDownlineUser;
     }
     
     public function activeDownlineTraverser($id){
        
        $user = DB::table('user')->where('id', $id)->first();
        
        $children = DB::table('user')->where('referal', $user->userid)->get();

        foreach($children as $child){
            
            if($this->isActive($child->id)){
                array_push($this->allActiveDownlineUser, $child);
            }
            $this->activeDownlineTraverser($child->id);
        }
        
     }
     
     
     public function allActiveUsers(){
         
         $users = DB::table('user')->join('user_package', 'user.id', '=', 'user_package.user_id')->select('user.*')->where('user_package.status', 'approved')->get();
         return $users;
         
     }
     public function getActiveDirectUsers($id){
        $user = DB::table('user')->where('id', $id)->first();
        $children = DB::table('user')->where('referal', $user->userid)->get();
        
        $activeDirects = array();
        
        foreach($children as $child){
            if($this->isActive($child->id)){
                array_push($activeDirects, $child);
            }
        }
        
        return $activeDirects;
    }
     
     
    public function numberOfRankAchievers($id, $rank_award_id, $include_self = false){
        
        $downlineUsers = $this->getActiveDownlineUsers($id);
        
        $numOfRankAchievers = 0;
        if($include_self){
            if(DB::table('rank_achivers')->where('userid', $id)->where('rank_award_id', $rank_award_id)->first()){
                $numOfRankAchievers += 1;
            }
        }
        
        foreach($downlineUsers as $user){
            $award = DB::table('rank_achivers')->where('userid', $user->id)->where('rank_award_id', $rank_award_id)->first();
            if($award){
               $numOfRankAchievers += 1;
            }
        }
       return $numOfRankAchievers;
    }
     
     
    public function starUplineWithPosition($uid){
       
        $result = DB::select("
            WITH RECURSIVE star_upline AS (
                SELECT 
                    su.userid,
                    su.left_user,
                    su.right_user,
                    CASE 
                        WHEN su.left_user = ? THEN 'left'
                        WHEN su.right_user = ? THEN 'right'
                        ELSE NULL
                    END AS position
                FROM star_user su
                WHERE su.left_user = ? OR su.right_user = ?
                
                UNION ALL
        
                SELECT 
                    su.userid,
                    su.left_user,
                    su.right_user,
                    CASE 
                        WHEN su.left_user = star_upline.userid THEN 'left'
                        WHEN su.right_user = star_upline.userid THEN 'right'
                        ELSE NULL
                    END AS position
                FROM star_user su
                JOIN star_upline ON su.left_user = star_upline.userid OR su.right_user = star_upline.userid
            )
            SELECT userid, position FROM star_upline;
        ", [$uid, $uid, $uid, $uid]);
        
        $starUpline = collect($result)->pluck('position', 'userid')->toArray();

        return $starUpline;
    }
    
    public function autopoolUpline($table, $id)
    {
        if (!in_array($table, ["autopool_1", "autopool_2"])) {
            return [];
        }
    
        $result = DB::select("
            WITH RECURSIVE autopool_upline AS (
                SELECT 
                    su.id,
                    su.user_id,
                    su.left_user,
                    su.right_user,
                    su.is_rebirth,
                    su.package_id
                FROM $table su
                WHERE su.left_user = ? OR su.right_user = ?
    
                UNION ALL
    
                SELECT 
                    su.id,
                    su.user_id,
                    su.left_user,
                    su.right_user,
                    su.is_rebirth,
                    su.package_id
                FROM $table su
                JOIN autopool_upline au ON su.left_user = au.id OR su.right_user = au.id
            )
            SELECT id, user_id, is_rebirth, package_id FROM autopool_upline LIMIT 25;
        ", [$id, $id]);
    
    return collect($result)->map(function($row, $index) {
        return [
            'id' => $row->id,
            'user_id' => $row->user_id,
            'package_id' => $row->package_id,
            'level' => $index + 1,
            'is_rebirth' => $row->is_rebirth,
            
        ];
    })->toArray();

    }

    public function royalityContendersCount(){
        $countLatestRankUsers = DB::table('rank_achivers as ra1')
            ->join(DB::raw('(
                SELECT user_id, MAX(id) as latest_id
                FROM rank_achivers
                GROUP BY user_id
            ) as ra2'), 'ra1.id', '=', 'ra2.latest_id')
            ->join('rank_table as rt', 'ra1.rank_id', '=', 'rt.id')
            ->leftJoin(DB::raw('(
                SELECT received_user, SUM(amount) as total_matching
                FROM income_history
                WHERE type = "matching" AND credit_debit = "credit"
                GROUP BY received_user
            ) as ih'), 'ra1.user_id', '=', 'ih.received_user')
            ->whereRaw('ih.total_matching >= rt.matching')
            ->select('ra1.rank_id', DB::raw('COUNT(ra1.rank_id) as users_count'))
            ->groupBy('ra1.rank_id')
            ->pluck('users_count', 'ra1.rank_id')
            ->toArray();

        $allRankIds = DB::table('rank_table')->pluck('id')->toArray();
        foreach ($allRankIds as $rankId) {
            if (!isset($countLatestRankUsers[$rankId])) {
                $countLatestRankUsers[$rankId] = 0;
            }
        }
        return $countLatestRankUsers;
    }
    
     public function getAutopoolDownline($autopool_id, $table = "autopool_1", $maxLevel = 10)
   {
        $user = DB::table($table)
            ->join('user', $table.'.user_id', '=', 'user.id')
            ->where($table.'.id', $autopool_id)
            ->select($table.'.*', 'user.userid', 'user.image', 'user.first_name','user.name_prefix', 'user.name','user.last_name')
            ->first();
        $this->allAutopoolUsers = [];
    
        if (!$user) {
            return $this->allAutopoolUsers;
        }
    
        $queue = [[$user, 1]];
    
        while (!empty($queue)) {
            [$currentUser, $level] = array_shift($queue);
    
            if ($level > $maxLevel) {
                continue;
            }
    
            $this->allAutopoolUsers[$level - 1][] = $currentUser;
    
            if ($currentUser) {
                $left = DB::table($table)
                    ->join('user', $table.'.user_id', '=', 'user.id')
                    ->where($table.'.id', $currentUser->left_user)
                    ->select($table.'.*', 'user.userid', 'user.image', 'user.first_name', 'user.name_prefix','user.name','user.last_name')
                    ->first();
    
                $right = DB::table($table)
                    ->join('user', $table.'.user_id', '=', 'user.id')
                    ->where($table.'.id', $currentUser->right_user)
                    ->select($table.'.*', 'user.userid', 'user.image', 'user.first_name', 'user.name_prefix','user.name','user.last_name')
                    ->first();
    
                $queue[] = [$left, $level + 1];
                $queue[] = [$right, $level + 1];
            } else {
                $queue[] = [null, $level + 1];
                $queue[] = [null, $level + 1];
            }
        }
    
        return $this->allAutopoolUsers;
    }
    
    public function getAutopoolLeftRightCount($autopool_id , $table = 'autopool_1'){
        $user = DB::table('autopool_1')->where('id', $autopool_id)->first();

        $leftCount = $rightCount = $leftDummy = $rightDummy = 0;
        
        if ($user) {
            $leftSQL = "
                WITH RECURSIVE left_tree AS (
                    SELECT * FROM autopool_1 WHERE id = ?
                    UNION ALL
                    SELECT a.* FROM autopool_1 a
                    INNER JOIN left_tree lt ON a.id = lt.left_user OR a.id = lt.right_user
                )
                SELECT 
                    COUNT(*) AS total,
                    SUM(CASE WHEN is_rebirth = TRUE THEN 1 ELSE 0 END) AS dummy_total
                FROM left_tree
            ";
        
            $rightSQL = "
                WITH RECURSIVE right_tree AS (
                    SELECT * FROM autopool_1 WHERE id = ?
                    UNION ALL
                    SELECT a.* FROM autopool_1 a
                    INNER JOIN right_tree rt ON a.id = rt.left_user OR a.id = rt.right_user
                )
                SELECT 
                    COUNT(*) AS total,
                    SUM(CASE WHEN is_rebirth = TRUE THEN 1 ELSE 0 END) AS dummy_total
                FROM right_tree
            ";
        
            $leftResult = DB::selectOne($leftSQL, [$user->left_user]);
            $rightResult = DB::selectOne($rightSQL, [$user->right_user]);
        
            $leftCount = $leftResult->total ?? 0;
            $leftDummy = $leftResult->dummy_total ?? 0;
        
            $rightCount = $rightResult->total ?? 0;
            $rightDummy = $rightResult->dummy_total ?? 0;
        }
        
        return [
            'left_count' => $leftCount,
            'left_rebirth_count' => (int) $leftDummy,
            'right_count' => $rightCount,
            'right_rebirth_count' => (int) $rightDummy,
        ];
    }
     
    public function getStarDownline($userid){
        $tree = DB::select("
            WITH RECURSIVE tree AS (
                SELECT userid, left_user, right_user
                FROM star_user
                WHERE userid = ?
        
                UNION ALL
        
                SELECT bt.userid, bt.left_user, bt.right_user
                FROM star_user bt
                JOIN tree t ON bt.userid = t.left_user OR bt.userid = t.right_user
            )
            SELECT * FROM tree
        ", [$userid]);
        
        $userIds = collect($tree)
                    ->where('userid', '!=', $userid)
                    ->pluck('userid')
                    ->all();
        return $userIds;
    }
    
   public function getLevelStarDownline($userId, $maxLevel = 10)
{
    $user = DB::table('star_user')
        ->join('user', 'star_user.userid', '=', 'user.id')
        ->leftJoin('user_package', 'user.id', '=', 'user_package.user_id')
        ->where('star_user.userid', $userId)
        ->select('star_user.userid as user_id', 'star_user.left_user', 'star_user.right_user', 'user.userid', 'user.image', 'user.first_name', 'user.last_name', 'user.last_name','user.image', DB::raw('max(user_package.package_id) as package'))
        ->first();

    $this->levelStarDownline = [];

    if (!$user) {
        return $this->levelStarDownline;
    }

    $queue = [[$user, 1]];

    while (!empty($queue)) {
        [$currentUser, $level] = array_shift($queue);

        if ($level > $maxLevel) {
            continue;
        }

        $this->levelStarDownline[$level - 1][] = $currentUser;

        if ($currentUser) {
            
            if ($currentUser->left_user && $currentUser->left_user != 0) {
                $left = DB::table('star_user')
                    ->join('user', 'star_user.userid', '=', 'user.id')
                     ->leftJoin('user_package', 'user.id', '=', 'user_package.user_id')
                    ->where('star_user.userid', $currentUser->left_user)
                    ->select('star_user.userid as user_id', 'star_user.left_user', 'star_user.right_user', 'user.userid', 'user.image', 'user.first_name', 'user.name', 'user.last_name','user.image', DB::raw('max(user_package.package_id) as package'))
                    ->first();
            } else {
                $left = null;
            }
            
            if ($currentUser->right_user && $currentUser->right_user != 0) {
                $right = DB::table('star_user')
                    ->join('user', 'star_user.userid', '=', 'user.id')
                    ->leftJoin('user_package', 'user.id', '=', 'user_package.user_id')
                    ->where('star_user.userid', $currentUser->right_user)
                    ->select('star_user.userid as user_id', 'star_user.left_user', 'star_user.right_user', 'user.userid', 'user.image', 'user.first_name', 'user.name', 'user.last_name','user.image', DB::raw('max(user_package.package_id) as package'))
                    ->first();
            } else {
                $right = null;
            }

            $queue[] = [$left, $level + 1];
            $queue[] = [$right, $level + 1];
        } else {
            
            $queue[] = [null, $level + 1];
            $queue[] = [null, $level + 1];
        }
    }

    return $this->levelStarDownline;
}

    function getExtremeUser($startUserId, $direction = 'left') {
        $column = $direction === 'left' ? 'left_user' : 'right_user';

        $sql = "
            WITH RECURSIVE user_chain AS (
                SELECT userid, $column AS next_user
                FROM star_user
                WHERE userid = ? AND $column != 0
    
                UNION ALL
    
                SELECT s.userid, s.$column AS next_user
                FROM star_user s
                INNER JOIN user_chain uc ON s.userid = uc.next_user
                WHERE s.$column != 0
            )
            SELECT next_user
            FROM user_chain
        ";
    
        $result = DB::select($sql, [$startUserId]);
    
        return collect($result)->pluck('next_user')->toArray();
    }
    
    // public function starUpline($uid){
    //     $result = DB::select("
    //         WITH RECURSIVE star_upline AS (
    //             SELECT 
    //                 su.userid,
    //                 su.left_user,
    //                 su.right_user,
    //                 CASE 
    //                     WHEN su.left_user = ? THEN 'left'
    //                     WHEN su.right_user = ? THEN 'right'
    //                     ELSE NULL
    //                 END AS position
    //             FROM star_user su
    //             WHERE su.left_user = ? OR su.right_user = ?
                
    //             UNION ALL
        
    //             SELECT 
    //                 su.userid,
    //                 su.left_user,
    //                 su.right_user,
    //                 CASE 
    //                     WHEN su.left_user = star_upline.userid THEN 'left'
    //                     WHEN su.right_user = star_upline.userid THEN 'right'
    //                     ELSE NULL
    //                 END AS position
    //             FROM star_user su
    //             JOIN star_upline ON su.left_user = star_upline.userid OR su.right_user = star_upline.userid
    //         )
    //         SELECT star_upline.userid as id, user.userid as userid FROM star_upline
    //         INNER JOIN user ON star_upline.userid = user.id;
    //     ", [$uid, $uid, $uid, $uid]);
        
    //     $starUpline = collect($result)->toArray();

    //     return $starUpline;
    // }
    public function starUpline($uid){
        $result = DB::select("
            WITH RECURSIVE star_upline AS (
                SELECT 
                    su.userid,
                    su.left_user,
                    su.right_user,
                    CASE 
                        WHEN su.left_user = ? THEN 'left'
                        WHEN su.right_user = ? THEN 'right'
                        ELSE NULL
                    END AS position
                FROM star_user su
                WHERE su.left_user = ? OR su.right_user = ?
    
                UNION ALL
        
                SELECT 
                    su.userid,
                    su.left_user,
                    su.right_user,
                    CASE 
                        WHEN su.left_user = star_upline.userid THEN 'left'
                        WHEN su.right_user = star_upline.userid THEN 'right'
                        ELSE NULL
                    END AS position
                FROM star_user su
                JOIN star_upline ON su.left_user = star_upline.userid OR su.right_user = star_upline.userid
            )
            SELECT star_upline.userid as id, user.userid as userid, star_upline.position as position 
            FROM star_upline
            INNER JOIN user ON star_upline.userid = user.id;
        ", [$uid, $uid, $uid, $uid]);
        
        $starUpline = collect($result)->toArray();
    
        return array_reverse($starUpline);
    }
    
    public function starUplineWithStopId($uid, $stopId){
        $result = DB::select("
            WITH RECURSIVE star_upline AS (
                SELECT 
                    su.userid,
                    su.left_user,
                    su.right_user,
                    CASE 
                        WHEN su.left_user = ? THEN 'left'
                        WHEN su.right_user = ? THEN 'right'
                        ELSE NULL
                    END AS position
                FROM star_user su
                WHERE su.left_user = ? OR su.right_user = ?
                
                UNION ALL
        
                SELECT 
                    su.userid,
                    su.left_user,
                    su.right_user,
                    CASE 
                        WHEN su.left_user = star_upline.userid THEN 'left'
                        WHEN su.right_user = star_upline.userid THEN 'right'
                        ELSE NULL
                    END AS position
                FROM star_user su
                JOIN star_upline ON su.left_user = star_upline.userid OR su.right_user = star_upline.userid
                WHERE star_upline.userid != ?
            )
            SELECT star_upline.userid as id, user.userid as userid ,user.position as position
            FROM star_upline
            INNER JOIN user ON star_upline.userid = user.id;
        ", [$uid, $uid, $uid, $uid, $stopId]);
        return collect($result)->toArray();
    }
    
    public function isInUpline($userId, $checkId)
    {
        $result = DB::select("
            WITH RECURSIVE star_upline AS (
                SELECT 
                    su.userid,
                    su.left_user,
                    su.right_user
                FROM star_user su
                WHERE su.left_user = ? OR su.right_user = ?
                
                UNION ALL
        
                SELECT 
                    su.userid,
                    su.left_user,
                    su.right_user
                FROM star_user su
                JOIN star_upline ON su.left_user = star_upline.userid OR su.right_user = star_upline.userid
            )
            SELECT userid FROM star_upline WHERE userid = ?
        ", [$userId, $userId, $checkId]);
    
        return !empty($result);
    }

    
    
    public function getLeftAndRightBusiness(int $userId): array
    {
        $query = "
            WITH RECURSIVE left_tree(userid) AS (
                SELECT s.left_user
                FROM star_user s
                WHERE s.userid = ? AND s.left_user != 0
    
                UNION ALL
    
                SELECT s.left_user
                FROM star_user s
                JOIN left_tree lt ON s.userid = lt.userid
                WHERE s.left_user != 0
    
                UNION ALL
    
                SELECT s.right_user
                FROM star_user s
                JOIN left_tree lt ON s.userid = lt.userid
                WHERE s.right_user != 0
            ),
            right_tree(userid) AS (
                SELECT s.right_user
                FROM star_user s
                WHERE s.userid = ? AND s.right_user != 0
    
                UNION ALL
    
                SELECT s.left_user
                FROM star_user s
                JOIN right_tree rt ON s.userid = rt.userid
                WHERE s.left_user != 0
    
                UNION ALL
    
                SELECT s.right_user
                FROM star_user s
                JOIN right_tree rt ON s.userid = rt.userid
                WHERE s.right_user != 0
            )
            SELECT 
                (
                    SELECT sum(user_package.amount) FROM left_tree
                	INNER JOIN user_package ON left_tree.userid = user_package.user_id
                	WHERE package_id in (1)
                ) AS total_left_investments,
                (
                    SELECT sum(user_package.amount) FROM right_tree
                    INNER JOIN user_package ON right_tree.userid = user_package.user_id
                    WHERE package_id in (1)
                ) AS total_right_investments;
        ";
    
        $result = DB::select($query, [$userId, $userId]);
    
    
        // dd($result);
        return [
            'left_business' => ((int) ($result[0]->total_left_investments ?? 0)),
            'right_business' => ((int) ($result[0]->total_right_investments ?? 0)),
        ];
    } 
   public function getLeftAndRightBusinessAfterDate(int $userId, $date25, $date100): array
    {
        
        // dd($userId, $date25, $date100);
        $query = "
            WITH RECURSIVE left_tree(userid) AS (
                SELECT s.left_user
                FROM star_user s
                WHERE s.userid = ? AND s.left_user != 0
    
                UNION ALL
    
                SELECT s.left_user
                FROM star_user s
                JOIN left_tree lt ON s.userid = lt.userid
                WHERE s.left_user != 0
    
                UNION ALL
    
                SELECT s.right_user
                FROM star_user s
                JOIN left_tree lt ON s.userid = lt.userid
                WHERE s.right_user != 0
            ),
            right_tree(userid) AS (
                SELECT s.right_user
                FROM star_user s
                WHERE s.userid = ? AND s.right_user != 0
    
                UNION ALL
    
                SELECT s.left_user
                FROM star_user s
                JOIN right_tree rt ON s.userid = rt.userid
                WHERE s.left_user != 0
    
                UNION ALL
    
                SELECT s.right_user
                FROM star_user s
                JOIN right_tree rt ON s.userid = rt.userid
                WHERE s.right_user != 0
            )
            SELECT 
                (
                    SELECT COUNT(*) FROM left_tree
                    INNER JOIN user_package ON left_tree.userid = user_package.user_id
                    WHERE package_id in (1, 3)
                      AND user_package.activated_date >= ?
                ) AS total_left_investments_25,
                (
                    SELECT COUNT(*) FROM left_tree
                    INNER JOIN user_package ON left_tree.userid = user_package.user_id
                    WHERE package_id in (2, 3)
                      AND user_package.activated_date >= ?
                ) AS total_left_investments_100,
                (
                    SELECT COUNT(*) FROM right_tree
                    INNER JOIN user_package ON right_tree.userid = user_package.user_id
                    WHERE package_id in (1, 3)
                      AND user_package.activated_date >= ?
                ) AS total_right_investments_25,
                (
                    SELECT COUNT(*) FROM right_tree
                    INNER JOIN user_package ON right_tree.userid = user_package.user_id
                    WHERE package_id in (2, 3)
                      AND user_package.activated_date >= ?
                ) AS total_right_investments_100;
        ";
    
        $result = DB::select($query, [$userId, $userId, $date25, $date100, $date25, $date100]);
    
        return [
            'left_business_25' => ((int) ($result[0]->total_left_investments_25 ?? 0)) * 25,
            'right_business_25' => ((int) ($result[0]->total_right_investments_25 ?? 0)) * 25,
            'left_business_100' => ((int) ($result[0]->total_left_investments_100 ?? 0)) * 100,
            'right_business_100' => ((int) ($result[0]->total_right_investments_100 ?? 0)) * 100,
        ];
    }

    
    public function getLeftAndRightPower(int $userId)
    {
        $data = DB::table('add_power')
                    ->select('position', 'package_id', DB::raw('SUM(business) as total_business'))
                    ->where('user_id', $userId)
                    ->where('is_applied', false)
                    ->whereIn('position', ['left', 'right'])
                    ->whereIn('package_id', [1, 2])
                    ->groupBy('position', 'package_id')
                    ->get();
        $result = [
            'left_package_1' => 0,
            'right_package_1' => 0,
            'left_package_2' => 0,
            'right_package_2' => 0,
        ];
    
        foreach ($data as $row) {
            $key = "{$row->position}_package_{$row->package_id}";
            if (array_key_exists($key, $result)) {
                $result[$key] = $row->total_business;
            }
        }
    
        return $result;
    } 
    
    public function getLeftAndRightPowerTotal(int $userId)
    {
        $data = DB::table('add_power')
                    ->select('position', 'package_id', DB::raw('SUM(business) as total_business'))
                    ->where('user_id', $userId)
                    // ->where('is_applied', false)
                    ->whereIn('position', ['left', 'right'])
                    ->whereIn('package_id', [1, 2])
                    ->groupBy('position', 'package_id')
                    ->get();
        $result = [
            'left_package_1' => 0,
            'right_package_1' => 0,
            'left_package_2' => 0,
            'right_package_2' => 0,
        ];
    
        foreach ($data as $row) {
            $key = "{$row->position}_package_{$row->package_id}";
            if (array_key_exists($key, $result)) {
                $result[$key] = $row->total_business;
            }
        }
    
        return $result;
    } 
    
    public function getLeftAndRightPowerAfterDate(int $userId, $date25, $date100)
    {
        $data = DB::table('add_power')
                ->select('position', 'package_id', DB::raw('SUM(business) as total_business'))
                ->where('user_id', $userId)
                ->where('is_applied', false)
                ->whereIn('position', ['left', 'right'])
                ->whereIn('package_id', [1, 2])
                ->where(function ($query) use ($date25, $date100) {
                    $query->where(function ($q) use ($date25) {
                        $q->where('package_id', 1)->where('date_time', '>=', $date25);
                    })->orWhere(function ($q) use ($date100) {
                        $q->where('package_id', 2)->where('date_time', '>=', $date100);
                    });
                })
                ->groupBy('position', 'package_id')
                ->get();
    
        $result = [
            'left_package_1' => 0,
            'right_package_1' => 0,
            'left_package_2' => 0,
            'right_package_2' => 0,
        ];
    
        foreach ($data as $row) {
            $key = "{$row->position}_package_{$row->package_id}";
            if (array_key_exists($key, $result)) {
                $result[$key] = $row->total_business;
            }
        }
    
        return $result;
    }
 
    // public function getLeftAndRightPower(int $userId)
    // {
    //     $data = DB::table('add_power')
    //                 ->select('position', 'package_id', DB::raw('SUM(business) as total_business'))
    //                 ->where('user_id', $userId)
    //                 ->where('is_applied', false)
    //                 ->whereIn('position', ['left', 'right'])
    //                 ->whereIn('package_id', [1, 2])
    //                 ->groupBy('position', 'package_id')
    //                 ->get();
    //     $result = [
    //         'left_package_1' => 0,
    //         'right_package_1' => 0,
    //         'left_package_2' => 0,
    //         'right_package_2' => 0,
    //     ];
    
    //     foreach ($data as $row) {
    //         $key = "{$row->position}_package_{$row->package_id}";
    //         if (array_key_exists($key, $result)) {
    //             $result[$key] = $row->total_business;
    //         }
    //     }
    
    //     return $result;
    // } 
   
    
}
