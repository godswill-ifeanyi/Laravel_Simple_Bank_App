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
      <!-- SUPPORT -->
      <section class="route" id="route-support">
        <div class="grid two">
          <div class="card">
            <div class="card-title">Edit Transaction</div>
            <form method="POST" action={{ route('admin.update.transaction', $transaction->id) }} class="form">
                @csrf
                @method('PUT')

              <label>User
                <select name="user_id">
                    <option value="">--select--</option>
                    @forelse ($users as $user)
                    <option {{ $transaction->user_id == $user->id ? "selected" : "" }} value="{{$user->id}}">{{$user->firstname.' '.$user->lastname}}</option>
                    @empty
                    <option value="" disabled>No available user</option>
                    @endforelse
                </select>
              </label>
              <label>Amount $
                <input required type="number" name="amount" value="{{ $transaction->amount }}"/>
              </label>
              <label>Method
                <select name="method">
                  <option value="">--select--</option>
                  <option {{ $transaction->method == "credit" ? "selected" : "" }}  value="credit">credit</option>
                  <option {{ $transaction->method == "debit" ? "selected" : "" }} value="debit">debit</option>
                </select>
              </label>
              <label>Subject
                <input type="text" name="subject" value="{{$transaction->subject}}"/>
              </label>
              <label>Message
                    <textarea name="message">{{$transaction->message}}</textarea>
              </label>
              <button class="btn primary" type="submit">Update</button>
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
