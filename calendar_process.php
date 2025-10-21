<?php
session_start();
include 'db_connection.php'; // Must define $conn

// Get teacher_id from session if available
$teacher_id = $_SESSION['teacher_id'] ?? null;
if (!$teacher_id) {
  // Fallback: try to find teacher by hardcoded name if session not set (legacy)
  $teacher_name = "Mr. Palamado";
  $query = "SELECT teacher_id FROM teachers WHERE fullname = '$teacher_name' LIMIT 1";
  $result = mysqli_query($conn, $query);
  if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $teacher_id = $row['teacher_id'];
  } else {
    die("❌ Teacher not found in database. Please register or log in first.");
  }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $days = $_POST['day'];
  $subject = $_POST['subject'];
  $sections = $_POST['grade_section']; // Keep the form field name for compatibility
  $times = $_POST['time'];

  for ($i = 0; $i < count($subject); $i++) {
    $day = mysqli_real_escape_string($conn, $days[$i]);
    $subject_name = mysqli_real_escape_string($conn, $subject[$i]);
    $section = mysqli_real_escape_string($conn, $sections[$i]);
    $time = mysqli_real_escape_string($conn, $times[$i]);

    // 1) Find or insert subject and get subject_id
    $subject_id = null;
    $find = $conn->prepare("SELECT subject_id FROM subject WHERE subject_name = ? AND section = ? LIMIT 1");
    $find->bind_param('ss', $subject_name, $section);
    $find->execute();
    $res = $find->get_result();
    if ($res && $res->num_rows > 0) {
      $row = $res->fetch_assoc();
      $subject_id = $row['subject_id'];
      $find->close();
    } else {
      $find->close();
      // Compute next subject_id because subject.subject_id is not AUTO_INCREMENT in this schema
      $nextRes = mysqli_query($conn, "SELECT COALESCE(MAX(subject_id), 0) + 1 AS next_id FROM subject");
      $nextRow = mysqli_fetch_assoc($nextRes);
      $new_subject_id = (int)$nextRow['next_id'];

      $ins = $conn->prepare("INSERT INTO subject (subject_id, subject_name, section, teacher_id) VALUES (?, ?, ?, ?)");
      $ins->bind_param('issi', $new_subject_id, $subject_name, $section, $teacher_id);
      if (!$ins->execute()) {
        echo 'Error inserting subject: ' . $ins->error;
        exit;
      }
      $subject_id = $new_subject_id;
      $ins->close();
    }

    // 2) Insert schedule into teacher_subject_section
    $ins2 = $conn->prepare("INSERT INTO teacher_subject_section (teacher_id, subject_id, section, schedule_day, schedule_time)
                            VALUES (?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE schedule_day=VALUES(schedule_day), schedule_time=VALUES(schedule_time)");
    $ins2->bind_param('iisss', $teacher_id, $subject_id, $section, $day, $time);
    if (!$ins2->execute()) {
      echo 'Error inserting schedule: ' . $ins2->error;
      exit;
    }
    $ins2->close();
  }

  echo "<script>
    alert('✅ Schedule successfully saved!');
    window.location.href = 'index.php';
  </script>";
} else {
  echo "Invalid request.";
}
?>
