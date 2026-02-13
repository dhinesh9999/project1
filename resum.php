<?php
// Sneka's Resume Data
$resume = [
    "name" => "Sneka",
    "title" => "Software Developer",
    "contact" => [
        "email" => "sneka@example.com",
        "phone" => "+91 98765 43210",
        "location" => "Chennai, India"
    ],
    "summary" => "Motivated software developer with experience in PHP, MySQL, and web application development.",
    "skills" => ["PHP", "HTML", "CSS", "MySQL", "JavaScript", "Laravel"],
    "education" => [
        [
            "degree" => "B.Sc Computer Science",
            "school" => "ABC College",
            "year" => "2019–2022"
        ]
    ],
    "experience" => [
        [
            "role" => "PHP Developer Intern",
            "company" => "Tech Solutions",
            "years" => "2023",
            "details" => [
                "Developed PHP-based modules for internal applications",
                "Worked with MySQL databases and optimized queries"
            ]
        ]
    ]
];
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= $resume["name"] ?> - Resume</title>
    <style>
        body { font-family: Arial; padding: 40px; background: #f9f9f9; }
        h1 { margin-bottom: 0; }
        h2 { margin-top: 25px; }
        .section { margin-top: 20px; }
    </style>
</head>
<body>

<h1><?= $resume["name"] ?></h1>
<h3><?= $resume["title"] ?></h3>

<p>
    <strong>Email:</strong> <?= $resume["contact"]["email"] ?><br>
    <strong>Phone:</strong> <?= $resume["contact"]["phone"] ?><br>
    <strong>Location:</strong> <?= $resume["contact"]["location"] ?>
</p>

<div class="section">
    <h2>Profile Summary</h2>
    <p><?= $resume["summary"] ?></p>
</div>

<div class="section">
    <h2>Skills</h2>
    <ul>
        <?php foreach ($resume["skills"] as $skill): ?>
            <li><?= $skill ?></li>
        <?php endforeach; ?>
    </ul>
</div>

<div class="section">
    <h2>Education</h2>
    <?php foreach ($resume["education"] as $edu): ?>
        <p><strong><?= $edu["degree"] ?></strong><br>
        <?= $edu["school"] ?> (<?= $edu["year"] ?>)</p>
    <?php endforeach; ?>
</div>

<div class="section">
    <h2>Work Experience</h2>
    <?php foreach ($resume["experience"] as $job): ?>
        <h3><?= $job["role"] ?> — <?= $job["company"] ?></h3>
        <em><?= $job["years"] ?></em>
        <ul>
            <?php foreach ($job["details"] as $detail): ?>
                <li><?= $detail ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endforeach; ?>
</div>

</body>
</html>