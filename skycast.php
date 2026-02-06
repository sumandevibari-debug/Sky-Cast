<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkyCast | Professional Weather</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --secondary: #06b6d4;
            --accent: #8b5cf6;
            --bg-dark: #0f172a;
            --bg-card: rgba(30, 41, 59, 0.7);
            --bg-glass: rgba(255, 255, 255, 0.05);
            --text-primary: #f8fafc;
            --text-secondary: #94a3b8;
            --border: rgba(255, 255, 255, 0.1);
            --shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            --gradient-1: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #06b6d4 100%);
            --gradient-2: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-dark);
            min-height: 100vh;
            color: var(--text-primary);
            overflow-x: hidden;
        }

        /* Animated Background */
        .bg-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background: var(--gradient-2);
        }

        .bg-animation::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle at 20% 80%, rgba(99, 102, 241, 0.15) 0%, transparent 50%),
                        radial-gradient(circle at 80% 20%, rgba(6, 182, 212, 0.15) 0%, transparent 50%),
                        radial-gradient(circle at 40% 40%, rgba(139, 92, 246, 0.1) 0%, transparent 40%);
            animation: bgFloat 20s ease-in-out infinite;
        }

        @keyframes bgFloat {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(30px, -30px) rotate(120deg); }
            66% { transform: translate(-20px, 20px) rotate(240deg); }
        }

        /* Header */
        header {
            padding: 1.5rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            backdrop-filter: blur(20px);
            background: var(--bg-glass);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 1.5rem;
            font-weight: 800;
            background: var(--gradient-1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .logo i {
            font-size: 2rem;
            -webkit-text-fill-color: initial;
            color: var(--primary);
        }

        /* Search Container */
        .search-container {
            display: flex;
            gap: 0.75rem;
            align-items: center;
        }

        .search-box {
            position: relative;
            display: flex;
            align-items: center;
        }

        .search-box input {
            width: 320px;
            padding: 0.875rem 1.25rem;
            padding-left: 3rem;
            border: 1px solid var(--border);
            border-radius: 1rem;
            background: var(--bg-card);
            color: var(--text-primary);
            font-size: 0.95rem;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .search-box input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
        }

        .search-box input::placeholder {
            color: var(--text-secondary);
        }

        .search-box i {
            position: absolute;
            left: 1rem;
            color: var(--text-secondary);
        }

        .btn {
            padding: 0.875rem 1.5rem;
            border: none;
            border-radius: 1rem;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background: var(--gradient-1);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.4);
        }

        .btn-secondary {
            background: var(--bg-card);
            color: var(--text-primary);
            border: 1px solid var(--border);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--primary);
        }

        /* Main Container */
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }

        /* Loading State */
        .loading {
            display: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 400px;
            gap: 1.5rem;
        }

        .loading.active {
            display: flex;
        }

        .spinner {
            width: 60px;
            height: 60px;
            border: 4px solid var(--border);
            border-top-color: var(--primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .loading p {
            color: var(--text-secondary);
            font-size: 1.1rem;
        }

        /* Weather Content */
        .weather-content {
            display: none;
            animation: fadeIn 0.6s ease;
        }

        .weather-content.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Hero Section */
        .hero-section {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        /* Main Weather Card */
        .main-card {
            background: var(--bg-card);
            border-radius: 2rem;
            padding: 2.5rem;
            backdrop-filter: blur(20px);
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
        }

        .main-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-1);
        }

        .location-info {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 2rem;
        }

        .location h2 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .location h2 i {
            color: var(--primary);
        }

        .location p {
            color: var(--text-secondary);
            font-size: 1rem;
        }

        .date-time {
            text-align: right;
        }

        .date-time .time {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
        }

        .date-time .date {
            color: var(--text-secondary);
            font-size: 0.95rem;
        }

        .weather-main {
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        .weather-icon-container {
            width: 150px;
            height: 150px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .weather-icon-container img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            filter: drop-shadow(0 10px 30px rgba(99, 102, 241, 0.3));
        }

        .temperature-info {
            flex: 1;
        }

        .temperature {
            font-size: 5rem;
            font-weight: 800;
            line-height: 1;
            background: var(--gradient-1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .temperature sup {
            font-size: 2rem;
            font-weight: 500;
        }

        .weather-desc {
            font-size: 1.5rem;
            color: var(--text-secondary);
            margin-top: 0.5rem;
            text-transform: capitalize;
        }

        .feels-like {
            margin-top: 0.5rem;
            color: var(--text-secondary);
            font-size: 0.95rem;
        }

        /* Quick Stats */
        .quick-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }

        .stat-card {
            background: var(--bg-card);
            border-radius: 1.5rem;
            padding: 1.5rem;
            backdrop-filter: blur(20px);
            border: 1px solid var(--border);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary);
        }

        .stat-card .icon {
            width: 50px;
            height: 50px;
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .stat-card.humidity .icon { background: rgba(6, 182, 212, 0.2); color: var(--secondary); }
        .stat-card.wind .icon { background: rgba(139, 92, 246, 0.2); color: var(--accent); }
        .stat-card.pressure .icon { background: rgba(99, 102, 241, 0.2); color: var(--primary); }
        .stat-card.visibility .icon { background: rgba(34, 197, 94, 0.2); color: #22c55e; }

        .stat-card .label {
            color: var(--text-secondary);
            font-size: 0.875rem;
            margin-bottom: 0.25rem;
        }

        .stat-card .value {
            font-size: 1.5rem;
            font-weight: 700;
        }

        /* Details Section */
        .details-section {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .detail-card {
            background: var(--bg-card);
            border-radius: 1.5rem;
            padding: 1.5rem;
            backdrop-filter: blur(20px);
            border: 1px solid var(--border);
            text-align: center;
            transition: all 0.3s ease;
        }

        .detail-card:hover {
            transform: translateY(-3px);
            border-color: var(--primary);
        }

        .detail-card i {
            font-size: 1.75rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .detail-card .label {
            color: var(--text-secondary);
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
        }

        .detail-card .value {
            font-size: 1.25rem;
            font-weight: 700;
        }

        /* Forecast Section */
        .forecast-section {
            background: var(--bg-card);
            border-radius: 2rem;
            padding: 2rem;
            backdrop-filter: blur(20px);
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .section-header h3 {
            font-size: 1.25rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .section-header h3 i {
            color: var(--primary);
        }

        .forecast-tabs {
            display: flex;
            gap: 0.5rem;
        }

        .tab-btn {
            padding: 0.5rem 1rem;
            border: 1px solid var(--border);
            background: transparent;
            color: var(--text-secondary);
            border-radius: 0.75rem;
            cursor: pointer;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .tab-btn.active {
            background: var(--gradient-1);
            color: white;
            border-color: transparent;
        }

        .tab-btn:hover:not(.active) {
            border-color: var(--primary);
            color: var(--text-primary);
        }

        /* Hourly Forecast */
        .hourly-forecast {
            display: flex;
            gap: 1rem;
            overflow-x: auto;
            padding-bottom: 1rem;
            scrollbar-width: thin;
            scrollbar-color: var(--primary) var(--bg-dark);
        }

        .hourly-forecast::-webkit-scrollbar {
            height: 6px;
        }

        .hourly-forecast::-webkit-scrollbar-track {
            background: var(--bg-dark);
            border-radius: 3px;
        }

        .hourly-forecast::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 3px;
        }

        .hour-item {
            min-width: 90px;
            text-align: center;
            padding: 1rem;
            background: var(--bg-glass);
            border-radius: 1rem;
            border: 1px solid var(--border);
            transition: all 0.3s ease;
        }

        .hour-item:hover {
            background: rgba(99, 102, 241, 0.1);
            border-color: var(--primary);
        }

        .hour-item .time {
            font-size: 0.875rem;
            color: var(--text-secondary);
            margin-bottom: 0.5rem;
        }

        .hour-item img {
            width: 50px;
            height: 50px;
            margin: 0.5rem 0;
        }

        .hour-item .temp {
            font-size: 1.1rem;
            font-weight: 700;
        }

        /* Daily Forecast */
        .daily-forecast {
            display: none;
        }

        .daily-forecast.active {
            display: block;
        }

        .day-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 1.5rem;
            background: var(--bg-glass);
            border-radius: 1rem;
            margin-bottom: 0.75rem;
            border: 1px solid var(--border);
            transition: all 0.3s ease;
        }

        .day-item:hover {
            background: rgba(99, 102, 241, 0.1);
            border-color: var(--primary);
        }

        .day-item:last-child {
            margin-bottom: 0;
        }

        .day-item .day-name {
            font-weight: 600;
            width: 100px;
        }

        .day-item .day-icon {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex: 1;
        }

        .day-item .day-icon img {
            width: 40px;
            height: 40px;
        }

        .day-item .condition {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        .day-item .temps {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .day-item .high {
            font-weight: 700;
        }

        .day-item .low {
            color: var(--text-secondary);
        }

        /* Error Message */
        .error-message {
            display: none;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #ef4444;
            padding: 1rem 1.5rem;
            border-radius: 1rem;
            margin-bottom: 1.5rem;
            align-items: center;
            gap: 0.75rem;
        }

        .error-message.active {
            display: flex;
        }

        /* Initial State */
        .initial-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 500px;
            text-align: center;
        }

        .initial-state .icon {
            font-size: 6rem;
            color: var(--primary);
            margin-bottom: 1.5rem;
            opacity: 0.5;
        }

        .initial-state h2 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
        }

        .initial-state p {
            color: var(--text-secondary);
            max-width: 400px;
            line-height: 1.6;
        }

        /* Sun Position */
        .sun-position {
            background: var(--bg-glass);
            border-radius: 1.5rem;
            padding: 1.5rem;
            margin-top: 1.5rem;
        }

        .sun-position h4 {
            font-size: 1rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .sun-position h4 i {
            color: #f59e0b;
        }

        .sun-graph {
            position: relative;
            height: 100px;
            overflow: hidden;
        }

        .sun-arc {
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 200px;
            height: 100px;
            border: 3px dashed rgba(245, 158, 11, 0.3);
            border-bottom: none;
            border-radius: 100px 100px 0 0;
        }

        .sun-icon {
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 30px;
            height: 30px;
            background: linear-gradient(135deg, #f59e0b, #f97316);
            border-radius: 50%;
            box-shadow: 0 0 20px rgba(245, 158, 11, 0.5);
        }

        .sun-times {
            display: flex;
            justify-content: space-between;
            margin-top: 1rem;
            font-size: 0.875rem;
        }

        .sun-times span {
            color: var(--text-secondary);
        }

        .sun-times strong {
            color: var(--text-primary);
            margin-left: 0.5rem;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .hero-section {
                grid-template-columns: 1fr;
            }

            .details-section {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            header {
                flex-direction: column;
                gap: 1rem;
                padding: 1rem;
            }

            .search-box input {
                width: 250px;
            }

            .container {
                padding: 1rem;
            }

            .temperature {
                font-size: 3.5rem;
            }

            .weather-main {
                flex-direction: column;
                text-align: center;
            }

            .details-section {
                grid-template-columns: 1fr;
            }

            .quick-stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="bg-animation"></div>

    <header>
        <div class="logo">
            <i class="fas fa-cloud-bolt"></i>
            SkyCast
        </div>
        <div class="search-container">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="cityInput" placeholder="Search city..." autocomplete="off">
            </div>
            <button class="btn btn-primary" onclick="searchCity()">
                <i class="fas fa-search"></i>
                Search
            </button>
            <button class="btn btn-secondary" onclick="getLocation()">
                <i class="fas fa-location-arrow"></i>
                My Location
            </button>
        </div>
    </header>

    <div class="container">
        <div class="error-message" id="errorMessage">
            <i class="fas fa-exclamation-circle"></i>
            <span id="errorText">Unable to fetch weather data. Please try again.</span>
        </div>

        <div class="loading" id="loading">
            <div class="spinner"></div>
            <p>Fetching weather data...</p>
        </div>

        <div class="initial-state" id="initialState">
            <div class="icon">
                <i class="fas fa-cloud-sun"></i>
            </div>
            <h2>Welcome to SkyCast</h2>
            <p>Search for a city or use your current location to get real-time weather updates and forecasts.</p>
        </div>

        <div class="weather-content" id="weatherContent">
            <div class="hero-section">
                <div class="main-card">
                    <div class="location-info">
                        <div class="location">
                            <h2><i class="fas fa-map-marker-alt"></i> <span id="cityName">--</span></h2>
                            <p id="countryName">--</p>
                        </div>
                        <div class="date-time">
                            <div class="time" id="currentTime">--:--</div>
                            <div class="date" id="currentDate">--</div>
                        </div>
                    </div>
                    <div class="weather-main">
                        <div class="weather-icon-container">
                            <img id="weatherIcon" src="" alt="Weather Icon">
                        </div>
                        <div class="temperature-info">
                            <div class="temperature"><span id="temperature">--</span><sup>°C</sup></div>
                            <div class="weather-desc" id="weatherDesc">--</div>
                            <div class="feels-like">Feels like <span id="feelsLike">--</span>°C</div>
                        </div>
                    </div>

                    <div class="sun-position">
                        <h4><i class="fas fa-sun"></i> Sun Position</h4>
                        <div class="sun-graph">
                            <div class="sun-arc"></div>
                            <div class="sun-icon"></div>
                        </div>
                        <div class="sun-times">
                            <div>
                                <span>Sunrise</span>
                                <strong id="sunrise">--:--</strong>
                            </div>
                            <div>
                                <span>Sunset</span>
                                <strong id="sunset">--:--</strong>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="quick-stats">
                    <div class="stat-card humidity">
                        <div class="icon"><i class="fas fa-droplet"></i></div>
                        <div class="label">Humidity</div>
                        <div class="value" id="humidity">--%</div>
                    </div>
                    <div class="stat-card wind">
                        <div class="icon"><i class="fas fa-wind"></i></div>
                        <div class="label">Wind Speed</div>
                        <div class="value" id="windSpeed">-- km/h</div>
                    </div>
                    <div class="stat-card pressure">
                        <div class="icon"><i class="fas fa-gauge"></i></div>
                        <div class="label">Pressure</div>
                        <div class="value" id="pressure">-- hPa</div>
                    </div>
                    <div class="stat-card visibility">
                        <div class="icon"><i class="fas fa-eye"></i></div>
                        <div class="label">Visibility</div>
                        <div class="value" id="visibility">-- km</div>
                    </div>
                </div>
            </div>

            <div class="details-section">
                <div class="detail-card">
                    <i class="fas fa-temperature-high"></i>
                    <div class="label">Max Temp</div>
                    <div class="value" id="maxTemp">--°C</div>
                </div>
                <div class="detail-card">
                    <i class="fas fa-temperature-low"></i>
                    <div class="label">Min Temp</div>
                    <div class="value" id="minTemp">--°C</div>
                </div>
                <div class="detail-card">
                    <i class="fas fa-compass"></i>
                    <div class="label">Wind Direction</div>
                    <div class="value" id="windDir">--°</div>
                </div>
                <div class="detail-card">
                    <i class="fas fa-cloud"></i>
                    <div class="label">Cloud Cover</div>
                    <div class="value" id="cloudCover">--%</div>
                </div>
            </div>

            <div class="forecast-section">
                <div class="section-header">
                    <h3><i class="fas fa-calendar-alt"></i> Forecast</h3>
                    <div class="forecast-tabs">
                        <button class="tab-btn active" onclick="switchTab('hourly')">Hourly</button>
                        <button class="tab-btn" onclick="switchTab('daily')">7 Days</button>
                    </div>
                </div>

                <div class="hourly-forecast" id="hourlyForecast">
                    <!-- Hourly items will be inserted here -->
                </div>

                <div class="daily-forecast" id="dailyForecast">
                    <!-- Daily items will be inserted here -->
                </div>
            </div>
        </div>
    </div>

    <script>
        // Weather code to icon mapping (using Open-Meteo WMO codes)
        const weatherIcons = {
            0: { icon: 'clear', desc: 'Clear sky' },
            1: { icon: 'cloudy-1', desc: 'Mainly clear' },
            2: { icon: 'cloudy-2', desc: 'Partly cloudy' },
            3: { icon: 'cloudy-3', desc: 'Overcast' },
            45: { icon: 'fog', desc: 'Foggy' },
            48: { icon: 'fog', desc: 'Depositing rime fog' },
            51: { icon: 'rain-1', desc: 'Light drizzle' },
            53: { icon: 'rain-1', desc: 'Moderate drizzle' },
            55: { icon: 'rain-2', desc: 'Dense drizzle' },
            61: { icon: 'rain-2', desc: 'Slight rain' },
            63: { icon: 'rain-3', desc: 'Moderate rain' },
            65: { icon: 'rain-3', desc: 'Heavy rain' },
            71: { icon: 'snow-1', desc: 'Slight snow' },
            73: { icon: 'snow-2', desc: 'Moderate snow' },
            75: { icon: 'snow-3', desc: 'Heavy snow' },
            77: { icon: 'snow-1', desc: 'Snow grains' },
            80: { icon: 'rain-2', desc: 'Slight rain showers' },
            81: { icon: 'rain-3', desc: 'Moderate rain showers' },
            82: { icon: 'rain-3', desc: 'Violent rain showers' },
            85: { icon: 'snow-1', desc: 'Slight snow showers' },
            86: { icon: 'snow-3', desc: 'Heavy snow showers' },
            95: { icon: 'thunder', desc: 'Thunderstorm' },
            96: { icon: 'thunder', desc: 'Thunderstorm with hail' },
            99: { icon: 'thunder', desc: 'Thunderstorm with heavy hail' }
        };

        // SVG Icons
        const svgIcons = {
            'clear': `<svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="20" fill="#fbbf24"/><g stroke="#fbbf24" stroke-width="4" stroke-linecap="round"><line x1="50" y1="10" x2="50" y2="20"/><line x1="50" y1="80" x2="50" y2="90"/><line x1="10" y1="50" x2="20" y2="50"/><line x1="80" y1="50" x2="90" y2="50"/><line x1="22" y1="22" x2="29" y2="29"/><line x1="71" y1="71" x2="78" y2="78"/><line x1="22" y1="78" x2="29" y2="71"/><line x1="71" y1="29" x2="78" y2="22"/></g></svg>`,
            'cloudy-1': `<svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg"><circle cx="65" cy="35" r="15" fill="#fbbf24" opacity="0.8"/><path d="M25 65 Q25 50 40 50 Q45 35 60 40 Q70 30 80 45 Q95 45 95 60 Q95 75 80 75 L30 75 Q15 75 15 60 Q15 50 25 50" fill="#94a3b8"/></svg>`,
            'cloudy-2': `<svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg"><circle cx="70" cy="30" r="12" fill="#fbbf24" opacity="0.6"/><path d="M20 60 Q20 45 35 45 Q40 30 55 35 Q65 25 75 40 Q90 40 90 55 Q90 70 75 70 L25 70 Q10 70 10 55 Q10 45 20 45" fill="#94a3b8"/></svg>`,
            'cloudy-3': `<svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg"><path d="M15 55 Q15 40 30 40 Q35 25 50 30 Q60 20 70 35 Q85 35 85 50 Q85 65 70 65 L20 65 Q5 65 5 50 Q5 40 15 40" fill="#64748b"/></svg>`,
            'fog': `<svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg"><path d="M20 40 Q20 30 35 30 Q40 20 55 25 Q65 15 75 28 Q88 28 88 40" stroke="#94a3b8" stroke-width="4" fill="none" stroke-linecap="round"/><line x1="15" y1="50" x2="85" y2="50" stroke="#94a3b8" stroke-width="4" stroke-linecap="round"/><line x1="20" y1="60" x2="80" y2="60" stroke="#94a3b8" stroke-width="4" stroke-linecap="round"/><line x1="25" y1="70" x2="75" y2="70" stroke="#94a3b8" stroke-width="4" stroke-linecap="round"/></svg>`,
            'rain-1': `<svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg"><path d="M20 50 Q20 35 35 35 Q40 20 55 25 Q65 15 75 30 Q90 30 90 45 Q90 60 75 60 L25 60 Q10 60 10 45 Q10 35 20 35" fill="#64748b"/><line x1="30" y1="65" x2="25" y2="75" stroke="#06b6d4" stroke-width="3" stroke-linecap="round"/><line x1="50" y1="65" x2="45" y2="75" stroke="#06b6d4" stroke-width="3" stroke-linecap="round"/><line x1="70" y1="65" x2="65" y2="75" stroke="#06b6d4" stroke-width="3" stroke-linecap="round"/></svg>`,
            'rain-2': `<svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg"><path d="M20 50 Q20 35 35 35 Q40 20 55 25 Q65 15 75 30 Q90 30 90 45 Q90 60 75 60 L25 60 Q10 60 10 45 Q10 35 20 35" fill="#64748b"/><line x1="25" y1="65" x2="20" y2="78" stroke="#06b6d4" stroke-width="3" stroke-linecap="round"/><line x1="45" y1="65" x2="40" y2="78" stroke="#06b6d4" stroke-width="3" stroke-linecap="round"/><line x1="65" y1="65" x2="60" y2="78" stroke="#06b6d4" stroke-width="3" stroke-linecap="round"/><line x1="85" y1="65" x2="80" y2="78" stroke="#06b6d4" stroke-width="3" stroke-linecap="round"/></svg>`,
            'rain-3': `<svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg"><path d="M20 50 Q20 35 35 35 Q40 20 55 25 Q65 15 75 30 Q90 30 90 45 Q90 60 75 60 L25 60 Q10 60 10 45 Q10 35 20 35" fill="#475569"/><line x1="20" y1="65" x2="15" y2="82" stroke="#06b6d4" stroke-width="4" stroke-linecap="round"/><line x1="40" y1="65" x2="35" y2="82" stroke="#06b6d4" stroke-width="4" stroke-linecap="round"/><line x1="60" y1="65" x2="55" y2="82" stroke="#06b6d4" stroke-width="4" stroke-linecap="round"/><line x1="80" y1="65" x2="75" y2="82" stroke="#06b6d4" stroke-width="4" stroke-linecap="round"/></svg>`,
            'snow-1': `<svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg"><path d="M20 50 Q20 35 35 35 Q40 20 55 25 Q65 15 75 30 Q90 30 90 45 Q90 60 75 60 L25 60 Q10 60 10 45 Q10 35 20 35" fill="#64748b"/><circle cx="30" cy="70" r="3" fill="white"/><circle cx="50" cy="75" r="3" fill="white"/><circle cx="70" cy="70" r="3" fill="white"/></svg>`,
            'snow-2': `<svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg"><path d="M20 50 Q20 35 35 35 Q40 20 55 25 Q65 15 75 30 Q90 30 90 45 Q90 60 75 60 L25 60 Q10 60 10 45 Q10 35 20 35" fill="#64748b"/><circle cx="25" cy="70" r="3" fill="white"/><circle cx="45" cy="75" r="3" fill="white"/><circle cx="65" cy="78" r="3" fill="white"/><circle cx="85" cy="70" r="3" fill="white"/></svg>`,
            'snow-3': `<svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg"><path d="M20 50 Q20 35 35 35 Q40 20 55 25 Q65 15 75 30 Q90 30 90 45 Q90 60 75 60 L25 60 Q10 60 10 45 Q10 35 20 35" fill="#475569"/><circle cx="20" cy="70" r="4" fill="white"/><circle cx="40" cy="78" r="4" fill="white"/><circle cx="60" cy="82" r="4" fill="white"/><circle cx="80" cy="78" r="4" fill="white"/></svg>`,
            'thunder': `<svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg"><path d="M20 50 Q20 35 35 35 Q40 20 55 25 Q65 15 75 30 Q90 30 90 45 Q90 60 75 60 L25 60 Q10 60 10 45 Q10 35 20 35" fill="#475569"/><polygon points="55,60 45,75 55,75 50,90 65,72 55,72" fill="#fbbf24"/></svg>`
        };

        function getIconSvg(code) {
            const weather = weatherIcons[code] || weatherIcons[0];
            return svgIcons[weather.icon] || svgIcons['clear'];
        }

        function getWeatherDesc(code) {
            return weatherIcons[code]?.desc || 'Unknown';
        }

        let currentLat = null;
        let currentLon = null;

        // Initialize
        document.addEventListener('DOMContentLoaded', () => {
            updateDateTime();
            setInterval(updateDateTime, 1000);
            
            // Check for saved location
            const savedLat = localStorage.getItem('weatherLat');
            const savedLon = localStorage.getItem('weatherLon');
            const savedCity = localStorage.getItem('weatherCity');
            
            if (savedLat && savedLon) {
                currentLat = savedLat;
                currentLon = savedLon;
                fetchWeatherData(savedLat, savedLon, savedCity);
            }
        });

        function updateDateTime() {
            const now = new Date();
            document.getElementById('currentTime').textContent = now.toLocaleTimeString('en-US', { 
                hour: '2-digit', 
                minute: '2-digit' 
            });
            document.getElementById('currentDate').textContent = now.toLocaleDateString('en-US', { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            });
        }

        function getLocation() {
            if (navigator.geolocation) {
                showLoading();
                navigator.geolocation.getCurrentPosition(
                    position => {
                        currentLat = position.coords.latitude;
                        currentLon = position.coords.longitude;
                        localStorage.setItem('weatherLat', currentLat);
                        localStorage.setItem('weatherLon', currentLon);
                        fetchWeatherData(currentLat, currentLon);
                    },
                    error => {
                        hideLoading();
                        showError('Unable to get your location. Please search for a city manually.');
                    }
                );
            } else {
                showError('Geolocation is not supported by your browser.');
            }
        }

        function searchCity() {
            const city = document.getElementById('cityInput').value.trim();
            if (!city) {
                showError('Please enter a city name.');
                return;
            }
            showLoading();
            
            // Use Open-Meteo Geocoding API
            fetch(`https://geocoding-api.open-meteo.com/v1/search?name=${encodeURIComponent(city)}&count=1&language=en&format=json`)
                .then(response => response.json())
                .then(data => {
                    if (data.results && data.results.length > 0) {
                        const result = data.results[0];
                        currentLat = result.latitude;
                        currentLon = result.longitude;
                        localStorage.setItem('weatherLat', currentLat);
                        localStorage.setItem('weatherLon', currentLon);
                        localStorage.setItem('weatherCity', result.name);
                        fetchWeatherData(currentLat, currentLon, result.name);
                    } else {
                        hideLoading();
                        showError('City not found. Please try again.');
                    }
                })
                .catch(error => {
                    hideLoading();
                    showError('Error searching for city. Please try again.');
                });
        }

        function fetchWeatherData(lat, lon, cityName = null) {
            // Fetch current weather and forecast
            const url = `https://api.open-meteo.com/v1/forecast?latitude=${lat}&longitude=${lon}&current=temperature_2m,relative_humidity_2m,apparent_temperature,is_day,precipitation,weather_code,cloud_cover,pressure_msl,wind_speed_10m,wind_direction_10m,visibility&hourly=temperature_2m,weather_code&daily=weather_code,temperature_2m_max,temperature_2m_min,sunrise,sunset&timezone=auto`;
            
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    hideLoading();
                    displayWeatherData(data, cityName);
                })
                .catch(error => {
                    hideLoading();
                    showError('Error fetching weather data. Please try again.');
                });
        }

        function displayWeatherData(data, cityName) {
            document.getElementById('initialState').style.display = 'none';
            document.getElementById('weatherContent').classList.add('active');

            const current = data.current;
            const daily = data.daily;
            const hourly = data.hourly;

            // Location
            if (cityName) {
                document.getElementById('cityName').textContent = cityName;
            } else {
                document.getElementById('cityName').textContent = 'Current Location';
            }
            document.getElementById('countryName').textContent = `Lat: ${data.latitude.toFixed(2)}°, Lon: ${data.longitude.toFixed(2)}°`;

            // Main weather
            document.getElementById('temperature').textContent = Math.round(current.temperature_2m);
            document.getElementById('feelsLike').textContent = Math.round(current.apparent_temperature);
            document.getElementById('weatherDesc').textContent = getWeatherDesc(current.weather_code);
            document.getElementById('weatherIcon').src = 'data:image/svg+xml;base64,' + btoa(getIconSvg(current.weather_code));

            // Stats
            document.getElementById('humidity').textContent = current.relative_humidity_2m + '%';
            document.getElementById('windSpeed').textContent = current.wind_speed_10m + ' km/h';
            document.getElementById('pressure').textContent = current.pressure_msl + ' hPa';
            document.getElementById('visibility').textContent = (current.visibility / 1000).toFixed(1) + ' km';

            // Details
            document.getElementById('maxTemp').textContent = Math.round(daily.temperature_2m_max[0]) + '°C';
            document.getElementById('minTemp').textContent = Math.round(daily.temperature_2m_min[0]) + '°C';
            document.getElementById('windDir').textContent = current.wind_direction_10m + '°';
            document.getElementById('cloudCover').textContent = current.cloud_cover + '%';

            // Sun times
            const sunrise = new Date(daily.sunrise[0]);
            const sunset = new Date(daily.sunset[0]);
            document.getElementById('sunrise').textContent = sunrise.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
            document.getElementById('sunset').textContent = sunset.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });

            // Hourly forecast
            const hourlyContainer = document.getElementById('hourlyForecast');
            hourlyContainer.innerHTML = '';
            const currentHour = new Date().getHours();
            
            for (let i = currentHour; i < currentHour + 24 && i < hourly.time.length; i++) {
                const hourTime = new Date(hourly.time[i]);
                const hourItem = document.createElement('div');
                hourItem.className = 'hour-item';
                hourItem.innerHTML = `
                    <div class="time">${hourTime.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' })}</div>
                    <img src="data:image/svg+xml;base64,${btoa(getIconSvg(hourly.weather_code[i]))}" alt="Weather">
                    <div class="temp">${Math.round(hourly.temperature_2m[i])}°</div>
                `;
                hourlyContainer.appendChild(hourItem);
            }

            // Daily forecast
            const dailyContainer = document.getElementById('dailyForecast');
            dailyContainer.innerHTML = '';
            
            for (let i = 0; i < 7 && i < daily.time.length; i++) {
                const dayDate = new Date(daily.time[i]);
                const dayName = i === 0 ? 'Today' : dayDate.toLocaleDateString('en-US', { weekday: 'long' });
                const dayItem = document.createElement('div');
                dayItem.className = 'day-item';
                dayItem.innerHTML = `
                    <div class="day-name">${dayName}</div>
                    <div class="day-icon">
                        <img src="data:image/svg+xml;base64,${btoa(getIconSvg(daily.weather_code[i]))}" alt="Weather">
                        <span class="condition">${getWeatherDesc(daily.weather_code[i])}</span>
                    </div>
                    <div class="temps">
                        <span class="high">${Math.round(daily.temperature_2m_max[i])}°</span>
                        <span class="low">${Math.round(daily.temperature_2m_min[i])}°</span>
                    </div>
                `;
                dailyContainer.appendChild(dayItem);
            }
        }

        function switchTab(tab) {
            const hourlyBtn = document.querySelector('.tab-btn:nth-child(1)');
            const dailyBtn = document.querySelector('.tab-btn:nth-child(2)');
            const hourlyForecast = document.getElementById('hourlyForecast');
            const dailyForecast = document.getElementById('dailyForecast');

            if (tab === 'hourly') {
                hourlyBtn.classList.add('active');
                dailyBtn.classList.remove('active');
                hourlyForecast.style.display = 'flex';
                dailyForecast.classList.remove('active');
            } else {
                hourlyBtn.classList.remove('active');
                dailyBtn.classList.add('active');
                hourlyForecast.style.display = 'none';
                dailyForecast.classList.add('active');
            }
        }

        function showLoading() {
            document.getElementById('loading').classList.add('active');
            document.getElementById('weatherContent').classList.remove('active');
            document.getElementById('initialState').style.display = 'none';
            hideError();
        }

        function hideLoading() {
            document.getElementById('loading').classList.remove('active');
        }

        function showError(message) {
            const errorEl = document.getElementById('errorMessage');
            document.getElementById('errorText').textContent = message;
            errorEl.classList.add('active');
            setTimeout(hideError, 5000);
        }

        function hideError() {
            document.getElementById('errorMessage').classList.remove('active');
        }

        // Enter key search
        document.getElementById('cityInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                searchCity();
            }
        });
    </script>
</body>
</html>