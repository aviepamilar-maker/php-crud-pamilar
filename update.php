<?php
include "config/db.php";
$message = "";

if(isset($_POST['update'])){
    $id = $_POST['id'];
    $fullname = $_POST['fullname'];
    $course = $_POST['course'];
    $year_level = $_POST['year_level'];
    $branch = $_POST['branch'];

    $stmt = $conn->prepare("UPDATE students SET fullname=:fullname, course=:course, year_level=:year_level, branch=:branch WHERE id=:id");
    $stmt->execute([
        ':fullname'=>$fullname,
        ':course'=>$course,
        ':year_level'=>$year_level,
        ':branch'=>$branch,
        ':id'=>$id
    ]);
    $message = "✏️ Student updated successfully!";
}

$students = $conn->query("SELECT * FROM students ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family:'Montserrat', sans-serif; background:#eef2f7; margin:0; padding:0; }
        .container { max-width:600px; margin:80px auto; background:#fff; padding:40px; border-radius:20px; box-shadow:0 15px 25px rgba(0,0,0,0.1); }
        h2 { text-align:center; color:#1a73e8; margin-bottom:30px; }
        select, input, button { width:100%; padding:15px; margin:12px 0; border-radius:10px; border:1px solid #ccc; font-size:16px; }
        button { background:#1a73e8; color:#fff; border:none; font-weight:bold; cursor:pointer; transition:0.3s; }
        button:hover { background:#155ab6; }
        .message { text-align:center; font-weight:bold; margin-bottom:20px; color:green; }
        a.back { display:block; text-align:center; margin-top:25px; text-decoration:none; color:#1a73e8; font-weight:bold; }
        a.back:hover { text-decoration:underline; }
    </style>
</head>
<body>
<div class="container">
    <h2>Edit Student</h2>

    <?php if($message) echo "<div class='message'>$message</div>"; ?>

    <form method="POST">
        <select name="id" required>
            <option value="">Select Student</option>
            <?php foreach($students as $s): ?>
                <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['fullname']) ?> (ID: <?= $s['id'] ?>)</option>
            <?php endforeach; ?>
        </select>

        <input type="text" name="fullname" placeholder="Full Name">
        <input type="text" name="course" placeholder="Course">
        <input type="text" name="year_level" placeholder="Year Level">
        <input type="text" name="branch" placeholder="Branch">

        <button type="submit" name="update">Update Student</button>
    </form>

    <a href="index.php" class="back">⬅ Back to Home</a>
</div>
</body>
</html>
