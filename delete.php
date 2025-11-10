<?php
include "config/db.php";
$message = "";
$students = $conn->query("SELECT * FROM students ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

if(isset($_POST['delete'])){
    $id = $_POST['id'];
    $conn->prepare("DELETE FROM students WHERE id=:id")->execute([':id'=>$id]);
    $message = "🗑️ Student deleted successfully!";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Delete Student</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family:'Montserrat', sans-serif; background:#eef2f7; margin:0; padding:0; }
        .container { max-width:600px; margin:80px auto; background:#fff; padding:40px; border-radius:20px; box-shadow:0 15px 25px rgba(0,0,0,0.1); }
        h2 { text-align:center; color:#1a73e8; margin-bottom:30px; }
        select, button { width:100%; padding:15px; margin:12px 0; border-radius:10px; border:1px solid #ccc; font-size:16px; }
        button { background:#dc3545; color:#fff; border:none; font-weight:bold; cursor:pointer; transition:0.3s; }
        button:hover { background:#b3242b; }
        .message { text-align:center; font-weight:bold; margin-bottom:20px; color:green; }
        a.back { display:block; text-align:center; margin-top:25px; text-decoration:none; color:#1a73e8; font-weight:bold; }
        a.back:hover { text-decoration:underline; }
    </style>
</head>
<body>
<div class="container">
    <h2>Delete Student</h2>

    <?php if($message) echo "<div class='message'>$message</div>"; ?>

    <form method="POST" onsubmit="return confirm('Are you sure you want to delete this student?');">
        <select name="id" required>
            <option value="">Select Student</option>
            <?php foreach($students as $s): ?>
                <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['fullname']) ?> (ID: <?= $s['id'] ?>)</option>
            <?php endforeach; ?>
        </select>

        <button type="submit" name="delete">Delete Student</button>
    </form>

    <a href="index.php" class="back">⬅ Back to Home</a>
</div>
</body>
</html>
