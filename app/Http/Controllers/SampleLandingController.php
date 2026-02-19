<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Jenssegers\Agent\Agent;

class SampleLandingController extends Controller
{
    public function asyncLandingpageView(int $design_id, string $country)
    {
        $language = 'en';
        $languageFile = public_path("landers/landingpages/{$design_id}/{$language}.language.json");
        $configFile = public_path("landers/landingpages/{$design_id}/config.json");

        $texts = File::exists($languageFile)
            ? json_decode(File::get($languageFile))
            : (object) [];

        $config = File::exists($configFile)
            ? json_decode(File::get($configFile), true)
            : [];

        return view("landers.landingpages.{$design_id}.{$language}", [
            'agent' => new Agent(),
            'texts' => $texts,
            'language' => $language,
            'country' => strtoupper($country),
            'design_id' => $design_id,
            'uuid' => (string) Str::uuid(),
            'tuuid' => (string) Str::uuid(),
            'placement' => '',
            'visit_id' => null,
            'binom_click_id' => '',
            'querystring' => request()->getRequestUri(),
            'abtest_design_id' => null,
            'abtestversion' => '1',
            'abtest_active' => false,
            'abtest_used' => false,
            'abtest_variant' => '1',
            'abtest_name' => null,
            'gtmContainerId' => '',
            'countryForConsentVerion54' => [],
            'countryCtaText' => [],
            'optin' => false,
            'optin_texts' => [],
            'traffic_source_config' => [],
            'astrologist' => '',
            'facebook' => null,
            'pixel' => null,
            'campaign_id' => null,
            'domain' => request()->getHost(),
            'countryCode' => strtoupper($country),
            'offer_link' => null,
            'prefill_data' => [],
            'emailDomains' => $config['emailDomains'] ?? [],
            'allowedCounties' => [],
        ]);
    }
}
