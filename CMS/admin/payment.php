<div class="container-fluid">
    <div class="row">
        <div class="col-sm-2">
            <h1>
                <?php echo $_SESSION["admin_name"]; ?>
            </h1>
            <br>
            <ul id="side_menu" class="nav nav-pills nav-stacked">
                <li class="">
                    <a href="admin_dashboard.php">
                        <span class="glyphicon glyphicon-list-alt"></span>
                        &nbsp; Current Cases
                    </a>
                </li>
                <li class="">
                    <a href="admin_dashboard.php?q=finishedcases">
                        <span class="glyphicon glyphicon-ok"></span>
                        &nbsp; Finished Cases
                    </a>
                </li>
                <li class="">
                    <a href="admin_dashboard.php?q=managelawyers">
                        <span class="glyphicon glyphicon-user"></span>
                        &nbsp; Manage Lawyers
                    </a>
                </li>
                <li class="">
                    <a href="admin_dashboard.php?q=feedbacks">
                        <span class="glyphicon glyphicon-comment"></span>
                        &nbsp; Feedbacks
                    </a>
                </li>
                <li class="active">
                    <a href="admin_dashboard.php?q=payment">
                        <span class="glyphicon glyphicon-credit-card"></span>
                        &nbsp; Payments
                    </a>
                </li>
            </ul>
        </div> <!-- div ending for side navigation -->

        <div class="col-sm-10">
            <h1>Payments</h1>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <tr>
                        <th>Sr. No</th>
                        <th>Client Name</th>
                        <th>Lawyer Name</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>UPI ID</th>
                        <th>Transaction ID</th>
                        <th>Referral Code</th>
                        <th>Payment Date</th>
                    </tr>
                    <?php
                        require_once("includes/db.php");

                        if ($con) {
                            $x = 1;
                            // Updated query to get client and lawyer names using first and last names
                            $stmt = $con->prepare("
                                SELECT p.invoice_id, 
                                       CONCAT(c.client_first_name, ' ', c.client_last_name) AS client_name, 
                                       CONCAT(l.lawyer_first_name, ' ', l.lawyer_last_name) AS lawyer_name, 
                                       p.name, p.phone, p.email, 
                                       p.upi_id, p.transaction_id, p.referral_code, p.created_at
                                FROM payment p
                                JOIN client c ON p.client_id = c.client_id
                                JOIN lawyer_login l ON p.lawyer_id = l.lawyer_id
                                ORDER BY p.created_at DESC
                            ");
                            $stmt->execute();
                            $stmt->store_result();
                            $stmt->bind_result($invoice_id, $client_name, $lawyer_name, $name, $phone, $email, 
                                               $upi_id, $transaction_id, $referral_code, $created_at);

                            // Loop to display each row of payment data
                            while ($stmt->fetch()) {
                                echo "
                                <tr>
                                    <td>{$x}</td>
                                    <td>{$client_name}</td>
                                    <td>{$lawyer_name}</td>
                                    <td>{$name}</td>
                                    <td>{$phone}</td>
                                    <td>{$email}</td>
                                    <td>{$upi_id}</td>
                                    <td>{$transaction_id}</td>
                                    <td>{$referral_code}</td>
                                    <td>{$created_at}</td>
                                </tr>";
                                $x++;
                            }
                        } else {
                            echo "<tr><td colspan='10'>Error: Unable to fetch data</td></tr>";
                        }
                    ?>
                </table>
            </div>
        </div>
    </div>
</div>
