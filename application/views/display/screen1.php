<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Antrian - RSUD RA. Kartini Jepara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        html {
            height: 100vh;
            overflow: hidden;
        }
        
        body {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            margin: 0;
            padding: 0;
            height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow: hidden;
        }
        
        .display-container {
            display: grid;
            grid-template-columns: 2fr 1fr;
            grid-template-rows: auto 1fr auto;
            height: 100vh;
            gap: 15px;
            padding: 15px;
            box-sizing: border-box;
        }
        
        .header {
            grid-column: 1 / -1;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }
        
        .company-logo {
            width: 80px;
            height: 80px;
            background: #3498db;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
            color: white;
            font-size: 2rem;
        }
        
        .company-name {
            font-size: 2.5rem;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .company-subtitle {
            font-size: 1.5rem;
            color: #7f8c8d;
        }
        
        .main-content {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .current-calls {
            margin-bottom: 40px;
        }
        
        .section-title {
            font-size: 2rem;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 25px;
            text-align: center;
            border-bottom: 4px solid #3498db;
            padding-bottom: 15px;
        }
        
        .current-call-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }
        
        .current-call-item {
            background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
            color: white;
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(39, 174, 96, 0.3);
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.02); }
            100% { transform: scale(1); }
        }
        
        .current-ticket-number {
            font-size: 4rem;
            font-weight: bold;
            margin-bottom: 15px;
        }
        
        .current-loket {
            font-size: 2rem;
            opacity: 0.9;
        }
        
        .recent-calls {
            margin-bottom: 40px;
        }
        
        .recent-calls-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        
        .recent-call-item {
            background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
            color: white;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(243, 156, 18, 0.3);
        }
        
        .recent-ticket-number {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .recent-loket {
            font-size: 1.2rem;
            opacity: 0.9;
        }
        
        .sidebar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        
        .video-container {
            background: #000;
            border-radius: 15px;
            overflow: hidden;
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
        }
        
        .video-placeholder {
            text-align: center;
            padding: 40px;
        }
        
        .video-placeholder i {
            font-size: 3rem;
            margin-bottom: 15px;
            opacity: 0.7;
        }
        
        .running-text-container {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            color: white;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.3);
        }
        
        .running-text {
            font-size: 1.3rem;
            font-weight: bold;
            white-space: nowrap;
            overflow: hidden;
            animation: marquee 30s linear infinite;
        }
        
        @keyframes marquee {
            0% { transform: translateX(100%); }
            100% { transform: translateX(-100%); }
        }
        
        .footer {
            grid-column: 1 / -1;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }
        
        .datetime {
            font-size: 1.5rem;
            color: #2c3e50;
            font-weight: bold;
        }
        
        .no-calls {
            text-align: center;
            color: #6c757d;
            font-style: italic;
            padding: 60px;
            font-size: 1.5rem;
        }
        
        @media (max-width: 1200px) {
            .display-container {
                grid-template-columns: 1fr;
                grid-template-rows: auto auto 1fr auto;
            }
            
            .sidebar {
                order: 3;
            }
            
            .main-content {
                order: 2;
            }
        }
    </style>
