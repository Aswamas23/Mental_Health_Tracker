<?php
// index.php
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Campus Wellbeing Tracker</title>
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
    <h2>Daily Check-in</h2>
    <p>Log your mood and habits for today. This is anonymous and meant to help you reflect on how you are doing.</p>

    <form action="add_entry.php" method="post">
        <h3>Mood</h3>
        <div class="field">
            <label for="entry_date">Date</label>
            <input type="date" id="entry_date" name="entry_date"
                   value="<?php echo date('Y-m-d'); ?>" required>
        </div>

        <div class="field">
            <label for="mood_rating">Mood rating (1 = very low, 5 = very high)</label>
            <input type="number" id="mood_rating" name="mood_rating" min="1" max="5" required>
        </div>

        <div class="field">
            <label for="mood_tag">Mood tag</label>
            <select id="mood_tag" name="mood_tag" required>
                <option value="">Select...</option>
                <option value="stressed">Stressed</option>
                <option value="anxious">Anxious</option>
                <option value="tired">Tired</option>
                <option value="okay">Okay</option>
                <option value="calm">Calm</option>
                <option value="motivated">Motivated</option>
                <option value="happy">Happy</option>
            </select>
        </div>

        <div class="field">
            <label for="note">Optional note</label>
            <textarea id="note" name="note" placeholder="Anything you want to remember about today..."></textarea>
        </div>

        <h3>Habits</h3>
        <div class="field">
            <label for="sleep_hours">Sleep hours (last night)</label>
            <input type="number" step="0.5" id="sleep_hours" name="sleep_hours" min="0" max="24" required>
        </div>

        <div class="field">
            <label for="study_hours">Study hours (today)</label>
            <input type="number" step="0.5" id="study_hours" name="study_hours" min="0" max="24" required>
        </div>

        <div class="field">
            <label>Did you exercise today?</label>
            <select name="exercised" required>
                <option value="0">No</option>
                <option value="1">Yes</option>
            </select>
        </div>

        <input type="submit" value="Save Check-in">
    </form>
</div>
</body>
</html>
