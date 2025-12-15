<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Antrian - <?= $ticket->ticket_no ?></title>
    <style>
        /* Minimal CSS untuk thermal printer */
        @media print {
            body { margin: 0; padding: 0; }
            .no-print { display: none !important; }
            .ticket { 
                width: 80mm; 
                height: 100mm;
                max-width: 80mm;
                max-height: 100mm;
                margin: 0 auto;
                font-family: 'Courier New', monospace;
                overflow: hidden;
                box-sizing: border-box;
            }
            
            .logo img {
                width: 60px;
                height: 60px;
                filter: none;
            }
            
            .ticket-number {
                font-size: 32px;
                letter-spacing: 2px;
            }
            
            .date-info {
                font-size: 12px;
                margin: 10px 0 15px 0;
            }
        }
        
        body {
            font-family: 'Courier New', monospace;
            margin: 0;
            padding: 10px;
            background: #f5f5f5;
        }
        
        .ticket {
            width: 80mm;
            height: 100mm;
            max-width: 80mm;
            max-height: 100mm;
            margin: 0 auto;
            background: white;
            border: 1px solid #ddd;
            padding: 15px;
            box-sizing: border-box;
            text-align: center;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        
        .logo {
            text-align: center;
            margin-bottom: 8px;
            padding: 5px 0;
            flex-shrink: 0;
        }
        
        .logo img {
            width: 60px;
            height: 60px;
            object-fit: contain;
            display: block;
            margin: 0 auto;
            filter: brightness(1.05) contrast(1.05);
        }
        
        /* Responsive logo untuk layar kecil */
        @media (max-width: 300px) {
            .logo img {
                width: 60px;
                height: 60px;
            }
        }
        
        /* Fallback jika logo tidak ada */
        .logo:empty::after {
            content: "🏥";
            font-size: 40px;
            display: block;
            margin-bottom: 5px;
            opacity: 0.8;
        }
        
        /* Fallback untuk logo yang gagal load */
        .logo img[src*="logo-rsud.jpg"]:not([src*="data:"]):not([src*="blob:"]) {
            min-height: 60px;
        }
        
        .hospital-name {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 10px;
            text-transform: uppercase;
            line-height: 1.2;
            color: #1a1a1a;
            letter-spacing: 0.5px;
            flex-shrink: 0;
        }
        
        .ticket-number {
            font-size: 32px;
            font-weight: bold;
            margin: 15px 0;
            color: #000;
            letter-spacing: 2px;
            text-align: center;
            font-family: 'Courier New', monospace;
            flex-grow: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .thank-you {
            font-size: 14px;
            margin: 10px 0 8px 0;
            color: #444;
            font-style: italic;
            font-weight: 500;
            letter-spacing: 0.3px;
            flex-shrink: 0;
        }
        
        .date-info {
            font-size: 12px;
            margin: 8px 0 5px 0;
            color: #666;
            font-weight: 400;
            letter-spacing: 0.2px;
            flex-shrink: 0;
        }
        
        /* Hover effects untuk screen display */
        @media screen {
            .logo img:hover {
                transform: scale(1.1);
                transition: transform 0.3s ease;
                filter: brightness(1.1) contrast(1.1);
            }
            
            .ticket-number:hover {
                color: #1976d2;
            transition: color 0.3s ease;
        }
        }
        
        .print-buttons {
            text-align: center;
            margin-top: 20px;
        }
        
        .btn {
            background: #007bff;
            color: white;
                border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            margin: 0 5px;
        }
        
        .btn-secondary {
            background: #6c757d;
        }
    </style>
</head>
<body>
    <div class="ticket">
        <!-- Logo -->
        <div class="logo">
            <img src="<?= base_url('assets/images/logo-rsud.jpg') ?>" alt="Logo RSUD" onerror="this.style.display='none'">
        </div>
        
        <!-- Hospital Name -->
        <div class="hospital-name">RSUD R.A. KARTINI JEPARA</div>
        
        <!-- Ticket Number -->
        <div class="ticket-number"><?= isset($ticket->ticket_no) ? $ticket->ticket_no : 'ERROR: No Ticket Number' ?></div>
        
        <!-- Thank You Message -->
        <div class="thank-you">Terima Kasih</div>
        
        <!-- Date Information -->
        <div class="date-info">
            <?= date('d/m/Y') ?>
        </div>
        

    </div>
    
    <!-- Print Buttons (Screen Only) -->
    <div class="print-buttons no-print" style="text-align: center; margin-top: 20px; padding: 15px;">
        <button class="btn" onclick="window.print()" style="background: #10b981; color: white; border: none; padding: 10px 20px; border-radius: 5px; margin: 5px; cursor: pointer; font-size: 14px;">
            <i class="fas fa-print"></i> Cetak Tiket
        </button>
        <button class="btn btn-secondary" onclick="window.close()" style="background: #6b7280; color: white; border: none; padding: 10px 20px; border-radius: 5px; margin: 5px; cursor: pointer; font-size: 14px;">
            <i class="fas fa-times"></i> Tutup
        </button>
    </div>
    
    <!-- Status Message -->
    <div id="print-status" class="no-print" style="text-align: center; margin-top: 10px; font-size: 12px; color: #6b7280;">
        Tiket akan otomatis dicetak dalam beberapa detik...
    </div>
    
    <script>
        // Simple auto-print when page loads
        window.addEventListener('load', function() {
            console.log('Print page loaded, preparing to print...');
            
            // Update status
            const statusEl = document.getElementById('print-status');
            if (statusEl) {
                statusEl.textContent = 'Memuat tiket...';
            }
            
            // Wait a bit for everything to render
            setTimeout(() => {
                console.log('Triggering print dialog...');
                if (statusEl) {
                    statusEl.textContent = 'Membuka dialog print...';
                }
                
                window.print();
                
                // Update status after print
                setTimeout(() => {
                    if (statusEl) {
                        statusEl.textContent = 'Jika printer tidak merespons, klik tombol "Cetak Tiket" di atas.';
                    }
                }, 2000);
            }, 800);
        });
        
        // Also trigger print when DOM is ready (fallback)
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(() => {
                if (document.readyState === 'complete') {
                    console.log('DOM ready, triggering print as fallback...');
                    window.print();
                }
            }, 1200);
        });
        
        // Logo handling
        document.addEventListener('DOMContentLoaded', function() {
            const logoImg = document.querySelector('.logo img');
            
            if (logoImg) {
                // Jika logo gagal load, tampilkan fallback
                logoImg.addEventListener('error', function() {
                    this.style.display = 'none';
                    const logoDiv = this.parentElement;
                    logoDiv.innerHTML = '<div style="font-size: 40px; margin-bottom: 5px; opacity: 0.8;">🏥</div>';
                });
                
                // Jika logo berhasil load
                logoImg.addEventListener('load', function() {
                    console.log('Logo loaded successfully');
                    this.style.opacity = '0';
                    this.style.transition = 'opacity 0.5s ease';
                    setTimeout(() => {
                        this.style.opacity = '1';
                    }, 100);
                });
                
                // Preload logo untuk performa yang lebih baik
                logoImg.style.opacity = '0';
                
                // Pastikan logo tidak gepeng dengan aspect ratio yang benar
                logoImg.style.objectFit = 'contain';
            }
        });
    </script>
</body>
</html>
