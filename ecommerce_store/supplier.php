<?php require_once('header.php'); ?>

<?php
if(!isset($_REQUEST['id'])) {
    header('location: index.php');
    exit;
} else {
    // Check if the id is valid or not
    $statement = $pdo->prepare("SELECT * FROM tbl_supplier WHERE id=?");
    $statement->execute(array($_REQUEST['id']));
    $total = $statement->rowCount();
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);
    if($total == 0) {
        header('location: index.php');
        exit;
    }
}

foreach($result as $row) {
    $supplier_name = $row['name'];
    $supplier_address = $row['address'];
    $supplier_email = $row['email'];
    $supplier_phone = $row['phone'];
    $supplier_logo = $row['photo'];
}
?>

<div class="page-banner" style="background-image: url(assets/uploads/faq-banner.jpg">
    <div class="inner" style="text-align: center;">
        <h1><?php echo $supplier_name; ?></h1>
    </div>
</div>

<div class="page">
    <div class="container">
        <div class="row justify-content-center">            
            <div class="col-md-8 text-center">
                <div class="supplier-details">
                    <img src="admin/uploads/supplier_photos/<?php echo $supplier_logo; ?>" alt="<?php echo $supplier_name; ?>" class="img-fluid mb-4" style="max-width: 200px;">
                    <h2 class="mt-4">Supplier Information</h2>
                    <p><strong>Address:</strong> <?php echo $supplier_address; ?></p>
                    <p><strong>Email:</strong> <?php echo $supplier_email; ?></p>
                    <p><strong>Phone:</strong> <?php echo $supplier_phone; ?></p>

                    <!-- Contact Supplier Button -->
                    <button class="btn btn-primary" data-toggle="modal" data-target="#contactSupplierModal">Contact Supplier</button>
                </div>

                <!-- Modal for Contact Form -->
                <div class="modal fade" id="contactSupplierModal" tabindex="-1" role="dialog" aria-labelledby="contactSupplierModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="contactSupplierModalLabel">Contact <?php echo $supplier_name; ?></h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form action="send_email.php" method="post">
                                    <div class="form-group">
                                        <label for="name">Your Name</label>
                                        <input type="text" class="form-control" id="name" name="name" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="email">Your Email</label>
                                        <input type="email" class="form-control" id="email" name="email" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="message">Message</label>
                                        <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
                                    </div>
                                    <input type="hidden" name="supplier_email" value="<?php echo $supplier_email; ?>">
                                    <button type="submit" class="btn btn-primary">Send Email</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<?php require_once('footer.php'); ?>
