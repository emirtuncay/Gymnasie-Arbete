<?php
require_once __DIR__ . '/assets/auth-check.php';
require_once __DIR__ . '/assets/functions.php';

$today = new DateTime('today', new DateTimeZone('Europe/Stockholm'));
$weekStart = (clone $today)->modify('monday this week');
$trainingDays = getTrainingDaysForUser(
    $_SESSION['user_id'],
    $weekStart->format('Y-m-d'),
    $today->format('Y-m-d')
);

$monthStart = (clone $today)->modify('first day of this month');
$monthlyTrainingDays = getTrainingDaysForUser(
    $_SESSION['user_id'],
    $monthStart->format('Y-m-d'),
    $today->format('Y-m-d')
);

$yearStart = $today->format('Y-01-01');
$yearlyTrainingDays = getTrainingDaysForUser(
    $_SESSION['user_id'],
    $yearStart,
    $today->format('Y-m-d')
);

$bestMonth = getBestTrainingMonth($_SESSION['user_id'], $today->format('Y-m-d'));
$monthNames = [
    1 => 'januari', 'februari', 'mars', 'april', 'maj', 'juni',
    'juli', 'augusti', 'september', 'oktober', 'november', 'december'
];
?>
<!DOCTYPE html>
<html lang="sv">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Träningsstatistik | Top Set</title>
</head>

<body>
    <header>
        <p><strong>Top Set</strong></p>
        <nav aria-label="Huvudmeny">
            <a href="dashboard.php">Tillbaka till dashboard</a>
        </nav>
    </header>

    <main>
        <h1>Träningsstatistik</h1>
        <dl>
            <dt>Träningsdagar den här veckan</dt>
            <dd><strong><?php echo $trainingDays; ?></strong></dd>
            <dt>Träningsdagar den här månaden</dt>
            <dd><strong><?php echo $monthlyTrainingDays; ?></strong></dd>
            <dt>Träningsdagar det här året</dt>
            <dd><strong><?php echo $yearlyTrainingDays; ?></strong></dd>
            <dt>Bästa månaden</dt>
            <?php if ($bestMonth): ?>
                <dd>
                    <strong><?php echo $monthNames[$bestMonth['training_month']]; ?> <?php echo (int)$bestMonth['training_year']; ?></strong>
                    – <?php echo (int)$bestMonth['training_days']; ?>
                    <?php echo (int)$bestMonth['training_days'] === 1 ? 'träningsdag' : 'träningsdagar'; ?>
                </dd>
            <?php else: ?>
                <dd>Inga loggade träningsdagar än.</dd>
            <?php endif; ?>
        </dl>
    </main>
</body>

</html>
