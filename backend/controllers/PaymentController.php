<?php
session_start();

// eSewa sandbox merchant info
$merchant_code = "EPAYTEST"; // sandbox code
$success_url = "http://localhost/LuxBags/success.php";
$failure_url = "http://localhost/LuxBags/failure.php";

// Get POST data
$product_name = $_POST['product_name'] ?? "Unknown Product";
$amount = $_POST['amount'] ?? 0;
$txnid = uniqid("TXN_");

// Store transaction info
$_SESSION['txnid'] = $txnid;
$_SESSION['amount'] = $amount;

// eSewa payment URL
$esewa_url = "https://uat.esewa.com.np/epay/main";
?>

<form id="esewaForm" action="<?php echo $esewa_url; ?>" method="POST">
    <input type="hidden" name="tAmt" value="<?php echo $amount; ?>">
    <input type="hidden" name="amt" value="<?php echo $amount; ?>">
    <input type="hidden" name="txAmt" value="0">
    <input type="hidden" name="psc" value="0">
    <input type="hidden" name="pdc" value="0">
    <input type="hidden" name="pid" value="<?php echo $txnid; ?>">
    <input type="hidden" name="scd" value="<?php echo $merchant_code; ?>">
    <input type="hidden" name="su" value="<?php echo $success_url; ?>">
    <input type="hidden" name="fu" value="<?php echo $failure_url; ?>">
</form>

<script>
document.getElementById("esewaForm").submit();
</script>
