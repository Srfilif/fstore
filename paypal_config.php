<?php
// Credenciales de tu cuenta PayPal
$clientId = 'ATJgCxSU7KcU5Esd_eR4bFuEGpwdR3_6-upWrfn53rJlgXWBvqMCg1MdKuh79-umXI4R73Vk_Ch9Zlj4'; // Reemplaza con tu Client ID
$secret = 'EODbuJhe7MvcBQ3qhFmH6AeJ8LA2RzDHPUqDkM7u5e2pE64Nh8_M-6Im0jRPO4KQ4TUkSWsMbiiaCmqD';  // Reemplaza con tu Secret Key

// Función para obtener el token de acceso de PayPal
function obtenerAccessToken() {
    global $clientId, $secret;
    
    // URL de PayPal para obtener el token de acceso
    $url = "https://api.sandbox.paypal.com/v1/oauth2/token";

    $curl = curl_init($url);
    curl_setopt($curl, CURLOPT_HTTPHEADER, array(
        "Accept: application/json",
        "Accept-Language: en_US"
    ));
    curl_setopt($curl, CURLOPT_USERPWD, "$clientId:$secret");
    curl_setopt($curl, CURLOPT_POSTFIELDS, "grant_type=client_credentials");
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);

    if ($err) {
        die("Error al obtener el token de acceso: " . $err);
    } else {
        $response = json_decode($response);
        return $response->access_token;
    }
}
?>
