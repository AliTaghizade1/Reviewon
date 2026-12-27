<?php
// config/app.php — base URL for links in emails (supports XAMPP subfolders)

function app_base_url(): string
{
    // Set this explicitly in production, especially when behind a reverse proxy.
    $configuredUrl = getenv('REVIEWON_BASE_URL');
    if ($configuredUrl === false || $configuredUrl === '') {
        $localConfigFile = __DIR__ . '/app.local.php';
        $localConfig = is_readable($localConfigFile) ? require $localConfigFile : [];

        if (!is_array($localConfig)) {
            throw new RuntimeException('Application configuration file must return an array.');
        }

        $configuredUrl = $localConfig['base_url'] ?? '';
    }

    if ($configuredUrl !== false && $configuredUrl !== '') {
        if (!is_string($configuredUrl)) {
            throw new RuntimeException('Application base URL must be a string.');
        }

        $parts = parse_url($configuredUrl);
        if (
            !filter_var($configuredUrl, FILTER_VALIDATE_URL) ||
            !$parts ||
            !in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true) ||
            empty($parts['host']) ||
            isset($parts['user']) ||
            isset($parts['pass']) ||
            isset($parts['query']) ||
            isset($parts['fragment'])
        ) {
            throw new RuntimeException('REVIEWON_BASE_URL must be an absolute HTTP(S) URL without credentials, query, or fragment.');
        }

        return rtrim($configuredUrl, '/');
    }

    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['SERVER_NAME'] ?? '';
    if ($host === '') {
        throw new RuntimeException('Set REVIEWON_BASE_URL to the application base URL.');
    }

    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    $basePath = rtrim($scriptDir, '/');

    return $scheme . '://' . $host . $basePath;
}
