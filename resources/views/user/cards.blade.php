<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kairos State Bank - Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #1a2a6c, #b21f1f, #fdbb2d);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            color: #fff;
            min-height: 100vh;
            transition: all 0.3s ease;
        }

        body.dark-mode {
            background: linear-gradient(135deg, #0a1128, #001a33, #003366);
            color: #e0e0e0;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
            margin-bottom: 30px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
        }

        .bank-logo {
            display: flex;
            align-items: center;
        }

        .bank-logo i {
            font-size: 32px;
            margin-right: 15px;
        }

        .bank-logo h1 {
            font-size: 28px;
            font-weight: 700;
        }

        .user-info {
            text-align: right;
        }

        .user-info h2 {
            font-size: 22px;
            margin-bottom: 5px;
        }

        .user-info p {
            font-size: 14px;
            opacity: 0.8;
        }

        .header-controls {
            display: flex;
            gap: 15px;
            margin-top: 10px;
            justify-content: flex-end;
        }

        .control-btn {
            background: rgba(255, 255, 255, 0.1);
            border: none;
            border-radius: 20px;
            padding: 8px 15px;
            color: #fff;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .control-btn:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .main-content {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 30px;
            margin-bottom: 40px;
        }

        .balance-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
            text-align: center;
        }

        body.dark-mode .balance-card {
            background: rgba(0, 0, 0, 0.3);
        }

        .balance-title {
            font-size: 18px;
            margin-bottom: 15px;
            opacity: 0.9;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .balance-toggle {
            background: none;
            border: none;
            color: #fff;
            cursor: pointer;
            font-size: 16px;
        }

        .balance-amount {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #fff;
            text-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
        }

        .balance-hidden {
            filter: blur(8px);
        }

        .account-details {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 15px;
            margin: 20px 0;
            text-align: left;
        }

        body.dark-mode .account-details {
            background: rgba(0, 0, 0, 0.2);
        }

        .account-detail {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .account-detail:last-child {
            margin-bottom: 0;
        }

        .account-label {
            opacity: 0.8;
        }

        .account-value {
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .copy-btn {
            background: none;
            border: none;
            color: #fff;
            cursor: pointer;
            font-size: 12px;
            opacity: 0.7;
        }

        .copy-btn:hover {
            opacity: 1;
        }

        .number-toggle {
            background: none;
            border: none;
            color: #fff;
            cursor: pointer;
            font-size: 12px;
            opacity: 0.7;
            margin-left: 5px;
        }

        .number-toggle:hover {
            opacity: 1;
        }

        .restriction-notice {
            background: rgba(255, 0, 0, 0.2);
            border: 1px solid rgba(255, 0, 0, 0.3);
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
        }

        body.dark-mode .restriction-notice {
            background: rgba(255, 0, 0, 0.3);
        }

        .restriction-notice i {
            color: #ff4d4d;
            margin-right: 10px;
        }

        .quick-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 25px;
        }

        .action-btn {
            background: rgba(255, 255, 255, 0.1);
            border: none;
            border-radius: 10px;
            padding: 12px;
            color: #fff;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .action-btn:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        .action-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .action-btn:disabled:hover {
            transform: none;
            background: rgba(255, 255, 255, 0.1);
        }

        .transactions {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
            max-height: 600px;
            overflow-y: auto;
        }

        body.dark-mode .transactions {
            background: rgba(0, 0, 0, 0.3);
        }

        .section-title {
            font-size: 22px;
            margin-bottom: 25px;
            padding-bottom: 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .view-all {
            font-size: 14px;
            color: #fdbb2d;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .transaction-list {
            list-style: none;
        }

        .transaction-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .transaction-info {
            display: flex;
            align-items: center;
        }

        .transaction-icon {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            display: flex;
            justify-content: center;
            align-items: center;
            margin-right: 15px;
            font-size: 18px;
        }

        body.dark-mode .transaction-icon {
            background: rgba(0, 0, 0, 0.2);
        }

        .transaction-details h3 {
            font-size: 16px;
            margin-bottom: 5px;
        }

        .transaction-details p {
            font-size: 13px;
            opacity: 0.7;
        }

        .transaction-description {
            font-size: 12px;
            opacity: 0.8;
            margin-top: 4px;
            font-style: italic;
        }

        .transaction-amount {
            font-weight: 600;
            font-size: 17px;
            text-align: right;
        }

        .transaction-amount span {
            display: block;
            font-size: 12px;
            opacity: 0.7;
            font-weight: normal;
        }

        .debit {
            color: #ff4d4d;
        }

        .credit {
            color: #4dff4d;
        }

        .account-summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 40px;
        }

        .summary-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        body.dark-mode .summary-card {
            background: rgba(0, 0, 0, 0.3);
        }

        .summary-card h3 {
            font-size: 16px;
            margin-bottom: 10px;
            opacity: 0.9;
        }

        .summary-card p {
            font-size: 24px;
            font-weight: 600;
        }

        footer {
            text-align: center;
            padding: 20px 0;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            font-size: 14px;
            opacity: 0.8;
        }

        .large-transaction {
            animation: pulse 2s infinite;
            border-left: 4px solid #fdbb2d;
            padding-left: 10px;
        }

        @keyframes pulse {
            0% { background-color: rgba(253, 187, 45, 0.1); }
            50% { background-color: rgba(253, 187, 45, 0.3); }
            100% { background-color: rgba(253, 187, 45, 0.1); }
        }

        .balance-breakdown {
            margin-top: 20px;
            text-align: left;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 15px;
        }

        .balance-detail {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .balance-detail .label {
            opacity: 0.8;
        }

        .balance-detail .value {
            font-weight: 600;
        }

        .theme-switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 28px;
        }

        .theme-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(255, 255, 255, 0.2);
            transition: .4s;
            border-radius: 34px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 20px;
            width: 20px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }

        input:checked + .slider {
            background-color: #1a2a6c;
        }

        input:checked + .slider:before {
            transform: translateX(32px);
        }

        /* Cards Section Styles */
        .cards-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .card-item {
            background: linear-gradient(135deg, #3a4cd4, #1a2a6c);
            border-radius: 16px;
            padding: 25px;
            color: white;
            position: relative;
            height: 180px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease;
            overflow: hidden;
        }

        .card-item.platinum {
            background: linear-gradient(135deg, #616161, #2c2c2c);
        }

        .card-item.gold {
            background: linear-gradient(135deg, #ffd700, #ff8c00);
        }

        .card-item:hover {
            transform: translateY(-5px);
        }

        .card-logo {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 28px;
        }

        .card-chip {
            width: 40px;
            height: 30px;
            background: linear-gradient(135deg, #ffd700, #ffb347);
            border-radius: 5px;
            margin: 15px 0;
            position: relative;
            overflow: hidden;
        }

        .card-chip::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, transparent 50%, rgba(255, 255, 255, 0.2) 50%);
        }

        .card-number {
            font-size: 18px;
            letter-spacing: 2px;
            margin-bottom: 20px;
            font-family: monospace;
        }

        .card-details {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
        }

        .card-holder {
            text-transform: uppercase;
        }

        .card-expiry {
            text-align: right;
        }

        .card-status {
            position: absolute;
            bottom: 15px;
            right: 20px;
            background: rgba(255, 255, 255, 0.2);
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .card-status.active {
            background: rgba(76, 175, 80, 0.3);
        }

        .card-status.inactive {
            background: rgba(244, 67, 54, 0.3);
        }

        .card-controls {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .card-control {
            background: rgba(255, 255, 255, 0.1);
            border: none;
            border-radius: 8px;
            padding: 8px 12px;
            color: #fff;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .card-control:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .card-limits {
            margin-top: 15px;
            font-size: 12px;
            background: rgba(255, 255, 255, 0.1);
            padding: 10px;
            border-radius: 8px;
        }

        .card-limit-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }

        .card-limit-item:last-child {
            margin-bottom: 0;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: linear-gradient(135deg, #1a2a6c, #b21f1f);
            border-radius: 20px;
            width: 90%;
            max-width: 500px;
            padding: 30px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
            position: relative;
            animation: modalFadeIn 0.3s;
        }

        body.dark-mode .modal-content {
            background: linear-gradient(135deg, #0a1128, #001a33);
        }

        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .modal-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            justify-content: center;
            align-items: center;
            margin-right: 15px;
            font-size: 24px;
            color: #ff4d4d;
        }

        .modal-title {
            font-size: 24px;
            font-weight: 600;
        }

        .modal-body {
            margin-bottom: 25px;
        }

        .modal-text {
            margin-bottom: 15px;
            line-height: 1.6;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
        }

        .modal-btn {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            border-radius: 10px;
            padding: 12px 24px;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .modal-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .close-modal {
            position: absolute;
            top: 15px;
            right: 15px;
            background: none;
            border: none;
            color: #fff;
            font-size: 24px;
            cursor: pointer;
        }

        /* Hamburger Menu Styles */
        .hamburger {
            display: none;
            background: none;
            border: none;
            color: #fff;
            font-size: 24px;
            cursor: pointer;
            position: absolute;
            top: 25px;
            right: 20px;
            z-index: 1001;
            transition: transform 0.3s ease;
        }

        .mobile-menu {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(5px);
            z-index: 1000;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .mobile-menu.active {
            display: block;
            opacity: 1;
        }

        .mobile-menu-content {
            position: absolute;
            right: 0;
            top: 0;
            width: 80%;
            max-width: 300px;
            height: 100%;
            background: linear-gradient(135deg, #1a2a6c, #b21f1f);
            padding: 20px;
            transform: translateX(100%);
            transition: transform 0.3s ease;
            overflow-y: auto;
        }

        body.dark-mode .mobile-menu-content {
            background: linear-gradient(135deg, #0a1128, #001a33);
        }

        .mobile-menu.active .mobile-menu-content {
            transform: translateX(0);
        }

        .mobile-menu-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .mobile-menu-header h3 {
            font-size: 20px;
        }

        .close-menu {
            background: none;
            border: none;
            color: #fff;
            font-size: 20px;
            cursor: pointer;
        }

        .mobile-nav {
            list-style: none;
        }

        .mobile-nav li {
            margin-bottom: 15px;
        }

        .mobile-nav a {
            display: flex;
            align-items: center;
            color: #fff;
            text-decoration: none;
            font-size: 16px;
            padding: 12px 15px;
            border-radius: 8px;
            transition: background 0.3s;
        }

        .mobile-nav a:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .mobile-nav i {
            margin-right: 15px;
            width: 20px;
            text-align: center;
        }

        .mobile-menu-footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
        }

        .full-width {
            width: 100%;
            justify-content: center;
        }

        /* Mobile Responsiveness */
        @media (max-width: 900px) {
            .main-content {
                grid-template-columns: 1fr;
            }

            .account-summary {
                grid-template-columns: repeat(2, 1fr);
            }

            .cards-container {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .hamburger {
                display: block;
            }

            header {
                flex-direction: column;
                text-align: center;
                padding-right: 50px;
            }

            .bank-logo, .user-info {
                width: 100%;
                text-align: center;
            }

            .user-info {
                text-align: center;
                margin-top: 15px;
            }

            .header-controls {
                justify-content: center;
            }

            .account-summary {
                grid-template-columns: 1fr;
            }

            .quick-actions {
                grid-template-columns: 1fr;
            }

            .transaction-item {
                flex-direction: column;
                align-items: flex-start;
            }

            .transaction-amount {
                margin-top: 10px;
                align-self: flex-end;
            }

            .balance-amount {
                font-size: 32px;
            }

            .modal-content {
                width: 95%;
                padding: 20px;
            }

            .modal-title {
                font-size: 20px;
            }

            .card-item {
                height: 160px;
                padding: 20px;
            }

            .card-number {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="bank-logo">
                <i class="fas fa-landmark"></i>
                <h1>KAIROS STATE BANK</h1>
            </div>
            <button class="hamburger" id="hamburger-menu">
                <i class="fas fa-bars"></i>
            </button>
            <div class="user-info">
                <h2>{{Auth::user()->firstname.' '.Auth::user()->lastname}}</h2>
                <p>Last login: {{Auth::user()->last_login_at ?? Auth::user()->created_at}}</p>
                <div class="header-controls">
                    <button class="control-btn">
                        <i class="fas fa-arrow-left"></i>
                        <a href="{{ route('user') }}" style="text-decoration: none; color: white;">Back to dashboard</a>
                    </button>
                </div>
            </div>
        </header>

        <!-- Mobile Menu -->
        <div class="mobile-menu" id="mobile-menu">
            <div class="mobile-menu-content">
                <div class="mobile-menu-header">
                    <h3>Menu</h3>
                    <button class="close-menu" id="close-menu">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <ul class="mobile-nav">
                    <li><a href="{{ route('user') }}"><i class="fas fa-home"></i> Dashboard</a></li>
                    <li><a href="{{route('user.transfer')}}"><i class="fas fa-exchange-alt"></i> Transfers</a></li>
                    <li><a href="{{route('user.investment')}}"><i class="fas fa-chart-line"></i> Investments</a></li>
                    <li><a href="{{route('user.cards')}}"><i class="fas fa-credit-card"></i> Cards</a></li>
                    <li><a href={{route('user.settings')}}><i class="fas fa-cog"></i> Settings</a></li>
                    <li><a href="{{route('user.support')}}"><i class="fas fa-question-circle"></i> Support</a></li>
                </ul>
                <div class="mobile-menu-footer">
                    <form onsubmit="return confirm('Are you sure to logout?')" method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button class="control-btn" {{-- id="logout-btn" --}}>
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Cards Section -->
        <div class="account-summary">
            <div class="summary-card">
                <h3>Checking Account</h3>
                <p>$0.00</p>
            </div>
            <div class="summary-card">
                <h3>Savings Account</h3>
                <p>$0.00</p>
            </div>
            <div class="summary-card">
                <h3>Credit Cards</h3>
                <p>-$0.00</p>
            </div>
        </div>

        <div class="main-content">
            <div class="balance-card">
                <div class="balance-title">
                    Available Balance
                    <button class="balance-toggle" id="balance-toggle">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <div class="balance-amount" id="balance-amount">$0.00</div>

                <div class="account-details">
                    <div class="account-detail">
                        <span class="account-label">Account Number:</span>
                        <span class="account-value">
                            <span id="account-number">{{Auth::user()->bankAccount->account_number}}</</span>
                            <button class="number-toggle" id="account-toggle">
                                <i class="fas fa-eye-slash"></i>
                            </button>
                            <button class="copy-btn" data-value="1037284957617284">
                                <i class="fas fa-copy"></i>
                            </button>
                        </span>
                    </div>
                    <div class="account-detail">
                        <span class="account-label">Routing Number:</span>
                        <span class="account-value">
                            <span id="routing-number">{{Auth::user()->bankAccount->routing_number}}</</span>
                            <button class="number-toggle" id="routing-toggle">
                                <i class="fas fa-eye-slash"></i>
                            </button>
                            <button class="copy-btn" data-value="026009593">
                                <i class="fas fa-copy"></i>
                            </button>
                        </span>
                    </div>
                </div>

                <div class="restriction-notice">
                    <p><i class="fas fa-exclamation-circle"></i> Funds temporarily restricted</p>
                </div>

                <p>KYC documents is required for verification purposes.</p>

                <div class="balance-breakdown">
                    <div class="balance-detail">
                        <span class="label">Total Balance:</span>
                        <span class="value">$0.00</span>
                    </div>
                    <div class="balance-detail">
                        <span class="label">Available Now:</span>
                        <span class="value">$0.00</span>
                    </div>
                    <div class="balance-detail">
                        <span class="label">Restricted:</span>
                        <span class="value">$0.00</span>
                    </div>
                </div>

                <div class="quick-actions">
                    <button class="action-btn" id="send-money-btn"><i class="fas fa-paper-plane"></i> Send Money</button>
                    <button class="action-btn"><i class="fas fa-download"></i> Request Money</button>
                    <button class="action-btn"><i class="fas fa-exchange-alt"></i> Pay Bills</button>
                    <button class="action-btn"><i class="fas fa-chart-line"></i> Investments</button>
                </div>
            </div>

            <div class="transactions">
                <h2 class="section-title">
                    My Cards
                    <a href="#" class="view-all">View All <i class="fas fa-chevron-right"></i></a>
                </h2>

                <div class="cards-container">
                    <p>No available card</p>
                    {{-- <!-- Visa Platinum Card -->
                    <div class="card-item">
                        <div class="card-logo">
                            <i class="fab fa-cc-visa"></i>
                        </div>
                        <div class="card-chip"></div>
                        <div class="card-number">•••• •••• •••• 4512</div>
                        <div class="card-details">
                            <div class="card-holder">RYAN F BEAUFORD</div>
                            <div class="card-expiry">08/28</div>
                        </div>
                        <div class="card-status active">
                            <i class="fas fa-check-circle"></i> Active
                        </div>
                        <div class="card-controls">
                            <button class="card-control" onclick="toggleCardStatus(0)">
                                <i class="fas fa-ban"></i> Lock Card
                            </button>
                            <button class="card-control" onclick="showCardDetails(0)">
                                <i class="fas fa-info-circle"></i> Details
                            </button>
                        </div>
                        <div class="card-limits">
                            <div class="card-limit-item">
                                <span>Daily Limit:</span>
                                <span>$5,000.00</span>
                            </div>
                        </div>
                    </div>

                    <!-- Mastercard Gold Card -->
                    <div class="card-item gold">
                        <div class="card-logo">
                            <i class="fab fa-cc-mastercard"></i>
                        </div>
                        <div class="card-chip"></div>
                        <div class="card-number">•••• •••• •••• 7829</div>
                        <div class="card-details">
                            <div class="card-holder">RYAN F BEAUFORD</div>
                            <div class="card-expiry">12/27</div>
                        </div>
                        <div class="card-status active">
                            <i class="fas fa-check-circle"></i> Active
                        </div>
                        <div class="card-controls">
                            <button class="card-control" onclick="toggleCardStatus(1)">
                                <i class="fas fa-ban"></i> Lock Card
                            </button>
                            <button class="card-control" onclick="showCardDetails(1)">
                                <i class="fas fa-info-circle"></i> Details
                            </button>
                        </div>
                        <div class="card-limits">
                            <div class="card-limit-item">
                                <span>Daily Limit:</span>
                                <span>$3,000.00</span>
                            </div>
                        </div>
                    </div>

                    <!-- Amex Platinum Card -->
                    <div class="card-item platinum">
                        <div class="card-logo">
                            <i class="fab fa-cc-amex"></i>
                        </div>
                        <div class="card-chip"></div>
                        <div class="card-number">•••• •••• •••• 2109</div>
                        <div class="card-details">
                            <div class="card-holder">RYAN F BEAUFORD</div>
                            <div class="card-expiry">05/29</div>
                        </div>
                        <div class="card-status inactive">
                            <i class="fas fa-times-circle"></i> Inactive
                        </div>
                        <div class="card-controls">
                            <button class="card-control" onclick="toggleCardStatus(2)">
                                <i class="fas fa-lock-open"></i> Activate
                            </button>
                            <button class="card-control" onclick="showCardDetails(2)">
                                <i class="fas fa-info-circle"></i> Details
                            </button>
                        </div>
                        <div class="card-limits">
                            <div class="card-limit-item">
                                <span>Daily Limit:</span>
                                <span>$10,000.00</span>
                            </div>
                        </div>
                    </div> --}}
                </div>
            </div>
        </div>

        <footer>
            <p>© 2025 Kairos State Bank. All rights reserved. | <i class="fas fa-shield-alt"></i> Your security is our priority</p>
        </footer>
    </div>

    <script>
        // Card data
        const cards = [
            {
                type: "Visa Platinum",
                number: "4512",
                fullNumber: "4512345678904512",
                expiry: "08/28",
                holder: "RYAN F BEAUFORD",
                status: "active",
                dailyLimit: 5000,
                balance: 12500,
                available: 8740
            },
            {
                type: "Mastercard Gold",
                number: "7829",
                fullNumber: "7829123456787829",
                expiry: "12/27",
                holder: "RYAN F BEAUFORD",
                status: "active",
                dailyLimit: 3000,
                balance: 8450,
                available: 2155
            },
            {
                type: "Amex Platinum",
                number: "2109",
                fullNumber: "2109987654322109",
                expiry: "05/29",
                holder: "RYAN F BEAUFORD",
                status: "inactive",
                dailyLimit: 10000,
                balance: 0,
                available: 10000
            }
        ];

        // Function to format currency
        function formatCurrency(amount) {
            return new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: 'USD',
                minimumFractionDigits: 2
            }).format(amount);
        }

        // Balance visibility toggle
        const balanceToggle = document.getElementById('balance-toggle');
        const balanceAmount = document.getElementById('balance-amount');
        let balanceVisible = true;

        balanceToggle.addEventListener('click', function() {
            balanceVisible = !balanceVisible;
            if (balanceVisible) {
                balanceAmount.textContent = formatCurrency(2365673.73);
                balanceAmount.classList.remove('balance-hidden');
                balanceToggle.innerHTML = '<i class="fas fa-eye"></i>';
            } else {
                balanceAmount.textContent = '••••••••';
                balanceAmount.classList.add('balance-hidden');
                balanceToggle.innerHTML = '<i class="fas fa-eye-slash"></i>';
            }
        });

        // Account number visibility toggle
        const accountToggle = document.getElementById('account-toggle');
        const accountNumber = document.getElementById('account-number');
        let accountVisible = true;

        accountToggle.addEventListener('click', function() {
            accountVisible = !accountVisible;
            if (accountVisible) {
                accountNumber.textContent = '1037284957617284';
                accountToggle.innerHTML = '<i class="fas fa-eye-slash"></i>';
            } else {
                accountNumber.textContent = '•••• •••• •••• 7284';
                accountToggle.innerHTML = '<i class="fas fa-eye"></i>';
            }
        });

        // Routing number visibility toggle
        const routingToggle = document.getElementById('routing-toggle');
        const routingNumber = document.getElementById('routing-number');
        let routingVisible = true;

        routingToggle.addEventListener('click', function() {
            routingVisible = !routingVisible;
            if (routingVisible) {
                routingNumber.textContent = '026009593';
                routingToggle.innerHTML = '<i class="fas fa-eye-slash"></i>';
            } else {
                routingNumber.textContent = '••• •••• 593';
                routingToggle.innerHTML = '<i class="fas fa-eye"></i>';
            }
        });

        // Dark mode toggle
        /* const themeToggle = document.getElementById('theme-toggle');

        themeToggle.addEventListener('change', function() {
            document.body.classList.toggle('dark-mode', this.checked);
            // Save user preference
            localStorage.setItem('darkMode', this.checked);
        }); */

        // Check for saved user preference
        /* if (localStorage.getItem('darkMode') === 'true') {
            themeToggle.checked = true;
            document.body.classList.add('dark-mode');
        } */

        // Copy to clipboard functionality
        const copyButtons = document.querySelectorAll('.copy-btn');

        copyButtons.forEach(button => {
            button.addEventListener('click', function() {
                const valueToCopy = this.getAttribute('data-value');
                navigator.clipboard.writeText(valueToCopy).then(() => {
                    // Show feedback
                    const originalHtml = this.innerHTML;
                    this.innerHTML = '<i class="fas fa-check"></i>';

                    setTimeout(() => {
                        this.innerHTML = originalHtml;
                    }, 2000);
                });
            });
        });

        // Display restriction message on button hover
        document.getElementById('send-money-btn').addEventListener('mouseover', function() {
            this.setAttribute('title', 'Transfers temporarily disabled due to account restriction');
        });

        // Simulate loading of data
        document.addEventListener('DOMContentLoaded', function() {
            // Animate the balance card on load
            const balanceCard = document.querySelector('.balance-card');
            balanceCard.style.transform = 'translateY(20px)';
            balanceCard.style.opacity = '0';

            setTimeout(() => {
                balanceCard.style.transition = 'transform 0.8s ease, opacity 0.8s ease';
                balanceCard.style.transform = 'translateY(0)';
                balanceCard.style.opacity = '1';
            }, 300);
        });

        // Logout button
        /* document.getElementById('logout-btn').addEventListener('click', function() {
            if (confirm('Are you sure you want to logout?')) {
                alert('You have been logged out successfully.');
                // In a real application, this would redirect to login page
            }
        }); */

        // Mobile menu functionality
        const hamburgerMenu = document.getElementById('hamburger-menu');
        const mobileMenu = document.getElementById('mobile-menu');
        const closeMenuBtn = document.getElementById('close-menu');
        const mobileLogoutBtn = document.getElementById('mobile-logout-btn');

        // Toggle menu function
        function toggleMenu() {
            const isActive = mobileMenu.classList.toggle('active');
            document.body.style.overflow = isActive ? 'hidden' : '';

            // Change icon based on menu state
            if (isActive) {
                hamburgerMenu.innerHTML = '<i class="fas fa-times"></i>';
            } else {
                hamburgerMenu.innerHTML = '<i class="fas fa-bars"></i>';
            }
        }

        hamburgerMenu.addEventListener('click', toggleMenu);

        closeMenuBtn.addEventListener('click', function() {
            mobileMenu.classList.remove('active');
            document.body.style.overflow = '';
            hamburgerMenu.innerHTML = '<i class="fas fa-bars"></i>';
        });

        // Close menu when clicking outside
        mobileMenu.addEventListener('click', function(e) {
            if (e.target === mobileMenu) {
                mobileMenu.classList.remove('active');
                document.body.style.overflow = '';
                hamburgerMenu.innerHTML = '<i class="fas fa-bars"></i>';
            }
        });

        // Mobile logout button
        /* mobileLogoutBtn.addEventListener('click', function() {
            if (confirm('Are you sure you want to logout?')) {
                alert('You have been logged out successfully.');
                mobileMenu.classList.remove('active');
                document.body.style.overflow = '';
                hamburgerMenu.innerHTML = '<i class="fas fa-bars"></i>';
            }
        }); */

        // Card management functions
        function toggleCardStatus(cardIndex) {
            const card = cards[cardIndex];
            const cardElement = document.querySelectorAll('.card-item')[cardIndex];
            const statusElement = cardElement.querySelector('.card-status');
            const buttonElement = cardElement.querySelector('.card-control');

            if (card.status === 'active') {
                card.status = 'inactive';
                statusElement.innerHTML = '<i class="fas fa-times-circle"></i> Inactive';
                statusElement.className = 'card-status inactive';
                buttonElement.innerHTML = '<i class="fas fa-lock-open"></i> Activate';
                alert(`Card ending with ${card.number} has been locked.`);
            } else {
                card.status = 'inactive';
                statusElement.innerHTML = '<i class="fas fa-check-circle"></i> Active';
                statusElement.className = 'card-status active';
                buttonElement.innerHTML = '<i class="fas fa-ban"></i> Lock Card';
                alert(`Card ending with ${card.number} has been activated.`);
            }
        }

        function showCardDetails(cardIndex) {
            const card = cards[cardIndex];
            alert(`Card Details:\n\nType: ${card.type}\nNumber: •••• •••• •••• ${card.number}\nExpiry: ${card.expiry}\nHolder: ${card.holder}\nStatus: ${card.status}\nBalance: ${formatCurrency(card.balance)}\nAvailable: ${formatCurrency(card.available)}\nDaily Limit: ${formatCurrency(card.dailyLimit)}`);
        }
    </script>
</body>
</html>
