document.addEventListener('DOMContentLoaded', function() {
    var calendars = document.querySelectorAll('.br-calendar');

    calendars.forEach(function(calendarEl){
        var room_id = calendarEl.dataset.room;
        if(!room_id) return;

        // Vérifie que FullCalendar est chargé
        if(typeof FullCalendar === 'undefined') return;

        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            selectable: false,
            events: {
                url: br_ajax.url,
                method: 'POST',
                extraParams: {
                    action: 'br_fetch_reservations',
                    room_id: room_id
                }
            }
        });

        calendar.render();
    });
});
