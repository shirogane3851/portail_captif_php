<?php
require_once __DIR__ . "/database.php";

function update_table($pdo){
    $sql = "SELECT * FROM ALLOWED";
    $stmt = $pdo->query($sql);
    $livres = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<table border='1'>
            <tr>
                <th>Id</th>
                <th>Username</th>
                <th>Time left</th>
                <th>Actions</th>
            </tr>";
    foreach ($livres as $livre){
        echo "<tr>
                <td>{$livre['id']}</td>
                <td>" . htmlspecialchars($livre['username']) . "</td>
                <td>{$livre['duration']}</td>
                <td><button>Test</button></td>
              </tr>";
    }
    echo "</table>";
}
update_table($pdo);
?>