<?php
require_once "db.php";

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $form_action = trim($_POST["form_action"] ?? "");

    if ($form_action == "start_packaging") {
        $order_id = trim($_POST["order_id"] ?? "");

        if (empty($order_id)) {
            $errors[] = "Order ID is missing.";
        }

        if (count($errors) == 0) {
            $status = "Processing";
            
            $stmt = $conn->prepare("INSERT INTO orders (order_id, action_type, status) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $order_id, $form_action, $status);
            $stmt->execute();
            $stmt->close();

            header("Location: success.php?action=started&order_id=" . urlencode($order_id));
            exit();
        }
    } 
    else if ($form_action == "process_order") {
        $order_id = trim($_POST["order_id"] ?? "");
        $packed_items = $_POST["packed_items"] ?? [];

        if (empty($order_id)) {
            $errors[] = "Order ID is missing.";
        }

        if (empty($packed_items)) {
            $errors[] = "Please check at least one item before processing.";
        }

        if (count($errors) == 0) {
            $total_items = count($packed_items);
            $status = "Ready";
            
            $stmt = $conn->prepare("INSERT INTO orders (order_id, action_type, status, total_items) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("sssi", $order_id, $form_action, $status, $total_items);
            $stmt->execute();
            $stmt->close();

            header("Location: success.php?action=processed&order_id=" . urlencode($order_id) . "&total=" . urlencode($total_items));
            exit();
        }
    } 
    else if ($form_action == "notify_delivery") {
        $order_id = trim($_POST["order_id"] ?? "");
        $delivery_person = trim($_POST["delivery_person"] ?? "");

        if (empty($order_id)) {
            $errors[] = "Order ID is missing.";
        }

        if (empty($delivery_person)) {
            $errors[] = "Delivery person name is required.";
        }

        if (count($errors) == 0) {
            $status = "Notified";
            
            $stmt = $conn->prepare("INSERT INTO orders (order_id, action_type, status) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $order_id, $form_action, $status);
            $stmt->execute();
            $stmt->close();

            header("Location: success.php?action=notified&order_id=" . urlencode($order_id) . "&person=" . urlencode($delivery_person));
            exit();
        }
    } 
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Processing Error</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="content" style="margin-top: 50px;">
        <div class="card panel">
            <h2 style="color: red;">Processing Failed</h2>
            <?php
            if (count($errors) > 0) {
                foreach ($errors as $error) {
                    echo "<p>" . htmlspecialchars($error) . "</p>";
                }
            } else {
                echo "<p>Invalid form submission.</p>";
            }
            ?>
            <a href="index.html" class="btn dark">Go Back</a>
        </div>
    </div>
</body>
</html>