<?php
require('config.php');

if (isset($_POST['stripeToken'])) {
    \Stripe\Stripe::setVerifySslCerts(true); // You should keep SSL verification enabled in a production environment.

    $token = $_POST['stripeToken'];

    try {
        $data = \Stripe\Charge::create(array(
            "amount" => 50,                  // 50 cents ($0.50)
            "currency" => "usd",
            "description" => "Food Delivery Software",
            "source" => $token,
        ));

        // Check if the charge was successful
        if ($data->status === 'succeeded') {
            echo "Payment successful!";
        } else {
            echo "Payment failed. Please try again.";
        }
    } catch (\Stripe\Exception\CardException $e) {
        // Handle card errors
        echo "Payment failed. Card error: " . $e->getMessage();
    } catch (\Stripe\Exception\RateLimitException $e) {
        // Handle rate limit errors
        echo "Payment failed. Rate limit error: " . $e->getMessage();
    } catch (\Stripe\Exception\InvalidRequestException $e) {
        // Handle invalid request errors
        echo "Payment failed. Invalid request error: " . $e->getMessage();
    } catch (\Stripe\Exception\AuthenticationException $e) {
        // Handle authentication errors
        echo "Payment failed. Authentication error: " . $e->getMessage();
    } catch (\Stripe\Exception\ApiConnectionException $e) {
        // Handle API connection errors
        echo "Payment failed. API connection error: " . $e->getMessage();
    } catch (\Stripe\Exception\ApiErrorException $e) {
        // Handle other Stripe API errors
        echo "Payment failed. Stripe API error: " . $e->getMessage();
    }
}
?>
