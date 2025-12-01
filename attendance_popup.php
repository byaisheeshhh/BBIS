<?php
// attendance_popup.php
// Drop-in: requires db_connect.php that defines $conn (MySQLi)

session_start();
header('Content-Type: text/html; charset=utf-8');

require 'db_connect.php'; // <-- must set $conn = new mysqli(...)

if (!isset($_GET['announcement_id']) || !isset($_GET['user_id'])) {
    $error = "Invalid QR code data.";
} else {
    $announcement_id = (int)$_GET['announcement_id'];
    $user_id = (int)$_GET['user_id'];

    // Fetch announcement title for nicer messages
    $title = "Event";
    $aStmt = $conn->prepare("SELECT title FROM announcements WHERE id = ?");
    if ($aStmt) {
        $aStmt->bind_param("i", $announcement_id);
        $aStmt->execute();
        $aStmt->bind_result($titleFetched);
        if ($aStmt->fetch()) $title = $titleFetched;
        $aStmt->close();
    }

    // Check existing attendance
    $exists = false;
    $eStmt = $conn->prepare("SELECT id, attendance_time FROM attendance WHERE announcement_id = ? AND user_id = ?");
    if ($eStmt) {
        $eStmt->bind_param("ii", $announcement_id, $user_id);
        $eStmt->execute();
        $eStmt->store_result();
        if ($eStmt->num_rows > 0) {
            $exists = true;
            $eStmt->bind_result($existing_id, $existing_time);
            $eStmt->fetch();
            $message = "You already marked your attendance.";
            $status = "exists";
            $timeRecorded = $existing_time ?? date('Y-m-d H:i:s');
        }
        $eStmt->close();
    }

    if (!$exists) {
        // Insert attendance
        $now = date('Y-m-d H:i:s');
        $iStmt = $conn->prepare("INSERT INTO attendance (announcement_id, user_id, attendance_time) VALUES (?, ?, ?)");
        if ($iStmt) {
            $iStmt->bind_param("iis", $announcement_id, $user_id, $now);
            if ($iStmt->execute()) {
                $message = "Attendance recorded. Thank you!";
                $status = "recorded";
                $timeRecorded = $now;
            } else {
                $message = "Failed to record attendance. Try again.";
                $status = "error";
                $timeRecorded = null;
            }
            $iStmt->close();
        } else {
            $message = "Server error (prepare failed).";
            $status = "error";
            $timeRecorded = null;
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Attendance Confirmation</title>
<style>
  :root{--bg:#f7fafc;--card:#ffffff;--accent:#16a085;--muted:#6b7280}
  body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial; background:var(--bg); margin:0;display:flex;align-items:center;justify-content:center;height:100vh;padding:16px}
  .card{background:var(--card);border-radius:12px;padding:22px 20px;box-shadow:0 10px 30px rgba(2,6,23,0.08);max-width:420px;width:100%;text-align:center}
  h1{margin:0 0 8px;font-size:20px;color:#0f172a}
  p{margin:0 0 14px;color:var(--muted)}
  .time{font-weight:600;color:#0f172a;margin-bottom:14px}
  .btn{display:inline-block;padding:10px 14px;border-radius:8px;background:var(--accent);color:#fff;text-decoration:none;font-weight:600}
  /* toast fallback */
  .toast{position:fixed;left:50%;transform:translateX(-50%);bottom:28px;background:#111;color:#fff;padding:12px 18px;border-radius:10px;opacity:0;pointer-events:none;transition:all .36s ease}
  .toast.show{opacity:1;transform:translateX(-50%) translateY(0);pointer-events:auto}
  .sr-only{position:absolute;left:-9999px}
</style>
</head>
<body>

<div class="card" role="main" aria-live="polite">
  <h1><?= htmlspecialchars($title ?? 'Event') ?></h1>

  <?php if (!isset($message)): ?>
    <p class="muted">Invalid request.</p>
  <?php else: ?>
    <p><?= htmlspecialchars($message) ?></p>
    <?php if (!empty($timeRecorded)): ?>
      <div class="time">Time: <?= htmlspecialchars($timeRecorded) ?></div>
    <?php endif; ?>
    <a class="btn" id="backBtn" href="user_dashboard.php">Back to Home</a>
  <?php endif; ?>
</div>

<div id="toast" class="toast" role="status" aria-hidden="true"></div>

<script>
(function(){
  const status = <?= json_encode($status ?? 'error') ?>;
  const title = <?= json_encode($title ?? 'Event') ?>;
  const message = <?= json_encode($message ?? 'Invalid') ?>;
  const timeRecorded = <?= json_encode($timeRecorded ?? null) ?>;

  // small sound (base64 short chime)
  const beep = new Audio("data:audio/mp3;base64,//uQxAAAAAAAAAAAAAAAAAAAAAAAWGluZwAAAA8AAAACAAACcQCA..."); 
  // NOTE: For brevity the sound base64 is truncated. If you want sound, replace above with a real short beep file URL.

  // show fallback toast
  function showToast(text, duration = 4000) {
    const t = document.getElementById('toast');
    t.textContent = text;
    t.classList.add('show');
    t.setAttribute('aria-hidden','false');
    // vibrate on mobile if available
    if (navigator.vibrate) navigator.vibrate([50,30,50]);
    // play sound if allowed
    if (beep && typeof beep.play === 'function') {
      // some mobile browsers block autoplay; it will fail silently
      beep.play().catch(()=>{});
    }
    setTimeout(()=>{ t.classList.remove('show'); t.setAttribute('aria-hidden','true'); }, duration);
  }

  // Try Notification API first
  function sendNotification() {
    if (!('Notification' in window)) {
      showToast(message);
      return;
    }

    if (Notification.permission === 'granted') {
      const n = new Notification(title, {
        body: message + (timeRecorded ? (" — " + timeRecorded) : ""),
        icon: '', // optionally put a small icon URL
        tag: 'attendance-confirm'
      });
      // vibrate & toast fallback
      if (navigator.vibrate) navigator.vibrate([60,40,60]);
      showToast(message);
      setTimeout(()=>n.close(), 5000);
    } else if (Notification.permission === 'denied') {
      // permission denied – fallback to toast
      showToast(message);
      if (navigator.vibrate) navigator.vibrate([60,40]);
    } else {
      // ask permission then notify
      Notification.requestPermission().then(perm=>{
        if (perm === 'granted') {
          sendNotification();
        } else {
          showToast(message);
        }
      }).catch(()=> showToast(message));
    }
  }

  // If status recorded or exists, trigger notifications
  if (status === 'recorded' || status === 'exists') {
    // Slight delay to allow page render on slow devices
    setTimeout(sendNotification, 350);
  } else {
    // error: show toast so user sees it
    setTimeout(()=> showToast(message), 250);
  }

  // Optional: auto-redirect back after 6 seconds (comment/uncomment as needed)
  // setTimeout(()=> { window.location.href = 'homepage.php'; }, 6000);

  // Back button quick focus for accessibility
  const backBtn = document.getElementById('backBtn');
  if (backBtn) backBtn.focus();
})();
</script>

</body>
</html>
