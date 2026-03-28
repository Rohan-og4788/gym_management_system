<?php
include 'db.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

$message = "";
$messageType = ""; // success | error

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $member_id = trim($_POST['member_id'] ?? '');
    $amount    = trim($_POST['amount'] ?? '');

    // Basic validation
    if ($member_id === '' || $amount === '') {
        $message = "Member ID and Amount are required.";
        $messageType = "error";
    } elseif (!ctype_digit($member_id) || (int)$member_id <= 0) { // numeric ID check[web:54]
        $message = "Please enter a valid Member ID.";
        $messageType = "error";
    } elseif (!is_numeric($amount) || (float)$amount <= 0) {
        $message = "Amount must be a positive number.";
        $messageType = "error";
    } else {
        // Prepared statement for security[web:30][web:57]
        $sql = "INSERT INTO fees (member_id, amount, payment_date)
                VALUES (?, ?, CURDATE())";

        if ($stmt = $conn->prepare($sql)) {
            $member_id_int = (int)$member_id;
            $amount_float  = (float)$amount;

            $stmt->bind_param("id", $member_id_int, $amount_float);

            if ($stmt->execute()) {
                $message = "Fee added successfully!";
                $messageType = "success";
            } else {
                $message = "Something went wrong while saving the fee.";
                $messageType = "error";
            }

            $stmt->close();
        } else {
            $message = "Failed to prepare the database query.";
            $messageType = "error";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Fee Payment Status</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: radial-gradient(circle at top, #020617, #020617 45%, #111827);
            color: #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 16px;
        }

        .overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            z-index: 50;
        }

        .modal {
            width: min(360px, 92vw);
            background: radial-gradient(circle at top left, rgba(56, 189, 248, 0.16), #020617);
            border-radius: 18px;
            padding: 22px 20px 20px;
            box-shadow:
                0 20px 60px rgba(0, 0, 0, 0.65),
                0 0 0 1px rgba(148, 163, 184, 0.4);
            text-align: center;
            position: relative;
            color: #f9fafb;
            animation: popup-scale 0.35s ease-out;
        }

        .modal.error {
            background: radial-gradient(circle at top left, rgba(248, 113, 113, 0.22), #020617);
        }

        @keyframes popup-scale {
            0% {
                transform: translateY(12px) scale(0.9);
                opacity: 0;
            }
            60% {
                transform: translateY(-4px) scale(1.03);
                opacity: 1;
            }
            100% {
                transform: translateY(0) scale(1);
            }
        }

        .status-icon {
            width: 70px;
            height: 70px;
            border-radius: 999px;
            margin: 0 auto 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .status-icon.success {
            background: radial-gradient(circle, #22c55e, #16a34a);
            box-shadow:
                0 0 0 3px rgba(34, 197, 94, 0.45),
                0 18px 40px rgba(34, 197, 94, 0.6);
        }

        .status-icon.error {
            background: radial-gradient(circle, #ef4444, #b91c1c);
            box-shadow:
                0 0 0 3px rgba(248, 113, 113, 0.5),
                0 18px 40px rgba(248, 113, 113, 0.7);
        }

        .status-icon::before {
            content: "";
            position: absolute;
            inset: -10px;
            border-radius: inherit;
            border: 1px dashed rgba(248, 250, 252, 0.28);
            opacity: 0.7;
        }

        .checkmark,
        .cross {
            width: 32px;
            height: 32px;
            stroke-width: 3;
            stroke-linecap: round;
            stroke-linejoin: round;
            fill: none;
            stroke: #f9fafb;
        }

        .checkmark path,
        .cross line {
            stroke-dasharray: 48;
            stroke-dashoffset: 48;
            animation: draw 0.55s ease forwards 0.1s;
        }

        @keyframes draw {
            to {
                stroke-dashoffset: 0;
            }
        }

        .modal-title {
            font-size: 1.15rem;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .modal-text {
            font-size: 0.9rem;
            color: #d1d5db;
            margin-bottom: 14px;
        }

        .modal-button {
            border: none;
            border-radius: 999px;
            padding: 9px 18px;
            font-size: 0.9rem;
            font-weight: 500;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            cursor: pointer;
            color: #020617;
            background: #f9fafb;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.45);
            transition: transform 0.12s ease, box-shadow 0.12s ease, filter 0.12s ease;
        }

        .modal-button:hover {
            filter: brightness(1.03);
            transform: translateY(-1px);
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.55);
        }

        .modal-button:active {
            transform: translateY(1px) scale(0.99);
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.55);
        }

        .modal-close {
            position: absolute;
            top: 8px;
            right: 10px;
            border: none;
            background: transparent;
            color: #9ca3af;
            font-size: 1.1rem;
            cursor: pointer;
        }
        .modal-close:hover {
            color: #e5e7eb;
        }
    </style>
</head>
<body>

<?php if ($message !== ""): ?>
    <div class="overlay" id="popupOverlay">
        <div class="modal <?php echo htmlspecialchars($messageType); ?>">
            <button class="modal-close" onclick="redirectBack()">✕</button>

            <div class="status-icon <?php echo htmlspecialchars($messageType); ?>">
                <?php if ($messageType === 'success'): ?>
                    <svg class="checkmark" viewBox="0 0 24 24">
                        <path d="M5 13l4 4L19 7" />
                    </svg>
                <?php else: ?>
                    <svg class="cross" viewBox="0 0 24 24">
                        <line x1="6" y1="6" x2="18" y2="18" />
                        <line x1="18" y1="6" x2="6" y2="18" />
                    </svg>
                <?php endif; ?>
            </div>

            <h2 class="modal-title">
                <?php echo ($messageType === 'success') ? "Payment Recorded" : "Payment Failed"; ?>
            </h2>
            <p class="modal-text">
                <?php echo htmlspecialchars($message); ?>
            </p>

            <button class="modal-button" onclick="redirectBack()">
                <?php echo ($messageType === 'success') ? "Registration successful!" : "Try again"; ?>
            </button>
        </div>
    </div>
<?php endif; ?>

<script>
    function redirectBack() {
        // After payment status, go back to the fees form page
        window.location.href = "fees.html";
    }
</script>

</body>
</html>