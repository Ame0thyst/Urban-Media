<?php
include 'includes/header.php';
?>

<div class="relative overflow-hidden bg-gradient-to-r from-primary to-secondary text-white py-20 animate-fade-in">
    <div class="absolute inset-0 bg-black opacity-50"></div>
    <div class="container mx-auto px-6 relative z-10">
        <div class="text-center">
            <h1 class="text-5xl md:text-6xl font-bold mb-8 animate-slide-up">Welcome to Urban Media Redaksi</h1>
            <p class="text-xl md:text-2xl mb-12 animate-slide-up delay-200">A robust platform for managing news articles with ease and efficiency.</p>
            <?php if (!isset($_SESSION['user_role'])): ?>
                <a href="login.php" class="inline-block px-8 py-4 bg-white text-primary font-semibold rounded-full hover:bg-opacity-90 transform hover:scale-105 transition duration-300 animate-slide-up delay-300">Get Started</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="absolute bottom-0 left-0 right-0">
        <svg class="w-full h-24 text-gray-100 fill-current" viewBox="0 0 1400 54" preserveAspectRatio="none">
            <path d="M0 22L1400 0V54H0V22Z"></path>
        </svg>
    </div>
</div>

<div class="container mx-auto px-6 py-16">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden transform hover:scale-105 transition duration-300 animate-slide-up delay-100">
            <div class="h-48 bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center p-6">
                <i class="bi bi-shield-lock text-6xl text-white"></i>
            </div>
            <div class="p-6">
                <h5 class="text-xl font-bold mb-3 text-gray-800">Admin Panel</h5>
                <p class="text-gray-600 mb-4">Manage editors, authors, categories, and articles from a centralized dashboard.</p>
                <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                    <a href="admin/admin_dashboard.php" class="inline-block px-6 py-3 bg-primary text-white rounded-lg hover:bg-opacity-90 transition duration-300">Go to Dashboard</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg overflow-hidden transform hover:scale-105 transition duration-300 animate-slide-up delay-200">
            <div class="h-48 bg-gradient-to-br from-green-500 to-teal-600 flex items-center justify-center p-6">
                <i class="bi bi-pencil-square text-6xl text-white"></i>
            </div>
            <div class="p-6">
                <h5 class="text-xl font-bold mb-3 text-gray-800">Editor Tools</h5>
                <p class="text-gray-600 mb-4">Edit, review, and manage articles for publication efficiently.</p>
                <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'editor'): ?>
                    <a href="editor/editor_dashboard.php" class="inline-block px-6 py-3 bg-primary text-white rounded-lg hover:bg-opacity-90 transition duration-300">Access Tools</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg overflow-hidden transform hover:scale-105 transition duration-300 animate-slide-up delay-300">
            <div class="h-48 bg-gradient-to-br from-yellow-500 to-red-600 flex items-center justify-center p-6">
                <i class="bi bi-journal-text text-6xl text-white"></i>
            </div>
            <div class="p-6">
                <h5 class="text-xl font-bold mb-3 text-gray-800">Author Portal</h5>
                <p class="text-gray-600 mb-4">Create and submit news articles directly for editorial review.</p>
                <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'author'): ?>
                    <a href="author/author_articles.php" class="inline-block px-6 py-3 bg-primary text-white rounded-lg hover:bg-opacity-90 transition duration-300">Open Portal</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
include 'includes/footer.php';
?>
