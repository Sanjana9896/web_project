<?php
$action = $_GET["action"] ?? "";
$order_id = $_GET["order_id"] ?? "";
$total_items = $_GET["total"] ?? "";
$person = $_GET["person"] ?? "";
$med_name = $_GET["name"] ?? "";
$file_name = $_GET["file"] ?? "";

$request_action = $_REQUEST["action"] ?? "";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Operation Successful</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="content" style="margin-top: 50px;">
        <div class="card panel">
            
            <?php if ($action == "started"): ?>
                <h2>Packaging Started!</h2>
                <p><strong>Order ID:</strong> <?php echo htmlspecialchars($order_id); ?></p>
                <p>The order is now in the processing queue.</p>
            
            <?php elseif ($action == "processed"): ?>
                <h2>Order Packed Successfully!</h2>
                <p><strong>Order ID:</strong> <?php echo htmlspecialchars($order_id); ?></p>
                <p><strong>Total Items Packed:</strong> <?php echo htmlspecialchars($total_items); ?></p>
                <p>This order is now ready for delivery handoff.</p>
            
            <?php elseif ($action == "notified"): ?>
                <h2>Delivery Person Notified!</h2>
                <p><strong>Order ID:</strong> <?php echo htmlspecialchars($order_id); ?></p>
                <p><strong>Delivery Person:</strong> <?php echo htmlspecialchars($person); ?></p>
                <p>The delivery handoff process has been initiated.</p>
            
            <?php elseif ($action == "medicine_added"): ?>
                <h2>Medicine Added Successfully!</h2>
                <p><strong>Medicine Name:</strong> <?php echo htmlspecialchars($med_name); ?></p>
                <p><strong>Uploaded Document:</strong> <?php echo htmlspecialchars($file_name); ?></p>
                <p>The inventory has been updated.</p>
            
            <?php else: ?>
                <h2>Action Completed</h2>
                <p>The requested operation was successful.</p>
            <?php endif; ?>

            <p style="margin-top: 20px; font-size: 10px; color: #81968a;">
                Verified via $_REQUEST: <?php echo htmlspecialchars($request_action); ?>
            </p>
            
            <br>
            <a href="index.html" class="btn dark">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>