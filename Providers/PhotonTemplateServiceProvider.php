<?php

namespace Templates\Photon\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class PhotonTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Photon';

    protected string $moduleNameLower = 'photon';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
