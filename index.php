<?php
session_start();

// kalau sudah login langsung ke dashboard
if (isset($_SESSION['user'])) {
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login System</title>

<style>
body{
    margin:0;
    padding:0;
    font-family:Arial;
    background:linear-gradient(135deg,#1f2520,#3d5a2b);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    color:white;
}

/* BOX LOGIN */
.box{
    background:#2f3b2a;
    padding:30px;
    border-radius:15px;
    width:300px;
    box-shadow:0 0 20px rgba(0,0,0,0.5);
    border:2px solid #6b8e23;
}

h2{
    text-align:center;
    margin-bottom:20px;
}

/* INPUT */
input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:none;
    border-radius:8px;
    outline:none;
}

/* BUTTON */
button{
    width:100%;
    padding:12px;
    background:#6b8e23;
    border:none;
    border-radius:8px;
    color:white;
    font-weight:bold;
    cursor:pointer;
    transition:0.2s;
}

button:hover{
    background:#8fbc3f;
}

/* TEXT */
.small{
    text-align:center;
    margin-top:10px;
    font-size:12px;
    opacity:0.7;
}
</style>
</head>

<body>

<div class="box">

    <h2>🔐 Verifikasi</h2>

    <form action="login.php" method="POST">

        <input type="text" name="username" placeholder="Username" required>

        <button>LOGIN</button>

    </form>

    <div class="small">
        Selain anggota fraksi tentara angkatan darat dilarang mengakses • MDT System By iaann
    </div>

</div>

</body>
</html>