<?php
session_start();

echo "<h3>Bank Details from Session</h3>";

echo "Bank Name: " . $_SESSION["bank_name"] . "<br>";
echo "Account Holder: " . $_SESSION["account_holder"] . "<br>";
echo "Account Number: " . $_SESSION["account_number"] . "<br>";
echo "IFSC Code: " . $_SESSION["ifsc_code"] . "<br>";
echo "Branch: " . $_SESSION["branch"] . "<br>";
?>
