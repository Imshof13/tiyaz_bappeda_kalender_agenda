<!DOCTYPE html>
<html>

<head>
    <title>Kalender Agenda</title>

    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.18/index.global.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 40px;
            background-color: #f4f6f8;
        }

        .agenda-container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            background-color: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .agenda-header {
            padding: 30px 35px 20px;
            border-bottom: 1px solid #e5e7eb;
            position: relative;
        }

        .agenda-header h1 {
            margin: 0 0 25px;
            font-size: 28px;
            color: #1f2937;
        }

        .search-box {
            display: flex;
            gap: 10px;
            width: 100%;
        }

        #search {
            flex: 1;
            width: 100%;
            padding: 11px 14px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
        }

        #search:focus {
            border-color: #9915da;
        }

        #search-btn {
            padding: 11px 22px;
            border: none;
            border-radius: 8px;
            background-color: #9915da;
            color: white;
            font-size: 14px;
            cursor: pointer;
        }

        #search-btn:hover {
            background-color: #8412ba;
        }

        #search-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        #loading {
            display: none;
            margin-top: 12px;
            color: #6b7280;
            font-size: 13px;
        }

        .spinner {
            display: inline-block;
            width: 14px;
            height: 14px;
            margin-right: 6px;
            vertical-align: -2px;
            border: 2px solid #d1d5db;
            border-top-color: #9915da;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .calendar-container {
            width: 100%;
            padding: 25px 35px 35px;
        }

        #calendar {
            width: 94%;
        }

        .fc .fc-button {
            background-color: #9915da;
            border-color: #9915da;
        }

        .fc .fc-button:hover {
            background-color: #8412ba;
            border-color: #8412ba;
        }

        .fc .fc-button:disabled {
            background-color: #9915da;
            border-color: #9915da;
            opacity: 0.6;
        }

        .fc .fc-event:not(.fc-daygrid-dot-event) {
            background-color: #9915da;
            border-color: #9915da;
            color: white;
        }

        /* Hover untuk agenda multi-hari */
        .fc .fc-event:not(.fc-daygrid-dot-event):hover {
            background-color: #8412ba;
            border-color: #8412ba;
        }

        .fc .fc-day-sun .fc-daygrid-day-number {
            color: red;
        }

        .fc .fc-col-header-cell.fc-day-sun a {
            color: red;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;

            background-color: rgba(0, 0, 0, 0.45);

            align-items: center;
            justify-content: center;
        }

        .modal-content {
            position: relative;

            width: 90%;
            max-width: 550px;

            background-color: white;

            padding: 30px;

            border-radius: 14px;

            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);

            animation: modalFadeIn 0.2s ease;
        }

        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        #modal-title {
            margin-top: 0;
            margin-bottom: 25px;

            color: #1f2937;
            font-size: 24px;
        }

        .modal-close {
            position: absolute;

            top: 15px;
            right: 20px;

            font-size: 28px;
            font-weight: bold;

            color: #6b7280;

            cursor: pointer;
        }

        .modal-close:hover {
            color: #9915da;
        }

        #modal-close-btn {
            padding: 9px 20px;
            border: none;
            border-radius: 8px;
            background-color: #9915da;
            color: white;
            font-size: 14px;
            cursor: pointer;
        }

        #modal-close-btn:hover {
            background-color: #8412ba;
        }

        .agenda-detail {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .detail-item {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .detail-label {
            font-size: 12px;
            font-weight: bold;
            color: #6b7280;
            text-transform: uppercase;
        }

        .detail-item span:not(.detail-label),
        .detail-item p {
            font-size: 15px;
            color: #1f2937;
        }

        .detail-item p {
            margin: 0;
            line-height: 1.5;
        }

        .description {
            padding-top: 10px;
            border-top: 1px solid #e5e7eb;
        }

        #search-result-message {
            display: none;
            margin-top: 10px;
            font-size: 14px;
            color: #dc2626;
        }

        .custom-event-content {
            display: block;
            width: 100%;
            white-space: normal;
            overflow-wrap: break-word;
            word-break: break-word;
            line-height: 1.3;
        }

        .custom-event-dot {
            display: inline-block;
            width: 8px;
            height: 8px;
            margin-right: 5px;
            background-color: #9915da;
            border-radius: 50%;
            vertical-align: middle;
        }

        .custom-event-time {
            font-weight: normal;
        }

        .custom-event-separator {
            font-weight: normal;
        }

        .custom-event-title {
            font-weight: bold;
            white-space: normal;
            overflow-wrap: break-word;
            word-break: break-word;
        }
    </style>
</head>

<body>

    <div class="agenda-container">

        <div class="agenda-header">
            <div>
                <h1>Kalender Agenda</h1>
            </div>

            <div class="search-box">
                <input
                    type="text"
                    id="search"
                    placeholder="Cari agenda...">
                <button id="search-btn">Cari</button>
            </div>

            <div id="search-result-message"></div>

            <div id="loading">
                <span class="spinner"></span>
                Mencari agenda...
            </div>
        </div>

        <div class="calendar-container">
            <div id="calendar"></div>
        </div>
    </div>

    <div id="agenda-modal" class="modal">

        <div class="modal-content">
            <span id="modal-close" class="modal-close">&times;</span>
            <h2 id="modal-title">Nama Agenda</h2>
            <div class="agenda-detail">
                <div class="detail-item">
                    <span class="detail-label">Tanggal Mulai</span>
                    <span id="modal-start-date"></span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Tanggal Selesai</span>
                    <span id="modal-end-date"></span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Jam Mulai</span>
                    <span id="modal-start-time"></span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Jam Selesai</span>
                    <span id="modal-end-time"></span>
                </div>

                <div class="detail-item description">
                    <span class="detail-label">Deskripsi</span>
                    <p id="modal-description"></p>
                </div>
                <div class="modal-footer">
                    <button id="modal-close-btn">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.18/index.global.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.18/locales-all.global.min.js"></script>

    <script>
        $(document).ready(function () {
            var calendarEl = document.getElementById('calendar'); 

            var calendar = new FullCalendar.Calendar(calendarEl, { 
                initialView: 'dayGridMonth', 
                locale: 'id',

                buttonText: {
                    today: 'Hari ini'
                },

                buttonHints: {
                    prev: 'Bulan sebelumnya',
                    next: 'Bulan berikutnya'
                },
                
                events: [],

                eventClick: function(info) {
                    let event = info.event;
                    $('#modal-title').text(event.title);
                    let start = event.start;
                    let end = event.end;
                    let dateOptions = {
                        day: 'numeric',
                        month: 'long',
                        year: 'numeric'
                    };
                    let timeOptions = {
                        hour: '2-digit',
                        minute: '2-digit'
                    };

                    $('#modal-start-date').text(
                        start.toLocaleDateString('id-ID', dateOptions)
                    );

                    if (end) {
                        $('#modal-end-date').text(
                            end.toLocaleDateString('id-ID', dateOptions)
                        );
                    } else {
                        $('#modal-end-date').text('-');
                    }

                    $('#modal-start-time').text(
                        start.toLocaleTimeString('id-ID', timeOptions)
                    );

                    if (end) {
                        $('#modal-end-time').text(
                            end.toLocaleTimeString('id-ID', timeOptions)
                        );
                    } else {
                        $('#modal-end-time').text('-');
                    }

                    $('#modal-description').text(
                        event.extendedProps.description || 'Tidak ada deskripsi.'
                    );

                    $('#agenda-modal').css('display', 'flex');
                },

                eventContent: function(arg) {
                    let event = arg.event;
                    let start = event.start;
                    let end = event.end;
                    let time = '';

                    if (start) {
                        let hours = String(start.getHours()).padStart(2, '0');
                        let minutes = String(start.getMinutes()).padStart(2, '0');
                        time = `${hours}.${minutes}`;
                    }

                    let container = document.createElement('div');
                    container.classList.add('custom-event-content');
                    let isSingleDay = false;
                    if (start && end) {
                        isSingleDay =
                            start.toDateString() === end.toDateString();
                    }

                    if (!end) {
                        isSingleDay = true;
                    }

                    if (isSingleDay) {

                        let dot = document.createElement('span');
                        dot.classList.add('custom-event-dot');

                        container.appendChild(dot);
                    }

                    let timeElement = document.createElement('span');
                    timeElement.classList.add('custom-event-time');
                    timeElement.textContent = time;

                    container.appendChild(timeElement);

                    let separator = document.createElement('span');
                    separator.classList.add('custom-event-separator');
                    separator.textContent = ' | ';

                    container.appendChild(separator);

                    let titleElement = document.createElement('span');
                    titleElement.classList.add('custom-event-title');
                    titleElement.textContent = event.title;

                    container.appendChild(titleElement);
                    return {
                        domNodes: [container]
                    };
                }
            }); 
        
            calendar.render(); 

            $('#modal-close').click(function () {
                $('#agenda-modal').hide();
            });

            $('#modal-close-btn').click(function () {
                $('#agenda-modal').hide();
            });

            $('#agenda-modal').click(function (event) {

                if (event.target === this) {
                    $(this).hide();
                }

            });
        
            // Fungsi fetch data agenda dari server 
            function fetchAgenda(keyword = '') {
            // Tampilkan loading
            $('#loading').show();
            $('#search-result-message').hide().text('');

            $.ajax({
                url: '/agenda/data',
                method: 'GET',
                data: {
                    q: keyword
                },

                success: function (response) {
                    if (response.code === 200) {
                        calendar.removeAllEvents();
                        calendar.addEventSource(response.data);

                         if (keyword !== '' && response.data.length === 0) {
                            $('#search-result-message')
                                .text('Tidak ada agenda ditemukan.')
                                .show();
                        }

                        // Jika ada hasil pencarian
                        if (response.data.length > 0 && keyword !== '') {

                            // Ambil agenda pertama
                            let firstAgenda = response.data[0];

                            // Pindahkan kalender ke tanggal agenda
                            calendar.gotoDate(firstAgenda.start);
                        }
                    }
                },

                error: function (xhr, status, error) {
                    console.error(
                        'Gagal memuat data agenda:',
                        error
                    );
                },

                complete: function () {
                    // Sembunyikan loading setelah request selesai
                    $('#loading').hide();
                }
            });
        }
        
            // Listener tombol pencarian 
            $('#search-btn').click(function () { 
                let keyword = $('#search').val(); 
                fetchAgenda(keyword); 
            }); 
        
            // Load data awal 
            fetchAgenda(); 
        });
    </script>
</body> 
</html>