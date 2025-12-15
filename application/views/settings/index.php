<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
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

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--background-secondary);
            color: var(--text-primary);
            line-height: 1.6;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px;
            background: var(--background-primary);
            border-radius: 10px;
            box-shadow: var(--shadow);
        }

        .header h1 {
            color: var(--primary-color);
            margin-bottom: 10px;
        }

        .header p {
            color: var(--text-secondary);
        }

        .settings-form {
            background: var(--background-primary);
            padding: 30px;
            border-radius: 10px;
            box-shadow: var(--shadow);
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--text-primary);
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid var(--border-color);
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--primary-color);
        }



        .form-group .help-text {
            font-size: 14px;
            color: var(--text-secondary);
            margin-top: 5px;
            line-height: 1.4;
        }

        .url-examples {
            margin-top: 8px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 6px;
            border-left: 3px solid var(--primary-color);
        }

        .url-examples small {
            line-height: 1.6;
        }

        .btn {
            background: var(--primary-color);
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .btn:hover {
            background: #1565c0;
        }

        .btn-secondary {
            background: var(--text-secondary);
        }

        .btn-secondary:hover {
            background: #616161;
        }

        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: none;
        }

        .alert-success {
            background: #e8f5e8;
            color: #2e7d32;
            border: 1px solid #a5d6a7;
        }

        .alert-error {
            background: #ffebee;
            color: #c62828;
            border: 1px solid #ffcdd2;
        }

        .current-settings {
            background: var(--background-primary);
            padding: 20px;
            border-radius: 10px;
            box-shadow: var(--shadow);
            margin-bottom: 20px;
        }

        .current-settings h3 {
            color: var(--primary-color);
            margin-bottom: 15px;
        }

        .setting-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid var(--border-color);
        }

        .setting-item:last-child {
            border-bottom: none;
        }

        .setting-label {
            font-weight: 600;
            color: var(--text-primary);
        }

        .setting-value {
            color: var(--text-secondary);
            font-family: monospace;
            background: var(--background-secondary);
            padding: 5px 10px;
            border-radius: 4px;
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-cog"></i> Pengaturan Sistem</h1>
            <p>RSUD R.A. Kartini Jepara - Sistem Antrian Digital</p>
        </div>

        <div class="alert alert-success" id="success-alert"></div>
        <div class="alert alert-error" id="error-alert"></div>

        <div class="current-settings">
            <h3><i class="fas fa-info-circle"></i> Pengaturan Saat Ini</h3>
            <div class="setting-item">
                <span class="setting-label">Jumlah Loket:</span>
                <span class="setting-value"><?= $jumlah_loket ?></span>
            </div>
            <div class="setting-item">
                <span class="setting-label">URL Video:</span>
                <span class="setting-value"><?= $video_url ?></span>
            </div>

        </div>

        <div class="settings-form">
            <h3><i class="fas fa-edit"></i> Update Pengaturan</h3>
            
            <div class="form-group">
                <label for="jumlah_loket">Jumlah Loket</label>
                <select id="jumlah_loket" name="jumlah_loket">
                    <?php for ($i = 1; $i <= 20; $i++): ?>
                        <option value="<?= $i ?>" <?= $i == $jumlah_loket ? 'selected' : '' ?>>
                            <?= $i ?> Loket
                        </option>
                    <?php endfor; ?>
                </select>
                <div class="help-text">Pilih jumlah loket yang tersedia (1-20)</div>
            </div>

            <div class="form-group">
                <label for="video_url">URL Video</label>
                <input type="url" id="video_url" name="video_url" value="<?= $video_url ?>" 
                       placeholder="https://youtu.be/VIDEO_ID atau assets/videos/file.mp4">
                <div class="help-text">
                    <strong>YouTube:</strong> https://youtu.be/VIDEO_ID atau https://youtube.com/watch?v=VIDEO_ID<br>
                    <strong>Lokal:</strong> assets/videos/nama_file.mp4
                </div>
                <div class="url-examples">
                    <small style="color: #666;">
                        <strong>Contoh YouTube:</strong><br>
                        • https://youtu.be/dQw4w9WgXcQ<br>
                        • https://youtube.com/watch?v=dQw4w9WgXcQ<br>
                        • https://www.youtube.com/embed/dQw4w9WgXcQ
                    </small>
                </div>
            </div>



            <div class="btn-group">
                <button type="button" class="btn" onclick="updateSettings()">
                    <i class="fas fa-save"></i> Simpan Pengaturan
                </button>
                <button type="button" class="btn btn-secondary" onclick="resetSettings()">
                    <i class="fas fa-undo"></i> Reset ke Default
                </button>
                <button type="button" class="btn" style="background: #ff9800;" onclick="cleanDuplicates()">
                    <i class="fas fa-broom"></i> Bersihkan Duplikat
                </button>
            </div>
        </div>

        <div style="margin-top: 20px; text-align: center;">
            <a href="<?= base_url('display') ?>" class="back-link">
                <i class="fas fa-arrow-left"></i> Kembali ke Display
            </a>
            <span style="margin: 0 15px;">|</span>
            <a href="<?= base_url('settings/test') ?>" class="back-link" style="color: #ff9800;">
                <i class="fas fa-bug"></i> Test Settings
            </a>
        </div>
    </div>

    <script>
        function showAlert(message, type) {
            const alertElement = document.getElementById(type + '-alert');
            alertElement.textContent = message;
            alertElement.style.display = 'block';
            
            setTimeout(() => {
                alertElement.style.display = 'none';
            }, 5000);
        }

        async function updateSettings() {
            const jumlahLoket = document.getElementById('jumlah_loket').value;
            const videoUrl = document.getElementById('video_url').value;

            // Validasi input
            if (!jumlahLoket || !videoUrl) {
                showAlert('Semua field harus diisi!', 'error');
                return;
            }

            if (jumlahLoket < 1 || jumlahLoket > 20) {
                showAlert('Jumlah loket harus antara 1-20!', 'error');
                return;
            }

            // Validasi URL video
            if (!isValidVideoUrl(videoUrl)) {
                showAlert('URL video tidak valid! Gunakan URL YouTube atau path file lokal.', 'error');
                return;
            }

            try {
                // Update jumlah loket
                const loketResponse = await fetch('<?= base_url("settings/update_jumlah_loket") ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ jumlah_loket: jumlahLoket })
                });

                const loketResult = await loketResponse.json();

                // Update video URL
                const videoResponse = await fetch('<?= base_url("settings/update_video_url") ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ video_url: videoUrl })
                });

                const videoResult = await videoResponse.json();

                if (loketResult.success && videoResult.success) {
                    showAlert('Pengaturan berhasil disimpan!', 'success');
                    // Reload halaman setelah 1 detik
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                } else {
                    const errorMsg = loketResult.error || videoResult.error || 'Gagal menyimpan pengaturan';
                    showAlert(errorMsg, 'error');
                }
            } catch (error) {
                console.error('Error updating settings:', error);
                showAlert('Terjadi kesalahan saat menyimpan pengaturan', 'error');
            }
        }

        // Validasi URL video
        function isValidVideoUrl(url) {
            if (!url) return false;
            
            // URL YouTube patterns
            const youtubePatterns = [
                /^https?:\/\/(www\.)?youtube\.com\/watch\?v=[a-zA-Z0-9_-]+/,
                /^https?:\/\/youtu\.be\/[a-zA-Z0-9_-]+/,
                /^https?:\/\/(www\.)?youtube\.com\/embed\/[a-zA-Z0-9_-]+/,
                /^https?:\/\/(www\.)?youtube\.com\/v\/[a-zA-Z0-9_-]+/
            ];
            
            // Local file pattern
            const localPattern = /^assets\/videos\/.+\.(mp4|avi|mov|wmv|flv|webm)$/i;
            
            // Check if URL matches any pattern
            for (let pattern of youtubePatterns) {
                if (pattern.test(url)) {
                    return true;
                }
            }
            
            if (localPattern.test(url)) {
                return true;
            }
            
            return false;
        }

        async function resetSettings() {
            if (confirm('Apakah Anda yakin ingin mereset pengaturan ke default?')) {
                try {
                    const response = await fetch('<?= base_url('settings/reset_to_default') ?>', {
                        method: 'POST'
                    });

                    const result = await response.json();

                    if (result.success) {
                        showAlert('Pengaturan berhasil direset ke default!', 'success');
                        setTimeout(() => {
                            location.reload();
                        }, 2000);
                    } else {
                        showAlert('Gagal mereset pengaturan: ' + result.message, 'error');
                    }
                } catch (error) {
                    showAlert('Terjadi kesalahan: ' + error.message, 'error');
                }
            }
        }
        
        async function cleanDuplicates() {
            if (confirm('Apakah Anda yakin ingin membersihkan data duplikat? Tindakan ini tidak dapat dibatalkan.')) {
                try {
                    const response = await fetch('<?= base_url('settings/clean_duplicates') ?>', {
                        method: 'POST'
                    });

                    const result = await response.json();

                    if (result.success) {
                        showAlert(result.message, 'success');
                        setTimeout(() => {
                            location.reload();
                        }, 2000);
                    } else {
                        showAlert('Gagal membersihkan duplikat: ' + result.message, 'error');
                    }
                } catch (error) {
                    showAlert('Terjadi kesalahan: ' + error.message, 'error');
                }
            }
        }
    </script>
</body>
</html>
