<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pago con PayPal</title>
    <link rel="stylesheet" href="css/pago.css">
</head>
<body>
    <div class="paypal-container">
        <h1>Pagar con PayPal</h1>
        <div id="paypal-button-container"></div>
        <button class="back-button" onclick="location.href='home.php';">Volver</button>
    </div>
</body>
<script src="https://www.paypal.com/sdk/js?client-id=AQbQhI-faHnwdT2XRUmjZYty-qDdyB8W-I2_CNxC5sAfWiJYdI1CiaN8A39Ghqwlun2IMRMlg0lc1FGE&currency=MXN&commit=true"></script>
<script>
    paypal.Buttons({
        createOrder: function(data, actions) {
            return actions.order.create({
                purchase_units: [{
                    amount: {
                        value: '350'
                    }
                }]
            });
        },
        onApprove: function(data, actions) {
            return actions.order.capture().then(function(details) {
                window.location.href = "http://angel.com/paypal/paypal.html?orderID=" + data.orderID + "";
            });
        },
        onCancel: function(data) {
            // Opcional: Lógica para cuando se cancela la transacción
        }
    }).render('#paypal-button-container');
</script>
</html>

