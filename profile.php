<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Профиль</title>
</head>
<body>
    <div class="card">
        <nav class="menu">
            <a href="index.php">Главное</a>        
            <a href="addUser.php">Регистрация</a>        
            <a href="login.php">Вход</a>
            <a href="showUsers.php">Пользователей</a>
        </nav>

        <?php
        $fileName = "users.txt";

        if (!isset($_GET['login']) || empty($_GET['login'])) {
            echo "<p>Не указан логин</p>";
        } elseif (!file_exists($fileName)) {
            echo "<p>Файл users.txt не найден</p>";
        } else {
            $users = file($fileName, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            $foundUser = null; 
            $searchLogin = trim($_GET['login']); 

            foreach ($users as $userLine) {
                $parts = explode(":", $userLine);
                
                if ($parts[0] === $searchLogin) {
                    $foundUser = $parts;
                }
            }

            if ($foundUser) {
                echo "<h2>Профиль пользователя: " . htmlspecialchars($foundUser[3]) . "</h2>";
                echo "<table border='1'>";
                    echo "<tr><th>Логин</th>
                    <th>Пароль</th>
                    <th>Email</th>
                    <th>Имя</th>
                    <th>Возраст</th>
                    <th>Город</th>
                    </tr>";
                    echo "<tr>";
                  
                        echo "<td>" . htmlspecialchars($foundUser[0]) . "</td>";
                        echo "<td>" . htmlspecialchars($foundUser[1]) . "</td>";
                        echo "<td>" . htmlspecialchars($foundUser[2]) . "</td>";
                        echo "<td>" . htmlspecialchars($foundUser[3]) . "</td>";
                        echo "<td>" . htmlspecialchars($foundUser[4]) . "</td>";
                        echo "<td>" . htmlspecialchars($foundUser[5]) . "</td>";
                    echo "</tr>";
                echo "</table>";
            } else {
                echo "<p>Пользователь с логином не найден.</p>";
            }
        }
        ?>
    </div>
</body>
</html>