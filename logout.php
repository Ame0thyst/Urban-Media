<?php
session_start();

// Hapus semua data session
session_unset();

// Hancurkan session
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logging Out - Urban Media Redaksi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    animation: {
                        'fade-out': 'fadeOut 2s ease-in-out forwards',
                    },
                    keyframes: {
                        fadeOut: {
                            '0%': { opacity: '1' },
                            '100%': { opacity: '0' },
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
<body class="bg-image min-h-screen flex items-center justify-center">
    <div class="bg-white/90 backdrop-blur-md rounded-xl shadow-2xl p-8 max-w-md w-full mx-4 animate-fade-out">
        <div class="text-center">
            <svg class="mx-auto h-12 w-12 text-green-500 mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Successfully Logged Out</h2>
            <p class="text-gray-600 mb-4">Thank you for using Urban Media Redaksi</p>
            <p class="text-sm text-gray-500">Redirecting to login page...</p>
        </div>
    </div>
    <script>
        setTimeout(function() {
            window.location.href = 'login.php';
        }, 2000);
    </script>
</body>
</html>
