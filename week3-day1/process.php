
<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get form data
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $age = filter_input(INPUT_POST, "age", FILTER_VALIDATE_INT);

    // Server-side validation
    $errors = [];

    if ($name === "") {
        $errors[] = "Name is required";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address";
    }

    if ($age === false || $age === null || $age < 1) {
        $errors[] = "Enter a valid age";
    }

    if (!empty($errors)) {
        echo "<h2>Validation Errors</h2>";

        foreach ($errors as $error) {
            echo htmlspecialchars($error) . "<br>";
        }

    } else {
        echo "<h2>Registration Successful!</h2>";

        echo "Name: " . htmlspecialchars($name) . "<br>";
        echo "Email: " . htmlspecialchars($email) . "<br>";
        echo "Age: " . htmlspecialchars((string)$age) . "<br>";
    }

} else {
    echo "Please submit the registration form.";
}

?>
<br>
<a href="form.php">Back to Form</a>
