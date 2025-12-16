<?php

$name = $email = $password = $confirmPassword = "";
$nameErr = $emailErr = $passwordErr = $confirmErr = "";
$successMsg = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {

  
    if (empty($_POST["name"])) {
        $nameErr = "Name is required";
    } else {
        $name = htmlspecialchars($_POST["name"]);
    }

    
    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
    } elseif (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid email format";
    } else {
        $email = htmlspecialchars($_POST["email"]);
    }

   
    if (empty($_POST["password"])) {
        $passwordErr = "Password is required";
    } else {
        $password = $_POST["password"];
        if (strlen($password) < 8) {
            $passwordErr = "Password must be at least 8 characters";
        } elseif (!preg_match("/[0-9]/", $password)) {
            $passwordErr = "Password must include at least one number";
        } elseif (!preg_match("/[\W]/", $password)) {
            $passwordErr = "Password must include at least one special character";
        }
    }

    
    if (empty($_POST["confirm_password"])) {
        $confirmErr = "Please confirm password";
    } else {
        $confirmPassword = $_POST["confirm_password"];
        if ($password !== $confirmPassword) {
            $confirmErr = "Passwords do not match";
        }
    }

    if (empty($nameErr) && empty($emailErr) && empty($passwordErr) && empty($confirmErr)) {
        $userData = [
            "name" => $name,
            "email" => $email,
            "password" => password_hash($password, PASSWORD_DEFAULT)
        ];

        $file = 'users.json';

       
        if (file_exists($file)) {
            $json = file_get_contents($file);
            $users = json_decode($json, true);
            if (!$users) $users = [];
        } else {
            $users = [];
        }

        
        $emailExists = false;
        foreach ($users as $user) {
            if ($user['email'] == $email) {
                $emailExists = true;
                break;
            }
        }

        if ($emailExists) {
            $emailErr = "Email already registered";
        } else {
            
            $users[] = $userData;
            if (file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT))) {
                $successMsg = "Registration successful!";
                $name = $email = $password = $confirmPassword = "";
            } else {
                $successMsg = "Error saving data. Try again!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Registration</title>
<style>
    body { font-family: Arial; margin: 20px; }
    .error { color: red; }
    .success { color: green; }
    form { max-width: 400px; }
    label { display: block; margin-top: 10px; }
    input { width: 100%; padding: 8px; margin-top: 5px; }
    input[type="submit"] { width: auto; margin-top: 15px; }
</style>
</head>
<body>

<h2>User Registration</h2>

<?php if($successMsg) echo "<p class='success'>$successMsg</p>"; ?>

<form method="post" action="">
    <label>Name:</label>
    <input type="text" name="name" value="<?= $name ?>">
    <span class="error"><?= $nameErr ?></span>

    <label>Email:</label>
    <input type="text" name="email" value="<?= $email ?>">
    <span class="error"><?= $emailErr ?></span>

    <label>Password:</label>
    <input type="password" name="password">
    <span class="error"><?= $passwordErr ?></span>

    <label>Confirm Password:</label>
    <input type="password" name="confirm_password">
    <span class="error"><?= $confirmErr ?></span>

    <input type="submit" value="Register">
</form>

</body>
</html>
