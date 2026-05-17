<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order Successful</title>

<link rel="stylesheet" href="success.css">

</head>

<body>

<!-- Success Popup -->
<div class="success-overlay" id="successPopup">
    
    <div class="success-box">

        <div class="success-icon">✔</div>

        <h2>Order Placed!</h2>

        <p>Your order has been placed successfully.</p>

        <button class="success-btn" onclick="goOrders()">View Orders</button>

    </div>

</div>


<script>

window.onload = function(){
    document.getElementById("successPopup").style.display = "flex";
}

function goOrders(){
    window.location = "orders.php";
}

</script>

</body>
</html>