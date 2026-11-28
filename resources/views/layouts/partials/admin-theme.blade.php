<script>
    try {
        const theme = localStorage.getItem('theme');
        if (theme === 'light' || theme === 'dark') {
            document.documentElement.classList.toggle('dark', theme === 'dark');
        }
    } catch {}
</script>
