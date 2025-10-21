<?php 
session_start();
include 'db_connection.php';

$teacher_id = $_SESSION['teacher_id'] ?? null;
if (!$teacher_id) { die("No teacher ID found in session."); }

// Fetch teacher’s section-subject list
$class_query = "SELECT DISTINCT tss.section, s.subject_name 
                FROM teacher_subject_section tss 
                JOIN subject s ON tss.subject_id = s.subject_id 
                WHERE tss.teacher_id = ?";
$stmt = $conn->prepare($class_query);
$stmt->bind_param('i', $teacher_id);
$stmt->execute();
$class_result = $stmt->get_result();

// Fetch all students from DB
$students_query = "SELECT * FROM students";
$students_result = $conn->query($students_query);
?>

<!DOCTYPE html>
<html lang="en">
<head> 
<meta charset="UTF-8"> 
<title>Teacher Grading Management System</title>
 <style>
body { margin: 0; font-family: Arial, sans-serif; 
  background-color: #f2f2f2; }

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

.table-section {
  background-color: white;
  margin: 20px;
  border-radius: 8px;
  box-shadow: 0 0 10px rgba(0,0,0,0.1);
  overflow-x: auto;
  padding-bottom: 20px;
}

.section-header {
  background-color: #f8f8f8;
  font-weight: bold;
  padding: 10px 15px;
  border-bottom: 1px solid #ddd;
  color: #333;
}

table {
  width: 100%;
  border-collapse: collapse;
  text-align: center;
  font-size: 15px;
}

th, td {
  border: 1px solid #ccc;
  padding: 6px 8px;
  min-width: 70px;
}

th {
  background-color: #f9f9f9;
  font-weight: bold;
}

tr:nth-child(even) {
  background-color: #fafafa;
}

tr:hover {
  background-color: #f1f1f1;
}

td[contenteditable="true"] {
  background-color: #fff;
  cursor: text;
}

.action-buttons {
  display: flex;
  justify-content: flex-end;
  padding: 10px 20px;
  gap: 10px;
}

.save-btn, .download-btn {
  background-color: #b91c1c;
  border: none;
  color: white;
  font-weight: bold;
  padding: 8px 18px;
  border-radius: 5px;
  cursor: pointer;
}

.download-btn {
  background-color: #1e40af;
}

.save-btn:hover {
  background-color: #dc2626;
}

.download-btn:hover {
  background-color: #1d4ed8;
}

/* delete/select styles */
tr.selectable { cursor: pointer }
tr.selected-for-delete 
{ background: #ffecec !important }

/* header control buttons */
.header-controls button {
 margin-left: 8px;
padding: 6px 8px;
 border-radius: 4px; 
 border: 1px solid #ccc;
  background: #fff }
</style> 

</head> 
<body> 
<div class="school-header">
  <img src="walalang.png" alt="School Logo" class="school-logo"> 
  <h1 class="school-name">Mountview National High School</h1> 
</div>



<div class="menu-bar">
  <button class="menu-button" onclick="location.href='homepage.php'">Home</button>
  
<div class="menu-group">
        <button class="menu-button" onclick="toggleSubmenu('class-submenu')">Class</button>
        <div id="class-submenu" class="submenu">
    <?php
    // Fetch all unique section-subject combinations for this teacher
    $class_query = "SELECT DISTINCT tss.section, s.subject_name 
                    FROM teacher_subject_section tss 
                    JOIN subject s ON tss.subject_id = s.subject_id 
                    WHERE tss.teacher_id = ?";
    $stmt = $conn->prepare($class_query);
    $stmt->bind_param('i', $teacher_id);
    $stmt->execute();
    $class_result = $stmt->get_result();

    while ($row = mysqli_fetch_assoc($class_result)) {
        $section = htmlspecialchars($row['section']);
        $subject = htmlspecialchars($row['subject_name']);
        $label = "$section - $subject";
        echo "<button onclick=\"loadClassTable('$label')\">$label</button>";
    }
    ?>
  </div>
</div>

    <div class="menu-group">
      <button class="menu-button" onclick="toggleSubmenu('advisory-submenu')">Advisory</button>
      <div id="advisory-submenu" class="submenu">
        <button><?= $advisory_section ?></button>
      </div>
    </div>

<button class="menu-button">History</button>
<button class="menu-button">Notification</button>

<div class="menu-group">
  <button class="menu-button" onclick="toggleSubmenu('teachers-submenu')">Teachers</button>
  <div id="teachers-submenu" class="submenu">
    <button>Teacher List</button>
    <button>Assign Subject</button>
  </div>
</div>

<button class="menu-button">Settings</button>
<div class="table-section" id="class-container">
</div>
<!--dito is hindi sya nakaparint yong subject since na feact na dn sa calendar yong mga subect and section papsok din sya dito as per buong class like lsit of student oif may limang class na nasa calendae schedule so limang table din dito so efactching ulit sya from db ng subject and section-->
</div>

<table>
  <thead>
    <tr>
      <th><button onclick="addNewRow()">➕</button></th><!--dito dapat yong button ng add new student per line of column and kung magdaddagdag sa sunod na student is naka auto no. 1 until hanggang ilan yong student  -->

      <th>Name</th>
      <th>Lrn</th>
      <th>Act1</th>
      <th>Act2</th>
      <th>Act3</th>
      <th>Quiz1</th>
      <th>Quiz2</th>
      <th>Quiz3</th>
      <th>Recitation</th>
      <th>Exam</th>
      <th>AVG</th>
      <th style="width:120px" class="header-controls">
        <button onclick="enableEditAll()" id="editAllBtn">✎ Edit</button>
        <button onclick="toggleDeleteMode()" id="deleteModeBtn">🗑</button>
      </th>
    </tr>
  </thead>











  <tbody>
   <?php 
if ($students_result->num_rows > 0) {
  $no = 1;
  while ($row = $students_result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>{$no}</td>"; // Auto number
    echo "<td contenteditable='false'>" . htmlspecialchars($row['fullname']) . "</td>"; // fetched
    echo "<td contenteditable='false'>" . htmlspecialchars($row['student_id']) . "</td>"; // fetched

    // The rest are editable empty cells (for grades)
    echo "<td contenteditable='true'></td>"; // Act1
    echo "<td contenteditable='true'></td>"; // Act2
    echo "<td contenteditable='true'></td>"; // Act3
    echo "<td contenteditable='true'></td>"; // Quiz1
    echo "<td contenteditable='true'></td>"; // Quiz2
    echo "<td contenteditable='true'></td>"; // Quiz3
    echo "<td contenteditable='true'></td>"; // Recitation
    echo "<td contenteditable='true'></td>"; // Exam
    echo "<td contenteditable='false'></td>"; // AVG (computed later)
    echo "<td></td>"; // action column
    echo "</tr>";
    $no++;
  }
} else {
  echo "<tr><td colspan='13'>No students found</td></tr>";
}
?>
  </tbody>
















</table>

<div class="action-buttons">
  <button class="save-btn">Save</button>
  <button class="download-btn">Download</button>
</div>
</div> 
<script> function toggleSubmenu(id) 
{ const menu = document.getElementById(id);
   menu.style.display = menu.style.display === "block" ? "none" : "block";
} 

  let studentCount = document.querySelectorAll('tbody tr').length;
  let activityCount = 3;
  let quizCount = 3;
  let editMode = false;
  let deleteMode = false;

  function updateStudentNumbers() {
    document.querySelectorAll('tbody tr').forEach((row, index) => {
      row.cells[0].innerText = index + 1;
    });
    studentCount = document.querySelectorAll('tbody tr').length;
  }

  function addNewRow() {
    studentCount++;
    const tbody = document.querySelector('tbody');
    const tr = document.createElement('tr');
    let html = '';
    html += `<td>${studentCount}</td>`;
    html += `<td contenteditable="${editMode}">New Student</td>`;
    html += `<td contenteditable="${editMode}"></td>`;
    for(let i=0; i<9; i++) html += `<td contenteditable="${editMode}"></td>`;
    html += `<td></td>`; // actions col empty
    tr.innerHTML = html;
    tbody.appendChild(tr);
  }

  function enableEditAll() {
    editMode = !editMode;
    document.querySelectorAll('tbody tr').forEach(row => {
      for(let i=1; i<row.cells.length-1; i++) {
        row.cells[i].contentEditable = editMode;
        row.cells[i].style.backgroundColor = editMode ? '#fffbe6' : '';
      }
    });
    document.getElementById('editAllBtn').textContent = editMode ? '💾 Done' : '✎ Edit';
  }

  function toggleDeleteMode() {
    deleteMode = !deleteMode;
    document.querySelectorAll('tbody tr').forEach(row => {
      row.classList.toggle('selectable', deleteMode);
      row.classList.remove('selected-for-delete');
    });
    if(deleteMode) {
      // show confirm button
      if(!document.getElementById('confirmDeleteBtn')) {
        const btn = document.createElement('button');
        btn.id = 'confirmDeleteBtn';
        btn.textContent = 'Confirm Delete';
        btn.className = 'btn btn-save';
        btn.style.marginRight = '8px';
        btn.onclick = confirmDelete;
        document.querySelector('.action-buttons').prepend(btn);
      }
    } else {
      const b = document.getElementById('confirmDeleteBtn');
      if(b) b.remove();
    }
  }

  // Add click handler for row selection
  document.addEventListener('click', function(e) {
    const tr = e.target.closest('tbody tr');
    if(!tr) return;
    if(tr.classList.contains('selectable')) {
      tr.classList.toggle('selected-for-delete');
    }
  });

  function confirmDelete() {
    const selected = document.querySelectorAll('tbody tr.selected-for-delete');
    if(selected.length === 0) {
      alert('No rows selected');
      return;
    }
    if(!confirm(`Delete ${selected.length} selected row(s)?`)) return;
    selected.forEach(r => r.remove());
    updateStudentNumbers();
    toggleDeleteMode();
  }

  function addNewColumn() {
    const table = document.getElementById("grading-table");
    const headerRow = table.querySelector("thead tr");
    const rows = table.querySelectorAll("tbody tr");

    // Decide column type based on count
    let newLabel = "";
    if (activityCount < 5) {
      activityCount++;
      newLabel = `Act${activityCount}`;
    } else {
      quizCount++;
      newLabel = `Quiz${quizCount}`;
    }

    // Add header cell
    const newHeader = document.createElement("th");
    newHeader.innerText = newLabel;
    headerRow.insertBefore(newHeader, headerRow.children[headerRow.children.length - 3]);

    // Add editable cell to each row
    rows.forEach(row => {
      const newCell = document.createElement("td");
      newCell.setAttribute("contenteditable", "true");
      row.insertBefore(newCell, row.children[row.children.length - 3]);
    });
  }




















  // --- 🧮 AUTOMATIC AVERAGE COMPUTATION (supports "score/total") ---
function parseScore(value) {
  if (!value) return 0;
  if (value.includes('/')) {
    const [score, total] = value.split('/').map(Number);
    if (!isNaN(score) && !isNaN(total) && total > 0) {
      return (score / total) * 100;
    }
  }
  return parseFloat(value) || 0; // if user inputs plain percent or score
}

function computeAverage(row) {
  const cells = row.querySelectorAll('td');
  const getNum = (i) => parseScore(cells[i].innerText);

  const act1 = getNum(3);
  const act2 = getNum(4);
  const act3 = getNum(5);
  const quiz1 = getNum(6);
  const quiz2 = getNum(7);
  const quiz3 = getNum(8);
  const reci = getNum(9);
  const exam = getNum(10);

  const activityAvg = (act1 + act2 + act3) / 3;
  const quizAvg = (quiz1 + quiz2 + quiz3) / 3;

  const finalGrade =
    (activityAvg * 0.25) +
    (quizAvg * 0.25) +
    (reci * 0.10) +
    (exam * 0.40);

  const avgCell = cells[11];
  avgCell.innerText = finalGrade.toFixed(2) + "%";
  avgCell.style.color = finalGrade >= 75 ? "green" : "red";
}

function attachGradeListeners(row) {
  const gradeCells = Array.from(row.cells).slice(3, 11);
  gradeCells.forEach(cell => {
    cell.addEventListener('input', () => computeAverage(row));
  });
}

// Attach listeners to existing rows on page load
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('tbody tr').forEach(attachGradeListeners);
});









  function saveData() {
    const rows = document.querySelectorAll('tbody tr');
    const out = [];
    rows.forEach(r => {
      const row = [];
      // Start from index 1 to skip the row number, go until the last cell (excluding action column)
      for(let i = 1; i < r.cells.length - 1; i++) {
        row.push(r.cells[i].innerText.trim());
      }
      out.push(row);
    });
    localStorage.setItem('gradingData', JSON.stringify(out));
    alert('Saved to localStorage');
  }

  function downloadData() {
    const data = localStorage.getItem('gradingData') || '[]';
    const blob = new Blob([data], {type: 'application/json'});
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'gradingData.json';
    document.body.appendChild(a);
    a.click();
    a.remove();
    URL.revokeObjectURL(url);
  }

  function addNewSection() {
    alert("Add new section clicked!");
  }

</script> </body> </html> 