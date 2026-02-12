<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Auth;
use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use App\Models\User;
use App\Traits\HelperTrait;
use Carbon\Carbon;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\Contracts\LoginResponse;

class FortifyServiceProvider extends ServiceProvider
{
    use HelperTrait;
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->instance(LoginResponse::class, new class implements LoginResponse {
            public function toResponse($request): RedirectResponse
            {
                return redirect()->route('otp.show');
            }
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);

        RateLimiter::for('login', function (Request $request) {
            $email = (string) $request->email;

            return Limit::perMinute(5)->by($email.$request->ip());
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });

        // Fortify::redirects('/verify-otp');
        // Log::debug('FortifyServiceProvider is being executed.');

        Fortify::authenticateUsing(function ($request) {

            $user = User::where('email', $request->email)->first();
    
            if ($user && Hash::check($request->password, $user->password)) {
                // Generate OTP and store it in the user table (or use any other storage method)
                // dd(session()->has('otp_sent'));
                if(!session()->has('otp_sent')){
                    // $otp = rand(100000, 999999);
                    $otp = 123456;
                    $user->otp = $otp;
                    $user->created_otp_timestamp = Carbon::now();
                    $user->save();
                    $this->sendMail($otp);
                    session()->put('otp_sent', true);
                }
                // Log::debug('authenticateUsing called', [
                //     'stack_trace' => debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 10)
                // ]);

                // dd(session('otp_verification_needed'));
    
                // Send OTP email
                // Mail::to($user->email)->send(new SendOtp($otp));
    
                // Redirect to OTP verification page without logging the user in
                // return redirect('/verify-otp'); // No need to return the user object
                return $user;
                // return null;
            }
    
            // If email or password doesn't match
            return false;
        });

    }
}
