<?php
include '../database/db.php'; 

// Toevoegen van een taak
if (isset($_POST['add_task'])) {
    $task_name = $_POST['task_name'];
    if (!empty($task_name)) {
        $sql = "INSERT INTO tasks (task_name, completed) VALUES ('$task_name', 0)";
        $conn->query($sql);
    }
}

// Verwijderen van een taak
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM tasks WHERE id=$id";
    $conn->query($sql);
}

// Voltooien van een taak
if (isset($_GET['complete'])) {
    $id = intval($_GET['complete']);
    $sql = "UPDATE tasks SET completed=1 WHERE id=$id";
    $conn->query($sql);
}

// Edit taak: haal bestaande taak op
$edit_task_name = '';
$edit_id = '';
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $edit_result = $conn->query("SELECT * FROM tasks WHERE id=$edit_id");
    if ($edit_result->num_rows > 0) {
        $edit_row = $edit_result->fetch_assoc();
        $edit_task_name = $edit_row['task_name'];
    }
}

// Update taak
if (isset($_POST['update_task'])) {
    $id = intval($_POST['id']);
    $task_name = $_POST['task_name'];
    $conn->query("UPDATE tasks SET task_name='$task_name' WHERE id=$id");
    header("Location: index.php"); // refresh de pagina
    exit();
}

// Taken ophalen
$sql = "SELECT * FROM tasks ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Todo App</title>
    <style>
        /* Algemene layout */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            background-color: #fff;
            padding: 25px 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }

        /* Formulier */
        form {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        form input[type="text"] {
            flex: 1;
            padding: 10px 15px;
            font-size: 16px;
            border: 2px solid #ddd;
            border-radius: 8px;
            outline: none;
            transition: 0.3s;
        }
        form input[type="text"]:focus {
            border-color: #6c63ff;
        }
        form input[type="submit"] {
            margin-left: 10px;
            padding: 10px 15px;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            background-color: #6c63ff;
            color: #fff;
            cursor: pointer;
            transition: 0.3s;
        }
        form input[type="submit"]:hover {
            background-color: #5750d4;
        }

        /* Takenlijst */
        ul {
            list-style: none;
            padding: 0;
        }
        li {
            background-color: #f9f9f9;
            margin-bottom: 10px;
            padding: 12px 15px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: 0.2s;
        }
        li.completed {
            text-decoration: line-through;
            color: #999;
            background-color: #e0e0e0;
        }

        /* Knoppen */
        .buttons a {
            margin-left: 8px;
            text-decoration: none;
            font-weight: bold;
            padding: 5px 10px;
            border-radius: 6px;
            color: #fff;
            transition: 0.2s;
        }
        a.complete { background-color: #28a745; }
        a.complete:hover { background-color: #218838; }
        a.delete { background-color: #dc3545; }
        a.delete:hover { background-color: #c82333; }
        a.edit { background-color: #ffc107; color: #333; }
        a.edit:hover { background-color: #e0a800; }

        /* Responsive */
        @media (max-width: 500px) {
            form {
                flex-direction: column;
            }
            form input[type="submit"] {
                margin-left: 0;
                margin-top: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Todo App</h2>

        <!-- Formulier voor toevoegen of bewerken -->
        <form method="POST">
            <input type="text" name="task_name" placeholder="Taak" 
                   value="<?php echo htmlspecialchars($edit_task_name); ?>" required>
            <?php if ($edit_task_name) : ?>
                <input type="hidden" name="id" value="<?php echo $edit_id; ?>">
                <input type="submit" name="update_task" value="Bijwerken">
            <?php else : ?>
                <input type="submit" name="add_task" value="Toevoegen">
            <?php endif; ?>
        </form>

        <!-- Takenlijst -->
        <h3>Huidige taken</h3>
        <ul>
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $class = $row['completed'] ? 'completed' : '';
                    echo "<li class='$class'>
                            {$row['task_name']}
                            <span class='buttons'>
                                <a href='?complete={$row['id']}' class='complete'>✔</a>
                                <a href='?delete={$row['id']}' class='delete'>✖</a>
                                <a href='?edit={$row['id']}' class='edit'>✎</a>
                            </span>
                          </li>";
                }
            } else {
                echo "<li>Geen taken gevonden</li>";
            }
            ?>
        </ul>
    </div>
</body>
</html>
