<?php
session_start();
include '../includes/header.php';
include '../includes/db_connect.php';

// Cek login admin
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Proses hapus kategori
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $category_id = $_GET['delete'];

    $icon_query = $conn->prepare("SELECT icon FROM categories WHERE id = ?");
    $icon_query->bind_param('i', $category_id);
    $icon_query->execute();
    $icon_result = $icon_query->get_result()->fetch_assoc();

    if (!empty($icon_result['icon']) && file_exists('../uploads/' . $icon_result['icon'])) {
        unlink('../uploads/' . $icon_result['icon']);
    }

    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->bind_param("i", $category_id);
    $stmt->execute();

    header("Location: admin_categories.php?success=Kategori berhasil dihapus!");
    exit;
}

// Cek apakah sedang edit
$edit_data = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $edit_data = $stmt->get_result()->fetch_assoc();
}

// Ambil semua kategori
$result = $conn->query("SELECT * FROM categories ORDER BY id DESC");
?>

<style>
@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(30px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes pulse {
    0%, 100% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.05);
    }
}

@keyframes rotateIn {
    from {
        opacity: 0;
        transform: rotate(-200deg) scale(0.8);
    }
    to {
        opacity: 1;
        transform: rotate(0deg) scale(1);
    }
}

.animate-slide-right {
    animation: slideInRight 0.6s ease-out;
}

.animate-pulse-custom {
    animation: pulse 2s infinite;
}

.animate-rotate-in {
    animation: rotateIn 0.8s ease-out;
}

.gradient-orange {
    background: linear-gradient(135deg, #ff6b6b 0%, #ffa726 100%);
}

.card-lift {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.card-lift:hover {
    transform: translateY(-10px) rotateY(5deg);
    box-shadow: 0 25px 50px -12px rgba(255, 107, 107, 0.25);
}
</style>

<div class="min-h-screen bg-gradient-to-br from-orange-50 via-red-50 to-pink-100">
    <!-- Header Section -->
    <div class="gradient-orange text-white py-8 animate-rotate-in">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl font-bold mb-2">🏷️ Category Management</h1>
                <p class="text-orange-100 text-lg">Organize and manage content categories</p>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Success Alert -->
        <?php if (isset($_GET['success'])): ?>
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-r-lg animate-slide-right">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <?= htmlspecialchars($_GET['success']) ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Action Button -->
        <div class="mb-8 animate-slide-right">
            <button class="bg-gradient-to-r from-orange-600 to-red-600 hover:from-orange-700 hover:to-red-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg transform transition hover:scale-105 focus:outline-none focus:ring-4 focus:ring-orange-300 animate-pulse-custom" data-bs-toggle="modal" data-bs-target="#modalKategori">
                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                </svg>
                <?= $edit_data ? 'Edit Category' : 'Add New Category' ?>
            </button>
        </div>

        <!-- Categories Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8">
            <?php while ($row = $result->fetch_assoc()): ?>
            <div class="bg-white rounded-xl shadow-lg overflow-hidden card-lift animate-slide-right">
                <div class="bg-gradient-to-r from-orange-500 to-red-500 p-4 text-center">
                    <?php if ($row['icon']): ?>
                        <img src="../uploads/<?= htmlspecialchars($row['icon']) ?>" class="w-16 h-16 mx-auto rounded-full border-4 border-white shadow-lg" alt="Category Icon">
                    <?php else: ?>
                        <div class="w-16 h-16 mx-auto bg-white rounded-full flex items-center justify-center border-4 border-white shadow-lg">
                            <svg class="w-8 h-8 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                            </svg>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="p-4">
                    <h3 class="text-lg font-semibold text-gray-800 mb-3 text-center"><?= htmlspecialchars($row['name']) ?></h3>
                    <div class="flex justify-center space-x-2">
                        <a href="admin_categories.php?edit=<?= $row['id'] ?>" class="bg-yellow-100 hover:bg-yellow-200 text-yellow-800 px-3 py-1 rounded-lg text-xs font-semibold transition-colors duration-200 inline-flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            Edit
                        </a>
                        <a href="admin_categories.php?delete=<?= $row['id'] ?>" class="bg-red-100 hover:bg-red-200 text-red-800 px-3 py-1 rounded-lg text-xs font-semibold transition-colors duration-200 inline-flex items-center" onclick="return confirm('Are you sure you want to delete this category?')">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            Delete
                        </a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
            
            <?php if ($result->num_rows === 0): ?>
            <div class="col-span-full">
                <div class="bg-white rounded-xl shadow-lg p-12 text-center">
                    <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                    </svg>
                    <p class="text-xl font-medium text-gray-600 mb-2">No categories found</p>
                    <p class="text-gray-500">Start by creating your first category to organize content.</p>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal Form Add/Edit Category -->
<div class="modal fade <?= $edit_data ? 'show' : '' ?>" id="modalKategori" tabindex="-1" aria-labelledby="modalLabel" <?= $edit_data ? 'style="display:block;"' : '' ?> aria-hidden="<?= $edit_data ? 'false' : 'true' ?>">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-2xl">
            <form action="<?= $edit_data ? 'admin_edit_category_process.php' : 'admin_add_category_process.php' ?>" method="POST" enctype="multipart/form-data">
                <div class="modal-header bg-gradient-to-r from-orange-600 to-red-600 text-white border-0">
                    <h5 class="modal-title font-bold" id="modalLabel">
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                        </svg>
                        <?= $edit_data ? 'Edit Category' : 'Add New Category' ?>
                    </h5>
                    <a href="admin_categories.php" class="text-white hover:text-gray-200 text-2xl font-bold">&times;</a>
                </div>
                <div class="modal-body p-6">
                    <input type="hidden" name="id" value="<?= $edit_data['id'] ?? '' ?>">
                    <div class="mb-6">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Category Name</label>
                        <input type="text" name="name" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent text-lg" required value="<?= $edit_data['name'] ?? '' ?>" placeholder="Enter category name">
                    </div>
                    <div class="mb-6">
                        <label for="icon" class="block text-sm font-medium text-gray-700 mb-2">Category Icon</label>
                        <?php if (!empty($edit_data['icon'])): ?>
                            <div class="mb-3">
                                <img src="../uploads/<?= htmlspecialchars($edit_data['icon']) ?>" class="w-16 h-16 rounded-lg border-2 border-gray-200" alt="Current Icon">
                                <p class="text-sm text-gray-500 mt-1">Current icon</p>
                            </div>
                        <?php endif; ?>
                        <input type="file" name="icon" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent" accept="image/*">
                        <p class="text-sm text-gray-500 mt-2">Upload an image file (JPG, PNG, GIF). Leave empty to keep current icon.</p>
                    </div>
                </div>
                <div class="modal-footer border-0 p-6 pt-0">
                    <a href="admin_categories.php" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-3 px-6 rounded-lg mr-3 transition-colors duration-200 inline-block text-center">Cancel</a>
                    <button type="submit" name="<?= $edit_data ? 'edit_category' : 'add_category' ?>" class="bg-gradient-to-r from-orange-600 to-red-600 hover:from-orange-700 hover:to-red-700 text-white font-semibold py-3 px-6 rounded-lg transition-all duration-200 transform hover:scale-105">
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <?= $edit_data ? 'Save Changes' : 'Create Category' ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php if ($edit_data): ?>
<script>
// Auto show modal when editing
var myModal = new bootstrap.Modal(document.getElementById('modalKategori'));
myModal.show();
</script>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>