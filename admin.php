<?php

session_start();

require_once "includes/db.php";

/* Check admin login */

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit;
}

/* Get contact messages */

$sql = "SELECT id, name, email, subject, message, created_at
        FROM contact_messages
        ORDER BY created_at DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | Sohail Khan</title>

    <link rel="stylesheet"
          href="css/style.css">

    <style>

        body {
            background: #0f172a;
            color: white;
        }

        .admin-header {
            background: #020617;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .admin-header h1 {
            color: #38bdf8;
            margin: 0;
        }

        .admin-header p {
            margin: 5px 0 0;
            color: #cbd5e1;
        }

        .logout-btn {
            background: #ef4444;
            color: white;
            padding: 10px 18px;
            border-radius: 7px;
            text-decoration: none;
        }

        .dashboard {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .dashboard-title {
            color: #38bdf8;
            margin-bottom: 25px;
        }

        .table-container {
            overflow-x: auto;
            background: #1e293b;
            border-radius: 12px;
            padding: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #020617;
            color: #38bdf8;
            padding: 15px;
            text-align: left;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #334155;
            color: #e2e8f0;
            vertical-align: top;
        }

        tr:hover {
            background: #273449;
        }

        .no-messages {
            text-align: center;
            padding: 40px;
            color: #94a3b8;
        }

        .message {
            max-width: 300px;
            word-wrap: break-word;
        }

        @media (max-width: 768px) {

            .admin-header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            table {
                min-width: 900px;
            }

        }

    </style>

</head>

<body>


<!-- Admin Header -->

<header class="admin-header">

    <div>

        <h1>Admin Dashboard</h1>

        <p>
            Welcome,
            <?php echo htmlspecialchars($_SESSION["admin_username"]); ?>
        </p>

    </div>

    <a href="logout.php" class="logout-btn">
        Logout
    </a>

</header>


<!-- Dashboard -->

<main class="dashboard">

    <h2 class="dashboard-title">
        Contact Messages
    </h2>


    <div class="table-container">

        <?php if ($result && $result->num_rows > 0): ?>

            <table>

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>Name</th>

                        <th>Email</th>

                        <th>Subject</th>

                        <th>Message</th>

                        <th>Date</th>
                       <th>Action</th>


                    </tr>

                </thead>

                <tbody>

                    <?php while ($row = $result->fetch_assoc()): ?>

                        <tr>

                            <td>
                                <?php echo htmlspecialchars($row["id"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["name"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["email"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["subject"]); ?>
                            </td>

                            <td class="message">
                                <?php echo nl2br(htmlspecialchars($row["message"])); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["created_at"]); ?>
                            </td>
<td>

    <form method="POST"
          action="delete_message.php"
          onsubmit="return confirm('Are you sure you want to delete this message?');">

        <input
            type="hidden"
            name="id"
            value="<?php echo (int)$row["id"]; ?>"
        >

        <button type="submit"
                style="
                    background:#ef4444;
                    color:white;
                    border:none;
                    padding:8px 14px;
                    border-radius:6px;
                    cursor:pointer;
                ">
            Delete
        </button>

    </form>

</td>

                        </tr>

                    <?php endwhile; ?>

                </tbody>

            </table>

        <?php else: ?>

            <div class="no-messages">
                No contact messages found.
            </div>

        <?php endif; ?>

    </div>

</main>


</body>
</html>

<?php

$conn->close();

?>