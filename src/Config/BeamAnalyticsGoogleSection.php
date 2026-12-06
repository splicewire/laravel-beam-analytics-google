<?php

namespace Splicewire\Beam\AnalyticsGoogle\Config;

use Schemastud\DataSchemas\Attributes\Description;
use Schemastud\DataSchemas\Attributes\Title;
use Splicewire\Beam\Config\Attributes\ConfigKey;
use Splicewire\Beam\Config\Attributes\ConfigRoot;
use Splicewire\Beam\Config\ConfigSection;

/**
 * The `beam.analytics-google` Config Section (ADR-0245), the declared shape of config/beam/analytics-google.php.
 *
 * The install reads one GA4 property through the Data API by a service account. INSTALL scope: no tenant
 * reads these. Every key is deploy-only and host-ceilinged (a bare #[ConfigKey] is `ceiling: Host, effect:
 * Deploy`), so nothing below the host overrides them until a key is opted in.
 */
#[ConfigRoot(root: 'beam.analytics-google', title: 'Beam analytics (Google)', description: 'Which Google Analytics 4 property this site reads its traffic from, and the service account it signs in with.')]
class BeamAnalyticsGoogleSection extends ConfigSection
{
    public function __construct(
        #[Title('GA4 property id'), Description('The numeric Google Analytics 4 property id the install reads through the GA4 Data API (Admin, Property settings, Property ID, e.g. 123456789). It is the numeric id, not the G- measurement id on the site tag: the Data API addresses a property by number and refuses a G- id. Leave unset to disable the Google analytics source.'), ConfigKey(env: 'BEAM_ANALYTICS_GOOGLE_PROPERTY_ID')]
        public ?string $property_id,
        #[Title('Service account key path'), Description('Filesystem path to the Google service account JSON key file used to authenticate to the GA4 Data API. The service account needs the property Viewer role. The key file is read only to sign the token request and is never logged or shown; this setting holds only the path to it. Leave unset to disable the source.'), ConfigKey(env: 'BEAM_ANALYTICS_GOOGLE_CREDENTIALS')]
        public ?string $credentials,
        #[Title('GA4 Data API base URL'), Description('Base URL of the Google Analytics Data API. Defaults to the production endpoint; override only to point a non-production install at a local stub. Never needed in production.'), ConfigKey(env: 'BEAM_ANALYTICS_GOOGLE_DATA_URL')]
        public string $data_url,
        #[Title('Google token endpoint base URL'), Description('Base URL of the Google OAuth2 token endpoint, used to exchange the service account key for an access token. Defaults to the production endpoint; override only to point a non-production install at a local stub. Never needed in production.'), ConfigKey(env: 'BEAM_ANALYTICS_GOOGLE_TOKEN_URL')]
        public string $token_url,
    ) {
    }
}
