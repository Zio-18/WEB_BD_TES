<?php
session_start();

if (!isset($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true) {
    header("Location: login.php");
    exit();
}

include 'koneksi.php';

if (isset($_GET['hapus'])) {
    $id_hapus = (int) $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM pesan WHERE id = $id_hapus");
    header("Location: admin.php?status=hapus");
    exit();
}

$sql   = "SELECT * FROM pesan ORDER BY waktu_kirim DESC";
$hasil = mysqli_query($koneksi, $sql);
$total = mysqli_num_rows($hasil);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Zio's Galaxy</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@300;400;600&display=swap');
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Rajdhani', sans-serif;
            background: radial-gradient(circle at center, #1b2735 0%, #090a0f 100%);
            min-height: 100vh;
            color: white;
        }
        .admin-header {
            background: rgba(0,0,0,0.5);
            border-bottom: 1px solid rgba(100,255,218,0.3);
            padding: 18px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        .admin-header h1 {
            font-family: 'Orbitron', sans-serif;
            color: #64ffda;
            font-size: 1.2rem;
            letter-spacing: 3px;
        }
        .header-right { display: flex; align-items: center; gap: 15px; }
        .admin-badge {
            background: rgba(100,255,218,0.1);
            border: 1px solid rgba(100,255,218,0.3);
            color: #64ffda;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .btn-logout {
            background: rgba(255,80,80,0.15);
            border: 1px solid rgba(255,80,80,0.4);
            color: #ff6b6b;
            padding: 8px 18px;
            border-radius: 6px;
            text-decoration: none;
            font-family: 'Rajdhani', sans-serif;
            font-weight: 600;
            font-size: 0.9rem;
            transition: 0.3s;
        }
        .btn-logout:hover { background: rgba(255,80,80,0.3); }
        .main-content { max-width: 1100px; margin: 0 auto; padding: 30px 20px; }
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(100,255,218,0.15);
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            backdrop-filter: blur(10px);
        }
        .stat-number { font-family: 'Orbitron', sans-serif; font-size: 2.5rem; color: #64ffda; font-weight: 900; }
        .stat-label { color: #8892b0; font-size: 0.9rem; margin-top: 5px; text-transform: uppercase; letter-spacing: 1px; }
        .card {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 15px;
            padding: 30px;
            backdrop-filter: blur(10px);
        }
        .card-title {
            font-family: 'Orbitron', sans-serif;
            color: #64ffda;
            font-size: 1rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 20px;
            border-bottom: 1px solid rgba(100,255,218,0.2);
            padding-bottom: 15px;
        }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
        th {
            background: rgba(100,255,218,0.08);
            color: #64ffda;
            padding: 14px 12px;
            text-align: left;
            font-weight: 600;
            letter-spacing: 1px;
            font-size: 0.8rem;
            text-transform: uppercase;
            border-bottom: 1px solid rgba(100,255,218,0.2);
        }
        td { padding: 14px 12px; border-bottom: 1px solid rgba(255,255,255,0.05); color: #ccd6f6; vertical-align: top; }
        tr:hover td { background: rgba(100,255,218,0.03); }
        td.pesan-text { max-width: 220px; word-break: break-word; color: #8892b0; font-size: 0.85rem; }
        .badge-time { background: rgba(100,255,218,0.08); color: #64ffda; padding: 3px 8px; border-radius: 4px; font-size: 0.78rem; white-space: nowrap; }
        .btn-hapus {
            background: rgba(255,80,80,0.1);
            border: 1px solid rgba(255,80,80,0.3);
            color: #ff6b6b;
            padding: 5px 12px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 0.8rem;
            font-family: 'Rajdhani', sans-serif;
            font-weight: 600;
            transition: 0.3s;
            white-space: nowrap;
        }
        .btn-hapus:hover { background: rgba(255,80,80,0.25); }
        .notif { padding: 12px 20px; border-radius: 8px; margin-bottom: 20px; font-weight: 600; }
        .notif-sukses { background: rgba(100,255,218,0.1); border: 1px solid rgba(100,255,218,0.3); color: #64ffda; }
        .empty-state { text-align: center; padding: 60px 20px; color: #8892b0; }
        .empty-state .emoji { font-size: 3rem; margin-bottom: 15px; }
        .back-row { margin-bottom: 20px; }
        .back-row a { color: #8892b0; text-decoration: none; font-size: 0.9rem; transition: 0.3s; }
        .back-row a:hover { color: #64ffda; }
    </style>
</head>
<body>

<div class="admin-header">
    <h1>🚀 GALAXY ADMIN</h1>
    <div class="header-right">
        <span class="admin-badge">👤 <?= htmlspecialchars($_SESSION['admin_user']) ?></span>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>
</div>

<div class="main-content">
    <div class="back-row">
        <a href="index.html">← Kembali ke Portfolio</a>
    </div>

    <?php if (isset($_GET['status']) && $_GET['status'] == 'hapus'): ?>
        <div class="notif notif-sukses">✅ Pesan berhasil dihapus.</div>
    <?php endif; ?>

    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-number"><?= $total ?></div>
            <div class="stat-label">Total Pesan</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= date('d') ?></div>
            <div class="stat-label">Tanggal Hari Ini</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php
                $q = mysqli_query($koneksi, "SELECT COUNT(*) AS hari_ini FROM pesan WHERE DATE(waktu_kirim) = CURDATE()");
                $r = mysqli_fetch_assoc($q);
                echo $r['hari_ini'];
            ?></div>
            <div class="stat-label">Pesan Hari Ini</div>
        </div>
    </div>

    <div class="card">
        <div class="card-title">📩 Semua Pesan Masuk</div>

        <?php if ($total == 0): ?>
            <div class="empty-state">
                <div class="emoji">📭</div>
                <p>Belum ada pesan masuk.</p>
            </div>
        <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Tgl Lahir</th>
                        <th>Pesan</th>
                        <th>Waktu Kirim</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($hasil)):
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><strong><?= htmlspecialchars($row['nama']) ?></strong></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= date('d/m/Y', strtotime($row['tgl_lahir'])) ?></td>
                        <td class="pesan-text"><?= nl2br(htmlspecialchars($row['pesan'] ?: '-')) ?></td>
                        <td><span class="badge-time"><?= date('d/m/Y H:i', strtotime($row['waktu_kirim'])) ?></span></td>
                        <td>
                            <a href="admin.php?hapus=<?= $row['id'] ?>"
                               class="btn-hapus"
                               onclick="return confirm('Hapus pesan dari <?= htmlspecialchars($row['nama']) ?>?')">
                                🗑 Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
