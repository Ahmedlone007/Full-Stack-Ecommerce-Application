<?php
ob_start();
session_start();
require_once('../../admin/inc/config.php');
require __DIR__ . '/vendor/autoload.php';

use PayPal\Api\Amount;
use PayPal\Api\Payer;
use PayPal\Api\Payment;
use PayPal\Api\RedirectUrls;
use PayPal\Api\Transaction;
use PayPal\Auth\OAuthTokenCredential;
use PayPal\Rest\ApiContext;

// PayPal API credentials
$clientId = 'AYSiM0gjSwGgOt7MihxklgCs4pH7kg9f7hWsjTHsPhFZ-t6DsQrt3uQbpkdgdcacwGwVovYVNrcS1wzX';
$clientSecret = 'EPHPqUT6jqr5swkextkMqxkE-TacQr5YZLYlyvj09bRhyhaAtu3LsQdK1dtvITQj-7b37VvKLIe3ZVsv';

// Set up PayPal API context
$apiContext = new ApiContext(
    new OAuthTokenCredential($clientId, $clientSecret)
);
$apiContext->setConfig(
    array(
        'mode' => 'sandbox',
        'log.LogEnabled' => true,
        'log.FileName' => '../PayPal.log',
        'log.LogLevel' => 'DEBUG', // PLEASE USE 'INFO' LEVEL FOR LOGGING IN LIVE ENVIRONMENTS
        'cache.enabled' => true,
    )
);

// Fetch PayPal email from database
$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row) {
    $paypal_email = $row['paypal_email'];
}

$return_url = 'http://localhost/ecommerce/payment_success.php';
$cancel_url = 'http://localhost/ecommerce/payment.php';
$notify_url = 'http://localhost/ecommerce/payment/paypal/verify_process.php';

$item_name = 'Product Item(s)';
$item_amount = $_POST['final_total'];
$item_number = time();

$payment_date = date('Y-m-d H:i:s');

if (!isset($_POST["txn_id"]) && !isset($_POST["txn_type"])) {
    // Create new payer and method
    $payer = new Payer();
    $payer->setPaymentMethod("paypal");

    // Set redirect URLs
    $redirectUrls = new RedirectUrls();
    $redirectUrls->setReturnUrl($return_url)
                 ->setCancelUrl($cancel_url);

    // Set payment amount
    $amount = new Amount();
    $amount->setCurrency("USD")
           ->setTotal($item_amount);

    // Set transaction object
    $transaction = new Transaction();
    $transaction->setAmount($amount)
                ->setDescription($item_name)
                ->setInvoiceNumber($item_number);

    // Create the full payment object
    $payment = new Payment();
    $payment->setIntent("sale")
            ->setPayer($payer)
            ->setRedirectUrls($redirectUrls)
            ->setTransactions(array($transaction));

    try {
        $payment->create($apiContext);

        // Insert payment info into database
        $statement = $pdo->prepare("INSERT INTO tbl_payment (
                            customer_id,
                            customer_name,
                            customer_email,
                            payment_date,
                            txnid, 
                            paid_amount,
                            card_number,
                            card_cvv,
                            card_month,
                            card_year,
                            bank_transaction_info,
                            payment_method,
                            payment_status,
                            shipping_status,
                            payment_id
                            ) 
                            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
        $sql = $statement->execute(array(
                            $_SESSION['customer']['cust_id'],
                            $_SESSION['customer']['cust_name'],
                            $_SESSION['customer']['cust_email'],
                            $payment_date,
                            '',
                            $item_amount,
                            '',
                            '',
                            '',
                            '',
                            '',
                            'PayPal',
                            'Pending',
                            'Pending',
                            $item_number
                        ));

        // Handle cart and update stock as before
        // ...
        
        // Redirect the user to PayPal
        foreach ($payment->getLinks() as $link) {
            if ($link->getRel() == 'approval_url') {
                $redirectUrl = $link->getHref();
                header("Location: $redirectUrl");
                exit();
            }
        }

    } catch (PayPal\Exception\PayPalConnectionException $ex) {
        echo "Exception: " . $ex->getMessage() . PHP_EOL;
        var_dump($ex->getData());
    }
} else {
    // Handle PayPal response (IPN)
    // Read the IPN message from PayPal and validate
    // ...

    // Check the payment status and update the database accordingly
    // ...
}
