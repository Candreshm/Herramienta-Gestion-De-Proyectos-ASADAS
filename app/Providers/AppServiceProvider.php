<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\AuditoriaProyecto;
use App\Policies\AuditoriaProyectoPolicy;

class AppServiceProvider extends ServiceProvider
{
    protected $policies = [
        AuditoriaProyecto::class => AuditoriaProyectoPolicy::class,
    ];

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->registerPolicies();
    }

    protected function registerPolicies(): void
    {
        foreach ($this->policies as $model => $policy) {
            Gate::policy($model, $policy);
        }
    }
}
