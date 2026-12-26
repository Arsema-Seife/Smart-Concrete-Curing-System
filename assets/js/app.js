/* =========================================
   SMARTCURE - GROUP 66
   Navigation, live database data and reports
   Uses real records from api/get_data.php.
========================================= */

document.addEventListener("DOMContentLoaded", function () {

    const API_URL = "api/get_data.php";
    const REFRESH_INTERVAL = 5000;
    const MAX_CHART_POINTS = 30;

    const navLinks = document.querySelectorAll(".nav-link");
    const sections = document.querySelectorAll(".page-section");
    const topbarTitle = document.getElementById("topbarTitle");
    const currentSection = document.getElementById("currentSection");
    const sidebar = document.getElementById("sidebar");
    const menuButton = document.getElementById("menuButton");

    const sectionNames = {
        dashboard: "Overview",
        monitoring: "Live Monitoring",
        curing: "Curing Management",
        maturity: "Maturity Analysis",
        reports: "Reports & History",
        system: "System Information"
    };

    let latestReadings = [];
    let wateringEvents = [];
    let refreshInProgress = false;

    // -------------------------------------
    // NAVIGATION
    // -------------------------------------

    function updateActiveLink(sectionId) {
        navLinks.forEach(function (link) {
            link.classList.toggle(
                "active",
                link.getAttribute("href") === "#" + sectionId
            );
        });

        const name = sectionNames[sectionId] || "Overview";

        if (topbarTitle) topbarTitle.textContent = name;
        if (currentSection) currentSection.textContent = name;
    }

    navLinks.forEach(function (link) {
        link.addEventListener("click", function (event) {
            const target = this.getAttribute("href");
            const targetSection = document.querySelector(target);

            if (!targetSection) return;

            event.preventDefault();

            updateActiveLink(target.substring(1));

           const topbar = document.querySelector(".topbar");

const topbarHeight = topbar
    ? topbar.getBoundingClientRect().height
    : 0;

const targetPosition =
    targetSection.getBoundingClientRect().top +
    window.scrollY -
    topbarHeight;

window.scrollTo({
    top: Math.max(0, targetPosition),
    behavior: "smooth"
});

            if (sidebar) {
                sidebar.classList.remove("sidebar-open");
            }

            history.replaceState(null, "", target);
        });
    });

    document.querySelectorAll('a[href^="#"]').forEach(function (link) {
        if (link.classList.contains("nav-link")) return;

        link.addEventListener("click", function (event) {
            const selector = this.getAttribute("href");
            const target = document.querySelector(selector);

            if (!target) return;

            event.preventDefault();

            target.scrollIntoView({
                behavior: "smooth",
                block: "start"
            });
        });
    });

    if (menuButton && sidebar) {
        menuButton.addEventListener("click", function () {
            sidebar.classList.toggle("sidebar-open");
        });
    }

    // -------------------------------------
    // SECTION ANIMATIONS
    // -------------------------------------

    if ("IntersectionObserver" in window) {

        const sectionObserver = new IntersectionObserver(
            function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("section-visible");
                    }
                });
            },
            {
                threshold: 0.08,
                rootMargin: "0px 0px -30px 0px"
            }
        );

        sections.forEach(function (section) {
            sectionObserver.observe(section);
        });

        const navigationObserver = new IntersectionObserver(
            function (entries) {

                const visibleSections = entries
                    .filter(function (entry) {
                        return entry.isIntersecting;
                    })
                    .sort(function (a, b) {
                        return b.intersectionRatio - a.intersectionRatio;
                    });

                if (visibleSections.length > 0) {
                    updateActiveLink(visibleSections[0].target.id);
                }
            },
            {
                rootMargin: "-20% 0px -60% 0px",
                threshold: [0, 0.1, 0.25, 0.5]
            }
        );

        sections.forEach(function (section) {
            navigationObserver.observe(section);
        });

    } else {

        sections.forEach(function (section) {
            section.classList.add("section-visible");
        });
    }

    const initialSection = window.location.hash.substring(1);

    if (initialSection && document.getElementById(initialSection)) {

        updateActiveLink(initialSection);

        setTimeout(function () {
            const targetSection = document.getElementById(initialSection);
const topbar = document.querySelector(".topbar");

const topbarHeight = topbar
    ? topbar.getBoundingClientRect().height
    : 0;

const targetPosition =
    targetSection.getBoundingClientRect().top +
    window.scrollY -
    topbarHeight;

window.scrollTo({
    top: Math.max(0, targetPosition),
    behavior: "smooth"
});
        }, 200);

    } else {
        updateActiveLink("dashboard");
    }

    const firstSection = document.getElementById("dashboard");

    if (firstSection) {
        firstSection.classList.add("section-visible");
    }

    // -------------------------------------
    // FORMATTING HELPERS
    // -------------------------------------

    function formatNumber(value, decimals) {

        const number = Number(value);

        if (!Number.isFinite(number)) {
            return "--";
        }

        return number.toFixed(decimals);
    }

    function formatDate(value) {

        if (!value) return "--";

        const normalized = String(value).replace(" ", "T");
        const date = new Date(normalized);

        if (Number.isNaN(date.getTime())) {
            return String(value);
        }

        return new Intl.DateTimeFormat("en-GB", {
            year: "numeric",
            month: "short",
            day: "2-digit",
            hour: "2-digit",
            minute: "2-digit",
            second: "2-digit",
            hour12: false
        }).format(date);
    }

    function formatDuration(seconds) {

        if (
            seconds === null ||
            seconds === undefined ||
            seconds === ""
        ) {
            return "--";
        }

        const total = Math.max(0, Number(seconds));

        if (!Number.isFinite(total)) return "--";

        const hours = Math.floor(total / 3600);
        const minutes = Math.floor((total % 3600) / 60);
        const remainingSeconds = Math.floor(total % 60);

        if (hours > 0) {
            return hours + "h " + minutes + "m";
        }

        if (minutes > 0) {
            return minutes + "m " + remainingSeconds + "s";
        }

        return remainingSeconds + "s";
    }

    function setText(element, value) {

        if (element) {
            element.textContent = value;
        }
    }

    function makeCell(value) {

        const cell = document.createElement("td");
        cell.textContent = value;

        return cell;
    }

    function showEmptyState(
        tbody,
        columnCount,
        title,
        message,
        symbol
    ) {

        if (!tbody) return;

        tbody.replaceChildren();

        const row = document.createElement("tr");
        const cell = document.createElement("td");

        cell.colSpan = columnCount;
        cell.className = "empty-cell";

        const wrapper = document.createElement("div");
        wrapper.className = "empty-state";

        const icon = document.createElement("span");
        icon.textContent = symbol || "▤";

        const heading = document.createElement("strong");
        heading.textContent = title;

        const paragraph = document.createElement("p");
        paragraph.textContent = message;

        wrapper.append(icon, heading, paragraph);
        cell.appendChild(wrapper);
        row.appendChild(cell);
        tbody.appendChild(row);
    }

    function setCount(section, text) {

        const element = section
            ? section.querySelector(".table-count")
            : null;

        setText(element, text);
    }

    // -------------------------------------
    // CONNECTION STATUS
    // -------------------------------------

    function updateConnectionStatus(hasRecentReading) {

        const topStatus = document.querySelector(".topbar-status");
        const sidebarTitle = document.querySelector(".connection-card strong");
        const sidebarMessage = document.querySelector(".connection-card p");
        const sidebarDot = document.querySelector(
            ".connection-heading .status-dot"
        );

        if (hasRecentReading) {

            if (topStatus) {
                topStatus.lastChild.textContent = " Receiving data";
            }

            setText(sidebarTitle, "Receiving data");

            setText(
                sidebarMessage,
                "Recent sensor readings are being received by the database."
            );

            if (sidebarDot) {
                sidebarDot.classList.add("waiting");
            }

        } else {

            if (topStatus) {
                topStatus.lastChild.textContent = " No recent data";
            }

            setText(sidebarTitle, "Awaiting Arduino");

            setText(
                sidebarMessage,
                "The database is reachable, but no recent sensor reading is available."
            );

            if (sidebarDot) {
                sidebarDot.classList.add("waiting");
            }
        }

        const dashboardLabel = document.querySelector(
            "#dashboard .live-label"
        );

        const monitoringLabel = document.querySelector(
            "#monitoring .live-label"
        );

        if (dashboardLabel) {

            const labelText = dashboardLabel.childNodes[2];

            if (labelText) {
                labelText.textContent = hasRecentReading
                    ? " Data received"
                    : " Waiting for data";
            }
        }

        if (monitoringLabel) {

            const labelText = monitoringLabel.childNodes[2];

            if (labelText) {
                labelText.textContent = hasRecentReading
                    ? " Receiving readings"
                    : " No recent readings";
            }
        }

        const databaseStatus = document.querySelectorAll(
            "#system .integration-row .progress-status"
        )[2];

        if (databaseStatus) {
            databaseStatus.textContent = "Connected";
            databaseStatus.classList.remove("pending");
        }

        const arduinoStatus = document.querySelectorAll(
            "#system .integration-row .progress-status"
        )[1];

        if (arduinoStatus && !hasRecentReading) {
            arduinoStatus.textContent = "Pending";
            arduinoStatus.classList.add("pending");

        } else if (arduinoStatus && hasRecentReading) {
            arduinoStatus.textContent = "Data received";
            arduinoStatus.classList.remove("pending");
        }
    }

    // -------------------------------------
    // DRAW HISTORY CHARTS
    // -------------------------------------

    function drawChart(
        chartContainer,
        values,
        strokeColor,
        emptyTitle,
        emptyMessage
    ) {

        if (!chartContainer) return;

        const emptyState = chartContainer.querySelector(".chart-empty");

        const oldChart = chartContainer.querySelector(
            "svg[data-live-chart]"
        );

        if (oldChart) {
            oldChart.remove();
        }

        if (!values.length) {

            if (emptyState) {
                emptyState.style.display = "flex";
            }

            return;
        }

        if (emptyState) {
            emptyState.style.display = "none";
        }

        const numericValues = values
            .map(Number)
            .filter(function (value) {
                return Number.isFinite(value);
            });

        if (!numericValues.length) return;

        const points = numericValues.slice(-MAX_CHART_POINTS);

        let min = Math.min.apply(null, points);
        let max = Math.max.apply(null, points);

        if (min === max) {
            min -= 1;
            max += 1;
        }

        const width = 600;
        const height = 190;
        const paddingX = 18;
        const paddingY = 18;

        const coordinates = points.map(function (value, index) {

            const x = points.length === 1
                ? width / 2
                : paddingX +
                  (index / (points.length - 1)) *
                  (width - paddingX * 2);

            const y = height - paddingY -
                ((value - min) / (max - min)) *
                (height - paddingY * 2);

            return x.toFixed(1) + "," + y.toFixed(1);

        }).join(" ");

        const svgNS = "http://www.w3.org/2000/svg";

        const svg = document.createElementNS(svgNS, "svg");

        svg.setAttribute("data-live-chart", "true");
        svg.setAttribute("viewBox", "0 0 600 190");
        svg.setAttribute("preserveAspectRatio", "none");
        svg.setAttribute("width", "100%");
        svg.setAttribute("height", "190");

        svg.style.position = "absolute";
        svg.style.inset = "0";
        svg.style.width = "100%";
        svg.style.height = "100%";
        svg.style.overflow = "visible";

        const polyline = document.createElementNS(
            svgNS,
            "polyline"
        );

        polyline.setAttribute("points", coordinates);
        polyline.setAttribute("fill", "none");
        polyline.setAttribute("stroke", strokeColor);
        polyline.setAttribute("stroke-width", "4");
        polyline.setAttribute("stroke-linecap", "round");
        polyline.setAttribute("stroke-linejoin", "round");

        svg.appendChild(polyline);
        chartContainer.appendChild(svg);
    }

    // -------------------------------------
    // SENSOR READINGS AND DASHBOARD VALUES
    // -------------------------------------

    function updateSensorReadings(readings) {

        const newest = readings.length ? readings[0] : null;

        const dashboardStats = document.querySelectorAll(
            "#dashboard .stats-grid .stat-card"
        );

        const monitoringCards = document.querySelectorAll(
            "#monitoring .monitor-card"
        );

        if (!newest) {

            dashboardStats.forEach(function (card, index) {

                const value = card.querySelector(".stat-value");
                const note = card.querySelector(".small-status");

                if (index === 0) setText(value, "-- °C");
                if (index === 1) setText(value, "--");
                if (index === 2) setText(value, "Unknown");
                if (index === 3) setText(value, "-- °C·h");

                if (note && index < 3) {
                    note.textContent = index === 1
                        ? "Awaiting calibration"
                        : "No sensor data";
                }
            });

            monitoringCards.forEach(function (card, index) {

                setText(
                    card.querySelector(".monitor-reading"),
                    index === 0 ? "-- °C" : "-- raw"
                );

                const chart = card.querySelector(".chart-placeholder");

                if (chart) {

                    const empty = chart.querySelector(".chart-empty");

                    if (empty) {
                        empty.style.display = "flex";
                    }

                    const old = chart.querySelector(
                        "svg[data-live-chart]"
                    );

                    if (old) old.remove();
                }
            });

            const readingBody = document.querySelector(
                "#monitoring .table-panel tbody"
            );

            const reportBody = document.querySelector(
                "#reportTable tbody"
            );

            showEmptyState(
                readingBody,
                4,
                "No sensor readings yet",
                "New records will appear when the hardware begins sending data.",
                "▤"
            );

            showEmptyState(
                reportBody,
                5,
                "Your report history will appear here",
                "There are no stored measurements to export yet.",
                "▤"
            );

            setCount(
                document.querySelector("#monitoring .table-panel"),
                "0 records"
            );

            setCount(
                document.querySelector("#reports .table-panel"),
                "0 records"
            );

            return;
        }

        const temperature = Number(newest.temperature);
        const moisture = Number(newest.moisture_raw);
        const pumpIsOn = Number(newest.pump_status) === 1;

        // Temperature
        if (dashboardStats[0]) {

            setText(
                dashboardStats[0].querySelector(".stat-value"),
                formatNumber(temperature, 1) + " °C"
            );

            setText(
                dashboardStats[0].querySelector(".small-status"),
                "Latest recorded reading"
            );
        }

        // Moisture: raw value, not percentage
        if (dashboardStats[1]) {

            setText(
                dashboardStats[1].querySelector(".stat-value"),
                formatNumber(moisture, 1) + " raw"
            );

            setText(
                dashboardStats[1].querySelector(".small-status"),
                "Raw sensor value · not calibrated"
            );
        }

        // Pump
        if (dashboardStats[2]) {

            setText(
                dashboardStats[2].querySelector(".stat-value"),
                pumpIsOn ? "ON" : "OFF"
            );

            setText(
                dashboardStats[2].querySelector(".small-status"),
                "Latest recorded pump state"
            );
        }

        // Maturity remains unavailable until calculation settings are known.
        if (dashboardStats[3]) {

            setText(
                dashboardStats[3].querySelector(".stat-value"),
                "-- °C·h"
            );

            setText(
                dashboardStats[3].querySelector(".small-status"),
                "Calculation settings not configured"
            );
        }

        // Temperature chart
        if (monitoringCards[0]) {

            setText(
                monitoringCards[0].querySelector(".monitor-reading"),
                formatNumber(temperature, 1) + " °C"
            );

            const chart = monitoringCards[0].querySelector(
                ".chart-placeholder"
            );

            drawChart(
                chart,
                readings.slice().reverse().map(function (item) {
                    return item.temperature;
                }),
                "#248bb9"
            );

            const footer = monitoringCards[0].querySelectorAll(
                ".chart-footer span"
            )[1];

            setText(footer, readings.length + " readings");
        }

        // Moisture chart
        if (monitoringCards[1]) {

            setText(
                monitoringCards[1].querySelector(".monitor-reading"),
                formatNumber(moisture, 1) + " raw"
            );

            const chart = monitoringCards[1].querySelector(
                ".chart-placeholder"
            );

            drawChart(
                chart,
                readings.slice().reverse().map(function (item) {
                    return item.moisture_raw;
                }),
                "#24aeb7"
            );

            const footer = monitoringCards[1].querySelectorAll(
                ".chart-footer span"
            )[1];

            setText(footer, readings.length + " readings");
        }

        // Sensor history table
        const readingBody = document.querySelector(
            "#monitoring .table-panel tbody"
        );

        if (readingBody) {

            readingBody.replaceChildren();

            readings.slice(0, 20).forEach(function (item) {

                const row = document.createElement("tr");

                row.append(
                    makeCell(formatDate(item.recorded_at)),
                    makeCell(formatNumber(item.temperature, 2) + " °C"),
                    makeCell(formatNumber(item.moisture_raw, 2) + " raw"),
                    makeCell("Recorded")
                );

                readingBody.appendChild(row);
            });
        }

        setCount(
            document.querySelector("#monitoring .table-panel"),
            readings.length + " records"
        );

        // Report history table
        const reportBody = document.querySelector(
            "#reportTable tbody"
        );

        if (reportBody) {

            reportBody.replaceChildren();

            readings.forEach(function (item) {

                const row = document.createElement("tr");

                row.append(
                    makeCell(formatDate(item.recorded_at)),
                    makeCell(formatNumber(item.temperature, 2) + " °C"),
                    makeCell(formatNumber(item.moisture_raw, 2) + " raw"),
                    makeCell(
                        Number(item.pump_status) === 1 ? "ON" : "OFF"
                    ),
                    makeCell("Not calculated")
                );

                reportBody.appendChild(row);
            });
        }

        setCount(
            document.querySelector("#reports .table-panel"),
            readings.length + " records"
        );

        const latestMaturity = document.querySelector(
            "#reports .report-summary-card:nth-child(3) strong"
        );

        setText(latestMaturity, "--");

        updatePumpDisplay(newest);
        updateActivity(readings, wateringEvents);
    }

    // -------------------------------------
    // PUMP AND WATERING EVENT DISPLAY
    // -------------------------------------

    function updatePumpDisplay(newest) {

        const curing = document.getElementById("curing");

        if (!curing || !newest) return;

        const pumpCard = curing.querySelector(".pump-card");

        if (!pumpCard) return;

        const isOn = Number(newest.pump_status) === 1;

        setText(
            pumpCard.querySelector(".pump-main-status strong"),
            isOn ? "ON" : "OFF"
        );

        setText(
            pumpCard.querySelector(".pump-main-status p"),
            "Last reported by controller: " +
            formatDate(newest.recorded_at)
        );

        const details = pumpCard.querySelectorAll(
            ".pump-details > div strong"
        );

        if (details[0]) {
            setText(details[0], "Controller reported");
        }

        if (details[1]) {

            const latestEvent = wateringEvents.length
                ? wateringEvents[0]
                : null;

            setText(
                details[1],
                latestEvent
                    ? formatDate(latestEvent.event_time)
                    : "No event recorded"
            );
        }

        if (details[2]) {

            setText(
                details[2],
                newest.water_liters === null ||
                newest.water_liters === ""
                    ? "Not reported"
                    : formatNumber(newest.water_liters, 2) + " L"
            );
        }

        const curingLabel = curing.querySelector(
            ".section-heading .live-label"
        );

        if (curingLabel && curingLabel.childNodes[2]) {

            curingLabel.childNodes[2].textContent = isOn
                ? " Pump ON"
                : " Pump OFF";
        }
    }

    function updateWateringEvents(events) {

        const curing = document.getElementById("curing");

        if (!curing) return;

        const panels = curing.querySelectorAll(".table-panel");

        const panel = panels[panels.length - 1];

        const tbody = panel
            ? panel.querySelector("tbody")
            : null;

        if (!events.length) {

            showEmptyState(
                tbody,
                5,
                "No watering events recorded",
                "Watering events will appear when pump state changes are received from the controller.",
                "≈"
            );

            setCount(panel, "0 events");

            return;
        }

        tbody.replaceChildren();

        events.forEach(function (event) {

            const row = document.createElement("tr");

            const water =
                event.water_liters === null ||
                event.water_liters === ""
                    ? "--"
                    : formatNumber(event.water_liters, 2) + " L";

            row.append(
                makeCell(formatDate(event.event_time)),
                makeCell(event.event_type),
                makeCell(formatDuration(event.duration_seconds)),
                makeCell(water),
                makeCell("Recorded")
            );

            tbody.appendChild(row);
        });

        setCount(panel, events.length + " events");

        const reportSummary = document.querySelectorAll(
            "#reports .report-summary-card strong"
        );

        if (reportSummary[1]) {
            setText(reportSummary[1], String(events.length));
        }
    }

    // -------------------------------------
    // OVERVIEW ACTIVITY SUMMARY
    // -------------------------------------

    function updateActivity(readings, events) {

        const items = document.querySelectorAll(
            "#dashboard .activity-item"
        );

        if (items.length < 4) return;

        const latest = readings.length ? readings[0] : null;
        const latestEvent = events.length ? events[0] : null;

        if (latest) {

            setText(
                items[0].querySelector("p"),
                "Latest: " +
                formatNumber(latest.temperature, 1) +
                " °C · " +
                formatDate(latest.recorded_at)
            );

            setText(
                items[0].querySelector(".activity-status"),
                "Recorded"
            );

            setText(
                items[1].querySelector("p"),
                "Latest raw value: " +
                formatNumber(latest.moisture_raw, 1) +
                " (not calibrated)"
            );

            setText(
                items[1].querySelector(".activity-status"),
                "Recorded"
            );

            setText(
                items[2].querySelector("p"),
                "Latest pump state: " +
                (Number(latest.pump_status) === 1 ? "ON" : "OFF")
            );

            setText(
                items[2].querySelector(".activity-status"),
                latestEvent ? "Event logged" : "No event yet"
            );
        }

        if (latestEvent) {

            setText(
                items[2].querySelector("p"),
                "Latest pump event: " +
                latestEvent.event_type +
                " · " +
                formatDate(latestEvent.event_time)
            );
        }

        setText(
            items[3].querySelector("p"),
            "Waiting for datum temperature and configured sampling interval."
        );

        setText(
            items[3].querySelector(".activity-status"),
            "Not configured"
        );
    }

    // -------------------------------------
    // REPORT SUMMARY
    // -------------------------------------

    function updateReportSummary(readings, events) {

        const cards = document.querySelectorAll(
            "#reports .report-summary-card strong"
        );

        if (cards[0]) {
            setText(cards[0], String(readings.length));
        }

        if (cards[1]) {
            setText(cards[1], String(events.length));
        }

        if (cards[2]) {
            setText(cards[2], "--");
        }
    }

    // -------------------------------------
    // LOAD REAL DATA FROM PHP API
    // -------------------------------------

    async function loadDashboardData() {

        if (refreshInProgress) return;

        refreshInProgress = true;

        try {

            const response = await fetch(API_URL, {
                method: "GET",
                cache: "no-store",
                headers: {
                    "Accept": "application/json"
                }
            });

            if (!response.ok) {
                throw new Error(
                    "The data API returned HTTP " + response.status
                );
            }

            const result = await response.json();

            if (
                !result ||
                result.success !== true ||
                !Array.isArray(result.data)
            ) {
                throw new Error(
                    "The data API returned an unexpected response."
                );
            }

            latestReadings = result.data;

            wateringEvents = Array.isArray(result.watering_events)
                ? result.watering_events
                : [];

            const newest = latestReadings.length
                ? latestReadings[0]
                : null;

            let hasRecentReading = false;

            if (newest && newest.recorded_at) {

                const recordedDate = new Date(
                    String(newest.recorded_at).replace(" ", "T")
                );

                if (!Number.isNaN(recordedDate.getTime())) {

                    // Freshness indicator, not proof of physical connectivity.
                    hasRecentReading =
                        (Date.now() - recordedDate.getTime()) <= 120000;
                }
            }

            updateConnectionStatus(hasRecentReading);

            updateSensorReadings(latestReadings);

            updateWateringEvents(wateringEvents);

            updateReportSummary(
                latestReadings,
                wateringEvents
            );

            if (newest) {
                updatePumpDisplay(newest);
            }

            updateActivity(
                latestReadings,
                wateringEvents
            );

        } catch (error) {

            console.error(
                "SmartCure data loading error:",
                error
            );

            const topStatus = document.querySelector(
                ".topbar-status"
            );

            if (topStatus) {
                topStatus.lastChild.textContent =
                    " Database unavailable";
            }

            const sidebarTitle = document.querySelector(
                ".connection-card strong"
            );

            const sidebarMessage = document.querySelector(
                ".connection-card p"
            );

            setText(sidebarTitle, "Database unavailable");

            setText(
                sidebarMessage,
                "Could not retrieve records. Check that XAMPP Apache and MySQL are running."
            );

        } finally {

            refreshInProgress = false;
        }
    }

    // -------------------------------------
    // CSV EXPORT
    // Exports actual database records.
    // -------------------------------------

    function csvEscape(value) {

        const text = value === null || value === undefined
            ? ""
            : String(value);

        return '"' + text.replace(/"/g, '""') + '"';
    }

    function downloadCsv() {

        if (!latestReadings.length && !wateringEvents.length) {

            alert(
                "There are no database records to export yet."
            );

            return;
        }

        const rows = [];

        rows.push(["SENSOR READINGS"]);

        rows.push([
            "Date and Time",
            "Device ID",
            "Temperature (°C)",
            "Moisture (raw)",
            "Pump Status",
            "Water (L)"
        ]);

        latestReadings.forEach(function (item) {

            rows.push([
                item.recorded_at,
                item.device_id,
                item.temperature,
                item.moisture_raw,
                Number(item.pump_status) === 1 ? "ON" : "OFF",
                item.water_liters
            ]);
        });

        rows.push([]);

        rows.push(["WATERING EVENTS"]);

        rows.push([
            "Date and Time",
            "Device ID",
            "Event",
            "Duration (seconds)",
            "Water (L)"
        ]);

        wateringEvents.forEach(function (event) {

            rows.push([
                event.event_time,
                event.device_id,
                event.event_type,
                event.duration_seconds,
                event.water_liters
            ]);
        });

        const csvContent = "\uFEFF" + rows.map(function (row) {

            return row.map(csvEscape).join(",");

        }).join("\r\n");

        const blob = new Blob(
            [csvContent],
            { type: "text/csv;charset=utf-8;" }
        );

        const url = URL.createObjectURL(blob);

        const downloadLink = document.createElement("a");

        downloadLink.href = url;

        downloadLink.download =
            "Group66_SmartCure_Report.csv";

        document.body.appendChild(downloadLink);

        downloadLink.click();

        document.body.removeChild(downloadLink);

        URL.revokeObjectURL(url);
    }

    const exportButton = document.getElementById("exportButton");

    if (exportButton) {
        exportButton.addEventListener("click", downloadCsv);
    }

    // -------------------------------------
    // START DASHBOARD
    // -------------------------------------

    loadDashboardData();

    window.setInterval(
        loadDashboardData,
        REFRESH_INTERVAL
    );

});