<?php

// Loaded from configuration
require_once ('pluginbuilder.php');

$provider = $pluginBuilder->getCustomParamsProvider();

try {
    $variablekeys = $provider->getRequiredParameter('variablekeys');
} catch (Exception $e) {
    exit("Error: Required parameter 'variablekeys' not found.");
}

// Adding - if necessary - CORS headers
$origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : "";
$res = new com_wiris_system_service_HttpResponse();
$pluginBuilder->addCorsHeaders($res, $origin);

header('Content-Type: application/json');

// Given the endpoint is accessible through the browser,
// only expose accepted and risk free keys.
$publicVariableKeys = array(
    'wirispluginperformance',
    'wiriseditormathmlattribute',
    'wiriscustomheaders'
);

if (!is_string($variablekeys)) {
    echo '{"status":"warning","result":{}}';
    exit();
}

$requestedVariableKeys = explode(',', $variablekeys);
foreach ($requestedVariableKeys as $key) {
    if (!in_array($key, $publicVariableKeys, true)) {
        echo '{"status":"warning","result":{}}';
        exit();
    }
}

echo $pluginBuilder->getConfiguration()->getJsonConfiguration($variablekeys);
