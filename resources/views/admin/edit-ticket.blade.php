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
            <div class="card-title">Edit Ticket</div>
            <form method="POST" action={{ route('admin.update.ticket', $ticket->id) }} class="form">
                @csrf
                @method('PUT')

              <label>Subject
                <h2>{{$ticket->subject}}</h2>
              </label>
              <label>Subject
                <p>{{$ticket->message}}</p>
              </label>
              <label>Image
                @if($ticket->image)
                    <img src="{{ asset($ticket->image) }}" alt="Ticket Image" width="200">
                @else
                    <p>No image</p>
                @endif
              </label>
              <label>Status
                <select name="status">
                  <option value="">--select--</option>
                  <option {{ $ticket->status == "open" ? "selected" : "" }}  value="open">open</option>
                  <option {{ $ticket->status == "in_progress" ? "selected" : "" }} value="in_progress">in_progress</option>
                  <option {{ $ticket->status == "closed" ? "selected" : "" }}  value="closed">closed</option>
                </select>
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
