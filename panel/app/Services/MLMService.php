<?php
namespace App\Services;

use App\Models\User;

interface MLMService
{
    /**
     * Returns the parent user of the given user
     * Or simply it return the referer
     */
    public function getParentUser($id) : User;

    /**
     * This function returns the upline Users of the given User
     */
    public function getUplineUsers($id) : array;

    /**
     * This function returns the downline users of the given user
     */
    public function getDownlineUsers($id) : array;

    /**
     * Returns a multi-dimensional array representing the user's downline,
     * where each nested level indicates a step down in hierarchy.
     * @return : array([
     *  user => User,
     *  downline => []
     * ])
     */
    public function getDownlineTree($id) : array;

    /**
     * Returns an array of users in the first level of the user's downline.
     */
    public function getDirectUsers($id) : array;


    public function getDownlineLevel($parentId, $childId);
    
    
    public function isActive($id);
    
    
    public function getLeftAndRightUsersCount(int $userId): array;


    public function getActiveDownlineUsers($id);
    
    
    public function allActiveUsers();
    
    
    public function numberOfRankAchievers($id, $rank_award_id, $include_self = false);
    
    
    public function getActiveDirectUsers($id);
    
    
    public function starUplineWithPosition($id);
    
    
    public function autopoolUpline($table, $id);
    
    
    public function royalityContendersCount();


    public function getAutopoolDownline($userId, $table = "autopool_1", $maxLevel = 10);
    
    
    public function getAutopoolLeftRightCount($userId , $table = 'autopool_1');
    
    
    public function getLevelStarDownline($userId, $maxLevel = 10);
    
    
    public function getExtremeUser($startUserId, $direction = 'left');
    
    
    public function starUpline($uid);
    
    
    public function starUplineWithStopId($uid, $stopId);
    
    
    public function isInUpline($userId, $checkId);
    
    
    public function getLeftAndRightBusiness(int $userId): array;
    
    
    public function getLeftAndRightBusinessAfterDate(int $userId, $date25, $date100): array;
    
    
    public function getLeftAndRightPower(int $userId);
    
    
    public function getLeftAndRightPowerTotal(int $userId);
    
    
    public function getLeftAndRightPowerAfterDate(int $userId, $date25, $date100);
    
    
}
