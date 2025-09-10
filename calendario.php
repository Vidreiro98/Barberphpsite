<?php
date_default_timezone_set('Europe/Lisbon'); // Set to your local timezone

$today = new DateTime();
$currentMonth = (int)$today->format('m');
$currentYear = (int)$today->format('Y');

echo '<div class="calendar-navigation">';
echo '<h2 id="current-month-year">' . ucfirst(strftime('%B %Y', $today->getTimestamp())) . '</h3>';
echo '</div>';

echo '<table class="calendar">';
echo '<thead>';
echo '<tr>';
echo '<th>Dom</th>';
echo '<th>Seg</th>';
echo '<th>Ter</th>';
echo '<th>Qua</th>';
echo '<th>Qui</th>';
echo '<th>Sex</th>';
echo '<th>Sáb</th>';
echo '</tr>';
echo '</thead>';
echo '<tbody>';

$startDate = new DateTime();
$endDate = (clone $startDate)->modify('+30 days'); // 31 days total (today + 30 more)

$currentDate = clone $startDate;
$week = [];
$dayCount = 0;

while ($currentDate <= $endDate) {
    // Fill in leading empty days for the first week
    if ($dayCount === 0) {
        $firstDayOfWeek = (int)$currentDate->format('w'); // 0 for Sunday, 6 for Saturday
        for ($i = 0; $i < $firstDayOfWeek; $i++) {
            $week[] = '<td class="empty"></td>';
        }
    }

    $dayOfMonth = (int)$currentDate->format('d');
    $dayOfWeek = (int)$currentDate->format('w'); // 0 for Sunday, 6 for Saturday
    $isWeekend = ($dayOfWeek === 0 || $dayOfWeek === 6);
    $isToday = ($currentDate->format('Y-m-d') === $today->format('Y-m-d'));
    $isNextMonth = ((int)$currentDate->format('m') !== $currentMonth || (int)$currentDate->format('Y') !== $currentYear);

    $class = 'day';
    if ($isWeekend) {
        $class .= ' day-off';
    }
    if ($isToday) {
        $class .= ' today';
    }
    if ($isNextMonth) {
        $class .= ' next-month'; // For a slightly darker background
    }

    $dateString = $currentDate->format('Y-m-d');
    $week[] = "<td class=\"$class\" data-date=\"$dateString\">$dayOfMonth</td>";
    $dayCount++;

    if ($dayOfWeek === 6 || $currentDate->format('Y-m-d') === $endDate->format('Y-m-d')) {
        echo '<tr>' . implode('', $week) . '</tr>';
        $week = []; // Reset for the next week
    }

    $currentDate->modify('+1 day');
}

// Fill in trailing empty days for the last week
if (!empty($week)) {
    $remainingDays = 7 - count($week);
    for ($i = 0; $i < $remainingDays; $i++) {
        $week[] = '<td class="empty"></td>';
    }
    echo '<tr>' . implode('', $week) . '</tr>';
}

echo '</tbody>';
echo '</table>';
?>