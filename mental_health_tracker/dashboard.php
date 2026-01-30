<?php
// dashboard.php
require_once "db.php";

// Fetch last 14 days of data
$moodData = [];
$habitData = [];

$sqlMood = "SELECT entry_date, mood_rating, mood_tag FROM mood_entries
            ORDER BY entry_date DESC LIMIT 14";
$resultMood = $conn->query($sqlMood);
if ($resultMood && $resultMood->num_rows > 0) {
    while ($row = $resultMood->fetch_assoc()) {
        $moodData[] = $row;
    }
}

$sqlHabit = "SELECT entry_date, sleep_hours, study_hours, exercised FROM habit_entries
             ORDER BY entry_date DESC LIMIT 14";
$resultHabit = $conn->query($sqlHabit);
if ($resultHabit && $resultHabit->num_rows > 0) {
    while ($row = $resultHabit->fetch_assoc()) {
        $habitData[] = $row;
    }
}

$conn->close();

// Prepare arrays for charts
$dates = [];
$moodRatings = [];
$sleepHours = [];
$studyHours = [];

foreach (array_reverse($moodData) as $m) {
    $dates[] = $m["entry_date"];
    $moodRatings[] = (int)$m["mood_rating"];
}

$habitByDate = [];
foreach ($habitData as $h) {
    $habitByDate[$h["entry_date"]] = $h;
}

foreach ($dates as $d) {
    if (isset($habitByDate[$d])) {
        $sleepHours[] = (float)$habitByDate[$d]["sleep_hours"];
        $studyHours[] = (float)$habitByDate[$d]["study_hours"];
    } else {
        $sleepHours[] = 0;
        $studyHours[] = 0;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Campus Wellbeing Tracker</title>
    <link rel="stylesheet" href="assets/styles.css">
    <script src="vendor/chart.umd.min.js"></script>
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
    <h2>Dashboard</h2>
    <?php if (isset($_GET["saved"])): ?>
        <p style="color:green;">Your check-in was saved successfully.</p>
    <?php endif; ?>

    <h3>Mood & Habits (last 14 days)</h3>
    <canvas id="moodChart" style="max-width: 100%; height: 260px;"></canvas>
    <canvas id="habitChart" style="max-width: 100%; height: 260px; margin-top:20px;"></canvas>

    <h3>Recent Entries</h3>
    <table class="table">
        <tr>
            <th>Date</th>
            <th>Mood</th>
            <th>Tag</th>
            <th>Sleep (hrs)</th>
            <th>Study (hrs)</th>
            <th>Exercise</th>
        </tr>
        <?php foreach ($moodData as $m): 
            $d = $m["entry_date"];
            $habit = $habitByDate[$d] ?? ["sleep_hours" => "-", "study_hours" => "-", "exercised" => 0];
            $rating = (int)$m["mood_rating"];
            $badgeClass = $rating >= 4 ? "badge-good" : ($rating == 3 ? "badge-ok" : "badge-bad");
        ?>
        <tr>
            <td><?php echo htmlspecialchars($d); ?></td>
            <td>
                <span class="badge <?php echo $badgeClass; ?>">
                    <?php echo $rating; ?>/5
                </span>
            </td>
            <td><?php echo htmlspecialchars($m["mood_tag"]); ?></td>
            <td><?php echo htmlspecialchars($habit["sleep_hours"]); ?></td>
            <td><?php echo htmlspecialchars($habit["study_hours"]); ?></td>
            <td><?php echo $habit["exercised"] ? "Yes" : "No"; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<script>
const labels = <?php echo json_encode($dates); ?>;
const moodRatings = <?php echo json_encode($moodRatings); ?>;
const sleepHours = <?php echo json_encode($sleepHours); ?>;
const studyHours = <?php echo json_encode($studyHours); ?>;

const ctxMood = document.getElementById('moodChart').getContext('2d');
new Chart(ctxMood, {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'Mood rating',
            data: moodRatings,
            borderColor: '#4c6fff',
            tension: 0.2,
            fill: false
        }]
    },
    options: {
        scales: {
            y: {
                suggestedMin: 1,
                suggestedMax: 5,
                ticks: { stepSize: 1 }
            }
        }
    }
});

const ctxHabit = document.getElementById('habitChart').getContext('2d');
new Chart(ctxHabit, {
    type: 'line',
    data: {
        labels: labels,
        datasets: [
            {
                label: 'Sleep hours',
                data: sleepHours,
                borderColor: '#28a745',
                tension: 0.2,
                fill: false
            },
            {
                label: 'Study hours',
                data: studyHours,
                borderColor: '#ffc107',
                tension: 0.2,
                fill: false
            }
        ]
    },
    options: {
        scales: {
            y: {
                suggestedMin: 0,
                suggestedMax: 12
            }
        }
    }
});
</script>

</body>
</html>
