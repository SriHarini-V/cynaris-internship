
<?php

session_start();

// Store session data
if (!isset($_SESSION["username"])) {
    $_SESSION["username"] = "Harini";
}

echo "<h2>PHP Session</h2>";

echo "Welcome, " .
    htmlspecialchars($_SESSION["username"]);

echo "<br><br>";

// GET example
if (isset($_GET["course"])) {
    echo "Course: " .
        htmlspecialchars($_GET["course"]);
} else {
    echo '<a href="?course=PHP">Show Course</a>';
}

echo "<br><br>";

// Destroy session
echo '<a href="?logout=1">Logout</a>';

if (isset($_GET["logout"])) {
    $_SESSION = [];
    session_destroy();

    echo "<br>Session destroyed successfully.";
}

?>
