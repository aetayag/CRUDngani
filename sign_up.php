<?php
session_start();
include 'db_connection.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>      
    <title>School Management System - Login</title>
    <meta charset="UTF-8">  
    <style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    position: relative;
    background-color: #f2f2f2;
}

.school-header {
    background-color: #000956;
    color: white;
    text-align: center;
    padding: 25px 0;
}

.school-name {
    font-size: 40px;
    font-family: 'Inknut Antiqua', serif;
    margin: 0;
}

.background-img {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100vh;
    object-fit: cover;
    z-index: -2;
}
.signup-title {
    text-align: center;
    font-size: 36px;
    font-weight: bold;
    color: #000956;
    margin-bottom: 20px;
    font-family: 'Inknut Antiqua', serif;
}
.logo-wrapper {
    text-align: center;
    margin-bottom: 20px;
}

.school-logo {
    width: 150px;
    height: auto;
    border-radius: 250;
    box-shadow: 0 0 10px rgba(0,0,0,0.2);
}

.overlay-frame {
    position: absolute;
    top: 100px;
    left: 50%;
    transform: translateX(-50%);
    width: 80%;
    max-width: 1000px;
    background-color: rgba(255, 255, 255, 0.3); /* First transparent frame */
    padding: 30px;
    border-radius: 20px;
    box-shadow: 0 0 10px rgba(0,0,0,0.2);
    margin-top: 40px;
}

.form-container {
    background-color: rgba(255, 255, 255, 0.6); /* Second transparent frame */
    padding: 30px;
    border-radius: 15px;
    margin-top: 10px;
}

.form-row {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 20px;
}

input, select {
    flex: 1 1 45%;
    padding: 10px;
    font-size: 16px;
    border: none;
    border-radius: 8px;
    background-color: rgba(255, 255, 255, 0.8); /* Third transparent layer */
    box-shadow: 0 0 5px rgba(0,0,0,0.1);
}
.buttons {
  display: flex;
  justify-content: flex-end; /* move buttons to the right */
  gap: 10px; /* space between buttons */
}

.btn-cancel,
.btn-link {
  padding: 10px 20px;
  border-radius: 5px;
  font-size: 14px;
  cursor: pointer;
  text-decoration: none;
  transition: background-color 0.3s;
}

/* Cancel button style */
.btn-cancel {
  background-color: #ccc;
  border: none;
  color: #000;
}

.btn-cancel:hover {
  background-color: #aaa;
}

/* Link styled as button */
.btn-link {
  background-color: #007bff;
  color: #fff;
}

.btn-link:hover {
  background-color: #0056b3;
}


    </style>

 </head>
<body>
    <div class="school-header">
        <h1 class="school-name">Mountview National High School</h1>
    </div>

    <div class="background">
        <img src="school.jpg" alt="School Background" class="background-img">
    </div>

    <div class="logo-wrapper">
        <img src="walalang.png" alt="School Logo" class="school-logo">
    </div>



</div>

    <div class="overlay-frame">
        <h2 class="signup-title">Sign Up</h2> <!-- Add this line -->
        <div class="form-container">
            <form method="POST" action="sign_up_process.php">
                <div class="form-row">
                    <input type="text" name="id" placeholder="I.D" required />
                    <input type="text" name="fullname" placeholder="Full Name" required />
                    <input type="date" name="birthdate" required />
                    <select name="sex">
                        <option value="Female">Female</option>
                        <option value="Male">Male</option>
                    </select>
           			<input type="text" name="advisory_class" placeholder="Advisory Class (e.g., G-9Lily)" required />
                </div>

                <div class="form-row">
                    <input type="text" name="section" placeholder="Section" required />
                    <input type="number" name="contactno" placeholder="Contact No." required />
                    <input type="email" name="email" placeholder="Email" required />
                    <input type="password" name="password" placeholder="Password" required />
                </div>

        <div class="buttons">
            <button type="reset" class="btn-cancel">Cancel</button>
            <button type="submit" class="btn-link">Sign Up</button>
        </div>
            </form>
        </div>
    </div>
</body>