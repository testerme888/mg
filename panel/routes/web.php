<?php

use App\Http\Controllers\LoginController;
 
use Illuminate\Support\Facades\Route;
 
use App\Http\Controllers\DBManagerController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\SuperAdmin\SuperAdminLoginController;
use App\Http\Controllers\Admin\AssetController;

use App\Http\Controllers\MLMController;

use Illuminate\Http\Request;
use App\Mail\RegistrationMail;

 
use App\Http\Controllers\BtreeController;
use App\Http\Controllers\FrontController;

use App\Http\Controllers\User\WelcomeController;
use App\Http\Controllers\Cron\MatchingCron;
use App\Http\Controllers\Cron\MatchingDirectTeam;
 
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/ 

// Route::get('testing-z', [App\Http\Controllers\Cron\Testing::class, 'testing_checking']);

Route::group(['middleware' => 'guest'], function(){
    
    Route::get('/register', [LoginController::class, 'registration'])->name('register');
    
    Route::post('/register', [DBManagerController::class, 'global_insert'])->name('registeration_submit');
    
   
        
    Route::get('/', [LoginController::class, 'login'])->name('login');
    
    Route::post('/login', [LoginController::class, 'login_validates'])->name('login-validate');
    
    Route::get('/admin', [LoginController::class, 'admin_login'])->name('admin-login');
    
    Route::post('/admin', [LoginController::class, 'admin_validates'])->name('admin-validate');
    
    Route::get('/forgetpassword', [LoginController::class, 'forget_password'])->name('forget-password');
});


Route::post('/get-referer-user', [LoginController::class, 'getRefererUser'])->name("get-referer-user");
Route::post('/matching_cron_sanchit', [MatchingCron::class, 'matching_cron_sanchit'])->name("matching_cron_sanchit");


Route::post('api/fetch-users', [LoginController::class, 'selectuser']);
Route::post('/register/data', [DBManagerController::class, 'global_insert'])->name('save-registration');
Route::get('/resetpassword', [LoginController::class, 'reset_password'])->name('reset_password');
Route::post('/reset', [LoginController::class, 'reset_old_password'])->name('reset_old_password');
Route::post('/verify', [LoginController::class, 'verify_otp'])->name('verify_otp');
Route::post('/verification', [LoginController::class, 'verification'])->name('verification');
Route::post('/forget_password', [MailController::class, 'forget_password_mail'])->name('forget_password_mail');




Route::view('/r', 'user_login_form_by_r');
 

Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/franchise', [LoginController::class, 'franchise_login'])->name('franchise-login');
Route::post('/check/franchiseid', [LoginController::class, 'franchise_userid']);
Route::post('/check/userid', [LoginController::class, 'user_userid']);

Route::post('send-wishes',[MailController::class, 'sendwishes'])->name('sendwishes');
Route::get('/super-admin', [LoginController::class, 'super_admin'])->name('super-admin');
Route::post('/super-admin-login', [SuperAdminLoginController::class, 'login_validates'])->name('superadmin-login-validate');
Route::get('/show-product-image/{image}',[App\Http\Controllers\Admin\AssetController::class,'__invoke'])->name('show_product_image');
//   Route::get('user_registers/785{userid}23/{palcement}',[FrontController::class, 'frontend_register_pages'])->name('frontend_register_pages');
  Route::get('user_registers/786{userid}23/{palcement}',[FrontController::class, 'frontend_register_pages'])->name('frontend_register_pages');
 
 Route::get('send-mail-check',function(){
      $send = DB::table('email_theme')->get(); 
         //dd($send);
     
      $email="suraj2002fake@gmail.com";
            //   $mailData = [
            //     'referal'=>"RCK00REHANA",
            //     'first_name'=>'Rehana',
            //     'last_name'=>'Maam',
            //     'password'=>123456,
            //     'userid'=>'Rehana',
            //     'contact'=>1234567890,
            //     'email'=>   'rrgmail.com',
            //     'aadhar'=>123456789123456,
            //     'transaction_password' => "456465465465",
            //     'name'=>"sdfsdfsdf",
            //     "message" => "sdfsdfsdfsdfsdf"
            //      ];
                $mailData = "sdfsdf";
                $data=compact('mailData');
                
 
                 return view('emails.forget-password',compact('send'))->with($data);
        //  Mail::to($email)->send(new RegistrationMail($mailData));
     
 });
 
 
Route::post('forget_password_mail1', [MailController::class, 'forget_password_mail1'])->name('forget_password_mail1');   
 Route::get('/privacy_policy', [LoginController::class, 'privacy_policy'])->name('privacy_policy');


 Route::get('/autopool_check', function(){
     
     $mlm=new MLMController();
     
     $autopool_user=DB::table('autopool_user')->find(1); 
     $mlm->count_autopool_ids($autopool_user,'autopool_user');
     
     dd($mlm->get_autopool_ids()."s");
     
 });
 Route::get('/getLevelSatar', function(){
     
     $mlm=new MLMController();
     $starUser=DB::table("star_user")->where("userid",2)->get();
     $mlm->getstaruserlevelwisedata($starUser);
    $data= $mlm->getstaruserlevelwisedata2();
    dd($data);
     
     
 });


 Route::get('/calculation_income/{user_id}', [WelcomeController::class, 'calculation_income'])->name('calculation_income');
 
 Route::post('/payment-ipn', [WelcomeController::class, 'ipn'])->name('payment.ipn');
 
 Route::get('/clear-cache', function () {
    Artisan::call('optimize:clear');
  
    return response()->Json('Optimized successfully!');
});



    Route::get('/matchingupdate123098', [MatchingDirectTeam::class, 'matchingupdate'])->name("matchingupdate");
    Route::get('/matching_distribution', [MatchingDirectTeam::class, 'matching_distribution'])->name("matching_distribution");
    
    
    
    
    
    
    Route::get('/showTeamMatchingWithdrawalLimits', [MatchingDirectTeam::class, 'showTeamMatchingWithdrawalLimits'])->name("showTeamMatchingWithdrawalLimits");


     Route::get('monthly_matching', [App\Http\Controllers\Cron\Testing::class, 'monthly_income_release']);


   Route::get('testing-matching-z', [App\Http\Controllers\Cron\MatchingIncomeCronJob::class, 'testingBySanchit']);
 