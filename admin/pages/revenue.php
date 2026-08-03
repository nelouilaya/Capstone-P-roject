<?php
    checkAccess($userType);
    
    $getRevenueThisMonth = $conn->prepare("SELECT
                                            SUM(total_price) AS revenue_this_month
                                        FROM orders_table
                                        WHERE MONTH(delivered_at) = MONTH(CURDATE())
                                        AND YEAR(delivered_at) = YEAR(CURDATE())
                                        AND order_status = 'Delivered'");
    $getRevenueThisMonth->execute();
    $revenueThisMonthResult = $getRevenueThisMonth->get_result();

    $revenueThisMonth = $revenueThisMonthResult->fetch_assoc()["revenue_this_month"];

    $getTotalRevenue = $conn->prepare("SELECT
                                            SUM(total_price) AS total_revenue
                                        FROM orders_table
                                        WHERE order_status = 'Delivered'");
    $getTotalRevenue->execute();
    $totalRevenueResult = $getTotalRevenue->get_result();

    $totalRevenue = $totalRevenueResult->fetch_assoc()["total_revenue"];
?>

<main class="main" id="main">
    <?php include_once "../includes/admin/titlepage.php"; ?>

    <section class="section dashboard">

        <div class="row">

            <div class="col-xxl-4 col-md-6">

                <div class="card info-card sales-card">

                    <div class="card-body">
                        <h5 class="card-title"> Revenue <span>| Today </span></h5>

                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-calendar-day"></i>
                            </div>
                            <div class="ps-3">
                                <h6>
                                    ₱<?php echo htmlspecialchars(amountFormatter($revenueToday)); ?>
                                </h6>

                                <span class="text-muted small pt-2 ps-1">
                                    Revenue Today
                                </span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="col-xxl-4 col-md-6">

                <div class="card info-card sales-card">

                    <div class="card-body">
                        <h5 class="card-title"> Revenue <span>| This Month </span></h5>

                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-calendar-month"></i>
                            </div>
                            <div class="ps-3">
                                <h6>
                                    ₱<?php echo htmlspecialchars(amountFormatter($revenueThisMonth)); ?>
                                </h6>

                                <span class="text-muted small pt-2 ps-1">
                                    Revenue This Month
                                </span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="col-xxl-4 col-md-6">

                <div class="card info-card sales-card">

                    <div class="card-body">
                        <h5 class="card-title"> Revenue <span>| Total </span></h5>

                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-cart-check"></i>
                            </div>
                            <div class="ps-3">
                                <h6>
                                    ₱<?php echo htmlspecialchars(amountFormatter($totalRevenue)); ?>
                                </h6>

                                <span class="text-muted small pt-2 ps-1">
                                    Total Revenue
                                </span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Revenue -->
            <div class="col-lg-12">

                <div class="card shadow-sm border-0 mb-4">

                    <div class="card-body p-4">

                        <div class="d-flex align-items-center justify-content-between mb-3">

                            <div class="d-flex align-items-center">
                                <div class="bg-warning rounded-circle me-3 d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px;">
                                    <i class="bi bi-calendar-month text-white fs-5"></i>
                                </div>

                                <div>
                                    <h4 class="fw-bold mb-0"> Total Revenue: <span id="monthYear"></span> </h4>
                                    <small class="text-muted"> Data of total revenue for the month of <span id="monthYear"></span>. </small>
                                </div>
                            </div>

                            <div class="d-flex align-items-center gap-2">

                                <div class="input-group">

                                    <div class="input-group-prepend">
                                        <label class="input-group-text" for="yearFilter1">
                                            Filter Year
                                        </label>
                                    </div>

                                    <select id="yearFilter1" class="form-select" name="salesYear">

                                        <?php
                                        $getYears = $conn->prepare("
                                                                    SELECT DISTINCT YEAR(delivered_at) AS year
                                                                    FROM orders_table    
                                                                    WHERE delivered_at IS NOT NULL
                                                                    ORDER BY year DESC
                                                                    ");

                                        $getYears->execute();
                                        $yearsResult = $getYears->get_result();

                                        $currentYear = date("Y");

                                        while ($yearData = $yearsResult->fetch_assoc()) {
                                            $yearValue = $yearData["year"];
                                        ?>

                                            <option value="<?= htmlspecialchars($yearValue) ?>"
                                                <?= ($yearValue == $currentYear) ? "selected" : "" ?>>
                                                <?= htmlspecialchars($yearValue) ?>
                                            </option>

                                        <?php } ?>

                                    </select>

                                </div>

                                <div class="input-group">

                                    <div class="input-group-prepend">
                                        <label class="input-group-text" for="monthFilter1">
                                            Filter Month
                                        </label>
                                    </div>

                                    <select id="monthFilter1" class="form-select" name="salesMonth">

                                        <?php
                                        $getMonths = $conn->prepare("
                                                                    SELECT DISTINCT 
                                                                        MONTH(delivered_at) AS month_number,
                                                                        DATE_FORMAT(delivered_at, '%M') AS month
                                                                    FROM orders_table
                                                                    WHERE delivered_at IS NOT NULL
                                                                    ORDER BY month_number ASC;
                                                                ");

                                        $getMonths->execute();
                                        $monthsResult = $getMonths->get_result();

                                        $currentMonth = date("m");

                                        while ($monthData = $monthsResult->fetch_assoc()) {
                                            $monthValue = $monthData["month_number"];
                                        ?>

                                            <option value="<?= htmlspecialchars($monthValue) ?>"
                                                <?= ($monthValue == $currentMonth) ? "selected" : "" ?>>
                                                <?= htmlspecialchars($monthData["month"]) ?>
                                            </option>

                                        <?php } ?>

                                    </select>

                                </div>

                            </div>

                        </div>

                        <div class="row">

                            <div class="col-xxl-6 col-md-12">

                                <div class="card info-card sales-card">

                                    <div class="card-body">
                                        <h5 class="card-title"> Completed Orders <span>| <span id="monthYear"></span> </span></h5>

                                        <div class="d-flex align-items-center">
                                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                                <i class="bi bi-cart-check"></i>
                                            </div>
                                            <div class="ps-3">

                                                <h6 id="totalOrdersThisMonth">
                                                    0
                                                </h6>

                                                <span class="text-muted small pt-2 ps-1">
                                                    Completed Orders of <span id="monthYear"></span>
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="col-xxl-6 col-md-12">

                                <div class="card info-card sales-card">

                                    <div class="card-body">
                                        <h5 class="card-title"> Total Revenue <span>| <span id="monthYear"></span> </span></h5>

                                        <div class="d-flex align-items-center">

                                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                                <i class="bi bi-cash-stack"></i>
                                            </div>

                                            <div class="ps-3">
                                                <h6 id="totalRevenueThisMonth">
                                                    Php. 0
                                                </h6>

                                                <span class="text-muted small pt-2 ps-1">
                                                    Total Revenue of <span id="monthYear"></span>
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>

                    </div>

                </div>

            </div>
            <!-- End Revenue -->

            <!-- Revenue -->
            <div class="col-lg-12">

                <div class="card shadow-sm border-0 mb-4">

                    <div class="card-body p-4">

                        <div class="d-flex align-items-center justify-content-between mb-3">

                            <div class="d-flex align-items-center">
                                <div class="bg-warning rounded-circle me-3 d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px;">
                                    <i class="bi bi-calendar-range text-white fs-5"></i>
                                </div>

                                <div>
                                    <h4 class="fw-bold mb-0"> Total Reveue: <span id="yearLabel"></span> </h4>
                                    <small class="text-muted"> Data of total revenue for the year of <span id="yearLabel"></span>. </small>
                                </div>
                            </div>

                            <div class="d-flex align-items-center gap-2">

                                <div class="input-group">

                                    <div class="input-group-prepend">
                                        <label class="input-group-text" for="yearFilter2">
                                            Filter Year
                                        </label>
                                    </div>

                                    <select id="yearFilter2" class="form-select" name="salesYear">

                                        <?php
                                        $getYears = $conn->prepare("
                                                                    SELECT DISTINCT YEAR(delivered_at) AS year
                                                                    FROM orders_table    
                                                                    WHERE delivered_at IS NOT NULL
                                                                    ORDER BY year DESC
                                                                    ");

                                        $getYears->execute();
                                        $yearsResult = $getYears->get_result();

                                        $currentYear = date("Y");

                                        while ($yearData = $yearsResult->fetch_assoc()) {
                                            $yearValue = $yearData["year"];
                                        ?>

                                            <option value="<?= htmlspecialchars($yearValue) ?>"
                                                <?= ($yearValue == $currentYear) ? "selected" : "" ?>>
                                                <?= htmlspecialchars($yearValue) ?>
                                            </option>

                                        <?php } ?>

                                    </select>

                                </div>

                            </div>

                        </div>

                        <div id="totalMonthlyRevenueChart"></div>
           
                    </div>

                </div>

            </div>
            <!-- End Revenue -->

        </div>

    </section>
    
</main>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        function updateMonthlyRevenue() {

            const year = document.getElementById('yearFilter1').value;
            const month = document.getElementById('monthFilter1').value;

            fetch(`http://localhost/groove_monkey_bistro/api/salesApi.php?getMonthlySales=1&month=${month}&year=${year}`)
                .then(res => res.json())
                .then(result => {
                    const data = result.data[0];

                    let monthYear = document.querySelectorAll('#monthYear');
                    let totalOrders = document.getElementById("totalOrdersThisMonth");
                    let totalRevenue = document.getElementById("totalRevenueThisMonth");

                    monthYear.forEach((month) => {
                        month.innerHTML = data.month;
                    });

                    totalOrders.innerHTML = data.totalOrders;
                    totalRevenue.innerHTML = "Php. " + data.totalRevenue;
                })
                .catch(error => {
                    console.error("Error fetching data:", error);
                });
        }

        document.getElementById('yearFilter1').addEventListener('change', updateMonthlyRevenue);
        document.getElementById('monthFilter1').addEventListener('change', updateMonthlyRevenue);

        updateMonthlyRevenue()

    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        function updateMonthlyOrdersChart() {

            const year = document.getElementById('yearFilter2').value;
            const yearLabel = document.querySelectorAll("#yearLabel");


            yearLabel.forEach((year2) => {
                year2.innerHTML = year;
            });

            fetch(`http://localhost/groove_monkey_bistro/api/salesApi.php?getMonthlyRevenueByYear=1&year=${year}`)
                .then(res => res.json())
                .then(result => {
                    const sorted = result.data.sort((a, b) => a.monthNumber - b.monthNumber);

                    console.log(sorted);

                    const labels = sorted.map(i => i.month);
                    const data = sorted.map(i => i.totalRevenue);

                    const selectedYear = result.data[0].year;

                    createChart({
                        elementId: 'totalMonthlyRevenueChart',
                        type: "bar",
                        categories: labels,
                        series: [{
                            name: "Revenue",
                            data: data,
                            format: "currency"
                        }],
                        title: `Monthly Total Revenue of ${selectedYear}`
                    });
                })
                .catch(error => {
                    console.error("Error fetching monthly chart data:", error);
                });
        }

        document.getElementById('yearFilter2').addEventListener('change', updateMonthlyOrdersChart);

        updateMonthlyOrdersChart()

    });
</script>