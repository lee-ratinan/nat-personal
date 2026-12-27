<script>
    // The header's dropdowns close on a click elsewhere, when the focus leaves, and on Escape
    document.querySelectorAll('.nav-menu, .lang-menu').forEach((menu) => {
        // In the mobile menu the lists push each other down: closing one would move the next from under the finger
        const floats = () => 'absolute' === getComputedStyle(menu.querySelector('ul')).position;
        document.addEventListener('click', (e) => { if (floats() && !menu.contains(e.target)) menu.open = false; });
        menu.addEventListener('focusout', (e) => { if (floats() && e.relatedTarget && !menu.contains(e.relatedTarget)) menu.open = false; });
        menu.addEventListener('keydown', (e) => {
            if ('Escape' === e.key && menu.open) {
                menu.open = false;
                menu.querySelector('summary').focus();
            }
        });
    });
</script>