</head>
<body>
    <div class="display-container">
        <!-- Header -->
        <div class="header">
            <div class="company-logo">
                <i class="fas fa-hospital-alt"></i>
            </div>
            <div class="company-name">
                ANTRIAN TPPRJ RSUD RA. KARTINI
            </div>
            <div class="company-subtitle">
                KABUPATEN JEPARA
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Current Calls -->
            <div class="current-calls">
                <div class="section-title">
                    <i class="fas fa-bell me-2"></i>
                    SEDANG DIPANGGIL
                </div>
                <div class="current-call-grid" id="currentCallsGrid">
                    <!-- Will be populated by JavaScript -->
                </div>
            </div>

            <!-- Recent Calls -->
            <div class="recent-calls">
                <div class="section-title">
                    <i class="fas fa-history me-2"></i>
                    TIKET TERBARU DIPANGGIL
                </div>
                <div class="recent-calls-grid" id="recentCallsGrid">
                    <!-- Will be populated by JavaScript -->
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="sidebar">
            <!-- Video Container -->
            <div class="video-container">
                <div class="video-placeholder">
                    <i class="fas fa-video"></i>
                    <div>Video RSUD Kartini</div>
                    <div style="font-size: 0.9rem; opacity: 0.7;">Autoplay</div>
                </div>
            </div>

            <!-- Running Text -->
            <div class="running-text-container">
                <div class="running-text" id="runningText">
                    <!-- Will be populated by JavaScript -->
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="datetime" id="currentDateTime">
                <!-- Will be populated by JavaScript -->
            </div>
        </div>
    </div>

    <!-- Include New Queue TTS System -->
        <script src="<?= base_url('assets/js/queue-tts.js') ?>"></script>
        <script src="<?= base_url('assets/js/announcement-manager.js') ?>"></script>
    
    <script>
        // Initialize QueueTTS system and AnnouncementManager
        let queueTTS;
        let announcementManager;
        let lastAnnouncedTickets = new Set();
        
        // Initialize TTS and AnnouncementManager when page loads
        document.addEventListener('DOMContentLoaded', function() {
            queueTTS = new QueueTTS();
            
            // Initialize centralized announcement manager
            if (typeof AnnouncementManager !== 'undefined') {
                announcementManager = new AnnouncementManager();
                console.log('Screen1 AnnouncementManager initialized - Centralized queue system active');
            }
            
            console.log('Screen1 initialized with centralized announcement queue (rate 0.8)');
        });
        
        function updateDateTime() {
            const now = new Date();
            const dateStr = now.toLocaleDateString('id-ID', { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            });
            const timeStr = now.toLocaleTimeString('id-ID', { 
                hour: '2-digit', 
                minute: '2-digit', 
                second: '2-digit' 
            });
            
            document.getElementById('currentDateTime').textContent = 
                `${dateStr} | ${timeStr}`;
        }
        
        function updateCurrentCalls() {
            fetch('<?= base_url('display/get_display_data') ?>')
                .then(response => response.json())
                .then(data => {
                    console.log('Screen1 received data:', data);
                    if (data.success) {
                        // Process current call for announcement
                        if (data.data.current_call) {
                            checkAndAnnounceNewTicket(data.data.current_call);
                        }
                        
                        // Update grids with loket status data
                        const servingTickets = data.data.loket_status.filter(loket => loket.status === 'serving');
                        updateCurrentCallsGrid(servingTickets);
                        updateRecentCallsGrid(data.data.loket_status.slice(0, 6)); // Recent 6 calls
                    }
                })
                .catch(error => console.error('Error updating data:', error));
        }
        
        function updateCurrentCallsGrid(servingTickets) {
            const grid = document.getElementById('currentCallsGrid');
            grid.innerHTML = '';
            
            if (servingTickets.length === 0) {
                grid.innerHTML = '<div class="no-calls">Belum ada tiket yang dipanggil</div>';
                return;
            }
            
            servingTickets.forEach(ticket => {
                const item = document.createElement('div');
                item.className = 'current-call-item';
                item.innerHTML = `
                    <div class="current-ticket-number">${ticket.nomor_antrian_str}</div>
                    <div class="current-loket">Loket ${ticket.nomor_loket}</div>
                `;
                grid.appendChild(item);
            });
        }
        
        function updateRecentCallsGrid(recentCalls) {
            const grid = document.getElementById('recentCallsGrid');
            grid.innerHTML = '';
            
            if (recentCalls.length === 0) {
                grid.innerHTML = '<div class="no-calls">Belum ada riwayat panggilan</div>';
                return;
            }
            
            recentCalls.forEach(call => {
                const item = document.createElement('div');
                item.className = 'recent-call-item';
                item.innerHTML = `
                    <div class="recent-ticket-number">${call.ticket_no}</div>
                    <div class="recent-loket">${call.loket_no}</div>
                `;
                grid.appendChild(item);
            });
        }
        
        function updateRunningText() {
            fetch('<?= base_url('display/get_settings') ?>')
                .then(response => response.json())
                .then(settings => {
                    if (settings.running_text) {
                        document.getElementById('runningText').textContent = settings.running_text;
                    }
                })
                .catch(error => console.error('Error updating settings:', error));
        }
        
        // Update datetime every second
        setInterval(updateDateTime, 1000);
        
        // Update queue data every 2 seconds
        setInterval(updateCurrentCalls, 2000);
        
        // Update running text every 10 seconds
        setInterval(updateRunningText, 10000);
        
        // TTS functionality for screen1 display
        let lastAnnouncedTickets = new Set();
        
        function checkAndAnnounceNewTicket(ticket) {
            // Create unique key including time for better detection
            const ticketKey = `${ticket.nomor_antrian_str || ticket.ticket_no}_${ticket.nomor_loket || ticket.loket_no}_${ticket.jam_panggil || Date.now()}`;
            
            if (!lastAnnouncedTickets.has(ticketKey)) {
                console.log('New ticket detected for announcement:', ticket.nomor_antrian_str || ticket.ticket_no, 'at loket', ticket.nomor_loket || ticket.loket_no);
                lastAnnouncedTickets.add(ticketKey);
                
                // Clean up old announcements to prevent memory issues
                if (lastAnnouncedTickets.size > 50) {
                    const oldKeys = Array.from(lastAnnouncedTickets).slice(0, 25);
                    oldKeys.forEach(key => lastAnnouncedTickets.delete(key));
                }
                
                setTimeout(() => {
                    announceTicket(ticket);
                }, 500);
            }
        }
        
        function announceTicket(ticketData) {
            console.log('🎯 SCREEN1 TTS ANNOUNCEMENT:', ticketData.nomor_antrian_str || ticketData.ticket_no);
            
            const ticketNo = ticketData.nomor_antrian_str || ticketData.ticket_no;
            const loketNo = ticketData.nomor_loket || ticketData.loket_no;

            if (!ticketNo || !loketNo) {
                console.log('❌ Invalid data for announcement:', { ticketNo, loketNo });
                return;
            }

            // Direct TTS announcement (simple and reliable)
            if (queueTTS) {
                console.log('🔊 SCREEN1 Starting TTS for:', ticketNo, '→ Loket', loketNo);
                const success = queueTTS.announceTicket(ticketNo, loketNo);
                if (success) {
                    console.log('✅ SCREEN1 TTS SUCCESS:', ticketNo, '→ Loket', loketNo);
                } else {
                    console.log('❌ SCREEN1 TTS FAILED for:', ticketNo);
                }
            } else {
                console.log('❌ QueueTTS not available - initializing...');
                // Try to reinitialize TTS
                try {
                    queueTTS = new QueueTTS();
                    console.log('🔄 SCREEN1 QueueTTS reinitialized');
                    const success = queueTTS.announceTicket(ticketNo, loketNo);
                    if (success) {
                        console.log('✅ SCREEN1 TTS SUCCESS after reinit:', ticketNo, '→ Loket', loketNo);
                    }
                } catch (error) {
                    console.error('❌ SCREEN1 Failed to reinitialize TTS:', error);
                }
            }
        }

        // Initial load
        updateDateTime();
        updateCurrentCalls();
        updateRunningText();
    </script>
</body>
</html>
