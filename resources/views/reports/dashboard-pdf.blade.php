<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #4F46E5;
        }
        .header h1 {
            color: #4F46E5;
            margin: 0;
            font-size: 24px;
        }
        .header p {
            color: #666;
            margin: 5px 0;
        }
        .section {
            margin-bottom: 30px;
        }
        .section-title {
            background-color: #4F46E5;
            color: white;
            padding: 10px;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 15px;
        }
        .stats-grid {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }
        .stat-card {
            display: table-cell;
            width: 25%;
            padding: 15px;
            text-align: center;
            border: 1px solid #E5E7EB;
        }
        .stat-value {
            font-size: 24px;
            font-weight: bold;
            color: #4F46E5;
        }
        .stat-label {
            font-size: 11px;
            color: #666;
            text-transform: uppercase;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th {
            background-color: #F3F4F6;
            padding: 10px;
            text-align: left;
            font-weight: bold;
            border-bottom: 2px solid #D1D5DB;
        }
        td {
            padding: 8px;
            border-bottom: 1px solid #E5E7EB;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #E5E7EB;
            text-align: center;
            font-size: 10px;
            color: #999;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $title }}</h1>
        <p><strong>Period:</strong> {{ $period }}</p>
        <p><strong>Generated:</strong> {{ $generated_at }}</p>
    </div>

    <!-- Overview Stats -->
    <div class="section">
        <div class="section-title">Overview Statistics</div>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value">₹{{ number_format($stats['total_revenue'], 2) }}</div>
                <div class="stat-label">Total Revenue</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $stats['total_transactions'] }}</div>
                <div class="stat-label">Total Transactions</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $stats['total_bookings'] }}</div>
                <div class="stat-label">Total Bookings</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $stats['total_enrollments'] }}</div>
                <div class="stat-label">Course Enrollments</div>
            </div>
        </div>
    </div>

    <!-- Revenue Breakdown -->
    <div class="section">
        <div class="section-title">Revenue Breakdown</div>
        <table>
            <tr>
                <th>Source</th>
                <th style="text-align: right;">Amount</th>
                <th style="text-align: right;">Percentage</th>
            </tr>
            <tr>
                <td>Orders</td>
                <td style="text-align: right;">₹{{ number_format($revenue_stats['orders'], 2) }}</td>
                <td style="text-align: right;">{{ $stats['total_revenue'] > 0 ? number_format(($revenue_stats['orders'] / $stats['total_revenue']) * 100, 1) : 0 }}%</td>
            </tr>
            <tr>
                <td>Bookings</td>
                <td style="text-align: right;">₹{{ number_format($revenue_stats['bookings'], 2) }}</td>
                <td style="text-align: right;">{{ $stats['total_revenue'] > 0 ? number_format(($revenue_stats['bookings'] / $stats['total_revenue']) * 100, 1) : 0 }}%</td>
            </tr>
            <tr>
                <td>Courses</td>
                <td style="text-align: right;">₹{{ number_format($revenue_stats['courses'], 2) }}</td>
                <td style="text-align: right;">{{ $stats['total_revenue'] > 0 ? number_format(($revenue_stats['courses'] / $stats['total_revenue']) * 100, 1) : 0 }}%</td>
            </tr>
            <tr>
                <td>Donations</td>
                <td style="text-align: right;">₹{{ number_format($revenue_stats['donations'], 2) }}</td>
                <td style="text-align: right;">{{ $stats['total_revenue'] > 0 ? number_format(($revenue_stats['donations'] / $stats['total_revenue']) * 100, 1) : 0 }}%</td>
            </tr>
            <tr style="font-weight: bold; background-color: #F3F4F6;">
                <td>Total</td>
                <td style="text-align: right;">₹{{ number_format($stats['total_revenue'], 2) }}</td>
                <td style="text-align: right;">100%</td>
            </tr>
        </table>
    </div>

    <!-- Top Performers -->
    <div class="section">
        <div class="section-title">Top Performing Astrologers</div>
        <table>
            <tr>
                <th>Name</th>
                <th style="text-align: center;">Bookings</th>
                <th style="text-align: right;">Revenue</th>
            </tr>
            @foreach($top_performers['astrologers']->take(5) as $astrologer)
            <tr>
                <td>{{ $astrologer->name }}</td>
                <td style="text-align: center;">{{ $astrologer->total_bookings }}</td>
                <td style="text-align: right;">₹{{ number_format($astrologer->total_revenue, 2) }}</td>
            </tr>
            @endforeach
        </table>
    </div>

    <!-- Top Courses -->
    <div class="section">
        <div class="section-title">Top Performing Courses</div>
        <table>
            <tr>
                <th>Course</th>
                <th style="text-align: center;">Enrollments</th>
                <th style="text-align: right;">Revenue</th>
            </tr>
            @foreach($top_performers['courses']->take(5) as $course)
            <tr>
                <td>{{ $course->name }}</td>
                <td style="text-align: center;">{{ $course->total_enrollments }}</td>
                <td style="text-align: right;">₹{{ number_format($course->total_revenue, 2) }}</td>
            </tr>
            @endforeach
        </table>
    </div>

    <div class="footer">
        <p>This report is confidential and intended for internal use only.</p>
        <p>Generated by Astrology Management System</p>
    </div>
</body>
</html>
