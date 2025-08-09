<?php
session_start();
include '../includes/header.php';
include '../includes/db_connect.php';

// Cek apakah pengguna sudah login dan memiliki peran author
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'author') {
    header("Location: ../login.php");
    exit;
}

// Hapus artikel
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $article_id = $_GET['delete'];
    $query = "DELETE FROM articles WHERE id = ? AND author_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ii', $article_id, $_SESSION['user_id']);
    $stmt->execute();
    header("Location: author_articles.php");
    exit;
}

$notifQuery = $conn->prepare("SELECT COUNT(*) AS notif FROM articles WHERE author_id = ? AND status != 'Pending' AND reviewed_at >= DATE_SUB(NOW(), INTERVAL 1 DAY)");
$notifQuery->bind_param('i', $_SESSION['user_id']);
$notifQuery->execute();
$notifResult = $notifQuery->get_result()->fetch_assoc();
$showNotif = $notifResult['notif'] > 0;
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@300;400;500;600;700&display=swap');
    
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    
    body {
        font-family: 'Inter', sans-serif;
        background: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 25%, #16213e 50%, #0f3460 75%, #533483 100%);
        min-height: 100vh;
        color: #ffffff;
        overflow-x: hidden;
    }
    
    body::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: 
            radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
            radial-gradient(circle at 80% 20%, rgba(255, 119, 198, 0.3) 0%, transparent 50%),
            radial-gradient(circle at 40% 40%, rgba(120, 219, 255, 0.2) 0%, transparent 50%);
        pointer-events: none;
        z-index: -1;
    }
    
    .main-container {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 24px;
        box-shadow: 
            0 32px 64px rgba(0, 0, 0, 0.4),
            inset 0 1px 0 rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(20px);
        animation: containerFloat 0.8s ease-out;
        margin: 40px auto;
        padding: 40px;
        max-width: 1400px;
        position: relative;
    }
    
    .main-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
    }
    
    @keyframes containerFloat {
        from {
            opacity: 0;
            transform: translateY(30px) scale(0.95);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }
    
    .page-title {
        font-family: 'Space Grotesk', sans-serif;
        background: linear-gradient(135deg, #00f5ff 0%, #fc00ff 25%, #00f5ff 50%, #fc00ff 75%, #00f5ff 100%);
        background-size: 300% 300%;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-weight: 800;
        font-size: 3.5rem;
        text-align: center;
        margin-bottom: 3rem;
        animation: titleGlow 3s ease-in-out infinite, gradientShift 4s ease-in-out infinite;
        letter-spacing: -0.02em;
        position: relative;
    }
    
    .page-title::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 120%;
        height: 120%;
        background: linear-gradient(135deg, #00f5ff, #fc00ff);
        opacity: 0.1;
        border-radius: 20px;
        filter: blur(20px);
        z-index: -1;
        animation: pulseGlow 2s ease-in-out infinite alternate;
    }
    
    @keyframes titleGlow {
        0%, 100% { filter: drop-shadow(0 0 20px rgba(0, 245, 255, 0.5)); }
        50% { filter: drop-shadow(0 0 40px rgba(252, 0, 255, 0.8)); }
    }
    
    @keyframes gradientShift {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }
    
    @keyframes pulseGlow {
        from { transform: translate(-50%, -50%) scale(1); opacity: 0.1; }
        to { transform: translate(-50%, -50%) scale(1.1); opacity: 0.2; }
    }
    
    .notification-alert {
        background: linear-gradient(135deg, #00ff87 0%, #60efff 100%);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 16px;
        color: #0f0f23;
        font-weight: 600;
        animation: slideInNotif 0.8s ease-out;
        box-shadow: 
            0 20px 40px rgba(0, 255, 135, 0.2),
            inset 0 1px 0 rgba(255, 255, 255, 0.3);
        margin-bottom: 2rem;
        padding: 16px 24px;
        backdrop-filter: blur(10px);
        position: relative;
        overflow: hidden;
    }
    
    .notification-alert::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        animation: shimmer 2s infinite;
    }
    
    @keyframes slideInNotif {
        from {
            opacity: 0;
            transform: translateX(-100px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    @keyframes shimmer {
        0% { left: -100%; }
        100% { left: 100%; }
    }
    
    .btn-add-article {
        background: linear-gradient(135deg, #ff006e 0%, #8338ec 50%, #3a86ff 100%);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 50px;
        padding: 16px 32px;
        font-weight: 700;
        font-size: 1.1rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: white;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        overflow: hidden;
        margin-bottom: 3rem;
        box-shadow: 
            0 20px 40px rgba(255, 0, 110, 0.3),
            inset 0 1px 0 rgba(255, 255, 255, 0.2);
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 12px;
    }
    
    .btn-add-article:hover {
        transform: translateY(-8px) scale(1.05);
        box-shadow: 
            0 30px 60px rgba(255, 0, 110, 0.4),
            0 0 0 1px rgba(255, 255, 255, 0.3),
            inset 0 1px 0 rgba(255, 255, 255, 0.3);
        background: linear-gradient(135deg, #ff1744 0%, #9c27b0 50%, #2196f3 100%);
    }
    
    .btn-add-article::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
        transition: left 0.6s ease;
    }
    
    .btn-add-article:hover::before {
        left: 100%;
    }
    
    .modern-card {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 
            0 24px 48px rgba(0, 0, 0, 0.3),
            inset 0 1px 0 rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(20px);
        animation: cardSlideIn 1s ease-out;
        margin-top: 3rem;
        position: relative;
    }
    
    .modern-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(0, 245, 255, 0.6), transparent);
    }
    
    @keyframes cardSlideIn {
        from {
            opacity: 0;
            transform: translateY(40px) rotateX(10deg);
        }
        to {
            opacity: 1;
            transform: translateY(0) rotateX(0deg);
        }
    }
    
    .card-header-modern {
        background: linear-gradient(135deg, #ff006e 0%, #8338ec 50%, #3a86ff 100%);
        color: white;
        font-weight: 700;
        font-size: 1.2rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        padding: 24px 32px;
        position: relative;
        overflow: hidden;
    }
    
    .card-header-modern::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        animation: headerShimmer 3s infinite;
    }
    
    @keyframes headerShimmer {
        0% { left: -100%; }
        100% { left: 100%; }
    }
    
    .modern-table {
        margin: 0;
        background: transparent;
        color: #ffffff;
    }
    
    .modern-table th {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        padding: 20px 24px;
        border: none;
        font-size: 0.9rem;
        position: relative;
        overflow: hidden;
    }
    
    .modern-table th::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, rgba(255, 255, 255, 0.1) 0%, transparent 100%);
        pointer-events: none;
    }
    
    .modern-table td {
        padding: 20px 24px;
        border: none;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        vertical-align: middle;
        background: rgba(255, 255, 255, 0.02);
        transition: all 0.3s ease;
    }
    
    .modern-table tbody tr {
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
    }
    
    .modern-table tbody tr:hover {
        background: linear-gradient(135deg, rgba(0, 245, 255, 0.1) 0%, rgba(252, 0, 255, 0.1) 100%);
        transform: translateY(-4px) scale(1.02);
        box-shadow: 
            0 20px 40px rgba(0, 245, 255, 0.2),
            0 0 0 1px rgba(255, 255, 255, 0.1);
    }
    
    .modern-table tbody tr:hover td {
        border-bottom-color: rgba(0, 245, 255, 0.3);
    }
    
    .btn-modern {
        border-radius: 12px;
        padding: 10px 20px;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: 1px solid rgba(255, 255, 255, 0.2);
        margin: 4px;
        position: relative;
        overflow: hidden;
        backdrop-filter: blur(10px);
    }
    
    .btn-modern::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.5s ease;
    }
    
    .btn-modern:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
    }
    
    .btn-modern:hover::before {
        left: 100%;
    }
    
    .btn-info-modern {
        background: linear-gradient(135deg, #00f5ff 0%, #0099ff 100%);
        color: white;
        box-shadow: 0 8px 20px rgba(0, 245, 255, 0.3);
    }
    
    .btn-info-modern:hover {
        background: linear-gradient(135deg, #00d4ff 0%, #0077ff 100%);
        box-shadow: 0 15px 35px rgba(0, 245, 255, 0.4);
    }
    
    .btn-warning-modern {
        background: linear-gradient(135deg, #ff9500 0%, #ff6b00 100%);
        color: white;
        box-shadow: 0 8px 20px rgba(255, 149, 0, 0.3);
    }
    
    .btn-warning-modern:hover {
        background: linear-gradient(135deg, #ff8800 0%, #ff5500 100%);
        box-shadow: 0 15px 35px rgba(255, 149, 0, 0.4);
    }
    
    .btn-danger-modern {
        background: linear-gradient(135deg, #ff006e 0%, #ff1744 100%);
        color: white;
        box-shadow: 0 8px 20px rgba(255, 0, 110, 0.3);
    }
    
    .btn-danger-modern:hover {
        background: linear-gradient(135deg, #e91e63 0%, #f44336 100%);
        box-shadow: 0 15px 35px rgba(255, 0, 110, 0.4);
    }
    
    .thumbnail-modern {
        border-radius: 16px;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: 2px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        backdrop-filter: blur(5px);
        object-fit: cover;
    }
    
    .thumbnail-modern:hover {
        transform: scale(1.15) rotate(2deg);
        box-shadow: 
            0 20px 40px rgba(0, 245, 255, 0.3),
            0 0 0 3px rgba(255, 255, 255, 0.3);
        border-color: rgba(0, 245, 255, 0.6);
    }
    
    .modal-content {
        background: rgba(15, 15, 35, 0.95);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 24px;
        backdrop-filter: blur(20px);
        box-shadow: 0 32px 64px rgba(0, 0, 0, 0.5);
        color: #ffffff;
    }
    
    .modal-header {
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 24px 24px 0 0;
    }
    
    .modal-body {
        padding: 32px;
    }
    
    .modal-footer {
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 0 0 24px 24px;
        padding: 24px 32px;
    }
    
    .form-label {
        color: #ffffff;
        font-weight: 600;
        margin-bottom: 8px;
        font-size: 0.95rem;
    }
    
    .form-control {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 12px;
        color: #ffffff;
        padding: 12px 16px;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
    }
    
    .form-control:focus {
        background: rgba(255, 255, 255, 0.12);
        border-color: rgba(0, 245, 255, 0.6);
        box-shadow: 0 0 0 3px rgba(0, 245, 255, 0.2);
        color: #ffffff;
    }
    
    .form-control::placeholder {
        color: rgba(255, 255, 255, 0.5);
    }
    
    .btn-close {
        background: none;
        border: none;
        font-size: 1.5rem;
        color: white;
        opacity: 0.8;
        transition: all 0.3s ease;
    }
    
    .btn-close:hover {
        opacity: 1;
        transform: scale(1.1);
    }
    
    .text-muted {
        color: rgba(255, 255, 255, 0.6) !important;
    }
    
    .no-data-row {
        text-align: center;
        padding: 40px;
        color: rgba(255, 255, 255, 0.7);
        font-size: 1.1rem;
        font-weight: 500;
    }
</style>

<div class="container-fluid mt-3">
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <div class="main-container">
        <?php if ($showNotif): ?>
            <div class="alert notification-alert">Beberapa artikel Anda telah ditinjau oleh editor. Silakan periksa status dan komentar.</div>
        <?php endif; ?>

        <h1 class="page-title">Artikel Berita Anda</h1>

        <!-- Notifikasi -->
        <?php if (isset($message)): ?>
            <div class="alert notification-alert"><?php echo $message; ?></div>
        <?php endif; ?>

        <!-- Form Tambah Artikel -->
        <button type="button" class="btn btn-add-article" data-bs-toggle="modal" data-bs-target="#modalTambahArtikel">
            ✨ Tambah Artikel Baru
        </button>
    <div class="modal fade" id="modalTambahArtikel" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form action="author_add_article_process.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="add_article" value="1">
                    <div class="modal-header" style="background: linear-gradient(45deg, #667eea, #764ba2); color: white;">
                        <h5 class="modal-title" id="modalLabel">✨ Tambah Artikel Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="color: white; filter: invert(1);">×</button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="title" class="form-label">Judul</label>
                            <input type="text" class="form-control" id="title" name="title" placeholder="Masukkan judul artikel" required>
                        </div>
                        <div class="mb-3">
                            <label for="category_id" class="form-label">Kategori</label>
                            <select class="form-control" id="category_id" name="category_id" required>
                                <option value="">Pilih Kategori</option>
                                <?php
                                // Ambil data kategori dari database
                                $query = "SELECT id, name FROM categories";
                                $result = $conn->query($query);
                                
                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        echo "<option value='{$row['id']}'>{$row['name']}</option>";
                                    }
                                } else {
                                    echo "<option value=''>Tidak ada kategori tersedia</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="keywords" class="form-label">Keyword</label>
                            <input type="text" class="form-control" id="keywords" name="keywords" placeholder="Masukkan kata kunci" required>
                        </div>
                        <div class="mb-3">
                            <label for="content" class="form-label">Body</label>
                            <textarea class="form-control" id="content" name="content" rows="5" placeholder="Masukkan isi content artikel" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="summary" class="form-label">Deskripsi/Summary</label>
                            <textarea class="form-control" id="summary" name="summary" rows="3" placeholder="Masukkan deskripsi artikel" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="source_article" class="form-label">Sumber Artikel</label>
                            <input type="text" class="form-control" id="source_article" name="source_article" placeholder="Masukkan sumber artikel">
                        </div>
                        <div class="mb-3">
                            <label for="source_thumbnail" class="form-label">Sumber Foto Thumbnail</label>
                            <input type="text" class="form-control" id="source_thumbnail" name="source_thumbnail" placeholder="Masukkan sumber foto">
                        </div>
                        <div class="mb-3">
                            <label for="thumbnail" class="form-label">Thumbnail</label>
                            <input type="file" class="form-control" id="thumbnail" name="thumbnail" accept="image/*" required>
                            <small class="text-muted">Hanya file JPG, JPEG, PNG, dan GIF. Maksimum ukuran 2MB.</small>
                        </div>
                        <!-- Preview akan ditambahkan dengan JavaScript -->

                        <div class="mb-3">
                            <label for="caption_thumbnail" class="form-label">Caption Thumbnail</label>
                            <input type="text" class="form-control" id="caption_thumbnail" name="caption_thumbnail" placeholder="Masukkan caption thumbnail">
                        </div>
                        <div class="mb-3">
                            <label for="tags" class="form-label">Tag</label>
                            <input type="text" class="form-control" id="tags" name="tags" placeholder="Masukkan minimal 3 tag" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-modern" style="background: linear-gradient(135deg, #6c757d 0%, #495057 100%); color: white; box-shadow: 0 8px 20px rgba(108, 117, 125, 0.3);" data-bs-dismiss="modal">❌ Tutup</button>
                        <button type="submit" class="btn btn-modern" style="background: linear-gradient(135deg, #00ff87 0%, #60efff 100%); color: #0f0f23; font-weight: 700; box-shadow: 0 8px 20px rgba(0, 255, 135, 0.4);">✅ Submit Artikel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Tabel Artikel -->
        <div class="modern-card">
            <div class="card-header-modern">📰 Daftar Artikel Anda</div>
            <div class="card-body p-0">
                <table class="table modern-table">
                    <thead>
                        <tr>
                            <th>Thumbnail</th>
                            <th>Judul</th>
                            <th>Keyword</th>
                            <th>Kategori</th>
                            <th>Deskripsi/Summary</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                <tbody>
                    <?php
                    $query = "SELECT a.*, c.name AS category_name 
                              FROM articles a 
                              JOIN categories c ON a.category_id = c.id 
                              WHERE a.author_id = ? 
                              ORDER BY a.created_at DESC";
                    $stmt = $conn->prepare($query);
                    $stmt->bind_param('i', $_SESSION['user_id']);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    while ($row = $result->fetch_assoc()):
                    ?>
                        <tr>
                            <td>
                                <?php
                                echo '<img src="../uploads/' . htmlspecialchars($row['thumbnail'] ?? 'default.jpg') . '" 
                                        alt="Thumbnail" 
                                        class="thumbnail-modern" 
                                        width="80" height="60" 
                                        style="object-fit: cover;" 
                                        onerror="this.onerror=null;this.src=\'../uploads/default.jpg\';";>';                    
                                ?>
                            </td>
                            <td><?php echo htmlspecialchars($row['title']); ?></td>
                            <td><?php echo htmlspecialchars($row['keywords']); ?></td>
                            <td><?php echo htmlspecialchars($row['category_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['summary']); ?></td>
                            <td>
                                <strong><?php echo ucfirst($row['status']); ?></strong><br>
                                <?php if (!empty($row['editor_comment'])): ?>
                                    <small class="text-muted">Komentar Editor: <?= htmlspecialchars($row['editor_comment']) ?></small><br>
                                    <small class="text-muted">Ditinjau: <?= date('d M Y, H:i', strtotime($row['reviewed_at'])) ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="author_view_article.php?id=<?php echo $row['id']; ?>" class="btn btn-modern btn-info-modern">👁️ Lihat</a>
                                <a href="author_edit_article.php?id=<?php echo $row['id']; ?>" class="btn btn-modern btn-warning-modern">✏️ Edit</a>
                                <a href="author_articles.php?delete=<?php echo $row['id']; ?>" class="btn btn-modern btn-danger-modern" onclick="return confirm('Hapus artikel ini?')">🗑️ Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    <?php if ($result->num_rows === 0): ?>
                        <tr class="no-data-row">
                            <td colspan="7" class="text-center py-5">
                                <div style="color: #999; font-size: 1.2rem;">
                                    📝 Belum ada artikel yang ditambahkan
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const thumbnailInput = document.getElementById("thumbnail");

    if (thumbnailInput) {
        const previewContainer = document.createElement("div");
        previewContainer.id = "previewContainer";
        previewContainer.className = "mt-3";

        const previewImage = document.createElement("img");
        previewImage.id = "previewImage";
        previewImage.style.maxWidth = "200px";
        previewImage.style.height = "auto";
        previewImage.style.border = "1px solid #ddd";
        previewImage.style.display = "none";

        previewContainer.appendChild(previewImage);
        thumbnailInput.parentNode.appendChild(previewContainer);

        thumbnailInput.addEventListener("change", function (event) {
            const file = event.target.files[0];
            if (file && file.type.startsWith("image/")) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    previewImage.src = e.target.result;
                    previewImage.style.display = "block";
                };
                reader.readAsDataURL(file);
            } else {
                previewImage.src = "";
                previewImage.style.display = "none";
            }
        });
    }
});
</script>

<?php
include '../includes/footer.php';
?>
