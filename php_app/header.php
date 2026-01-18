<header>
    <div class="logo">
        <div class="status-dot"></div>
        DROID<span>GAMES</span>
    </div>
    
    <nav>
        <ul class="nav-links" id="mobile-nav">
            <li><a href="/index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">Home</a></li>
            <li><a href="/games.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'games.php' ? 'active' : ''; ?>">Games</a></li>
            <li><a href="/upcoming.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'upcoming.php' ? 'active' : ''; ?>">Upcoming</a></li>
            <li><a href="/about.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : ''; ?>">About Us</a></li>
            <li><a href="/contact.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>">Contact Us</a></li>
        </ul>
    </nav>

    <div style="display: flex; align-items: center; gap: 15px;">
        
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="/profile.php" class="profile-badge" style="text-decoration: none;">
                <span style="font-family: 'Share Tech Mono'">ID: <?php echo htmlspecialchars(strtoupper($_SESSION['username'])); ?></span>
                <div style="width: 20px; height: 20px; background: var(--droid-green); clip-path: polygon(50% 0%, 100% 50%, 50% 100%, 0% 50%);" title="System Online"></div>
            </a>
        <?php else: ?>
            <a href="/login.php" class="profile-badge">
                <span style="font-family: 'Share Tech Mono'">LOGIN</span>
                <div style="width: 20px; height: 20px; background: #555; clip-path: polygon(50% 0%, 100% 50%, 50% 100%, 0% 50%);"></div>
            </a>
        <?php endif; ?>

        <div class="hamburger" onclick="toggleMenu()">
            <div class="bar"></div>
            <div class="bar"></div>
            <div class="bar"></div>
        </div>

    </div>
</header>

<script>
    function toggleMenu() {
        const nav = document.getElementById('mobile-nav');
        const burger = document.querySelector('.hamburger');
        nav.classList.toggle('active');
        burger.classList.toggle('open');
    }
</script>