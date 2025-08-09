<?php
session_start();
include '../includes/header.php';

// Cek apakah pengguna sudah login dan memiliki peran admin
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
?>

<!-- Admin Dashboard with Enhanced UI/UX -->
<div class="min-h-screen bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900">
    <!-- Header Section -->
    <div class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-purple-600/20 to-pink-600/20"></div>
        <div class="relative container mx-auto px-6 py-16">
            <div class="text-center">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full mb-6 animate-pulse">
                    <i class="bi bi-shield-lock text-3xl text-white"></i>
                </div>
                <h1 class="text-5xl font-bold text-white mb-4 animate-fade-in">
                    Admin <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-400">Control Center</span>
                </h1>
                <p class="text-xl text-gray-300 max-w-2xl mx-auto animate-slide-up">Manage your entire news platform with powerful administrative tools</p>
            </div>
        </div>
    </div>

    <!-- Dashboard Cards -->
    <div class="container mx-auto px-6 pb-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 -mt-8">
            <!-- Editors Management Card -->
            <div class="group relative">
                <div class="absolute -inset-0.5 bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl blur opacity-75 group-hover:opacity-100 transition duration-1000 group-hover:duration-200 animate-tilt"></div>
                <div class="relative bg-white rounded-2xl p-8 transform transition duration-500 hover:scale-105">
                    <div class="flex items-center justify-center w-16 h-16 bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl mb-6 mx-auto">
                        <i class="bi bi-people-fill text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3 text-center">Editor Management</h3>
                    <p class="text-gray-600 text-center mb-6">Oversee and manage editorial staff with comprehensive controls</p>
                    <a href="admin_editors.php" class="block w-full bg-gradient-to-r from-blue-500 to-purple-600 text-white text-center py-3 rounded-xl font-semibold hover:shadow-lg transform transition duration-300 hover:-translate-y-1">
                        Manage Editors
                    </a>
                </div>
            </div>

            <!-- Authors Management Card -->
            <div class="group relative">
                <div class="absolute -inset-0.5 bg-gradient-to-r from-green-600 to-teal-600 rounded-2xl blur opacity-75 group-hover:opacity-100 transition duration-1000 group-hover:duration-200 animate-tilt"></div>
                <div class="relative bg-white rounded-2xl p-8 transform transition duration-500 hover:scale-105">
                    <div class="flex items-center justify-center w-16 h-16 bg-gradient-to-r from-green-500 to-teal-600 rounded-xl mb-6 mx-auto">
                        <i class="bi bi-pen-fill text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3 text-center">Author Hub</h3>
                    <p class="text-gray-600 text-center mb-6">Monitor and support your content creators and writers</p>
                    <a href="admin_authors.php" class="block w-full bg-gradient-to-r from-green-500 to-teal-600 text-white text-center py-3 rounded-xl font-semibold hover:shadow-lg transform transition duration-300 hover:-translate-y-1">
                        Manage Authors
                    </a>
                </div>
            </div>

            <!-- Categories Management Card -->
            <div class="group relative">
                <div class="absolute -inset-0.5 bg-gradient-to-r from-yellow-600 to-orange-600 rounded-2xl blur opacity-75 group-hover:opacity-100 transition duration-1000 group-hover:duration-200 animate-tilt"></div>
                <div class="relative bg-white rounded-2xl p-8 transform transition duration-500 hover:scale-105">
                    <div class="flex items-center justify-center w-16 h-16 bg-gradient-to-r from-yellow-500 to-orange-600 rounded-xl mb-6 mx-auto">
                        <i class="bi bi-tags-fill text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3 text-center">Category Studio</h3>
                    <p class="text-gray-600 text-center mb-6">Organize content with smart categorization systems</p>
                    <a href="admin_categories.php" class="block w-full bg-gradient-to-r from-yellow-500 to-orange-600 text-white text-center py-3 rounded-xl font-semibold hover:shadow-lg transform transition duration-300 hover:-translate-y-1">
                        Manage Categories
                    </a>
                </div>
            </div>

            <!-- Articles Management Card -->
            <div class="group relative">
                <div class="absolute -inset-0.5 bg-gradient-to-r from-red-600 to-pink-600 rounded-2xl blur opacity-75 group-hover:opacity-100 transition duration-1000 group-hover:duration-200 animate-tilt"></div>
                <div class="relative bg-white rounded-2xl p-8 transform transition duration-500 hover:scale-105">
                    <div class="flex items-center justify-center w-16 h-16 bg-gradient-to-r from-red-500 to-pink-600 rounded-xl mb-6 mx-auto">
                        <i class="bi bi-newspaper text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3 text-center">Content Central</h3>
                    <p class="text-gray-600 text-center mb-6">Review, publish, and manage all news articles</p>
                    <a href="admin_articles.php" class="block w-full bg-gradient-to-r from-red-500 to-pink-600 text-white text-center py-3 rounded-xl font-semibold hover:shadow-lg transform transition duration-300 hover:-translate-y-1">
                        Manage Articles
                    </a>
                </div>
            </div>
        </div>

        <!-- Quick Stats Section -->
        <div class="mt-16">
            <h2 class="text-3xl font-bold text-white text-center mb-8">Platform Overview</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-300 text-sm">Total Users</p>
                            <p class="text-3xl font-bold text-white">1,247</p>
                        </div>
                        <div class="w-12 h-12 bg-blue-500/20 rounded-full flex items-center justify-center">
                            <i class="bi bi-people text-blue-400 text-xl"></i>
                        </div>
                    </div>
                </div>
                <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-300 text-sm">Published Articles</p>
                            <p class="text-3xl font-bold text-white">856</p>
                        </div>
                        <div class="w-12 h-12 bg-green-500/20 rounded-full flex items-center justify-center">
                            <i class="bi bi-file-text text-green-400 text-xl"></i>
                        </div>
                    </div>
                </div>
                <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-300 text-sm">Active Categories</p>
                            <p class="text-3xl font-bold text-white">24</p>
                        </div>
                        <div class="w-12 h-12 bg-purple-500/20 rounded-full flex items-center justify-center">
                            <i class="bi bi-tags text-purple-400 text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@keyframes tilt {
    0%, 50%, 100% {
        transform: rotate(0deg);
    }
    25% {
        transform: rotate(1deg);
    }
    75% {
        transform: rotate(-1deg);
    }
}
.animate-tilt {
    animation: tilt 10s infinite linear;
}
</style>

<?php
include '../includes/footer.php';
?>