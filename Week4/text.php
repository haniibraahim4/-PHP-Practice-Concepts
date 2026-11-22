```php
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registration Form</title>

    <style>
        body {
            background-color: #f2f2f2;
        }

        .form {
            width: 250px;
            margin: 100px auto;
            padding: 25px;
            background-color: white;
            border-radius: 10px;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
            border: 1px solid #aaa;
            border-radius: 5px;
        }

        input[type="radio"],
        input[type="checkbox"] {
            width: auto;
        }

        textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 10px;
            border: 1px solid #aaa;
            border-radius: 5px;
        }

        button {
            margin-top: 20px;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button[type="submit"] {
            background-color: green;
            color: white;
        }

        button[type="reset"] {
            background-color: red;
            color: white;
        }
    </style>
</head>

<body>

    <form method="post">

        <div class="form">

            <label for="name">Enter your name:</label>
            <input type="text" name="name" id="name"
                   placeholder="Enter your name">

            <label for="password">Enter your password:</label>
            <input type="password" name="password" id="password"
                   placeholder="Enter your password">

            <label>Select your gender:</label>

            <input type="radio" name="gender" value="male"> Male
            <input type="radio" name="gender" value="female"> Female

            <label for="comments">Enter your comments:</label>
            <textarea name="comments" id="comments"
                      cols="30" rows="6"
                      placeholder="Enter your comments"></textarea>

            <label>Select your faculty:</label>

            <input type="checkbox" name="faculties[]" value="engineering">
            Engineering

            <input type="checkbox" name="faculties[]" value="medicine">
            Medicine

            <input type="checkbox" name="faculties[]" value="computing">
            Computing

            <div>
                <button type="submit">Register</button>
                <button type="reset">Reset Form</button>
            </div>

        </div>

    </form>


<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $password = $_POST['password'];
    $comments = $_POST['comments'];

    $gender = $_POST['gender'] ?? "";
    $faculties = $_POST['faculties'] ?? [];


    echo "Fullname: " . $name . "<br>";
    echo "Password: " . $password . "<br>";
    echo "Comments: " . $comments . "<br>";


    if (!empty($gender)) {
        echo "Gender: " . $gender . "<br>";
    }


    if (!empty($faculties)) {

        foreach ($faculties as $faculty) {

            echo "Selected Faculty: " . $faculty . "<br>";

        }

    }

}

?>

</body>
</html>
```
