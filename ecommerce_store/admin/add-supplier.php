<?php require_once('header.php'); ?>

<?php
if(isset($_POST['form1'])) {
    $valid = 1;
    $error_message = '';

    if(empty($_POST['name'])) {
        $valid = 0;
        $error_message .= "Supplier name can not be empty<br>";
    }

    if(empty($_POST['email'])) {
        $valid = 0;
        $error_message .= "Supplier email can not be empty<br>";
    }

    if(empty($_POST['phone'])) {
        $valid = 0;
        $error_message .= "Phone number can not be empty<br>";
    }

    if(empty($_POST['address'])) {
        $valid = 0;
        $error_message .= "Address can not be empty<br>";
    }

    $path = $_FILES['photo']['name'];
    $path_tmp = $_FILES['photo']['tmp_name'];

    if($path != '') {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_size = $_FILES['photo']['size'];

        if($ext != 'jpg' && $ext != 'jpeg' && $ext != 'png' && $ext != 'gif') {
            $valid = 0;
            $error_message .= 'You must have to upload jpg, jpeg, gif or png file<br>';
        } elseif($file_size > 2097152) {
            $valid = 0;
            $error_message .= 'Photo size must not exceed 2MB<br>';
        }
    } else {
        $valid = 0;
        $error_message .= 'You must have to select a photo<br>';
    }

    if($valid == 1) {
        // Connect to database
        $conn = mysqli_connect("localhost", "root", "", "ecommerce");

        // Check connection
        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        // Insert data
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $phone = mysqli_real_escape_string($conn, $_POST['phone']);
        $address = mysqli_real_escape_string($conn, $_POST['address']);

        $final_name = 'supplier-' . time() . '.' . $ext;
        move_uploaded_file($path_tmp, 'uploads/supplier_photos/' . $final_name);

        $sql = "INSERT INTO tbl_supplier (name, email, phone, address, photo) VALUES ('$name', '$email', '$phone', '$address', '$final_name')";

        if (mysqli_query($conn, $sql)) {
            $success_message = "Supplier is added successfully.";
        } else {
            $error_message .= "Error: " . $sql . "<br>" . mysqli_error($conn);
        }

        // Close connection
        mysqli_close($conn);
    }
}
?>

<section class="content-header">
    <div class="content-header-left">
        <h1>Add Supplier</h1>
    </div>
    <div class="content-header-right">
        <a href="supplier.php" class="btn btn-primary btn-sm">View All</a>
    </div>
</section>

<section class="content">

    <div class="row">
        <div class="col-md-12">

            <?php if(!empty($error_message)): ?>
            <div class="callout callout-danger">
                <p><?php echo $error_message; ?></p>
            </div>
            <?php endif; ?>

            <?php if(!empty($success_message)): ?>
            <div class="callout callout-success">
                <p><?php echo $success_message; ?></p>
            </div>
            <?php endif; ?>

            <form class="form-horizontal" action="" method="post" enctype="multipart/form-data">

                <div class="box box-info">
                    <div class="box-body">
                        <div class="form-group">
                            <label for="" class="col-sm-3 control-label">Supplier Name <span>*</span></label>
                            <div class="col-sm-4">
                                <input type="text" name="name" class="form-control">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="" class="col-sm-3 control-label">Email <span>*</span></label>
                            <div class="col-sm-4">
                                <input type="text" name="email" class="form-control">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="" class="col-sm-3 control-label">Phone <span>*</span></label>
                            <div class="col-sm-4">
                                <input type="text" name="phone" class="form-control">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="" class="col-sm-3 control-label">Address <span>*</span></label>
                            <div class="col-sm-4">
                                <textarea name="address" class="form-control"></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="" class="col-sm-3 control-label">Company Logo <span>*</span></label>
                            <div class="col-sm-4" style="padding-top:4px;">
                                <input type="file" name="photo">
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-sm-4 col-sm-offset-3">
                                <button type="submit" class="btn btn-success" name="form1">Add Supplier</button>
                            </div>
                        </div>
                    </div>
                </div>

            </form>

        </div>
    </div>

</section>

<?php require_once('footer.php'); ?>
