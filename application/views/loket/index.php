<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Loket - Sistem Antrian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #1e40af;
            --secondary-blue: #3b82f6;
            --accent-blue: #60a5fa;
            --success-green: #059669;
            --warning-orange: #d97706;
            --danger-red: #dc2626;
            --neutral-gray: #6b7280;
            --light-gray: #f3f4f6;
            --white: #ffffff;
            --dark: #1f2937;
        }
        
        body {
            background: var(--white);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            overflow-y: auto;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0;
        }
        
        .header {
            background: var(--white);
            padding: 1rem 0;
            margin: 0;
            border-radius: 0;
        }
        
        .header-content {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            position: relative;
        }
        
        .header-back {
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
        }
        
        .back-button {
            background: var(--primary-blue);
            border: none;
            border-radius: 10px;
            padding: 0.7rem 1.2rem;
            color: var(--white);
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            box-shadow: 0 2px 8px rgba(30, 64, 175, 0.2);
        }
        
        .back-button:hover {
            background: var(--secondary-blue);
            color: var(--white);
            text-decoration: none;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(30, 64, 175, 0.3);
        }
        
        .back-button:active {
            transform: translateY(0);
            box-shadow: 0 2px 6px rgba(30, 64, 175, 0.2);
        }

        .display-button {
            background: var(--success-green);
            border: none;
            border-radius: 10px;
            padding: 0.7rem 1.2rem;
            color: var(--white);
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            box-shadow: 0 2px 8px rgba(5, 150, 105, 0.2);
            margin-left: 0.8rem;
        }
        
        .display-button:hover {
            background: #047857;
            color: var(--white);
            text-decoration: none;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.3);
        }
        
        .display-button:active {
            transform: translateY(0);
            box-shadow: 0 2px 6px rgba(5, 150, 105, 0.2);
        }
        
        .header-logo {
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .header-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        
        .header-text {
            text-align: center;
        }
        
        .header-text h1 {
            font-size: 1.5rem;
            font-weight: 800;
            margin: 0;
            color: var(--primary-blue);
            text-shadow: none;
            letter-spacing: 0.5px;
        }
        
        .header-text .subtitle {
            font-size: 0.9rem;
            color: var(--neutral-gray);
            margin-top: 0.1rem;
            font-weight: 600;
            letter-spacing: 0.3px;
        }
        
        .loket-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1rem;
            padding: 1rem 1rem 2rem 1rem;
            max-width: 1400px;
            margin: 0 auto;
            min-height: calc(100vh - 120px);
            overflow-y: visible;
        }
        
        .loket-card {
            background: var(--white);
            border-radius: 10px;
            padding: 1.2rem;
            text-align: center;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            position: relative;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.12);
            border: 2px solid var(--light-gray);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 0;
        }
        
        .loket-card:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            border-color: var(--primary-blue);
        }
        
        .loket-card:active {
            transform: translateY(-1px) scale(1.01);
        }
        
        .loket-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary-blue);
            margin-bottom: 0.6rem;
            text-shadow: 2px 2px 4px rgba(30, 64, 175, 0.25);
            line-height: 1;
        }
        
        .loket-name {
            font-size: 1rem;
            color: var(--neutral-gray);
            margin-bottom: 1.2rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        

        
        .enter-button {
            background: var(--success-green);
            border: none;
            border-radius: 8px;
            padding: 0.7rem 1.2rem;
            color: var(--white);
            font-size: 0.85rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-transform: uppercase;
            letter-spacing: 0.4px;
            box-shadow: 0 2px 8px rgba(5, 150, 105, 0.2);
        }
        
        .enter-button:hover {
            background: #047857;
            transform: translateY(-2px);
        }
        
        .enter-button:active {
            transform: translateY(0);
        }
        
        .status-indicator {
            position: absolute;
            top: 0.8rem;
            right: 0.8rem;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--success-green);
            box-shadow: 0 2px 4px rgba(5, 150, 105, 0.3);
        }
        
        .status-inactive {
            background: var(--danger-red);
        }
        
        /* Custom Scrollbar */
        .loket-grid::-webkit-scrollbar {
            width: 8px;
        }
        
        .loket-grid::-webkit-scrollbar-track {
            background: var(--light-gray);
            border-radius: 4px;
        }
        
        .loket-grid::-webkit-scrollbar-thumb {
            background: var(--primary-blue);
            border-radius: 4px;
        }
        
        .loket-grid::-webkit-scrollbar-thumb:hover {
            background: var(--secondary-blue);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .header-text h1 {
                font-size: 1.6rem;
            }
            
            .header-text .subtitle {
                font-size: 0.9rem;
            }
            
            .header-content {
                flex-direction: column;
                gap: 0.8rem;
                padding: 0.5rem 0;
            }
            
            .header-back {
                position: static;
                margin-top: 0.5rem;
                order: 3;
            }
            
            .back-button, .display-button {
                padding: 0.6rem 1rem;
                font-size: 0.8rem;
                border-radius: 8px;
            }
            
            .display-button {
                margin-left: 0.6rem;
            }
            
            .header-logo {
                width: 50px;
                height: 50px;
            }
            
            .header-logo img {
                width: 35px;
                height: 35px;
            }
            
            .loket-grid {
                margin: 0.8rem;
                gap: 0.8rem;
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                min-height: calc(100vh - 120px);
            }
            
            .loket-card {
                padding: 1rem;
            }
            
            .loket-number {
                font-size: 2rem;
                margin-bottom: 0.5rem;
            }
            
            .loket-name {
                font-size: 0.9rem;
                margin-bottom: 1rem;
            }
            
            .enter-button {
                padding: 0.6rem 1rem;
                font-size: 0.8rem;
            }
            
            .status-indicator {
                width: 9px;
                height: 9px;
                top: 0.7rem;
                right: 0.7rem;
            }
        }
        
        @media (max-width: 480px) {
            .header-text h1 {
                font-size: 1.3rem;
            }
            
            .header-text .subtitle {
                font-size: 0.8rem;
            }
            
            .container {
                padding: 0 1rem;
            }
            
            .header-content {
                padding: 0.3rem 0;
            }
            
            .back-button, .display-button {
                padding: 0.5rem 0.9rem;
                font-size: 0.75rem;
                border-radius: 6px;
            }
            
            .display-button {
                margin-left: 0.5rem;
            }
            
            .loket-grid {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 0.6rem;
                padding: 0.6rem 0.6rem 2rem 0.6rem;
                min-height: auto;
                overflow-y: visible;
            }
            
            .loket-card {
                padding: 1rem;
                min-height: auto;
                border-radius: 8px;
            }
            
            .loket-number {
                font-size: 1.8rem;
                margin-bottom: 0.4rem;
            }
            
            .loket-name {
                font-size: 0.85rem;
                margin-bottom: 0.8rem;
            }
            
            .enter-button {
                padding: 0.6rem 1rem;
                font-size: 0.75rem;
                border-radius: 6px;
            }
            
            .status-indicator {
                width: 8px;
                height: 8px;
                top: 0.6rem;
                right: 0.6rem;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <div class="header-content">
                <div class="header-logo">
                    <img src="<?= base_url('assets/images/logo-rsud.jpg') ?>" alt="Logo RSUD RA. Kartini Jepara" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <i class="fas fa-hospital-alt" style="font-size: 2.5rem; color: var(--primary-blue); display: none;"></i>
                </div>
                <div class="header-text">
                    <h1>RSUD RA. KARTINI JEPARA</h1>
                    <div class="subtitle">SISTEM ANTRIAN DIGITAL</div>
                </div>
                <div class="header-back">
                    <a href="<?= base_url('visitor') ?>" class="back-button">
                        <i class="fas fa-arrow-left me-2"></i>
                        KEMBALI
                    </a>
                    <button class="display-button" onclick="openDisplay()" title="Buka Display di Monitor Kedua untuk Pasien">
                        <i class="fas fa-desktop me-2"></i>
                        BUKA DISPLAY
                    </button>
                </div>
            </div>
        </div>
    </div>



    <div class="loket-grid">
        <?php foreach($loket_list as $loket_no): ?>
        <!-- Loket <?= $loket_no ?> -->
        <div class="loket-card" onclick="enterLoket(<?= $loket_no ?>)">
            <div class="status-indicator"></div>
            <div class="loket-number"><?= $loket_no ?></div>
            <div class="loket-name">LOKET <?= $loket_no ?></div>
            <button class="enter-button">
                <i class="fas fa-sign-in-alt me-2"></i>
                MASUK LOKET
            </button>
        </div>
        <?php endforeach; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function enterLoket(loketId) {
            window.location.href = `<?= base_url('loket/counter/') ?>${loketId}`;
        }

        // Enhanced Open Display Function - One Click Solution
        function openDisplay() {
            const displayUrl = '<?= base_url("display") ?>';
            
            // Get saved position or detect optimal position
            const savedPosition = localStorage.getItem('displayPosition');
            let targetLeft, targetTop, targetWidth, targetHeight;
            
            if (savedPosition) {
                const pos = JSON.parse(savedPosition);
                targetLeft = pos.left;
                targetTop = pos.top;
                targetWidth = pos.width;
                targetHeight = pos.height;
                console.log('Using saved display position:', pos);
            } else {
                // Auto-detect best position for external display
                const screenWidth = screen.width;
                const screenHeight = screen.height;
                
                // Try to position on external monitor (right side)
                targetLeft = screenWidth;
                targetTop = 0;
                targetWidth = screenWidth;
                targetHeight = screenHeight;
                
                console.log('Auto-positioning for external display');
            }
            
            // Enhanced window features for seamless fullscreen
            const windowFeatures = [
                `width=${targetWidth}`,
                `height=${targetHeight}`,
                `left=${targetLeft}`,
                `top=${targetTop}`,
                'toolbar=no',
                'location=no',
                'directories=no',
                'status=no',
                'menubar=no',
                'scrollbars=yes',
                'resizable=yes',
                'copyhistory=no'
            ].join(',');
            
            // Open display window
            const displayWindow = window.open(displayUrl, 'DisplayWindow', windowFeatures);
            
            if (displayWindow) {
                // Store window reference globally
                window.displayWindowRef = displayWindow;
                
                // Enhanced positioning and fullscreen
                const setupDisplay = () => {
                    try {
                        // Position window first
                        displayWindow.moveTo(targetLeft, targetTop);
                        displayWindow.resizeTo(targetWidth, targetHeight);
                        displayWindow.focus();
                        
                        // Save current position
                        localStorage.setItem('displayPosition', JSON.stringify({
                            left: targetLeft,
                            top: targetTop,
                            width: targetWidth,
                            height: targetHeight
                        }));
                        
                        // Auto fullscreen after positioning
                        setTimeout(() => {
                            if (displayWindow && !displayWindow.closed) {
                                const doc = displayWindow.document;
                                if (doc && doc.documentElement) {
                                    const element = doc.documentElement;
                                    
                                    // Try multiple fullscreen methods
                                    const fullscreenMethods = [
                                        'requestFullscreen',
                                        'webkitRequestFullscreen',
                                        'mozRequestFullScreen',
                                        'msRequestFullscreen'
                                    ];
                                    
                                    for (const method of fullscreenMethods) {
                                        if (element[method]) {
                                            element[method]().then(() => {
                                                console.log('Fullscreen activated successfully');
                                            }).catch(e => {
                                                console.log('Fullscreen method failed:', method, e);
                                            });
                                            break;
                                        }
                                    }
                                }
                            }
                        }, 500);
                        
                    } catch (error) {
                        console.log('Display setup error:', error);
                    }
                };
                
                // Setup immediately and on load
                setTimeout(setupDisplay, 100);
                displayWindow.addEventListener('load', () => {
                    setTimeout(setupDisplay, 200);
                });
                
                // Handle window close
                displayWindow.addEventListener('beforeunload', () => {
                    window.displayWindowRef = null;
                    console.log('Display window closed');
                });
                
                showNotification('Display berhasil dibuka! Akan otomatis fullscreen di layar eksternal.', 'success');
                
            } else {
                showNotification('Gagal membuka display. Pastikan popup tidak diblokir!', 'error');
            }
        }

        // Dual Monitor Detection and Management
        function detectDualMonitor() {
            const screens = {
                primary: {
                    width: screen.width,
                    height: screen.height,
                    availWidth: screen.availWidth,
                    availHeight: screen.availHeight
                }
            };
            
            // Try to detect extended desktop
            const hasExtendedDesktop = screen.availWidth > screen.width || 
                                     (window.screen && window.screen.orientation);
            
            console.log('Dual Monitor Detection:', {
                screens: screens,
                hasExtendedDesktop: hasExtendedDesktop,
                userAgent: navigator.userAgent
            });
            
            return {
                isDetected: hasExtendedDesktop,
                primaryScreen: screens.primary,
                suggestedSecondaryPosition: {
                    left: screens.primary.width,
                    top: 0,
                    width: screens.primary.width,
                    height: screens.primary.height
                }
            };
        }

        // Get optimal window position for dual monitor
        function getOptimalDisplayPosition() {
            const dualInfo = detectDualMonitor();
            
            if (dualInfo.isDetected) {
                return dualInfo.suggestedSecondaryPosition;
            } else {
                // Single monitor fallback - position on right side
                return {
                    left: Math.floor(screen.width * 0.3),
                    top: 0,
                    width: Math.floor(screen.width * 0.7),
                    height: screen.height
                };
            }
        }

        // Simple notification function
        function showNotification(message, type = 'info') {
            // Create notification element
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: ${type === 'success' ? 'var(--success-green)' : type === 'error' ? 'var(--danger-red)' : 'var(--primary-blue)'};
                color: white;
                padding: 1rem 1.5rem;
                border-radius: 8px;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
                z-index: 1000;
                font-weight: 600;
                transform: translateX(400px);
                transition: transform 0.3s ease;
                max-width: 350px;
            `;
            notification.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}" style="margin-right: 0.5rem;"></i>
                ${message}
            `;
            
            // Add to page
            document.body.appendChild(notification);
            
            // Show notification
            setTimeout(() => {
                notification.style.transform = 'translateX(0)';
            }, 100);
            
            // Remove after 4 seconds
            setTimeout(() => {
                notification.style.transform = 'translateX(400px)';
                setTimeout(() => notification.remove(), 300);
            }, 4000);
        }
    </script>
</body>
</html>
