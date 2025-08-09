<?php
session_start();
include 'includes/header.php';
include 'includes/db_connect.php';

$error = "";
$username = "";
$role = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    error_log("POST request received. Username: $username, Role: $role");

    if (empty($username) || empty($password) || empty($role)) {
        $error = "Semua field harus diisi.";
        error_log("Error: $error");
    } else {
        // Determine the table based on role
        $table = "";
        if ($role === 'admin') {
            $table = "admin_login";
        } elseif ($role === 'editor') {
            $table = "editor_login";
        } elseif ($role === 'author') {
            $table = "author_login";
        }

        if ($table) {
            // Query to check user credentials
            $stmt = $conn->prepare("SELECT * FROM $table WHERE username = ?");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();

            error_log("Query executed. Number of rows: " . $result->num_rows);

            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();
                // Verify password using password_verify
                if (md5($password) === $user['password']) {
                    error_log("Password verified for user: $username");
                    // Set session variables
                    $_SESSION['user_role'] = $role;
                    $_SESSION['user_id'] = $user['id']; // Simpan ID pengguna untuk identifikasi lebih lanjut
                    $_SESSION['user_name'] = $username;

                    // Redirect based on role
                    if ($role === 'admin') {
                        header("Location: admin/admin_dashboard.php");
                    } elseif ($role === 'editor') {
                        header("Location: editor/editor_dashboard.php");
                    } elseif ($role === 'author') {
                        header("Location: author/author_dashboard.php");
                    }
                    exit();
                } else {
                    $error = "Username atau password salah.";
                    error_log("Error: $error");
                }
            } else {
                $error = "Pengguna tidak ditemukan.";
                error_log("Error: $error");
            }
        } else {
            $error = "Role tidak valid.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Urban Media Redaksi</title>
    <script src="https://cdn.tailwindcss.com"></script>                                 
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1a365d',
                        secondary: '#2d3748',
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-out',
                        'slide-up': 'slideUp 0.5s ease-out',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' },
                        },
                        slideUp: {
                            '0%': { transform: 'translateY(20px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' },
                        },
                    },
                },
            },
        }
    </script>
    <style>
        .bg-image {
            background-image: url('uploads/6848b1eeb14f5.jpg');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="bg-image min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 bg-gray-100">
    <div class="max-w-md w-full space-y-8 animate-fade-in">
        <div class="bg-white/90 backdrop-blur-md rounded-xl shadow-2xl p-8 animate-slide-up">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Welcome Back</h2>
                <p class="text-sm text-gray-600">Sign in to Urban Media Redaksi</p>
            </div>
            
            <?php if (!empty($error)) : ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline"><?= $error ?></span>
                </div>
            <?php endif; ?>

            <form method="POST" action="" class="space-y-6">
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
                    <div class="mt-1">
                        <input type="text" id="username" name="username" required
                            class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm"
                            placeholder="Enter your username">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <div class="mt-1">
                        <input type="password" id="password" name="password" required
                            class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm"
                            placeholder="Enter your password">
                    </div>
                </div>

                <div>
                    <label for="role" class="block text-sm font-medium text-gray-700">Role</label>
                    <div class="mt-1">
                        <select id="role" name="role" required
                            class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                            <option value="">Select Role</option>
                            <option value="admin">Admin</option>
                            <option value="editor">Editor</option>
                            <option value="author">Author</option>
                        </select>
                    </div>
                </div>

                <div>
                    <button type="submit"
                        class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-primary hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition duration-150 ease-in-out">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <svg class="h-5 w-5 text-white/80 group-hover:text-white/90" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M10 1a4.5 4.5 0 00-4.5 4.5V9H5a2 2 0 00-2 2v6a2 2 0 002 2h10a2 2 0 002-2v-6a2 2 0 00-2-2h-.5V5.5A4.5 4.5 0 0010 1zm3 8V5.5a3 3 0 10-6 0V9h6z" clip-rule="evenodd" />
                            </svg>
                        </span>
                        Sign in
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

<?php 
include 'includes/footer.php'; 
?>
