<?php
$currentPage = basename($_SERVER['SCRIPT_NAME']);
$menuLinks = [
    'dashboard.php' => 'Översikt',
    'training-stats.php' => 'Träningsstatistik',
    'progress.php' => 'Progression',
    'logout.php' => 'Logga ut'
];
?>
<header class="site-header">
    <strong>Top Set</strong>
    <nav aria-label="Huvudmeny">
        <ul class="main-nav">
            <?php foreach ($menuLinks as $page => $label): ?>
                <li>
                    <a href="<?php echo $page; ?>"<?php if ($page === $currentPage) echo ' aria-current="page"'; ?>>
                        <?php echo $label; ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
</header>
