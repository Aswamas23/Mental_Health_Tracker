<?php
// resources.php
$resources = [
    [
        "name" => "Campus Counselling Centre",
        "type" => "On-campus",
        "contact" => "Visit the dean of students office for appointments",
        "note" => "Confidential one-on-one sessions for students."
    ],
    [
        "name" => "Kenya Red Cross Toll-free Hotline",
        "type" => "National",
        "contact" => "Dial 1199 (24/7 emergency and psychosocial support)",
        "note" => "Free hotline for crisis support and referrals."
    ],
    [
        "name" => "Befrienders Worldwide",
        "type" => "Online",
        "contact" => "Visit https://www.befrienders.org/ for global helplines",
        "note" => "International directory of emotional support lines."
    ],
    [
        "name" => "Mental Health & Wellbeing Club",
        "type" => "Student group",
        "contact" => "Check student notice board / WhatsApp groups",
        "note" => "Peer-led support, events, and safe conversations."
    ]
];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Resources - Campus Wellbeing Tracker</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<header>
    <h1>Campus Wellbeing Tracker</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="resources.php">Resources</a>
    </nav>
</header>

<div class="container">
    <h2>Support Resources</h2>
    <p>If you are struggling, consider reaching out to a trusted person or any of these resources.</p>

    <ul class="resources-list">
        <?php foreach ($resources as $r): ?>
            <li>
                <strong><?php echo htmlspecialchars($r["name"]); ?></strong><br>
                <em><?php echo htmlspecialchars($r["type"]); ?></em><br>
                <?php echo htmlspecialchars($r["contact"]); ?><br>
                <small><?php echo htmlspecialchars($r["note"]); ?></small>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
</body>
</html>
