<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Laravel\Fortify\Features;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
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
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())).'|'.$request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });

        RateLimiter::for('two-factor', fn (Request $request) => Limit::perMinute(5)->by($request->session()->get('login.id')));

        Fortify::loginView(function () {

            ray(config('fortify.features'));

            return Inertia::render('App/Auth/Login', [
                'pageTitle' => 'Login',
                'canResetPassword' => in_array(Features::resetPasswords(), config('fortify.features')),
            ]);
        });

        Fortify::twoFactorChallengeView(fn () => Inertia::render('App/Auth/TwoFactorChallenge', ['pageTitle' => 'Two Factor Challenge']));

        Fortify::requestPasswordResetLinkView(fn () => Inertia::render('App/Auth/ForgotPassword', ['pageTitle' => 'Forgot password']));

        Fortify::resetPasswordView(fn ($request) => Inertia::render('App/Auth/ResetPassword', ['pageTitle' => 'Reset password', 'token' => $request->token, 'email' => $request->email]));

        Fortify::verifyEmailView(fn (Request $request) => Inertia::render('App/Auth/VerifyEmail', ['pageTitle' => 'Verify email', 'status' => $request->session()->get('status')]));

        Fortify::confirmPasswordView(fn () => Inertia::render('App/Auth/ConfirmPassword', ['pageTitle' => 'Confirm password']));

        Fortify::registerView(fn () => Inertia::render('App/Auth/Register', ['pageTitle' => 'Register']));
    }
}
