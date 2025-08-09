<?php
session_start();
include '../includes/header.php';

// Cek apakah pengguna sudah login dan memiliki peran author
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'author') {
    header("Location: ../login.php");
    exit;
}
?>

<main class="flex-fill">
<!-- Author Dashboard with Creative Writing Theme -->
<div class="min-h-screen bg-gradient-to-br from-emerald-50 via-teal-50 to-cyan-50">
    <!-- Floating Elements Background -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-20 left-10 w-32 h-32 bg-emerald-200/30 rounded-full blur-xl animate-float"></div>
        <div class="absolute top-40 right-20 w-24 h-24 bg-teal-200/30 rounded-full blur-xl animate-float-delayed"></div>
        <div class="absolute bottom-20 left-1/4 w-40 h-40 bg-cyan-200/30 rounded-full blur-xl animate-float"></div>
    </div>

    <!-- Header Section -->
    <div class="relative">
        <div class="container mx-auto px-6 py-16">
            <div class="text-center">
                <div class="inline-flex items-center justify-center w-24 h-24 bg-gradient-to-r from-emerald-500 to-teal-600 rounded-full mb-8 shadow-2xl animate-bounce">
                    <i class="bi bi-feather text-4xl text-white"></i>
                </div>
                <h1 class="text-6xl font-bold text-gray-800 mb-6">
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-teal-600">Author</span>
                    <span class="text-gray-700"> Studio</span>
                </h1>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                    Welcome to your creative sanctuary. Craft compelling stories, manage your articles, and bring your ideas to life.
                </p>
            </div>
        </div>
    </div>

    <!-- Dashboard Cards -->
    <div class="container mx-auto px-6 pb-16">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 max-w-6xl mx-auto">
            <!-- Profile Management Card -->
            <div class="group relative">
                <div class="absolute -inset-1 bg-gradient-to-r from-emerald-400 to-teal-500 rounded-3xl blur-lg opacity-25 group-hover:opacity-75 transition duration-1000"></div>
                <div class="relative bg-white rounded-3xl p-10 shadow-2xl transform transition duration-500 hover:scale-105 border border-emerald-100">
                    <div class="flex items-center mb-8">
                        <div class="w-20 h-20 bg-gradient-to-r from-emerald-500 to-teal-600 rounded-2xl flex items-center justify-center mr-6 shadow-lg">
                            <i class="bi bi-person-circle text-3xl text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-gray-800 mb-2">Author Profile</h3>
                            <p class="text-gray-500">Manage your identity</p>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-8 leading-relaxed">
                        Customize your author profile, update your bio, and showcase your expertise to readers and editors.
                    </p>
                    <div class="space-y-4 mb-8">
                        <div class="flex items-center text-sm text-gray-500">
                            <i class="bi bi-check-circle-fill text-emerald-500 mr-3"></i>
                            <span>Personal Information</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-500">
                            <i class="bi bi-check-circle-fill text-emerald-500 mr-3"></i>
                            <span>Professional Bio</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-500">
                            <i class="bi bi-check-circle-fill text-emerald-500 mr-3"></i>
                            <span>Contact Details</span>
                        </div>
                    </div>
                    <a href="author_profile.php" class="block w-full bg-gradient-to-r from-emerald-500 to-teal-600 text-white text-center py-4 rounded-2xl font-semibold text-lg hover:shadow-xl transform transition duration-300 hover:-translate-y-2">
                        <i class="bi bi-person-gear mr-2"></i>
                        Manage Profile
                    </a>
                </div>
            </div>

            <!-- Articles Management Card -->
            <div class="group relative">
                <div class="absolute -inset-1 bg-gradient-to-r from-teal-400 to-cyan-500 rounded-3xl blur-lg opacity-25 group-hover:opacity-75 transition duration-1000"></div>
                <div class="relative bg-white rounded-3xl p-10 shadow-2xl transform transition duration-500 hover:scale-105 border border-teal-100">
                    <div class="flex items-center mb-8">
                        <div class="w-20 h-20 bg-gradient-to-r from-teal-500 to-cyan-600 rounded-2xl flex items-center justify-center mr-6 shadow-lg">
                            <i class="bi bi-journal-text text-3xl text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-gray-800 mb-2">Article Portfolio</h3>
                            <p class="text-gray-500">Your creative works</p>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-8 leading-relaxed">
                        Access your complete article collection, track submission status, and monitor your publishing journey.
                    </p>
                    <div class="space-y-4 mb-8">
                        <div class="flex items-center text-sm text-gray-500">
                            <i class="bi bi-check-circle-fill text-teal-500 mr-3"></i>
                            <span>Draft Articles</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-500">
                            <i class="bi bi-check-circle-fill text-teal-500 mr-3"></i>
                            <span>Submitted Works</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-500">
                            <i class="bi bi-check-circle-fill text-teal-500 mr-3"></i>
                            <span>Published Stories</span>
                        </div>
                    </div>
                    <a href="author_articles.php" class="block w-full bg-gradient-to-r from-teal-500 to-cyan-600 text-white text-center py-4 rounded-2xl font-semibold text-lg hover:shadow-xl transform transition duration-300 hover:-translate-y-2">
                        <i class="bi bi-collection mr-2"></i>
                        View Articles
                    </a>
                </div>
            </div>
        </div>

        <!-- Quick Actions Section -->
        <div class="mt-20">
            <h2 class="text-3xl font-bold text-gray-800 text-center mb-12">Quick Actions</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-4xl mx-auto">
                <div class="bg-white/70 backdrop-blur-sm rounded-2xl p-6 border border-emerald-200 hover:shadow-lg transition duration-300">
                    <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center mb-4">
                        <i class="bi bi-plus-circle text-emerald-600 text-xl"></i>
                    </div>
                    <h3 class="font-semibold text-gray-800 mb-2">New Article</h3>
                    <p class="text-gray-600 text-sm">Start writing your next masterpiece</p>
                </div>
                <div class="bg-white/70 backdrop-blur-sm rounded-2xl p-6 border border-teal-200 hover:shadow-lg transition duration-300">
                    <div class="w-12 h-12 bg-teal-100 rounded-xl flex items-center justify-center mb-4">
                        <i class="bi bi-clock-history text-teal-600 text-xl"></i>
                    </div>
                    <h3 class="font-semibold text-gray-800 mb-2">Recent Drafts</h3>
                    <p class="text-gray-600 text-sm">Continue your work in progress</p>
                </div>
                <div class="bg-white/70 backdrop-blur-sm rounded-2xl p-6 border border-cyan-200 hover:shadow-lg transition duration-300">
                    <div class="w-12 h-12 bg-cyan-100 rounded-xl flex items-center justify-center mb-4">
                        <i class="bi bi-graph-up text-cyan-600 text-xl"></i>
                    </div>
                    <h3 class="font-semibold text-gray-800 mb-2">Analytics</h3>
                    <p class="text-gray-600 text-sm">Track your article performance</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@keyframes float {
    0%, 100% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-20px);
    }
}
@keyframes float-delayed {
    0%, 100% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-15px);
    }
}
.animate-float {
    animation: float 6s ease-in-out infinite;
}
.animate-float-delayed {
    animation: float-delayed 8s ease-in-out infinite;
}
</style>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php
include '../includes/footer.php';
?>
