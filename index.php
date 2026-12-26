<?php
date_default_timezone_set('Africa/Addis_Ababa');

$currentDate = date('l, d F Y', time() - 0);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SmartCure | Group 66</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <script src="assets/js/app.js" defer></script>
</head>

<body>

<div class="app-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">

        <div class="brand">
            <div class="brand-icon">SC</div>

            <div class="brand-text">
                <h2>SmartCure</h2>
                <span>GROUP 66 · IETP</span>
            </div>
        </div>

        <div class="sidebar-label">WORKSPACE</div>

        <nav class="navigation">

            <a href="#dashboard" class="nav-link active">
                <span class="nav-icon">⌂</span>
                <span>Overview</span>
            </a>

            <a href="#monitoring" class="nav-link">
                <span class="nav-icon">◉</span>
                <span>Live Monitoring</span>
            </a>

            <a href="#curing" class="nav-link">
                <span class="nav-icon">≈</span>
                <span>Curing Management</span>
            </a>

            <a href="#maturity" class="nav-link">
                <span class="nav-icon">⌁</span>
                <span>Maturity Analysis</span>
            </a>

            <a href="#reports" class="nav-link">
                <span class="nav-icon">▤</span>
                <span>Reports & History</span>
            </a>

            <a href="#system" class="nav-link">
                <span class="nav-icon">⚙</span>
                <span>System Information</span>
            </a>

        </nav>

        <div class="sidebar-bottom">

            <div class="connection-card">
                <div class="connection-heading">
                    <span class="status-dot waiting"></span>
                    <span>System status</span>
                </div>

                <strong>Awaiting Arduino</strong>
                <p>Hardware connection has not been established yet.</p>
            </div>

           <div class="sidebar-footer">
    <span>AASTU · IETP</span>
</div>

        </div>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- TOPBAR -->
        <header class="topbar">

           <div class="topbar-left">
              <button class="menu-button" id="menuButton">☰</button>

            <div>
        <h3 id="topbarTitle">Overview</h3>
    </div>
