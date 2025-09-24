<?php
include 'includes/header.php';
include 'includes/auth_check.php';
require_once 'config/database.php';

if(!isset($_SESSION['booking'])) {
    header("Location: dashboard.php");
    exit();
}

// Extract booking session
$booking = $_SESSION['booking'];
$slot_id = $booking['slot_id'];
$duration = $booking['duration'];
$vehicle_number = $booking['vehicle_number'];
$total_amount = $duration * 5; // $5 per hour

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $card_number = str_replace(' ', '', $_POST['card_number']);
    $expiry_date = $_POST['expiry_date'];
    $cvv = $_POST['cvv'];
    $card_holder = $_POST['card_holder'];

    // Simple client-side validation can be repeated here for server safety
    if(!preg_match('/^\d{16}$/', $card_number) || !preg_match('/^\d{2}\/\d{2}$/', $expiry_date) || !preg_match('/^\d{3,4}$/', $cvv)) {
        $_SESSION['error'] = "Invalid payment details";
        header("Location: payment.php");
        exit();
    }

    try {
        $pdo->beginTransaction();

        // Check slot availability
        $stmt = $pdo->prepare("SELECT status FROM parking_slots WHERE id = ?");
        $stmt->execute([$slot_id]);
        $slot = $stmt->fetch();

        if(!$slot || $slot['status'] != 'available') {
            $pdo->rollBack();
            $_SESSION['error'] = "Selected slot is no longer available";
            header("Location: dashboard.php");
            exit();
        }

        // Update slot status
        $stmt = $pdo->prepare("UPDATE parking_slots SET status='booked' WHERE id=?");
        $stmt->execute([$slot_id]);

        // Insert booking
        $stmt = $pdo->prepare("INSERT INTO bookings (user_id, slot_id, duration, vehicle_number, status, payment_status) VALUES (?, ?, ?, ?, 'confirmed', 'paid')");
        $stmt->execute([$_SESSION['user_id'], $slot_id, $duration, $vehicle_number]);
        $booking_id = $pdo->lastInsertId();

        $pdo->commit();

        // Clear booking session and redirect to confirmation
        unset($_SESSION['booking']);
        $_SESSION['booking_id'] = $booking_id;
        header("Location: confirm.php");
        exit();

    } catch(Exception $e) {
        $pdo->rollBack();
        $_SESSION['error'] = "Payment processing failed. Please try again.";
        header("Location: payment.php");
        exit();
    }
}
?>

<div class="container mt-4">
    <h2>Payment</h2>
    <?php
    if(isset($_SESSION['error'])) {
        echo '<div class="alert alert-danger">'.$_SESSION['error'].'</div>';
        unset($_SESSION['error']);
    }
    ?>
    <div class="row">
        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-header">Booking Summary</div>
                <div class="card-body">
                    <p><strong>Slot:</strong> <?php
                        $stmt = $pdo->prepare("SELECT name FROM parking_slots WHERE id=?");
                        $stmt->execute([$slot_id]);
                        echo $stmt->fetchColumn();
                    ?></p>
                    <p><strong>Duration:</strong> <?php echo $duration; ?> hour(s)</p>
                    <p><strong>Vehicle:</strong> <?php echo $vehicle_number; ?></p>
                    <p><strong>Total:</strong> $<?php echo number_format($total_amount,2); ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-header">Payment Details</div>
                <div class="card-body">
                    <form method="POST">
                        <input type="text" name="card_number" class="form-control mb-3" placeholder="Card Number (16 digits)" required>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <input type="text" name="expiry_date" class="form-control" placeholder="MM/YY" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <input type="text" name="cvv" class="form-control" placeholder="CVV" required>
                            </div>
                        </div>
                        <input type="text" name="card_holder" class="form-control mb-3" placeholder="Card Holder Name" required>
                        <button type="submit" class="btn btn-primary w-100">Pay $<?php echo number_format($total_amount,2); ?></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
