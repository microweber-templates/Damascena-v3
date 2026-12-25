<?php

namespace Templates\Damascena\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class DamascenaTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Damascena';

    protected string $moduleNameLower = 'damascena';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
