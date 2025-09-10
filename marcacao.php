<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendamento</title>
    <link rel="stylesheet" href="cssgrid.css">
</head>
<body>
    <header>
<?php  include 'header.php' ?>
</header>
    <h1>Agendar Serviço</h1>

    <div class="container">
        <div id="calendar-section">
            <h2>Selecione a Data</h2>
            <?php
               
                include 'calendario.php';
            ?>
        </div>

        <div id="timeslot-section" style="display: none;">
            <h2>Selecione o Horário para <span id="selected-date-display"></span></h2>
            <table id="timeslot-table">
                <thead>
                    <tr>
                        <th>Hora</th>
                        <th>Status</th>
                        <th>Ação</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
            <button id="confirm-appointment">Confirmar Agendamento</button>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>