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
        a {
            text-decoration: none;
            color: white;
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
        }
        /* Settings Section Styles */
        .settings-container {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
            margin-bottom: 40px;
        }
        
        body.dark-mode .settings-container {
            background: rgba(0, 0, 0, 0.3);
        }
        
        .settings-tabs {
            display: flex;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 25px;
            overflow-x: auto;
        }
        
        .settings-tab {
            padding: 12px 20px;
            cursor: pointer;
            opacity: 0.7;
            transition: all 0.3s;
            white-space: nowrap;
        }
        
        .settings-tab.active {
            opacity: 1;
            border-bottom: 2px solid #fdbb2d;
        }
        
        .settings-tab:hover {
            opacity: 1;
        }
        
        .settings-content {
            display: none;
        }
        
        .settings-content.active {
            display: block;
        }
        
        .settings-group {
            margin-bottom: 25px;
        }
        
        .settings-group-title {
            font-size: 18px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .settings-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            margin-bottom: 10px;
        }
        
        body.dark-mode .settings-item {
            background: rgba(0, 0, 0, 0.2);
        }
        
        .settings-info {
            flex: 1;
        }
        
        .settings-label {
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .settings-desc {
            font-size: 13px;
            opacity: 0.8;
        }
        
        .settings-control {
            display: flex;
            align-items: center;
            gap: 15px;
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
                <h2>{{ Auth::user()->firstname.' '.Auth::user()->lastname}}</h2>
                <p>Last login: {{Auth::user()->last_login_at ?? Auth::user()->created_at}}</p>
                <div class="header-controls">
                    <label class="control-btn">
                        <span>Dark Mode</span>
                        <label class="theme-switch">
                            <input type="checkbox" id="theme-toggle">
                            <span class="slider"></span>
                        </label>
                    </label>
                    <form onsubmit="return confirm('Are you sure to logout?')" method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button class="control-btn" {{-- id="logout-btn" --}}>
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </button>
                    </form>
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
                <div class="mobile-menu-footer" id="mobile-logout-btn">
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

        <!-- Transfer Restriction Modal -->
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
        <h3>Investment Account</h3>
        <p>$0.00</p>
    </div>
</div>

<div class="settings-container">
    <h2 class="section-title">Account Settings</h2>
    
    <div class="settings-tabs">
        <div class="settings-tab active" data-tab="profile">Profile</div>
        <div class="settings-tab" data-tab="security">Security</div>
        <div class="settings-tab" data-tab="notifications">Notifications</div>
        <div class="settings-tab" data-tab="privacy">Privacy</div>
        <div class="settings-tab" data-tab="preferences">Preferences</div>
    </div>
    
    <!-- Profile Settings -->
    <div class="settings-content active" id="profile-content">
        <div class="settings-group">
            <h3 class="settings-group-title"><i class="fas fa-user"></i> Personal Information</h3>
            
            <div class="settings-item">
                <div class="settings-info">
                    <div class="settings-label">Full Name</div>
                    <div class="settings-desc">{{Auth::user()->firstname.' '.Auth::user()->lastname}}</div>
                </div>
                <div class="settings-control">
                    <button class="button-control">Edit</button>
                </div>
            </div>
            
            <div class="settings-item">
                <div class="settings-info">
                    <div class="settings-label">Email Address</div>
                    <div class="settings-desc">{{Auth::user()->email}}</div>
                </div>
                <div class="settings-control">
                    <button class="button-control">Edit</button>
                </div>
            </div>
            
            <div class="settings-item">
                <div class="settings-info">
                    <div class="settings-label">Phone Number</div>
                    <div class="settings-desc">{{Auth::user()->phone}}</div>
                </div>
                <div class="settings-control">
                    <button class="button-control">Edit</button>
                </div>
            </div>
            
            <div class="settings-item">
                <div class="settings-info">
                    <div class="settings-label">Address</div>
                    <div class="settings-desc">null</div>
                </div>
                <div class="settings-control">
                    <button class="button-control">Edit</button>
                </div>
            </div>
        </div>
        
        <div class="settings-group">
            <h3 class="settings-group-title"><i class="fas fa-building"></i> Employment Information</h3>
            
            <div class="settings-item">
                <div class="settings-info">
                    <div class="settings-label">Occupation</div>
                    <div class="settings-desc">null</div>
                </div>
                <div class="settings-control">
                    <button class="button-control">Edit</button>
                </div>
            </div>
            
            <div class="settings-item">
                <div class="settings-info">
                    <div class="settings-label">Employer</div>
                    <div class="settings-desc">null</div>
                </div>
                <div class="settings-control">
                    <button class="button-control">Edit</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Security Settings -->
    <div class="settings-content" id="security-content">
        <div class="settings-group">
            <h3 class="settings-group-title"><i class="fas fa-lock"></i> Authentication</h3>
            
            <div class="settings-item">
                <div class="settings-info">
                    <div class="settings-label">Two-Factor Authentication</div>
                    <div class="settings-desc">Add an extra layer of security to your account</div>
                </div>
                <div class="settings-control">
                    <label class="toggle-switch">
                        <input type="checkbox" checked>
                        <span class="toggle-slider"></span>
                    </label>
                </div>
            </div>
            
            <div class="settings-item">
                <div class="settings-info">
                    <div class="settings-label">Biometric Authentication</div>
                    <div class="settings-desc">Use fingerprint or face recognition to log in</div>
                </div>
                <div class="settings-control">
                    <label class="toggle-switch">
                        <input type="checkbox">
                        <span class="toggle-slider"></span>
                    </label>
                </div>
            </div>
            
            <div class="settings-item">
                <div class="settings-info">
                    <div class="settings-label">Change Password</div>
                    <div class="settings-desc">Last changed 0 months ago</div>
                </div>
                <div class="settings-control">
                    <button class="button-control">Change</button>
                </div>
            </div>
        </div>
        
        <div class="settings-group">
            <h3 class="settings-group-title"><i class="fas fa-shield-alt"></i> Security Activity</h3>
            
            <div class="security-log">
                <div class="security-item">
                    <div class="security-icon">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="security-details">
                        <div class="security-activity">No recent activity</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Notification Settings -->
    <div class="settings-content" id="notifications-content">
        <div class="settings-group">
            <h3 class="settings-group-title"><i class="fas fa-bell"></i> Notification Preferences</h3>
            
            <div class="settings-item">
                <div class="settings-info">
                    <div class="settings-label">Email Notifications</div>
                    <div class="settings-desc">Receive important updates via email</div>
                </div>
                <div class="settings-control">
                    <label class="toggle-switch">
                        <input type="checkbox" checked>
                        <span class="toggle-slider"></span>
                    </label>
                </div>
            </div>
            
            <div class="settings-item">
                <div class="settings-info">
                    <div class="settings-label">SMS Alerts</div>
                    <div class="settings-desc">Get text messages for important transactions</div>
                </div>
                <div class="settings-control">
                    <label class="toggle-switch">
                        <input type="checkbox" checked>
                        <span class="toggle-slider"></span>
                    </label>
                </div>
            </div>
            
            <div class="settings-item">
                <div class="settings-info">
                    <div class="settings-label">Push Notifications</div>
                    <div class="settings-desc">Receive alerts on your mobile device</div>
                </div>
                <div class="settings-control">
                    <label class="toggle-switch">
                        <input type="checkbox" checked>
                        <span class="toggle-slider"></span>
                    </label>
                </div>
            </div>
        </div>
        
        <div class="settings-group">
            <h3 class="settings-group-title"><i class="fas fa-money-bill-wave"></i> Transaction Alerts</h3>
            
            <div class="settings-item">
                <div class="settings-info">
                    <div class="settings-label">Large Transactions</div>
                    <div class="settings-desc">Notify me about transactions over $500</div>
                </div>
                <div class="settings-control">
                    <label class="toggle-switch">
                        <input type="checkbox" checked>
                        <span class="toggle-slider"></span>
                    </label>
                </div>
            </div>
            
            <div class="settings-item">
                <div class="settings-info">
                    <div class="settings-label">International Transactions</div>
                    <div class="settings-desc">Alert me about overseas purchases</div>
                </div>
                <div class="settings-control">
                    <label class="toggle-switch">
                        <input type="checkbox" checked>
                        <span class="toggle-slider"></span>
                    </label>
                </div>
            </div>
            
            <div class="settings-item">
                <div class="settings-info">
                    <div class="settings-label">Online Purchases</div>
                    <div class="settings-desc">Notify me about online transactions</div>
                </div>
                <div class="settings-control">
                    <label class="toggle-switch">
                        <input type="checkbox">
                        <span class="toggle-slider"></span>
                    </label>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Privacy Settings -->
    <div class="settings-content" id="privacy-content">
        <div class="settings-group">
            <h3 class="settings-group-title"><i class="fas fa-user-shield"></i> Data Privacy</h3>
            
            <div class="settings-item">
                <div class="settings-info">
                    <div class="settings-label">Data Sharing</div>
                    <div class="settings-desc">Allow Kairos State Bank to use data to improve services</div>
                </div>
                <div class="settings-control">
                    <label class="toggle-switch">
                        <input type="checkbox">
                        <span class="toggle-slider"></span>
                    </label>
                </div>
            </div>
            
            <div class="settings-item">
                <div class="settings-info">
                    <div class="settings-label">Personalized Offers</div>
                    <div class="settings-desc">Receive tailored financial product recommendations</div>
                </div>
                <div class="settings-control">
                    <label class="toggle-switch">
                        <input type="checkbox" checked>
                        <span class="toggle-slider"></span>
                    </label>
                </div>
            </div>
            
            <div class="settings-item">
                <div class="settings-info">
                    <div class="settings-label">Marketing Communications</div>
                    <div class="settings-desc">Receive emails about new products and services</div>
                </div>
                <div class="settings-control">
                    <label class="toggle-switch">
                        <input type="checkbox">
                        <span class="toggle-slider"></span>
                    </label>
                </div>
            </div>
        </div>
        
        <div class="settings-group">
            <h3 class="settings-group-title"><i class="fas fa-database"></i> Data Management</h3>
            
            <div class="settings-item">
                <div class="settings-info">
                    <div class="settings-label">Download Data</div>
                    <div class="settings-desc">Request a copy of your personal data</div>
                </div>
                <div class="settings-control">
                    <button class="button-control">Request</button>
                </div>
            </div>
            
            <div class="settings-item">
                <div class="settings-info">
                    <div class="settings-label">Data Retention</div>
                    <div class="settings-desc">Manage how long we keep your transaction history</div>
                </div>
                <div class="settings-control">
                    <select class="select-control">
                        <option>7 years</option>
                        <option>5 years</option>
                        <option>3 years</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Preferences Settings -->
    <div class="settings-content" id="preferences-content">
        <div class="settings-group">
            <h3 class="settings-group-title"><i class="fas fa-paint-brush"></i> Appearance</h3>
            
            <div class="settings-item">
                <div class="settings-info">
                    <div class="settings-label">Theme</div>
                    <div class="settings-desc">Choose between light and dark mode</div>
                </div>
                <div class="settings-control">
                    <select class="select-control" id="theme-select">
                        <option value="light">Light Mode</option>
                        <option value="dark">Dark Mode</option>
                        <option value="auto">Auto (System)</option>
                    </select>
                </div>
            </div>
            
            <div class="settings-item">
                <div class="settings-info">
                    <div class="settings-label">Language</div>
                    <div class="settings-desc">Change interface language</div>
                </div>
                <div class="settings-control">
                    <select class="select-control">
                        <option>English</option>
                        <option>Spanish</option>
                        <option>French</option>
                        <option>German</option>
                    </select>
                </div>
            </div>
            
            <div class="settings-item">
                <div class="settings-info">
                    <div class="settings-label">Currency</div>
                    <div class="settings-desc">Default currency for display</div>
                </div>
                <div class="settings-control">
                    <select class="select-control">
                        <option>USD - US Dollar</option>
                        <option>EUR - Euro</option>
                        <option>GBP - British Pound</option>
                        <option>JPY - Japanese Yen</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="settings-group">
            <h3 class="settings-group-title"><i class="fas fa-sliders-h"></i> Account Preferences</h3>
            
            <div class="settings-item">
                <div class="settings-info">
                    <div class="settings-label">Default Account</div>
                    <div class="settings-desc">Choose your default account for transactions</div>
                </div>
                <div class="settings-control">
                    <select class="select-control">
                        <option>Checking Account (•••7284)</option>
                        <option>Savings Account (•••4592)</option>
                    </select>
                </div>
            </div>
            
            <div class="settings-item">
                <div class="settings-info">
                    <div class="settings-label">Transaction View</div>
                    <div class="settings-desc">How your transactions are displayed</div>
                </div>
                <div class="settings-control">
                    <select class="select-control">
                        <option>Detailed View</option>
                        <option>Compact View</option>
                    </select>
                </div>
            </div>
            
            <div class="settings-item">
                <div class="settings-info">
                    <div class="settings-label">Statement Preferences</div>
                    <div class="settings-desc">How you receive account statements</div>
                </div>
                <div class="settings-control">
                    <select class="select-control">
                        <option>Electronic Only</option>
                        <option>Paper Only</option>
                        <option>Both</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>

        <footer>
            <p>© 2025 Kairos State Bank. All rights reserved. | <i class="fas fa-shield-alt"></i> Your security is our priority</p>
        </footer>
    </div>

    <script>
        // Function to format currency
        function formatCurrency(amount) {
            return new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: 'USD',
                minimumFractionDigits: 2
            }).format(amount);
        }

        // Balance visibility toggle
        /* const balanceToggle = document.getElementById('balance-toggle');
        const balanceAmount = document.getElementById('balance-amount');
        let balanceVisible = true;

        balanceToggle.addEventListener('click', function() {
            balanceVisible = !balanceVisible;
            if (balanceVisible) {
                balanceAmount.textContent = formatCurrency(0.00);
                balanceAmount.classList.remove('balance-hidden');
                balanceToggle.innerHTML = '<i class="fas fa-eye"></i>';
            } else {
                balanceAmount.textContent = '••••••••';
                balanceAmount.classList.add('balance-hidden');
                balanceToggle.innerHTML = '<i class="fas fa-eye-slash"></i>';
            }
        }); */

        // Dark mode toggle
        const themeToggle = document.getElementById('theme-toggle');

        /* themeToggle.addEventListener('change', function() {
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
        /* document.getElementById('send-money-btn').addEventListener('mouseover', function() {
            this.setAttribute('title', 'Transfers temporarily disabled due to account restriction');
        }); */

        // Mobile menu functionality
        const hamburgerMenu = document.getElementById('hamburger-menu');
        const mobileMenu = document.getElementById('mobile-menu');
        const closeMenu = document.getElementById('close-menu');
        const mobileLogoutBtn = document.getElementById('mobile-logout-btn');

        hamburgerMenu.addEventListener('click', function() {
            mobileMenu.classList.add('active');
            document.body.style.overflow = 'hidden'; // Prevent scrolling when menu is open
        });

        closeMenu.addEventListener('click', function() {
            mobileMenu.classList.remove('active');
            document.body.style.overflow = ''; // Re-enable scrolling
        });

        // Close menu when clicking outside
        mobileMenu.addEventListener('click', function(e) {
            if (e.target === mobileMenu) {
                mobileMenu.classList.remove('active');
                document.body.style.overflow = '';
            }
        });

        // Mobile logout button
        /* mobileLogoutBtn.addEventListener('click', function() {
            if (confirm('Are you sure you want to logout?')) {
                alert('You have been logged out successfully.');
                mobileMenu.classList.remove('active');
                document.body.style.overflow = '';
            }
        }); */

        // Transfer restriction modal functionality
/*         const sendMoneyBtn = document.getElementById('send-money-btn');
        const restrictionModal = document.getElementById('restriction-modal');
        const closeModalBtn = document.getElementById('close-modal');
        const understandBtn = document.getElementById('modal-understand-btn');

        sendMoneyBtn.addEventListener('click', function() {
            restrictionModal.classList.add('active');
            document.body.style.overflow = 'hidden';
        });

        closeModalBtn.addEventListener('click', function() {
            restrictionModal.classList.remove('active');
            document.body.style.overflow = '';
        });

        understandBtn.addEventListener('click', function() {
            restrictionModal.classList.remove('active');
            document.body.style.overflow = '';
        });

        // Close modal when clicking outside
        restrictionModal.addEventListener('click', function(e) {
            if (e.target === restrictionModal) {
                restrictionModal.classList.remove('active');
                document.body.style.overflow = '';
            }
        }); */
    </script>
</body>
</html>
