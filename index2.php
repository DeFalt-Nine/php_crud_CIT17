<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP CRUD Example</title>
    <style>
        /* Existing Aesthetic CSS */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f7f6;
            color: #333;
            margin: 20px;
        }
        h2 {
            color: #007bff;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        a {
            text-decoration: none;
            color: #007bff;
            transition: color 0.3s ease;
        }
        a:hover {
            color: #0056b3;
        }
        .add-link {
            display: inline-block;
            padding: 10px 15px;
            background-color: #28a745;
            color: white;
            border-radius: 5px;
            margin-bottom: 20px;
            transition: background-color 0.3s ease, transform 0.2s;
        }
        .add-link:hover {
            background-color: #218838;
            transform: translateY(-2px);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            background-color: white;
            border-radius: 8px;
            overflow: hidden; 
        }
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #007bff;
            color: white;
            font-weight: bold;
            text-transform: uppercase;
        }
        tr:hover {
            background-color: #e9ecef;
            transition: background-color 0.3s ease;
        }
        td a {
            padding: 5px 8px;
            border-radius: 3px;
            margin-right: 5px;
            font-size: 0.9em;
            transition: background-color 0.3s ease;
        }
        td a[href*="edit"] {
            color: #ffc107;
        }
        td a[href*="delete"] {
            color: #dc3545;
        }
        td a:hover {
            opacity: 0.8;
        }
        
        @keyframes sway {
            0% { 
                left: 0%;
            }
            50% { 
                left: 100%;
            }
            100% {
                left: 0%;
            }
        }

        .anime-girl {
            position: fixed; 
            bottom: 0; 
            left: 45%; 
            transform: translateX(-50%);
            z-index: 1000; 
            animation: sway 2s ease-in-out infinite alternate;
        }
    </style>
</head>
<body>
    <h2>User List</h2>
    <a href="add.php" class="add-link">Add New User</a>
    <br><br>

    <table>
        <tr>
            <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Action</th>
        </tr>

        <?php
        $result = $conn->query("SELECT * FROM users");
        while($row = $result->fetch_assoc()):
        ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['name']; ?></td>
            <td><?= $row['email']; ?></td>
            <td><?= $row['phone']; ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id']; ?>">Edit</a> |
                <a href="delete.php?id=<?= $row['id']; ?>" onclick="return confirm('Delete this record?');">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    
    <img src="https://i.pinimg.com/originals/80/94/5c/80945c7b91b7101688fe4ded0ededa58.gif" alt="Spinning Anime Girl" class="anime-girl">
</body>
</html>