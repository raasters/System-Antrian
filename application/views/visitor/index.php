<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Antrian - RSUD RA. Kartini Jepara</title>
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
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
            overflow: hidden;
            color: var(--dark);
        }
        
        .main-container {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        /* Header Section */
        .header {
            background: var(--white);
            padding: 0.5rem 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
            border-bottom: 1px solid var(--light-gray);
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
            gap: 1rem;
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
        }
        
        .header-logo:hover i {
            transform: scale(1.1);
            color: var(--secondary-blue) !important;
        }
        
        .header-logo img[style*="display: none"] + i {
            display: flex !important;
        }
        
        /* Ensure logo container has proper dimensions */
        .header-logo {
            min-width: 45px;
            min-height: 45px;
        }
        
        /* Logo image styling for pure display */
        .header-logo img {
            max-width: 100%;
            max-height: 100%;
            width: auto;
            height: auto;
        }
        
        .hospital-logo {
            width: 35px;
            height: 35px;
            background: var(--white);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 0.3rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }
        
        .hospital-logo i {
            font-size: 1.2rem;
            color: var(--primary-blue);
        }
        
        .header-text {
            text-align: center;
        }
        
        .header h1 {
            color: var(--primary-blue);
            font-weight: 800;
            font-size: 1.3rem;
            margin-bottom: 0.1rem;
        }
        
        .header .subtitle {
            color: var(--neutral-gray);
            font-size: 0.8rem;
            font-weight: 500;
            letter-spacing: 0.3px;
        }
        
        /* Main Content */
        .content {
            flex: 1;
            display: flex;
            padding: 1rem;
            gap: 1.2rem;
            max-width: 1400px;
            margin: 0 auto;
            width: 100%;
        }
        
        /* Left Panel - Status Dashboard */
        .left-panel {
            flex: 0 0 300px;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        
        .status-card {
            background: var(--white);
            border-radius: 10px;
            padding: 1rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(59, 130, 246, 0.1);
            transition: all 0.3s ease;
        }
        
        .status-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.12);
        }
        
        .status-card.updating {
            border-color: var(--primary-blue);
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.2);
        }
        
        .status-card h3 {
            font-size: 0.95rem;
            color: var(--primary-blue);
            margin-bottom: 0.8rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }
        
        .status-card h3 i {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .status-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem 0;
            border-bottom: 1px solid var(--light-gray);
            margin-bottom: 0.3rem;
            gap: 1rem;
        }
        
        .status-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        
        .status-label {
            font-weight: 600;
            color: var(--dark);
            font-size: 0.9rem;
            flex: 1;
        }
        
        .status-value {
            font-weight: 900;
            color: var(--primary-blue);
            font-size: 1.3rem;
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-align: right;
            min-width: 40px;
            transition: all 0.3s ease;
        }
        
        .status-value.updating {
            opacity: 0.6;
            transform: scale(0.95);
        }
        
        .time-card {
            background: var(--white);
            color: var(--dark);
            border-radius: 12px;
            padding: 1.2rem;
            text-align: center;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(59, 130, 246, 0.1);
            transition: all 0.3s ease;
        }
        
        .time-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
            border-color: rgba(59, 130, 246, 0.2);
        }
        
        .time-card h3 {
            font-size: 0.9rem;
            margin-bottom: 0.8rem;
            font-weight: 700;
            color: var(--primary-blue);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .current-time {
            font-size: 1.5rem;
            font-weight: 800;
            margin-bottom: 0.4rem;
            color: var(--primary-blue);
            font-family: 'Courier New', monospace;
        }
        
        .current-date {
            font-size: 0.8rem;
            color: var(--neutral-gray);
            font-weight: 500;
            line-height: 1.3;
        }
        
        .info-card {
            background: var(--white);
            color: var(--dark);
            border-radius: 12px;
            padding: 1.2rem;
            text-align: center;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(217, 119, 6, 0.1);
            transition: all 0.3s ease;
        }
        
        .info-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
            border-color: rgba(217, 119, 6, 0.2);
        }
        
        .info-card h3 {
            font-size: 0.9rem;
            margin-bottom: 0.8rem;
            font-weight: 700;
            color: var(--warning-orange);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .info-text {
            font-size: 0.8rem;
            line-height: 1.5;
            color: var(--neutral-gray);
            font-weight: 500;
        }
        
        /* Right Panel - Queue Selection */
        .right-panel {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        
        .queue-section {
            background: var(--white);
            border-radius: 14px;
            padding: 1.2rem;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(59, 130, 246, 0.1);
            width: 100%;
            max-width: 580px;
        }
        
        .queue-section h3 {
            font-size: 1.4rem;
            color: var(--primary-blue);
            text-align: center;
            margin-bottom: 1.2rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .queue-section h3 i {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .queue-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            width: 100%;
        }
        
        .queue-button {
            background: linear-gradient(145deg, var(--white), var(--light-gray));
            border: 2px solid rgba(59, 130, 246, 0.1);
            border-radius: 10px;
            padding: 1.2rem 0.8rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.4s ease;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
            position: relative;
            overflow: hidden;
            min-height: 90px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        
        .queue-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(59, 130, 246, 0.1), transparent);
            transition: left 0.5s;
        }
        
        .queue-button:hover::before {
            left: 100%;
        }
        
        .queue-button:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(59, 130, 246, 0.2);
            border-color: var(--secondary-blue);
        }
        
        .queue-button:active {
            transform: translateY(-2px);
        }
        
        .queue-button .code {
            font-size: 2.2rem;
            font-weight: 900;
            color: var(--primary-blue);
            margin-bottom: 0.4rem;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        .queue-button:hover .code {
            color: var(--secondary-blue);
            transform: scale(1.03);
        }
        
        .queue-button .name {
            font-size: 0.85rem;
            color: var(--dark);
            margin-bottom: 0.4rem;
            font-weight: 600;
            line-height: 1.2;
        }
        

        
        .queue-button .waiting {
            background: var(--danger-red);
            animation: pulse 2s infinite;
        }
        
        .queue-button .medium {
            background: var(--warning-orange);
        }
        
        .queue-button .low {
            background: var(--success-green);
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.02); }
        }
        
        /* Footer Section */
        .footer {
            background: var(--white);
            color: var(--dark);
            padding: 1.2rem 0;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
            border-top: 1px solid var(--light-gray);
        }
        
        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
        }
        
        .footer-brand {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            font-weight: 500;
            font-size: 0.9rem;
        }
        
        .footer-brand i {
            font-size: 1.2rem;
            color: var(--primary-blue);
            animation: heartbeat 2s infinite;
        }
        
        @keyframes heartbeat {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        
        .footer-links {
            display: flex;
            gap: 1rem;
            align-items: center;
        }
        
        .footer-link {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--primary-blue);
            text-decoration: none;
            padding: 0.6rem 1rem;
            border-radius: 8px;
            background: var(--light-gray);
            transition: all 0.3s ease;
            font-weight: 500;
            font-size: 0.9rem;
            border: 1px solid rgba(59, 130, 246, 0.1);
        }
        
        .footer-link:hover {
            background: var(--primary-blue);
            color: var(--white);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
            border-color: var(--primary-blue);
        }
        
        .footer-link:active {
            transform: translateY(0);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        }
        
        .footer-link:focus {
            outline: 2px solid var(--primary-blue);
            outline-offset: 2px;
        }
        
        .footer-link i {
            font-size: 1rem;
        }
        
        .footer-link span {
            font-weight: 600;
        }
        
        /* Ensure footer stays at bottom */
        .main-container {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .content {
            flex: 1;
        }
        
        /* Modal Styling */
        .modal-content {
            border: none;
            border-radius: 14px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
        }
        
        .modal-header {
            background: var(--white);
            border-bottom: 1px solid var(--light-gray);
            padding: 1rem 1.5rem;
            border-radius: 14px 14px 0 0;
        }
        
        .modal-title-section {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .modal-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--success-green), #10b981);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 1.2rem;
        }
        
        .modal-title-text {
            flex: 1;
        }
        
        .modal-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--dark);
            margin: 0;
        }
        
        .modal-subtitle {
            font-size: 0.8rem;
            color: var(--neutral-gray);
            margin: 0.2rem 0 0 0;
        }
        
        .modal-body {
            padding: 1.5rem;
        }
        
        .ticket-display {
            background: var(--white);
            border: 2px solid var(--light-gray);
            border-radius: 14px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
        }
        
        .ticket-header {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--light-gray);
        }
        
        .ticket-logo {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 1.5rem;
        }
        
        .ticket-title h3 {
            font-size: 1rem;
            font-weight: 700;
            color: var(--primary-blue);
            margin: 0 0 0.2rem 0;
        }
        
        .ticket-title p {
            font-size: 0.8rem;
            color: var(--neutral-gray);
            margin: 0;
            font-weight: 500;
        }
        
        .ticket-content {
            text-align: center;
            margin-bottom: 1.5rem;
        }
        
        .ticket-number {
            font-size: 3rem;
            font-weight: 900;
            color: var(--primary-blue);
            margin-bottom: 1rem;
            font-family: 'Courier New', monospace;
            text-shadow: 1px 1px 3px rgba(59, 130, 246, 0.1);
        }
        
        .ticket-info {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0.8rem;
            margin-bottom: 1rem;
        }
        
        .ticket-detail {
            background: var(--light-gray);
            padding: 0.6rem;
            border-radius: 6px;
            font-size: 0.8rem;
            color: var(--dark);
            font-weight: 600;
        }
        
        .ticket-footer {
            text-align: center;
            padding-top: 1rem;
            border-top: 1px solid var(--light-gray);
        }
        
        .ticket-footer p {
            font-size: 0.8rem;
            color: var(--neutral-gray);
            margin: 0;
            font-style: italic;
        }
        
        .modal-actions {
            display: flex;
            gap: 0.8rem;
            justify-content: center;
        }
        
        .modal-actions .btn {
            padding: 0.6rem 1.5rem;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.9rem;
            border: none;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }
        
        .modal-actions .btn-secondary {
            background: var(--light-gray);
            color: var(--dark);
        }
        
        .modal-actions .btn-secondary:hover {
            background: var(--neutral-gray);
            color: var(--white);
            transform: translateY(-2px);
        }
        
        .modal-actions .btn-primary {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            color: var(--white);
        }
        
        .modal-actions .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.3);
        }
        
        /* Responsive Design */
        @media (max-width: 1400px) {
            .header-content {
                gap: 1.2rem;
            }
            
            .header-logo {
                width: 55px;
                height: 55px;
            }
            
            .header h1 {
                font-size: 1.5rem;
            }
            
            .content {
                padding: 1.5rem;
                gap: 1.5rem;
            }
            
            .left-panel {
                flex: 0 0 350px;
            }
            
            .queue-section {
                max-width: 620px;
                padding: 1.5rem;
            }
            
            .queue-grid {
                gap: 1rem;
            }
            
            .queue-button {
                min-height: 95px;
                padding: 1.2rem 0.8rem;
            }
        }
        
        @media (max-width: 1200px) {
            .header-content {
                gap: 1rem;
            }
            
            .header-logo {
                width: 52px;
                height: 52px;
            }
            
            .header h1 {
                font-size: 1.4rem;
            }
            
            .content {
                flex-direction: column;
                height: auto;
                padding: 1.5rem;
                gap: 1.5rem;
            }
            
            .left-panel {
                flex: none;
                order: 2;
                flex-direction: row;
                gap: 1.2rem;
            }
            
            .status-card,
            .time-card,
            .info-card {
                flex: 1;
                padding: 1.2rem;
            }
            
            .time-card h3,
            .info-card h3 {
                font-size: 0.85rem;
                margin-bottom: 0.6rem;
            }
            
            .current-time {
                font-size: 1.3rem;
            }
            
            .current-date {
                font-size: 0.75rem;
            }
            
            .info-text {
                font-size: 0.75rem;
            }
            
            .right-panel {
                order: 1;
            }
            
            .queue-section {
                max-width: 650px;
                padding: 1.5rem;
            }
        }
        
        @media (max-width: 768px) {
            .header {
                padding: 0.6rem 0;
            }
            
            .header-content {
                flex-direction: column;
                gap: 0.8rem;
            }
            
            .header-logo {
                width: 45px;
                height: 45px;
            }
            
            .header h1 {
                font-size: 1.4rem;
                margin-bottom: 0.1rem;
            }
            
            .header .subtitle {
                font-size: 0.8rem;
            }
            
            .content {
                padding: 1rem;
                gap: 1rem;
            }
            
            .left-panel {
                flex-direction: column;
                gap: 1rem;
            }
            
            .queue-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 0.8rem;
            }
            
            .queue-button {
                min-height: 90px;
                padding: 1rem 0.6rem;
            }
            
            .queue-button .code {
                font-size: 2.2rem;
            }
            
            .queue-button .name {
                font-size: 0.85rem;
            }
            
            .footer-content {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
            
            .footer-links {
                justify-content: center;
            }
        }
        
        @media (max-width: 480px) {
            .header {
                padding: 0.4rem 0;
            }
            
            .header-content {
                gap: 0.8rem;
                padding: 0 0.8rem;
            }
            
            .header-logo {
                width: 40px;
                height: 40px;
            }
            
            .header h1 {
                font-size: 1.2rem;
                margin-bottom: 0.1rem;
            }
            
            .header .subtitle {
                font-size: 0.7rem;
            }
            
            .content {
                padding: 0.8rem;
                gap: 0.8rem;
            }
            
            .queue-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 0.6rem;
            }
            
            .queue-button {
                min-height: 80px;
                padding: 0.8rem 0.5rem;
            }
            
            .queue-button .code {
                font-size: 2rem;
            }
            
            .queue-button .name {
                font-size: 0.8rem;
            }
            
            .status-card,
            .time-card,
            .info-card,
            .queue-section {
                padding: 1rem;
            }
            
            .time-card h3,
            .info-card h3 {
                font-size: 0.8rem;
                margin-bottom: 0.5rem;
            }
            
            .current-time {
                font-size: 1.2rem;
            }
            
            .current-date {
                font-size: 0.7rem;
            }
            
            .info-text {
                font-size: 0.7rem;
            }
            
            .footer {
                padding: 1rem 0;
            }
            
            .footer-content {
                gap: 0.8rem;
            }
            
            .footer-links {
                flex-direction: column;
                gap: 0.8rem;
            }
            
            .footer-link {
                padding: 0.5rem 0.8rem;
                font-size: 0.85rem;
            }
        }
        
        /* Modal Responsive */
        @media (max-width: 768px) {
            .modal-header {
                padding: 0.8rem 1.2rem;
            }
            
            .modal-body {
                padding: 1.2rem;
            }
            
            .ticket-display {
                padding: 1.2rem;
            }
            
            .ticket-header {
                flex-direction: column;
                text-align: center;
                gap: 0.6rem;
            }
            
            .ticket-number {
                font-size: 2.5rem;
            }
            
            .ticket-info {
                grid-template-columns: 1fr;
                gap: 0.6rem;
            }
            
            .modal-actions {
                flex-direction: column;
                gap: 0.6rem;
            }
            
            .modal-actions .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="main-container">
        <!-- Header -->
        <div class="header">
            <div class="container">
                <div class="header-content">
                    <div class="header-logo">
                        <img src="<?= base_url('assets/images/logo-rsud.jpg') ?>" alt="Logo RSUD RA. Kartini Jepara" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <i class="fas fa-hospital-alt" style="font-size: 2.5rem; color: var(--primary-blue); display: none;"></i>
                    </div>
                    <div class="header-text">
                        <h1>RSUD RA. KARTINI JEPARA</h1>
                        <div class="subtitle">SISTEM ANTRIAN DIGITAL TPPRJ</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="content">
            <!-- Left Panel - Status Dashboard -->
            <div class="left-panel">
                <!-- Status Card -->
                <div class="status-card">
                    <h3><i class="fas fa-chart-line"></i>STATUS ANTRIAN</h3>
                    <div class="status-item">
                        <span class="status-label">Total Menunggu:</span>
                        <span class="status-value" id="total-waiting">0</span>
                    </div>
                    <div class="status-item">
                        <span class="status-label">Sedang Dilayani:</span>
                        <span class="status-value" id="total-serving">0</span>
                    </div>
                    <div class="status-item">
                        <span class="status-label">Total Loket:</span>
                        <span class="status-value" id="active-lokets">0</span>
                    </div>
                    <div class="status-item">
                        <span class="status-label">Loket Melayani:</span>
                        <span class="status-value" id="serving-lokets">0</span>
                    </div>
                </div>
                
                <!-- Time Card -->
                <div class="time-card">
                    <h3><i class="fas fa-clock"></i>WAKTU SEKARANG</h3>
                    <div class="current-time" id="current-time">--:--</div>
                    <div class="current-date" id="current-date">--</div>
                </div>
                
                <!-- Info Card -->
                <div class="info-card">
                    <h3><i class="fas fa-info-circle"></i>PETUNJUK</h3>
                    <div class="info-text">
                        Silakan pilih jenis layanan yang Anda butuhkan. 
                        Sistem akan memberikan nomor antrian secara otomatis.
                    </div>
                </div>
            </div>
            
            <!-- Right Panel - Queue Selection -->
            <div class="right-panel">
                <div class="queue-section">
                    <h3><i class="fas fa-list-ol"></i>PILIH JENIS ANTRIAN</h3>
                    <div class="queue-grid">
                        <?php foreach ($indeks_list as $indeks): ?>
                        <button class="queue-button" onclick="chooseQueue('<?= $indeks->huruf ?>')">
                            <div class="code"><?= $indeks->huruf ?></div>
                            <div class="name"><?= $indeks->keterangan ?></div>
                        </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <div class="container">
                <div class="footer-content">
                    <div class="footer-brand">
                        <i class="fas fa-heartbeat"></i>
                        <span>Sistem Antrian Digital - RSUD RA. Kartini Jepara</span>
                    </div>
                    <div class="footer-links">
                        <a href="<?= base_url('display') ?>" class="footer-link" title="Lihat Display Antrian">
                            <i class="fas fa-tv"></i>
                            <span>Display</span>
                        </a>
                        <a href="<?= base_url('loket') ?>" class="footer-link" title="Akses Loket">
                            <i class="fas fa-desktop"></i>
                            <span>Loket</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Ticket Modal -->
    <div class="modal fade" id="ticketModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="modal-title-section">
                        <div class="modal-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="modal-title-text">
                            <h5 class="modal-title">Tiket Antrian Berhasil Dibuat</h5>
                            <p class="modal-subtitle">Nomor antrian Anda telah tersedia</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="ticket-display">
                        <div class="ticket-header">
                            <div class="ticket-logo">
                                <i class="fas fa-hospital-alt"></i>
                            </div>
                            <div class="ticket-title">
                                <h3>RSUD RA. KARTINI JEPARA</h3>
                                <p>Sistem Antrian Digital</p>
                            </div>
                        </div>
                        <div class="ticket-content">
                            <div class="ticket-number" id="modal-ticket-number">A1</div>
                            <div class="ticket-info">
                                <div class="ticket-detail" id="modal-queue-name">Antrian A</div>
                                <div class="ticket-detail" id="modal-date">01 Januari 2024</div>
                                <div class="ticket-detail" id="modal-time">08:00</div>
                                <div class="ticket-detail" id="modal-sequence">Urutan: 1</div>
                            </div>
                        </div>
                        <div class="ticket-footer">
                            <p>Silakan simpan tiket ini dan tunggu panggilan</p>
                        </div>
                    </div>
                    <div class="modal-actions">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times"></i>
                            Tutup
                        </button>
                        <button class="btn btn-primary" onclick="printTicket()">
                            <i class="fas fa-print"></i>
                            Cetak Tiket
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let currentTicket = null;
        
        // Update time and date
        function updateDateTime() {
            const now = new Date();
            
            // Update time
            const timeString = now.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit'
            });
            document.getElementById('current-time').textContent = timeString;
            
            // Update date
            const dateString = now.toLocaleDateString('id-ID', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
            document.getElementById('current-date').textContent = dateString;
        }
        
        // Debouncing for status loading
        let isLoadingSummary = false;
        
        // Load waiting summary with debouncing
        function loadWaitingSummary() {
            // Prevent multiple simultaneous requests
            if (isLoadingSummary) {
                console.log('Summary loading already in progress...');
                return;
            }
            
            isLoadingSummary = true;
            
            // Show loading state
            const statusCard = document.querySelector('.status-card');
            const statusValues = document.querySelectorAll('.status-value');
            
            if (statusCard) statusCard.classList.add('updating');
            statusValues.forEach(el => el.classList.add('updating'));
            
            fetch('<?= base_url("visitor/waiting_summary") ?>')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update status bar with animation
                        updateStatusValue('total-waiting', data.total_waiting);
                        updateStatusValue('total-serving', data.total_serving);
                        updateStatusValue('active-lokets', data.active_lokets);
                        updateStatusValue('serving-lokets', data.serving_lokets);
                        
                        // Remove loading state
                        if (statusCard) statusCard.classList.remove('updating');
                        statusValues.forEach(el => el.classList.remove('updating'));
                    }
                })
                .catch(error => {
                    console.error('Error loading summary:', error);
                    // Remove loading state on error
                    if (statusCard) statusCard.classList.remove('updating');
                    statusValues.forEach(el => el.classList.remove('updating'));
                })
                .finally(() => {
                    // Always reset loading flag
                    setTimeout(() => {
                        isLoadingSummary = false;
                    }, 1000); // 1 second minimum between requests
                });
        }
        
        // Update status value with animation
        function updateStatusValue(elementId, newValue) {
            const element = document.getElementById(elementId);
            if (element) {
                const oldValue = parseInt(element.textContent) || 0;
                const newValueInt = parseInt(newValue) || 0;
                
                if (oldValue !== newValueInt) {
                    // Add update animation
                    element.style.transform = 'scale(1.1)';
                    element.style.color = '#10b981';
                    
                    setTimeout(() => {
                        element.textContent = newValue;
                        element.style.transform = 'scale(1)';
                        element.style.color = '';
                    }, 150);
                } else {
                    element.textContent = newValue;
                }
            }
        }
        
        // Anti-spam protection
        let isProcessingTicket = false;
        
        // Choose queue - Manual print to prevent crashes
        function chooseQueue(code) {
            // Prevent multiple clicks/processing
            if (isProcessingTicket) {
                console.log('Already processing ticket, please wait...');
                showWarningMessage('Sedang memproses tiket, harap tunggu...');
                return;
            }
            
            isProcessingTicket = true;
            console.log('Creating ticket for queue:', code);
            
            // Show loading indicator
            showLoadingMessage('Membuat tiket...');
            
            fetch(`<?= base_url("visitor/choose/") ?>${code}`)
                .then(response => {
                    console.log('Response status:', response.status);
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Response data:', data);
                    
                    if (data.success) {
                        currentTicket = data.ticket;
                        console.log('Current ticket:', currentTicket);
                        
                        // Show success message with print button
                        showSuccessMessageWithPrint(`Tiket ${data.ticket.ticket_no} berhasil dibuat!`, currentTicket.id);
                        
                        // Reload waiting summary (delayed to prevent overload)
                        setTimeout(loadWaitingSummary, 3000);
                    } else {
                        console.error('Failed to create ticket:', data.error);
                        showErrorMessage('Gagal membuat tiket: ' + (data.error || data.message));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showErrorMessage('Terjadi kesalahan saat membuat tiket. Silakan coba lagi.');
                })
                .finally(() => {
                    // Always reset processing flag
                    setTimeout(() => {
                        isProcessingTicket = false;
                    }, 2000); // 2 second cooldown
                });
        }
        
        // Get queue name
        function getQueueName(code) {
            const names = {
                'A': 'Antrian - A',
                'B': 'Antrian - B',
                'C': 'Antrian - C',
                'D': 'Antrian - D',
                'E': 'Antrian - E',
                'F': 'Antrian - F',
                'G': 'Antrian - G',
                'H': 'Antrian - H'
            };
            return names[code] || 'Layanan';
        }
        
        // Print ticket (legacy function for modal)
        function printTicket() {
            if (currentTicket) {
                const printWindow = window.open('<?= base_url("visitor/print_ticket/") ?>' + currentTicket.id, '_blank');
                printWindow.focus();
            }
        }
        
        // Simple and reliable print method
        function printTicketDirect(ticketId) {
            console.log('Printing ticket ID:', ticketId);
            
            // Use simple popup window method - most reliable
            const printUrl = '<?= base_url("visitor/print_ticket/") ?>' + ticketId;
            const printWindow = window.open(
                printUrl, 
                'PrintTicket', 
                'width=320,height=450,scrollbars=no,menubar=no,toolbar=no,location=no,status=no,resizable=no'
            );
            
            if (printWindow) {
                // Focus the print window
                printWindow.focus();
                
                // Wait for content to load, then print
                printWindow.onload = function() {
                    setTimeout(() => {
                        printWindow.print();
                        
                        // Close window after printing (optional - user can close manually)
                        setTimeout(() => {
                            try {
                                printWindow.close();
                            } catch (e) {
                                console.log('Window already closed or blocked');
                            }
                        }, 3000);
                    }, 1000);
                };
                
                // Fallback if onload doesn't work
                setTimeout(() => {
                    try {
                        if (printWindow && !printWindow.closed) {
                            printWindow.print();
                        }
                    } catch (e) {
                        console.log('Print fallback failed:', e);
                    }
                }, 2000);
                
                showToast('Tiket dibuka untuk dicetak', 'success');
            } else {
                showToast('Popup diblokir. Silakan izinkan popup untuk mencetak tiket.', 'error');
            }
        }
        

        
        // Message functions
        function showLoadingMessage(message) {
            // Create or update loading overlay
            let overlay = document.getElementById('loading-overlay');
            if (!overlay) {
                overlay = document.createElement('div');
                overlay.id = 'loading-overlay';
                overlay.style.cssText = `
                    position: fixed; top: 0; left: 0; width: 100%; height: 100%;
                    background: rgba(0,0,0,0.7); color: white; display: flex;
                    align-items: center; justify-content: center; z-index: 9999;
                    font-size: 1.2rem; font-weight: bold;
                `;
                document.body.appendChild(overlay);
            }
            overlay.innerHTML = `<div><i class="fas fa-spinner fa-spin"></i> ${message}</div>`;
            overlay.style.display = 'flex';
        }
        
        function showSuccessMessage(message) {
            hideLoadingMessage();
            showToast(message, 'success');
        }
        
        function showErrorMessage(message) {
            hideLoadingMessage();
            showToast(message, 'error');
        }
        
        function showWarningMessage(message) {
            hideLoadingMessage();
            showToast(message, 'warning');
        }
        
        function showSuccessMessageWithPrint(message, ticketId) {
            hideLoadingMessage();
            
            // Create custom toast with print button
            const toastContainer = document.getElementById('toast-container');
            if (!toastContainer) return;
            
            const toast = document.createElement('div');
            toast.className = 'toast align-items-center text-bg-success border-0 show';
            toast.setAttribute('role', 'alert');
            toast.innerHTML = `
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="fas fa-check-circle me-2"></i>
                        ${message}
                    </div>
                    <div class="me-2 m-auto">
                        <button type="button" class="btn btn-sm btn-light" onclick="printTicketDirect(${ticketId}); this.closest('.toast').remove();">
                            <i class="fas fa-print"></i> Cetak
                        </button>
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" onclick="this.closest('.toast').remove()"></button>
                </div>
            `;
            
            toastContainer.appendChild(toast);
            
            // Auto remove after 10 seconds
            setTimeout(() => {
                if (toast.parentNode) {
                    toast.remove();
                }
            }, 10000);
        }
        
        function hideLoadingMessage() {
            const overlay = document.getElementById('loading-overlay');
            if (overlay) {
                overlay.style.display = 'none';
            }
        }
        
        function showToast(message, type = 'info') {
            // Create toast element
            const toast = document.createElement('div');
            toast.style.cssText = `
                position: fixed; top: 20px; right: 20px; z-index: 10000;
                padding: 15px 20px; border-radius: 8px; color: white; font-weight: bold;
                max-width: 300px; box-shadow: 0 4px 12px rgba(0,0,0,0.2);
                background: ${type === 'success' ? '#10B981' : type === 'error' ? '#EF4444' : '#3B82F6'};
                animation: slideIn 0.3s ease-out;
            `;
            toast.innerHTML = `<i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-triangle' : 'info-circle'}"></i> ${message}`;
            
            // Add animation keyframes if not exists
            if (!document.getElementById('toast-animations')) {
                const style = document.createElement('style');
                style.id = 'toast-animations';
                style.textContent = `
                    @keyframes slideIn {
                        from { transform: translateX(100%); opacity: 0; }
                        to { transform: translateX(0); opacity: 1; }
                    }
                `;
                document.head.appendChild(style);
            }
            
            document.body.appendChild(toast);
            
            // Auto remove after 3 seconds
            setTimeout(() => {
                toast.style.animation = 'slideIn 0.3s ease-out reverse';
                setTimeout(() => {
                    if (toast.parentNode) {
                        toast.parentNode.removeChild(toast);
                    }
                }, 300);
            }, 3000);
        }
        
        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            updateDateTime();
            loadWaitingSummary();
            
            // Update time every second
            setInterval(updateDateTime, 1000);
            
            // Reload waiting summary every 10 seconds (reduced from 3s to prevent overload)
            setInterval(loadWaitingSummary, 10000);
        });
    </script>
</body>
</html>
