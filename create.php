<?php
include "config/db.php";
$message = "";

if(isset($_POST['save'])){
    $fullname = $_POST['fullname'];
    $course = $_POST['course'];
    $year_level = $_POST['year_level'];
    $branch = $_POST['branch'];

    if($fullname && $course && $year_level && $branch){
        $stmt = $conn->prepare("INSERT INTO students(fullname, course, year_level, branch) VALUES(:fullname, :course, :year_level, :branch)");
        $stmt->execute([
            ':fullname'=>$fullname,
            ':course'=>$course,
            ':year_level'=>$year_level,
            ':branch'=>$branch
        ]);
        $message = "✅ Student added successfully!";
    } else {
        $message = "⚠️ Please fill all fields!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family:'Montserrat', sans-serif; background:#eef2f7; margin:0; padding:0; }
        .container { max-width:600px; margin:80px auto; background:#fff; padding:40px; border-radius:20px; box-shadow:0 15px 25px rgba(0,0,0,0.1); }
        h2 { text-align:center; color:#1a73e8; margin-bottom:30px; }
        input, button { width:100%; padding:15px; margin:12px 0; border-radius:10px; border:1px solid #ccc; font-size:16px; }
        button { background:#1a73e8; color:#fff; border:none; font-weight:bold; cursor:pointer; transition:0.3s; }
        button:hover { background:#155ab6; }
        .message { text-align:center; font-weight:bold; margin-bottom:20px; color:green; }
        a.back { display:block; text-align:center; margin-top:25px; text-decoration:none; color:#1a73e8; font-weight:bold; }
        a.back:hover { text-decoration:underline; }
    </style>
</head>
<body>
<div class="container">
    <h2>Add Student</h2>

    <?php if($message) echo "<div class='message'>$message</div>"; ?>

    <form method="POST">
        <input type="text" name="fullname" placeholder="Full Name" required>
        <input type="text" name="course" placeholder="Course" required>
        <input type="text" name="year_level" placeholder="Year Level" required>
        <input type="text" name="branch" placeholder="Branch" required>
        <button type="submit" name="save">Add Student</button>
    </form>

    <a href="index.php" class="back">⬅ Back to Home</a>
</div>
</body>
</html>
