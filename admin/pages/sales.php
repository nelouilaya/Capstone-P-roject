<?php
checkAccess($userType);

$getOrdersThisMonth = $conn->prepare("SELECT
                                            COUNT(*) AS orders_this_month
                                        FROM orders_table
                                        WHERE MONTH(delivered_at) = MONTH(CURDATE())
                                        AND YEAR(delivered_at) = YEAR(CURDATE())
                                        AND order_status = 'Delivered'");
$getOrdersThisMonth->execute();
$ordersThisMonthResult = $getOrdersThisMonth->get_result();

$ordersThisMonth = $ordersThisMonthResult->fetch_assoc()["orders_this_month"];

$getTotalOrders = $conn->prepare("SELECT
                                            COUNT(*) AS total_orders
                                        FROM orders_table
                                        WHERE order_status = 'Delivered'");
$getTotalOrders->execute();
$totalOrdersResult = $getTotalOrders->get_result();

$totalOrders = $totalOrdersResult->fetch_assoc()["total_orders"];
?>

<main class="main" id="main">
    <?php include_once "../includes/admin/titlepage.php"; ?>

    <section class="section dashboard">

        <div class="row">

            <div class="col-xxl-4 col-md-6">

                <div class="card info-card sales-card">

                    <div class="card-body">
                        <h5 class="card-title"> Completed Orders <span>| Today </span></h5>

                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-calendar-day"></i>
                            </div>
                            <div class="ps-3">
                                <h6>
                                    <?php echo htmlspecialchars($ordersToday); ?>
                                </h6>

                                <span class="text-muted small pt-2 ps-1">
                                    Completed Orders Today
                                </span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="col-xxl-4 col-md-6">

                <div class="card info-card sales-card">

                    <div class="card-body">
                        <h5 class="card-title"> Completed Orders <span>| This Month </span></h5>

                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-calendar-month"></i>
                            </div>
                            <div class="ps-3">
                                <h6>
                                    <?php echo htmlspecialchars($ordersThisMonth); ?>
                                </h6>

                                <span class="text-muted small pt-2 ps-1">
                                    Completed Orders This Month
                                </span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="col-xxl-4 col-md-6">

                <div class="card info-card sales-card">

                    <div class="card-body">
                        <h5 class="card-title"> Completed Orders <span>| Total </span></h5>

                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-cart-check"></i>
                            </div>
                            <div class="ps-3">
                                <h6>
                                    <?php echo htmlspecialchars($totalOrders); ?>
                                </h6>

                                <span class="text-muted small pt-2 ps-1">
                                    Total Completed Orders
                                </span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="col-lg-12">

                <div class="card shadow-sm border-0 mb-4">

                    <div class="card-body p-4">

                        <div class="d-flex align-items-center justify-content-between mb-3">

                            <div class="d-flex align-items-center">
                                <div class="bg-warning rounded-circle me-3 d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px;">
                                    <i class="bi bi-calendar-month text-white fs-5"></i>
                                </div>

                                <div>
                                    <h4 class="fw-bold mb-0"> Total Orders: <span id="monthYear"></span> </h4>
                                    <small class="text-muted"> Data of total completed orders for the month of <span id="monthYear"></span>. </small>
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

                            <!-- Top Selling -->
                            <div class="col-12">
                                <div class="card shadow-sm border-0 mb-4">

                                    <div class="card-body p-4">

                                        <div class="d-flex align-items-center mb-3">
                                            <div class="bg-warning rounded-circle me-3 d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px;">
                                                <i class="bi bi-graph-up-arrow   text-white fs-5"></i>
                                            </div>

                                            <div>
                                                <h4 class="fw-bold mb-0"> Top Selling Products: <span id="monthYear"></span> </h4>
                                                <small class="text-muted"> Most product solds for the month of <span id="monthYear"></span>. </small>
                                            </div>

                                        </div>

                                        <!-- Top Selling Table -->
                                        <table class="table table-hover align-middle mb-0 userTable">

                                            <thead class="table-light">
                                                <tr>
                                                    <th scope="col" class="py-3 ps-4"> Product Image </th>
                                                    <th scope="col" class="py-3"> Product Name </th>
                                                    <th scope="col" class="py-3"> Price </th>
                                                    <th scope="col" class="py-3 text-center"> Sold </th>
                                                    <th scope="col" class="py-3"> Revenue </th>
                                                </tr>
                                            </thead>

                                            <tbody id="topSellingTbody"></tbody>
    
                                        </table>

                                    </div>
                                </div>
                            </div>
                            <!-- End Top Selling -->

                        </div>

                    </div>

                </div>

            </div>

            <div class="col-lg-12">

                <div class="card shadow-sm border-0 mb-4">

                    <div class="card-body p-4">

                        <div class="d-flex align-items-center justify-content-between mb-3">

                            <div class="d-flex align-items-center">
                                <div class="bg-warning rounded-circle me-3 d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px;">
                                    <i class="bi bi-calendar-range text-white fs-5"></i>
                                </div>

                                <div>
                                    <h4 class="fw-bold mb-0"> Total Orders: <span id="yearLabel"></span> </h4>
                                    <small class="text-muted"> Data of total orders for the year of <span id="yearLabel"></span>. </small>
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

                        <div id="totalMonthlyOrdersChart"></div>

                    </div>

                </div>

            </div>

        </div>

    </section>

</main>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        function updateMonthlySales() {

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
                    totalRevenue.innerHTML = "₱" + data.totalRevenue;

                    getTopProductSales(year, month);
                })
                .catch(error => {
                    console.error("Error fetching data:", error);
                });
        }

        document.getElementById('yearFilter1').addEventListener('change', updateMonthlySales);
        document.getElementById('monthFilter1').addEventListener('change', updateMonthlySales);

        function getTopProductSales(year, month) {

            const tbody = document.getElementById("topSellingTbody");
            tbody.innerHTML = "";

            fetch(`http://localhost/groove_monkey_bistro/api/salesApi.php?getMonthlyTopProducts=1&month=${month}&year=${year}`)
            .then(res => res.json())
            .then(result => {

                const data = result.data;

                if(data) {
                    data.forEach((d) => {
                        const row = `
                            <tr>
                                <!-- Product Preview -->
                                <th scope="row" class="ps-4">

                                    <div class="bg-light rounded p-1 d-inline-block shadow-sm">
                                        <img src="../uploads/product-images/${d.productImage}" alt="Product Image"
                                        style="width: 55px; height: 55px; object-fit: cover; border-radius: 4px;">
                                    </div>

                                </th>

                                <!-- Product Name -->
                                <td>
                                    <span class="text-primary fw-bold text-decoration-none d-block">
                                        ${d.productName}
                                    </span>
                                    <span class="text-muted" style="font-size: 0.75rem;">
                                        Category: ${d.productCategory}
                                    </span>
                                </td>

                                <!-- Price -->
                                <td class="text-dark fw-medium"> ₱${d.productPrice} </td>

                                <!-- Sold Units -->
                                <td class="text-center">
                                    <span class="text-success fw-bold">
                                        ${d.totalSolds}
                                    </span>
                                </td>

                                <!-- Revenue -->
                                <td>
                                    <span class="fw-bold text-success fs-6"> ₱${d.totalRevenue} </span>
                                </td>

                            </tr>
                        `;

                        tbody.innerHTML += row;
                    });
                }

                else {
                    console.log("No");
                }
            })

            .catch(error => {
                console.error("Error fetching data:", error);
            });
        }

        updateMonthlySales()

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

            fetch(`http://localhost/groove_monkey_bistro/api/salesApi.php?getMonthlySalesByYear=1&year=${year}`)
                .then(res => res.json())
                .then(result => {
                    const sorted = result.data.sort((a, b) => a.monthNumber - b.monthNumber);

                    const labels = sorted.map(i => i.month);
                    const data = sorted.map(i => i.totalOrders);

                    const selectedYear = result.data[0].year;

                    createChart({
                        elementId: 'totalMonthlyOrdersChart',
                        type: "bar",
                        categories: labels,
                        series: [{
                            name: "Orders",
                            data: data
                        }],
                        title: `Monthly Total Orders of ${selectedYear}`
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