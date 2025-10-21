<?php
$teacher_name = "Mr. Palamado";
$section_name = "Grade 9 - Bugambilia";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Teacher Schedule Management</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background-image: url('school.jpg');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
    }

    .school-header {
      background-color: #000956;
      color: white;
      padding: 20px;
      text-align: center;
    }

    .school-name {
      font-size: 36px;
      font-family: 'Inknut Antiqua', serif;
      margin: 0;
    }

    .overlay-frame {
      width: 90%;
      max-width: 1100px;
      margin: 30px auto 50px;
      background-color: rgba(255, 255, 255, 0.25);
      backdrop-filter: blur(8px);
      padding: 30px;
      border-radius: 20px;
      box-shadow: 0 0 15px rgba(0,0,0,0.2);
    }

    .calendar-title {
      text-align: center;
      font-size: 32px;
      font-weight: bold;
      color: #000956;
      margin-bottom: 20px;
      font-family: 'Inknut Antiqua', serif;
    }

    .form-container {
      background-color: rgba(255, 255, 255, 0.6);
      padding: 30px;
      border-radius: 15px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 20px;
    }

    th, td {
      border: 1px solid #007bff;
      padding: 10px;
      text-align: center;
    }

    th {
      background-color: #007bff;
      color: white;
      font-weight: bold;
    }

    input, select {
      width: 95%;
      padding: 8px;
      font-size: 14px;
      border: none;
      border-radius: 6px;
      background-color: rgba(255, 255, 255, 0.9);
      box-shadow: 0 0 5px rgba(0,0,0,0.1);
    }

    .buttons {
      text-align: right;
      margin-top: 20px;
    }

    button {
      padding: 10px 18px;
      border: none;
      border-radius: 6px;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.2s ease-in-out;
      margin-left: 10px;
      font-size: 14px;
    }

    #addRow {
      background-color: #007bff;
      color: white;
    }

    button[type="reset"] {
      background-color: #dc3545;
      color: white;
    }

    button[type="submit"] {
      background-color: #28a745;
      color: white;
    }

    button:hover {
      transform: scale(1.05);
      opacity: 0.9;
    }

    .removeRow {
      background-color: #dc3545;
      color: white;
      padding: 6px 12px;
      border-radius: 5px;
    }
  </style>
</head>
<body>

  <div class="school-header">
    <h1 class="school-name">Mountview National High School</h1>
  </div>

  <div class="overlay-frame">
    <h2 class="calendar-title">Calendar</h2>
    <div class="form-container">
      <form action="calendar_process.php" method="POST" id="scheduleForm">
        <table id="scheduleTable">
          <thead>
            <tr>
              <th>Day</th>
              <th>Grade & Section</th>
              <th>Subject </th>
              <th>Time</th>

              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>
                <select name="day[]" required>
                  <option value="">Select</option>
                  <option>Monday</option>
                  <option>Tuesday</option>
                  <option>Wednesday</option>
                  <option>Thursday</option>
                  <option>Friday</option>
                </select>
              </td>
              <td><input type="text" name="grade_section[]" value="" required></td>
              <td><input type="text" name="subject[]" required></td>
              <td><input type="text" name="time[]" placeholder="e.g. 8:00 AM - 9:00 AM" required></td>
              <td><button type="button" class="removeRow"><i class="fas fa-trash"></i></button></td>
            </tr>
          </tbody>
        </table>

        <div class="buttons">
          <button type="button" id="addRow"><i class="fas fa-plus"></i> Add Entry</button>
          <button type="reset">Cancel</button>
          <a href="login.php"></a><button type="submit">Register</button></a>
        </div>
      </form>
    </div>
  </div>

  <script>
  document.getElementById('addRow').addEventListener('click', function () {
  const day = document.querySelector('select[name="day[]"]').value;
  const grade = document.querySelector('input[name="grade_section[]"]').value.trim();
  const code = document.querySelector('input[name="subject[]"]').value.trim();
  const time = document.querySelector('input[name="time[]"]').value.trim();


  if (day && grade && code && time ) {
      const table = document.getElementById('scheduleTable').getElementsByTagName('tbody')[0];
      const newRow = document.createElement('tr');
      newRow.innerHTML = `
        <td>
          <select name="day[]" required>
            <option ${day === 'Monday' ? 'selected' : ''}>Monday</option>
            <option ${day === 'Tuesday' ? 'selected' : ''}>Tuesday</option>
            <option ${day === 'Wednesday' ? 'selected' : ''}>Wednesday</option>
            <option ${day === 'Thursday' ? 'selected' : ''}>Thursday</option>
            <option ${day === 'Friday' ? 'selected' : ''}>Friday</option>
          </select>
        </td>
        <td><input type="text" name="grade_section[]" value="${grade}" required></td>
        <td><input type="text" name="subject[]" value="${code}" required></td>
        <td><input type="text" name="time[]" value="${time}" required></td>

        <td><button type="button" class="removeRow"><i class="fas fa-trash"></i></button></td>
      `;
      table.appendChild(newRow);

  // Clear original inputs
  document.querySelector('select[name="day[]"]').value = '';
  document.querySelector('input[name="grade_section[]"]').value = '';
  document.querySelector('input[name="subject[]"]').value = '';
  document.querySelector('input[name="time[]"]').value = '';

    } else {
      alert("❗ Please fill in all fields before adding an entry.");
    }
  });

  // Remove row
  document.addEventListener('click', function (e) {
    if (e.target && e.target.classList.contains('removeRow')) {
      e.target.closest('tr').remove();
    }
  });

// Confirm on submit (allow the form to POST to calendar_process.php)
document.getElementById('scheduleForm').addEventListener('submit', function (e) {
  if (!confirm("✅ Confirm and save schedule?")) {
    e.preventDefault();
  }
});
</script>
</body>
</html>