<div class="container-fluid">
    <div class="row">
        <div class="col-sm-2">
            <h1><?php echo htmlspecialchars($_SESSION["lawyer_name"]); ?></h1>
            <br>
            <ul id="side_menu" class="nav nav-pills nav-stacked">
                <li><a href="lawyer_dashboard.php"><span class="glyphicon glyphicon-comment"></span>&nbsp; Profile</a></li>
                <li><a href="lawyer_dashboard.php?q=currentcases"><span class="glyphicon glyphicon-list-alt"></span>&nbsp; Current Cases</a></li>
                <li><a href="lawyer_dashboard.php?q=finishedcases"><span class="glyphicon glyphicon-ok"></span>&nbsp; Finished Cases</a></li>
                <li><a href="lawyer_dashboard.php?q=managerequests"><span class="glyphicon glyphicon-briefcase"></span>&nbsp; Manage Requests</a></li>
                <li class="active"><a href="lawyer_dashboard.php?q=invoice"><span class="glyphicon glyphicon-credit-card"></span>&nbsp; Your Invoice</a></li>
            </ul>
        </div>

        <div class="col-sm-10">
            <h1>Invoice Layout</h1>
            <?php
            require_once "includes/db.php";
            if ($con) {
                // Handle form submission for new or updated invoice data
                if (isset($_POST['invoice_submit'])) {
                    // Sanitize input to avoid XSS
                    $retainer = (int) $_POST['retainer'];
                    $hearing = (int) $_POST['hearing'];
                    $consult = (int) $_POST['consult'];

                    // If invoice already exists, update it
                    if (isset($_POST['invoice_id']) && $_POST['invoice_id'] > 0) {
                        $invoice_id = (int) $_POST['invoice_id'];
                        $stmt = $con->prepare("UPDATE invoice SET retainer = ?, hearing = ?, consulting = ? WHERE invoice_id = ?");
                        $stmt->bind_param("iiii", $retainer, $hearing, $consult, $invoice_id);
                        if ($stmt->execute()) {
                            echo "<p>Invoice updated successfully!</p>";
                        } else {
                            echo "<p>Failed to update the invoice. Please try again later.</p>";
                        }
                    } else {
                        $stmt = $con->prepare("SELECT retainer, hearing, consulting from invoice where lawyer_id = ?");
                        $stmt->bind_param('i', $_SESSION['lawyer_id']);
                        $stmt->execute();
                        $stmt->store_result();
                        $stmt->bind_result($retainer, $hearing, $consulting);
                        $stmt->fetch();
                        echo "
                            <p class='invoice_info'>Retainer Fees: {$retainer} </p>
                            <p class='invoice_info'>Per Hearing Fees: {$hearing} </p>
                            <p class='invoice_info'>Consulting Fees: {$consulting} </p>
                            ";
                    }
                }
                    
        

                // Fetch existing invoice data if available
                $stmt = $con->prepare("SELECT invoice_id, retainer, hearing, consulting FROM invoice WHERE lawyer_id = ?");
                $stmt->bind_param('i', $_SESSION['lawyer_id']);
                $stmt->execute();
                $stmt->store_result();
                $numRows = $stmt->num_rows;

                if ($numRows == 0) {
                    echo '
                    <p>Please fill in details for your invoice layout</p>
                    <form action="" method="post">
                        <input type="number" placeholder="Retainer Fees" name="retainer" required>
                        <input type="number" placeholder="Per Hearing Fees" name="hearing" required>
                        <input type="number" placeholder="Consulting Fees" name="consult" required>
                        <button type="submit" name="invoice_submit">Submit Invoice</button>
                    </form>';
                } else {
                    // Output the existing invoice data into the form for updating
                    $stmt->bind_result($invoice_id, $retainer, $hearing, $consulting);
                    $stmt->fetch();
                    echo '
                    <p>Invoice Information:</p>
                    <form action="" method="post">
                        <input type="hidden" name="invoice_id" value="' . $invoice_id . '">
                        <p>Retainer</p>
                        <input type="number" placeholder="Retainer Fees" name="retainer" value="'. $retainer . '" required>
                        <p>Hearing</p>
                        <input type="number" placeholder="Per Hearing Fees" name="hearing" value="'. $hearing . '" required>
                        <p>Consulting</p>
                        <input type="number" placeholder="Consulting Fees" name="consult" value="' . $consulting . '" required>
                        <button type="submit" name="invoice_submit">Update Invoice</button>
                    </form>';
                }
            } else {
                echo "<p>Server Error. Please try again later.</p>";
            }
            ?>
        </div>
    </div>
</div>
