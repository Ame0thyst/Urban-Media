<?php
session_start();
include '../includes/header.php';
include '../includes/db_connect.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'editor') {
    header("Location: ../login.php");
    exit;
}

$editor_id = $_SESSION['user_id'];

// Ambil data editor dari database
$query = $conn->prepare("SELECT * FROM editors WHERE id = ?");
$query->bind_param("i", $editor_id);
$query->execute();
$result = $query->get_result();
$editor = $result->fetch_assoc();

// Handle update profil
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    // Upload avatar jika ada
    if (!empty($_FILES['avatar']['name'])) {
        $avatar = basename($_FILES['avatar']['name']);
        $target_path = "../uploads/" . $avatar;
        move_uploaded_file($_FILES['avatar']['tmp_name'], $target_path);
    } else {
        $avatar = $editor['avatar'];
    }

    $stmt = $conn->prepare("UPDATE editors SET name=?, email=?, phone=?, avatar=? WHERE id=?");
    $stmt->bind_param("ssssi", $name, $email, $phone, $avatar, $editor_id);
    $stmt->execute();

    header("Location: editor_profile.php?success=Profil berhasil diperbarui!");
    exit;
}
?>

<style>
@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeInScale {
    0% {
        opacity: 0;
        transform: scale(0.8) rotate(-5deg);
    }
    50% {
        opacity: 0.8;
        transform: scale(1.05) rotate(2deg);
    }
    100% {
        opacity: 1;
        transform: scale(1) rotate(0deg);
    }
}

@keyframes shimmer {
    0% {
        background-position: -200px 0;
    }
    100% {
        background-position: calc(200px + 100%) 0;
    }
}

@keyframes pulse-ring {
    0% {
        transform: scale(0.33);
    }
    40%, 50% {
        opacity: 1;
    }
    100% {
        opacity: 0;
        transform: scale(1.2);
    }
}

.animate-slide-up {
    animation: slideInUp 0.8s ease-out;
}

.animate-fade-scale {
    animation: fadeInScale 1s ease-out;
}

.shimmer {
    background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
    background-size: 200px 100%;
    animation: shimmer 2s infinite;
}

