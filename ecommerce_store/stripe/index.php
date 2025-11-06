<?php
require('config.php');
?>
<form action="stripe/submit.php" method="post">
	<script
		src="https://checkout.stripe.com/checkout.js" class="stripe-button"
		data-key="<?php echo $publishableKey?>"
		data-amount="50"
		data-name="Hashaam Zahid "
		data-description="Food Delivery Software"
		data-image="images/stripe.png"
		data-currency="usd"
		data-email="hashaamzahid3@gmail.com"
	>
	</script>

</form>