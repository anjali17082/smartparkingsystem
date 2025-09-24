<?php
include 'includes/header.php';
include 'includes/auth_check.php';
require_once 'config/database.php';

if(!isset($_SESSION['booking_id'])) {
    header("Location: dashboard.php");
    exit();
}

$booking_id = $_SESSION['booking_id'];
unset($_SESSION['booking_id']);

// Get booking details
$stmt = $pdo->prepare("
    SELECT b.*, p.name as slot_name 
    FROM bookings b 
    JOIN parking_slots p ON b.slot_id = p.id 
    WHERE b.id = ?
");
$stmt->execute([$booking_id]);
$booking = $stmt->fetch();

if(!$booking) {
    header("Location: dashboard.php");
    exit();
}
?>

<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-success text-white">
            <h3>Booking Confirmed!</h3>
        </div>
        <div class="card-body">
            <div class="alert alert-success">
                <h4>Thank you for your booking!</h4>
                <p>Your parking slot has been successfully reserved.</p>
            </div>
            
            <h5>Booking Details:</h5>
            <ul class="list-group mb-3">
                <li class="list-group-item"><strong>Booking ID:</strong> <?php echo str_pad($booking['id'], 6, '0', STR_PAD_LEFT); ?></li>
                <li class="list-group-item"><strong>Parking Slot:</strong> <?php echo $booking['slot_name']; ?></li>
                <li class="list-group-item"><strong>Duration:</strong> <?php echo $booking['duration']; ?> hour(s)</li>
                <li class="list-group-item"><strong>Vehicle Number:</strong> <?php echo $booking['vehicle_number']; ?></li>
                <li class="list-group-item"><strong>Booking Time:</strong> <?php echo date('F j, Y, g:i a', strtotime($booking['booking_time'])); ?></li>
                <li class="list-group-item"><strong>Total Amount:</strong> $<?php echo number_format($booking['duration'] * 5, 2); ?></li>
            </ul>
            
            <div class="d-grid gap-2">
                <a href="dashboard.php" class="btn btn-primary">Book Another Slot</a>
                <a href="index.php" class="btn btn-secondary">Return to Home</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>