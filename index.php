<?php
include 'auth.php';
include 'header.php';

// Fetch invoice and receipt data for the last 30 days
$invoiceData = $database->query("SELECT DATE(invoiceDate) as date, SUM(amount) as total FROM invoice WHERE invoiceDate >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) GROUP BY DATE(invoiceDate)")->fetchAll();
$receiptData = $database->query("SELECT DATE(receiptDate) as date, SUM(amount) as total FROM receipt WHERE receiptDate >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) GROUP BY DATE(receiptDate)")->fetchAll();

// Prepare data for the chart
$dates = [];
$invoiceTotals = [];
$receiptTotals = [];

for ($i = 30; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $dates[] = $date;
    $invoiceTotals[$date] = 0;
    $receiptTotals[$date] = 0;
}

foreach ($invoiceData as $invoice) {
    $invoiceTotals[$invoice['date']] = $invoice['total'];
}

foreach ($receiptData as $receipt) {
    $receiptTotals[$receipt['date']] = $receipt['total'];
}
?>

<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
    </div>

    <!-- Content Row -->
    <div class="row">
        <!-- Bar Chart -->
        <div class="col-xl-12 col-lg-12">
            <div class="card shadow mb-4">
                <!-- Card Header - Dropdown -->
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Invoices & Receipts (Last 30 Days)</h6>
                </div>
                <!-- Card Body -->
                <div class="card-body">
                    <div class="chart-bar">
                        <canvas id="myBarChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.container-fluid -->

<script src="vendor/chart.js/Chart.min.js"></script>
<script>
    // Set new default font family and font color to mimic Bootstrap's default styling
    Chart.defaults.global.defaultFontFamily = 'Nunito', '-apple-system,system-ui,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';
    Chart.defaults.global.defaultFontColor = '#858796';

    // Bar Chart Example
    var ctx = document.getElementById("myBarChart");
    var myBarChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($dates); ?>,
            datasets: [{
                label: "Invoices",
                backgroundColor: "#4e73df",
                hoverBackgroundColor: "#2e59d9",
                borderColor: "#4e73df",
                data: <?php echo json_encode(array_values($invoiceTotals)); ?>,
            }, {
                label: "Receipts",
                backgroundColor: "#1cc88a",
                hoverBackgroundColor: "#17a673",
                borderColor: "#1cc88a",
                data: <?php echo json_encode(array_values($receiptTotals)); ?>,
            }],
        },
        options: {
            maintainAspectRatio: false,
            layout: {
                padding: {
                    left: 10,
                    right: 25,
                    top: 25,
                    bottom: 0
                }
            },
            scales: {
                xAxes: [{
                    time: {
                        unit: 'date'
                    },
                    gridLines: {
                        display: false,
                        drawBorder: false
                    },
                    ticks: {
                        maxTicksLimit: 31
                    },
                    maxBarThickness: 25,
                }],
                yAxes: [{
                    ticks: {
                        min: 0,
                        max: Math.max(...<?php echo json_encode(array_values($invoiceTotals)); ?>, ...<?php echo json_encode(array_values($receiptTotals)); ?>) + 100,
                        maxTicksLimit: 5,
                        padding: 10,
                        // Include a dollar sign in the ticks
                        callback: function(value, index, values) {
                            return '₹' + value;
                        }
                    },
                    gridLines: {
                        color: "rgb(234, 236, 244)",
                        zeroLineColor: "rgb(234, 236, 244)",
                        drawBorder: false,
                        borderDash: [2],
                        zeroLineBorderDash: [2]
                    }
                }],
            },
            legend: {
                display: false
            },
            tooltips: {
                titleMarginBottom: 10,
                titleFontColor: '#6e707e',
                titleFontSize: 14,
                backgroundColor: "rgb(255,255,255)",
                bodyFontColor: "#858796",
                borderColor: '#dddfeb',
                borderWidth: 1,
                xPadding: 15,
                yPadding: 15,
                displayColors: false,
                caretPadding: 10,
                callbacks: {
                    label: function(tooltipItem, chart) {
                        var datasetLabel = chart.datasets[tooltipItem.datasetIndex].label || '';
                        return datasetLabel + ': ₹' + tooltipItem.yLabel;
                    }
                }
            },
        }
    });
</script>

<?php include 'footer.php'; ?>
