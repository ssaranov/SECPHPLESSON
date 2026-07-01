<?php 
function loginExists($login)
{
    $fileName = "users.txt";
    if(!file_exists($fileName))
    {   
        return false;
    }

    $users = file($fileName, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    
    foreach($users as $user)
    {
        $parts = explode(":", $user);
        if($parts[0] === $login)
        {
            return true;
        }
    }
    return false;
} 

function addUser($user)
{
    $fileName = "users.txt";
    $line = $user["login"] . ":" . $user["password"] . ":" . $user["email"] . ":" . $user["age"] . ":" . $user["city"] .  PHP_EOL;
    file_put_contents($fileName , $line, FILE_APPEND);
}

$message = "";  

if($_SERVER["REQUEST_METHOD"] === "POST")
{
    $login = $_POST["login"];
    $password = $_POST["password"];
    $email = $_POST["email"];
    $name = $_POST["name"];
    $age = $_POST["age"];
    $city = $_POST["city"];

    if($login === "" || $password === "" || $email === ""|| $city === "")
    {
        $message = "Заполните поля";
    }
    elseif(loginExists($login))
    {
        $message = "Пользователь с таким уже существует";
    }
    elseif(strlen($login) === 0)
    {
        $message = "Логин не должен быть пустым";
    }
    elseif(strlen($password) < 4)
    {
        $message = "Пароль должен быть не меньше 4 символов";
    }
    else{
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $user = [
            "login" => $login,
            "password" => $hashedPassword,
            "email" => $email,
             "name" => $name,
             "age" => $age,
             "city" => $city
        ];
        addUser($user);
        $message = "Пользователь был добавлен";
    }            
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавление пользователя</title>
</head>
<body>
        <h1>Добавление пользователей</h1>
        <nav>
            <a href="index.php">Главное</a>

            <a href="showUsers.php">Показать всех пользователей</a>
        </nav>
        
        <hr>

        <?php
            if($message !== "")
            {
                echo "<p>$message</p>";
            }
        ?>
        
        <form action="addUser.php" method="post">
            <p>
                <label>Логин:</label>
                <input type="text" name=login>
            </p>
            <p>
                <label>Пароль:</label>
                <input type="password" name=password>
            </p>
            <p>
                <label>Email:</label>
                <input type="email" name=email>
            </p>
                        <p>
                <label>Имя:</label>
                <input type="text" name=name>
            </p>
            <p>
                <label>Возраст:</label>
                <input type="text" name=age>
            </p>
            <p>
                <label>Город:</label>
                <input type="text" name=city>
            </p>
            <button type="submit">Добавить</button>
        </form>
    </body>
</html>
