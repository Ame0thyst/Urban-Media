<?php
include '../includes/header.php';
include '../includes/db_connect.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: author_articles.php");
    exit;
}

$article_id = $_GET['id'];
$query = "SELECT * FROM articles WHERE id = ? AND author_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('ii', $article_id, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<div class='alert alert-danger'>Artikel tidak ditemukan atau Anda tidak memiliki akses.</div>";
    exit;
}

$article = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $category_id = $_POST['category_id'];
    $keywords = $_POST['keywords'];
    $content = $_POST['content'];
    $summary = $_POST['summary'];
    $source_article = $_POST['source_article'];
    $source_thumbnail = $_POST['source_thumbnail'];
    $caption_thumbnail = $_POST['caption_thumbnail'];
    $tags = $_POST['tags'];

    $thumbnail = $article['thumbnail']; // default: tetap gunakan thumbnail lama

    if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === 0) {
        $upload_dir = realpath(__DIR__ . '/../uploads/') . '/';
        $file_name = basename($_FILES['thumbnail']['name']);
        $file_tmp = $_FILES['thumbnail']['tmp_name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($file_ext, $allowed_extensions)) {
            echo "<div class='alert alert-danger'>Format file tidak didukung.</div>";
            exit;
        }

        if ($_FILES['thumbnail']['size'] > 2 * 1024 * 1024) {
            echo "<div class='alert alert-danger'>Ukuran file maksimal 2MB.</div>";
            exit;
        }

        // Hapus file thumbnail lama jika ada
        if (!empty($article['thumbnail'])) {
            $old_path = $upload_dir . basename($article['thumbnail']);
            if (file_exists($old_path)) {
                unlink($old_path);
            }
        }

        $new_file_name = uniqid() . '.' . $file_ext;
        $thumbnail_path = $upload_dir . $new_file_name;

        if (move_uploaded_file($file_tmp, $thumbnail_path)) {
            $thumbnail = $new_file_name; // hanya simpan nama file-nya
        } else {
            echo "<div class='alert alert-danger'>Gagal mengunggah thumbnail baru.</div>";
            exit;
        }
    }

    $update_query = "UPDATE articles 
                     SET title = ?, category_id = ?, keywords = ?, content = ?, caption_thumbnail = ?, summary = ?, source_article = ?, source_thumbnail = ?, thumbnail = ?, tags = ? 
                     WHERE id = ? AND author_id = ?";
    $update_stmt = $conn->prepare($update_query);
    $update_stmt->bind_param(
        'sissssssssii',
        $title,
        $category_id,
        $keywords,
        $content,
        $caption_thumbnail,
        $summary,
        $source_article,
        $source_thumbnail,
        $thumbnail,
        $tags,
        $article_id,
        $_SESSION['user_id']
    );

    if ($update_stmt->execute()) {
        header("Location: author_articles.php?success=Artikel berhasil diperbarui!");
        exit;
    } else {
        echo "<div class='alert alert-danger'>Gagal memperbarui artikel.</div>";
    }
}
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
    
    .modern-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        animation: fadeIn 1.2s ease-out;
        margin-top: 2rem;
    }
    
    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }
    
    .card-header-modern {
        background: linear-gradient(45deg, #667eea, #764ba2);
        color: white;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        padding: 25px 30px;
        font-size: 1.3rem;
    }
    
    .form-group-modern {
        margin-bottom: 1.5rem;
        animation: slideInLeft 0.6s ease-out;
    }
    
    @keyframes slideInLeft {
        from {
            opacity: 0;
            transform: translateX(-30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    .form-label-modern {
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
        display: block;
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .form-control-modern {
        border: 2px solid #e9ecef;
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: #f8f9fa;
    }
    
    .form-control-modern:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        background: white;
        transform: translateY(-2px);
    }
    
    .form-control-modern:hover {
        border-color: #764ba2;
        background: white;
    }
    
    .thumbnail-container {
        background: linear-gradient(45deg, #f093fb, #f5576c);
        border-radius: 15px;
        padding: 20px;
        margin: 15px 0;
        color: white;
        animation: bounceIn 0.8s ease-out;
    }
    
    @keyframes bounceIn {
        0% {
            opacity: 0;
            transform: scale(0.3);
        }
        50% {
            opacity: 1;
            transform: scale(1.05);
        }
        70% {
            transform: scale(0.9);
        }
        100% {
            opacity: 1;
            transform: scale(1);
        }
    }
    
    .thumbnail-preview {
        border-radius: 12px;
        transition: all 0.3s ease;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }
    
    .thumbnail-preview:hover {
        transform: scale(1.05);
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.2);
    }
    
    .btn-save-modern {
        background: linear-gradient(45deg, #28a745, #20c997);
        border: none;
        border-radius: 25px;
        padding: 15px 40px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: white;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        font-size: 1.1rem;
        margin-top: 2rem;
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0% {
            box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.7);
        }
        70% {
            box-shadow: 0 0 0 10px rgba(40, 167, 69, 0);
        }
        100% {
            box-shadow: 0 0 0 0 rgba(40, 167, 69, 0);
        }
    }
    
    .btn-save-modern::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.5s;
    }
    
    .btn-save-modern:hover::before {
        left: 100%;
    }
    
    .btn-save-modern:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        color: white;
    }
    
    .file-input-modern {
        position: relative;
        overflow: hidden;
        display: inline-block;
        cursor: pointer;
        background: linear-gradient(45deg, #36d1dc, #5b86e5);
        color: white;
        padding: 10px 20px;
        border-radius: 12px;
        transition: all 0.3s ease;
        font-weight: 500;
    }
    
    .file-input-modern:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }
    
    .file-input-modern input[type=file] {
        position: absolute;
        left: -9999px;
    }
</style>

<div class="container-fluid mt-3">
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <div class="main-container">
        <h1 class="page-title">✏️ Edit Artikel</h1>
        <div class="modern-card">
            <div class="card-header-modern">
                📝 Form Edit Artikel
            </div>
            <div class="card-body p-4">
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group-modern">
                        <label for="title" class="form-label-modern">📰 Judul Artikel</label>
                        <input type="text" class="form-control form-control-modern" id="title" name="title" value="<?php echo htmlspecialchars($article['title']); ?>" placeholder="Masukkan judul artikel yang menarik" required>
                    </div>

                    <div class="form-group-modern">
                        <label for="category_id" class="form-label-modern">📂 Kategori</label>
                        <select class="form-control form-control-modern" id="category_id" name="category_id" required>
                            <option value="">Pilih Kategori</option>
                            <?php
                            $query = "SELECT id, name FROM categories";
                            $result = $conn->query($query);
                            while ($row = $result->fetch_assoc()) {
                                $selected = ($article['category_id'] == $row['id']) ? 'selected' : '';
                                echo "<option value='{$row['id']}' $selected>{$row['name']}</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group-modern">
                        <label for="keywords" class="form-label-modern">🔍 Kata Kunci</label>
                        <input type="text" class="form-control form-control-modern" id="keywords" name="keywords" value="<?php echo htmlspecialchars($article['keywords']); ?>" placeholder="Masukkan kata kunci artikel" required>
                    </div>

                    <div class="form-group-modern">
                        <label for="content" class="form-label-modern">📝 Konten Artikel</label>
                        <textarea class="form-control form-control-modern" id="content" name="content" rows="6" placeholder="Tulis konten artikel di sini..." required><?php echo htmlspecialchars($article['content']); ?></textarea>
                    </div>

                    <div class="form-group-modern">
                        <label for="summary" class="form-label-modern">📋 Ringkasan/Summary</label>
                        <textarea class="form-control form-control-modern" id="summary" name="summary" rows="4" placeholder="Tulis ringkasan artikel..." required><?php echo htmlspecialchars($article['summary']); ?></textarea>
                    </div>

                    <div class="form-group-modern">
                        <label for="source_article" class="form-label-modern">🔗 Sumber Artikel</label>
                        <input type="text" class="form-control form-control-modern" id="source_article" name="source_article" value="<?php echo htmlspecialchars($article['source_article']); ?>" placeholder="URL atau sumber referensi artikel">
                    </div>

                    <div class="form-group-modern">
                        <label for="source_thumbnail" class="form-label-modern">📷 Sumber Foto Thumbnail</label>
                        <input type="text" class="form-control form-control-modern" id="source_thumbnail" name="source_thumbnail" value="<?php echo htmlspecialchars($article['source_thumbnail']); ?>" placeholder="URL sumber foto thumbnail">
                    </div>

                    <div class="form-group-modern">
                        <label for="thumbnail" class="form-label-modern">🖼️ Thumbnail Artikel</label>
                        <div class="thumbnail-container">
                            <?php
                            $thumbnail_file = htmlspecialchars($article['thumbnail'] ?? 'default.jpg');
                            ?>
                            <div class="mb-3">
                                <p class="mb-2" style="font-weight: 600;">📸 Thumbnail Saat Ini:</p>
                                <img src="../uploads/<?php echo $thumbnail_file; ?>" 
                                     alt="Thumbnail" 
                                     class="thumbnail-preview"
                                     style="max-width: 200px; height: auto;" 
                                     onerror="this.onerror=null;this.src='../uploads/default.jpg';">
                            </div>
                            <div class="file-input-modern">
                                📁 Pilih File Baru
                                <input type="file" class="form-control" id="thumbnail" name="thumbnail" accept="image/*">
                            </div>
                            <div id="previewContainer" class="mt-3">
                                <img id="previewImage" class="thumbnail-preview" style="max-width: 200px; height: auto; display: none;">
                            </div>
                            <small style="display: block; margin-top: 10px; opacity: 0.9;">💡 Format: JPG, JPEG, PNG, GIF | Maksimal: 2MB</small>
                        </div>
                    </div>

                    <div class="form-group-modern">
                        <label for="caption_thumbnail" class="form-label-modern">💬 Caption Thumbnail</label>
                        <input type="text" class="form-control form-control-modern" id="caption_thumbnail" name="caption_thumbnail" value="<?php echo htmlspecialchars($article['caption_thumbnail']); ?>" placeholder="Masukkan caption untuk thumbnail">
                    </div>

                    <div class="form-group-modern">
                        <label for="tags" class="form-label-modern">🏷️ Tag Artikel</label>
                        <input type="text" class="form-control form-control-modern" id="tags" name="tags" value="<?php echo htmlspecialchars($article['tags']); ?>" placeholder="Masukkan tag artikel (minimal 3 tag)" required>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-save-modern">💾 Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const thumbnailInput = document.getElementById("thumbnail");
    const previewImage = document.getElementById("previewImage");
    const fileInputModern = document.querySelector(".file-input-modern");

    // Modern file input click handler
    if (fileInputModern && thumbnailInput) {
        fileInputModern.addEventListener("click", function() {
            thumbnailInput.click();
        });
    }

    // Preview functionality
    if (thumbnailInput && previewImage) {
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

    // Add staggered animation to form groups
    const formGroups = document.querySelectorAll('.form-group-modern');
    formGroups.forEach((group, index) => {
        group.style.animationDelay = `${index * 0.1}s`;
    });
});
</script>

<?php include '../includes/footer.php'; ?>
