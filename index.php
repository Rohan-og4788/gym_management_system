<?php
session_start();
include 'db.php';

// Check if user just registered and redirect from registration
if (isset($_GET['registered']) && $_GET['registered'] == 'success') {
    $_SESSION['show_payment'] = true;
}

// Check if payment completed
if (isset($_GET['payment']) && $_GET['payment'] == 'success') {
    unset($_SESSION['show_payment']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Your existing head content -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitManage Pro - Gym Management System</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Your existing styles -->
</head>
<body>
    <!-- Navbar with NEW PAYMENT BUTTON -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="#" class="logo">
                <i class="fas fa-dumbbell"></i> FitManage Pro
            </a>
            <ul class="nav-menu">
                <li><a href="#home" class="nav-link">Home</a></li>
                <li><a href="#features" class="nav-link">Features</a></li>
            </ul>
            <div class="nav-buttons">
                <?php if (isset($_SESSION['show_payment'])): ?>
                    <!-- SHOW PAYMENT BUTTON after registration -->
                    <a href="payment.html" class="btn btn-primary payment-highlight">
                        <i class="fas fa-credit-card"></i> Pay Fees Now
                        <span class="new-badge">New!</span>
                    </a>
                    <a href="register.html" class="btn btn-secondary">
                        <i class="fas fa-user-plus"></i> Registration
                    </a>
                <?php else: ?>
                    <!-- Normal buttons -->
                    <a href="register.html" class="btn btn-secondary">
                        <i class="fas fa-user-plus"></i> Registration
                    </a>
                    <a href="attendance.html" class="btn btn-primary">
                        <i class="fas fa-clock"></i> Attendance
                    </a>
                <?php endif; ?>
            </div>
            <div class="hamburger">
                <span></span><span></span><span></span>
            </div>
        </div>
    </nav>

    <!-- Hero with Conditional CTA -->
    <section id="home" class="hero">
        <div class="hero-content">
            <h1>Revolutionize Your Gym Management</h1>
            <p>Streamline operations, track attendance, manage memberships instantly.</p>
            <div class="hero-buttons">
                <?php if (isset($_SESSION['show_payment'])): ?>
                    <!-- After registration - Show Payment first -->
                    <a href="payment.html" class="btn btn-primary payment-highlight" style="font-size: 1.1rem;">
                        <i class="fas fa-credit-card"></i> Complete Payment
                    </a>
                    <a href="register.html" class="btn btn-secondary" style="font-size: 1.1rem;">
                        <i class="fas fa-user-plus"></i> Add More Members
                    </a>
                    <p style="margin-top: 1rem; opacity: 0.9; font-size: 1rem;">
                        👆 Complete payment to activate membership!
                    </p>
                <?php else: ?>
                    <!-- Normal CTAs -->
                    <a href="register.html" class="btn btn-primary" style="font-size: 1.1rem;">
                        <i class="fas fa-user-plus"></i> New Registration
                    </a>
                    <a href="attendance.html" class="btn btn-secondary" style="font-size: 1.1rem;">
                        <i class="fas fa-clock"></i> Mark Attendance
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Rest of your sections remain the same -->
    <!-- Features, Stats, CTA sections... -->

    <!-- ADD THESE NEW STYLES to your existing CSS -->
    <style>
        /* NEW PAYMENT BUTTON STYLES */
        .payment-highlight {
            position: relative;
            animation: pulse 2s infinite;
        }

        .payment-highlight::after {
            content: '';
            position: absolute;
            top: -2px;
            right: -2px;
            width: 20px;
            height: 20px;
            background: #4ade80;
            border-radius: 50%;
            animation: blink 1.5s infinite;
        }

        .new-badge {
            background: #4ade80;
            color: white;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-left: 8px;
            animation: bounce 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(74, 222, 128, 0.7); }
            50% { box-shadow: 0 0 0 20px rgba(74, 222, 128, 0); }
        }

        @keyframes blink {
            0%, 50% { opacity: 1; }
            51%, 100% { opacity: 0; }
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-5px); }
            60% { transform: translateY(-3px); }
        }

        /* Success banner after payment */
        .success-banner {
            position: fixed;
            top: 100px;
            right: -400px;
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            padding: 20px 30px;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(16, 185, 129, 0.4);
            z-index: 2000;
            transition: all 0.5s ease;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .success-banner.show {
            right: 20px;
        }

        .success-banner i {
            font-size: 1.5rem;
        }
    </style>

    <!-- Success banner if payment completed -->
    <?php if (isset($_GET['payment']) && $_GET['payment'] == 'success'): ?>
    <div class="success-banner show">
        <i class="fas fa-check-circle"></i>
        <div>
            <strong>Payment Successful!</strong><br>
            <small>Member fees updated successfully</small>
        </div>
        <button onclick="this.parentElement.classList.remove('show')" style="margin-left: auto; background: none; border: none; color: white; font-size: 1.2rem; cursor: pointer;">×</button>
    </div>
    <?php endif; ?>

    <!-- Your existing JavaScript -->
    <script>
        // Your existing JS + new payment highlight
        <?php if (isset($_SESSION['show_payment'])): ?>
            // Auto-scroll to highlight payment section
            setTimeout(() => {
                document.querySelector('.payment-highlight').scrollIntoView({ 
                    behavior: 'smooth', 
                    block: 'center' 
                });
            }, 1000);
        <?php endif; ?>
    </script>
</body>
</html>