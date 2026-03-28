<?php
include 'db.php';

// Fetch members from DB
$result = $conn->query("SELECT id, name FROM members ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Gym Attendance</title>

  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: "Poppins", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
    }

    body {
      background: radial-gradient(circle at top left, #0b1120, #020617 55%, #111827);
      padding: 20px;
      color: #e5e7eb;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .container {
      max-width: 900px;
      width: 100%;
      margin: 0 auto;
      background: rgba(15, 23, 42, 0.96);
      padding: 24px 26px 22px;
      border-radius: 16px;
      box-shadow:
        0 22px 60px rgba(0, 0, 0, 0.65),
        0 0 0 1px rgba(148, 163, 184, 0.25);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
    }

    h1 {
      text-align: left;
      margin-bottom: 6px;
      color: #f9fafb;
      font-size: 1.5rem;
    }

    .subtitle {
      font-size: 0.85rem;
      color: #9ca3af;
      margin-bottom: 18px;
    }

    .badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 4px 10px;
      border-radius: 999px;
      background: rgba(56, 189, 248, 0.16);
      color: #bae6fd;
      font-size: 0.72rem;
      margin-bottom: 10px;
    }

    .badge-dot {
      width: 6px;
      height: 6px;
      border-radius: 999px;
      background: #22c55e;
      box-shadow: 0 0 10px rgba(34, 197, 94, 0.9);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 16px;
      border-radius: 10px;
      overflow: hidden;
    }

    thead {
      background: #020617;
    }

    th, td {
      padding: 10px 10px;
      text-align: left;
      font-size: 0.88rem;
    }

    th {
      color: #e5e7eb;
      border-bottom: 1px solid rgba(55, 65, 81, 0.8);
    }

    tbody tr {
      background: rgba(15, 23, 42, 0.98);
    }

    tbody tr:nth-child(odd) {
      background: rgba(17, 24, 39, 0.96);
    }

    tbody tr:hover {
      background: rgba(30, 64, 175, 0.22);
    }

    .attendance-actions {
      display: inline-flex;
      gap: 6px;
    }

    .btn {
      padding: 6px 11px;
      border-radius: 999px;
      border: 1px solid transparent;
      cursor: pointer;
      font-size: 0.8rem;
      transition: background 0.18s ease, color 0.18s ease, box-shadow 0.18s ease, transform 0.05s ease, border-color 0.18s ease;
    }

    .btn-present {
      background: rgba(34, 197, 94, 0.12);
      color: #bbf7d0;
      border-color: rgba(34, 197, 94, 0.3);
    }

    .btn-absent {
      background: rgba(248, 113, 113, 0.12);
      color: #fecaca;
      border-color: rgba(248, 113, 113, 0.3);
    }

    .btn-present.inactive,
    .btn-absent.inactive {
      background: rgba(31, 41, 55, 0.9);
      color: #9ca3af;
      border-color: rgba(75, 85, 99, 0.8);
    }

    .btn-present.active {
      background: #22c55e;
      color: #022c22;
      box-shadow: 0 0 0 2px rgba(34, 197, 94, 0.4);
    }

    .btn-absent.active {
      background: #ef4444;
      color: #fef2f2;
      box-shadow: 0 0 0 2px rgba(239, 68, 68, 0.4);
    }

    .submit-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 10px;
      margin-top: 8px;
    }

    .summary-text {
      font-size: 0.8rem;
      color: #9ca3af;
    }

    .btn-submit {
      background: linear-gradient(135deg, #4f46e5, #22c55e);
      color: #f9fafb;
      padding: 8px 18px;
      font-size: 0.9rem;
      border-radius: 999px;
      border: none;
      cursor: pointer;
      letter-spacing: 0.04em;
      text-transform: uppercase;
      font-weight: 500;
      box-shadow:
        0 14px 32px rgba(79, 70, 229, 0.75),
        0 0 0 1px rgba(248, 250, 252, 0.08);
      transition: background 0.18s ease, transform 0.12s ease, box-shadow 0.12s ease, filter 0.12s ease;
    }

    .btn-submit:hover {
      filter: brightness(1.05);
      transform: translateY(-1px);
      box-shadow:
        0 18px 40px rgba(79, 70, 229, 0.85),
        0 0 0 1px rgba(248, 250, 252, 0.14);
    }

    .btn-submit:active {
      transform: translateY(1px) scale(0.99);
      box-shadow:
        0 10px 24px rgba(79, 70, 229, 0.7),
        0 0 0 1px rgba(248, 250, 252, 0.16);
    }

    @media (max-width: 640px) {
      body {
        padding: 12px;
      }
      .container {
        padding: 18px 14px 16px;
      }
      th, td {
        font-size: 0.8rem;
        padding: 8px 6px;
      }
      .btn {
        padding: 4px 8px;
        font-size: 0.72rem;
      }
      .submit-row {
        flex-direction: column;
        align-items: flex-start;
      }
      .btn-submit {
        width: 100%;
        text-align: center;
      }
    }
  </style>
</head>
<body>

<div class="container">
  <span class="badge">
    <span class="badge-dot"></span>
    Today’s attendance
  </span>
  <h1>Gym Attendance</h1>
  <p class="subtitle">Mark each registered member as present or absent for today.</p>

  <form id="attendanceForm">
    <table>
      <thead>
        <tr>
          <th>Member ID</th>
          <th>Name</th>
          <th>Mark Attendance</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $result->fetch_assoc()) { ?>
          <tr>
            <td><?php echo htmlspecialchars($row['id']); ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td>
              <div class="attendance-actions">
                <button type="button" class="btn btn-present inactive" data-status="present">Present</button>
                <button type="button" class="btn btn-absent inactive" data-status="absent">Absent</button>
              </div>
            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>

    <div class="submit-row">
      <p class="summary-text" id="summaryText">No members selected yet.</p>
      <button type="submit" class="btn-submit">Submit attendance</button>
    </div>
  </form>
</div>

<script>
  // Toggle buttons
  const buttons = document.querySelectorAll('.attendance-actions .btn');
  const summaryText = document.getElementById('summaryText');

  function updateSummary() {
    const rows = document.querySelectorAll('tbody tr');
    let presentCount = 0;
    let absentCount = 0;

    rows.forEach(row => {
      const actions = row.querySelector('.attendance-actions');
      const status = actions.dataset.value;
      if (status === 'present') presentCount++;
      if (status === 'absent') absentCount++;
    });

    if (presentCount === 0 && absentCount === 0) {
      summaryText.textContent = "No members selected yet.";
    } else {
      summaryText.textContent =
        `Present: ${presentCount} | Absent: ${absentCount}`;
    }
  }

  buttons.forEach(btn => {
    btn.addEventListener('click', () => {
      const parent = btn.closest('.attendance-actions');
      const present = parent.querySelector('.btn-present');
      const absent  = parent.querySelector('.btn-absent');

      present.classList.remove('active');
      absent.classList.remove('active');
      present.classList.add('inactive');
      absent.classList.add('inactive');

      btn.classList.remove('inactive');
      btn.classList.add('active');

      parent.dataset.value = btn.dataset.status;

      updateSummary();
    });
  });

  // Submit attendance (same logic, but cleaner)
  document.getElementById('attendanceForm').addEventListener('submit', function(e){
    e.preventDefault();

    const rows = document.querySelectorAll('tbody tr');
    let formData = "";

    rows.forEach((row, index) => {
      const id = row.children[0].innerText.trim();
      const actions = row.querySelector('.attendance-actions');
      const status = actions.dataset.value;

      if (status) {
        formData += `data[${index}][member_id]=${encodeURIComponent(id)}&data[${index}][status]=${encodeURIComponent(status)}&`;
      }
    });

    if (formData === "") {
      alert("Please mark at least one member before submitting.");
      return;
    }

    fetch("save_attendance.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded"
      },
      body: formData
    })
    .then(res => res.text())
    .then(data => {
      alert(data);
    })
    .catch(err => {
      console.error(err);
      alert("Error saving attendance. Please try again.");
    });
  });
</script>

</body>
</html>