.gradient-emerald {
    background: linear-gradient(135deg, #10b981 0%, #059669 50%, #047857 100%);
}

.profile-card {
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    backdrop-filter: blur(10px);
}

.profile-card:hover {
    transform: translateY(-8px) rotateX(2deg);
    box-shadow: 0 25px 50px -12px rgba(16, 185, 129, 0.25);
}

.input-field {
    transition: all 0.3s ease;
}

.input-field:focus {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px -5px rgba(16, 185, 129, 0.2);
}

.avatar-container {
    position: relative;
}

.avatar-container::before {
    content: '';
    position: absolute;
    top: -4px;
    left: -4px;
    right: -4px;
    bottom: -4px;
    background: linear-gradient(45deg, #10b981, #059669, #047857, #10b981);
    border-radius: 50%;
    z-index: -1;
    animation: pulse-ring 2s infinite;
}

.file-upload-wrapper {
    position: relative;
    overflow: hidden;
    display: inline-block;
    cursor: pointer;
    transition: all 0.3s ease;
}

.file-upload-wrapper:hover {
    transform: scale(1.05);
}

.file-upload-input {
    position: absolute;
    left: -9999px;
}

.success-alert {
    animation: slideInUp 0.6s ease-out;
}
</style>

<div class="min-h-screen bg-gradient-to-br from-emerald-50 via-green-50 to-teal-100">
    <!-- Header Section -->
    <div class="gradient-emerald text-white py-8 animate-fade-scale">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl font-bold mb-2">👤 Editor Profile</h1>
                <p class="text-emerald-100 text-lg">Manage your personal information and preferences</p>
            </div>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Success Alert -->
        <?php if (isset($_GET['success'])): ?>
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-r-lg success-alert">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <?= htmlspecialchars($_GET['success']) ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Profile Card -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden profile-card animate-slide-up">
            <div class="bg-gradient-to-r from-emerald-500 to-green-600 p-6">
                <div class="flex items-center space-x-4">
                    <div class="avatar-container">
                        <?php if (!empty($editor['avatar'])): ?>
                            <img src="../uploads/<?= htmlspecialchars($editor['avatar']) ?>" class="w-20 h-20 rounded-full border-4 border-white shadow-lg object-cover" alt="Profile Avatar">
                        <?php else: ?>
                            <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png" class="w-20 h-20 rounded-full border-4 border-white shadow-lg object-cover" alt="Default Avatar">
                        <?php endif; ?>
                    </div>
                    <div class="text-white">
                        <h2 class="text-2xl font-bold"><?= htmlspecialchars($editor['name']) ?></h2>
                        <p class="text-emerald-100">Editor Profile</p>
                        <div class="flex items-center mt-2">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            <span class="text-sm"><?= htmlspecialchars($editor['email']) ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Section -->
            <div class="p-8">
                <form method="POST" enctype="multipart/form-data" class="space-y-6">
                    <input type="hidden" name="update_profile" value="1">
                    
                    <!-- Avatar Upload Section -->
                    <div class="text-center">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            Profile Picture
                        </h3>
                        
                        <div class="mb-4">
                            <?php if (!empty($editor['avatar'])): ?>
                                <img src="../uploads/<?= htmlspecialchars($editor['avatar']) ?>" class="w-32 h-32 rounded-full mx-auto border-4 border-emerald-200 shadow-lg object-cover" alt="Current Avatar">
                            <?php else: ?>
                                <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png" class="w-32 h-32 rounded-full mx-auto border-4 border-emerald-200 shadow-lg object-cover" alt="Default Avatar">
                            <?php endif; ?>
                        </div>
                        
                        <div class="file-upload-wrapper bg-gradient-to-r from-emerald-100 to-green-100 hover:from-emerald-200 hover:to-green-200 text-emerald-800 px-6 py-3 rounded-lg font-semibold">
                            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                            </svg>
                            Choose New Picture
                            <input type="file" name="avatar" class="file-upload-input" accept="image/*">
                        </div>
                        <p class="text-sm text-gray-500 mt-2">Upload a new profile picture (JPG, PNG, GIF)</p>
                    </div>

                    <!-- Form Fields Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Name Field -->
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-gray-700 flex items-center">
                                <svg class="w-4 h-4 mr-2 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                Full Name
                            </label>
                            <input type="text" name="name" value="<?= htmlspecialchars($editor['name']) ?>" required 
                                   class="input-field w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent bg-gray-50 focus:bg-white">
                        </div>

                        <!-- Phone Field -->
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-gray-700 flex items-center">
                                <svg class="w-4 h-4 mr-2 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                                Phone Number
                            </label>
                            <input type="text" name="phone" value="<?= htmlspecialchars($editor['phone']) ?>" required 
                                   class="input-field w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent bg-gray-50 focus:bg-white">
                        </div>
                    </div>

                    <!-- Email Field (Full Width) -->
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-gray-700 flex items-center">
                            <svg class="w-4 h-4 mr-2 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            Email Address
                        </label>
                        <input type="email" name="email" value="<?= htmlspecialchars($editor['email']) ?>" required 
                               class="input-field w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent bg-gray-50 focus:bg-white">
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-center pt-6">
                        <button type="submit" class="bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-700 hover:to-green-700 text-white font-bold py-4 px-8 rounded-xl transition-all duration-200 transform hover:scale-105 shadow-lg hover:shadow-xl">
                            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Additional Info Card -->
        <div class="mt-8 bg-white rounded-xl shadow-lg p-6 animate-slide-up" style="animation-delay: 0.2s;">
            <div class="text-center">
                <svg class="w-12 h-12 mx-auto mb-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Profile Tips</h3>
                <p class="text-gray-600 text-sm">Keep your profile information up to date to ensure smooth communication and professional presentation. Your profile picture should be professional and clearly show your face.</p>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Enhanced file upload interaction
document.querySelector('.file-upload-wrapper').addEventListener('click', function() {
    document.querySelector('.file-upload-input').click();
});

document.querySelector('.file-upload-input').addEventListener('change', function(e) {
    if (e.target.files.length > 0) {
        const fileName = e.target.files[0].name;
        const wrapper = document.querySelector('.file-upload-wrapper');
        wrapper.innerHTML = `
            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
            Selected: ${fileName}
        `;
        wrapper.classList.add('bg-green-100', 'text-green-800');
        wrapper.classList.remove('bg-gradient-to-r', 'from-emerald-100', 'to-green-100', 'text-emerald-800');
    }
});
</script>
<?php include '../includes/footer.php'; ?>