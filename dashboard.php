<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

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

$workouts = getWorkoutsForUser($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="sv">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Din träning | Top Set</title>
</head>

<body>
    <header>
        <p><strong>Top Set</strong></p>
        <nav aria-label="Huvudmeny">
            <ul>
                <li><a href="progress.php">Se progression</a></li>
                <li><a href="logout.php">Logga ut</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h1>Din träning</h1>
        <p>Välkommen, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
        <p><strong><a href="log-workout.php">+ Logga nytt pass</a></strong></p>

        <section aria-labelledby="overview-heading">
            <h2 id="overview-heading">Träningsöversikt</h2>
            <dl>
                <dt>Träningsdagar den här veckan</dt>
                <dd><strong><?php echo $trainingDays; ?></strong></dd>
                <dt>Träningsdagar den här månaden</dt>
                <dd><strong><?php echo $monthlyTrainingDays; ?></strong></dd>
                <dt>Träningsdagar det här året</dt>
                <dd><strong><?php echo $yearlyTrainingDays; ?></strong></dd>
            </dl>
        </section>

        <section aria-labelledby="workouts-heading">
            <h2 id="workouts-heading">Dina pass</h2>

            <?php if (empty($workouts)): ?>
                <p>Du har inga loggade pass än. Börja med ”Logga nytt pass” ovan.</p>
            <?php else: ?>
                <p>Klicka på passets namn för att se övningar och sets. Senaste passen visas först.</p>
                <table>
                    <thead>
                        <tr>
                            <th scope="col">Datum</th>
                            <th scope="col">Pass</th>
                            <th scope="col">Åtgärd</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($workouts as $w): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($w['date']); ?></td>
                                <td>
                                    <a href="workout-detail.php?workout_id=<?php echo (int)$w['id']; ?>"><?php echo htmlspecialchars($w['name']); ?></a>
                                </td>
                                <td>
                                    <form method="POST" action="delete-workout.php" onsubmit="return confirm('Ta bort passet?');">
                                        <input type="hidden" name="workout_id" value="<?php echo (int)$w['id']; ?>">
                                        <button type="submit">Ta bort</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
    </main>
</body>

</html>