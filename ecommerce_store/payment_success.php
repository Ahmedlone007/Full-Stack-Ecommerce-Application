<?php require_once('header.php'); ?>

<div class="page">
    <div class="container">
        <div class="row">            
            <div class="col-md-12">
                <p>
			
                    <h3 style="margin-top:20px;"><?php echo LANG_VALUE_121; ?></h3>
					<?php 
					
					// success payment paypal
					
					if(LANG_VALUE_121!=""){ 
	

    unset($_SESSION['cart_p_id']);
	unset($_SESSION['cart_size_id']);
	unset($_SESSION['cart_size_name']);
	unset($_SESSION['cart_color_id']);
	unset($_SESSION['cart_color_name']);
	unset($_SESSION['cart_p_qty']);
	unset($_SESSION['cart_p_current_price']);
	unset($_SESSION['cart_p_name']);
	unset($_SESSION['cart_p_featured_photo']);
}	
					?>
					
                    <a href="dashboard.php" class="btn btn-success"><?php echo LANG_VALUE_91; ?></a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php require_once('footer.php'); ?>