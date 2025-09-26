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
      <small>© <span id="year"></span> Adriatic Trust USA</small>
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
            <div class="metric">{{count($users)}}</div>
            <div class="muted">Active in last 24h</div>
          </div>
          <div class="card">
            <div class="card-title">Total Transactions</div>
            <div class="metric">{{count($transactions)}}</div>
            <div class="muted">Updated now</div>
          </div>
          <div class="card">
            <div class="card-title">Tickets Open</div>
            <div class="metric">{{ $tickets->where('status', 'open')->count() }}</div>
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
                @forelse ($activities as $activity)
                    <tr>
                        <td>{{$activity->created_at}}</td>
                        <td>{{$activity->user->email}}</td>
                        <td>{{$activity->action}}</td>
                        <td><span class="status success">Success</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="muted">No recent activity</td>
                    </tr>
                @endforelse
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
              <button class="btn primary" onclick="window.location.href='{{ route('admin.users') }}'">+ New</button>
            </div>
          </div>
          <div class="table-responsive">
            <table class="table" id="usersTable">
              <thead>
                <tr>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Role</th>
                  <th>Balance</th>
                  <th>Status</th>
                  <th>Joined</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{$user->firstname.' '.$user->lastname}}</td>
                        <td>{{$user->email}}</td>
                        <td>{{$user->is_admin ? 'Admin' : 'User'}}</td>
                        <td>{{$user->bankAccount->balance}}</td>
                        <td><span class="status success">Active</span></td>
                        <td>{{$user->created_at}}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="muted">No recent user</td>
                    </tr>
                @endforelse
              </tbody>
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
              <button class="btn primary" onclick="window.location.href='{{ route('admin.transactions') }}'">+ New</button>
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
                  <th></th>
                </tr>
              </thead>
              <tbody>
                @forelse ($transactions as $transaction)
                    <tr>
                        <td>{{$transaction->transaction_id}}</td>
                        <td>{{$transaction->user->firstname.' '.$transaction->user->lastname}}</td>
                        <td>{{$transaction->amount}}</td>
                        <td>{{$transaction->method}}</td>
                        <td><span class="status success">{{$transaction->status}}</span></td>
                        <td>{{$transaction->created_at}}</td>
                        <td>
                            <button type="submit" class="btn danger" style="background-color: green;" onclick="window.location.href='{{ route('admin.edit.transaction', $transaction->id) }}'"> Edit</button>
                        </td>
                        <td onclick="return confirm('Are you sure to delete this transaction?')">
                            <form method="POST" action="{{ route('admin.delete.transaction',$transaction->id) }}">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn danger" style="background-color: red;"> Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="muted">No recent transaction</td>
                    </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- SUPPORT -->
      <section class="route hidden" id="route-support">
        <div class="card">
          <div class="card-title-row">
            <div class="card-title">Tickets</div>
            <div class="row-actions">
              <select id="txnFilter" class="select">
                <option value="all">All</option>
                <option value="success">Open</option>
                <option value="pending">In Progress</option>
                <option value="failed">Closed</option>
              </select>
            </div>
          </div>
          <div class="table-responsive">
            <table class="table" id="txTable">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>User</th>
                  <th>Subject</th>
                  <th>Priority</th>
                  <th>Status</th>
                  <th>Date</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
                @forelse ($tickets as $ticket)
                    <tr>
                        <td>{{$ticket->ticket_id}}</td>
                        <td>{{$ticket->user->firstname.' '.$ticket->user->lastname}}</td>
                        <td>{{$ticket->subject}}</td>
                        <td>{{$ticket->priority}}</td>
                        <td><span class="status success">{{$ticket->status}}</span></td>
                        <td>{{$ticket->created_at}}</td>
                        <td>
                            <button type="submit" class="btn danger" style="background-color: green;" onclick="window.location.href='{{ route('admin.edit.ticket', $ticket->id) }}'"> Edit</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="muted">No recent ticket</td>
                    </tr>
                @endforelse
              </tbody>
            </table>
          </div>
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
        <form class="profile-form" method="POST" action="{{ route('admin.update.profile') }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="profileName">First Name</label>
                <input type="text" id="profileName" name="firstname" value="{{Auth::user()->firstname}}">
                @error('firstname') <div style="color:red">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="profileName">Last Name</label>
                <input type="text" id="profileName" name="lastname" value="{{Auth::user()->lastname}}">
                @error('lastname') <div style="color:red">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="profileEmail">Email</label>
                <input type="email" id="profileEmail" name="email" value="{{Auth::user()->email}}">
                @error('email') <div style="color:red">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="profilePassword">Old Password</label>
                <input type="password" id="profilePassword" name="oldpassword" placeholder="Enter old password">
                @error('oldpassword') <div style="color:red">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="profilePassword">New Password</label>
                <input type="password" id="profilePassword" name="password" placeholder="Enter new password">
                @error('password') <div style="color:red">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="profilePassword">Confirm Password</label>
                <input type="password" id="profilePassword" name="password_confirmation" placeholder="Confirm new password">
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
