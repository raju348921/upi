<?php
ob_start();
include("config.php");
session_start();

if (isset($_POST['upigate'])) {
    $amount = $_POST['amount'];
    $planid = $_POST['planid'];

    $order_id = 'payzero' . time() . rand(11111, 99999);

    // Store order and plan in cookies
    setcookie('order_id_cookie', $order_id, time() + 3600, '/');
    setcookie('planid_cookie', $planid, time() + 3600, '/');

    $url = 'https://' . $_SERVER["SERVER_NAME"] . '/api/create-order';
    $callbackurl = "https://" . $_SERVER["SERVER_NAME"] . "/auth/lib/callback";

    $data = [
        'customer_mobile' => '1234567890',
        'user_token'      => $token,
        'amount'          => $amount,
        'order_id'        => $order_id,
        'redirect_url'    => $callbackurl,
        'remark1'         => 'test1',
        'remark2'         => 'test2',
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    if (curl_errno($ch)) {
        error_log('cURL Error: ' . curl_error($ch));
    }
    curl_close($ch);

    $jsonResponse = json_decode($response, true);

    if ($jsonResponse !== null && isset($jsonResponse['result']['payment_url'])) {
        header('Location: ' . $jsonResponse['result']['payment_url']);
        exit;
    } else {
        echo 'Failed to decode JSON response or missing payment URL.';
    }
}
ob_end_flush();
