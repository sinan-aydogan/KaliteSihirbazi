<?php

namespace App\Providers;

use App\Models\Document\Document;
use App\Models\Document\DocumentVersion;
use App\Models\Tag\Tag;
use App\Models\Tag\TagType;
use App\Policies\DocumentPolicy;
use App\Policies\TagPolicy;
use App\Support\ModulePermission;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * Namespaced models (e.g. App\Models\Document\Document) fall outside
     * Laravel's default policy-discovery convention, so they must be mapped
     * explicitly here to actually be enforced. DocumentVersion shares
     * DocumentPolicy since its workflow abilities (submit/review/approve/
     * reject/acknowledge) are really document-type-scoped authorization.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Document::class => DocumentPolicy::class,
        DocumentVersion::class => DocumentPolicy::class,
        TagType::class => TagPolicy::class,
        Tag::class => TagPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        // Sistem Yöneticisi bypasses every permission check (route middleware,
        // policies, Vue-side `can` checks) — the pre-existing bootstrap admin
        // role, see database/seeders/AdminSeeder.php and RoleSeeder.php.
        // The document workflow is the exception: it is sequential for everyone, so its step abilities are left to DocumentPolicy,
        // which lets an administrator past the authority check but not past the state of the version.
        Gate::before(function ($user, $ability, $arguments = []) {
            $subject = $arguments[0] ?? null;
            $isWorkflowStep = ($subject instanceof Document || $subject instanceof DocumentVersion) && in_array($ability, DocumentPolicy::STATE_GATED, true);

            return $user->hasRole('Sistem Yöneticisi') && ! $isWorkflowStep ? true : null;
        });

        // The header widget listing the model servers running on this machine (and stopping them).
        // For now whoever may edit AI services; this is the single place to switch it to a super-admin permission.
        Gate::define('manage-local-services', fn ($user) => ModulePermission::allows($user, 'ai-provider', 'update'));
    }
}
