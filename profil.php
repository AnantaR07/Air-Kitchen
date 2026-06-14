<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profil Pengembang</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#0f172a,#1e293b,#334155);
    overflow:hidden;
    position:relative;
}

/* Background Glow */
body::before,
body::after{
    content:'';
    position:absolute;
    border-radius:50%;
    filter:blur(90px);
    opacity:.35;
}

body::before{
    width:300px;
    height:300px;
    background:#3b82f6;
    top:-80px;
    left:-80px;
}

body::after{
    width:280px;
    height:280px;
    background:#60a5fa;
    bottom:-80px;
    right:-80px;
}

/* Sidebar */
.sidebar{
    position:fixed;
    top:0;
    left:-280px;
    width:260px;
    height:100%;
    background:rgba(15,23,42,0.96);
    backdrop-filter:blur(18px);
    padding:35px 20px;
    transition:.35s ease;
    z-index:1200;
    border-right:1px solid rgba(255,255,255,0.08);
}

.sidebar.active{
    left:0;
}

.sidebar h2{
    margin-bottom:35px;
    font-size:24px;
    color:#60a5fa;
}

.sidebar a{
    display:block;
    color:#fff;
    text-decoration:none;
    padding:16px 18px;
    margin-bottom:12px;
    border-radius:16px;
    background:rgba(255,255,255,0.05);
    transition:.3s;
}

.sidebar a:hover{
    background:linear-gradient(135deg,#2563eb,#3b82f6);
    transform:translateX(8px);
}

/* Overlay */
.overlay{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,0.45);
    display:none;
    z-index:999;
}

.overlay.active{
    display:block;
}

/* Menu Icon */
.menu-icon{
    position:fixed;
    top:25px;
    left:25px;
    display:flex;
    flex-direction:column;
    gap:7px;
    cursor:pointer;
    padding:12px;
    border-radius:14px;
    background:rgba(255,255,255,0.08);
    z-index:1100;
    transition:.3s;
}

.menu-icon:hover{
    background:rgba(255,255,255,0.12);
}
.menu-icon.active{
    left:285px;
}
.menu-icon span{
    width:35px;
    height:4px;
    border-radius:10px;
    background:#60a5fa;
}

/* Profile */
.container{
    position:relative;
    z-index:2;
}

.profile-card{
    width:400px;
    padding:45px 35px;
    border-radius:32px;
    text-align:center;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(20px);
    border:1px solid rgba(255,255,255,0.15);
    box-shadow:0 25px 60px rgba(0,0,0,0.35);
    animation:float 4s ease-in-out infinite;
    transition:.4s;
    position:relative;
}

.profile-card:hover{
    transform:translateY(-10px) scale(1.02);
    box-shadow:0 30px 70px rgba(59,130,246,0.25);
}

.profile-img{
    width:170px;
    height:170px;
    margin:auto;
    border-radius:50%;
    overflow:hidden;
    border:5px solid rgba(96,165,250,0.8);
    box-shadow:0 0 35px rgba(96,165,250,0.5);
}

.profile-img img{
    width:100%;
    height:100%;
    object-fit:cover;
}

h1{
    color:#fff;
    margin-top:28px;
    font-size:20px;
    font-weight:700;
}

.subtitle{
    margin-top:12px;
    color:#93c5fd;
    font-size:15px;
    font-weight:500;
    letter-spacing:2px;
    text-transform:uppercase;
}

.line{
    width:90px;
    height:4px;
    background:linear-gradient(90deg,#3b82f6,#60a5fa);
    margin:22px auto;
    border-radius:10px;
}

.glow-ring{
    position:absolute;
    inset:-8px;
    border-radius:40px;
    border:2px solid rgba(96,165,250,0.15);
    animation:pulse 2.5s infinite;
}

/* Animations */
@keyframes float{
    0%,100%{transform:translateY(0);}
    50%{transform:translateY(-10px);}
}

@keyframes pulse{
    0%{transform:scale(1);opacity:0.4;}
    50%{transform:scale(1.03);opacity:1;}
    100%{transform:scale(1);opacity:0.4;}
}

@media(max-width:500px){
    .profile-card{
        width:90%;
        padding:35px 25px;
    }

    .profile-img{
        width:140px;
        height:140px;
    }
}
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <h2>Menu</h2>
    <a href="index.php">Dashboard</a>
    <a href="profil.php">Profil Pengembang</a>
</div>

<div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

<!-- Hamburger -->
<div class="menu-icon" onclick="toggleSidebar()">
    <span></span>
    <span></span>
    <span></span>
</div>

<!-- Profile Card -->
<div class="container">
    <div class="profile-card">
        <div class="glow-ring"></div>

        <div class="profile-img">
            <img src="./img/Ghaniyah.jpeg" alt="Foto Profil">
        </div>

        <h1>Ghaniyah Rahma Yanti</h1>

        <div class="line"></div>

        <div class="subtitle">Developer</div>
    </div>
</div>

<script>
function toggleSidebar(){
    document.getElementById("sidebar").classList.toggle("active");
    document.getElementById("overlay").classList.toggle("active");
}
</script>

</body>
</html>