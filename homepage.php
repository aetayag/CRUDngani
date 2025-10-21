<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'db_connection.php';

$teacher_id = $_SESSION['teacher_id'] ?? null;

if (!$teacher_id) {
    die("No teacher ID found in session.");
}

// ✅ Fetch teacher info + count total students automatically
$query = "
  SELECT 
    t.fullname,
    t.advisory_class,
    (SELECT COUNT(*) FROM students s WHERE s.section = t.advisory_class) AS total_students
  FROM teachers t
  WHERE t.teacher_id = ?
";

$stmt = $conn->prepare($query);
$stmt->bind_param('s', $teacher_id);
$stmt->execute();
$result = $stmt->get_result();

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

$data = mysqli_fetch_assoc($result);

$teacher_name = $data['fullname'] ?? 'Unknown';
$advisory_class = $data['advisory_class'] ?? 'None';
$total_students = $data['total_students'] ?? 0;

// ✅ FIXED: Removed tss.advisory_class (since it doesn’t exist in that table)
$schedule_query = "
    SELECT 
        tss.*, 
        s.subject_name
    FROM teacher_subject_section tss 
    JOIN subject s ON tss.subject_id = s.subject_id 
    WHERE tss.teacher_id = ? 
    ORDER BY tss.schedule_time, FIELD(tss.schedule_day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday')
";
$stmt = $conn->prepare($schedule_query);
$stmt->bind_param('i', $teacher_id);
$stmt->execute();
$schedule_result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Teacher Grading Management System</title>
  <link href="https://fonts.googleapis.com/css2?family=Inknut+Antiqua&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #f2f2f2;
    }
    .school-header {
      display: flex;
      align-items: center;
      background-color: #000956;
      color: white;
      padding: 10px 30px;
    }
    .school-logo {
      width: 70px;
      height: auto;
      border-radius: 50%;
      margin-right: 20px;
    }
    .school-name {
      font-size: 36px;
      font-family: 'Inknut Antiqua', serif;
      margin: 0;
    }
    .menu-bar {
      display: flex;
      justify-content: center;
      gap: 40px;
      background-color: white;
      border-bottom: 1px solid #ddd;
      padding: 15px 0;
      position: relative;
    }
    .menu-group {
      position: relative;
    }
    .menu-button {
      background: none;
      border: none;
      font-size: 18px;
      font-weight: bold;
      color: #333;
      cursor: pointer;
      transition: color 0.3s;
    }
    .menu-button:hover {
      color: #000956;
    }
    .submenu {
      display: none;
      position: absolute;
      top: 40px;
      left: 0;
      background-color: #ffffff;
      border: 1px solid #ccc;
      border-radius: 5px;
      padding: 10px;
      z-index: 10;
      box-shadow: 0 0 5px rgba(0,0,0,0.2);
    }
    .submenu button {
      display: block;
      background: none;
      border: none;
      padding: 5px 10px;
      text-align: left;
      width: 100%;
      cursor: pointer;
      font-weight: normal;
      color: #000;
    }
    .submenu button:hover {
      background-color: #f0f0f0;
    }
    .welcome-box {
      background-color: #80aaff;
      color: #000;
      padding: 20px 30px;
      margin: 30px auto;
      width: 60%;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    .welcome-box h2 {
      margin: 0;
      font-weight: bold;
    }
    .welcome-box p {
      margin: 5px 0;
      font-size: 18px;
    }
    .schedule-section {
      margin: 30px auto;
      width: 90%;
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      overflow: hidden;
    }
    .schedule-header {
      background-color: #ff9999;
      text-align: center;
      padding: 10px;
      font-weight: bold;
      font-size: 18px;
      border-top-left-radius: 10px;
      border-top-right-radius: 10px;
    }
    .schedule-subtext {
      font-size: 12px;
      color: #333;
      margin-top: -5px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
    }
    th, td {
      border: 1px solid #ccc;
      padding: 10px;
      text-align: center;
      height: 50px;
    }
    th {
      background-color: #f0f0f0;
    }
  </style>
</head>
<body>

  <div class="school-header">
    <img src="walalang.png" alt="School Logo" class="school-logo">
    <h1 class="school-name">Mountview National High School</h1>
  </div>

  <div class="menu-bar">
    <button class="menu-button" onclick="window.location.href='homepage.php'">Home</button>

    <div class="menu-group">
      <button class="menu-button" onclick="location.href='class.php'">Class</button>
      <div id="class-submenu" class="submenu">
        <?php
        $subject_query = "SELECT DISTINCT s.subject_name 
                          FROM teacher_subject_section tss 
                          JOIN subject s ON tss.subject_id = s.subject_id 
                          WHERE tss.teacher_id = ?";
        $stmt = $conn->prepare($subject_query);
        $stmt->bind_param('i', $teacher_id);
        $stmt->execute();
        $subject_result = $stmt->get_result();

        while ($row = mysqli_fetch_assoc($subject_result)) {
            $subject_name = htmlspecialchars($row['subject_name']);
            echo "<button>$subject_name</button>";
        }
        ?>
      </div>
    </div>

    <div class="menu-group">
      <button class="menu-button" onclick="toggleSubmenu('advisory-submenu')">Advisory</button>
      <div id="advisory-submenu" class="submenu">
        <button><?= $advisory_class ?></button>
      </div>
    </div>

    <button class="menu-button">History</button>
    <button class="menu-button">Notification</button>

    <div class="menu-group">
      <button class="menu-button" onclick="toggleSubmenu('teachers-submenu')">Teachers</button>
      <div id="teachers-submenu" class="submenu">
        <button>Teacher List</button>
        <button>Assign Section</button>
      </div>
    </div>

    <button class="menu-button">Settings</button>
  </div>

  <div class="welcome-box">
    <h2>Welcome, <?= $teacher_name ?>!</h2>
    <p><strong>Advisory:</strong> <?= $advisory_class ?></p>
    <p><strong>Total Student:</strong> <?= $total_students ?></p>
  </div>

  <div class="schedule-section">
    <div class="schedule-header">
      Class Schedule <br>
      <span class="schedule-subtext">For a Week</span>
    </div>
    <table>
      <tr>
        <th>Time</th>
        <th>Monday</th>
        <th>Tuesday</th>
        <th>Wednesday</th>
        <th>Thursday</th>
        <th>Friday</th>
      </tr>

      <?php
      $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
      $schedule_data = [];

      while ($row = mysqli_fetch_assoc($schedule_result)) {
        $schedule_data[$row['schedule_time']][$row['schedule_day']] = $row;
      }

      foreach ($schedule_data as $time => $day_data) {
          echo "<tr>";
          echo "<td><strong>$time</strong></td>";
          foreach ($days as $day) {
              if (isset($day_data[$day])) {
                  $subj = htmlspecialchars($day_data[$day]['subject_name']);
                  echo "<td>$subj<br><small>$advisory_class</small></td>";
              } else {
                  echo "<td>-</td>";
              }
          }
          echo "</tr>";
      }
      ?>
    </table>
  </div>

  <script>
    function toggleSubmenu(id) {
      const submenu = document.getElementById(id);
      submenu.style.display = submenu.style.display === 'block' ? 'none' : 'block';
    }
  </script>
</body>
</html>
