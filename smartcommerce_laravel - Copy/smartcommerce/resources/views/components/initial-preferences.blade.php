<script>
    try {
        const root = document.documentElement;
        root.dataset.theme = localStorage.getItem('smartcommerce-theme') === 'dark' ? 'dark' : 'light';
        root.lang = localStorage.getItem('smartcommerce-language') === 'ar' ? 'ar' : 'en';
        root.dir = root.lang === 'ar' ? 'rtl' : 'ltr';
        root.dataset.language = root.lang;
    } catch {}
</script>
