<?php

namespace App\Providers;

use App\Models\PersonalAccessToken;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Auth::viaRequest('sanctum', function (Request $request) {
            $token = $request->bearerToken() ?: $request->input('api_token');
            if (!$token) {
                return null;
            }

            $hashedToken = hash('sha256', $token);
            $tokenRecord = PersonalAccessToken::where('token', $hashedToken)->first();

            if (!$tokenRecord || ($tokenRecord->expires_at && $tokenRecord->expires_at->isPast())) {
                return null;
            }

            $user = $tokenRecord->tokenable;
            if ($user) {
                $tokenRecord->update(['last_used_at' => now()]);
                $user->withAccessToken($tokenRecord);
                return $user;
            }

            return null;
        });

        // Share centralized store information to all customer views
        View::composer('customer.*', function ($view) {
            $storeInfo = Setting::getStoreInformation();
            $view->with([
                'storeInfo' => $storeInfo,
                'storeStatus' => $storeInfo,
                'isOpen' => $storeInfo['is_open'],
                'operationalHours' => $storeInfo['schedule'],
            ]);
        });
    }
}
