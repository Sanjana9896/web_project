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

            ?>
            <!DOCTYPE html>
            <html>
            <head>
                <title>Redirecting...</title>
            </head>
            <body>
                <form id="postForm" method="POST" action="success.php">
                    <input type="hidden" name="action" value="started">
                    <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($order_id); ?>">
                </form>
                <script>document.getElementById("postForm").submit();</script>
            </body>
            </html>
            <?php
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

            ?>
            <!DOCTYPE html>
            <html>
            <head>
                <title>Redirecting...</title>
            </head>
            <body>
                <form id="postForm" method="POST" action="success.php">
                    <input type="hidden" name="action" value="processed">
                    <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($order_id); ?>">
                    <input type="hidden" name="total" value="<?php echo htmlspecialchars($total_items); ?>">
                </form>
                <script>document.getElementById("postForm").submit();</script>
            </body>
            </html>
            <?php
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

            ?>
            <!DOCTYPE html>
            <html>
            <head>
                <title>Redirecting...</title>
            </head>
            <body>
                <form id="postForm" method="POST" action="success.php">
                    <input type="hidden" name="action" value="notified">
                    <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($order_id); ?>">
                    <input type="hidden" name="person" value="<?php echo htmlspecialchars($delivery_person); ?>">
                </form>
                <script>document.getElementById("postForm").submit();</script>
            </body>
            </html>
            <?php
            exit();
        }
    }
    else {
        $errors[] = "Invalid form submission.";
    }

    if (count($errors) > 0) {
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
                    foreach ($errors as $error) {
                        echo "<p>" . htmlspecialchars($error) . "</p>";
                    }
                    ?>
                    <a href="process.php" class="btn dark">Go Back</a>
                </div>
            </div>
        </body>
        </html>
        <?php
        exit();
    }
}

readfile("index.html");
?>

<script>
document.addEventListener("DOMContentLoaded", function () {

    function sendToPHP(action, orderId, deliveryPerson, packedItems) {
        var form = document.createElement("form");
        form.method = "POST";
        form.action = "process.php";

        var inputAction = document.createElement("input");
        inputAction.type = "hidden";
        inputAction.name = "form_action";
        inputAction.value = action;
        form.appendChild(inputAction);

        var inputId = document.createElement("input");
        inputId.type = "hidden";
        inputId.name = "order_id";
        inputId.value = orderId;
        form.appendChild(inputId);

        if (deliveryPerson) {
            var inputPerson = document.createElement("input");
            inputPerson.type = "hidden";
            inputPerson.name = "delivery_person";
            inputPerson.value = deliveryPerson;
            form.appendChild(inputPerson);
        }

        if (packedItems && packedItems.length > 0) {
            for (var i = 0; i < packedItems.length; i++) {
                var inputItem = document.createElement("input");
                inputItem.type = "hidden";
                inputItem.name = "packed_items[]";
                inputItem.value = packedItems[i];
                form.appendChild(inputItem);
            }
        }

        document.body.appendChild(form);
        form.submit();
    }

    var originalStartOrder = window.startOrder;
    window.startOrder = function (id) {
        if (originalStartOrder) originalStartOrder(id);
        sendToPHP("start_packaging", id, "", []);
    };

    var originalMarkProcessing = window.markProcessing;
    window.markProcessing = function (id) {
        var list = itemsByOrder[id] || [];
        var allChecked = true;
        var packed = [];

        for (var i = 0; i < list.length; i++) {
            if (!list[i][3]) {
                allChecked = false;
            } else {
                packed.push(list[i][0]);
            }
        }

        if (!allChecked) {
            if (originalMarkProcessing) originalMarkProcessing(id);
            return;
        }

        if (originalMarkProcessing) originalMarkProcessing(id);
        sendToPHP("process_order", id, "", packed);
    };

    var originalNotifyDelivery = window.notifyDelivery;
    window.notifyDelivery = function (id) {
        if (originalNotifyDelivery) originalNotifyDelivery(id);
        sendToPHP("notify_delivery", id, "Rider", []);
    };
});
</script>