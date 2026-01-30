<?php

use Ramsey\Uuid\Uuid;

require 'vendor/autoload.php';


PostHog\PostHog::init(
    'phc_ra0Z6bubceWTh1NTP8qx9lskIbopvtjeKNwi9fcCH8t',
    ['host' => 'https://us.i.posthog.com']
);

try {
    $id = Uuid::uuid4()->toString();
    $id = "bla";
    $bla = PostHog\PostHog::getFeatureFlag('funnel-experiment-feature-flag', $id);
    switch ($bla) {
        case "test-1" :
        case "test-2" :
        {
            print "this is test - $bla\n";
            break;
        }
        default:
        {
            print "this is non test - $bla\n";
            break;
        }
    }
} catch (Exception $e) {
    print "this is an error";
}


