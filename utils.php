<?php
function getAppUrl() {
    // Get the protocol (HTTP or HTTPS)
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";

    // Get the server name (domain or IP)
    $host = $_SERVER['HTTP_HOST'];

    // Get the script name and remove the script file to get the base path
    $script = $_SERVER['SCRIPT_NAME'];
    $path = dirname($script);

    // Construct the full app URL
    $appUrl = $protocol . $host . $path;

    // Ensure the trailing slash
    return rtrim($appUrl, '/') . '/';
}

?>
