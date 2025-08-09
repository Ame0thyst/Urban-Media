<?php
if (!isset($_SESSION)) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Urban Media Redaksi</title>
    <link rel="icon" type="image/png" href="../uploads/default-thumbnail.jpg">

    <script src="https://cdn.tailwindcss.com"></script>
    <!-- <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script> -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1e40af',
                        secondary: '#1e293b',
                    },
                    animation: {
                        'fade-in': 'fadeIn 1s ease-in',
                        'slide-up': 'slideUp 0.5s ease-out',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': {
                                opacity: '0'
                            },
                            '100%': {
                                opacity: '1'
                            },
                        },
                        slideUp: {
                            '0%': {
                                transform: 'translateY(20px)',
                                opacity: '0'
                            },
                            '100%': {
                                transform: 'translateY(0)',
                                opacity: '1'
                            },
                        },
                    },
                },
            },
        }
    </script>
</head>

<body class="flex flex-col min-h-screen bg-gray-50">
    <nav class="bg-secondary shadow-lg">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <a class="text-2xl font-bold text-white hover:text-gray-200 transition duration-300" href="../index.php">Urban Media Redaksi</a>
                <div class="hidden md:flex items-center space-x-8">
                    <ul class="flex items-center space-x-6">
                        <?php if (isset($_SESSION['user_role'])): ?>
                            <?php if ($_SESSION['user_role'] === 'admin'): ?>
                                <li><a class="text-gray-200 hover:text-white transition duration-300" href="admin_editors.php">Editors</a></li>
                                <li><a class="text-gray-200 hover:text-white transition duration-300" href="admin_authors.php">Authors</a></li>
                                <li><a class="text-gray-200 hover:text-white transition duration-300" href="admin_categories.php">Categories</a></li>
                                <li><a class="text-gray-200 hover:text-white transition duration-300" href="admin_articles.php">Articles</a></li>
                            <?php elseif ($_SESSION['user_role'] === 'editor'): ?>
                                <?php
                                include_once 'db_connect.php';
                                $editor_id = $_SESSION['user_id'];
                                $result = $conn->query("SELECT avatar FROM editors WHERE id = $editor_id");
                                $editor = $result->fetch_assoc();
                                $avatar = $editor['avatar'] ? '../uploads/' . $editor['avatar'] : 'https://cdn-icons-png.flaticon.com/512/149/149071.png';
                                ?>
                                <div class="relative group">
                                    <button class="flex items-center space-x-2 focus:outline-none">
                                        <img src="<?= $avatar ?>" class="w-8 h-8 rounded-full object-cover ring-2 ring-white" alt="Profile">
                                        <svg class="w-4 h-4 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </button>
                                    <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 hidden group-hover:block transition duration-150 ease-in-out">
                                        <a href="editor_profile.php" class="block px-4 py-2 text-gray-800 hover:bg-gray-100 transition duration-150 ease-in-out">Ubah Profile</a>
                                        <a href="editor_password.php" class="block px-4 py-2 text-gray-800 hover:bg-gray-100 transition duration-150 ease-in-out">Ubah Password</a>
                                    </div>
                                </div>
                            <?php elseif ($_SESSION['user_role'] === 'author'): ?>
                                <?php
                                include_once 'db_connect.php';
                                $author_id = $_SESSION['user_id'];
                                $result = $conn->query("SELECT avatar FROM authors WHERE id = $author_id");
                                $author = $result->fetch_assoc();
                                $avatar = $author['avatar'] ? '../uploads/' . $author['avatar'] : 'https://cdn-icons-png.flaticon.com/512/149/149071.png';
                                ?>
                                <div class="relative group">
                                    <button class="flex items-center space-x-2 focus:outline-none">
                                        <img src="<?= $avatar ?>" class="w-8 h-8 rounded-full object-cover ring-2 ring-white" alt="Profile">
                                        <svg class="w-4 h-4 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </button>
                                    <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 hidden group-hover:block transition duration-150 ease-in-out">
                                        <a href="../author/author_profile.php" class="block px-4 py-2 text-gray-800 hover:bg-gray-100 transition duration-150 ease-in-out">Ubah Profil</a>
                                        <a href="../author/author_change_password.php" class="block px-4 py-2 text-gray-800 hover:bg-gray-100 transition duration-150 ease-in-out">Ubah Password</a>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <a href="../logout.php" class="inline-flex items-center px-4 py-2 border border-red-500 text-red-500 rounded-lg hover:bg-red-500 hover:text-white transition duration-300 ml-4">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                </svg>
                                Logout
                            </a>
                        <?php else: ?>
                            <a href="login.php" class="text-gray-200 hover:text-white transition duration-300">Login</a>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
    <main class="flex-1 bg-gray-50">
        <div class="container mx-auto px-6 py-8">