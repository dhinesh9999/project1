<?php
// Resume Data
$name       = "Sneka";
$profession = "Web Developer";
$email      = "snekakutty106@gmail.com";
$phone      = "9361432250";
$skills     = ["HTML", "C++", "Java", "PHP", "python"];
$experience = [
    "Fresher"
];
$education  = "B.Sc.Information Technology";
$year = "2024-2027";

// Display Resume
echo "<h1>$name</h1>";
echo "<h3>$profession</h3>";
echo "<p><strong>Email:</strong> $email</p>";
echo "<p><strong>Phone:</strong> $phone</p>";

echo "<h2>Skills</h2><ul>";
foreach ($skills as $skill) {
    echo "<li>$skill</li>";
}
echo "</ul>";

echo "<h2>Experience</h2><ul>";
foreach ($experience as $job) {
    echo "<li>$job</li>";
}
echo "</ul>";

echo "<h2>Education</h2>";
echo "<p>$education</p>";
?>
