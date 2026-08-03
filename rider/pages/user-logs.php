<div class="main" id="main">
    <?php
        include_once "../includes/admin/titlepage.php";
    ?>

    <section class="section">

        <div class="row">
            
            <div class="col-lg-12">

                <div class="card shadow-sm border-0 mb-4">

                    <div class="card-body p-4">

                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-warning rounded-circle me-3 d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px;">
                                <i class="bi bi-clock-history text-white fs-5"></i>
                            </div>

                            <div>
                                <h4 class="fw-bold mb-0"> <?php echo htmlspecialchars($pageTitles[$pageName]); ?> </h4>
                                <small class="text-muted"> Recent Activities of each staff and riders. </small>
                            </div>

                        </div>
 
                        <div class="table-responsive">
                            <table class="table align-middle datatable userTable">

                                <thead>

                                    <tr>
                                        <th> User </th>
                                        <th> Activity </th>
                                        <th> Ativity Description </th>
                                        <th> Date </th>
                                    </tr>

                                </thead>

                                <tbody>

                                    <?php
                                        $showUserLogs = $conn->prepare("SELECT 
                                                                            ult.*,
                                                                            CONCAT(ut.first_name, ' ', ut.last_name) AS 'user'
                                                                        FROM users_logs_table ult
                                                                        LEFT JOIN users_table ut
                                                                        ON ult.username = ut.username  
                                                                        WHERE (? = 'Admin' OR ult.username = ?) AND ut.user_type != 'Customer'
                                                                        ORDER BY action_date DESC
                                                                        ");
                                        $showUserLogs->bind_param("ss", $userType, $loggedInUser);
                                        $showUserLogs->execute();

                                        $userLogsQueryResult = $showUserLogs->get_result();

                                        while($userLogsData = $userLogsQueryResult->fetch_array()) {
                                            
                                    ?>

                                        <tr>

                                            <td class="fw-bold">
                                                <?php echo htmlspecialchars($userLogsData["user"]); ?>
                                            </td>

                                            <td class="fw-bold">
                                                <?php echo htmlspecialchars($userLogsData["action"]); ?>
                                            </td>

                                            <td>
                                                <?php echo htmlspecialchars($userLogsData["action_description"]); ?>
                                            </td>

                                            <td>
                                                <?php echo htmlspecialchars(formatTimestamp($userLogsData["action_date"])); ?>
                                            </td>

                                        </tr>
                                    
                                    <?php
                                        }
                                    ?>

                                </tbody>
                                
                            </table>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

</div>