<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $amount = $_POST['amount'];
    $order_id = $_POST['order_id'];
    $order_name = $_POST['order_name'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    echo($amount);
    echo $order_id;
    echo $order_name ;
    echo $name;
    echo $email;
    echo   $phone;

    // Khalti payment request parameters
    $args = [
        "return_url" => "http://localhost/project/payment-response.php",
        "website_url" => "http://localhost/project/checkout.php",
        "amount" => $amount * 100, // Convert to paiss
        "purchase_order_id" => $order_id,
        "purchase_order_name" => $order_name,
        "customer_info" => [
            "name" => $name,
            "email" => $email,
            "phone" => $phone
        ]
    ];

    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => "https://a.khalti.com/api/v2/epayment/initiate/",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_POSTFIELDS => json_encode($args),
        CURLOPT_HTTPHEADER => [
            "Authorization: Key live_secret_key_68791341fdd94846a146f0457ff7b455",
            "Content-Type: application/json"
        ],
    ]);

    $response = curl_exec($curl);
    curl_close($curl);
    
    $responseData = json_decode($response, true);

    if (isset($responseData['payment_url'])) {
        $cookie_name = "latest_order_id";
        $cookie_value = $order_id;
        setcookie($cookie_name, $cookie_value, time() + (2000 * 30), "/"); // 86400 = 1 day
        header("Location: " . $responseData['payment_url']);
        exit();
    } else {
        $res =  $responseData['payment_url'];
        $_SESSION['transaction_msg'] = `<script>
        console.log('$res')
            Swal.fire({ icon: "error", title: "Payment failed.", text: "Please try again." });
        </script>`;
        // header("Location: checkout.php");
        exit();
    }
}
?>
