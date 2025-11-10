<?php
include "config/db.php";
$students = $conn->query("SELECT * FROM students ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Students</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family:'Montserrat', sans-serif; background:#eef2f7; margin:0; padding:0; }
        .container { max-width:800px; margin:80px auto; background:#fff; padding:40px; border-radius:20px; box-shadow:0 15px 25px rgba(0,0,0,0.1); }
        h2 { text-align:center; color:#1a73e8; margin-bottom:30px; }
        table { width:100%; border-collapse:collapse; margin-top:20px; }
        th, td { padding:12px; text-align:center; border-bottom:1px solid #ddd; }
        th { background:#1a73e8; color:#fff; }
        tr:hover { background:#e3f2fd; }
        a.back { display:block; text-align:center; margin-top:25px; text-decoration:none; color:#1a73e8; font-weight:bold; }
        a.back:hover { text-decoration:underline; }
    </style>
</head>
<body>
<div class="container">
    <h2>View Students</h2>

    <?php if($students): ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Course</th>
            <th>Year Level</th>
            <th>Branch</th>
        </tr>
        <?php foreach($students as $s): ?>
        <tr>
            <td><?= $s['id'] ?></td>
            <td><?= htmlspecialchars($s['fullname']) ?></td>
            <td><?= htmlspecialchars($s['course']) ?></td>
            <td><?= htmlspecialchars($s['year_level']) ?></td>
            <td><?= htmlspecialchars($s['branch']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php else: ?>
    <p style="text-align:center; font-weight:bold;">No students found.</p>
    <?php endif; ?>

    <a href="index.php" class="back">⬅ Back to Home</a>
</div>
</body>
</html>
