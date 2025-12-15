<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loket <?= $nomor_loket ?> - RSUD RA. Kartini Jepara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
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
            background: var(--white);
            height: 100vh;
            overflow: hidden;
            color: var(--dark);
        }
        
        .loket-container {
            height: 100vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        
        .header {
            background: var(--white);
            padding: 0.5rem 0;
            border-bottom: 2px solid var(--light-gray);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
        }
        
        .header-left {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .header-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
        }
        
        .header-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        
        .header-logo i {
            font-size: 1.5rem;
            color: var(--primary-blue);
        }
        
        .header-text {
            display: flex;
            flex-direction: column;
        }
        
        .header h1 {
            font-size: 1.3rem;
            font-weight: 800;
            margin: 0;
            color: var(--primary-blue);
            line-height: 1.2;
        }
        
        .header .subtitle {
            font-size: 0.8rem;
            color: var(--neutral-gray);
            margin-top: 0.1rem;
            font-weight: 600;
        }
        
        .header-right {
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }
        
        .loket-info {
            background: var(--primary-blue);
            border-radius: 8px;
            padding: 0.5rem 1rem;
            color: var(--white);
            font-weight: 700;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .loket-info i {
            font-size: 1rem;
        }
        
        .status-indicator {
            width: 8px;
            height: 8px;
            background: var(--success-green);
            border-radius: 50%;
            animation: pulse 2s infinite;
        }
        
        .header-controls {
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }
        
        .btn-back {
            background: var(--light-gray);
            border: 2px solid var(--neutral-gray);
            border-radius: 6px;
            padding: 0.5rem 0.8rem;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            cursor: pointer;
            transition: all 0.3s ease;
            color: var(--neutral-gray);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.8rem;
        }
        


        .btn-settings {
            background: var(--accent-blue);
            border: 2px solid var(--accent-blue);
            border-radius: 6px;
            padding: 0.5rem 0.8rem;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            cursor: pointer;
            transition: all 0.3s ease;
            color: var(--white);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.8rem;
        }
        
        .btn-settings:hover {
            background: var(--secondary-blue);
            border-color: var(--secondary-blue);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(96, 165, 250, 0.3);
        }
        
        .btn-settings:active {
            transform: translateY(0);
        }
        
        .btn-back:hover {
            background: var(--neutral-gray);
            color: var(--white);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(107, 114, 128, 0.3);
        }
        
        .btn-back:active {
            transform: translateY(0);
        }
        

        
        .btn-reload {
            background: var(--light-gray);
            border: 2px solid var(--primary-blue);
            border-radius: 8px;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            color: var(--primary-blue);
        }
        
        .btn-reload:hover {
            background: var(--primary-blue);
            color: var(--white);
            transform: scale(1.1);
        }
        
        .btn-reload:active {
            transform: scale(0.95);
        }
        
        .btn-reload.loading {
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        /* Responsive Design untuk Header */
        @media (max-width: 768px) {
            .header {
                padding: 0.4rem 0;
            }
            
            .header-content {
                padding: 0 1rem;
            }
            
            .header-left {
                gap: 0.8rem;
            }
            
            .header-logo {
                width: 35px;
                height: 35px;
            }
            
            .header-logo i {
                font-size: 1.3rem;
            }
            
            .header h1 {
                font-size: 1.1rem;
            }
            
            .header .subtitle {
                font-size: 0.7rem;
            }
            
            .header-controls {
                gap: 0.6rem;
            }
            
            .btn-back, .btn-settings {
                padding: 0.4rem 0.6rem;
                font-size: 0.75rem;
            }
            
            .loket-info {
                padding: 0.4rem 0.8rem;
                font-size: 0.8rem;
            }
        }
        
        @media (max-width: 480px) {
            .header-content {
                flex-direction: column;
                gap: 0.8rem;
                padding: 0.5rem 1rem;
            }
            
            .header-left {
                justify-content: center;
            }
            
            .header-right {
                justify-content: center;
                flex-wrap: wrap;
            }
            
            .header-controls {
                order: 1;
            }
            
            .loket-info {
                order: 2;
            }
            
            .btn-back, .btn-settings {
                padding: 0.3rem 0.5rem;
                font-size: 0.7rem;
            }
        }
        
        .auto-reload-status {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.8rem;
            color: var(--neutral-gray);
            font-weight: 600;
        }
        
        .auto-reload-status i {
            font-size: 0.6rem;
        }
        
        .auto-reload-status.off i {
            color: var(--neutral-gray);
        }
        
        .auto-reload-status.off span {
            color: var(--neutral-gray);
        }
        
        /* Notification System */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background: var(--white);
            border-radius: 8px;
            padding: 1rem 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
            display: flex;
            align-items: center;
            gap: 0.8rem;
            font-weight: 600;
            transform: translateX(400px);
            transition: transform 0.3s ease;
            z-index: 1000;
            max-width: 300px;
        }
        
        .notification.show {
            transform: translateX(0);
        }

        /* Speech Status Indicator */
        .speech-status {
            position: fixed;
            top: 80px;
            right: 20px;
            background: var(--accent-blue);
            color: var(--white);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            opacity: 0;
            transform: translateY(-20px);
            transition: all 0.3s ease;
            z-index: 999;
        }

        .speech-status.show {
            opacity: 1;
            transform: translateY(0);
        }

        .speech-status.speaking {
            background: var(--success-green);
            animation: pulse 1s infinite;
        }
        
        .notification-success {
            border-left: 4px solid var(--success-green);
            color: var(--success-green);
        }
        
        .notification-error {
            border-left: 4px solid var(--danger-red);
            color: var(--danger-red);
        }
        
        .notification-warning {
            border-left: 4px solid var(--warning-orange);
            color: var(--warning-orange);
        }
        
        .notification-info {
            border-left: 4px solid var(--primary-blue);
            color: var(--primary-blue);
        }
        
        .notification i {
            font-size: 1.2rem;
        }
        
        .main-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            padding: 2rem;
            height: calc(100vh - 120px);
            overflow: hidden;
        }
        
        .left-panel {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            position: relative;
        }
        
        .waiting-list {
            background: var(--white);
            border-radius: 10px;
            padding: 0.8rem;
            border: 2px solid var(--light-gray);
            flex: 1;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            margin-bottom: 0.5rem;
        }

        .queue-summary {
            background: var(--white);
            border-radius: 12px;
            padding: 1.2rem;
            border: 2px solid var(--light-gray);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            position: relative;
            overflow: hidden;
            margin-bottom: 1rem;
        }

        .queue-summary::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-blue), #3b82f6);
        }

        .queue-summary h3 {
            font-size: 1.1rem;
            margin-bottom: 1rem;
            color: var(--primary-blue);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .queue-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0.8rem;
        }

        .queue-stat-item {
            background: linear-gradient(135deg, #f8fafc, #f1f5f9);
            border-radius: 6px;
            padding: 0.5rem;
            text-align: center;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        .queue-stat-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .queue-stat-letter {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--primary-blue);
            margin-bottom: 0.3rem;
        }

        .queue-stat-count {
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--success-green);
        }

        .queue-stat-count.zero {
            color: var(--neutral-gray);
        }

        .repeat-call-dropdown {
            background: var(--white);
            border-radius: 10px;
            padding: 0.8rem;
            border: 2px solid var(--light-gray);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .repeat-call-dropdown::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--accent-blue), var(--secondary-blue));
        }

        .repeat-call-dropdown h3 {
            font-size: 1rem;
            margin-bottom: 0.8rem;
            color: var(--accent-blue);
            text-align: center;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .dropdown-container {
            display: flex;
            flex-direction: column;
            gap: 12px;
            align-items: center;
        }

        .repeat-dropdown {
            width: 100%;
            padding: 10px 12px;
            border: 2px solid var(--accent-blue);
            border-radius: 8px;
            background: var(--white);
            color: var(--text-primary);
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            outline: none;
        }

        .repeat-dropdown:focus {
            border-color: var(--secondary-blue);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .repeat-dropdown:hover {
            border-color: var(--secondary-blue);
        }

        .btn-repeat-dropdown {
            width: 100%;
            padding: 12px 16px;
            background: var(--accent-blue);
            color: var(--white);
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-repeat-dropdown:hover:not(:disabled) {
            background: var(--secondary-blue);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .btn-repeat-dropdown:disabled {
            background: var(--neutral-gray);
            cursor: not-allowed;
            opacity: 0.6;
        }

        .repeat-items {
            max-height: 180px;
            overflow-y: auto;
            padding-right: 0.5rem;
            scrollbar-width: thin;
            scrollbar-color: var(--accent-blue) var(--light-gray);
            min-height: 180px;
            margin-bottom: 10px;
        }

        .repeat-items::-webkit-scrollbar {
            width: 8px;
        }

        .repeat-items::-webkit-scrollbar-track {
            background: var(--light-gray);
            border-radius: 4px;
        }

                .repeat-items::-webkit-scrollbar-thumb {
            background: var(--accent-blue);
            border-radius: 4px;
            border: 1px solid var(--light-gray);
        }
        }

        .repeat-items::-webkit-scrollbar-thumb:hover {
            background: var(--secondary-blue);
        }

        .repeat-item {
            background: var(--white);
            border-radius: 6px;
            padding: 6px 8px;
            margin-bottom: 6px;
            border-left: 3px solid var(--accent-blue);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            position: relative;
            overflow: hidden;
        }

        .repeat-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--accent-blue);
            transition: all 0.3s ease;
        }

        .repeat-item:hover {
            background: var(--light-gray);
            transform: translateX(3px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        }

        .repeat-item:hover::before {
            background: var(--secondary-blue);
            width: 6px;
        }

        .repeat-item.selected {
            background: var(--accent-blue);
            color: var(--white);
            border-left: 3px solid var(--primary-blue);
        }

        .repeat-item.selected::before {
            background: var(--primary-blue);
            width: 6px;
        }

        .repeat-number {
            font-size: 1rem;
            font-weight: 700;
            color: var(--primary-blue);
            font-family: 'Courier New', monospace;
        }

        .repeat-item:hover .repeat-number,
        .repeat-item.selected .repeat-number {
            color: var(--white);
        }

        .repeat-details {
            font-size: 0.8rem;
            color: var(--neutral-gray);
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .repeat-item:hover .repeat-details,
        .repeat-item.selected .repeat-details {
            color: var(--white);
        }
        
        .waiting-list::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--primary-blue), var(--accent-blue));
        }
        
        .waiting-list h3 {
            font-size: 1rem;
            margin-bottom: 0.6rem;
            color: var(--primary-blue);
            text-align: center;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .waiting-items {
            max-height: 140px; /* lebih kecil agar padat */
            overflow-y: auto;
            padding-right: 0.5rem;
            scrollbar-width: thin;
            scrollbar-color: var(--neutral-gray) var(--light-gray);
            flex: 1;
            min-height: 140px;
            margin-bottom: 10px;
        }
        
        .waiting-items::-webkit-scrollbar {
            width: 8px;
        }
        
        .waiting-items::-webkit-scrollbar-track {
            background: var(--light-gray);
            border-radius: 4px;
        }
        
        .waiting-items::-webkit-scrollbar-thumb {
            background: var(--primary-blue);
            border-radius: 4px;
            border: 1px solid var(--light-gray);
        }
        
        .waiting-items::-webkit-scrollbar-thumb:hover {
            background: var(--accent-blue);
        }
        
        .waiting-item {
            background: var(--white);
            border-radius: 6px;
            padding: 6px 8px;
            margin-bottom: 6px;
            border-left: 3px solid var(--primary-blue);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            position: relative;
            overflow: hidden;
        }
        
        .waiting-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--primary-blue);
            transition: all 0.3s ease;
        }
        
        .waiting-item:hover {
            background: var(--light-gray);
            transform: translateX(3px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        }
        
        .waiting-item:hover::before {
            background: var(--accent-blue);
            width: 6px;
        }
        
        .waiting-item.selected {
            background: var(--primary-blue);
            color: var(--white);
            border-left-color: var(--danger-red);
            transform: scale(1.02);
        }
        
        .waiting-item.selected::before {
            background: var(--danger-red);
            width: 6px;
        }
        
        .waiting-item.selected .waiting-number {
            color: var(--white);
        }
        
        .waiting-item.selected .waiting-details {
            color: var(--white);
        }
        
        /* .waiting-time removed for cleaner display */
        
        .waiting-number {
            font-size: 1.4rem;
            font-weight: 900;
            color: var(--primary-blue);
            margin-bottom: 0.2rem;
            font-family: 'Courier New', monospace;
            letter-spacing: 1px;
        }
        
        .waiting-details {
            font-size: 0.85rem;
            color: var(--dark);
            font-weight: 600;
            margin-bottom: 0.15rem;
        }
        
        /* .waiting-time styles removed for cleaner display */
        
        .action-buttons {
            background: var(--white);
            border-radius: 10px;
            padding: 8px;
            border: 2px solid var(--light-gray);
            text-align: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            position: sticky;
            bottom: 0;
            z-index: 10;
            overflow: hidden;
            margin-top: 5px;
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
        }
        
        .action-buttons::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--danger-red), var(--warning-orange));
        }
        
        .action-buttons h3 {
            font-size: 1rem;
            margin-bottom: 0.5rem;
            color: var(--danger-red);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .action-buttons h3 i {
            font-size: 1.2rem;
        }
        
        .btn-call {
            background: linear-gradient(135deg, var(--danger-red), #b91c1c);
            border: none;
            border-radius: 10px;
            padding: 0.8rem 1.5rem;
            color: var(--white);
            font-weight: 700;
            font-size: 1.1rem;
            margin: 0.4rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            min-width: 180px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            position: relative;
            overflow: hidden;
        }
        
        .btn-call::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn-call:hover::before {
            left: 100%;
        }
        
        .btn-call:hover {
            background: linear-gradient(135deg, #b91c1c, var(--danger-red));
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(220, 38, 38, 0.4);
            color: var(--white);
        }
        
        .btn-call:disabled {
            background: var(--neutral-gray);
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
            opacity: 0.6;
        }
        
        .btn-call:disabled:hover {
            background: var(--neutral-gray);
            transform: none;
            box-shadow: none;
        }
        

        

        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .right-panel {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .right-panel-row {
            display: flex;
            gap: 1rem;
            width: 100%;
        }

        .right-panel-left {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .right-panel-right {
            flex: 0 0 300px;
            display: flex;
            flex-direction: column;
        }

        .current-serving {
            margin-bottom: 0.5rem;
        }
        
        .current-serving {
            background: var(--white);
            border-radius: 10px;
            padding: 0.8rem;
            border: 2px solid var(--light-gray);
            text-align: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            position: relative;
            overflow: hidden;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        .current-serving::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--success-green), #10b981);
        }
        
        .current-serving h3 {
            font-size: 1rem;
            margin-bottom: 0.6rem;
            color: var(--success-green);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
        }
        
        .current-serving h3 i {
            font-size: 1.2rem;
        }
        
        .serving-number {
            font-size: 2.5rem;
            font-weight: 900;
            color: var(--success-green);
            text-shadow: 2px 2px 4px rgba(5, 150, 105, 0.2);
            margin: 1rem 0;
            animation: pulse 2s infinite;
            font-family: 'Courier New', monospace;
            letter-spacing: 1px;
            background: linear-gradient(135deg, var(--success-green), #10b981);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .serving-details {
            font-size: 1rem;
            color: var(--success-green);
            margin-bottom: 0.6rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
        }
        
        .serving-details i {
            font-size: 1rem;
        }
        

        
        .recent-item:hover .recent-number,
        .recent-item:hover .recent-details {
            color: var(--white);
        }
        
        /* Notifications */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background: var(--white);
            border-radius: 8px;
            padding: 1rem 1.5rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            border-left: 4px solid var(--primary-blue);
            transform: translateX(400px);
            transition: transform 0.3s ease;
            z-index: 1000;
            max-width: 350px;
        }
        
        .notification.show {
            transform: translateX(0);
        }
        
        .notification-content {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            font-weight: 600;
        }
        
        .notification-success {
            border-left-color: var(--success-green);
        }
        
        .notification-error {
            border-left-color: var(--danger-red);
        }
        
        .notification-info {
            border-left-color: var(--primary-blue);
        }
        
        .notification i {
            font-size: 1.2rem;
        }
        
        .notification-success i {
            color: var(--success-green);
        }
        
        .notification-error i {
            color: var(--danger-red);
        }
        
        .notification-info i {
            color: var(--primary-blue);
        }
        
        /* Animations */
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        /* Responsive */
        @media (max-width: 1200px) {
            .main-content {
                grid-template-columns: 1fr;
                gap: 1.5rem;
                max-width: 100%;
                padding: 1.5rem;
            }
            
            .right-panel {
                order: -1;
            }
            
            .header-content {
                padding: 0 1.5rem;
            }
        }
        
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 0.8rem;
                text-align: center;
                padding: 0 1rem;
            }
            
            .header-left {
                flex-direction: column;
                gap: 0.8rem;
            }
            
            .header h1 {
                font-size: 1.4rem;
                text-align: center;
            }
            
            .header .subtitle {
                font-size: 0.8rem;
                text-align: center;
            }
            
            .header .loket-info {
                font-size: 0.9rem;
                padding: 0.5rem 1rem;
            }
            
            .header-controls {
                order: -1;
                margin-bottom: 0.5rem;
            }
            
            .btn-back {
                padding: 0.5rem 0.8rem;
                font-size: 0.8rem;
            }
            
            .btn-reload {
                width: 32px;
                height: 32px;
            }
            
            .main-content {
                padding: 1rem;
                gap: 1rem;
                height: calc(100vh - 160px);
            }
            
            .waiting-list h3,
            .action-buttons h3,
            .current-serving h3 {
                font-size: 1.2rem;
            }
            
            .serving-number {
                font-size: 3rem;
            }
            
            .btn-call {
                min-width: 160px;
                padding: 1rem 1.5rem;
                font-size: 1rem;
                margin: 0.5rem;
            }
            
            .waiting-item {
                padding: 1rem;
            }
            
            .waiting-number {
                font-size: 1.8rem;
            }
        }
        
        @media (max-width: 480px) {
            .header h1 {
                font-size: 1.2rem;
            }
            
            .header .subtitle {
                font-size: 0.7rem;
            }
            
            .header-logo {
                width: 40px;
                height: 40px;
            }
            
            .header .loket-info {
                font-size: 0.8rem;
                padding: 0.4rem 0.8rem;
            }
            
            .header-controls {
                gap: 0.5rem;
            }
            
            .btn-back {
                padding: 0.4rem 0.6rem;
                font-size: 0.7rem;
            }
            
            .btn-reload {
                width: 28px;
                height: 28px;
            }
            
            .auto-reload-status {
                font-size: 0.7rem;
            }
            
            .main-content {
                padding: 0.8rem;
                gap: 0.8rem;
                height: calc(100vh - 150px);
            }
            
            .waiting-list,
            .action-buttons,
            .current-serving {
                padding: 1rem;
            }
            
            .serving-number {
                font-size: 2.5rem;
            }
            
            .btn-call {
                min-width: 140px;
                padding: 0.8rem 1.2rem;
                font-size: 0.9rem;
            }
            
            .notification {
                right: 10px;
                left: 10px;
                max-width: none;
            }
        }
        
        
        .recent-calls {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 25px;
            padding: 1.5rem;
            border: 2px solid rgba(255, 255, 255, 0.2);
            flex: 1;
        }
        
        .recent-calls h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #9b59b6;
            text-align: center;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }
        
        .recent-list {
            max-height: 250px;
            overflow-y: auto;
        }
        
        .recent-item {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 0.8rem;
            margin-bottom: 0.8rem;
            border-left: 4px solid #9b59b6;
            transition: all 0.3s ease;
        }
        
        .recent-item:hover {
            background: rgba(255, 255, 255, 0.2);
        }
        
        .recent-number {
            font-size: 1.3rem;
            font-weight: 700;
            color: #9b59b6;
            margin-bottom: 0.3rem;
        }
        
        .recent-details {
            font-size: 0.9rem;
            opacity: 0.8;
        }
        
        .footer {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 1rem 0;
            text-align: center;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .footer .status {
            font-size: 1.2rem;
            font-weight: 600;
            color: #3498db;
        }
        
        .footer .time {
            font-size: 1rem;
            opacity: 0.8;
            margin-top: 0.3rem;
        }
        
        /* Animations */
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        /* Scrollbar styling */
        .waiting-items::-webkit-scrollbar,
        .recent-list::-webkit-scrollbar {
            width: 8px;
        }
        
        .waiting-items::-webkit-scrollbar-track,
        .recent-list::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }
        
        .waiting-items::-webkit-scrollbar-thumb,
        .recent-list::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 10px;
        }
        
        .waiting-items::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.5);
        }
        
        /* Responsive */
        @media (max-width: 1200px) {
            .main-content {
                grid-template-columns: 1fr;
                height: calc(100vh - 120px);
            }
        }
        
        @media (max-width: 768px) {
            .header h1 {
                font-size: 2rem;
            }
            
            .serving-number {
                font-size: 3rem;
            }
            
            .main-content {
                padding: 1rem;
                gap: 1rem;
            }
            
            .btn-call {
                min-width: 150px;
                font-size: 1.1rem;
            }
        }
        
        @media (max-width: 480px) {
            .header h1 {
                font-size: 1.5rem;
            }
            
            .serving-number {
                font-size: 2.5rem;
            }
            
            .main-content {
                padding: 0.5rem;
            }
        }
        
        /* Layanan Selector Styling */
        .layanan-selector {
            background: var(--white);
            border-radius: 8px;
            padding: 0.8rem;
            border: 2px solid var(--light-gray);
            margin-bottom: 1rem;
        }
        
        .layanan-selector label {
            color: var(--primary-blue);
            font-weight: 600;
            margin-bottom: 0.5rem;
            display: block;
        }
        
        .layanan-selector select {
            width: 100%;
            border: 2px solid var(--light-gray);
            border-radius: 8px;
            padding: 0.6rem;
            font-weight: 600;
            color: var(--dark);
            background: var(--white);
            transition: all 0.3s ease;
        }
        
        .layanan-selector select:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.1);
        }
        
        .layanan-selector select:hover {
            border-color: var(--accent-blue);
        }
        
        .layanan-hint {
            margin-top: 0.3rem;
            font-size: 0.75rem;
            color: var(--neutral-gray);
        }

        

    </style>