</div>

            <div class="topbar-right">

                <div class="topbar-date">
                    <span class="date-icon">▦</span>
                    <?php echo htmlspecialchars($currentDate); ?>
                </div>

                <div class="topbar-status">
                    <span class="status-dot waiting"></span>
                    Offline
                </div>

                <div class="profile">
                    <div class="profile-avatar">66</div>
                    <div class="profile-info">
                        <strong>Group 66</strong>
                        <span>IETP Project</span>
                    </div>
                </div>

            </div>

        </header>


        <div class="content-wrapper">


            <!-- ================= OVERVIEW ================= -->
            <section class="page-section" id="dashboard">

                <div class="welcome-banner">

                    <div class="welcome-content">
                        <div class="eyebrow">
                            <span class="eyebrow-line"></span>
                            INTELLIGENT CONCRETE CURING
                        </div>

                        <h1>Concrete care,<br>made <span>smarter.</span></h1>

                        <p>
                            Monitor concrete curing conditions, track watering
                            activities, and understand concrete maturity through
                            a connected smart monitoring system.
                        </p>

                        <a href="#monitoring" class="primary-button">
                            Explore monitoring <span>→</span>
                        </a>
                    </div>

                    <div class="welcome-visual">
                        <div class="water-circle circle-one"></div>
                        <div class="water-circle circle-two"></div>
                        <div class="water-circle circle-three"></div>

                        <div class="visual-center">
                            <div class="visual-drop">💧</div>
                            <strong>SMART</strong>
                            <span>CURING SYSTEM</span>
                        </div>

                        <div class="visual-tag tag-one">01 · MONITOR</div>
                        <div class="visual-tag tag-two">02 · CURE</div>
                        <div class="visual-tag tag-three">03 · ANALYZE</div>
                    </div>

                </div>


                <div class="section-heading">
                    <div>
                        <span class="section-kicker">SYSTEM OVERVIEW</span>
                        <h2>At a glance</h2>
                        <p>Current operating information from the smart curing system.</p>
                    </div>

                    <span class="live-label">
                        <span class="status-dot waiting"></span>
                        Waiting for data
                    </span>
                </div>


                <div class="stats-grid">

                    <div class="stat-card">
                        <div class="stat-top">
                            <span class="stat-icon blue">🌡</span>
                            <span class="stat-caption">TEMPERATURE</span>
                        </div>

                        <div class="stat-value">-- <small>°C</small></div>
                        <p>Concrete temperature</p>

                        <div class="stat-bottom">
                            <span class="small-status">No sensor data</span>
                        </div>
                    </div>


                    <div class="stat-card">
                        <div class="stat-top">
                            <span class="stat-icon aqua">💧</span>
                            <span class="stat-caption">MOISTURE</span>
                        </div>

                        <div class="stat-value">-- <small></small></div>
                        <p>Moisture sensor reading</p>

                        <div class="stat-bottom">
                            <span class="small-status">Awaiting calibration</span>
                        </div>
                    </div>


                    <div class="stat-card">
                        <div class="stat-top">
                            <span class="stat-icon teal">◉</span>
                            <span class="stat-caption">WATER PUMP</span>
                        </div>

                        <div class="stat-value text-value">Unknown</div>
                        <p>Current pump condition</p>

                        <div class="stat-bottom">
                            <span class="small-status">Not connected</span>
                        </div>
                    </div>


                    <div class="stat-card">
                        <div class="stat-top">
                            <span class="stat-icon purple">⌁</span>
                            <span class="stat-caption">MATURITY INDEX</span>
                        </div>

                        <div class="stat-value">-- <small>°C·h</small></div>
                        <p>Concrete maturity</p>

                        <div class="stat-bottom">
                            <span class="small-status">No recorded history</span>
                        </div>
                    </div>

                </div>


                <div class="overview-grid">

                    <div class="panel">
                        <div class="panel-header">
                            <div>
                                <span class="section-kicker">SYSTEM ACTIVITY</span>
                                <h3>Monitoring summary</h3>
                            </div>
                            <span class="panel-icon">◉</span>
                        </div>

                        <div class="activity-list">

                            <div class="activity-item">
                                <div class="activity-icon blue">⌁</div>
                                <div>
                                    <strong>Temperature monitoring</strong>
                                    <p>Waiting for temperature sensor readings.</p>
                                </div>
                                <span class="activity-status">Pending</span>
                            </div>

                            <div class="activity-item">
                                <div class="activity-icon aqua">💧</div>
                                <div>
                                    <strong>Moisture monitoring</strong>
                                    <p>Waiting for moisture sensor readings.</p>
                                </div>
                                <span class="activity-status">Pending</span>
                            </div>

                            <div class="activity-item">
                                <div class="activity-icon teal">◉</div>
                                <div>
                                    <strong>Automatic watering</strong>
                                    <p>Waiting for controller connection.</p>
                                </div>
                                <span class="activity-status">Pending</span>
                            </div>

                            <div class="activity-item">
                                <div class="activity-icon purple">⌁</div>
                                <div>
                                    <strong>Maturity calculation</strong>
                                    <p>Available after temperature data collection.</p>
                                </div>
                                <span class="activity-status">Pending</span>
                            </div>

                        </div>
                    </div>


                    <div class="panel project-panel">
                        <span class="section-kicker">ABOUT THE PROJECT</span>
                        <h3>Smarter concrete curing</h3>

                        <p>
                            The system is designed to monitor concrete curing
                            conditions and support controlled watering using
                            sensor readings and an automated controller.
                        </p>

                        <div class="project-feature">
                            <span>01</span>
                            <div>
                                <strong>Real-time monitoring</strong>
                                <p>Temperature and moisture observations.</p>
                            </div>
                        </div>

                        <div class="project-feature">
                            <span>02</span>
                            <div>
                                <strong>Automated curing</strong>
                                <p>Controlled water delivery through misting nozzles.</p>
                            </div>
                        </div>

                        <div class="project-feature">
                            <span>03</span>
                            <div>
                                <strong>Maturity analysis</strong>
                                <p>Temperature-based maturity estimation.</p>
                            </div>
                        </div>

                    </div>

                </div>

            </section>



            <!-- ================= MONITORING ================= -->
            <section class="page-section" id="monitoring">

                <div class="section-heading">
                    <div>
                        <span class="section-kicker"><h2>SENSOR DATA</h2></span>
                       
                        <p>Observe the environmental conditions of the concrete.</p>
                    </div>

                    <span class="live-label">
                        <span class="status-dot waiting"></span>
                        No active connection
                    </span>
                </div>


                <div class="monitoring-grid">

                    <div class="monitor-card">
                        <div class="monitor-heading">
                            <div class="stat-icon blue">🌡</div>
                            <div>
                                <h3>Temperature</h3>
                                <p>Concrete temperature sensor</p>
                            </div>
                        </div>

                        <div class="monitor-reading">-- <small>°C</small></div>
                        <div class="chart-placeholder">
                            <div class="chart-grid-lines"></div>
                            <div class="chart-empty">
                                <span>⌁</span>
                                <strong>No temperature history</strong>
                                <p>Readings will appear here after Arduino integration.</p>
                            </div>
                        </div>
                        <div class="chart-footer">
                            <span>Historical temperature</span>
                            <span>Waiting for data</span>
                        </div>
                    </div>


                    <div class="monitor-card">
                        <div class="monitor-heading">
                            <div class="stat-icon aqua">💧</div>
                            <div>
                                <h3>Moisture</h3>
                                <p>Concrete moisture sensor</p>
                            </div>
                        </div>

                        <div class="monitor-reading">-- <small>Reading</small></div>
                        <div class="chart-placeholder">
                            <div class="chart-grid-lines"></div>
                            <div class="chart-empty">
                                <span>≈</span>
                                <strong>No moisture history</strong>
                                <p>Readings will appear here after Arduino integration.</p>
                            </div>
                        </div>
                        <div class="chart-footer">
                            <span>Historical moisture</span>
                            <span>Waiting for data</span>
                        </div>
                    </div>

                </div>


                <div class="panel table-panel">
                    <div class="panel-header">
                        <div>
                            <span class="section-kicker">READING LOG</span>
                            <h3>Recent sensor readings</h3>
                        </div>

                        <span class="table-count">0 records</span>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>DATE & TIME</th>
                                    <th>TEMPERATURE</th>
                                    <th>MOISTURE</th>
                                    <th>CONNECTION</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    <td colspan="4" class="empty-cell">
                                        <div class="empty-state">
                                            <span>▤</span>
                                            <strong>No sensor readings yet</strong>
                                            <p>New records will appear when the hardware begins sending data.</p>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>

            </section>



            <!-- ================= CURING ================= -->
            <section class="page-section" id="curing">

                <div class="section-heading">
                    <div>
                        <span class="section-kicker"><h2>WATER MANAGEMENT</h2></span>
                        
                        <p>Monitor the watering system and curing activities.</p>
                    </div>

                    <span class="live-label">
                        <span class="status-dot waiting"></span>
                        Pump status unknown
                    </span>
                </div>


                <div class="curing-overview">

                    <div class="pump-card">
                        <div class="pump-card-top">
                            <div>
                                <span class="section-kicker">PUMP CONTROL SYSTEM</span>
                                <h3>Water delivery</h3>
                            </div>

                            <div class="pump-symbol">◉</div>
                        </div>

                        <div class="pump-main-status">
                            <div class="pump-ring">
                                <span>◉</span>
                            </div>

                            <div>
                                <strong>Unknown</strong>
                                <p>Waiting for controller information</p>
                            </div>
                        </div>

                        <div class="pump-details">
                            <div>
                                <span>Operating mode</span>
                                <strong>Not available</strong>
                            </div>

                            <div>
                                <span>Last watering</span>
                                <strong>--</strong>
                            </div>

                            <div>
                                <span>Water consumption</span>
                                <strong>--</strong>
                            </div>
                        </div>
                    </div>


                    <div class="nozzle-card">
                        <span class="section-kicker">WATER DISTRIBUTION</span>
                        <h3>Four-nozzle misting arrangement</h3>

                        <p>
                            The proposed system uses four overhead misting
                            nozzles to distribute water across the concrete
                            curing area.
                        </p>

                        <div class="nozzle-layout">
                            <div class="nozzle">N1</div>
                            <div class="nozzle">N2</div>
                            <div class="nozzle">N3</div>
                            <div class="nozzle">N4</div>
                        </div>

                        <div class="nozzle-caption">
                            <span class="status-dot waiting"></span>
                            Nozzle operation has not been verified.
                        </div>
                    </div>

                </div>


                <div class="panel table-panel">
                    <div class="panel-header">
                        <div>
                            <span class="section-kicker">CURING RECORDS</span>
                            <h3>Watering activity history</h3>
                        </div>

                        <span class="table-count">0 events</span>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>DATE & TIME</th>
                                    <th>EVENT</th>
                                    <th>DURATION</th>
                                    <th>WATER USED</th>
                                    <th>STATUS</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    <td colspan="5" class="empty-cell">
                                        <div class="empty-state">
                                            <span>≈</span>
                                            <strong>No watering events recorded</strong>
                                            <p>Watering history will appear after the controller is connected and event logging is implemented.</p>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>


                <div class="information-strip">
                    <span class="strip-icon">ⓘ</span>
                    <div>
                        <strong>Automatic watering logic</strong>
                        <p>
                            The proposed control logic uses moisture thresholds
                            and hysteresis to help prevent rapid pump switching.
                            Actual operation depends on sensor calibration and
                            the finalized controller program.
                        </p>
                    </div>
                </div>

            </section>



            <!-- ================= MATURITY ================= -->
            <section class="page-section" id="maturity">

                <div class="section-heading">
                    <div>
                        <span class="section-kicker"><h2>CONCRETE PERFORMANCE</h2></span>
                        
                        <p>Understand the relationship between temperature, time, and concrete maturity.</p>
                    </div>

                    <span class="live-label">
                        <span class="status-dot waiting"></span>
                        Awaiting temperature data
                    </span>
                </div>


                <div class="maturity-hero">

                    <div>
                        <span class="section-kicker">NURSE–SAUL METHOD</span>
                        <h3>Track the development of concrete maturity.</h3>

                        <p>
                            Concrete maturity is an approach for estimating
                            strength development based on the combined effects
                            of temperature and time.
                        </p>
                    </div>

                    <div class="maturity-value">
                        <span>MATURITY INDEX</span>
                        <strong>--</strong>
                        <small>°C·h</small>
                    </div>

                </div>


                <div class="maturity-grid">

                    <div class="panel formula-panel">
                        <span class="section-kicker">MATHEMATICAL MODEL</span>
                        <h3>Nurse–Saul maturity equation</h3>

                        <div class="formula">
                            M = Σ (T<sub>a</sub> − T<sub>0</sub>) Δt
                        </div>

                        <div class="formula-definitions">

                            <div>
                                <span class="formula-symbol">M</span>
                                <p><strong>Maturity index</strong><br>Accumulated temperature-time factor.</p>
                            </div>

                            <div>
                                <span class="formula-symbol">T<sub>a</sub></span>
                                <p><strong>Average concrete temperature</strong><br>Temperature measured during a time interval.</p>
                            </div>

                            <div>
                                <span class="formula-symbol">T<sub>0</sub></span>
                                <p><strong>Datum temperature</strong><br>Reference temperature used in the calculation.</p>
                            </div>

                            <div>
                                <span class="formula-symbol">Δt</span>
                                <p><strong>Time interval</strong><br>Duration over which the temperature is considered.</p>
                            </div>

                        </div>

                    </div>


                    <div class="panel strength-panel">
                        <span class="section-kicker">STRENGTH ESTIMATION</span>
                        <h3>Estimated concrete strength</h3>

                        <div class="strength-placeholder">
                            <div class="strength-circle">
                                <span>--</span>
                                <small>MPa</small>
                            </div>
                        </div>

                        <strong class="strength-waiting">Not yet available</strong>

                        <p>
                            Strength estimation requires a calibration
                            relationship between maturity and measured
                            concrete strength for the actual mix.
                        </p>
                    </div>

                </div>


                <div class="information-strip">
                    <span class="strip-icon">ⓘ</span>
                    <div>
                        <strong>Important calculation limitation</strong>
                        <p>
                            A maturity index alone is not a direct strength
                            measurement. The datum temperature, sampling
                            interval, and experimental strength calibration
                            must be established before reporting estimated
                            concrete strength.
                        </p>
                    </div>
                </div>

            </section>



            <!-- ================= REPORTS ================= -->
            <section class="page-section" id="reports">

                <div class="section-heading">
                    <div>
                        <span class="section-kicker"><h2>DATA MANAGEMENT</h2></span>
                       
                        <p>Review recorded measurements and curing activities.</p>
                    </div>

                    <button class="secondary-button" id="exportButton">
                        ↓ Export CSV
                    </button>
                </div>


                <div class="report-summary-grid">

                    <div class="report-summary-card">
                        <span class="report-icon blue">▤</span>
                        <div>
                            <strong>0</strong>
                            <p>Total sensor records</p>
                        </div>
                    </div>

                    <div class="report-summary-card">
                        <span class="report-icon aqua">≈</span>
                        <div>
                            <strong>0</strong>
                            <p>Watering events</p>
                        </div>
                    </div>

                    <div class="report-summary-card">
                        <span class="report-icon teal">⌁</span>
                        <div>
                            <strong>--</strong>
                            <p>Latest maturity index</p>
                        </div>
                    </div>

                </div>


                <div class="panel table-panel">
                    <div class="panel-header">
                        <div>
                            <span class="section-kicker">SYSTEM HISTORY</span>
                            <h3>Recorded data</h3>
                        </div>

                        <span class="table-count">0 records</span>
                    </div>

                    <div class="table-container">
                        <table id="reportTable">
                            <thead>
                                <tr>
                                    <th>DATE & TIME</th>
                                    <th>TEMPERATURE</th>
                                    <th>MOISTURE</th>
                                    <th>PUMP STATUS</th>
                                    <th>MATURITY</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    <td colspan="5" class="empty-cell">
                                        <div class="empty-state">
                                            <span>▤</span>
                                            <strong>Your report history will appear here</strong>
                                            <p>There are no stored measurements to export yet.</p>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>


                <div class="report-note">
                    <strong>Planned reporting capabilities</strong>

                    <div class="report-capabilities">
                        <span>✓ Temperature history</span>
                        <span>✓ Moisture history</span>
                        <span>✓ Watering records</span>
                        <span>✓ Maturity calculations</span>
                        <span>✓ CSV data export</span>
                    </div>
                </div>

            </section>



            <!-- ================= SYSTEM ================= -->
            <section class="page-section" id="system">

                <div class="section-heading">
                    <div>
                        <span class="section-kicker"><h2>PROJECT CONFIGURATION</h2></span>
                        
                        <p>Project details, system architecture, and integration status.</p>
                    </div>
                </div>


                <div class="system-intro">
                    <div class="system-logo">SC</div>

                    <div>
                        <span class="section-kicker">IETP · GROUP 66</span>
                        <h2>Smart Concrete Watering, Curing and Maintenance System</h2>
                        <p>
                            A sensor-based system designed to monitor concrete
                            curing conditions, support controlled watering,
                            and provide temperature-based maturity analysis.
                        </p>
                    </div>
                </div>


                <div class="system-grid">

                    <div class="panel">
                        <span class="section-kicker">SYSTEM COMPONENTS</span>
                        <h3>Hardware overview</h3>

                        <div class="component-list">

                            <div class="component-item">
                                <span class="component-symbol">▣</span>
                                <div>
                                    <strong>Microcontroller</strong>
                                    <p>Receives sensor readings and manages system logic.</p>
                                </div>
                                <span class="component-state">To integrate</span>
                            </div>

                            <div class="component-item">
                                <span class="component-symbol">🌡</span>
                                <div>
                                    <strong>Temperature sensor</strong>
                                    <p>Measures concrete temperature over time.</p>
                                </div>
                                <span class="component-state">To integrate</span>
                            </div>

                            <div class="component-item">
                                <span class="component-symbol">💧</span>
                                <div>
                                    <strong>Moisture sensor</strong>
                                    <p>Provides moisture-related sensor readings.</p>
                                </div>
                                <span class="component-state">To integrate</span>
                            </div>

                            <div class="component-item">
                                <span class="component-symbol">◉</span>
                                <div>
                                    <strong>Pump and switching circuit</strong>
                                    <p>Controls water delivery to the curing area.</p>
                                </div>
                                <span class="component-state">To integrate</span>
                            </div>

                            <div class="component-item">
                                <span class="component-symbol">≈</span>
                                <div>
                                    <strong>Water distribution</strong>
                                    <p>Reservoir, tubing, and four misting nozzles.</p>
                                </div>
                                <span class="component-state">Project design</span>
                            </div>

                        </div>
                    </div>


                    <div class="panel">
                        <span class="section-kicker">SOFTWARE ARCHITECTURE</span>
                        <h3>How the system works</h3>

                        <div class="architecture-list">

                            <div class="architecture-step">
                                <span>01</span>
                                <div>
                                    <strong>Sensors</strong>
                                    <p>Collect temperature and moisture information.</p>
                                </div>
                            </div>

                            <div class="architecture-connector"></div>

                            <div class="architecture-step">
                                <span>02</span>
                                <div>
                                    <strong>Arduino controller</strong>
                                    <p>Receives sensor values and processes system logic.</p>
                                </div>
                            </div>

                            <div class="architecture-connector"></div>

                            <div class="architecture-step">
                                <span>03</span>
                                <div>
                                    <strong>Communication layer</strong>
                                    <p>Transfers readings to the website backend.</p>
                                </div>
                            </div>

                            <div class="architecture-connector"></div>

                            <div class="architecture-step">
                                <span>04</span>
                                <div>
                                    <strong>PHP and database</strong>
                                    <p>Receives, stores, and provides measurement records.</p>
                                </div>
                            </div>

                            <div class="architecture-connector"></div>

                            <div class="architecture-step">
                                <span>05</span>
                                <div>
                                    <strong>Web dashboard</strong>
                                    <p>Displays monitoring, curing, and maturity information.</p>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>


                <div class="panel integration-panel">
                    <span class="section-kicker">DEVELOPMENT STATUS</span>
                    <h3>Integration progress</h3>

                    <div class="integration-row">
                        <div>
                            <strong>Dashboard interface</strong>
                            <p>Website layout and navigation</p>
                        </div>
                        <span class="progress-status">Under development</span>
                    </div>

                    <div class="integration-row">
                        <div>
                            <strong>Arduino communication</strong>
                            <p>Receiving real sensor readings</p>
                        </div>
                        <span class="progress-status pending">Pending</span>
                    </div>

                    <div class="integration-row">
                        <div>
                            <strong>Database integration</strong>
                            <p>Saving and retrieving sensor history</p>
                        </div>
                        <span class="progress-status pending">Pending</span>
                    </div>

                    <div class="integration-row">
                        <div>
                            <strong>Maturity calibration</strong>
                            <p>Experimental strength relationship</p>
                        </div>
                        <span class="progress-status pending">Pending</span>
                    </div>

                </div>

            </section>


            <!-- FOOTER -->
            <footer class="main-footer">
                <div>
                    <strong>SMARTCURE</strong>
                    <span> · Group 66 · IETP Project</span>
                </div>

                <span>Smart Concrete Watering, Curing and Maintenance System</span>
            </footer>

        </div>

    </main>

</div>

</body>
</html>