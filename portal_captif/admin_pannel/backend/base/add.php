<?php
require_once __DIR__ . "/database.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']) ?: null;
    $password = $_POST['password'] ?? '';
    $duration = ($_POST['duration'] ?? '') !== '' ? (int)$_POST['duration'] : null;

    if (empty($password)) {
        die("Le mot de passe est obligatoire.");
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO ALLOWED (username, password, duration)
            VALUES (:name, :pass, :time)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':name' => $username,
        ':pass' => $hash,
        ':time' => $duration,
    ]);

    header("Location: index.php");
    exit;
}
?>
<form method="POST">
    <input type="text" name="username" placeholder="Nom d'utilisateur">
    <input type="password" name="password" placeholder="Mot de passe" required>
    <input type="number" name="duration" placeholder="Durée en minutes">
    <button type="submit">Ajouter</button>
</form>