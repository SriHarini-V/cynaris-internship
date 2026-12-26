
<?php
// Variables
$name = "Harini";
$age = 20;
$course = "BE CSE";

// Arrays
$skills = ["HTML", "CSS", "JavaScript", "PHP"];

echo "<h2>PHP Variables</h2>";
echo "Name: " . htmlspecialchars($name) . "<br>";
echo "Age: " . $age . "<br>";
echo "Course: " . htmlspecialchars($course) . "<br>";

// Conditional
echo "<h2>Conditional Statements</h2>";

if ($age >= 18) {
    echo "Eligible<br>";
} else {
    echo "Not Eligible<br>";
}

// For loop
echo "<h2>For Loop</h2>";

for ($i = 1; $i <= 5; $i++) {
    echo $i . "<br>";
}

// Foreach loop
echo "<h2>Skills</h2>";

foreach ($skills as $skill) {
    echo htmlspecialchars($skill) . "<br>";
}
?>
