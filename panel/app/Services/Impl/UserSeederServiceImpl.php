<?php

namespace App\Services\Impl;

use App\Models\User;
use App\Services\MLMService;
use App\Services\UserSeederService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class UserSeederServiceImpl implements UserSeederService
{
    public function seedFakeUsers($count, $referal = null, $position = null, $email = null){
        
        $faker = Faker::create();
        $parent = DB::table('user')->where('userid', $referal)->first();
        $prefix=DB::table('business_setup')->first()->id_prefix;
        
        for($i = 0; $i < $count; $i++){
            $referalCopy = $referal;
            if(!$referalCopy){
                $parent = DB::table('user')
                            ->where('role', 'user')
                            ->inRandomOrder()
                            ->first();
                $referalCopy = $parent->userid;                
            }
            
            $userPosition = "";
            if(!$position){
                $userPosition = collect(['left', 'right'])->random();
            }else{
                $userPosition = $position;
            }
            
            $userid = $this->userId($prefix);
            
            $user = [
                'referal' => $referalCopy,
                'name_prefix' => collect(['mr', 'ms', 'mrs', 'other'])->random(),
                'name' => $faker->name,
                'contact' => $faker->phoneNumber,
                'country_code' => '+' . $faker->numberBetween(1, 99),
                'email' => $email ?? $faker->unique()->safeEmail,
                'aadhar_no' => $faker->numerify('##########'),
                'pan' => strtoupper($faker->bothify('?????####?')),
                'country' => $faker->country,
                'image' => $faker->imageUrl(200, 200, 'people', true, 'profile'),
                'state' => $faker->state,
                'city' => $faker->city,
                'address' => $faker->address,
                'zip' => $faker->postcode,
                'password' => bcrypt('123456'),
                'userid' => $userid,
                'position' => $userPosition,
                'api_key' => Str::uuid()->toString(),
                'saving_wallet' => 125,
                'decrypted_password' => 'password',
                'transaction_password' => '123456',
            ];
            $id = DB::table('user')->insertGetId($user);
            
            // echo "User Inserted | uid:$id | userid:$userid | referalId:$parent->id | referalUserid:$referalCopy<br> ";
            
            $this->insertInStarUser($parent->id, $id, $position);
        }
        
    }
    
    
    public function insertInStarUser($parentId, $childId, $position='left'){
        
        $starUser=DB::table('star_user')->where('userid',$parentId)->first();
        
        DB::table('star_user')->insert(['userid'=>$childId]);
        
        $positionUser = $position == 'left' ? $starUser->left_user : $starUser->right_user;
        while($positionUser != 0){
             $starUser=DB::table('star_user')->where('userid',$positionUser)->first();
             $positionUser = $position == 'left' ? $starUser->left_user : $starUser->right_user;
        }
        
        if($position == 'left'){
            DB::table('star_user')->where('id',$starUser->id)->update(['left_user'=>$childId]);
        }else{
            DB::table('star_user')->where('id',$starUser->id)->update(['right_user'=>$childId]);
        }
    }
    
    
    public function userId($prefix = 'ABC')
    {
        do {
            $rand = str_pad(mt_rand(0, 99999), 5, '0', STR_PAD_LEFT);
            $userid = substr(str_replace(" ", "_", $prefix), 0, 3) . $rand;
        } while (DB::table('user')->where('userid', $userid)->exists());
    
        return $userid;
    }
    
}