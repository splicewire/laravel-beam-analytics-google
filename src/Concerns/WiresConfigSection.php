<?php

namespace Splicewire\Beam\AnalyticsGoogle\Concerns;

use Rushing\Popcorn\Concerns\Chained;
use Splicewire\Beam\AnalyticsGoogle\Config\BeamAnalyticsGoogleSection;
use Splicewire\Beam\Config\ConfigSectionRegistry;

/**
 * ADR-0245: declare the `beam.analytics-google` Config Section into beam-core's registry, so the config
 * census attributes `config/beam/analytics-google.php` to this owned section instead of reporting the root
 * undeclared. Registration only; the declared shape lives in {@see BeamAnalyticsGoogleSection}.
 * `callAfterResolving` so a host that never resolves the registry still boots without paying for it.
 */
trait WiresConfigSection
{
    #[Chained('register')]
    protected function registerConfigSection(): void
    {
        $this->callAfterResolving(ConfigSectionRegistry::class, static function (ConfigSectionRegistry $sections): void {
            $sections->section(
                BeamAnalyticsGoogleSection::class,
                owner: 'splicewire/laravel-beam-analytics-google',
                packageFile: dirname(__DIR__, 2).'/config/beam/analytics-google.php',
            );
        });
    }
}
