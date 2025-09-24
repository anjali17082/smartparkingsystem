<?php
include 'includes/header.php';
include 'includes/auth_check.php';
require_once 'config/database.php';

// Handle booking form submission
if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['slot_id'])) {
    $slot_id = $_POST['slot_id'];
    $duration = $_POST['duration'];
    $vehicle_number = $_POST['vehicle_number'];
    $user_id = $_SESSION['user_id'];

    try {
        $pdo->beginTransaction();

        // Lock slot row to prevent double booking
        $stmt = $pdo->prepare("SELECT status FROM parking_slots WHERE id=? FOR UPDATE");
        $stmt->execute([$slot_id]);
        $slot = $stmt->fetch();

        if ($slot && $slot['status'] == 'available') {
            // Update slot to booked
            $stmt = $pdo->prepare("UPDATE parking_slots SET status='booked' WHERE id=?");
            $stmt->execute([$slot_id]);

            // Create booking record
            $stmt = $pdo->prepare("INSERT INTO bookings (user_id, slot_id, duration, vehicle_number, status, payment_status) 
                                   VALUES (?, ?, ?, ?, 'confirmed', 'paid')");
            $stmt->execute([$user_id, $slot_id, $duration, $vehicle_number]);

            $pdo->commit();

            $_SESSION['success'] = "Booking successful! Slot #$slot_id is reserved.";
            header("Location: dashboard.php");
            exit();
        } else {
            $pdo->rollBack();
            $_SESSION['error'] = "Sorry, this slot is no longer available.";
            header("Location: dashboard.php");
            exit();
        }
    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['error'] = "Booking failed. Please try again.";
        header("Location: dashboard.php");
        exit();
    }
}

// Fetch all slots
$stmt = $pdo->query("SELECT * FROM parking_slots ORDER BY id ASC");
$slots = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-5">
    <h2 class="text-center">Welcome, <?php echo $_SESSION['username']; ?>!</h2>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <h4 class="mt-4">Available Parking Slots</h4>
    <div class="row">
        <?php foreach ($slots as $slot): ?>
            <div class="col-md-3 mb-3">
                <div class="card <?php echo $slot['status']=='available' ? 'border-success' : 'border-danger'; ?>">
                    <div class="card-body text-center">
                        <h5>Slot <?php echo htmlspecialchars($slot['name']); ?></h5>
                        <p>Status: 
                            <span class="badge bg-<?php echo $slot['status']=='available' ? 'success' : 'danger'; ?>">
                                <?php echo ucfirst($slot['status']); ?>
                            </span>
                        </p>

                        <?php if ($slot['status']=='available'): ?>
                            <form method="POST">
                                <input type="hidden" name="slot_id" value="<?php echo $slot['id']; ?>">
                                <div class="mb-2">
                                    <input type="text" name="vehicle_number" class="form-control" placeholder="Vehicle Number" required>
                                </div>
                                <div class="mb-2">
                                    <input type="number" name="duration" class="form-control" placeholder="Duration (hrs)" min="1" required>
                                </div>
                                <button type="submit" class="btn btn-primary btn-sm w-100">Book Now</button>
                            </form>
                        <?php else: ?>
                            <button class="btn btn-secondary btn-sm w-100" disabled>Not Available</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
