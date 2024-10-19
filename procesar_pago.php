<?php
// Incluir las credenciales de PayPal
include 'paypal_config.php';

// Obtener el token de acceso
$accessToken = obtenerAccessToken();

// URL para crear el pago en PayPal
$url = "https://api.sandbox.paypal.com/v1/payments/payment";

// Datos del pago
$paymentData = [
    "intent" => "sale",
    "payer" => [
        "payment_method" => "paypal"
    ],
    "transactions" => [
        [
            "amount" => [
                "total" => "20.00", // Monto total del producto
                "currency" => "USD"
            ],
            "description" => "Compra de Camiseta Deportiva"
        ]
    ],
    "redirect_urls" => [
        "return_url" => "http://localhost/mi_tienda/paypal_success.php?success=true",
        "cancel_url" => "http://localhost/mi_tienda/paypal_cancel.php?success=false"
    ]
];

// Inicializar cURL para crear el pago
$curl = curl_init($url);
curl_setopt($curl, CURLOPT_HTTPHEADER, array(
    "Content-Type: application/json",
    "Authorization: Bearer $accessToken"
));
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($paymentData));
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($curl);
$err = curl_error($curl);
curl_close($curl);

if ($err) {
    die("Error al crear el pago: " . $err);
} else {
    $response = json_decode($response);
    
    // Redirigir al usuario a PayPal para que complete el pago
    foreach ($response->links as $link) {
        if ($link->rel == "approval_url") {
            header("Location: " . $link->href);
            exit();
        }
    }
}
?>
