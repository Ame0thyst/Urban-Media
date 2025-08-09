</main>

<footer class="bg-secondary">
    <div class="container mx-auto px-6 py-8">
        <div class="flex flex-col items-center">
            <div class="flex items-center space-x-2 mb-4">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2 2 0 00-2-2h-2"></path>
                </svg>
                <span class="text-2xl font-bold text-white">Urban Media Redaksi</span>
            </div>
            <p class="text-gray-300 text-sm mb-2">&copy; <?= date("Y"); ?> Urban Media Redaksi. All Rights Reserved.</p>
            <p class="text-gray-400 text-xs">Developed with ❤️ by Tim IT Urban Media</p>
        </div>
    </div>
</footer>

<script>
    // Add smooth scrolling
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });
</script>
</body>
</html>
