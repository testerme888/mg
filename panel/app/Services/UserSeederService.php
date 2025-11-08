<?php
namespace App\Services;

interface UserSeederService
{
    public function seedFakeUsers($count, $referal = null, $position = null, $email = null);
  
  
}
