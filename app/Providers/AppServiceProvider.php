<?php

namespace App\Providers;

use App\Policies\AdminPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        RateLimiter::for('survey', fn ($r) => Limit::perMinute(10)->by($r->ip()));
        Gate::define('write', [AdminPolicy::class, 'write']);
        foreach (['created', 'updated', 'deleted'] as $action) {
            Event::listen("eloquent.$action: App\\Models\\*", function ($event, $data) use ($action) {
                $m = $data[0];
                if (app()->runningInConsole() && ! app()->runningUnitTests() || ! auth()->check() || ! request()->is('admin/*')) {
                    return;
                }
                $fields = collect($action === 'updated' ? $m->getChanges() : $m->getAttributes())->except(['updated_at', 'digest', 'password', 'remember_token']);
                if ($action === 'deleted' && method_exists($m, 'trashed') && $m->trashed()) {
                    $fields = collect(['deleted_at' => $m->getAttributes()['deleted_at']]);
                    $action = 'archived';
                }
                if (! $fields->count()) {
                    return;
                }
                DB::table('audits')->insert(['user_id' => auth()->id(), 'ip' => request()->ip(), 'action' => $action, 'entity' => class_basename($m), 'entity_id' => $m->id, 'created_at' => now(), 'changes' => $fields->map(fn ($v, $k) => ['old' => in_array($action, ['created', 'archived']) ? null : $m->getRawOriginal($k), 'new' => $action === 'deleted' ? null : $v])->toJson(JSON_UNESCAPED_UNICODE)]);
            });
        }
    }
}