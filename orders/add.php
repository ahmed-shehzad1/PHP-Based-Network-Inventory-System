<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit();
}

$product_query = "SELECT * FROM products";
$product_result = mysqli_query($conn, $product_query);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    $status = $_POST['status'];

    $query = "INSERT INTO orders (product_id, quantity, status)
              VALUES ('$product_id', '$quantity', '$status')";

    if (mysqli_query($conn, $query)) {
        $success = "Order Created Successfully";
    } else {
        $error = "Error Creating Order";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Create Order</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header">
            <h3>Create Order</h3>
        </div>

        <div class="card-body">

            <?php if(isset($success)) { ?>
                <div class="alert alert-success">
                    <?php echo $success; ?>
                </div>
            <?php } ?>

            <?php if(isset($error)) { ?>
                <div class="alert alert-danger">
                    <?php echo $error; ?>
                </div>
            <?php } ?>

            <form method="POST">

                <div class="mb-3">

                    <label>Select Product</label>

                    <select name="product_id" class="form-control" required>

                        <option value="">Choose Product</option>

                        <?php while($product = mysqli_fetch_assoc($product_result)) { ?>

                            <option value="<?php echo $product['id']; ?>">

                                <?php echo $product['product_name']; ?>

                            </option>

                        <?php } ?>

                    </select>

                </div>

                <div class="mb-3">

                    <label>Quantity</label>

                    <input type="number"
                           name="quantity"
                           class="form-control"
                           required>

                </div>

                <div class="mb-3">

                    <label>Status</label>

                    <select name="status" class="form-control">

                        <option value="Pending">Pending</option>
                        <option value="Completed">Completed</option>

                    </select>

                </div>

                <button type="submit" class="btn btn-primary">
                    Create Order
                </button>

                <a href="view.php" class="btn btn-secondary">
                    View Orders
                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>