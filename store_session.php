<?php
session_start();

// Store bank details in session
$_SESSION["bank_name"] = "State Bank of India";
$_SESSION["account_holder"] = "Rathindra Hal";
$_SESSION["account_number"] = "123456789012";
$_SESSION["ifsc_code"] = "SBIN0001234";
$_SESSION["branch"] = "Bangalore";

echo "Bank details stored in session successfully.<br>";
echo "<a href='display_session.php'>View Bank Details</a>";
?>
