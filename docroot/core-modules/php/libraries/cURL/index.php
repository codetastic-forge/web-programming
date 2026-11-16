<?php

// Initialize a cURL session.
$ch = curl_init();

// The URL to get the webpage contents from.
$url = "http://lamp.docksal.site/projects/website";

// Grab URL and pass it to the variable
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_HEADER, true);

// Execute cURL session.
$result = curl_exec($ch);

echo $result;
