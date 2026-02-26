<?php
include 'connect.php';

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $subject = $_POST['subject'];
    $hours = $_POST['hours'];
    $date = date('Y-m-d');

    $sql = "INSERT INTO logs (name, subject, hours, log_date) VALUES ('$name', '$subject', '$hours', '$date')";
    $conn->query($sql);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daily Study Log</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f2f5;
            padding: 20px;
        }

        h2 {
            color: #333;
        }

        form {
            background-color: #fff;
            padding: 15px;
            border-radius: 8px;
            width: 300px;
            box-shadow: 0px 0px 5px #aaa;
            margin-bottom: 20px;
        }

        input[type=text], input[type=number] {
            width: 100%;
            padding: 5px;
            margin: 5px 0 10px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        input[type=submit] {
            background-color: #4CAF50;
            color: white;
            padding: 7px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        input[type=submit]:hover {
            background-color: #45a049;
        }

        table {
            border-collapse: collapse;
            width: 80%;
            background-color: #fff;
        }

        table, th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #4CAF50;
            color: white;
        }
    </style>
</head>
</head>
<body>
    <h2>Daily Study Log</h2>
    <form method="post">
        Name: <input type="text" name="name" required><br><br>
        Subject: <input type="text" name="subject" required><br><br>
        Hours: <input type="number" name="hours" required><br><br>
        <input type="submit" name="submit" value="Add Log">
    </form>

    <h3>All Study Logs:</h3>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Subject</th>
            <th>Hours</th>
            <th>Date</th>
        </tr>
        <?php
        $result = $conn->query("SELECT * FROM logs");
        while($row = $result->fetch_assoc()){
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['subject']}</td>
                    <td>{$row['hours']}</td>
                    <td>{$row['log_date']}</td>
                  </tr>";
        }
        ?>
    </table>
</body>
</html>