<nav class="navbar">
    <h2>Vuln Web Lab</h2>

    <?php if (isset($_SESSION['user'])): ?>
        <ul>
            <li><a href="/vuln-web-lab/index.php">Dashboard</a></li>
            <li><a href="/vuln-web-lab/logout.php">Logout</a></li>
        </ul>
    <?php endif; ?>
</nav>
