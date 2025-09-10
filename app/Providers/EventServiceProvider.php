<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Support\Facades\Event;
use Illuminate\Foundation\Events\Dispatchable;
use Spatie\Activitylog\Models\Activity;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Spatie\Permission\Exceptions\AuthorizationException;
use Illuminate\Auth\AuthenticationException;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        // Tangkap exception menggunakan event listener
        Event::listen(\Illuminate\Foundation\Http\Events\ExceptionReported::class, function ($event) {
            Log::debug('ExceptionReported event dipanggil'); // Debugging

            if (isset($event->exception)) {
                $e = $event->exception;

                Log::debug('Exception ditemukan: ' . get_class($e) . ' - ' . $e->getMessage(), [
                    'url' => request()->fullUrl(),
                    'user_id' => auth()->id() ?? null,
                ]);

                // Tentukan level log
                $logLevel = match (true) {
                    $e instanceof AuthorizationException, $e instanceof AuthenticationException,
                    $e instanceof NotFoundHttpException, $e instanceof MethodNotAllowedHttpException => 'warning',
                    default => 'error',
                };

                // Log ke file hanya untuk error penting atau 404/405 jika user login
                if (!($e instanceof NotFoundHttpException || $e instanceof MethodNotAllowedHttpException) || auth()->check()) {
                    Log::log($logLevel, 'Error occurred', [
                        'type' => get_class($e),
                        'message' => $e->getMessage(),
                        'file' => $e->getFile(),
                        'line' => $e->getLine(),
                        'user_id' => auth()->id() ?? null,
                        'url' => request()->fullUrl(),
                        'ip' => request()->ip(),
                        'method' => request()->method(),
                    ]);
                }

                // Log ke activity_log hanya untuk 403 dan 500
                if ($e instanceof AuthorizationException ||
                    !($e instanceof NotFoundHttpException || $e instanceof MethodNotAllowedHttpException)) {
                    try {
                        Activity::create([
                            'log_name' => 'error',
                            'description' => 'Error: ' . get_class($e) . ' - ' . $e->getMessage(),
                            'subject_type' => auth()->check() ? get_class(auth()->user()) : null,
                            'subject_id' => auth()->id() ?? null,
                            'causer_type' => auth()->check() ? get_class(auth()->user()) : null,
                            'causer_id' => auth()->id() ?? null,
                            'properties' => [
                                'file' => $e->getFile(),
                                'line' => $e->getLine(),
                                'code' => $e->getCode(),
                                'user_id' => auth()->id() ?? null,
                                'url' => request()->fullUrl(),
                                'ip' => request()->ip(),
                                'method' => request()->method(),
                            ],
                        ]);
                    } catch (\Exception $activityException) {
                        Log::error('Gagal mencatat ke activity log', [
                            'message' => $activityException->getMessage(),
                            'file' => $activityException->getFile(),
                            'line' => $activityException->getLine(),
                        ]);
                    }
                }
            }
        });
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
