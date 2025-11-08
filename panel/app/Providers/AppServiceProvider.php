<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use App\Services\MLMService;
use App\Services\Impl\MLMServiceImpl;
use App\Services\DistributionService;
use App\Services\Impl\DistributionServiceImpl;
use App\Models\User;
use DB;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
        $this->app->singleton(MLMService::class, MLMServiceImpl::class);
        $this->app->singleton(DistributionService::class, DistributionServiceImpl::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrap();
        date_default_timezone_set("Asia/Kolkata");
        Gate::define('isActive',function (User $user){
            
             $user_package=DB::table('user_package')->where('user_id',$user->id)->where('status','approved')->get();
                 if(count($user_package)){
                     return true;
                 }else{
                     return false;
                 }
            
            
        });
        
        
    }
}
