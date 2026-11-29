<?php

use Schemastud\DataSchemas\Migration\AcceptanceGate;
use Splicewire\Beam\AnalyticsGoogle\Config\BeamAnalyticsGoogleSection;
use Splicewire\Beam\Config\Attributes\ConfigKey;
use Splicewire\Beam\Config\ConfigSectionCoverage;
use Splicewire\Beam\Config\ConfigSectionRegistry;
use Splicewire\Beam\Config\ConfigSectionSchema;
use Splicewire\Beam\Enums\ConfigEffect;
use Splicewire\Beam\Enums\ConfigTier;

/**
 * ADR-0245 Config Section for `beam.analytics-google`, the declared shape of config/beam/analytics-google.php.
 * Four flat install-scope keys: property_id, credentials, data_url, token_url — all deploy-only and
 * host-ceilinged.
 */
it('registers the section for its root with the package as owner and the shipped config file', function () {
    $registered = app(ConfigSectionRegistry::class)->get('beam.analytics-google');

    expect($registered)->not->toBeNull()
        ->and($registered->section)->toBe(BeamAnalyticsGoogleSection::class)
        ->and($registered->owner)->toBe('splicewire/laravel-beam-analytics-google')
        ->and(realpath((string) $registered->packageFile))->toBe(realpath(__DIR__.'/../../config/beam/analytics-google.php'));
});

it('covers every shipped key and leaves no draft copy', function () {
    expect(ConfigSectionCoverage::uncovered(BeamAnalyticsGoogleSection::class, config('beam.analytics-google')))->toBe([])
        ->and(ConfigSectionCoverage::drafts(BeamAnalyticsGoogleSection::class))->toBe([]);
});

it('accepts the shipped config and a host that supplies the property and key path through the acceptance gate', function () {
    $schema = app(ConfigSectionSchema::class)->for(BeamAnalyticsGoogleSection::class);
    $gate = app(AcceptanceGate::class);

    // Shipped test config: property and credentials unset (source disabled), endpoints pointed at the local stub.
    $config = config('beam.analytics-google');
    expect($gate->accepts($config, $schema))->toBeTrue();

    // A host that enables the source names its numeric property id and the key file path.
    $config['property_id'] = '123456789';
    $config['credentials'] = '/etc/beam/ga4-service-account.json';
    expect(ConfigSectionCoverage::uncovered(BeamAnalyticsGoogleSection::class, $config))->toBe([])
        ->and($gate->accepts($config, $schema))->toBeTrue();

    // Mutating the local copy does not touch the config repository.
    expect(config('beam.analytics-google.property_id'))->toBeNull()
        ->and(config('beam.analytics-google.credentials'))->toBeNull();
});

it('declares each key Host-ceilinged and Deploy-effect, not secret, with string controls for the endpoints', function () {
    // Non-vacuous: keyDeclaration() falls back to a default ConfigKey, so first prove the attribute is declared.
    foreach (['property_id', 'credentials', 'data_url', 'token_url'] as $property) {
        expect((new ReflectionProperty(BeamAnalyticsGoogleSection::class, $property))->getAttributes(ConfigKey::class))->toHaveCount(1);
    }

    $schema = app(ConfigSectionSchema::class)->for(BeamAnalyticsGoogleSection::class);

    foreach (['property_id', 'credentials', 'data_url', 'token_url'] as $property) {
        $key = BeamAnalyticsGoogleSection::keyDeclaration([$property]);

        expect($key->ceiling)->toBe(ConfigTier::Host)
            ->and($key->effect)->toBe(ConfigEffect::Deploy)
            ->and($key->secret)->toBeFalse()
            ->and($schema['properties'][$property]['x-beam-config'])->toMatchArray(['ceiling' => 'host', 'effect' => 'deploy', 'secret' => false]);
    }

    // The two endpoint URLs are non-nullable string controls.
    expect($schema['properties']['data_url']['type'])->toBe('string')
        ->and($schema['properties']['token_url']['type'])->toBe('string');
});
