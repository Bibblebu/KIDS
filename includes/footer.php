</main>

<footer class="footer">
    <div class="container">
        <a href="<?= SITE_URL ?>" class="logo">МАДОУ №128</a>
        
        <div class="footer-nav">
            <a href="<?= SITE_URL ?>/about.php">Сведения об организации</a>
            <a href="<?= SITE_URL ?>/documents.php">Документы</a>
            <a href="<?= SITE_URL ?>/contacts.php">Контакты</a>
            <a href="<?= SITE_URL ?>/privacy.php">Политика конфиденциальности</a>
        </div>
        
        <div class="copyright">
            &copy; 2026 МАДОУ №128. Воспитываем с любовью и заботой. Лицензированное образовательное учреждение.
        </div>
    </div>
</footer>

<script src="<?= SITE_URL ?>/assets/js/main.js"></script>

<?php if (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false): ?>
<!-- Мобильный топ-бар для админки -->
<div class="admin-topbar" id="adminTopbar">
    <button class="admin-topbar__hamburger" id="adminHamburger" aria-label="Меню">
        <span class="material-icons">menu</span>
    </button>
    <span class="admin-topbar__title" id="adminTopbarTitle">Админ-панель</span>
</div>
<script>
(function(){
    var btn     = document.getElementById('adminHamburger');
    var sidebar = document.querySelector('.sidebar');
    var titleEl = document.getElementById('adminTopbarTitle');

    /* Заголовок страницы из h2 */
    var h2 = document.querySelector('.cabinet-content h2');
    if (h2 && titleEl) titleEl.textContent = h2.textContent.trim();

    if (!btn || !sidebar) return;

    function openMenu(){
        window.scrollTo({top: 0, behavior: 'smooth'});
        sidebar.classList.add('open');
        btn.querySelector('.material-icons').textContent = 'close';
    }
    function closeMenu(){
        sidebar.classList.remove('open');
        btn.querySelector('.material-icons').textContent = 'menu';
    }

    btn.addEventListener('click', function(e){
        e.stopPropagation();
        sidebar.classList.contains('open') ? closeMenu() : openMenu();
    });

    /* Закрываем при клике вне сайдбара — без оверлея */
    document.addEventListener('click', function(e){
        if (sidebar.classList.contains('open') &&
            !sidebar.contains(e.target) &&
            e.target !== btn && !btn.contains(e.target)) {
            closeMenu();
        }
    });
})();
</script>
<?php endif; ?>

</body>
</html>
