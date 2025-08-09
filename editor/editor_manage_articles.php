<?php
session_start();

include '../includes/header.php';
include '../includes/db_connect.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'editor') {
    header("Location: ../login.php");
    exit;
}

$editor_id = $_SESSION['user_id'];

// Proses update status artikel
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_article'])) {
    $article_id = $_POST['article_id'];
    $status = $_POST['status'];
    $now = date('Y-m-d H:i:s');

    $stmt = $conn->prepare("UPDATE articles SET title=?, category_id=?, keywords=?, summary=?, content=?, source_article=?, source_thumbnail=?, caption_thumbnail=?, tags=?, status=?, reviewed_at=?, editor_id=? WHERE id=?");
    $stmt->bind_param(
        'sisssssssssii',
        $_POST['title'],
        $_POST['category_id'],
        $_POST['keywords'],
        $_POST['summary'],
        $_POST['content'],
        $_POST['source_article'],
        $_POST['source_thumbnail'],
        $_POST['caption_thumbnail'],
        $_POST['tags'],
        $status,
        $now,
        $editor_id,
        $article_id
    );
    $stmt->execute();

    if ($status === 'Published') {
        // Tambah kolom published_at di database saat artikel dipublish
        $conn->query("UPDATE articles SET published_at = '$now' WHERE id = $article_id");

        // Tambah jumlah artikel di tabel editors dan authors
        $conn->query("UPDATE editors SET articles_uploaded = articles_uploaded + 1 WHERE id = $editor_id");
        $conn->query("UPDATE authors a JOIN articles ar ON a.id = ar.author_id SET a.articles_published = a.articles_published + 1 WHERE ar.id = $article_id");
    }

    header("Location: editor_manage_articles.php?success=Artikel berhasil diperbarui dan status diubah!");
    exit;
}

