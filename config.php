<?php

require_once __DIR__ . '/vendor/autoload.php';

if (!class_exists(Google_Client::class)) {
    die(
        'Google API Client library is not installed. ' .
        'From the project root, run: composer require "google/apiclient:^1.1" --with-all-dependencies'
    );
}

$client = new Google_Client();

// $client->setClientId("");
// $client->setClientSecret("");
$client->setRedirectUri("http://localhost/google/google-callback.php");

$client->addScope("email");
$client->addScope("profile");

?>