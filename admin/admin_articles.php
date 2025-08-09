<?php
session_start();
include '../includes/header.php';
include '../includes/db_connect.php';

// Cek login admin
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Ambil semua artikel yang sudah Published
$query = "SELECT a.*, c.name AS category_name, au.name AS author_name, ed.name AS editor_name
          FROM articles a
          JOIN categories c ON a.category_id = c.id
          JOIN authors au ON a.author_id = au.id
          LEFT JOIN editors ed ON a.editor_id = ed.id
          WHERE a.status = 'Published'
          ORDER BY a.published_at DESC";
$result = $conn->query($query);
?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
    
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
        min-height: 100vh;
    }
    
    .main-container {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        backdrop-filter: blur(10px);
        animation: slideInUp 0.8s ease-out;
        margin: 20px;
        padding: 30px;
    }
    
    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(50px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .page-title {
        background: linear-gradient(45deg, #667eea, #764ba2, #f093fb);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-weight: 700;
        font-size: 2.5rem;
        text-align: center;
        margin-bottom: 2rem;
        animation: fadeInDown 1s ease-out;
    }
    
    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .modern-table {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        animation: fadeIn 1.2s ease-out;
    }
    
    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }
    
    .modern-table thead {
        background: linear-gradient(45deg, #667eea, #764ba2);
        color: white;
    }
    
    .modern-table th {
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        padding: 20px 15px;
        border: none;
        font-size: 0.9rem;
    }
    
    .modern-table td {
        padding: 15px;
        border: none;
        border-bottom: 1px solid #f0f0f0;
        vertical-align: middle;
        font-size: 0.9rem;
    }
    
    .modern-table tbody tr {
        transition: all 0.3s ease;
    }
    
    .modern-table tbody tr:hover {
        background: linear-gradient(45deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }
    
    .btn-modern {
        border-radius: 25px;
        padding: 8px 20px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s ease;
        border: none;
        position: relative;
        overflow: hidden;
    }
    
    .btn-modern::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.5s;
    }
    
    .btn-modern:hover::before {
        left: 100%;
    }
    
    .btn-modern:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    }
    
    .btn-info-modern {
        background: linear-gradient(45deg, #36d1dc, #5b86e5);
        color: white;
    }
    
    .no-data-row {
        background: linear-gradient(45deg, rgba(240, 147, 251, 0.1), rgba(245, 87, 108, 0.1));
        font-style: italic;
        color: #666;
    }
</style>

<div class="container-fluid mt-3">
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <div class="main-container">
        <h2 class="page-title">Daftar Artikel yang Telah Dipublikasikan</h2>

        <table class="table modern-table">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Deskripsi</th>
                    <th>Kategori</th>
                    <th>Keyword</th>
                    <th>Author</th>
                    <th>Editor</th>
                    <th>Waktu Published</th>
                    <th>Aksi</th>
                </tr>
            </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['title']) ?></td>
                <td><?= htmlspecialchars($row['summary']) ?></td>
                <td><?= htmlspecialchars($row['category_name']) ?></td>
                <td><?= htmlspecialchars($row['keywords']) ?></td>
                <td><?= htmlspecialchars($row['author_name']) ?> (<?= $row['author_id'] ?>)</td>
                <td><?= htmlspecialchars($row['editor_name']) ?></td>
                <td><?= date('d M Y H:i', strtotime($row['published_at'])) ?></td>
                <td>
                    <a href="admin_view_articles.php?id=<?= $row['id'] ?>" class="btn btn-modern btn-info-modern btn-sm">Lihat</a>
                </td>
            </tr>
        <?php endwhile; ?>
        <?php if ($result->num_rows === 0): ?>
            <tr class="no-data-row"><td colspan="8" class="text-center">Belum ada artikel yang dipublikasikan.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php include '../includes/footer.php'; ?>