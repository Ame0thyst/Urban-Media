<?php
session_start();
include '../includes/header.php';
include '../includes/db_connect.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'author') {
    header("Location: ../login.php");
    exit;
}

$author_id = $_SESSION['user_id'];
$success_msg = $error_msg = "";

// Proses update profil
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    // Upload foto jika ada
    if (!empty($_FILES['avatar']['name'])) {
        $avatar_name = time() . '_' . $_FILES['avatar']['name'];
        $avatar_tmp = $_FILES['avatar']['tmp_name'];
        move_uploaded_file($avatar_tmp, '../uploads/' . $avatar_name);

        $stmt = $conn->prepare("UPDATE authors SET name=?, email=?, phone=?, avatar=? WHERE id=?");
        $stmt->bind_param("ssssi", $name, $email, $phone, $avatar_name, $author_id);
    } else {
        $stmt = $conn->prepare("UPDATE authors SET name=?, email=?, phone=? WHERE id=?");
        $stmt->bind_param("sssi", $name, $email, $phone, $author_id);
    }

    if ($stmt->execute()) {
        $success_msg = "Profil berhasil diperbarui.";
    } else {
        $error_msg = "Terjadi kesalahan saat memperbarui profil.";
    }
}

// Ambil data author
$stmt = $conn->prepare("SELECT * FROM authors WHERE id=?");
$stmt->bind_param("i", $author_id);
$stmt->execute();
$author = $stmt->get_result()->fetch_assoc();
?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
    
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
        min-height: 100vh;
    }
    
    .main-container {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        backdrop-filter: blur(10px);
        animation: slideInUp 0.8s ease-out;
        margin: 20px;
        padding: 40px;
        max-width: 600px;
        margin: 20px auto;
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
        background: linear-gradient(45deg, #a8edea, #fed6e3);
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
    
    .success-alert {
        background: linear-gradient(45deg, #56ab2f, #a8e6cf);
        border: none;
        border-radius: 15px;
        color: white;
        font-weight: 500;
        animation: bounceIn 0.6s ease-out;
        box-shadow: 0 8px 25px rgba(86, 171, 47, 0.3);
    }
    
    .error-alert {
        background: linear-gradient(45deg, #ff416c, #ff4b2b);
        border: none;
        border-radius: 15px;
        color: white;
        font-weight: 500;
        animation: bounceIn 0.6s ease-out;
        box-shadow: 0 8px 25px rgba(255, 65, 108, 0.3);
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
    
    .profile-image-container {
        text-align: center;
        margin-bottom: 2rem;
        animation: zoomIn 1s ease-out;
    }
    
    @keyframes zoomIn {
        from {
            opacity: 0;
            transform: scale(0.5);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }
    
    .profile-image {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        border: 5px solid;
        border-image: linear-gradient(45deg, #a8edea, #fed6e3) 1;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
        object-fit: cover;
    }
    
    .profile-image:hover {
        transform: scale(1.1) rotate(5deg);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
    }
    
    .form-group {
        margin-bottom: 1.5rem;
        animation: slideInLeft 0.8s ease-out;
        animation-fill-mode: both;
    }
    
    .form-group:nth-child(1) { animation-delay: 0.1s; }
    .form-group:nth-child(2) { animation-delay: 0.2s; }
    .form-group:nth-child(3) { animation-delay: 0.3s; }
    .form-group:nth-child(4) { animation-delay: 0.4s; }
    .form-group:nth-child(5) { animation-delay: 0.5s; }
    
    @keyframes slideInLeft {
        from {
            opacity: 0;
            transform: translateX(-50px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    .form-label {
        font-weight: 600;
        color: #333;
        margin-bottom: 0.5rem;
        display: block;
    }
    
    .form-control {
        border: 2px solid #e0e0e0;
        border-radius: 15px;
        padding: 12px 20px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.9);
    }
    
    .form-control:focus {
        border-color: #a8edea;
        box-shadow: 0 0 20px rgba(168, 237, 234, 0.3);
        background: white;
        transform: translateY(-2px);
    }
    
    .btn-modern {
        background: linear-gradient(45deg, #a8edea, #fed6e3);
        border: none;
        border-radius: 25px;
        padding: 12px 30px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #333;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        width: 100%;
        margin-top: 1rem;
    }
    
    .btn-modern::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
        transition: left 0.5s;
    }
    
    .btn-modern:hover::before {
        left: 100%;
    }
    
    .btn-modern:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        color: #333;
    }
</style>

<div class="container-fluid mt-3">
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <div class="main-container">
        <h3 class="page-title">Ubah Profil</h3>

        <?php if ($success_msg): ?>
            <div class="alert success-alert"><?= $success_msg ?></div>
        <?php elseif ($error_msg): ?>
            <div class="alert error-alert"><?= $error_msg ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="profile-image-container">
                <label class="form-label">Foto Profil</label><br>
                <?php if (!empty($author['avatar'])): ?>
                    <img src="../uploads/<?= $author['avatar'] ?>" class="profile-image">
                <?php else: ?>
                    <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png" class="profile-image">
                <?php endif; ?>
                <input type="file" name="avatar" class="form-control mt-3" accept="image/*">
            </div>

            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($author['name']) ?>" required placeholder="Masukkan nama lengkap">
            </div>

            <div class="form-group">
                <label class="form-label">Alamat Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($author['email']) ?>" required placeholder="Masukkan alamat email">
            </div>

            <div class="form-group">
                <label class="form-label">Nomor Telepon</label>
                <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($author['phone']) ?>" required placeholder="Masukkan nomor telepon">
            </div>

            <button type="submit" class="btn btn-modern">Simpan Perubahan</button>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php include '../includes/footer.php'; ?>