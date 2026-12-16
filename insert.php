
<?php
include 'db.php';

if (isset($_POST['customer_name'])) {

    $name = trim($_POST['customer_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $hall = $_POST['hall_name'];
    $date = $_POST['event_date'];
    $start = $_POST['start_time'];
    $end = $_POST['end_time'];
    $guests = (int)$_POST['guests'];
    $event = $_POST['event_type'];

    if (
        strlen($name) < 3 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !preg_match('/^[0-9+\-\s]{7,20}$/', $phone) ||
        $guests < 1 ||
        $start >= $end ||
        $date < date('Y-m-d')
    ) {
        die("Invalid reservation details");
    }

    $check = $conn->prepare(
        "SELECT id FROM reservations
         WHERE hall_name=? AND event_date=?
         AND start_time < ? AND end_time > ?"
    );

    $check->bind_param("ssss", $hall, $date, $end, $start);
    $check->execute();

    if ($check->get_result()->num_rows > 0) {
        die("Hall already booked for this time");
    }

    $stmt = $conn->prepare(
        "INSERT INTO reservations
        (customer_name,email,phone,hall_name,event_date,
        start_time,end_time,guests,event_type)
        VALUES(?,?,?,?,?,?,?,?,?)"
    );

    $stmt->bind_param(
        "sssssssis",
        $name, $email, $phone, $hall, $date,
        $start, $end, $guests, $event
    );

    if ($stmt->execute()) {
        echo "<script>alert('Reservation Added Successfully');
        window.location='index.html';</script>";
    } else {
        echo "Error adding reservation";
    }

    exit;
}

// VIEW RESERVATIONS

if (isset($_GET['view'])) {

    $result = $conn->query("SELECT * FROM reservations");

    echo "<h2>All Reservations</h2>";
    echo "<table border='1' width='100%' cellpadding='8'>";
    echo "<tr>
    <th>ID</th><th>Name</th><th>Hall</th>
    <th>Date</th><th>Guests</th><th>Actions</th>
    </tr>";

    while ($row = $result->fetch_assoc()) {

        echo "<tr>";

        echo "<td>" . htmlspecialchars($row['id']) . "</td>";
        echo "<td>" . htmlspecialchars($row['customer_name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['hall_name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['event_date']) . "</td>";
        echo "<td>" . htmlspecialchars($row['guests']) . "</td>";

        echo "<td>
        <a href='insert.php?edit=" . $row['id'] . "'>Edit</a> |
        <a href='insert.php?delete=" . $row['id'] . "'
        onclick=\"return confirm('Delete reservation?')\">Delete</a>
        </td>";

        echo "</tr>";
    }

    echo "</table>";
    exit;
}

// DELETE RESERVATION

if (isset($_GET['delete'])) {

    $id = (int)$_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM reservations WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: index.html");
    exit;
}

// EDIT RESERVATION

if (isset($_GET['edit'])) {

    $id = (int)$_GET['edit'];

    $stmt = $conn->prepare("SELECT * FROM reservations WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $row = $stmt->get_result()->fetch_assoc();

    if (!$row) die("Reservation not found");

    if (isset($_POST['update'])) {

        $name = trim($_POST['customer_name']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);
        $hall = $_POST['hall_name'];
        $date = $_POST['event_date'];
        $start = $_POST['start_time'];
        $end = $_POST['end_time'];
        $guests = (int)$_POST['guests'];
        $event = $_POST['event_type'];

        if (
            strlen($name) < 3 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            $guests < 1 ||
            $start >= $end ||
            $date < date('Y-m-d')
        ) {
            die("Invalid reservation details");
        }

        $check = $conn->prepare(
            "SELECT id FROM reservations
            WHERE hall_name=? AND event_date=?
            AND start_time < ? AND end_time > ? AND id != ?"
        );

        $check->bind_param("ssssi", $hall, $date, $end, $start, $id);
        $check->execute();

        if ($check->get_result()->num_rows > 0) {
            die("Hall already booked");
        }

        $update = $conn->prepare(
            "UPDATE reservations SET
            customer_name=?, email=?, phone=?, hall_name=?,
            event_date=?, start_time=?, end_time=?, guests=?,
            event_type=? WHERE id=?"
        );

        $update->bind_param(
            "sssssssisi",
            $name, $email, $phone, $hall, $date,
            $start, $end, $guests, $event, $id
        );

        $update->execute();

        header("Location: index.html");
        exit;
    }

    ?>

    <h2>Edit Reservation</h2>

    <form method="POST">

    <input name="customer_name" value="<?= htmlspecialchars($row['customer_name']) ?>" required>
    <input type="email" name="email" value="<?= htmlspecialchars($row['email']) ?>" required>
    <input name="phone" value="<?= htmlspecialchars($row['phone']) ?>" required>

    <select name="hall_name">
        <?php foreach(['Royal Hall','Grand Palace','Diamond Hall'] as $h) { ?>
        <option <?= $row['hall_name']==$h?'selected':'' ?>><?= $h ?></option>
        <?php } ?>
    </select>

    <input type="date" name="event_date" value="<?= $row['event_date'] ?>" required>
    <input type="time" name="start_time" value="<?= $row['start_time'] ?>" required>
    <input type="time" name="end_time" value="<?= $row['end_time'] ?>" required>
    <input type="number" name="guests" value="<?= $row['guests'] ?>" min="1" required>

    <select name="event_type">
        <?php foreach(['Wedding','Reception','Engagement','Birthday'] as $e) { ?>
        <option <?= $row['event_type']==$e?'selected':'' ?>><?= $e ?></option>
        <?php } ?>
    </select>

    <button name="update">Update Reservation</button>

    </form>

    <?php
    exit;
}
?>
