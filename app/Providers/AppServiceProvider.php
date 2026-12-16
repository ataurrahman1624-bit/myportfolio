<?php

namespace App\Providers;

use App\Models\ContactMessage;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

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
        Paginator::useBootstrapFive();

        // Share live unread message count with all admin views (for sidebar badge)
        View::composer('admin.*', function ($view): void {
            $unreadCount = Schema::hasTable('contact_messages')
                ? ContactMessage::query()->where('is_read', false)->count()
                : 0;

            $view->with('unreadMessagesCount', $unreadCount);
        });

        // Limit contact form submissions to 5 per minute per IP address
        RateLimiter::for('contact', function (Request $request) {
            return Limit::perMinute(5)
                ->by($request->ip())
                ->response(function (Request $request, array $headers) {
                    $message = 'Too many messages sent. Please wait a minute before trying again.';

                    if ($request->expectsJson()) {
                        return response()->json(['message' => $message], 429, $headers);
                    }

                    return redirect()
                        ->to(url('/#contact'))
                        ->withInput()
                        ->withErrors(['contact' => $message]);
                });
        });

        // Limit login attempts to 5 per minute per normalized email + IP address
        RateLimiter::for('login', function (Request $request) {
            $email = Str::transliterate(Str::lower((string) $request->input('email')));

            return Limit::perMinute(5)
                ->by($email . '|' . $request->ip())
                ->response(function (Request $request, array $headers) {
                    $retryAfter = $headers['Retry-After'] ?? 60;
                    $message = "Too many login attempts. Please wait {$retryAfter} seconds before trying again.";

                    if ($request->expectsJson()) {
                        return response()->json(['message' => $message], 429, $headers);
                    }

                    return redirect()
                        ->route('login')
                        ->withInput($request->only('email', 'remember'))
                        ->withErrors(['email' => $message]);
                });
        });
    }
}
