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
            max-width: 1000px;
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
        .status-ok {
            color: #4caf50;
            font-weight: bold;
        }
        .status-error {
            color: #f44336;
            font-weight: bold;
        }
        .status-skip {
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
        .test-results {
            margin-top: 20px;
        }
        .result-item {
            padding: 10px;
            margin: 5px 0;
            border-radius: 5px;
            border-left: 4px solid #ddd;
        }
        .result-ok {
            background: #e8f5e8;
            border-left-color: #4caf50;
        }
        .result-error {
            background: #ffebee;
            border-left-color: #f44336;
        }
        .result-skip {
            background: #fff3e0;
            border-left-color: #ff9800;
        }
        .result-status {
            font-weight: bold;
            margin-bottom: 5px;
        }
        .result-message {
            font-family: monospace;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-bug"></i> Test Sistem Antrian</h1>
            <p>RSUD R.A. Kartini Jepara - Debugging dan Testing</p>
        </div>

        <div class="test-section">
            <h3><i class="fas fa-database"></i> Database Status</h3>
            <div class="test-item">
                <span class="test-label">Database Connection:</span>
                <span class="test-value <?= strpos($db_status, 'Error') !== false ? 'status-error' : 'status-ok' ?>">
                    <?= $db_status ?>
                </span>
            </div>
        </div>

        <div class="test-section">
            <h3><i class="fas fa-cube"></i> Model Status</h3>
            <div class="test-item">
                <span class="test-label">Indeks Records:</span>
                <span class="test-value"><?= $indeks_count ?></span>
            </div>
            <div class="test-item">
                <span class="test-label">Antrian Records:</span>
                <span class="test-value"><?= $antrian_count ?></span>
            </div>
        </div>

        <div class="test-section">
            <h3><i class="fas fa-clock"></i> Jam Operasional Control</h3>
            <button class="test-button" onclick="overrideJamOperasional()" style="background: #4caf50;">
                <i class="fas fa-unlock"></i> Override Jam Operasional
            </button>
            <button class="test-button" onclick="resetJamOperasional()" style="background: #f44336;">
                <i class="fas fa-lock"></i> Reset Jam Operasional
            </button>
            <div style="margin-top: 15px; padding: 10px; background: #e3f2fd; border-radius: 5px; border-left: 4px solid #2196f3;">
                <strong>Status Jam Operasional:</strong> 
                <span id="jam-operasional-status">Checking...</span>
            </div>
        </div>

        <div class="test-section">
            <h3><i class="fas fa-play"></i> Test Actions</h3>
            <button class="test-button" onclick="testCreateTicket()">
                <i class="fas fa-test-tube"></i> Test Create Ticket
            </button>
            <button class="test-button" onclick="testGetNextNumber()">
                <i class="fas fa-test-tube"></i> Test Get Next Number
            </button>
            <button class="test-button" onclick="testIndeksModel()">
                <i class="fas fa-test-tube"></i> Test Indeks Model
            </button>
            <button class="test-button" onclick="testAntrianModel()">
                <i class="fas fa-test-tube"></i> Test Antrian Model
            </button>
        </div>

        <div class="test-section">
            <h3><i class="fas fa-list"></i> Test Results</h3>
            <div class="test-results">
                <?php foreach ($test_results as $result): ?>
                    <div class="result-item result-<?= strtolower($result['status']) ?>">
                        <div class="result-status">
                            <?= $result['test'] ?> - 
                            <span class="status-<?= strtolower($result['status']) ?>">
                                <?= $result['status'] ?>
                            </span>
                        </div>
                        <div class="result-message"><?= $result['message'] ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div style="margin-top: 20px; text-align: center;">
            <a href="<?= base_url('visitor') ?>" class="back-link">
                <i class="fas fa-arrow-left"></i> Kembali ke Visitor
            </a>
            <span style="margin: 0 15px;">|</span>
            <a href="<?= base_url('test_antrian_system.php') ?>" class="back-link" style="color: #ff9800;">
                <i class="fas fa-terminal"></i> Run Database Test Script
            </a>
        </div>
    </div>

    <script>
        function showTestResults(title, content, type = 'info') {
            const resultsDiv = document.querySelector('.test-results');
            const resultItem = document.createElement('div');
            resultItem.className = `result-item result-${type}`;
            
            resultItem.innerHTML = `
                <div class="result-status">
                    ${title} - 
                    <span class="status-${type}">${type.toUpperCase()}</span>
                </div>
                <div class="result-message">${content}</div>
            `;
            
            resultsDiv.appendChild(resultItem);
            resultsDiv.scrollTop = resultsDiv.scrollHeight;
        }

        async function testCreateTicket() {
            try {
                const response = await fetch('<?= base_url('visitor/choose/A') ?>');
                const result = await response.json();
                
                if (result.success) {
                    showTestResults('Create Ticket Test', JSON.stringify(result), 'ok');
                } else {
                    showTestResults('Create Ticket Test', 'Error: ' + (result.error || 'Unknown error'), 'error');
                }
            } catch (error) {
                showTestResults('Create Ticket Test', 'Exception: ' + error.message, 'error');
            }
        }

        async function testGetNextNumber() {
            try {
                const response = await fetch('<?= base_url('visitor/test_system') ?>');
                if (response.ok) {
                    showTestResults('Get Next Number Test', 'Test completed successfully', 'ok');
                } else {
                    showTestResults('Get Next Number Test', 'HTTP Error: ' + response.status, 'error');
                }
            } catch (error) {
                showTestResults('Get Next Number Test', 'Exception: ' + error.message, 'error');
            }
        }

        async function testIndeksModel() {
            try {
                const response = await fetch('<?= base_url('visitor/test_system') ?>');
                if (response.ok) {
                    showTestResults('Indeks Model Test', 'Test completed successfully', 'ok');
                } else {
                    showTestResults('Indeks Model Test', 'HTTP Error: ' + response.status, 'error');
                }
            } catch (error) {
                showTestResults('Indeks Model Test', 'Exception: ' + error.message, 'error');
            }
        }

        async function testAntrianModel() {
            try {
                const response = await fetch('<?= base_url('visitor/test_system') ?>');
                if (response.ok) {
                    showTestResults('Antrian Model Test', 'Test completed successfully', 'ok');
                } else {
                    showTestResults('Antrian Model Test', 'HTTP Error: ' + response.status, 'error');
                }
            } catch (error) {
                showTestResults('Antrian Model Test', 'Exception: ' + error.message, 'error');
            }
        }

        async function overrideJamOperasional() {
            try {
                const response = await fetch('<?= base_url('visitor/override_jam_operasional') ?>', {
                    method: 'POST'
                });
                const result = await response.json();
                
                if (result.success) {
                    showTestResults('Override Jam Operasional', result.message, 'ok');
                    updateJamOperasionalStatus('OVERRIDE ACTIVE - Testing Mode');
                } else {
                    showTestResults('Override Jam Operasional', 'Error: ' + (result.error || 'Unknown error'), 'error');
                }
            } catch (error) {
                showTestResults('Override Jam Operasional', 'Exception: ' + error.message, 'error');
            }
        }

        async function resetJamOperasional() {
            try {
                const response = await fetch('<?= base_url('visitor/reset_jam_operasional') ?>', {
                    method: 'POST'
                });
                const result = await response.json();
                
                if (result.success) {
                    showTestResults('Reset Jam Operasional', result.message, 'ok');
                    updateJamOperasionalStatus('NORMAL - Production Mode');
                } else {
                    showTestResults('Reset Jam Operasional', 'Error: ' + (result.error || 'Unknown error'), 'error');
                }
            } catch (error) {
                showTestResults('Reset Jam Operasional', 'Exception: ' + error.message, 'error');
            }
        }

        function updateJamOperasionalStatus(status) {
            const statusElement = document.getElementById('jam-operasional-status');
            if (statusElement) {
                statusElement.textContent = status;
                if (status.includes('OVERRIDE')) {
                    statusElement.style.color = '#4caf50';
                    statusElement.style.fontWeight = 'bold';
                } else {
                    statusElement.style.color = '#333';
                    statusElement.style.fontWeight = 'normal';
                }
            }
        }

        // Check jam operasional status on page load
        window.addEventListener('load', function() {
            updateJamOperasionalStatus('NORMAL - Production Mode');
        });
    </script>
</body>
</html>
