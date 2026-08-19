<?php

session_start();

require_once "includes/db.php";

/* Check admin login */

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit;
}

/* Delete message */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

    if ($id) {

        $sql = "DELETE FROM contact_messages WHERE id = ?";

        $stmt = $conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();
        }
    }
}

$conn->close();

header("Location: admin.php");
exit;

?>