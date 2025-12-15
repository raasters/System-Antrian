<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            margin: 20px;
            line-height: 1.6;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #1976d2;
        }
        .header h1 {
            color: #1976d2;
            margin-bottom: 10px;
        }
        .test-section {
            margin-bottom: 25px;
            padding: 20px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            background: #fafafa;
        }
        .test-section h3 {
            color: #333;
            margin-bottom: 15px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
        }
        .test-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .test-item:last-child {
            border-bottom: none;
        }
        .test-label {
            font-weight: 600;
            color: #555;
        }
        .test-value {
            font-family: monospace;
            background: #fff;
            padding: 5px 10px;
            border-radius: 4px;
            border: 1px solid #ddd;
        }
        .status-success {
            color: #4caf50;
            font-weight: bold;
        }
        .status-error {
            color: #f44336;
            font-weight: bold;
        }
        .status-warning {
            color: #ff9800;
            font-weight: bold;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #1976d2;
            text-decoration: none;
            font-weight: 600;
        }
        .back-link:hover {
            text-decoration: underline;
        }
        .test-button {
            background: #1976d2;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin: 5px;
        }
        .test-button:hover {
            background: #1565c0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-bug"></i> Test Settings</h1>
            <p>Debugging dan Testing untuk Settings Controller</p>
        </div>

        <div class="test-section">
            <h3><i class="fas fa-database"></i> Database Status</h3>
            <div class="test-item">
                <span class="test-label">Database Connection:</span>
                <span class="test-value <?= strpos($db_status, 'Error') !== false ? 'status-error' : 'status-success' ?>">
                    <?= $db_status ?>
                </span>
            </div>
        </div>

        <div class="test-section">
            <h3><i class="fas fa-cube"></i> Model Status</h3>
            <div class="test-item">
                <span class="test-label">Site Setting Model Loaded:</span>
                <span class="test-value <?= $model_loaded === 'Yes' ? 'status-success' : 'status-error' ?>">
                    <?= $model_loaded ?>
                </span>
            </div>
        </div>

        <div class="test-section">
            <h3><i class="fas fa-cog"></i> Current Settings</h3>
            <div class="test-item">
                <span class="test-label">Jumlah Loket:</span>
                <span class="test-value"><?= $jumlah_loket ?></span>
            </div>
            <div class="test-item">
                <span class="test-label">Video URL:</span>
                <span class="test-value"><?= $video_url ?></span>
            </div>
        </div>

        <div class="test-section">
            <h3><i class="fas fa-play"></i> Test Actions</h3>
            <button class="test-button" onclick="testUpdateJumlahLoket()">
                <i class="fas fa-test-tube"></i> Test Update Jumlah Loket
            </button>
            <button class="test-button" onclick="testUpdateVideoUrl()">
                <i class="fas fa-test-tube"></i> Test Update Video URL
            </button>
            <button class="test-button" onclick="testGetSettings()">
                <i class="fas fa-test-tube"></i> Test Get Settings
            </button>
            <button class="test-button" onclick="testResetToDefault()">
                <i class="fas fa-test-tube"></i> Test Reset to Default
            </button>
        </div>

        <div id="test-results" class="test-section" style="display: none;">
            <h3><i class="fas fa-list"></i> Test Results</h3>
            <div id="results-content"></div>
        </div>

        <a href="<?= base_url('settings') ?>" class="back-link">
            <i class="fas fa-arrow-left"></i> Kembali ke Settings
        </a>
    </div>

    <script>
        function showTestResults(title, content, type = 'info') {
            const resultsDiv = document.getElementById('test-results');
            const contentDiv = document.getElementById('results-content');
            
            const typeClass = type === 'error' ? 'status-error' : type === 'success' ? 'status-success' : 'status-warning';
            
            contentDiv.innerHTML = `
                <div class="test-item">
                    <span class="test-label">${title}:</span>
                    <span class="test-value ${typeClass}">${content}</span>
                </div>
            `;
            
            resultsDiv.style.display = 'block';
        }

        async function testUpdateJumlahLoket() {
            try {
                const response = await fetch('<?= base_url('settings/update_jumlah_loket') ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'jumlah_loket=6'
                });

                const result = await response.json();
                showTestResults('Update Jumlah Loket', JSON.stringify(result), result.success ? 'success' : 'error');
            } catch (error) {
                showTestResults('Update Jumlah Loket', 'Error: ' + error.message, 'error');
            }
        }

        async function testUpdateVideoUrl() {
            try {
                const response = await fetch('<?= base_url('settings/update_video_url') ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'video_url=https://youtu.be/test123'
                });

                const result = await response.json();
                showTestResults('Update Video URL', JSON.stringify(result), result.success ? 'success' : 'error');
            } catch (error) {
                showTestResults('Update Video URL', 'Error: ' + error.message, 'error');
            }
        }

        async function testGetSettings() {
            try {
                const response = await fetch('<?= base_url('settings/get_settings') ?>');
                const result = await response.json();
                showTestResults('Get Settings', JSON.stringify(result), result.success ? 'success' : 'error');
            } catch (error) {
                showTestResults('Get Settings', 'Error: ' + error.message, 'error');
            }
        }

        async function testResetToDefault() {
            if (confirm('Apakah Anda yakin ingin mereset pengaturan ke default?')) {
                try {
                    const response = await fetch('<?= base_url('settings/reset_to_default') ?>', {
                        method: 'POST'
                    });

                    const result = await response.json();
                    showTestResults('Reset to Default', JSON.stringify(result), result.success ? 'success' : 'error');
                } catch (error) {
                    showTestResults('Reset to Default', 'Error: ' + error.message, 'error');
                }
            }
        }
    </script>
</body>
</html>
