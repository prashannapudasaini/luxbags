<?php
session_start();

$verify_url = "https://uat.esewa.com.np/epay/transrec";
$pid = $_GET['pid'];
$amt = $_GET['amt'];
$tAmt = $_GET['tAmt'];
$scd = "EPAYTEST"; // merchant code

$fields = [
    'amt' => $amt,
    'scd' => $scd,
    'pid' => $pid,
    'txAmt' => 0,
    'pdc' => 0,
    'psc' => 0
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $verify_url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($fields));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
curl_close($ch);

if(strpos($response, "Success") !== false){
    echo "<h2>Payment Successful!</h2>";
    echo "<p>Transaction ID: ".$pid."</p>";
    echo "<p>Amount: Rs ".$amt."</p>";
    // Optionally update your database here
}else{
    echo "<h2>Payment Verification Failed!</h2>";
}
?>
