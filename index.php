<?php
date_default_timezone_set('Asia/Jakarta');

$conn = mysqli_connect("localhost","root","","monitoring_gas");

$data = mysqli_query($conn,"SELECT * FROM data_sensor ORDER BY id DESC LIMIT 5");
$chart = mysqli_query($conn,"SELECT * FROM data_sensor ORDER BY id DESC LIMIT 5");

$last = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM data_sensor ORDER BY id DESC LIMIT 1"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Monitoring Kebocoran Gas LPG</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<meta http-equiv="refresh" content="60">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:linear-gradient(135deg,#0f172a,#1e293b,#334155);
    min-height:100vh;
    padding:25px;
    color:#fff;
}

.container{
    max-width:1350px;
    margin:auto;
    min-height:95vh;
    border-radius:28px;
    overflow:hidden;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(20px);
    box-shadow:0 25px 60px rgba(0,0,0,0.35);
    border:1px solid rgba(255,255,255,0.15);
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
    z-index:1000;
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

/* Header */
.header{
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:28px 35px;
    background:rgba(255,255,255,0.05);
    border-bottom:1px solid rgba(255,255,255,0.08);
}

.header-left{
    display:flex;
    align-items:center;
    gap:22px;
}

.header h1{
    font-size:30px;
    font-weight:700;
    letter-spacing:.5px;
    margin:0;
}


.cek-btn{
    background:linear-gradient(135deg,#22c55e,#16a34a);
    border:none;
    color:white;
    padding:14px 22px;
    border-radius:14px;
    font-size:15px;
    font-weight:600;
    cursor:pointer;
    transition:.3s;
    box-shadow:0 8px 20px rgba(34,197,94,0.35);
}

.cek-btn:hover{
    transform:translateY(-3px);
    box-shadow:0 12px 24px rgba(34,197,94,0.45);
}

.cek-btn:active{
    transform:scale(.97);
}

.menu-icon{
    display:flex;
    flex-direction:column;
    gap:7px;
    cursor:pointer;
    padding:10px;
    border-radius:12px;
    transition:.3s;
}

.menu-icon:hover{
    background:rgba(255,255,255,0.08);
}

.menu-icon span{
    width:38px;
    height:4px;
    border-radius:10px;
    background:#60a5fa;
}

.header h1{
    font-size:30px;
    font-weight:700;
    letter-spacing:.5px;
}

/* Cards */
.top-cards{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:25px;
    padding:35px;
}

.info-card{
    background:rgba(255,255,255,0.08);
    border:1px solid rgba(255,255,255,0.08);
    border-radius:24px;
    padding:28px;
    text-align:center;
    transition:.35s;
    box-shadow:0 10px 25px rgba(0,0,0,0.18);
}

.info-card:hover{
    transform:translateY(-8px);
    box-shadow:0 18px 35px rgba(0,0,0,0.25);
}

.info-card h3{
    font-size:18px;
    color:#cbd5e1;
    margin-bottom:15px;
}

.info-card p{
    font-size:28px;
    font-weight:700;
}

/* Bottom */
.bottom-section{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:30px;
    padding:0 35px 35px;
}

.box{
    background:rgba(255,255,255,0.08);
    border-radius:24px;
    overflow:hidden;
    border:1px solid rgba(255,255,255,0.08);
    box-shadow:0 12px 28px rgba(0,0,0,0.2);
}

.box-title{
    padding:18px;
    text-align:center;
    font-size:20px;
    font-weight:600;
    background:linear-gradient(135deg,#1d4ed8,#2563eb);
}

.box-content{
    padding:22px;
    height:100%;
    text-align: center;
}

.box-content-graphic{
    padding:22px;
    height:360px;
    background-color: white;
}



/* Table */
.table-box{
    width:100%;
    overflow-x:hidden; /* desktop tidak scroll */
}

table{
    width:100%;
    border-collapse:collapse;
}
th{
    background:rgba(255,255,255,0.08);
    color:#93c5fd;
    padding:14px;
}

td{
    padding:14px;
    border-bottom:1px solid rgba(255,255,255,0.06);
}

tbody tr:hover{
    background:rgba(255,255,255,0.05);
}

/* Status */
.safe{
    color:#22c55e;
    font-weight:700;
}

.warning{
    color:#facc15;
    font-weight:700;
}

.danger{
    color:#ef4444;
    font-weight:700;
}

canvas{
    width:100%!important;
    height:280px!important;
}

.notif{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.45);
    display:none;
    justify-content:center;
    align-items:center;
    z-index:9999;
    backdrop-filter:blur(6px);
}

.notif.show{
    display:flex;
    animation:fadeIn .3s ease;
}

.notif-box{
    background:rgba(15,23,42,0.95);
    padding:35px;
    border-radius:24px;
    text-align:center;
    color:white;
    width:360px;
    box-shadow:0 20px 45px rgba(0,0,0,0.35);
    border:1px solid rgba(255,255,255,0.08);
    animation:slideUp .4s ease;
}

.notif-icon{
    font-size:55px;
    margin-bottom:15px;
}

.notif-box h3{
    font-size:24px;
    margin-bottom:10px;
    color:#22c55e;
}

.notif-box p{
    color:#cbd5e1;
    font-size:15px;
}

@keyframes fadeIn{
    from{opacity:0;}
    to{opacity:1;}
}

@keyframes slideUp{
    from{
        transform:translateY(30px);
        opacity:0;
    }
    to{
        transform:translateY(0);
        opacity:1;
    }
}

/* Responsive */
@media(max-width:768px){

    body{
        padding:10px;
    }

    .container{
        border-radius:20px;
        min-height:auto;
    }

    .header{
        flex-direction:column;
        align-items:flex-start;
        gap:18px;
        padding:18px;
    }

    .header-left{
        width:100%;
        gap:12px;
    }

    .header h1{
        font-size:18px;
        line-height:1.4;
    }

    .cek-btn{
        width:100%;
        padding:14px;
        font-size:14px;
    }

    .menu-icon span{
        width:28px;
        height:3px;
    }

    .top-cards{
        grid-template-columns:1fr;
        gap:15px;
        padding:18px;
    }

    .info-card{
        padding:20px;
    }

    .info-card h3{
        font-size:15px;
    }

    .info-card p{
        font-size:22px;
    }

    .bottom-section{
        grid-template-columns:1fr;
        gap:18px;
        padding:0 18px 18px;
    }

    .box-title{
        font-size:16px;
        padding:14px;
    }

    .box-content-graphic{
        height:250px;
        padding:12px;
    }

    canvas{
        height:220px !important;
    }

     .table-box{
        overflow-x:auto;
        display:block;
        border-radius:14px;
    }

    table{
        min-width:650px;
    }

    th, td{
        white-space:nowrap;
        font-size:13px;
        padding:10px;
    }

    th, td{
        font-size:13px;
        padding:10px;
        white-space:nowrap;
    }

    .notif-box{
        width:90%;
        padding:25px;
    }

    .notif-box h3{
        font-size:20px;
    }

    .notif-box p{
        font-size:14px;
    }

    .sidebar{
        width:230px;
    }
}
</style>
</head>
<body>

<div class="container">

<div class="sidebar" id="sidebar">
    <h2>Menu</h2>
    <a href="#">Dashboard</a>
    <a href="profil.php">Profil Pengembang</a>
</div>

<div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

<div class="header">

    <div class="header-left">
        <div class="menu-icon" onclick="toggleSidebar()">
            <span></span>
            <span></span>
            <span></span>
        </div>

        <h1>Monitoring Kebocoran Gas LPG</h1>
    </div>

    <button class="cek-btn" onclick="cekKondisi()">
        🔍︎ Cek Kondisi Sekarang
    </button>

</div>

    <div class="top-cards">

        <div class="info-card">
            <h3>Kadar Gas</h3>
            <p><?= $last['nilai_gas'] ?> ppm</p>
        </div>

        <div class="info-card">
            <h3>Deteksi Api</h3>
            <p><?= ucwords(strtolower(str_replace('_',' ', $last['kondisi_api']))) ?></p>
        </div>

        <div class="info-card">
            <h3>Status Sistem</h3>
           <p class="<?=
    $last['keterangan']=="DARURAT_KEBAKARAN" ? "danger" :
    ($last['keterangan']=="BAHAYA" ? "danger" :
    ($last['keterangan']=="SANGAT_TIDAK_SEHAT" ? "danger" :
    ($last['keterangan']=="TIDAK_SEHAT" ? "warning" :
    ($last['keterangan']=="WASPADA" ? "warning" :
    ($last['keterangan']=="CUKUP_AMAN" ? "safe" : "safe")))))
?>">
    <?= str_replace("_"," ",$last['keterangan']) ?>
</p>
        </div>

    </div>

    <div class="bottom-section">

        <!-- Grafik -->
        <div class="box">
            <div class="box-title">Grafik Riwayat</div>
            <div class="box-content-graphic">
                <canvas id="gasChart"></canvas>
            </div>
        </div>

        <!-- Riwayat -->
        <div class="box">
            <div class="box-title">Notifikasi dan Riwayat</div>
            <div class="box-content table-box">

<div class="table-box">
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Waktu</th>
                <th>Gas</th>
                <th>Api</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
        <?php while($row = mysqli_fetch_assoc($data)){ ?>
            <tr>
                <td><?= date('d-m-Y', strtotime($row['tanggal'])) ?></td>
                <td><?= date('H:i', strtotime($row['tanggal'])) ?></td>
                <td><?= $row['nilai_gas'] ?></td>
                <td><?= $row['nilai_api'] ?></td>
<td class="<?=
    $row['keterangan']=="DARURAT_KEBAKARAN" ? "danger" :
    ($row['keterangan']=="BAHAYA" ? "danger" :
    ($row['keterangan']=="SANGAT_TIDAK_SEHAT" ? "danger" :
    ($row['keterangan']=="TIDAK_SEHAT" ? "warning" :
    ($row['keterangan']=="WASPADA" ? "warning" :
    ($row['keterangan']=="CUKUP_AMAN" ? "safe" : "safe")))))
?>">
    <?= str_replace("_"," ",$row['keterangan']) ?>
</td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>
            </div>
        </div>

    </div>

</div>

<script>
const labels = [
<?php
$labelData = [];
$gasData = [];
$apiData = [];

while($c = mysqli_fetch_assoc($chart)){
    $labelData[] = "'" . date('H:i', strtotime($c['tanggal'])) . "'";
    $gasData[] = $c['nilai_gas'];
    $apiData[] = $c['nilai_api'];
}
echo implode(",", array_reverse($labelData));
?>
];

const gasValues = [
<?= implode(",", array_reverse($gasData)) ?>
];

const apiValues = [
<?= implode(",", array_reverse($apiData)) ?>
];

const ctx = document.getElementById('gasChart').getContext('2d');

new Chart(ctx,{
    type:'line',
    data:{
        labels:labels,
       datasets:[
{
    label:'Kadar Gas',
    data:gasValues,
    borderColor:'#3b82f6',
    backgroundColor:'#3b82f6',
    borderWidth:3,
    tension:0.4,
    fill:false
},
{
    label:'Deteksi Api',
    data:apiValues,
    borderColor:'#ef4444',
    backgroundColor:'#ef4444',
    borderWidth:3,
    tension:0.4,
    fill:false
}
]
    },
    options:{
        responsive:true,
        plugins:{
            legend:{
                labels:{
                    color:'#222'
                }
            }
        },
        scales:{
            x:{
                ticks:{color:'#222'}
            },
            y:{
                beginAtZero:true,
                ticks:{color:'#222'}
            }
        }
    }
});

function toggleSidebar(){
    document.getElementById("sidebar").classList.toggle("active");
    document.getElementById("overlay").classList.toggle("active");
}

function cekKondisi(){
    fetch('cek.php')
    .then(() => {
        document.getElementById("notif").classList.add("show");

        setTimeout(() => {
            location.reload();
        }, 5000);
    })
    .catch(() => {
        alert("Gagal mengirim permintaan");
    });
}

</script>

</body>
<div id="notif" class="notif">
    <div class="notif-box">
        <div class="notif-icon">📡</div>
        <h3>Permintaan Dikirim</h3>
        <p>ESP32 sedang mengecek kondisi udara...</p>
    </div>
</div>
</html>