</head>
<body>
    <div class="loket-container">
        <!-- Header -->
        <div class="header">
            <div class="header-content">
                <div class="header-left">
                    <div class="header-logo">
                        <img src="<?= base_url('assets/images/logo-rsud.jpg') ?>" alt="Logo RSUD RA. Kartini Jepara" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <i class="fas fa-hospital-alt" style="display: none;"></i>
                    </div>
                    <div class="header-text">
                        <h1>RSUD RA. KARTINI JEPARA</h1>
                        <div class="subtitle">SISTEM ANTRIAN DIGITAL TPPRJ</div>
                    </div>
                </div>

                <div class="header-right">
                                    <div class="header-controls">
                    <a href="<?= base_url('loket') ?>" class="btn-back" title="Kembali ke Pilih Loket">
                        <i class="fas fa-arrow-left"></i>
                        KEMBALI
                    </a>
                    <a href="<?= base_url('settings') ?>" class="btn-settings" title="Pengaturan Sistem">
                        <i class="fas fa-cog"></i>
                        SETTINGS
                    </a>
                    <button class="btn-reload" onclick="manualReload()" title="Reload Manual">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                    <div class="auto-reload-status" id="auto-reload-status">
                        <i class="fas fa-circle" style="color: var(--success-green);"></i>
                        <span>Auto</span>
                    </div>
                </div>
                    <div class="loket-info">
                        <i class="fas fa-desktop"></i>
                        <strong>LOKET <?= $nomor_loket ?></strong>
                        <div class="status-indicator"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Left Panel -->
            <div class="left-panel">
                <!-- Waiting List -->
                <div class="waiting-list">
                    <h3><i class="fas fa-clock"></i>DAFTAR MENUNGGU</h3>
                    <div class="waiting-items" id="waiting-items">
                        <!-- Will be populated by JavaScript -->
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="action-buttons">
                    <h3><i class="fas fa-bullhorn"></i>AKSI</h3>
                    
                    <!-- Dropdown Pilihan Layanan -->
                    <div class="layanan-selector">
                        <label for="layanan-select">
                            <i class="fas fa-tag"></i> PILIH LAYANAN
                        </label>
                        <select id="layanan-select" class="form-select">
                            <option value="">-- Pilih Layanan --</option>
                            <?php foreach ($layanan_list as $layanan): ?>
                            <option value="<?= $layanan->id ?>"><?= $layanan->huruf ?> - <?= $layanan->keterangan ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="layanan-hint">
                            <i class="fas fa-info-circle"></i> Pilih layanan yang akan dilayani
                        </div>
                    </div>

                    
                    <button class="btn btn-call" id="btn-call-next" onclick="callNext()" disabled>
                        <i class="fas fa-volume-up"></i>PANGGIL BERIKUTNYA
                    </button>
                </div>
            </div>
            
            <!-- Right Panel -->
            <div class="right-panel">
                <div class="right-panel-row">
                    <!-- Left Column -->
                    <div class="right-panel-left">
                        <!-- Current Serving -->
                        <div class="current-serving">
                            <h3><i class="fas fa-user-check"></i>SEDANG DILAYANI</h3>
                            <div class="serving-number" id="serving-number">--</div>
                            <div class="serving-details" id="serving-service">
                                <i class="fas fa-tag"></i>Layanan
                            </div>
                        </div>

                        <!-- Repeat Call Dropdown -->
                        <div class="repeat-call-dropdown">
                            <h3><i class="fas fa-redo"></i>PANGGIL ULANG TIKET</h3>
                            <div class="dropdown-container">
                                <select id="repeat-ticket-dropdown" class="repeat-dropdown" onclick="loadRepeatCallListOnDemand()" onchange="selectRepeatTicketFromDropdown(this.value)">
                                    <option value="">-- Klik untuk memuat tiket yang bisa diulang --</option>
                                </select>
                                <button id="btn-repeat-from-dropdown" class="btn-repeat-dropdown" onclick="callRepeatTicket()" disabled>
                                    <i class="fas fa-volume-up"></i> PANGGIL ULANG
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="right-panel-right">
                        <!-- Queue Summary -->
                        <div class="queue-summary">
                            <h3><i class="fas fa-chart-bar"></i>REKAP ANTRIAN</h3>
                            <div class="queue-stats" id="queue-stats">
                                <!-- Will be populated by JavaScript -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <div class="container">
                <div class="status" id="status">Status: Siap</div>
            </div>
        </div>

        <!-- Speech Status Indicator -->
        <div class="speech-status" id="speech-status">
            <i class="fas fa-volume-up"></i> <span id="speech-text">Siap</span>
        </div>
        
        <!-- Voice Settings (floating) -->
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let currentTicket = null;
        let selectedTicket = null;
        
        // TTS removed from loket - only works on display monitor
        function populateVoiceSelect(voices) {
            const select = document.getElementById('voice-select');
            if (!select) return;
            const current = select.value;
            select.innerHTML = '';
            voices.forEach(v => {
                const opt = document.createElement('option');
                opt.value = v.name;
                opt.textContent = `${v.name} (${v.lang})`;
                select.appendChild(opt);
            });
            // Try to keep selection
            const saved = getSavedVoiceName();
            if (saved && voices.some(v => v.name === saved)) {
                select.value = saved;
            } else if (current && voices.some(v => v.name === current)) {
                select.value = current;
            }
        }
        function setSelectedVoiceByName(voices, name) {
            const voice = voices.find(v => v.name === name);
            if (voice) {
                selectedVoice = voice;
                saveVoiceName(voice.name);
                console.log('Selected voice (manual):', voice.name, 'Lang:', voice.lang);
                const select = document.getElementById('voice-select');
                if (select) select.value = voice.name;
                return true;
            }
            return false;
        }
        // Find preferred voice with priority:
        // 1) Voice lang = 'id-ID' dengan nama mengandung 'female'|'perempuan'|'wanita' atau 'Google Bahasa Indonesia'
        // 2) Voice lang = 'id-ID' apa saja
        // 3) Fallback default
        function findPreferredVoice(voices) {
            if (!voices || voices.length === 0) return null;
            const idVoices = voices.filter(v => v && v.lang && v.lang.toLowerCase() === 'id-id');
            const femaleIdPatterns = [/female/i,/perempuan/i,/wanita/i,/google\s*baha\w*\s*indonesia/i];
            // 1) Indonesian female-like voices
            for (const p of femaleIdPatterns) { const f = idVoices.find(v => p.test(v.name)); if (f) return f; }
            // 2) Any Indonesian voice
            if (idVoices.length) return idVoices[0];
            // 3) Fallback
            return voices[0] || null;
        }

        // Try to choose a voice immediately using current voices list
        function ensureVoiceNow() {
            if (selectedVoice) return true;
            const voices = speechSynthesis.getVoices();
            if (!voices || voices.length === 0) return false;
            // If there is a saved one, use it
            const saved = getSavedVoiceName();
            if (saved && setSelectedVoiceByName(voices, saved)) return true;
            // Otherwise use preferred voice finder
            const best = findPreferredVoice(voices);
            if (best) { selectedVoice = best; saveVoiceName(best.name); console.log('Selected voice (ensure now):', best.name, best.lang); return true; }
            return false;
        }

        // Delay execution until voice likely ready (quick retries)
        function delayUntilVoiceReady(callback, args = [], maxRetries = 8, interval = 200) {
            if (selectedVoice || ensureVoiceNow()) {
                return callback.apply(null, args);
            }
            if (maxRetries <= 0) {
                console.warn('Voice not ready after retries, proceeding with default');
                return callback.apply(null, args);
            }
            setTimeout(() => delayUntilVoiceReady(callback, args, maxRetries - 1, interval), interval);
        }
        

        // Format Indonesian date with proper formatting
        function formatIndonesianDate(date) {
            const options = {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            };
            
            return date.toLocaleDateString('id-ID', options);
        }

        // Format ticket time (HH:MM)
        function formatTicketTime(date) {
            if (!date || isNaN(date.getTime())) return '--:--';
            
            return date.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit'
            });
        }

        // Format ticket date (DD/MM/YYYY)
        function formatTicketDate(date) {
            if (!date || isNaN(date.getTime())) return '--/--/----';
            
            return date.toLocaleDateString('id-ID', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric'
            });
        }
        
        // Load waiting list
        function loadWaitingList() {
            // Get selected layanan
            const layananSelect = document.getElementById('layanan-select');
            const selectedLayananId = layananSelect.value;
            
            if (!selectedLayananId) {
                // If no layanan selected, show empty list and disable call button
                updateWaitingList([]);
                return;
            }
            
            fetch('<?= base_url("loket/list_waiting") ?>?loket_id=<?= $nomor_loket ?>&layanan_id=' + selectedLayananId)
                .then(response => response.json())
                .then(data => {
                    console.log('Waiting list data:', data);
                    if (data && data.success && data.data && Array.isArray(data.data)) {
                        updateWaitingList(data.data);
                    } else {
                        updateWaitingList([]);
                    }
                })
                .catch(error => {
                    console.error('Error loading waiting list:', error);
                    updateWaitingList([]);
                });
        }

        // Load queue summary for all categories A-H
        function loadQueueSummary() {
            fetch('<?= base_url("loket/queue_summary") ?>?loket_id=<?= $nomor_loket ?>')
                .then(response => response.json())
                .then(data => {
                    console.log('Queue summary data:', data);
                    if (data && data.success && data.data) {
                        updateQueueSummary(data.data);
                    } else {
                        updateQueueSummary({});
                    }
                })
                .catch(error => {
                    console.error('Error loading queue summary:', error);
                    updateQueueSummary({});
                });
        }

        // Update queue summary display
        function updateQueueSummary(summaryData) {
            const queueStats = document.getElementById('queue-stats');
            if (!queueStats) return;

            // Define queue categories A-H
            const categories = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];
            
            queueStats.innerHTML = '';
            
            categories.forEach(letter => {
                const count = summaryData[letter] || 0;
                
                const statItem = document.createElement('div');
                statItem.className = 'queue-stat-item';
                
                statItem.innerHTML = `
                    <div class="queue-stat-letter">Antrian ${letter}</div>
                    <div class="queue-stat-count ${count === 0 ? 'zero' : ''}">${count}</div>
                `;
                
                queueStats.appendChild(statItem);
            });
        }

        // Load repeat call list on demand (manual only)
        function loadRepeatCallListOnDemand() {
            console.log('Loading repeat call list on demand for loket:', <?= $nomor_loket ?>);
            
            // Change dropdown text to show loading
            const dropdown = document.getElementById('repeat-ticket-dropdown');
            if (dropdown.options.length === 1) {
                dropdown.options[0].text = '-- Memuat tiket... --';
                loadRepeatCallList();
            }
        }
        
        // Load repeat call list
        function loadRepeatCallList() {
                    console.log('Loading repeat call list for loket:', <?= $nomor_loket ?>);
        
        fetch('<?= base_url("loket/list_all_called_tickets") ?>?loket_id=<?= $nomor_loket ?>')
                .then(response => {
                    console.log('Response status:', response.status);
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('All called tickets data:', data);
                    if (data && data.success && data.data && Array.isArray(data.data)) {
                        updateRepeatCallDropdown(data.data);
                    } else if (data && data.error) {
                        console.error('API Error:', data.error);
                        updateRepeatCallDropdown([]);
                    } else {
                        console.log('No data or invalid format');
                        updateRepeatCallDropdown([]);
                    }
                })
                .catch(error => {
                    console.error('Error loading all called tickets:', error);
                    updateRepeatCallDropdown([]);
                });
        }
        
        // Update waiting list
        function updateWaitingList(tickets) {
            const container = document.getElementById('waiting-items');
            container.innerHTML = '';
            
            // Reset selection when list updates
            selectedTicket = null;
            
            // Reset repeat call dropdown
            const repeatDropdown = document.getElementById('repeat-ticket-dropdown');
            if (repeatDropdown) {
                repeatDropdown.selectedIndex = 0;
                document.getElementById('btn-repeat-from-dropdown').disabled = true;
            }
            
            if (tickets && tickets.length > 0) {
                tickets.forEach(ticket => {
                    const item = document.createElement('div');
                    item.className = 'waiting-item';
                    item.onclick = (event) => selectTicket(ticket, event);
                    
                    // No time formatting needed
                    
                    item.innerHTML = `
                        <div class="waiting-number">${ticket.ticket_no}</div>
                        <div class="waiting-details">
                            <i class="fas fa-tag"></i>${ticket.service_name || ticket.queue_code}
                        </div>
                    `;
                    container.appendChild(item);
                });
                
                // Enable call button
                document.getElementById('btn-call-next').disabled = false;
            } else {
                container.innerHTML = '<div class="text-center opacity-75" style="padding: 2rem; color: var(--neutral-gray);">Tidak ada antrian menunggu</div>';
                document.getElementById('btn-call-next').disabled = true;
            }
        }

        // Update repeat call dropdown
        function updateRepeatCallDropdown(tickets) {
            const dropdown = document.getElementById('repeat-ticket-dropdown');
            const repeatButton = document.getElementById('btn-repeat-from-dropdown');
            
            // Clear existing options except the first one
            dropdown.innerHTML = '<option value="">-- Pilih Tiket untuk Dipanggil Ulang --</option>';
            
            console.log('Updating repeat call dropdown with tickets:', tickets);
            
            if (tickets && tickets.length > 0) {
                // Limit to 3 most recent tickets
                const recentTickets = tickets.slice(0, 3);
                
                recentTickets.forEach(ticket => {
                    // Determine status and styling
                    const isCurrentlyServing = ticket.status === 'serving';
                    const repeatCount = ticket.repeat_count || 0;
                    const statusText = isCurrentlyServing ? 'SEDANG DILAYANI' : 'BISA DIPANGGIL ULANG';
                    
                    // Only add tickets that can be repeated
                    if (!isCurrentlyServing) {
                        const option = document.createElement('option');
                        option.value = ticket.id;
                        option.textContent = `${ticket.ticket_no} - ${ticket.service_name || ticket.queue_code}`;
                        option.setAttribute('data-ticket', JSON.stringify(ticket));
                        dropdown.appendChild(option);
                    }
                });
                
                // Enable dropdown if there are available tickets
                if (dropdown.options.length > 1) {
                    dropdown.disabled = false;
                    repeatButton.disabled = true; // Button will be enabled when ticket is selected
                } else {
                    dropdown.disabled = true;
                    repeatButton.disabled = true;
                }
            } else {
                dropdown.disabled = true;
                repeatButton.disabled = true;
            }
        }
        


        // Select repeat ticket from dropdown
        function selectRepeatTicketFromDropdown(ticketId) {
            if (!ticketId) {
                selectedTicket = null;
                document.getElementById('btn-repeat-from-dropdown').disabled = true;
                return;
            }
            
            const dropdown = document.getElementById('repeat-ticket-dropdown');
            const selectedOption = dropdown.options[dropdown.selectedIndex];
            
            if (selectedOption && selectedOption.getAttribute('data-ticket')) {
                try {
                    const ticket = JSON.parse(selectedOption.getAttribute('data-ticket'));
                    selectedTicket = ticket;
                    
                    // Enable repeat button
                    document.getElementById('btn-repeat-from-dropdown').disabled = false;
                    
                    // Show selection feedback
                    showNotification(`Tiket ${ticket.ticket_no} dipilih untuk pengulangan panggilan`, 'info');
                    
                    // Update repeat info
                    updateRepeatInfo(ticket);
                    
                    console.log('Selected repeat ticket from dropdown:', ticket);
                } catch (error) {
                    console.error('Error parsing ticket data:', error);
                    // Error notification removed - silent fail
                }
            }
        }

        // Select ticket from waiting list
        function selectTicket(ticket, event) {
            if (!ticket || !event) {
                console.error('Invalid ticket or event in selectTicket');
                return;
            }
            
            // Remove previous selection from both lists
            document.querySelectorAll('.waiting-item, .repeat-item').forEach(item => {
                item.classList.remove('selected');
            });
            
            // Add selection to clicked item
            event.currentTarget.classList.add('selected');
            selectedTicket = ticket;
            
            console.log('Selected ticket:', ticket);
        }
        

        
        // Call next ticket
        function callNext() {
            // Get selected layanan
            const layananSelect = document.getElementById('layanan-select');
            const selectedLayananId = layananSelect.value;
            
            if (!selectedLayananId) {
                showNotification('Silakan pilih layanan terlebih dahulu!', 'warning');
                return;
            }
            
            console.log('Calling next ticket for loket:', <?= $nomor_loket ?>, 'Layanan ID:', selectedLayananId);
        
        fetch('<?= base_url("loket/call_next") ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    nomor_loket: <?= $nomor_loket ?>,
                    layanan_id: selectedLayananId
                })
            })
                .then(response => {
                    console.log('Call next response status:', response.status);
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Call next response data:', data);
                    
                    if (data.success) {
                        currentTicket = data.ticket;
                        
                        // Set serving start time for real-time tracking
                        currentTicket.serving_start_time = new Date();
                        
                        // Update current serving
                        document.getElementById('serving-number').textContent = data.ticket.ticket_no;
                        document.getElementById('serving-service').innerHTML = `
                            <i class="fas fa-tag"></i>${data.ticket.service_name || data.ticket.queue_code}
                        `;
                        
                        // Set serving start time for real-time tracking
                        currentTicket.serving_start_time = new Date();
                        
                        
                        // TTS disabled on loket - announcements only on display monitor
                        announceTicket(data.ticket.ticket_no, data.ticket.service_name || data.ticket.queue_code);
                        
                        // Update status
                        document.getElementById('status').textContent = `Status: Memanggil ${data.ticket.ticket_no}`;
                        
                        // Reload waiting list only - repeat call list manual
                        setTimeout(() => {
                            loadWaitingList();
                            // Manual reload for repeat call list after successful call
                            loadRepeatCallList();
                        }, 1000);
                        
                        console.log('Ticket called successfully, reloading lists...');
                    } else {
                        showNotification('Gagal memanggil tiket: ' + (data.message || data.error), 'error');
                    }
                })
                .catch(error => {
                    console.error('Error calling next ticket:', error);
                    showNotification('Terjadi kesalahan saat memanggil tiket', 'error');
                });
        }
        


        // Call repeat ticket from dropdown
        function callRepeatTicket() {
            const dropdown = document.getElementById('repeat-ticket-dropdown');
            const selectedTicketId = dropdown.value;
            
            if (!selectedTicketId) {
                showNotification('Silakan pilih tiket dari dropdown terlebih dahulu', 'error');
                return;
            }
            
            const selectedOption = dropdown.options[dropdown.selectedIndex];
            if (!selectedOption || !selectedOption.getAttribute('data-ticket')) {
                showNotification('Data tiket tidak valid', 'error');
                return;
            }
            
            try {
                const ticket = JSON.parse(selectedOption.getAttribute('data-ticket'));
                console.log('Calling repeat ticket from dropdown:', ticket);
                
                // Disable button temporarily
                const repeatBtn = document.getElementById('btn-repeat-from-dropdown');
                repeatBtn.disabled = true;
                repeatBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>MENGULANG...';
                
                // Show processing notification
                showNotification('Sedang mengulang panggilan...', 'info');
                
                // Prepare ticket data
                const ticketData = {
                    antrian_id: ticket.id || ticket.ticket_no
                };
                
                console.log('Sending repeat call data from dropdown:', ticketData);
                
                // Call repeat API
                fetch('<?= base_url("loket/repeat_call") ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(ticketData)
                })
                .then(response => {
                    console.log('Repeat call response status:', response.status);
                    
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    
                    return response.json();
                })
                .then(data => {
                    console.log('Repeat call response data:', data);
                    
                    if (data.success) {
                        // TTS disabled on loket - repeat announcements only on display monitor
                        announceTicket(ticket.ticket_no, ticket.service_name || ticket.queue_code);
                        
                        // Update status
                        document.getElementById('status').textContent = `Status: Mengulang panggilan ${ticket.ticket_no}`;
                        
                        // Show success message
                        showNotification(`Berhasil mengulang panggilan ${ticket.ticket_no}`, 'success');
                        
                        // Update repeat count if available
                        if (data.data && data.data.repeat_count !== undefined) {
                            console.log('Updated repeat count:', data.data.repeat_count);
                            showNotification(`Jumlah pengulangan: ${data.data.repeat_count}x`, 'info');
                        }
                        
                        // Reload waiting list and manual update repeat call list
                        setTimeout(() => {
                            loadWaitingList();
                            // Manual reload for repeat call list after successful repeat
                            loadRepeatCallList();
                        }, 1000);
                        
                    } else {
                        const errorMsg = data.message || data.error || 'Gagal mengulang panggilan';
                        console.error('Repeat call failed:', errorMsg);
                        showNotification(errorMsg, 'error');
                    }
                })
                .catch(error => {
                    console.error('Error in repeat call from dropdown:', error);
                    showNotification('Terjadi kesalahan saat mengulang panggilan: ' + error.message, 'error');
                })
                .finally(() => {
                    // Re-enable button
                    const repeatBtn = document.getElementById('btn-repeat-from-dropdown');
                    repeatBtn.disabled = false;
                    repeatBtn.innerHTML = '<i class="fas fa-volume-up"></i> PANGGIL ULANG';
                });
                
            } catch (error) {
                console.error('Error parsing ticket data:', error);
                // Error notification removed - silent fail
            }
        }
        
        // Show notification
        function showNotification(message, type = 'info') {
            // Create notification element
            const notification = document.createElement('div');
            notification.className = `notification notification-${type}`;
            notification.innerHTML = `
                <div class="notification-content">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
                    <span>${message}</span>
                </div>
            `;
            
            // Add to page
            document.body.appendChild(notification);
            
            // Show notification
            setTimeout(() => notification.classList.add('show'), 100);
            
            // Remove after 3 seconds
            setTimeout(() => {
                notification.classList.remove('show');
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }
        
        // Helper: convert number (0..9999) to Indonesian words
        function numberToIndonesianWords(num) {
            num = Number(num);
            if (!Number.isFinite(num) || num < 0) return '';
            if (num === 0) return 'nol';

            const satuan = ['', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan'];

            function underHundred(n) {
                if (n < 10) return satuan[n];
                if (n === 10) return 'sepuluh';
                if (n === 11) return 'sebelas';
                if (n < 20) return `${satuan[n - 10]} belas`;
                const puluh = Math.floor(n / 10);
                const rest = n % 10;
                // Add slight pause in compound numbers for better pronunciation
                return rest ? `${satuan[puluh]} puluh, ${satuan[rest]}` : `${satuan[puluh]} puluh`;
            }

            function underThousand(n) {
                if (n < 100) return underHundred(n);
                if (n === 100) return 'seratus';
                const ratus = Math.floor(n / 100);
                const rest = n % 100;
                const head = ratus === 1 ? 'seratus' : `${satuan[ratus]} ratus`;
                // Add pause between hundreds and remainder for clarity
                return rest ? `${head}, ${underHundred(rest)}` : head;
            }

            if (num < 1000) return underThousand(num);
            if (num === 1000) return 'seribu';
            if (num < 2000) return `seribu, ${underThousand(num - 1000)}`;
            if (num < 10000) {
                const ribu = Math.floor(num / 1000);
                const rest = num % 1000;
                const head = `${satuan[ribu]} ribu`;
                // Add pause between thousands and remainder for clarity
                return rest ? `${head}, ${underThousand(rest)}` : head;
            }
            // Fallback for larger numbers (spell digits)
            return String(num).split('').join(' ');
        }

        // Helper: format ticket code for clearer speech (A10 -> "A sepuluh")
        function formatTicketForSpeech(ticketNo) {
            if (!ticketNo || typeof ticketNo !== 'string') return '';
            const letter = ticketNo.charAt(0).toUpperCase();
            const digits = ticketNo.slice(1);
            const num = parseInt(digits, 10);
            // Huruf natural 
            const letterMap = { 
                A: 'A', B: 'B', C: 'C', D: 'D', E: 'E', F: 'F', G: 'Ge', H: 'H',
                I: 'I', J: 'J', K: 'K', L: 'L', M: 'M', N: 'N', O: 'O', P: 'P',
                Q: 'Q', R: 'R', S: 'S', T: 'T', U: 'U', V: 'V', W: 'W', X: 'X',
                Y: 'Y', Z: 'Z'
            };
            const letterWord = letterMap[letter] || letter;
            if (!isNaN(num)) {
                const words = numberToIndonesianWords(num);
                if (words) return `${letterWord} ${words}`;
            }
            // Fallback: spell each digit
            const spacedDigits = digits.split('').join(' ').trim();
            return spacedDigits ? `${letterWord} ${spacedDigits}` : letterWord;
        }

        // Speak announcement immediately for all tickets
        function speakAnnouncement(ticket) {
            console.log('Speaking announcement for ticket:', ticket);
            
            if (!speechSynthesis) {
                console.error('Speech synthesis not supported');
                return;
            }
            
            // Cancel any ongoing speech
            speechSynthesis.cancel();
            
            // Start speaking immediately (no delays)
            const speechTicket = formatTicketForSpeech(ticket.ticket_no);
            const ticketLetter = ticket.ticket_no.charAt(0).toUpperCase();
            
            // Check if ticket starts with any letter (improved pronunciation for all letters)
            if (/^[A-Z]/.test(ticketLetter)) {
                // For all letters, use clear pronunciation with delay between letter and number
                announceWithDelayForLetter(speechTicket, <?= $nomor_loket ?>, ticket.ticket_no, ticketLetter);
            } else {
                // For other letters, speak in clearer segments if enabled
                const loketWords = numberToIndonesianWords(<?= $nomor_loket ?>);
                if (CLARITY_SEGMENTED) {
                    // Segment 1: "Nomor antrian" - slower with pause
                    speakSegment('Nomor antrian.', { rate: 0.7, pitch: 1.05 }, () => {
                        setTimeout(() => {
                            // Segment 2: ticket (huruf + angka) - with clear pronunciation
                            speakSegment(`${speechTicket}.`, { rate: 0.65, pitch: 1.1 }, () => {
                                setTimeout(() => {
                                    // Segment 3: tujuan loket - clear instruction
                                    speakSegment(`Silahkan menuju loket ${loketWords}.`, { rate: 0.75, pitch: 1.1 });
                                }, 1000); // 1000ms pause before loket instruction
                            });
                        }, 800); // 800ms pause after "nomor antrian"
                    });
                } else {
                    const utterance = new SpeechSynthesisUtterance(
                        `Nomor antrian ${speechTicket}, menuju loket ${loketWords}.`
                    );
                    utterance.lang = 'id-ID';
                    utterance.rate = 0.95;
                    utterance.pitch = 1.15;
                    utterance.volume = 1.0;
                    speakWithIndonesianOnly(utterance);
                }
            }
            
            console.log('Speech synthesis initiated for ticket:', ticket.ticket_no);
        }

        // Function to speak with clear letter pronunciation - with segmented delays
        function speakWithDelayForLetter(speechTicket, loketNo, letter) {
            console.log('Speaking with clear pronunciation for letter:', letter, speechTicket);
            
            // Extract letter and number parts
            const parts = speechTicket.split(' ');
            const letterPart = parts[0]; // "A", "B", "C", etc.
            const numbers = parts.slice(1).join(' '); // "sepuluh", "dua puluh satu", etc.
            
            const loketWords = numberToIndonesianWords(Number(loketNo));
            if (CLARITY_SEGMENTED) {
                // Segment 1: "Nomor antrian" - slower with pause
                speakSegment('Nomor antrian.', { rate: 0.7, pitch: 1.05 }, () => {
                    setTimeout(() => {
                        // Segment 2: huruf - spesialisasi untuk huruf D dan G agar lebih jelas
                        const letterRate = (letterPart === 'D' || letterPart === 'Ge') ? 0.8 : 0.9; // Normal speed for D and G
                        const letterPitch = (letterPart === 'D' || letterPart === 'Ge') ? 1.0 : 1.1; // Lower pitch for D and G clarity
                        speakSegment(`${letterPart}.`, { rate: letterRate, pitch: letterPitch }, () => {
                            setTimeout(() => {
                                // Segment 3: angka - with clear pause after letter
                                speakSegment(`${numbers}.`, { rate: 0.65, pitch: 1.1 }, () => {
                                    setTimeout(() => {
                                        // Segment 4: arah - clear instruction
                                        speakSegment(`Silahkan menuju loket ${loketWords}.`, { rate: 0.75, pitch: 1.1 }, () => {
                                            showSpeechStatus(`Selesai mengumumkan ${letterPart}${parts.slice(1).join('')}`, 'success');
                                            setTimeout(() => hideSpeechStatus(), 2000);
                                        });
                                    }, 1000); // 1000ms pause before loket instruction
                                });
                            }, (letterPart === 'D' || letterPart === 'Ge') ? 1200 : 1000); // Shorter pause for D and G (1.2 seconds)
                        });
                    }, 800); // 800ms pause after "nomor antrian"
                });
            } else {
                const fullText = `Antrian ${letterPart} ${numbers}, menuju loket ${loketWords}.`;
                const utterance = new SpeechSynthesisUtterance(fullText);
                utterance.lang = 'id-ID';
                utterance.rate = 0.95;
                utterance.pitch = 1.15;
                utterance.volume = 1.0;
                speakWithIndonesianOnly(utterance);
            }
        }

        // Send to centralized announcement queue - sound only from display monitor
        function announceTicket(ticketNo, serviceName) {
            console.log('🎯 Counter sending to centralized announcement queue:', ticketNo, 'Service:', serviceName);
            
            const loketNo = <?= $nomor_loket ?>;
            
            // Send to centralized queue via API
            fetch('<?= base_url("announcementqueue/add_to_queue") ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    ticket_code: ticketNo,
                    loket_number: loketNo,
                    priority: 'normal'
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    console.log('✅ Counter announcement queued for rotation:', ticketNo, '→ Loket', loketNo, 'Queue Position:', data.data.queue_position);
                    showSpeechStatus(`${ticketNo} ditambahkan ke antrian (Posisi: ${data.data.queue_position})`, 'success');
                    setTimeout(() => {
                        showSpeechStatus(`Menunggu giliran untuk ${ticketNo} - Suara dari display`, 'info');
                        setTimeout(() => hideSpeechStatus(), 3000);
                    }, 2000);
                } else {
                    console.log('❌ Failed to queue announcement:', data.message);
                    showSpeechStatus(`Gagal menambahkan ${ticketNo} ke antrian`, 'error');
                    setTimeout(() => hideSpeechStatus(), 3000);
                }
            })
            .catch(error => {
                console.error('❌ Error queuing announcement:', error);
                showSpeechStatus(`Error sistem antrian untuk ${ticketNo}`, 'error');
                setTimeout(() => hideSpeechStatus(), 3000);
            });
            
            return;
            
            if (!speechSynthesis) {
                console.error('Speech synthesis not supported');
                showSpeechStatus('Speech synthesis tidak didukung', 'error');
                return;
            }
            
            // Cancel any ongoing speech
            speechSynthesis.cancel();
            
            // Create announcement text
            const speechTicket = formatTicketForSpeech(String(ticketNo));
            const ticketLetter = String(ticketNo).charAt(0).toUpperCase();
            
            // Show speaking status
            showSpeechStatus(`Mengumumkan ${ticketNo}`, 'speaking');
            
            // Check if ticket starts with any letter (improved pronunciation for all letters)
            if (/^[A-Z]/.test(ticketLetter)) {
                // For all letters, use clear pronunciation with delay between letter and number
                announceWithDelayForLetter(speechTicket, <?= $nomor_loket ?>, ticketNo, ticketLetter);
            } else {
                // For other letters, use normal announcement with retry - start immediately
                const loketWords = numberToIndonesianWords(<?= $nomor_loket ?>);
                const announcementText = `Nomor antrian ${speechTicket}, menuju loket ${loketWords}.`;
                console.log('Announcement text:', announcementText);
                
                if (CLARITY_SEGMENTED) {
                    // Segment 1: pembuka - slower with pause
                    speakSegment('Nomor antrian.', { rate: 0.7, pitch: 1.05 }, () => {
                        setTimeout(() => {
                            // Segment 2: isi nomor - clear pronunciation
                            speakSegment(`${speechTicket}.`, { rate: 0.65, pitch: 1.1 }, () => {
                                setTimeout(() => {
                                    // Segment 3: tujuan - clear instruction
                                    speakSegment(`Silahkan menuju loket ${loketWords}.`, { rate: 0.75, pitch: 1.1 }, () => {
                                        showSpeechStatus(`Selesai mengumumkan ${ticketNo}`, 'success');
                                        setTimeout(() => hideSpeechStatus(), 2000);
                                    });
                                }, 1000); // 1000ms pause before loket instruction
                            });
                        }, 800); // 800ms pause after "nomor antrian"
                    });
                } else {
                    // Non-segmented fallback
                    const speakWithRetry = (attempt = 1) => {
                        const utterance = new SpeechSynthesisUtterance(announcementText);
                        utterance.lang = 'id-ID';
                        utterance.rate = 0.95;
                        utterance.pitch = 1.15;
                        utterance.volume = 1.0;
                        utterance.onend = () => {
                            showSpeechStatus(`Selesai mengumumkan ${ticketNo}`, 'success');
                            setTimeout(() => hideSpeechStatus(), 2000);
                        };
                        utterance.onerror = () => {
                            if (attempt < 3) setTimeout(() => speakWithRetry(attempt + 1), 500);
                            else setTimeout(() => hideSpeechStatus(), 3000);
                        };
                        speakWithIndonesianOnly(utterance);
                    };
                    speakWithRetry();
                }
            }
        }

        // Function to announce letter-based tickets with clear pronunciation
        function announceWithDelayForLetter(speechTicket, loketNo, ticketNo, letter) {
            console.log('Clear letter pronunciation announcement for:', ticketNo);
            
            // Extract letter and number parts
            const parts = speechTicket.split(' ');
            const letterPart = parts[0]; // "A", "B", "C", etc.
            const numbers = parts.slice(1).join(' '); // "sepuluh", "dua puluh satu", etc.
            
            // Single utterance with natural pauses (loket in Indonesian words)
            const loketWords2 = numberToIndonesianWords(Number(loketNo));
            const fullAnnouncement = `Nomor antrian. ${letterPart}. ${numbers}. Silahkan menuju loket ${loketWords2}.`;
            
            const utterance = new SpeechSynthesisUtterance(fullAnnouncement);
            utterance.lang = 'id-ID';
            // Normal speed for D and G, faster for others
            utterance.rate = (letterPart === 'D' || letterPart === 'Ge') ? 0.9 : 1.0;
            utterance.pitch = (letterPart === 'D' || letterPart === 'Ge') ? 1.0 : 1.05; // Lower pitch for D and G clarity
            utterance.volume = 1.0;
            
            // Use selected female voice if available
            if (selectedVoice) {
                utterance.voice = selectedVoice;
                console.log('Using selected voice for A-H announcement:', selectedVoice.name);
            }
            
            utterance.onstart = () => {
                console.log('Single utterance announcement:', fullAnnouncement);
                showSpeechStatus(`Mengumumkan ${ticketNo}`, 'speaking');
            };
            
            utterance.onend = () => {
                console.log('Single utterance completed');
                showSpeechStatus(`Selesai mengumumkan ${ticketNo}`, 'success');
                setTimeout(() => hideSpeechStatus(), 2000);
            };
            
            utterance.onerror = (event) => {
                console.error('Single utterance speech error:', event);
                showSpeechStatus(`Gagal mengumumkan ${ticketNo}`, 'error');
                setTimeout(() => hideSpeechStatus(), 3000);
            };
            
            speechSynthesis.speak(utterance);
        }

        // Show speech status
        function showSpeechStatus(message, type = 'info') {
            const speechStatus = document.getElementById('speech-status');
            const speechText = document.getElementById('speech-text');
            
            if (speechStatus && speechText) {
                speechText.textContent = message;
                speechStatus.className = `speech-status show ${type}`;
                
                // Auto-hide after 5 seconds for info messages
                if (type === 'info') {
                    setTimeout(() => hideSpeechStatus(), 5000);
                }
            }
        }

        // Hide speech status
        function hideSpeechStatus() {
            const speechStatus = document.getElementById('speech-status');
            if (speechStatus) {
                speechStatus.classList.remove('show', 'speaking', 'success', 'error');
            }
        }
        

        

        
        // Auto reload variables
        let autoReloadEnabled = true;
        let waitingListInterval = null;
        
        // Manual reload function
        function manualReload() {
            const btnReload = document.querySelector('.btn-reload');
            btnReload.classList.add('loading');
            
            // Reload all data
            Promise.all([
                loadWaitingList()
                // Repeat call list removed from auto loading - manual only
            ]).then(() => {
                // Remove loading state after 1 second
                setTimeout(() => {
                    btnReload.classList.remove('loading');
                }, 1000);
                
                // Show success message
                showNotification('Data berhasil di-reload!', 'success');
            }).catch(error => {
                console.error('Error during manual reload:', error);
                btnReload.classList.remove('loading');
                showNotification('Gagal reload data!', 'error');
            });
        }
        
        // Toggle auto reload
        function toggleAutoReload() {
            autoReloadEnabled = !autoReloadEnabled;
            const statusElement = document.getElementById('auto-reload-status');
            
            if (autoReloadEnabled) {
                statusElement.classList.remove('off');
                statusElement.innerHTML = '<i class="fas fa-circle" style="color: var(--success-green);"></i><span>Auto</span>';
                startAutoReload();
                showNotification('Auto reload diaktifkan!', 'success');
            } else {
                statusElement.classList.add('off');
                statusElement.innerHTML = '<i class="fas fa-circle" style="color: var(--neutral-gray);"></i><span>Manual</span>';
                stopAutoReload();
                showNotification('Auto reload dinonaktifkan!', 'warning');
            }
        }
        
        // Start auto reload
        function startAutoReload() {
            if (waitingListInterval) clearInterval(waitingListInterval);
            
            // Data refresh every 30 seconds - ONLY for waiting list
            waitingListInterval = setInterval(() => {
                console.log('Auto reload triggered at:', new Date().toLocaleTimeString('id-ID'));
                loadWaitingList();
                // loadRepeatCallList(); // REMOVED - repeat call dropdown manual only
            }, 30000);
        }
        
        // Stop auto reload
        function stopAutoReload() {
            if (waitingListInterval) {
                clearInterval(waitingListInterval);
                waitingListInterval = null;
            }
        }


        // Calculate waiting duration in real-time
        function calculateWaitingDuration(createdTime) {
            if (!createdTime) return 0;
            
            const now = new Date();
            const created = new Date(createdTime);
            const duration = Math.floor((now - created) / 1000 / 60); // minutes
            
            return duration;
        }

        // Calculate time ago in real-time
        function calculateTimeAgo(timestamp) {
            if (!timestamp) return 'tidak diketahui';
            
            const now = new Date();
            const past = new Date(timestamp);
            const diffMs = now - past;
            const diffMins = Math.floor(diffMs / 1000 / 60);
            const diffHours = Math.floor(diffMins / 60);
            const diffDays = Math.floor(diffHours / 24);
            
            if (diffMins < 1) return 'baru saja';
            if (diffMins < 60) return `${diffMins} menit`;
            if (diffHours < 24) return `${diffHours} jam`;
            if (diffDays < 7) return `${Math.floor(diffDays / 7)} minggu`;
            if (diffDays < 30) return `${Math.floor(diffDays / 30)} bulan`;
            if (diffDays < 365) return `${Math.floor(diffDays / 365)} tahun`;
            return `${Math.floor(diffDays / 365)} tahun`;
        }
        
        // Show notification
        function showNotification(message, type = 'info') {
            // Create notification element
            const notification = document.createElement('div');
            notification.className = `notification notification-${type}`;
            notification.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : type === 'warning' ? 'exclamation-triangle' : 'info-circle'}"></i>
                <span>${message}</span>
            `;
            
            // Add to body
            document.body.appendChild(notification);
            
            // Show notification
            setTimeout(() => notification.classList.add('show'), 100);
            
            // Remove after 3 seconds
            setTimeout(() => {
                notification.classList.remove('show');
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }
        



        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM Content Loaded - Initializing loket counter...');
            
            
            // Initialize speech synthesis
            if (speechSynthesis) {
                console.log('Speech synthesis initialized');
                
                // Get available voices
                speechSynthesis.onvoiceschanged = () => {
                    const voices = speechSynthesis.getVoices();
                    console.log('Available voices:', voices.length, voices.map(v => `${v.name} (${v.lang})`));
                    
                    // Populate dropdown
                    populateVoiceSelect(voices);
                    
                    // Try saved preference first
                    const savedName = getSavedVoiceName();
                    if (savedName && setSelectedVoiceByName(voices, savedName)) {
                        return; // Respect user choice
                    }
                    
                    // Auto-select preferred voice with priority: Microsoft Zira -> Zira -> female -> default
                    let bestVoice = findPreferredVoice(voices);
                    if (bestVoice) {
                        selectedVoice = bestVoice;
                        saveVoiceName(bestVoice.name);
                        console.log('Selected voice (auto):', bestVoice.name, 'Lang:', bestVoice.lang);
                        const select = document.getElementById('voice-select');
                        if (select) select.value = bestVoice.name;
                    } else {
                        console.log('No suitable voice found');
                    }
                };
                
                // Trigger voice loading immediately
                speechSynthesis.getVoices();
                
                // Also trigger on page load
                if (speechSynthesis.getVoices().length === 0) {
                    // Some browsers need this to trigger voice loading
                    speechSynthesis.speak(new SpeechSynthesisUtterance(''));
                }
                
                // Listen to voice selection changes
                const voiceSelectEl = document.getElementById('voice-select');
                if (voiceSelectEl) {
                    voiceSelectEl.addEventListener('change', () => {
                        const voices = speechSynthesis.getVoices();
                        const chosen = voiceSelectEl.value;
                        if (!setSelectedVoiceByName(voices, chosen)) {
                            console.warn('Chosen voice not found:', chosen);
                        }
                    });
                }
                
                // Load initial data
                loadWaitingList();
                // Repeat call dropdown will load on demand only
                loadQueueSummary();
                
                // Set up periodic refresh for queue summary
                setInterval(loadQueueSummary, 5000); // Refresh every 5 seconds
            } else {
                console.error('Speech synthesis not supported');
                showSpeechStatus('Speech synthesis tidak didukung', 'error');
            }
            
            // Test speech synthesis
            setTimeout(() => {
                showSpeechStatus('Speech synthesis siap', 'success');
                setTimeout(() => hideSpeechStatus(), 2000);
            }, 1000);
            
            // Add event listener for layanan dropdown
            const layananSelect = document.getElementById('layanan-select');
            if (layananSelect) {
                layananSelect.addEventListener('change', function() {
                    console.log('Layanan changed to:', this.value);
                    if (this.value) {
                        // Enable call button when layanan is selected
                        document.getElementById('btn-call-next').disabled = false;
                        // Load waiting list for selected layanan
                        loadWaitingList();
                    } else {
                        // Disable call button when no layanan selected
                        document.getElementById('btn-call-next').disabled = true;
                        // Clear waiting list
                        updateWaitingList([]);
                    }
                });
            }
            
            // Don't load waiting list initially - wait for layanan selection
            // loadWaitingList();
            
            // Force load repeat call list after a short delay
            // Repeat call list removed from initialization - manual only
            console.log('Repeat call dropdown will load manually when needed');
            
            
            
            // Start auto reload
            startAutoReload();
            
            // Add click event to auto reload status
            document.getElementById('auto-reload-status').addEventListener('click', toggleAutoReload);
        });
    </script>
</body>
</html>
