<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Home</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* Global Styles */
        :root {
            --primary-color: #4e73df;
            --secondary-color: #f8f9fc;
            --text-color: #5a5c69;
            --light-gray: #dddfeb;
            --dark-gray: #858796;
            --success-color: #1cc88a;
            --info-color: #36b9cc;
            --warning-color: #f6c23e;
            --danger-color: #e74a3b;
            --white: #fff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Nunito', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        }

        body {
            background-color: var(--secondary-color);
            color: var(--text-color);
        }

        /* Top Navigation */
        .top-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 2rem;
            background-color: var(--white);
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            font-weight: 800;
            font-size: 1.2rem;
            color: var(--primary-color);
        }

        .logo i {
            margin-right: 0.5rem;
        }

        .search-box {
            position: relative;
            width: 300px;
        }

        .search-box i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--dark-gray);
        }

        .search-box input {
            width: 100%;
            padding: 0.5rem 1rem 0.5rem 2.5rem;
            border-radius: 0.35rem;
            border: 1px solid var(--light-gray);
            outline: none;
            transition: all 0.3s;
        }

        .search-box input:focus {
            border-color: var(--primary-color);
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .notifications {
            position: relative;
            cursor: pointer;
            color: var(--dark-gray);
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: var(--danger-color);
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 0.65rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }

        .user-name {
            font-weight: 600;
        }

        /* Dashboard Content */
        .dashboard-content {
            padding: 2rem;
        }

        .dashboard-content h1 {
            font-size: 1.75rem;
            margin-bottom: 1.5rem;
            font-weight: 700;
        }

        /* Stats Cards */
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .card {
            background-color: var(--white);
            border-radius: 0.35rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            padding: 1.25rem;
            display: flex;
            flex-direction: column;
            transition: all 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.1);
        }

        .card-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            margin-bottom: 1rem;
        }

        .bg-blue {
            background-color: var(--primary-color);
        }

        .bg-green {
            background-color: var(--success-color);
        }

        .bg-orange {
            background-color: var(--warning-color);
        }

        .bg-red {
            background-color: var(--danger-color);
        }

        .bg-purple {
            background-color: #6f42c1;
        }

        .card-info h3 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }

        .card-info p {
            color: var(--dark-gray);
            font-size: 0.875rem;
        }

        .card-footer {
            margin-top: auto;
            padding-top: 0.75rem;
            font-size: 0.8rem;
            color: var(--dark-gray);
            border-top: 1px solid var(--light-gray);
        }

        .positive {
            color: var(--success-color);
            font-weight: 600;
        }

        .negative {
            color: var(--danger-color);
            font-weight: 600;
        }

        /* Charts Row */
        .charts-row {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .chart-container {
            background-color: var(--white);
            border-radius: 0.35rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            padding: 1.25rem;
        }

        .chart-container h3 {
            font-size: 1rem;
            margin-bottom: 1rem;
            font-weight: 700;
        }

        /* Bottom Row */
        .bottom-row {
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 1.5rem;
        }

        .recent-activity,
        .recent-projects {
            background-color: var(--white);
            border-radius: 0.35rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            padding: 1.25rem;
        }

        .recent-activity h3,
        .recent-projects h3 {
            font-size: 1rem;
            margin-bottom: 1rem;
            font-weight: 700;
        }

        .activity-list {
            list-style: none;
        }

        .activity-list li {
            display: flex;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--light-gray);
        }

        .activity-list li:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            color: white;
            font-size: 1rem;
        }

        .activity-details p {
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .activity-time {
            font-size: 0.75rem;
            color: var(--dark-gray);
        }

        .project {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--light-gray);
        }

        .project:last-child {
            border-bottom: none;
        }

        .project-info h4 {
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .project-info p {
            font-size: 0.875rem;
            color: var(--dark-gray);
            margin-bottom: 0.5rem;
        }

        .progress-bar {
            width: 100%;
            height: 10px;
            background-color: var(--light-gray);
            border-radius: 5px;
            overflow: hidden;
        }

        .progress {
            height: 100%;
            border-radius: 5px;
        }

        .project-meta {
            font-weight: 700;
        }

        /* Responsive Styles */
        @media (max-width: 1200px) {

            .charts-row,
            .bottom-row {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .stats-cards {
                grid-template-columns: 1fr 1fr;
            }

            .top-nav {
                flex-wrap: wrap;
                gap: 1rem;
                padding: 1rem;
            }

            .search-box {
                width: 100%;
                order: 3;
            }
        }

        @media (max-width: 576px) {
            .stats-cards {
                grid-template-columns: 1fr;
            }

            .dashboard-content {
                padding: 1rem;
            }
        }
    </style>
</head>

<body>

    <!-- Dashboard Content -->
    <div class="dashboard-content">
        <h1>Dashboard Overview</h1>

        <!-- Stats Cards -->
        <div class="stats-cards">
            <div class="card">
                <div class="card-icon bg-blue">
                    <i class="fas fa-users"></i>
                </div>
                <div class="card-info">
                    <h3>2,453</h3>
                    <p>Total Users</p>
                </div>
                <div class="card-footer">
                    <span class="positive"><i class="fas fa-arrow-up"></i> 12%</span> from last month
                </div>
            </div>

            <div class="card">
                <div class="card-icon bg-green">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="card-info">
                    <h3>3,245</h3>
                    <p>Total Orders</p>
                </div>
                <div class="card-footer">
                    <span class="positive"><i class="fas fa-arrow-up"></i> 8%</span> from last month
                </div>
            </div>

            <div class="card">
                <div class="card-icon bg-orange">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <div class="card-info">
                    <h3>$24,560</h3>
                    <p>Total Revenue</p>
                </div>
                <div class="card-footer">
                    <span class="positive"><i class="fas fa-arrow-up"></i> 15%</span> from last month
                </div>
            </div>

            <div class="card">
                <div class="card-icon bg-red">
                    <i class="fas fa-chart-pie"></i>
                </div>
                <div class="card-info">
                    <h3>78.5%</h3>
                    <p>Conversion Rate</p>
                </div>
                <div class="card-footer">
                    <span class="negative"><i class="fas fa-arrow-down"></i> 2%</span> from last month
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <!-- <div class="charts-row">
            <div class="chart-container">
                <h3>Sales Overview</h3>
                <canvas id="salesChart"></canvas>
            </div>
            <div class="chart-container">
                <h3>Traffic Sources</h3>
                <canvas id="trafficChart"></canvas>
            </div>
        </div> -->

        <!-- Recent Activity and Projects -->
        <div class="bottom-row">
            <div class="recent-activity">
                <h3>Recent Activity</h3>
                <ul class="activity-list">
                    <li>
                        <div class="activity-icon bg-blue">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div class="activity-details">
                            <p>New user registered</p>
                            <span class="activity-time">2 mins ago</span>
                        </div>
                    </li>
                    <li>
                        <div class="activity-icon bg-green">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div class="activity-details">
                            <p>New order received</p>
                            <span class="activity-time">15 mins ago</span>
                        </div>
                    </li>
                    <li>
                        <div class="activity-icon bg-orange">
                            <i class="fas fa-ticket-alt"></i>
                        </div>
                        <div class="activity-details">
                            <p>New support ticket</p>
                            <span class="activity-time">1 hour ago</span>
                        </div>
                    </li>
                    <li>
                        <div class="activity-icon bg-purple">
                            <i class="fas fa-comment"></i>
                        </div>
                        <div class="activity-details">
                            <p>New customer review</p>
                            <span class="activity-time">3 hours ago</span>
                        </div>
                    </li>
                </ul>
            </div>

            <div class="recent-projects">
                <h3>Recent Projects</h3>
                <div class="project">
                    <div class="project-info">
                        <h4>Website Redesign</h4>
                        <p>UI/UX Design</p>
                        <div class="progress-bar">
                            <div class="progress bg-blue" style="width: 75%;"></div>
                        </div>
                    </div>
                    <div class="project-meta">
                        <span>75%</span>
                    </div>
                </div>
                <div class="project">
                    <div class="project-info">
                        <h4>Mobile App</h4>
                        <p>Development</p>
                        <div class="progress-bar">
                            <div class="progress bg-green" style="width: 45%;"></div>
                        </div>
                    </div>
                    <div class="project-meta">
                        <span>45%</span>
                    </div>
                </div>
                <div class="project">
                    <div class="project-info">
                        <h4>Marketing Campaign</h4>
                        <p>Digital Marketing</p>
                        <div class="progress-bar">
                            <div class="progress bg-orange" style="width: 60%;"></div>
                        </div>
                    </div>
                    <div class="project-meta">
                        <span>60%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize charts
            initCharts();
        });

        function initCharts() {
            // Sales Chart
            const salesCtx = document.getElementById('salesChart').getContext('2d');
            const salesChart = new Chart(salesCtx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                    datasets: [{
                        label: 'Sales',
                        data: [5000, 8000, 6500, 9000, 12000, 15000, 13000, 17000, 14000, 16000, 19000, 22000],
                        backgroundColor: 'rgba(78, 115, 223, 0.05)',
                        borderColor: 'rgba(78, 115, 223, 1)',
                        borderWidth: 2,
                        pointBackgroundColor: 'rgba(78, 115, 223, 1)',
                        pointBorderColor: '#fff',
                        pointHoverRadius: 5,
                        pointHoverBackgroundColor: 'rgba(78, 115, 223, 1)',
                        pointHoverBorderColor: '#fff',
                        pointHitRadius: 10,
                        pointBorderWidth: 2,
                        tension: 0.3,
                        fill: true
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });

            // Traffic Chart
            const trafficCtx = document.getElementById('trafficChart').getContext('2d');
            const trafficChart = new Chart(trafficCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Direct', 'Referral', 'Social', 'Organic'],
                    datasets: [{
                        data: [35, 25, 20, 20],
                        backgroundColor: [
                            'rgba(78, 115, 223, 1)',
                            'rgba(28, 200, 138, 1)',
                            'rgba(246, 194, 62, 1)',
                            'rgba(231, 74, 59, 1)'
                        ],
                        hoverBackgroundColor: [
                            'rgba(78, 115, 223, 0.9)',
                            'rgba(28, 200, 138, 0.9)',
                            'rgba(246, 194, 62, 0.9)',
                            'rgba(231, 74, 59, 0.9)'
                        ],
                        hoverBorderColor: 'rgba(234, 236, 244, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                padding: 20
                            }
                        }
                    },
                    cutout: '70%'
                }
            });
        }
    </script> 
</body>

</html>