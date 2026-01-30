<?php
// add_entry.php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $entry_date  = $_POST["entry_date"] ?? date('Y-m-d');
    $mood_rating = (int)($_POST["mood_rating"] ?? 0);
    $mood_tag    = $_POST["mood_tag"] ?? "";
    $note        = $_POST["note"] ?? "";

    $sleep_hours = (float)($_POST["sleep_hours"] ?? 0);
    $study_hours = (float)($_POST["study_hours"] ?? 0);
    $exercised   = isset($_POST["exercised"]) ? (int)$_POST["exercised"] : 0;

    // Basic validation
    if ($mood_rating < 1 || $mood_rating > 5) {
        $mood_rating = 3;
    }
    if ($sleep_hours < 0) $sleep_hours = 0;
    if ($study_hours < 0) $study_hours = 0;
    if ($exercised !== 1) $exercised = 0;

    // Insert mood entry
    $stmt = $conn->prepare(
        "INSERT INTO mood_entries (entry_date, mood_rating, mood_tag, note) VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param("siss", $entry_date, $mood_rating, $mood_tag, $note);
    $stmt->execute();
    $stmt->close();

    // Insert habit entry
    $stmt2 = $conn->prepare(
        "INSERT INTO habit_entries (entry_date, sleep_hours, study_hours, exercised) VALUES (?, ?, ?, ?)"
    );
    $stmt2->bind_param("sddi", $entry_date, $sleep_hours, $study_hours, $exercised);
    $stmt2->execute();
    $stmt2->close();

    $conn->close();
    header("Location: dashboard.php?saved=1");
    exit;
} else {
    header("Location: index.php");
    exit;
}
