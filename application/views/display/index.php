<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Antrian - RSUD RA. Kartini Jepara</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #1976d2;
            --secondary-color: #388e3c;
            --accent-color: #f57c00;
            --success-color: #4caf50;
            --warning-color: #ff9800;
            --danger-color: #f44336;
            --text-primary: #212121;
            --text-secondary: #757575;
            --background-primary: #ffffff;
            --background-secondary: #f5f5f5;
            --border-color: #e0e0e0;
            --shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            height: 100vh;
            overflow: hidden;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--background-primary);
            color: var(--text-primary);
            overflow: hidden;
            margin: 0;
            padding: 0;
            height: 100vh;
            width: 100vw;
        }

        /* Header Styles - Hidden for fullscreen */
        .header {
            display: none;
        }

        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.02) 0%, rgba(59, 130, 246, 0.01) 100%);
            opacity: 1;
        }

        .header-content {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1.5rem;
            padding: 0 1rem;
        }
        
        .header-logo {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: all 0.3s ease;
            cursor: pointer;
            overflow: hidden;
        }

        .header-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: all 0.3s ease;
        }
        
        .header-logo:hover {
            transform: scale(1.05);
        }
        
        .header-logo i {
            transition: all 0.3s ease;
            display: none;
            font-size: 2.5rem;
            color: var(--primary-color);
        }

        .header-logo img[style*="display: none"] + i {
            display: flex !important;
        }

        .header-text {
            text-align: center;
        }
        
        .header h1 {
            color: var(--primary-color);
            font-weight: 800;
            font-size: 1.3rem;
            margin-bottom: 0.1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .header .subtitle {
            color: var(--neutral-gray);
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }



        /* Main Content - Fullscreen */
        .main-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            grid-template-rows: auto auto;
            gap: 10px;
            padding: 10px;
            height: 100vh;
            margin: 0;
            align-items: start;
            width: 100%;
            box-sizing: border-box;
        }

        /* Left Column - Queue Info */
        .queue-info-column {
            display: flex;
            flex-direction: column;
            gap: 15px;
            align-self: stretch;
            width: 100%;
            height: 100%;
            grid-row: 1;
            grid-column: 1;
        }

        /* Right Column - Video */
        .video-column {
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            align-items: stretch;
            gap: 15px;
            width: 100%;
            height: 100%;
            grid-row: 1;
            grid-column: 2;
        }

        /* Current Call Section */
        .current-call-section {
            background: var(--background-primary);
            border-radius: 15px;
            padding: 25px;
            box-shadow: var(--shadow);
            border: 3px solid var(--primary-color);
            text-align: center;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            flex: 1;
        }

        .section-title {
            font-size: 24px;
            font-weight: 800;
            color: var(--primary-color);
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }
        
        .section-title i {
            font-size: 28px;
        }

        .current-call-display {
            background: var(--background-primary);
            color: var(--text-primary);
            padding: 35px;
            border-radius: 15px;
            margin-bottom: 15px;
            box-shadow: var(--shadow);
            height: calc(100% - 60px);
            display: flex;
            flex-direction: column;
            justify-content: center;
            border: 2px solid var(--primary-color);
        }

        .ticket-number {
            font-size: 350px;
            font-weight: 900;
            margin-bottom: 35px;
            letter-spacing: 5px;
            color: var(--primary-color);
            font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 0.8;
        }

        .service-name {
            font-size: 100px;
            margin-bottom: 30px;
            opacity: 0.9;
            font-weight: 600;
            line-height: 1.1;
        }

        .loket-info {
            font-size: 90px;
            opacity: 0.9;
            font-weight: 700;
            margin-top: 25px;
        }
        
        .loket-info i {
            font-size: 74px;
            margin-right: 18px;
        }

        .no-current-call {
            background: var(--background-secondary);
            color: var(--text-secondary);
            padding: 40px;
            border-radius: 15px;
            font-size: 18px;
            font-style: italic;
        }

        /* Video Section */
        .video-section {
            background: var(--background-primary);
            border-radius: 15px;
            padding: 25px;
            box-shadow: var(--shadow);
            border: 3px solid var(--primary-color);
            height: 100%;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .video-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 200px;
            border-radius: 6px;
            overflow: hidden;
            background: #000;
        }

        .youtube-video {
            width: 100%;
            height: 100%;
            min-height: 200px;
        }

        .youtube-video iframe {
            width: 100%;
            height: 100%;
            min-height: 200px;
            border: none;
        }

        .local-video {
            width: 100%;
            height: 100%;
            min-height: 200px;
        }

        .local-video video {
            width: 100%;
            height: 100%;
            min-height: 200px;
            object-fit: cover;
        }

        .default-video {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #666;
            text-align: center;
            padding: 20px;
        }

        .default-video i {
            font-size: 3rem;
            margin-bottom: 10px;
            opacity: 0.5;
        }

        .default-video p {
            margin: 5px 0;
            font-size: 14px;
        }

        .video-placeholder {
            width: 100%;
            height: 300px;
            background: var(--background-secondary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-secondary);
            font-size: 18px;
            text-align: center;
            flex-direction: column;
            gap: 15px;
        }

        .video-placeholder i {
            font-size: 48px;
            opacity: 0.8;
        }

        /* Loket Status Section - Full Width Below */
        .loket-status-section {
            background: #000000;
            border-radius: 12px;
            padding: 15px;
            box-shadow: var(--shadow);
            border: 2px solid #222222;
            width: 100%;
            margin-top: 15px;
            grid-column: 1 / -1;
            grid-row: 2;
            overflow: hidden;
        }

        .loket-grid {
            display: flex;
            gap: 10px;
            margin-top: 15px;
            width: 100%;
            height: auto;
            overflow: visible;
            position: relative;
        }

        .loket-grid.scrolling {
            animation: horizontalScroll 45s linear infinite;
            width: max-content;
            flex-wrap: nowrap;
        }

        .loket-grid.static {
            display: grid;
            grid-template-columns: repeat(8, 1fr);
            animation: none;
            width: 100%;
        }
        
        .loket-grid.two-rows {
            display: grid;
            grid-template-columns: repeat(10, 1fr);
            grid-template-rows: 1fr 1fr;
            animation: none;
            width: 100%;
            gap: 10px;
        }

        @keyframes horizontalScroll {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(-50%);
            }
        }

        .loket-card {
            background: #111111;
            border-radius: 10px;
            padding: 16px;
            border: 2px solid #333333;
            transition: none;
            text-align: center;
            position: relative;
            overflow: hidden;
            min-height: 100px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-width: 140px;
            width: 140px;
            height: 100px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            flex-shrink: 0;
        }

        .loket-grid.static .loket-card {
            width: 100%;
            min-width: auto;
            aspect-ratio: 1;
            transition: all 0.3s ease;
        }

        .loket-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        }

        .loket-header {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px;
            font-weight: 700;
            color: #ffffff;
            font-size: 18px;
            letter-spacing: 0.5px;
        }

        .current-ticket {
            font-size: 32px;
            font-weight: 900;
            color: #00e5ff;
            margin-bottom: 8px;
            font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            letter-spacing: 1px;
            line-height: 1.1;
        }

        .service-info {
            display: none;
        }

        /* Smooth transitions removed for seamless updates */

        /* .call-time styles removed for cleaner display */

        /* Loading & Error States */
        .loading {
            text-align: center;
            padding: 40px;
            color: var(--text-secondary);
        }

        .loading i {
            font-size: 48px;
            color: var(--primary-color);
            animation: spin 1s linear infinite;
        }

        .error {
            background: #ffebee;
            color: var(--danger-color);
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            border: 1px solid #ffcdd2;
        }

        /* Animations */
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .fade-in {
            animation: fadeIn 0.5s ease-out;
        }

        /* Responsive Design */
        @media (max-width: 1400px) {
            .loket-grid {
                grid-template-columns: repeat(8, 1fr);
                gap: 8px;
            }
        }

        @media (max-width: 1200px) {
            .main-content {
                grid-template-columns: 1fr;
                gap: 15px;
                padding: 15px;
            }
            
            .queue-info-column {
                order: 1;
            }
            
            .video-column {
                order: 2;
            }
            
            .loket-grid {
                grid-template-columns: repeat(8, 1fr);
                gap: 6px;
            }
        }

        @media (max-width: 768px) {
            .loket-grid {
                grid-template-columns: repeat(4, 1fr);
                gap: 6px;
                margin-top: 12px;
            }

            .loket-card {
                padding: 12px;
                min-height: 80px;
                aspect-ratio: 1;
            }

            .loket-header {
                font-size: 14px;
                margin-bottom: 8px;
            }

            .current-ticket {
                font-size: 20px;
                margin-bottom: 6px;
            }

            .service-info {
                font-size: 12px;
            }
        }

        @media (max-width: 480px) {
            .loket-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 4px;
            }

            .loket-card {
                padding: 10px;
                min-height: 70px;
            }

            .loket-header {
                font-size: 12px;
                margin-bottom: 6px;
            }

            .current-ticket {
                font-size: 16px;
                margin-bottom: 4px;
            }

            .service-info {
                font-size: 10px;
            }
        }
            .header {
                padding: 0.5rem 0;
            }

            .header-content {
                gap: 0.8rem;
                padding: 0 0.6rem;
            }

            .header-logo {
                width: 40px;
                height: 40px;
            }

            .header h1 {
                font-size: 1.1rem;
            }

            .header .subtitle {
                font-size: 0.7rem;
            }

            .main-content {
                padding: 8px;
                gap: 8px;
                height: 100vh;
            }

            .section-title {
                font-size: 20px;
            }
            
            .section-title i {
                font-size: 22px;
            }

            .ticket-number {
                font-size: 48px;
            }

            .service-name {
                font-size: 22px;
            }

            .loket-info {
                font-size: 18px;
            }
            
            .loket-info i {
                font-size: 20px;
            }

            .main-content {
                padding: 10px;
                height: 100vh;
            }

            /* .call-time responsive styles removed */

            .video-container {
                max-width: 100%;
            }

            .video-placeholder {
                height: 200px;
                font-size: 16px;
            }

            .video-placeholder i {
                font-size: 36px;
            }


        }



    </style>
