<?php
/**
 * Simple Weather Station Web App
 * Displays weather information from database stations
 */

// Assuming you have jf framework and database connection set up
require_once __DIR__ . '/vendor/jf/autoload.php';

class WeatherApp
{
    const TABLE_NAME = 'weather_stations';
    
    /**
     * Function to fetch station data
     *
     * @param int $id Station Id
     *
     * @return array    Result of database query
     */
    private function getWeatherInfo($id = null)
    {
        if ($id === null) {
            return \jf::SQL("SELECT station, name, temperature, humidity, pressure, wind_speed, location, wind_direction, last_updated FROM ".self::TABLE_NAME);
        } else {
            return \jf::SQL("SELECT station, name, temperature, humidity, pressure, wind_speed, location, wind_direction, last_updated FROM ".self::TABLE_NAME. " WHERE station = ?", [$id]);
        }
    }
    
    /**
     * Display all weather stations
     */
    public function displayAllStations()
    {
        $stations = $this->getWeatherInfo();
        
        echo '<div class="weather-grid">';
        if ($stations && count($stations) > 0) {
            foreach ($stations as $station) {
                $this->renderStationCard($station);
            }
        } else {
            echo '<p class="no-data">No weather stations found.</p>';
        }
        echo '</div>';
    }
    
    /**
     * Display single weather station
     */
    public function displayStation($id)
    {
        $station = $this->getWeatherInfo($id);
        
        if ($station && count($station) > 0) {
            echo '<div class="station-detail">';
            $this->renderStationDetail($station[0]);
            echo '</div>';
        } else {
            echo '<p class="error">Weather station not found.</p>';
        }
    }
    
    /**
     * Render a station card for grid view
     */
    private function renderStationCard($station)
    {
        echo '<div class="station-card">';
        echo '<h3>' . htmlspecialchars($station['name'] ?? 'Unknown Station') . '</h3>';
        echo '<p class="station-id">Station ID: ' . htmlspecialchars($station['station'] ?? 'N/A') . '</p>';
        echo '<div class="weather-info">';
        echo '<p><strong>Temperature:</strong> ' . htmlspecialchars($station['temperature'] ?? 'N/A') . '°C</p>';
        echo '<p><strong>Humidity:</strong> ' . htmlspecialchars($station['humidity'] ?? 'N/A') . '%</p>';
        echo '<p><strong>Pressure:</strong> ' . htmlspecialchars($station['pressure'] ?? 'N/A') . ' hPa</p>';
        echo '<p><strong>Wind Speed:</strong> ' . htmlspecialchars($station['wind_speed'] ?? 'N/A') . ' km/h</p>';
        echo '</div>';
        echo '<a href="?station=' . urlencode($station['station']) . '" class="btn">View Details</a>';
        echo '</div>';
    }
    
    /**
     * Render detailed station view
     */
    private function renderStationDetail($station)
    {
        echo '<h2>' . htmlspecialchars($station['name'] ?? 'Unknown Station') . '</h2>';
        echo '<div class="detail-grid">';
        echo '<div class="detail-item"><label>Station ID:</label><span>' . htmlspecialchars($station['station'] ?? 'N/A') . '</span></div>';
        echo '<div class="detail-item"><label>Location:</label><span>' . htmlspecialchars($station['location'] ?? 'N/A') . '</span></div>';
        echo '<div class="detail-item"><label>Temperature:</label><span>' . htmlspecialchars($station['temperature'] ?? 'N/A') . '°C</span></div>';
        echo '<div class="detail-item"><label>Humidity:</label><span>' . htmlspecialchars($station['humidity'] ?? 'N/A') . '%</span></div>';
        echo '<div class="detail-item"><label>Pressure:</label><span>' . htmlspecialchars($station['pressure'] ?? 'N/A') . ' hPa</span></div>';
        echo '<div class="detail-item"><label>Wind Speed:</label><span>' . htmlspecialchars($station['wind_speed'] ?? 'N/A') . ' km/h</span></div>';
        echo '<div class="detail-item"><label>Wind Direction:</label><span>' . htmlspecialchars($station['wind_direction'] ?? 'N/A') . '</span></div>';
        echo '<div class="detail-item"><label>Last Updated:</label><span>' . htmlspecialchars($station['last_updated'] ?? 'N/A') . '</span></div>';
        echo '</div>';
        echo '<a href="?" class="btn">← Back to All Stations</a>';
    }
}

// Initialize the app
$weatherApp = new WeatherApp();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather Station Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        
        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
            font-size: 2.5em;
        }
        
        .weather-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .station-card {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            border-radius: 8px;
            padding: 20px;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .station-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        
        .station-card h3 {
            color: #333;
            margin-bottom: 10px;
            font-size: 1.5em;
        }
        
        .station-id {
            color: #666;
            font-size: 0.9em;
            margin-bottom: 15px;
        }
        
        .weather-info {
            margin: 15px 0;
        }
        
        .weather-info p {
            margin: 8px 0;
            color: #444;
        }
        
        .btn {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 10px;
            transition: background 0.3s;
        }
        
        .btn:hover {
            background: #5568d3;
        }
        
        .station-detail {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
        }
        
        .station-detail h2 {
            color: #333;
            margin-bottom: 20px;
            font-size: 2em;
        }
        
        .detail-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }
        
        .detail-item {
            background: white;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #667eea;
        }
        
        .detail-item label {
            font-weight: bold;
            color: #666;
            display: block;
            margin-bottom: 5px;
        }
        
        .detail-item span {
            color: #333;
            font-size: 1.1em;
        }
        
        .no-data, .error {
            text-align: center;
            padding: 40px;
            color: #666;
            font-size: 1.2em;
        }
        
        .error {
            color: #d9534f;
        }
        
        .refresh-btn {
            float: right;
            background: #28a745;
        }
        
        .refresh-btn:hover {
            background: #218838;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🌤️ Weather Station Dashboard</h1>
        <a href="?" class="btn refresh-btn">Refresh</a>
        
        <?php
        // Check if viewing a specific station
        if (isset($_GET['station']) && is_numeric($_GET['station'])) {
            $weatherApp->displayStation((int)$_GET['station']);
        } else {
            $weatherApp->displayAllStations();
        }
        ?>
    </div>
</body>
</html>
