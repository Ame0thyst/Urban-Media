<?php
session_start();
include '../includes/header.php';


// Validasi apakah user sudah login sebagai editor
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'editor') {
    header("Location: ../login.php");
    exit;
}


?>

<!-- Editor Dashboard with Professional Editorial Theme -->
<div class="min-h-screen bg-gradient-to-br from-indigo-900 via-blue-900 to-purple-900">
    <!-- Animated Background Elements -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-full">
            <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute bottom-1/4 right-1/4 w-80 h-80 bg-purple-500/10 rounded-full blur-3xl animate-pulse delay-1000"></div>
        </div>
    </div>

    <!-- Header Section -->
    <div class="relative">
        <div class="container mx-auto px-6 py-20">
            <div class="text-center">
                <div class="inline-flex items-center justify-center w-28 h-28 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full mb-8 shadow-2xl animate-spin-slow">
                    <i class="bi bi-pencil-square text-4xl text-white"></i>
                </div>
                <h1 class="text-6xl font-bold text-white mb-6">
                    Editorial <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-purple-400">Command</span>
                </h1>
                <p class="text-xl text-blue-100 max-w-3xl mx-auto leading-relaxed">
                    Your editorial headquarters for reviewing, refining, and publishing exceptional content
                </p>
            </div>
        </div>
    </div>

    <!-- Dashboard Cards -->
    <div class="container mx-auto px-6 pb-20">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 max-w-7xl mx-auto -mt-10">
            <!-- Article Management Card -->
            <div class="group relative">
                <div class="absolute -inset-0.5 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-3xl blur opacity-75 group-hover:opacity-100 transition duration-1000 group-hover:duration-200"></div>
                <div class="relative bg-white rounded-3xl p-8 transform transition duration-500 hover:scale-105 h-full">
                    <div class="flex flex-col h-full">
                        <div class="flex items-center justify-center w-20 h-20 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-2xl mb-6 mx-auto shadow-lg">
                            <i class="bi bi-file-earmark-text text-3xl text-white"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-4 text-center">Article Management</h3>
                        <p class="text-gray-600 text-center mb-6 flex-grow">
                            Comprehensive article oversight with advanced editing tools and workflow management
                        </p>
                        <div class="space-y-3 mb-8">
                            <div class="flex items-center text-sm text-gray-500">
                                <i class="bi bi-check2-circle text-blue-500 mr-3"></i>
                                <span>Content Review</span>
                            </div>
                            <div class="flex items-center text-sm text-gray-500">
                                <i class="bi bi-check2-circle text-blue-500 mr-3"></i>
                                <span>Editorial Guidelines</span>
                            </div>
                            <div class="flex items-center text-sm text-gray-500">
                                <i class="bi bi-check2-circle text-blue-500 mr-3"></i>
                                <span>Publishing Queue</span>
                            </div>
                        </div>
                        <a href="editor_manage_articles.php" class="block w-full bg-gradient-to-r from-blue-500 to-indigo-600 text-white text-center py-4 rounded-2xl font-semibold hover:shadow-xl transform transition duration-300 hover:-translate-y-1">
                            <i class="bi bi-gear mr-2"></i>
                            Manage Articles
                        </a>
                    </div>
                </div>
            </div>

            <!-- Review Center Card -->
            <div class="group relative">
                <div class="absolute -inset-0.5 bg-gradient-to-r from-purple-600 to-pink-600 rounded-3xl blur opacity-75 group-hover:opacity-100 transition duration-1000 group-hover:duration-200"></div>
                <div class="relative bg-white rounded-3xl p-8 transform transition duration-500 hover:scale-105 h-full">
                    <div class="flex flex-col h-full">
                        <div class="flex items-center justify-center w-20 h-20 bg-gradient-to-r from-purple-500 to-pink-600 rounded-2xl mb-6 mx-auto shadow-lg">
                            <i class="bi bi-eye-fill text-3xl text-white"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-4 text-center">Review Center</h3>
                        <p class="text-gray-600 text-center mb-6 flex-grow">
                            Streamlined review process for evaluating submissions and ensuring quality standards
                        </p>
                        <div class="space-y-3 mb-8">
                            <div class="flex items-center text-sm text-gray-500">
                                <i class="bi bi-check2-circle text-purple-500 mr-3"></i>
                                <span>Submission Queue</span>
                            </div>
                            <div class="flex items-center text-sm text-gray-500">
                                <i class="bi bi-check2-circle text-purple-500 mr-3"></i>
                                <span>Quality Assessment</span>
                            </div>
                            <div class="flex items-center text-sm text-gray-500">
                                <i class="bi bi-check2-circle text-purple-500 mr-3"></i>
                                <span>Feedback System</span>
                            </div>
                        </div>
                        <a href="editor_review_articles.php" class="block w-full bg-gradient-to-r from-purple-500 to-pink-600 text-white text-center py-4 rounded-2xl font-semibold hover:shadow-xl transform transition duration-300 hover:-translate-y-1">
                            <i class="bi bi-search mr-2"></i>
                            Review Articles
                        </a>
                    </div>
                </div>
            </div>

            <!-- Profile Hub Card -->
            <div class="group relative">
                <div class="absolute -inset-0.5 bg-gradient-to-r from-teal-600 to-cyan-600 rounded-3xl blur opacity-75 group-hover:opacity-100 transition duration-1000 group-hover:duration-200"></div>
                <div class="relative bg-white rounded-3xl p-8 transform transition duration-500 hover:scale-105 h-full">
                    <div class="flex flex-col h-full">
                        <div class="flex items-center justify-center w-20 h-20 bg-gradient-to-r from-teal-500 to-cyan-600 rounded-2xl mb-6 mx-auto shadow-lg">
                            <i class="bi bi-person-badge text-3xl text-white"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-4 text-center">Editor Profile</h3>
                        <p class="text-gray-600 text-center mb-6 flex-grow">
                            Manage your editorial credentials and customize your professional workspace
                        </p>
                        <div class="space-y-3 mb-8">
                            <div class="flex items-center text-sm text-gray-500">
                                <i class="bi bi-check2-circle text-teal-500 mr-3"></i>
                                <span>Professional Info</span>
                            </div>
                            <div class="flex items-center text-sm text-gray-500">
                                <i class="bi bi-check2-circle text-teal-500 mr-3"></i>
                                <span>Editorial Preferences</span>
                            </div>
                            <div class="flex items-center text-sm text-gray-500">
                                <i class="bi bi-check2-circle text-teal-500 mr-3"></i>
                                <span>Notification Settings</span>
                            </div>
                        </div>
                        <a href="editor_profile.php" class="block w-full bg-gradient-to-r from-teal-500 to-cyan-600 text-white text-center py-4 rounded-2xl font-semibold hover:shadow-xl transform transition duration-300 hover:-translate-y-1">
                            <i class="bi bi-person-gear mr-2"></i>
                            View Profile
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Editorial Workflow Section -->
        <div class="mt-20">
            <h2 class="text-4xl font-bold text-white text-center mb-12">Editorial Workflow</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 max-w-6xl mx-auto">
                <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20 text-center">
                    <div class="w-16 h-16 bg-blue-500/20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="bi bi-inbox text-blue-400 text-2xl"></i>
                    </div>
                    <h3 class="text-white font-semibold mb-2">Submissions</h3>
                    <p class="text-blue-200 text-sm">Incoming articles</p>
                    <p class="text-3xl font-bold text-white mt-2">12</p>
                </div>
                <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20 text-center">
                    <div class="w-16 h-16 bg-purple-500/20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="bi bi-clock text-purple-400 text-2xl"></i>
                    </div>
                    <h3 class="text-white font-semibold mb-2">In Review</h3>
                    <p class="text-purple-200 text-sm">Under evaluation</p>
                    <p class="text-3xl font-bold text-white mt-2">8</p>
                </div>
                <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20 text-center">
                    <div class="w-16 h-16 bg-teal-500/20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="bi bi-check-circle text-teal-400 text-2xl"></i>
                    </div>
                    <h3 class="text-white font-semibold mb-2">Approved</h3>
                    <p class="text-teal-200 text-sm">Ready to publish</p>
                    <p class="text-3xl font-bold text-white mt-2">5</p>
                </div>
                <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20 text-center">
                    <div class="w-16 h-16 bg-green-500/20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="bi bi-broadcast text-green-400 text-2xl"></i>
                    </div>
                    <h3 class="text-white font-semibold mb-2">Published</h3>
                    <p class="text-green-200 text-sm">Live articles</p>
                    <p class="text-3xl font-bold text-white mt-2">156</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes spin-slow {
        from {
            transform: rotate(0deg);
        }

        to {
            transform: rotate(360deg);
        }
    }

    .animate-spin-slow {
        animation: spin-slow 20s linear infinite;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php
include '../includes/footer.php';
?>