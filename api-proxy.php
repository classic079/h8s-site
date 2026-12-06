<?php
/**
 * BTC Stalker API Proxy
 * Securely proxies external API calls to hide keys
 */

// Enable CORS for same-origin requests
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');
header('Cache-Control: public, max-age=60'); // Cache for 1 minute

require_once __DIR__ . '/includes/bootstrap.php';

// API keys stay on the server. Set them in the environment or includes/secrets.php.
define('TWELVE_API_KEY', h8s_secret('TWELVE_API_KEY'));
define('OIL_API_KEY', h8s_secret('OIL_API_KEY'));
define('WEATHER_API_KEY', h8s_secret('WEATHER_API_KEY'));

// Get the requested endpoint
$endpoint = $_GET['endpoint'] ?? '';

// Rate limiting (simple cache to prevent abuse)
$cacheDir = sys_get_temp_dir() . '/btc_stalker_cache/';
if (!is_dir($cacheDir)) {
    mkdir($cacheDir, 0755, true);
}

function getCacheFile($key) {
    global $cacheDir;
    return $cacheDir . md5($key) . '.json';
}

function getCache($key, $ttl = 60) {
    $file = getCacheFile($key);
    if (file_exists($file) && (time() - filemtime($file)) < $ttl) {
        return json_decode(file_get_contents($file), true);
    }
    return null;
}

function setCache($key, $data) {
    $file = getCacheFile($key);
    file_put_contents($file, json_encode($data));
}

function fetchWithCache($url, $headers = [], $ttl = 60) {
    $cacheKey = $url . json_encode($headers);

    // Check cache first
    $cached = getCache($cacheKey, $ttl);
    if ($cached !== null) {
        return $cached;
    }

    // Fetch from API
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);

    if (!empty($headers)) {
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    }

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode === 200 && $response) {
        $data = json_decode($response, true);
        setCache($cacheKey, $data);
        return $data;
    }

    return null;
}

// Route requests
switch ($endpoint) {
    case 'gold':
        // Fetch gold price from TwelveData
        // Cache for 30 minutes to conserve API quota
        // 30 min cache = ~1,440 requests/month
        $data = fetchWithCache(
            "https://api.twelvedata.com/price?symbol=XAU/USD&apikey=" . TWELVE_API_KEY,
            [],
            1800 // Cache for 30 minutes
        );

        if ($data) {
            echo json_encode($data);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to fetch gold price']);
        }
        break;

    case 'oil':
        // Fetch oil price from OilPriceAPI
        // Cache for 1 hour to stay within free tier limit (1000 requests/month)
        // 1 hour cache = ~720 requests/month (well under limit)
        $data = fetchWithCache(
            "https://api.oilpriceapi.com/v1/prices/latest",
            [
                "Authorization: Token " . OIL_API_KEY,
                "Content-Type: application/json"
            ],
            3600 // Cache for 1 hour
        );

        if ($data) {
            echo json_encode($data);
        } else {
            // Return success with unavailable flag instead of 500 error
            // API quota likely exceeded, resets monthly
            echo json_encode([
                'available' => false,
                'message' => 'Oil price temporarily unavailable (API quota)'
            ]);
        }
        break;

    case 'weather':
        // Fetch weather from OpenWeather
        $zip = $_GET['zip'] ?? '01002';
        $type = $_GET['type'] ?? 'current'; // 'current' or 'forecast'

        if ($type === 'forecast') {
            $url = "https://api.openweathermap.org/data/2.5/forecast?zip={$zip},US&units=imperial&appid=" . WEATHER_API_KEY;
        } else {
            $url = "https://api.openweathermap.org/data/2.5/weather?zip={$zip},US&units=imperial&appid=" . WEATHER_API_KEY;
        }

        $data = fetchWithCache($url, [], 600); // Cache for 10 minutes

        if ($data) {
            echo json_encode($data);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to fetch weather']);
        }
        break;

    default:
        http_response_code(400);
        echo json_encode([
            'error' => 'Invalid endpoint',
            'available' => ['gold', 'oil', 'weather']
        ]);
        break;
}
?>