// Ambil data artikel
$stmt = $conn->prepare("
    SELECT a.*, c.name AS category_name, au.name AS author_name, ed.name AS editor_name 
    FROM articles a
    JOIN categories c ON a.category_id = c.id
    JOIN authors au ON a.author_id = au.id
    LEFT JOIN editors ed ON a.editor_id = ed.id
    WHERE a.status != 'Published' OR a.editor_id = ?
    ORDER BY a.created_at DESC
");
$stmt->bind_param('i', $editor_id);
$stmt->execute();
$result = $stmt->get_result();
?>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
<style>
    :root {
        --primary-color: #2563eb;
        --secondary-color: #64748b;
        --success-color: #059669;
        --warning-color: #d97706;
        --danger-color: #dc2626;
        --gray-50: #f8fafc;
        --gray-100: #f1f5f9;
        --gray-200: #e2e8f0;
        --gray-300: #cbd5e1;
        --gray-600: #475569;
        --gray-700: #334155;
        --gray-800: #1e293b;
        --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
        --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
        --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
        --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
    }

    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        background-color: var(--gray-50);
        color: var(--gray-800);
        line-height: 1.6;
    }

    .main-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 2rem 1rem;
    }

    .page-header {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--gray-200);
    }

    .page-title {
        font-size: 2rem;
        font-weight: 700;
        color: var(--gray-800);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .page-subtitle {
        color: var(--gray-600);
        font-size: 1rem;
        margin-top: 0.5rem;
        font-weight: 400;
    }

    .alert-modern {
        background: linear-gradient(135deg, var(--success-color), #10b981);
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        border: none;
        box-shadow: var(--shadow-md);
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .table-container {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--gray-200);
    }

    .table-header {
        background: var(--gray-50);
        padding: 1.5rem 2rem;
        border-bottom: 1px solid var(--gray-200);
    }

    .table-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--gray-800);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .modern-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
    }

    .modern-table thead th {
        background: var(--gray-50);
        padding: 1rem 1.5rem;
        text-align: left;
        font-weight: 600;
        color: var(--gray-700);
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 1px solid var(--gray-200);
    }

    .modern-table tbody tr {
        transition: all 0.2s ease;
        border-bottom: 1px solid var(--gray-100);
    }

    .modern-table tbody tr:hover {
        background-color: var(--gray-50);
    }

    .modern-table tbody tr:last-child {
        border-bottom: none;
    }

    .modern-table tbody td {
        padding: 1rem 1.5rem;
        vertical-align: middle;
        color: var(--gray-700);
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 500;
        text-transform: capitalize;
    }

    .status-pending {
        background-color: #fef3c7;
        color: #92400e;
    }

    .status-published {
        background-color: #d1fae5;
        color: #065f46;
    }

    .status-rejected {
        background-color: #fee2e2;
        color: #991b1b;
    }

    .status-revised {
        background-color: #fef3c7;
        color: #92400e;
    }

    .btn-group {
        display: flex;
        gap: 0.5rem;
    }

    .btn-modern {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.5rem 1rem;
        border: none;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s ease;
        cursor: pointer;
        box-shadow: var(--shadow-sm);
    }

    .btn-modern:hover {
        transform: translateY(-1px);
        box-shadow: var(--shadow-md);
    }

    .btn-view {
        background-color: var(--primary-color);
        color: white;
    }

    .btn-view:hover {
        background-color: #1d4ed8;
        color: white;
    }

    .btn-edit {
        background-color: var(--warning-color);
        color: white;
    }

    .btn-edit:hover {
        background-color: #b45309;
        color: white;
    }

    .btn-success {
        background-color: var(--success-color);
        color: white;
    }

    .btn-success:hover {
        background-color: #047857;
    }

    .btn-danger {
        background-color: var(--danger-color);
        color: white;
    }

    .btn-danger:hover {
        background-color: #b91c1c;
    }

    .btn-warning {
        background-color: var(--warning-color);
        color: white;
    }

    .btn-warning:hover {
        background-color: #b45309;
    }

    .btn-secondary {
        background-color: var(--gray-600);
        color: white;
    }

    .btn-secondary:hover {
        background-color: var(--gray-700);
    }

    .no-data {
        text-align: center;
        padding: 3rem 2rem;
        color: var(--gray-600);
    }

    .no-data-icon {
        font-size: 3rem;
        color: var(--gray-300);
        margin-bottom: 1rem;
    }

    .modal-modern .modal-content {
        border: none;
        border-radius: 16px;
        box-shadow: var(--shadow-xl);
        overflow: hidden;
    }

    .modal-modern .modal-header {
        background: linear-gradient(135deg, var(--primary-color), #1d4ed8);
        color: white;
        padding: 1.5rem 2rem;
        border: none;
    }

    .modal-modern .modal-title {
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .modal-modern .modal-body {
        padding: 2rem;
        background: white;
    }

    .modal-modern .modal-footer {
        background: var(--gray-50);
        border-top: 1px solid var(--gray-200);
        padding: 1.5rem 2rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        display: block;
        font-weight: 500;
        color: var(--gray-700);
        margin-bottom: 0.5rem;
        font-size: 0.875rem;
    }

    .form-control, .form-select {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1px solid var(--gray-300);
        border-radius: 8px;
        font-size: 0.875rem;
        transition: all 0.2s ease;
        background: white;
    }

    .form-control:focus, .form-select:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgb(37 99 235 / 0.1);
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .info-card {
        background: var(--gray-50);
        border: 1px solid var(--gray-200);
        border-radius: 12px;
        padding: 1.5rem;
    }

    .info-card-title {
        font-weight: 600;
        color: var(--gray-800);
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .info-item {
        display: flex;
        margin-bottom: 0.75rem;
    }

    .info-item:last-child {
        margin-bottom: 0;
    }

    .info-label {
        font-weight: 500;
        color: var(--gray-600);
        min-width: 100px;
        margin-right: 1rem;
    }

    .info-value {
        color: var(--gray-800);
        flex: 1;
    }

    .thumbnail-preview {
        max-width: 200px;
        height: auto;
        border-radius: 8px;
        border: 1px solid var(--gray-200);
        box-shadow: var(--shadow-sm);
    }

    .content-preview {
        background: white;
        border: 1px solid var(--gray-200);
        border-radius: 8px;
        padding: 1rem;
        max-height: 200px;
        overflow-y: auto;
        font-size: 0.875rem;
        line-height: 1.6;
    }

    .summary-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 1rem;
        font-size: 0.875rem;
        line-height: 1.6;
        color: var(--gray-700);
    }

    .article-content {
        max-height: 300px;
        overflow-y: auto;
    }

    @media (max-width: 768px) {
        .main-container {
            padding: 1rem 0.5rem;
        }
        
        .page-header {
            padding: 1.5rem;
        }
        
        .page-title {
            font-size: 1.5rem;
        }
        
        .modern-table {
            font-size: 0.875rem;
        }
        
        .modern-table thead th,
        .modern-table tbody td {
            padding: 0.75rem 1rem;
        }
        
        .btn-group {
            flex-direction: column;
        }
    }
</style>

<div class="main-container">
    <div class="page-header">
        <h1 class="page-title">
            <i class="bi bi-newspaper"></i> Manage Articles
        </h1>
        <p class="page-subtitle">Review, edit, and manage article submissions</p>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert-modern">
            <i class="bi bi-check-circle-fill"></i> <?= htmlspecialchars($_GET['success']) ?>
        </div>
    <?php endif; ?>

    <div class="table-container">
        <div class="table-header">
            <h2 class="table-title">
                <i class="bi bi-list-ul"></i> Article List
            </h2>
        </div>
        
        <table class="modern-table">
            <thead>
                <tr>
                    <th><i class="bi bi-file-text"></i> Title</th>
                    <th><i class="bi bi-person"></i> Author</th>
                    <th><i class="bi bi-tag"></i> Category</th>
                    <th><i class="bi bi-flag"></i> Status</th>
                    <th><i class="bi bi-clock"></i> Submitted</th>
                    <th><i class="bi bi-gear"></i> Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <div style="font-weight: 500; color: var(--gray-800);">
                                <?= htmlspecialchars($row['title']) ?>
                            </div>
                        </td>
                        <td><?= htmlspecialchars($row['author_name']) ?></td>
                        <td><?= htmlspecialchars($row['category_name']) ?></td>
                        <td>
                            <span class="status-badge status-<?= strtolower($row['status']) ?>">
                                <?= htmlspecialchars($row['status']) ?>
                            </span>
                        </td>
                        <td>
                            <div style="font-size: 0.875rem; color: var(--gray-600);">
                                <?= date('M j, Y', strtotime($row['created_at'])) ?>
                            </div>
                        </td>
                        <td>
                            <div class="btn-group">
                                <button class="btn-modern btn-view" data-bs-toggle="modal" data-bs-target="#modalView<?= $row['id'] ?>">
                                    <i class="bi bi-eye"></i> View
                                </button>
                                <button class="btn-modern btn-edit" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row['id'] ?>">
                                    <i class="bi bi-pencil"></i> Edit
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
                <?php if ($result->num_rows === 0): ?>
                    <tr>
                        <td colspan="6" class="no-data">
                            <div class="no-data-icon">
                                <i class="bi bi-inbox"></i>
                            </div>
                            <div>No articles found</div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php $result->data_seek(0);
    while ($row = $result->fetch_assoc()): ?>
        <!-- Modal View -->
        <div class="modal fade modal-modern" id="modalView<?= $row['id'] ?>" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="bi bi-eye"></i> View Article: <?= htmlspecialchars($row['title']) ?>
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="info-grid">
                            <div class="info-card">
                                <h6 class="info-card-title"><i class="bi bi-info-circle"></i> Article Details</h6>
                                <div class="info-item">
                                    <span class="info-label">Author:</span>
                                    <span class="info-value"><?= htmlspecialchars($row['author_name']) ?></span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Category:</span>
                                    <span class="info-value"><?= htmlspecialchars($row['category_name']) ?></span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Keywords:</span>
                                    <span class="info-value"><?= htmlspecialchars($row['keywords']) ?></span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Tags:</span>
                                    <span class="info-value"><?= htmlspecialchars($row['tags']) ?></span>
                                </div>
                                <?php if ($row['status'] === 'Published'): ?>
                                    <div class="info-item">
                                        <span class="info-label">Published by:</span>
                                        <span class="info-value"><?= htmlspecialchars($row['editor_name']) ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="info-card">
                                <h6 class="info-card-title"><i class="bi bi-image"></i> Media</h6>
                                <div class="info-item">
                                    <span class="info-label">Thumbnail:</span>
                                </div>
                                <div style="margin-bottom: 1rem;">
                                    <img src="../uploads/<?= $row['thumbnail'] ?>" class="thumbnail-preview" alt="Thumbnail">
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Caption:</span>
                                    <span class="info-value"><?= htmlspecialchars($row['caption_thumbnail']) ?></span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Source:</span>
                                    <span class="info-value"><?= htmlspecialchars($row['source_thumbnail']) ?></span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="info-card">
                            <h6 class="info-card-title"><i class="bi bi-file-text"></i> Content</h6>
                            <div class="info-item">
                                <span class="info-label">Summary:</span>
                            </div>
                            <div class="content-preview summary-box">
                                <?= nl2br(htmlspecialchars($row['summary'])) ?>
                            </div>
                            
                            <div class="info-item" style="margin-top: 1rem;">
                                <span class="info-label">Article Content:</span>
                            </div>
                            <div class="content-preview article-content">
                                <?= nl2br(htmlspecialchars($row['content'])) ?>
                            </div>
                            
                            <div class="info-item" style="margin-top: 1rem;">
                                <span class="info-label">Source:</span>
                                <span class="info-value"><?= htmlspecialchars($row['source_article']) ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn-modern btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Edit Article -->
        <div class="modal fade modal-modern" id="modalEdit<?= $row['id'] ?>" tabindex="-1" aria-labelledby="modalEditLabel<?= $row['id'] ?>" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <form method="POST" class="modal-content">
                    <input type="hidden" name="article_id" value="<?= $row['id'] ?>">
                    <input type="hidden" name="update_article" value="1">
                    <input type="hidden" id="statusField<?= $row['id'] ?>" name="status">

                    <div class="modal-header">
                        <h5 class="modal-title" id="modalEditLabel<?= $row['id'] ?>">
                            <i class="bi bi-pencil"></i> Edit Article
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label"><i class="bi bi-file-text"></i> Title</label>
                            <input type="text" class="form-control" name="title" value="<?= htmlspecialchars($row['title']) ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label"><i class="bi bi-folder"></i> Category</label>
                            <select name="category_id" class="form-select" required>
                                <?php
                                $catResult = $conn->query("SELECT * FROM categories");
                                while ($cat = $catResult->fetch_assoc()):
                                ?>
                                    <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $row['category_id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($cat['name']) ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label"><i class="bi bi-image"></i> Thumbnail Caption</label>
                            <input type="text" class="form-control" name="caption_thumbnail" value="<?= htmlspecialchars($row['caption_thumbnail']) ?>">
                        </div>

                        <div class="form-group">
                            <label class="form-label"><i class="bi bi-link-45deg"></i> Thumbnail Source</label>
                            <input type="text" class="form-control" name="source_thumbnail" value="<?= htmlspecialchars($row['source_thumbnail']) ?>">
                        </div>

                        <div class="form-group">
                            <label class="form-label"><i class="bi bi-file-text"></i> Summary</label>
                            <textarea class="form-control" name="summary" rows="3"><?= htmlspecialchars($row['summary']) ?></textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label"><i class="bi bi-search"></i> Keywords</label>
                            <input type="text" class="form-control" name="keywords" value="<?= htmlspecialchars($row['keywords']) ?>">
                        </div>

                        <div class="form-group">
                            <label class="form-label"><i class="bi bi-journal-text"></i> Article Content</label>
                            <textarea class="form-control" name="content" rows="6"><?= htmlspecialchars($row['content']) ?></textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label"><i class="bi bi-newspaper"></i> Article Source</label>
                            <input type="text" class="form-control" name="source_article" value="<?= htmlspecialchars($row['source_article']) ?>">
                        </div>

                        <div class="form-group">
                            <label class="form-label"><i class="bi bi-tags"></i> Tags</label>
                            <input type="text" class="form-control" name="tags" value="<?= htmlspecialchars($row['tags']) ?>">
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" onclick="document.getElementById('statusField<?= $row['id'] ?>').value='Published'" class="btn-modern btn-success">
                            <i class="bi bi-check-circle"></i> Publish
                        </button>
                        <button type="submit" onclick="document.getElementById('statusField<?= $row['id'] ?>').value='Rejected'" class="btn-modern btn-danger">
                            <i class="bi bi-x-circle"></i> Reject
                        </button>
                        <button type="submit" onclick="document.getElementById('statusField<?= $row['id'] ?>').value='Revised'" class="btn-modern btn-warning">
                            <i class="bi bi-arrow-clockwise"></i> Revise
                        </button>
                        <button type="button" class="btn-modern btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-lg"></i> Close
                        </button>
                    </div>
                </form>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.tailwindcss.com"></script>
<?php include '../includes/footer.php'; ?>