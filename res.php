<?php
// Resume data
$resume = [
    "name" => "John Doe",
    "title" => "Full Stack Developer",
    "contact" => [
        "email" => "john@example.com",
        "phone" => "+1 555-123-4567",
        "location" => "New York, USA"
    ],
    "summary" => "Experienced developer with 5+ years in building scalable web applications.",
    "skills" => ["PHP", "Laravel", "JavaScript", "MySQL", "API Development"],
    "experience" => [
        [
            "role" => "Senior Developer",
            "company" => "TechCorp",
            "years" => "2021–Present",
            "details" => [
                "Built REST APIs using Laravel",
                "Improved application performance by 40%"
            ]
        ],
        [
            "role" => "Web Developer",
            "company" => "WebStudio",
            "years" => "2018–2021",
            "details" => [
                "Created custom CMS features",
                "Developed modern UI components"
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
        body { font-family: Arial; margin: 40px; line-height: 1.6; }
        h1, h2 { margin-bottom: 5px; }
        .section { margin-top: 25px; }
    </style>
</head>
<body>

<h1><?= $resume["name"] ?></h1>
<h3><?= $resume["title"] ?></h3>

<p>
    Email: <?= $resume["contact"]["email"] ?><br>
    Phone: <?= $resume["contact"]["phone"] ?><br>
    Location: <?= $resume["contact"]["location"] ?>
</p>

<div class="section">
    <h2>Summary</h2>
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
    <h2>Experience</h2>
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