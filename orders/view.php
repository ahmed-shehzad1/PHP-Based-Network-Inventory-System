<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit();
}

$query = "
SELECT orders.id,
       products.product_name,
       orders.quantity,
       orders.status,
       orders.created_at
FROM orders
JOIN products
ON orders.product_id = products.id
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>

    <title>View Orders</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header d-flex justify-content-between">

            <h3>Orders</h3>

            <a href="add.php" class="btn btn-primary">
                Create Order
            </a>

        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Status</th>
                        <th>Date</th>

                    </tr>

                </thead>

                <tbody>

                    <?php while($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>

                        <td><?php echo $row['id']; ?></td>

                        <td><?php echo $row['product_name']; ?></td>

                        <td><?php echo $row['quantity']; ?></td>

                        <td><?php echo $row['status']; ?></td>

                        <td><?php echo $row['created_at']; ?></td>

                    </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>