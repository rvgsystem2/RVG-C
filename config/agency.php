<?php

// Replace the static collections with models when the CMS is ready.
$content = json_decode(file_get_contents(resource_path('data/agency.json')), true, 512, JSON_THROW_ON_ERROR);
$content['static_mode'] = env('AGENCY_STATIC_CONTENT', true);
$content['live_catalog'] = env('AGENCY_LIVE_CATALOG', true);
return $content;
