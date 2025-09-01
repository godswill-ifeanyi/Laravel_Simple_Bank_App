<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="{{ asset('css/admin/style.css') }}" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
  <aside class="sidebar" id="sidebar">
    <div class="brand">
      <button class="icon-button hide-desktop" id="closeSidebar" aria-label="Close sidebar" title="Close">
        ☰
      </button>
      <span class="logo-dot"></span>
      <span class="brand-text">{{Auth::user()->firstname}}<span class="accent">{{Auth::user()->lastname}}</span></span>
    </div>
    <nav class="nav">
      <a href="#home" class="nav-link" data-route="home">
        <span class="nav-icon">🏠</span> <span>Home</span>
      </a>
      <a href="#users" class="nav-link" data-route="users">
        <span class="nav-icon">👤</span> <span>Users</span>
      </a>
      <a href="#transactions" class="nav-link" data-route="transactions">
        <span class="nav-icon">💳</span> <span>Transactions</span>
      </a>
      <a href="#support" class="nav-link" data-route="support">
        <span class="nav-icon">💬</span> <span>Support</span>
      </a>
      <a href="#profile" class="nav-link" data-route="profile">
        <span class="nav-icon">👤</span>
        <span>Profile</span>
      </a>

      <a href="#" class="nav-link">
        <span class="nav-icon">🚪</span>
        <form onsubmit="return confirm('Are you sure to logout?')" method="POST" action="{{ route('logout') }}">
            @csrf

            <button style="background: transparent; border: none; padding: 0; font: inherit; cursor: pointer; outline: inherit;" type="submit">
                <span style="color: white;">Logout</span>
            </button>
        </form>
      </a>
    </nav>
    
    <div class="sidebar-footer">
      <small>© <span id="year"></span> Horizon Bank USA</small>
    </div>
  </aside>

  <div class="wrapper">
    <header class="topbar">
      <button class="icon-button hide-desktop" id="openSidebar" aria-label="Open sidebar" title="Menu">☰</button>
      <h1 id="pageTitle">Home</h1>
      <div class="topbar-actions">
        <input id="globalSearch" class="search" type="search" placeholder="Search…" />
        <button id="themeToggle" class="icon-button" title="Toggle theme" aria-label="Toggle theme">🌓</button>
        <div class="avatar" title="You">YO</div>
      </div>
    </header>

    <main class="content">
      <!-- HOME -->
      <section class="route" id="route-home">
        <div class="grid">
          <div class="card">
            <div class="card-title">Total Users</div>
            <div class="metric">{{$total_users}}</div>
            <div class="muted">Active in last 24h</div>
          </div>
          <div class="card">
            <div class="card-title">Total Transactions</div>
            <div class="metric">{{$total_transactions}}</div>
            <div class="muted">Updated now</div>
          </div>
          <div class="card">
            <div class="card-title">Tickets Open</div>
            <div class="metric" id="metricTickets">0</div>
            <div class="muted">Awaiting response</div>
          </div>
        </div>

        <div class="card">
          <div class="card-title">Recent Activity</div>
          <div class="table-responsive">
            <table class="table" id="activityTable">
              <thead>
                <tr>
                  <th>Time</th>
                  <th>User</th>
                  <th>Action</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                    <td>2024-10-01 10:00</td>
                    <td>Jane Doe</td>
                    <td>Logged in</td>
                    <td><span class="status success">Success</span></td>
                </tr>
                <tr>
                    <td>2024-10-01 09:45</td>
                    <td>John Smith</td>
                    <td>Updated profile</td>
                    <td><span class="status success">Success</span></td>
                </tr>
                {{-- <tr>
                  <td colspan="4" class="muted">No recent activity</td>
                </tr> --}}
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- USERS -->
      <section class="route hidden" id="route-users">
        <div class="card">
          <div class="card-title-row">
            <div class="card-title">Users</div>
            <div class="row-actions">
              <input id="userSearch" class="search" type="search" placeholder="Search users…" />
              <button class="btn primary" id="addUserBtn">+ New</button>
            </div>
          </div>
          <div class="table-responsive">
            <table class="table" id="usersTable">
              <thead>
                <tr>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Role</th>
                  <th>Status</th>
                  <th>Joined</th>
                  <th></th>
                </tr>
              </thead>
              <tbody></tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- TRANSACTIONS -->
      <section class="route hidden" id="route-transactions">
        <div class="card">
          <div class="card-title-row">
            <div class="card-title">Transactions</div>
            <div class="row-actions">
              <select id="txnFilter" class="select">
                <option value="all">All</option>
                <option value="success">Success</option>
                <option value="pending">Pending</option>
                <option value="failed">Failed</option>
              </select>
            </div>
          </div>
          <div class="table-responsive">
            <table class="table" id="txTable">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>User</th>
                  <th>Amount</th>
                  <th>Method</th>
                  <th>Status</th>
                  <th>Date</th>
                </tr>
              </thead>
              <tbody></tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- SUPPORT -->
      <section class="route hidden" id="route-support">
        <div class="grid two">
          <div class="card">
            <div class="card-title">Open Tickets</div>
            <div class="table-responsive">
              <table class="table" id="ticketsTable">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Subject</th>
                    <th>User</th>
                    <th>Priority</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody></tbody>
              </table>
            </div>
          </div>
          {{-- <div class="card">
            <div class="card-title">New Ticket</div>
            <form id="ticketForm" class="form">
              <label>Subject
                <input required id="tSubject" type="text" />
              </label>
              <label>Message
                <textarea required id="tMessage" rows="5"></textarea>
              </label>
              <label>Priority
                <select id="tPriority">
                  <option>Low</option>
                  <option>Medium</option>
                  <option>High</option>
                </select>
              </label>
              <button class="btn primary" type="submit">Submit</button>
            </form>
            <p class="muted" id="ticketNotice" aria-live="polite"></p>
          </div> --}}
        </div>
      </section>

      <!-- SETTINGS -->
      <section class="route hidden" id="route-settings">
        <div class="card">
          <div class="card-title">Preferences</div>
          <form class="form" id="settingsForm">
            <label><input type="checkbox" id="setEmail" checked> Email notifications</label>
            <label><input type="checkbox" id="setSms"> SMS alerts</label>
            <label>Currency
              <select id="setCurrency">
                <option value="USD">USD</option>
                <option value="EUR">EUR</option>
                <option value="NGN" selected>NGN</option>
              </select>
            </label>
            <label>Items per page
              <input type="number" id="setPageSize" min="5" max="100" value="10"/>
            </label>
            <button class="btn" type="submit">Save</button>
          </form>
          <p class="muted" id="settingsNotice" aria-live="polite"></p>
        </div>
      </section>

      <!-- Profile Page -->
    <section id="route-profile" class="route hidden">
    <div class="page-header">
        <h2>My Profile</h2>
        <p>Manage your account details</p>
    </div>

    <div class="profile-wrapper">
        <!-- Profile Card -->
        <div class="profile-card">
        <img src="{{ asset('images/male-avater.png') }}" alt="User Avatar" class="profile-avatar">
        <h3 class="profile-name">{{Auth::user()->firstname.' '.Auth::user()->lastname}}</h3>
        <p class="profile-role">Administrator</p>
        </div>

        <!-- Profile Form -->
        <form id="profileForm" class="profile-form">
        <div class="form-group">
            <label for="profileName">Full Name</label>
            <input type="text" id="profileName" value="{{Auth::user()->firstname.' '.Auth::user()->lastname}}">
        </div>
        <div class="form-group">
            <label for="profileEmail">Email</label>
            <input type="email" id="profileEmail" value="{{Auth::user()->email}}">
        </div>
        <div class="form-group">
            <label for="profilePassword">New Password</label>
            <input type="password" id="profilePassword" placeholder="Enter new password">
        </div>
        <div class="form-group">
            <label for="profilePassword">Confirm Password</label>
            <input type="password" id="profilePassword" placeholder="Confirm new password">
        </div>
        <button type="submit" class="btn-save">Save Changes</button>
        </form>
    </div>
    </section>

    </main>
  </div>

  <script src="{{ asset('js/admin/script.js') }}"></script>
</body>
</html>
