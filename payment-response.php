<?php
session_start();
include('config.php');

$pidx = $_GET['pidx'] ?? null;

if ($pidx) {
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => "https://a.khalti.com/api/v2/epayment/lookup/",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_POSTFIELDS => json_encode(["pidx" => $pidx]),
        CURLOPT_HTTPHEADER => [
            "Authorization: Key live_secret_key_68791341fdd94846a146f0457ff7b455",
            "Content-Type: application/json"
        ],
    ]);

    $response = curl_exec($curl);
    curl_close($curl);

    $responseArray = json_decode($response, true);
    
    if (!is_array($responseArray) || !isset($responseArray['status'])) {
        $_SESSION['transaction_msg'] = '<script>
            Swal.fire({ icon: "error", title: "Invalid response from Khalti." });
        </script>';
        header("Location: checkout.php");
        exit();
    }

    if ($responseArray['status'] === "Completed") {

        $resTransactionId = $responseArray["transaction_id"];
        $resTotalAmount = $responseArray["total_amount"];
        $resStatus = $responseArray["status"];
        $userId = $_SESSION['id'];
        $order_id = $_COOKIE["latest_order_id"];
        unset($_SESSION['cart']);
        unset($_SESSION['tp']);
        
$query = mysqli_query($con, "INSERT INTO payments (`transaction_id`, `pidx`, `total_amount`, `status`, `user_id`, `order_id`) VALUES ('$resTransactionId', '$pidx', '$resTotalAmount', '$resStatus', '$userId', '$order_id')");

        $_SESSION['transaction_msg'] = '<script>
            Swal.fire({ icon: "success", title: "Payment Successful", text: "Thank you for your payment!" });
        </script>';
        header("Location: message.php");
        exit();
    } else {
        $_SESSION['transaction_msg'] = '<script>
            Swal.fire({ icon: "error", title: "Payment Failed", text: "Transaction could not be completed." });
        </script>';
        header("Location: index.php");
        exit();
    }
}
?>
