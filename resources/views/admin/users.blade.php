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

  <div class="wrapper">
    <header class="topbar">
      <button class="icon-button hide-desktop" id="openSidebar" aria-label="Open sidebar" title="Menu">☰</button>
      <h1 id="pageTitle"><a href="{{ route('admin') }}">Back to dashboard</a></h1>
    </header>

    <main class="content">
        @if ($errors->any())
            <script>
                alert("{{ implode('\n', $errors->all()) }}");
            </script>
        @endif

      <!-- SUPPORT -->
      <section class="route" id="route-support">
        <div class="grid two">
          <div class="card">
            <div class="card-title">New User</div>
            <form method="POST" action={{ route('admin.add.user') }} class="form">
                @csrf

              <label>First name
                <input required type="text" name="firstname" />
              </label>
              <label>Last name
                <input required type="text" name="lastname" />
              </label>
              <label>Email address
                <input required type="email" name="email" />
              </label>
              <label>Phone number
                <input type="tel" name="phone" placeholder="1-234-567-8910" pattern="[0-9]{1}-[0-9]{3}-[0-9]{3}-[0-9]{4}" />
              </label>
              <label>Account type
                <select name="account_type" required>
                    <option value="" disabled selected>Select account type</option>
                    <option value="checking">Checking Account</option>
                    <option value="savings">Savings Account</option>
                    <option value="both">Both</option>
                </select>
              </label>
              <label>Balance $
                <input required type="number" name="balance" />
              </label>
              <label>Password
                <input required type="password" name="password" />
              </label>
              <label>Confirm password
                <input required type="password" name="password_confirmation" />
              </label>
              <button class="btn primary" type="submit">Submit</button>
            </form>
            <p class="muted" id="ticketNotice" aria-live="polite"></p>
          </div>
        </div>
      </section>

    </main>
  </div>

  <script src="{{ asset('js/admin/script.js') }}"></script>
</body>
</html>
