<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin pannel</title>
    <link rel="stylesheet" href="static/style/index.css">
</head>
<body>
    <div class="cont-index">
        <?php
            require_once __DIR__ . "/add.php";
        ?>
    </div>
    <div class="cont-index">
        <?php
            require_once __DIR__ . "/table.php";
        ?>
    </div>
</body>
</html>