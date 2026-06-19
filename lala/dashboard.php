<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Kantin</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#f4f7fc;
}

.sidebar{
    position:fixed;
    left:0;
    top:0;
    width:250px;
    height:100vh;
    background:#0f172a;
    padding:20px;
}

.logo{
    color:#fff;
    text-align:center;
    font-size:24px;
    font-weight:700;
    margin-bottom:40px;
}

.sidebar ul{
    list-style:none;
}

.sidebar ul li{
    margin:15px 0;
}

.sidebar ul li a{
    display:block;
    text-decoration:none;
    color:#cbd5e1;
    padding:12px 15px;
    border-radius:10px;
    transition:.3s;
}

.sidebar ul li a:hover{
    background:#2563eb;
    color:#fff;
}

.main{
    margin-left:250px;
    padding:30px;
}

.topbar{
    background:#fff;
    padding:20px;
    border-radius:15px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
}

.topbar h2{
    color:#0f172a;
}

.user{
    color:#2563eb;
    font-weight:600;
}

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
    margin-top:25px;
}

.card{
    background:#fff;
    padding:25px;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
    transition:.3s;
}

.card:hover{
    transform:translateY(-5px);
}

.card h3{
    color:#64748b;
    margin-bottom:10px;
}

.card p{
    font-size:30px;
    font-weight:bold;
    color:#2563eb;
}

.content{
    margin-top:25px;
    background:#fff;
    padding:25px;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
}

.btn{
    text-decoration:none;
    background:#ef4444;
    color:#fff;
    padding:10px 18px;
    border-radius:10px;
}

.btn:hover{
    background:#dc2626;
}

@media(max-width:768px){

    .sidebar{
        width:80px;
    }

    .logo{
        font-size:16px;
    }

    .sidebar ul li a{
        text-align:center;
        font-size:12px;
    }

    .main{
        margin-left:80px;
    }
}
</style>
</head>

<body>

<div class="sidebar">

    <div class="logo">🍽 Kantin</div>

    <ul>
        <li><a href="#">🏠 Dashboard</a></li>
        <li><a href="#">📋 Menu</a></li>
        <li><a href="#">💰 Transaksi</a></li>
        <li><a href="#">📊 Laporan</a></li>
        <li><a href="logout.php">🚪 Logout</a></li>
    </ul>

</div>

<div class="main">

    <div class="topbar">
        <h2>Dashboard Kantin Sekolah</h2>

        <div class="user">
            👤 <?php echo $_SESSION['username']; ?>
        </div>
    </div>

    <div class="cards">

        <div class="card">
            <h3>Total Menu</h3>
            <p>25</p>
        </div>

        <div class="card">
            <h3>Total Transaksi</h3>
            <p>120</p>
        </div>

        <div class="card">
            <h3>Pendapatan</h3>
            <p>Rp 2 Jt</p>
        </div>

    </div>

    <div class="content">
        <h2>Selamat Datang 👋</h2>
        <br>
        <p>
            Selamat datang di Sistem Informasi Kantin Sekolah.
            Gunakan menu di sebelah kiri untuk mengelola data menu,
            transaksi, dan laporan.
        </p>
    </div>

</div>

</body>
</html>