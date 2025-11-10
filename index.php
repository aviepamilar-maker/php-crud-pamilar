<!DOCTYPE html>
<html>
<head>
    <title>Student Branch Directory System</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family:'Montserrat', sans-serif; background:#eef2f7; margin:0; padding:0; }
        .container { max-width:700px; margin:100px auto; text-align:center; }
        h1 { color:#1a73e8; margin-bottom:50px; }
        .nav-link { display:block; margin:15px 0; padding:15px; background:#1a73e8; color:#fff; text-decoration:none; border-radius:12px; font-weight:bold; transition:0.3s; }
        .nav-link:hover { background:#155ab6; }
    </style>
</head>
<body>
<div class="container">
    <h1>Student Branch Directory System</h1>

    <a href="create.php" class="nav-link">➕ Add Student</a>
    <a href="read.php" class="nav-link">📋 View Students</a>
    <a href="update.php" class="nav-link">✏️ Update Student</a>
    <a href="delete.php" class="nav-link">🗑️ Delete Student</a>
</div>
</body>
</html>
