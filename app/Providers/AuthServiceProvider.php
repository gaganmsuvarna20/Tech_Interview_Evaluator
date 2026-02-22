<?php

namespace App\Providers;

use App\Models\EvaluationSession;
use App\Policies\EvaluationSessionPolicy;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        EvaluationSession::class => EvaluationSessionPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();
    }
    
    protected function registerPolicies()
    {
        //
    }
}
