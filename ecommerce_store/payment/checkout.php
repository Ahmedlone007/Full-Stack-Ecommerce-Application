<?php
error_reporting(0);
session_start();
//print_r($_SESSION);
// Collect titles from $_SESSION['cart_item']
$titles = array_column($_SESSION['cart_item'], 'title');

// Implode titles with a comma
$item_titles = implode(', ', $titles);

// Store the result in a new session variable

$_SESSION['item_title'] = $item_titles;


error_reporting(0);
if(empty($_SESSION["user_id"])) {
   
  $_SESSION['message_login']='Please login First to Proceed the checkout process';
  header('location: login.php');
}
else
{
	?>

<!DOCTYPE html>
<html lang="en">
<head>
           <?php  require_once('src/header_assets.php'); ?>

	</head>

<body>

<?php  require_once('src/header.php'); ?>
	  
	<?php
	
function function_alert() { 
      

    echo "<script>alert('Thank you. Your Order has been placed!');</script>"; 
    echo "<script>window.location.replace('your_orders.php');</script>"; 
} 

require('stripe/config.php');
if($_GET['action']=="stripe_payment")
{
//stripe  start 


if (isset($_POST['stripeToken'])) {
    \Stripe\Stripe::setVerifySslCerts(true); // You should keep SSL verification enabled in a production environment.

    $token = $_POST['stripeToken'];

    try {
		   
        $data = \Stripe\Charge::create(array(
            "amount" => $_SESSION['total_price'],  
            "currency" => "usd",
            "description" => $_SESSION['item_title'],
            "source" => $token,
        ));

        // Check if the charge was successful
        if ($data->status === 'succeeded') {
            $_SESSION['stripe_message']=1;
 } else {
            $_SESSION['stripe_message']=0;
        }
    } catch (\Stripe\Exception\CardException $e) {
        // Handle card errors
      $_SESSION['stripe_message']=0;
    } catch (\Stripe\Exception\RateLimitException $e) {
        // Handle rate limit errors
      $_SESSION['stripe_message']=0;
    } catch (\Stripe\Exception\InvalidRequestException $e) {
        // Handle invalid request errors
        $_SESSION['stripe_message']=0;
    } catch (\Stripe\Exception\AuthenticationException $e) {
        // Handle authentication errors
        $_SESSION['stripe_message']=0;
    } catch (\Stripe\Exception\ApiConnectionException $e) {
        // Handle API connection errors
         $_SESSION['stripe_message']=0;
    } catch (\Stripe\Exception\ApiErrorException $e) {
        // Handle other Stripe API errors
       $_SESSION['stripe_message']=0;
    }





if($_SESSION['stripe_message']==1)
{
	
			foreach ($_SESSION["cart_item"] as $item)
												{
	$item_total += ($item["price"]*$item["quantity"]);			
		
$SQL="insert into users_orders(rs_id,u_id,d_id,title,quantity,price) values('".$item["rs_id"]."','".$_SESSION["user_id"]."','".$item["d_id"]."','".$item["title"]."','".$item["quantity"]."','".$item["price"]."')";
						
														mysqli_query($db,$SQL);
													unset($_SESSION["cart_item"]);
                                                        unset($item["title"]);
														unset($item["rs_id"]);
																							                             unset($item["d_id"]);
                                                        unset($item["quantity"]);
                                                        unset($item["price"]);
														unset($_SESSION['item_title']);
														$success = "Thank you. Your order has been placed!";

                                                        function_alert();


		
}
}
else
{
	
	echo '<script>alert("stripe not process");</script>';
}
}
}
else
{

// stripe end






// else COD code





foreach ($_SESSION["cart_item"] as $item)
												{
													
												
// this is actuall total 													
	$item_total += ($item["price"]*$item["quantity"]);//			
	
								
												
													if($_POST['submit'] && $_GET['action']=="cod")
													{
						
								
		
$SQL="insert into users_orders(rs_id,u_id,d_id,title,quantity,price) values('".$item["rs_id"]."','".$_SESSION["user_id"]."','".$item["d_id"]."','".$item["title"]."','".$item["quantity"]."','".$item["price"]."')";
						
														mysqli_query($db,$SQL);
														
                                                        
                                                        unset($_SESSION["cart_item"]);
                                                        unset($item["title"]);
														unset($item["rs_id"]);
																							                             unset($item["d_id"]);
                                                        unset($item["quantity"]);
                                                        unset($item["price"]);
														$success = "Thank you. Your order has been placed!";

                                                        function_alert();


														
														
													}
												}

}
?>

<body>
    
    <div class="site-wrapper">
        <div class="page-wrapper">
		
            <div class="top-links">
                <div class="container">
                    <ul class="row links">
                      
                        <li class="col-xs-12 col-sm-4 link-item"><span>1</span><a href="restaurants.php">Choose Restaurant</a></li>
                        <li class="col-xs-12 col-sm-4 link-item "><span>2</span><a href="#">Pick Your favorite food</a></li>
                        <li class="col-xs-12 col-sm-4 link-item active" ><span>3</span><a href="checkout.php">Order and Pay</a></li>
                    </ul>
                </div>
            </div>
			
                <div class="container">
                 
					   <span style="color:green;">
								<?php echo $success; ?>
										</span>
										
										<?php if(!empty($_SESSION['stripe_message']) && $_SESSION['stripe_message']==0)
										{ ?>
										  <span style="color:red;">
								            Payment Failed,please try again
										</span>
										<span style="color:green;">
										<?php } else if($_SESSION['stripe_message']==1)
										{
											
										echo 'Thank You For Your Payment, You Payment successfully Completed';
											
										}	
										else
										{
											
											
										}
										
										unset($_SESSION['stripe_message']);
										?>
										
										
										</span>
					
                </div>
            
			
			
				  
            <div class="container m-t-30">
			<form action="checkout.php?action=cod" method="post">
                <div class="widget clearfix">
                    
                    <div class="widget-body">
                       
                            <div class="row">
                                
                                <div class="col-sm-12">
                                    <div class="cart-totals margin-b-20">
                                        <div class="cart-totals-title">
                                            <h4>Cart Summary</h4> </div>
                                        <div class="cart-totals-fields">
										<?php 
										
										// Assuming $item_total holds the price of the product

// Calculate platform fees (10%)
$platform_fees = $item_total * 0.10;

// Calculate GST (5%)
$gst = $item_total * 0.05;

// Calculate the total including fees and GST
$_SESSION['total_price']=$total_with_fees_and_gst = $item_total + $platform_fees + $gst;


										
										?>
                                            <table class="table">
    <tbody>
        <tr>
            <td>Cart Subtotal</td>
            <td><?php echo "Rs " . $item_total; ?></td>
        </tr>
        <tr>
            <td>Delivery Charges</td>
            <td>Free</td>
        </tr>
        <tr>
            <td>Platform Fees (10%)</td>
            <td><?php echo "Rs " . $platform_fees; ?></td>
        </tr>
        <tr>
            <td>GST (5%)</td>
            <td><?php echo "Rs " . $gst; ?></td>
        </tr>
        <tr>
            <td class="text-color"><strong>Total</strong></td>
            <td class="text-color"><strong><?php echo "Rs " . $total_with_fees_and_gst; ?></strong></td>
        </tr>
    </tbody>
</table>
                                        </div>
                                    </div>
									
									<script>
    function handlePaymentOption(option) {
        var codDiv = document.getElementById('codDiv');
        var stripeDiv = document.getElementById('stripeDiv');

        if (option === 'COD') {
            codDiv.style.display = 'block';
            stripeDiv.style.display = 'none';
        } else if (option === 'stripe') {
            codDiv.style.display = 'none';
            stripeDiv.style.display = 'block';
        }
    }
</script>
									
								
<div class="payment-option">
    
        <ul class="list-unstyled">
            <li>
                <label class="custom-control custom-radio m-b-20">
                    <input name="mod" id="radioStacked1" checked value="COD" type="radio" class="custom-control-input" onclick="handlePaymentOption('COD')"> 
                    <span class="custom-control-indicator"></span> 
                    <span class="custom-control-description">Cash on Delivery</span>
                </label>
            </li>
            <li>
                <label class="custom-control custom-radio m-b-10">
                    <input name="mod" type="radio" value="stripe" class="custom-control-input" onclick="handlePaymentOption('stripe')"> 
                    <span class="custom-control-indicator"></span> 
                    <span class="custom-control-description">Stripe <img src="images/paypal.jpg" alt="" width="90"></span> 
                </label>
            </li>
        </ul>
    

    <div id="codDiv">
        <!-- Content for Cash on Delivery -->
        <p class="text-xs-center">
            <input type="submit" onclick="return confirm('Do you want to confirm the order?');" name="submit" class="btn btn-success btn-block" value="Order Now">
        </p>
    </div>
 </form>
    <div id="stripeDiv" style="display: none;">
        <!-- Content for Stripe Payment -->
        <form action="checkout.php?action=stripe_payment" method="post">
		
            <script
                src="https://checkout.stripe.com/checkout.js" class="stripe-button"
                data-key="<?php echo $publishableKey?>"
                data-amount="<?php echo $_SESSION['total_price']; ?>"
                data-name="<?php echo $_SESSION['user_name']; ?>"
                data-description="<?php echo $_SESSION['item_title']; ?>"
                data-image="images/img/logo_web.jpg"
                data-currency="usd"
                data-email="<?php echo $_SESSION['user_email']; ?>"
            >
            </script>
        </form>
    </div>

    </div>

    </div>


								
								
								
								
                            </div>
                       
                    </div>
                </div>
				
            </div>
            
               <?php require_once('src/footer.php'); ?>
        </div>
         </div>

    <script src="js/jquery.min.js"></script>
    <script src="js/tether.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/animsition.min.js"></script>
    <script src="js/bootstrap-slider.min.js"></script>
    <script src="js/jquery.isotope.min.js"></script>
    <script src="js/headroom.js"></script>
    <script src="js/foodpicky.min.js"></script>
	
	
<script src='https://cdnjs.cloudflare.com/ajax/libs/owl-carousel/1.3.3/owl.carousel.min.js'></script>
	<script>
 
$(document).ready(function () {
  $("#news-slider").owlCarousel({
    items: 3,
    itemsDesktop: [1199, 3],
    itemsDesktopSmall: [980, 2],
    itemsMobile: [600, 1],
    navigation: true,
    navigationText: ["", ""],
    pagination: true,
    autoPlay: true });

});
//# sourceURL=pen.js
    </script>
	<!-- Start emojicom.io widget -->
<script>window.emojicom_widget = { campaign: "MKGz9Z7FAPyZjwR7fb1k" };</script>
<script src="https://cdn.emojicom.io/embed/widget.js" async></script>
<!-- End emojicom.io widget -->

<script src="js/LawyexTypeHeadJS.jsp"></script>
<script>
$('#food-search').typeahead({        
prefetch: 'search-resource/search.php?resource=title',
});                                                                                                            
$('.tt-query').css('background-color','#fff');  
</script>

</body>

</html>

<?php
}
?>
