<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kairos State Bank - Bill Pay</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/pay/style.css') }}">
    <script src="{{ asset('js/pay/script.js') }}" defer ></script>
</head>
<body>
    <div class="container">
        <header>
            <div class="bank-logo">
                <i class="fas fa-landmark"></i>
                <h1>KAIROS STATE BANK</h1>
            </div>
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

        <div class="billpay-container">
            <div class="billpay-card">
                <h2 class="section-title">Pay a Bill</h2>

                <form id="billPayForm">
                    <div class="form-group">
                        <label for="payee">Select Payee</label>
                        <div class="input-with-icon">
                            <i class="fas fa-building"></i>
                            <select id="payee" required>
                                <option value="" disabled selected>Select a payee</option>
                                <option value="electricity">Electricity Company</option>
                                <option value="water">Water Department</option>
                                <option value="internet">Internet Provider</option>
                                <option value="creditcard">Credit Card Payment</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="accountNumber">Account Number</label>
                        <div class="input-with-icon">
                            <i class="fas fa-hashtag"></i>
                            <input type="text" id="accountNumber" placeholder="Enter your account number" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="amount">Amount</label>
                        <div class="input-with-icon">
                            <i class="fas fa-dollar-sign"></i>
                            <input type="number" id="amount" placeholder="0.00" step="0.01" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="paymentDate">Payment Date</label>
                        <div class="input-with-icon">
                            <i class="fas fa-calendar"></i>
                            <input type="date" id="paymentDate" required>
                        </div>
                    </div>

                    <div class="btn-container">
                        <button type="submit" class="pay-btn" disabled>Schedule Payment</button>
                    </div>
                </form>

                <div class="restriction-notice">
                    <div class="restriction-title">
                        <i class="fas fa-exclamation-circle"></i> Payment Restrictions Applied
                    </div>
                    <div class="restriction-content">
                        <p>Due to current account restrictions and security policies, bill payment functionality has been temporarily disabled on your account.</p>
                        <p>If you believe this is an error or need to make an urgent payment, please visit your nearest Kairos State Bank branch with appropriate identification documents. Our representatives will be happy to assist you in accordance with our terms and conditions.</p>
                    </div>
                    <div class="contact-info">
                        <p>For assistance, please contact Customer Service at 1-800-Kairos State or visit any branch location.</p>
                    </div>
                </div>
            </div>

            <div class="billpay-card">
                <h2 class="section-title">Saved Payees</h2>

                <ul class="saved-payees">
                    <li class="payee-item">
                        <div class="payee-info">
                            <div class="payee-icon" style="color: #FFD700;">
                                <i class="fas fa-bolt"></i>
                            </div>
                            <div class="payee-details">
                                <h3>no saved pages yet</h3>
                            </div>
                        </div>
                    </li>
                    {{-- <li class="payee-item">
                        <div class="payee-info">
                            <div class="payee-icon" style="color: #FFD700;">
                                <i class="fas fa-bolt"></i>
                            </div>
                            <div class="payee-details">
                                <h3>City Electric Company</h3>
                                <p>Account: **** 4587</p>
                            </div>
                        </div>
                    </li>
                    <li class="payee-item">
                        <div class="payee-info">
                            <div class="payee-icon" style="color: #00BFFF;">
                                <i class="fas fa-tint"></i>
                            </div>
                            <div class="payee-details">
                                <h3>Water Utilities Inc.</h3>
                                <p>Account: **** 3021</p>

                            </div>
                        </div>
                    </li>
                    <li class="payee-item">
                        <div class="payee-info">
                            <div class="payee-icon" style="color: #FF4500;">
                                <i class="fas fa-wifi"></i>
                            </div>
                            <div class="payee-details">
                                <h3>Global Internet Services</h3>
                                <p>Account: **** 7754</p>
                            </div>
                        </div>
                    </li>
                    <li class="payee-item">
                        <div class="payee-info">
                            <div class="payee-icon" style="color: #32CD32;">
                                <i class="fas fa-credit-card"></i>
                            </div>
                            <div class="payee-details">
                                <h3>Platinum Credit Card</h3>
                                <p>Account: **** 8899</p>
                            </div>
                        </div>
                    </li> --}}
                </ul>

                <h2 class="section-title" style="margin-top: 30px;">Upcoming Bills</h2>

                <ul class="upcoming-bills">
                    <li class="bill-item">
                        <div class="bill-info">
                            <div class="bill-icon" style="color: #FFD700;">
                                <i class="fas fa-bolt"></i>
                            </div>
                            <div class="bill-details">
                                <h3>No upcoming bill</h3>
                            </div>
                        </div>
                        <div class="bill-amount">$145.75</div>
                    {{-- </li>
                    <li class="bill-item">
                        <div class="bill-info">
                            <div class="bill-icon" style="color: #00BFFF;">
                                <i class="fas fa-tint"></i>
                            </div>
                            <div class="bill-details">
                                <h3>Water Utilities Inc.</h3>
                                <p>Due: September 5, 2025</p>
                            </div>
                        </div>
                        <div class="bill-amount">$97.30</div>
                    </li>
                    <li class="bill-item">
                        <div class="bill-info">
                            <div class="bill-icon" style="color: #FF4500;">
                                <i class="fas fa-wifi"></i>
                            </div>
                            <div class="bill-details">
                                <h3>Global Internet Services</h3>
                                <p>Due: September 3, 2025</p>
                            </div>
                        </div>
                        <div class="bill-amount">$109.99</div>
                    </li>
                    <li class="bill-item">
                        <div class="bill-info">
                            <div class="bill-icon" style="color: #32CD32;">
                                <i class="fas fa-credit-card"></i>
                            </div>
                            <div class="bill-details">
                                <h3>Platinum Credit Card</h3>
                                <p>Due:  October  10, 2025</p>
                            </div>
                        </div>
                        <div class="bill-amount">$1,245.00</div>
                    </li> --}}
                </ul>
            </div>
        </div>

        <footer>
            <p>© 2025 Kairos State Bank. All rights reserved. | <i class="fas fa-shield-alt"></i> Your security is our priority</p>
        </footer>
    </div>
</body>
</html>
