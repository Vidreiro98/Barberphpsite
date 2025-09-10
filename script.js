// script.js

document.addEventListener('DOMContentLoaded', () => {
    const calendarSection = document.getElementById('calendar-section');
    const timeslotSection = document.getElementById('timeslot-section');
    const selectedDateDisplay = document.getElementById('selected-date-display');
    const timeslotTableBody = document.querySelector('#timeslot-table tbody');
    const confirmAppointmentButton = document.getElementById('confirm-appointment');

    let selectedDate = null; // To store the currently selected date

    // Function to handle day clicks
    calendarSection.addEventListener('click', (event) => {
        const clickedCell = event.target.closest('.calendar td.day'); // Ensure a valid day cell is clicked

        if (clickedCell) {
            // Remove 'selected' class from previously selected day
            const previouslySelected = document.querySelector('.calendar td.selected');
            if (previouslySelected) {
                previouslySelected.classList.remove('selected');
            }

            // Add 'selected' class to the clicked day
            clickedCell.classList.add('selected');

            selectedDate = clickedCell.dataset.date; // Get the date from data-date attribute
            selectedDateDisplay.textContent = new Date(selectedDate).toLocaleDateString('pt-PT', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });

            // Show timeslot section
            timeslotSection.style.display = 'block';

            // Populate timeslots for the selected date (This would likely involve an AJAX call to a PHP script)
            populateTimeslots(selectedDate);
        }
    });

    function populateTimeslots(date) {
        // Clear existing timeslots
        timeslotTableBody.innerHTML = '';

        // *** IMPORTANT: In a real application, you'd fetch available timeslots from a database
        // *** using an AJAX request to a server-side PHP script.
        // *** For demonstration, let's create some dummy timeslots.

        const dummyTimeslots = [
            { time: '09:00', status: 'Disponível', action: 'Agendar' },
            { time: '10:00', status: 'Ocupado', action: '-' },
            { time: '11:00', status: 'Disponível', action: 'Agendar' },
            { time: '14:00', status: 'Disponível', action: 'Agendar' },
            { time: '15:00', status: 'Ocupado', action: '-' },
        ];

        dummyTimeslots.forEach(slot => {
            const row = timeslotTableBody.insertRow();
            row.insertCell().textContent = slot.time;
            const statusCell = row.insertCell();
            statusCell.textContent = slot.status;
            if (slot.status === 'Ocupado') {
                statusCell.style.color = 'red';
            } else {
                statusCell.style.color = 'green';
            }

            const actionCell = row.insertCell();
            if (slot.action === 'Agendar') {
                const button = document.createElement('button');
                button.textContent = 'Agendar';
                button.classList.add('schedule-button');
                button.dataset.time = slot.time;
                actionCell.appendChild(button);
            } else {
                actionCell.textContent = slot.action;
            }
        });
    }

    // Handle timeslot selection (e.g., clicking 'Agendar' button)
    timeslotTableBody.addEventListener('click', (event) => {
        if (event.target.classList.contains('schedule-button')) {
            const time = event.target.dataset.time;
            // You can store the selected time here or highlight it
            console.log(`Selected appointment: ${selectedDate} at ${time}`);
            // In a real scenario, you might highlight the selected time or move to a confirmation step
            alert(`Você selecionou: ${selectedDate} às ${time}`);
        }
    });

    confirmAppointmentButton.addEventListener('click', () => {
        if (selectedDate) {
            // In a real application, you would send this data to your server
            // for final booking. This could be another AJAX call.
            alert(`Confirmando agendamento para ${selectedDate}. (A lógica de backend seria acionada aqui)`);
            // You might redirect the user or show a success message
        } else {
            alert('Por favor, selecione uma data primeiro.');
        }
    });

    // You can implement the "Próximo Mês" button logic here, but given the 31-day rolling window,
    // it might just re-render the calendar starting from the first day of the next month.
    // For this specific 31-day requirement, the next/prev month navigation might be less intuitive
    // as it would break the "31 days from today" rule.
    // If you want a traditional monthly calendar *in addition* to the 31-day view, that's a different implementation.
});



function sendMail (event) {
    let parms = {
        name : document.getElementById ("name").value,
        email : document.getElementById ("email").value,
        subject : document.getElementById("subject").value,
        message : document.getElementById("message").value,
    }
    emailjs.send("service_wm8b6xs","template_aq4bysf", parms)
        .then(function(response) { // Adicionado .then para lidar com sucesso
            alert("Email enviado com sucesso!");
            console.log('SUCCESS!', response.status, response.text);
            document.getElementById("contact-form").reset(); //limpar formulario
        }, function(error) { // Adicionado .catch para lidar com erro
            alert("Ocorreu um erro ao enviar o email.");
            console.error('FAILED...', error);
        });
}