</head>
<body>


    <!-- Header -->
    <div class="header">
        <div class="header-content">
            <div class="header-logo">
                <img src="<?= base_url('assets/images/logo-rsud.jpg') ?>" alt="Logo RSUD RA. Kartini Jepara" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <i class="fas fa-hospital-alt"></i>
            </div>
                            <div class="header-text">
                <h1>RSUD RA. KARTINI JEPARA</h1>
                <div class="subtitle">SISTEM ANTRIAN DIGITAL TPPRJ</div>
                </div>
        </div>
        </div>


    <!-- Main Content -->
    <main class="main-content">
        <!-- Left Column - Queue Info -->
        <div class="queue-info-column">
            <!-- Current Call Section -->
            <section class="current-call-section">
                <h2 class="section-title">
                    <i class="fas fa-bullhorn"></i>
                    STATUS DIPANGGIL
                </h2>
                <div id="current-call-display" class="current-call-display">
                    <div class="loading">
                        <i class="fas fa-spinner"></i>
                        <p>Memuat data...</p>
                    </div>
                </div>
            </section>
        </div>

                    <!-- Right Column - Video -->
            <div class="video-column">
                <!-- Video Section -->
                <div class="video-section">
                    <div class="video-container">
                        <?php if ($is_youtube && $video_url): ?>
                            <!-- YouTube Video -->
                            <div class="youtube-video">
                                <iframe 
                                    src="<?= $video_url ?>" 
                                    frameborder="0" 
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                    allowfullscreen>
                                </iframe>
                            </div>
                        <?php elseif ($video_url && (strpos($video_url, 'assets/') === 0 || strpos($video_url, '/') === 0)): ?>
                            <!-- Local Video -->
                            <div class="local-video">
                                <video autoplay muted loop controls>
                                    <source src="<?= base_url($video_url) ?>" type="video/mp4">
                                    Browser Anda tidak mendukung tag video.
                                </video>
                            </div>
                        <?php else: ?>
                            <!-- Default Video -->
                            <div class="default-video">
                                <i class="fas fa-video-slash"></i>
                                <p>Video tidak tersedia</p>
                                <p style="font-size: 12px; opacity: 0.7;">Silakan atur URL video di pengaturan</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        <!-- Loket Status Section - Full Width Below -->
        <section class="loket-status-section">
            <h2 class="section-title">
                <i class="fas fa-desktop"></i>
                STATUS LOKET
            </h2>
            <div class="loket-grid" id="loket-grid">
                <!-- Loket cards akan di-generate secara dinamis -->
            </div>
        </section>
    </main>

    <!-- Include New Queue TTS System -->
        <script src="<?= base_url('assets/js/queue-tts.js') ?>"></script>
        <script src="<?= base_url('assets/js/announcement-manager.js') ?>"></script>
    
    <script>
        class DisplaySystem {
            constructor() {
                this.apiUrl = '<?= base_url("display/get_display_data") ?>';
                this.autoReloadInterval = null;
                this.isAutoReloadEnabled = true;
                this.reloadInterval = 2000; // 2 seconds untuk real-time update yang lebih cepat
                this.lastAnnouncedTickets = new Set();
                this.debugMode = true; // Enable detailed logging
                
                // Initialize new QueueTTS system - TTS ONLY works on display
                this.queueTTS = new QueueTTS();
                
                // Initialize centralized announcement manager
                this.announcementManager = null;
                this.initAnnouncementManager();
                
                console.log('DisplaySystem initialized with centralized announcement queue (rate 0.8)');
                this.init();
            }

            /**
             * Initialize announcement manager
             */
            initAnnouncementManager() {
                if (typeof AnnouncementManager !== 'undefined') {
                    this.announcementManager = new AnnouncementManager();
                    console.log('✅ DisplaySystem: Centralized AnnouncementManager initialized');
                } else {
                    // Retry after a short delay
                    setTimeout(() => this.initAnnouncementManager(), 100);
                }
            }

            init() {
                console.log('Initializing display system...');
                this.loadData();
                this.startAutoReload();
                this.initVideo();
            }

            initVideo() {
                // Check if it's YouTube video or local video
                const youtubeVideo = document.getElementById('youtube-video');
                const localVideo = document.getElementById('info-video');
                
                if (youtubeVideo) {
                    // YouTube video handling
                    console.log('YouTube video detected');
                    youtubeVideo.addEventListener('load', () => {
                        console.log('YouTube video loaded successfully');
                    });
                } else if (localVideo) {
                    // Local video handling
                    console.log('Local video detected');
                    localVideo.volume = 0; // Set video volume to 0 (muted) for autoplay
                    
                    // Handle video errors
                    localVideo.addEventListener('error', (e) => {
                        console.error('Video error:', e);
                        this.showVideoError();
                    });
                    
                    // Handle video load
                    localVideo.addEventListener('loadeddata', () => {
                        console.log('Local video loaded successfully');
                    });
                    
                    // Auto-restart video when it ends
                    localVideo.addEventListener('ended', () => {
                        localVideo.currentTime = 0;
                        localVideo.play().catch(e => console.log('Auto-restart failed:', e));
                    });
                }
            }

            showVideoError() {
                const videoContainer = document.querySelector('.video-container');
                if (videoContainer) {
                    videoContainer.innerHTML = `
                        <div class="video-placeholder">
                            <i class="fas fa-exclamation-triangle"></i>
                            <p>Video tidak dapat dimuat</p>
                            <p style="font-size: 14px; opacity: 0.8;">Periksa file video atau koneksi internet</p>
                        </div>
                    `;
                }
            }

            showYouTubeError() {
                const videoContainer = document.querySelector('.video-container');
                if (videoContainer) {
                    videoContainer.innerHTML = `
                        <div class="video-placeholder">
                            <i class="fas fa-exclamation-triangle"></i>
                            <p>YouTube video tidak dapat dimuat</p>
                            <p style="font-size: 14px; opacity: 0.8;">Periksa koneksi internet atau URL video</p>
                        </div>
                    `;
                }
            }

            async loadData() {
                try {
                    console.log('Loading display data...', new Date().toLocaleTimeString());
                    const response = await fetch('<?= base_url('display/get_display_data') ?>');
                    
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    
                    const result = await response.json();
                    console.log('API Response received:', new Date().toLocaleTimeString());
                    
                    if (result.success) {
                        console.log('Data structure:', {
                            current_call: result.data.current_call ? result.data.current_call.nomor_antrian_str : 'None',
                            loket_count: result.data.loket_status ? result.data.loket_status.length : 0,
                            serving_lokets: result.data.loket_status ? result.data.loket_status.filter(l => l.status === 'serving').length : 0
                        });
                        this.updateDisplay(result.data);
                    } else {
                        this.showError('Gagal memuat data: ' + (result.error || 'Unknown error'));
                    }
                } catch (error) {
                    console.error('Error loading data:', error);
                    this.showError('Gagal memuat data: ' + error.message);
                    // Retry after a short delay on error
                    setTimeout(() => {
                        if (this.isAutoReloadEnabled) {
                            this.loadData();
                        }
                    }, 5000);
                }
            }

            updateDisplay(data) {
                console.log('Updating display with data:', data);
                this.updateCurrentCall(data.current_call);
                this.generateLoketCards(data.jumlah_loket);
                this.updateLoketStatus(data.loket_status);
            }

            updateCurrentCall(currentCall) {
                const container = document.getElementById('current-call-display');
                console.log('Updating current call:', currentCall);
                
                // Check for new ticket to announce
                if (currentCall && currentCall.nomor_antrian_str) {
                    this.checkAndAnnounceNewTicket(currentCall);
                }
                
                // Check if content exists
                let ticketElement = container.querySelector('.ticket-number');
                let serviceElement = container.querySelector('.service-name');
                let loketElement = container.querySelector('.loket-info');
                
                if (!currentCall || !currentCall.nomor_antrian_str) {
                    // Only update if content is different
                    if (!container.querySelector('.no-current-call')) {
                        container.innerHTML = `
                            <div class="no-current-call">
                                <i class="fas fa-info-circle"></i>
                                <p>Tidak ada antrian yang sedang dipanggil</p>
                            </div>
                        `;
                    }
                    return;
                }

                // If elements don't exist, create them
                if (!ticketElement || !serviceElement || !loketElement) {
                    container.innerHTML = `
                        <div>
                            <div class="ticket-number">${currentCall.nomor_antrian_str}</div>
                            <div class="service-name">${currentCall.keterangan || currentCall.service_name || 'Layanan'}</div>
                            <div class="loket-info">
                                <i class="fas fa-desktop"></i>
                                Loket ${currentCall.nomor_loket || 'N/A'}
                            </div>
                        </div>
                    `;
                } else {
                    // Update existing elements smoothly without recreation
                    const newTicketText = currentCall.nomor_antrian_str;
                    const newServiceText = currentCall.keterangan || currentCall.service_name || 'Layanan';
                    const newLoketText = `Loket ${currentCall.nomor_loket || 'N/A'}`;
                    
                    // Only update if content has changed
                    if (ticketElement.textContent !== newTicketText) {
                        ticketElement.textContent = newTicketText;
                    }
                    if (serviceElement.textContent !== newServiceText) {
                        serviceElement.textContent = newServiceText;
                    }
                    if (loketElement.textContent !== newLoketText) {
                        loketElement.innerHTML = `<i class="fas fa-desktop"></i> ${newLoketText}`;
                    }
                }
            }

            updateLoketStatus(loketStatus) {
                console.log('Updating loket status:', loketStatus);
                
                if (!loketStatus || !Array.isArray(loketStatus)) {
                    console.log('No loket status data, keeping current display');
                    return;
                }

                // Update each loket with data (no reset needed for smooth update)
                loketStatus.forEach(loket => {
                    const loketCard = document.querySelector(`[data-loket="${loket.nomor_loket}"]`);
                    if (loketCard) {
                        this.updateLoketCard(loketCard, loket);
                    } else {
                        console.warn(`Loket card not found for loket ${loket.nomor_loket}`);
                    }
                });
                
                // Only reset cards that don't have data in current update
                const loketGrid = document.getElementById('loket-grid');
                if (loketGrid) {
                    const allCards = loketGrid.querySelectorAll('.loket-card');
                    const updatedLokets = loketStatus.map(l => l.nomor_loket.toString());
                    
                    allCards.forEach(card => {
                        const loketNumber = card.getAttribute('data-loket');
                        if (!updatedLokets.includes(loketNumber)) {
                            // Only reset cards that weren't in the update
                            const currentTicket = card.querySelector('.current-ticket');
                            const serviceInfo = card.querySelector('.service-info');
                            
                            if (currentTicket && serviceInfo) {
                                if (currentTicket.textContent !== '-') {
                                    currentTicket.textContent = '-';
                                }
                                if (serviceInfo.textContent !== '-') {
                                    serviceInfo.textContent = '-';
                                }
                            }
                        }
                    });
                }
            }

            updateLoketCard(loketCard, loketData) {
                console.log('Updating loket card:', loketData);
                
                const currentTicket = loketCard.querySelector('.current-ticket');
                const serviceInfo = loketCard.querySelector('.service-info');

                if (!currentTicket || !serviceInfo) {
                    console.error('Required elements not found in loket card');
                    return;
                }

                // Prepare new content
                const newTicketText = loketData.nomor_antrian_str || '-';
                const newServiceText = '';
                
                // Only update if content has changed
                if (currentTicket.textContent !== newTicketText) {
                    currentTicket.textContent = newTicketText;
                }
                
                if (serviceInfo.textContent !== newServiceText) {
                    serviceInfo.textContent = newServiceText;
                }
                
                // Remove any existing animation classes to avoid accumulation
                loketCard.classList.remove('fade-in');
            }

            generateLoketCards(jumlahLoket) {
                console.log('Generating loket cards for', jumlahLoket, 'lokets');
                const loketGrid = document.getElementById('loket-grid');
                if (!loketGrid) {
                    console.error('Loket grid not found');
                    return;
                }

                // Clear existing cards
                loketGrid.innerHTML = '';

                // Determine layout type
                if (jumlahLoket <= 8) {
                    // Single row for 8 or fewer lokets
                    loketGrid.className = 'loket-grid static';
                    
                    for (let i = 1; i <= jumlahLoket; i++) {
                        const loketCard = document.createElement('div');
                        loketCard.className = 'loket-card';
                        loketCard.setAttribute('data-loket', i);
                        
                        loketCard.innerHTML = `
                            <div class="loket-header">LOKET ${i}</div>
                            <div class="current-ticket">-</div>
                            <div class="service-info">-</div>
                        `;
                        
                        loketGrid.appendChild(loketCard);
                    }
                    
                    console.log('Generated', jumlahLoket, 'loket cards in single row');
                    
                } else if (jumlahLoket <= 20) {
                    // Two rows for 9-20 lokets: 10 horizontal, 2 vertical
                    loketGrid.className = 'loket-grid two-rows';
                    
                    // First row: Lokets 1-10
                    for (let i = 1; i <= 10; i++) {
                        const loketCard = document.createElement('div');
                        loketCard.className = 'loket-card';
                        loketCard.setAttribute('data-loket', i);
                        loketCard.style.gridRow = '1';
                        loketCard.style.gridColumn = i;
                        
                        loketCard.innerHTML = `
                            <div class="loket-header">LOKET ${i}</div>
                            <div class="current-ticket">-</div>
                            <div class="service-info">-</div>
                        `;
                        
                        loketGrid.appendChild(loketCard);
                    }
                    
                    // Second row: Lokets 11+
                    for (let i = 11; i <= jumlahLoket; i++) {
                        const loketCard = document.createElement('div');
                        loketCard.className = 'loket-card';
                        loketCard.setAttribute('data-loket', i);
                        loketCard.style.gridRow = '2';
                        loketCard.style.gridColumn = (i - 10); // Position in second row
                        
                        loketCard.innerHTML = `
                            <div class="loket-header">LOKET ${i}</div>
                            <div class="current-ticket">-</div>
                            <div class="service-info">-</div>
                        `;
                        
                        loketGrid.appendChild(loketCard);
                    }
                    
                    console.log('Generated', jumlahLoket, 'loket cards in two rows (10 horizontal, 2 vertical)');
                    
                } else {
                    // Scrolling for more than 20 lokets
                    loketGrid.className = 'loket-grid scrolling';
                    
                    // Create first set of cards
                    for (let i = 1; i <= jumlahLoket; i++) {
                        const loketCard = document.createElement('div');
                        loketCard.className = 'loket-card';
                        loketCard.setAttribute('data-loket', i);
                        
                        loketCard.innerHTML = `
                            <div class="loket-header">LOKET ${i}</div>
                            <div class="current-ticket">-</div>
                            <div class="service-info">-</div>
                        `;
                        
                        loketGrid.appendChild(loketCard);
                    }
                    
                    // Create duplicate set for seamless loop
                    for (let i = 1; i <= jumlahLoket; i++) {
                        const loketCard = document.createElement('div');
                        loketCard.className = 'loket-card';
                        loketCard.setAttribute('data-loket', i);
                        
                        loketCard.innerHTML = `
                            <div class="loket-header">LOKET ${i}</div>
                            <div class="current-ticket">-</div>
                            <div class="service-info">-</div>
                        `;
                        
                        loketGrid.appendChild(loketCard);
                    }
                    
                    console.log('Generated', jumlahLoket, 'loket cards with scrolling');
                }
            }

            resetAllLoketCards() {
                const loketGrid = document.getElementById('loket-grid');
                if (!loketGrid) return;

                const loketCards = loketGrid.querySelectorAll('.loket-card');
                loketCards.forEach(card => {
                    const currentTicket = card.querySelector('.current-ticket');
                    const serviceInfo = card.querySelector('.service-info');

                    if (currentTicket && serviceInfo) {
                        currentTicket.textContent = '-';
                        serviceInfo.textContent = '-';
                        card.classList.remove('fade-in');
                    }
                });
            }

            getStatusText(status) {
                const statusMap = {
                    'waiting': 'Menunggu',
                    'called': 'Dipanggil',
                    'serving': 'Dilayani',
                    'completed': 'Selesai',
                    'cancelled': 'Dibatalkan'
                };
                return statusMap[status] || 'Tidak Diketahui';
            }

            formatTime(timeString) {
                if (!timeString) return 'N/A';
                const date = new Date(timeString);
                return date.toLocaleTimeString('id-ID', { 
                    hour: '2-digit', 
                    minute: '2-digit' 
                });
            }

            showError(message) {
                console.error('Display error:', message);
                const errorHtml = `
                    <div class="error">
                        <i class="fas fa-exclamation-triangle"></i>
                        <p>${message}</p>
                    </div>
                `;
                
                // Show error in current call section
                const currentCallDisplay = document.getElementById('current-call-display');
                if (currentCallDisplay) {
                    currentCallDisplay.innerHTML = errorHtml;
                }
            }

            // TTS functionality for display announcements
            checkAndAnnounceNewTicket(currentCall) {
                if (!currentCall || !currentCall.nomor_antrian_str) {
                    if (this.debugMode) console.log('No current call data for announcement');
                    return;
                }
                
                // Create unique key for this announcement
                const ticketKey = `${currentCall.nomor_antrian_str}_${currentCall.nomor_loket}_${currentCall.jam_panggil || 'no_time'}`;
                
                if (this.debugMode) {
                    console.log('Checking ticket for announcement:', {
                        ticket: currentCall.nomor_antrian_str,
                        loket: currentCall.nomor_loket,
                        jam_panggil: currentCall.jam_panggil,
                        ticketKey: ticketKey,
                        alreadyAnnounced: this.lastAnnouncedTickets.has(ticketKey)
                    });
                }
                
                // Check if this is a new ticket that needs announcement
                if (!this.lastAnnouncedTickets.has(ticketKey)) {
                    console.log('🔊 NEW TICKET FOR ANNOUNCEMENT:', currentCall.nomor_antrian_str, 'at loket', currentCall.nomor_loket);
                    this.lastAnnouncedTickets.add(ticketKey);
                    
                    // Clean up old announcements to prevent memory issues
                    if (this.lastAnnouncedTickets.size > 50) {
                        const oldKeys = Array.from(this.lastAnnouncedTickets).slice(0, 25);
                        oldKeys.forEach(key => this.lastAnnouncedTickets.delete(key));
                    }
                    
                    // Immediate announcement for better responsiveness
                    setTimeout(() => {
                        this.announceTicket(currentCall);
                    }, 200);
                } else {
                    if (this.debugMode) console.log('Ticket already announced:', ticketKey);
                }
            }

            announceTicket(ticketData) {
                console.log('🎯 TTS ANNOUNCEMENT:', ticketData.nomor_antrian_str);
                
                const ticketNo = ticketData.nomor_antrian_str;
                const loketNo = ticketData.nomor_loket;

                if (!ticketNo || !loketNo) {
                    console.log('❌ Invalid ticket data for announcement:', ticketData);
                    return;
                }

                // Direct TTS announcement (simple and reliable)
                if (this.queueTTS) {
                    console.log('🔊 Starting TTS for:', ticketNo, '→ Loket', loketNo);
                    const success = this.queueTTS.announceTicket(ticketNo, loketNo);
                    if (success) {
                        console.log('✅ TTS SUCCESS:', ticketNo, '→ Loket', loketNo);
                    } else {
                        console.log('❌ TTS FAILED for:', ticketNo);
                    }
                } else {
                    console.log('❌ QueueTTS not available - initializing...');
                    // Try to reinitialize TTS
                    try {
                        this.queueTTS = new QueueTTS();
                        console.log('🔄 QueueTTS reinitialized');
                        const success = this.queueTTS.announceTicket(ticketNo, loketNo);
                        if (success) {
                            console.log('✅ TTS SUCCESS after reinit:', ticketNo, '→ Loket', loketNo);
                        }
                    } catch (error) {
                        console.error('❌ Failed to reinitialize TTS:', error);
                    }
                }
            }

            startAutoReload() {
                if (this.autoReloadInterval) {
                    clearInterval(this.autoReloadInterval);
                }
                
                if (this.isAutoReloadEnabled) {
                    console.log('Starting auto-reload every', this.reloadInterval, 'ms');
                    this.autoReloadInterval = setInterval(() => {
                        console.log('Auto-reloading data...');
                        this.loadData();
                    }, this.reloadInterval);
                }
            }

            stopAutoReload() {
                if (this.autoReloadInterval) {
                    console.log('Stopping auto-reload');
                    clearInterval(this.autoReloadInterval);
                    this.autoReloadInterval = null;
                }
            }

            toggleAutoReload() {
                this.isAutoReloadEnabled = !this.isAutoReloadEnabled;
                
                if (this.isAutoReloadEnabled) {
                    this.startAutoReload();
                } else {
                    this.stopAutoReload();
                }
                
                console.log('Auto-reload:', this.isAutoReloadEnabled ? 'enabled' : 'disabled');
                return this.isAutoReloadEnabled;
            }
        }

        // Auto fullscreen function
        function enableFullscreen() {
            if (document.documentElement.requestFullscreen) {
                document.documentElement.requestFullscreen();
            } else if (document.documentElement.webkitRequestFullscreen) {
                document.documentElement.webkitRequestFullscreen();
            } else if (document.documentElement.msRequestFullscreen) {
                document.documentElement.msRequestFullscreen();
            }
        }


        // Initialize display system when page loads
        document.addEventListener('DOMContentLoaded', () => {
            new DisplaySystem();
            
            
            // Auto enable fullscreen after a short delay
            setTimeout(() => {
                try {
                    enableFullscreen();
                    console.log('Auto fullscreen enabled');
                } catch (error) {
                    console.log('Auto fullscreen failed:', error);
                }
            }, 1000);
        });

        // Enable fullscreen on first user interaction (fallback)
        document.addEventListener('click', () => {
            if (!document.fullscreenElement && !document.webkitFullscreenElement && !document.msFullscreenElement) {
                try {
                    enableFullscreen();
                    console.log('Fullscreen enabled on user interaction');
                } catch (error) {
                    console.log('Fullscreen on interaction failed:', error);
                }
            }
        }, { once: true });

    </script>
</body>
</html>
