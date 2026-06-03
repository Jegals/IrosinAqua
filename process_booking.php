<?php
// 1. Connect to the database
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 2. Collect and Clean the data
    $guest_name    = mysqli_real_escape_string($conn, $_POST['guest_name']);
    $guest_phone   = mysqli_real_escape_string($conn, $_POST['guest_phone']);
    $guest_email   = mysqli_real_escape_string($conn, $_POST['guest_email']);
    $stay_type     = mysqli_real_escape_string($conn, $_POST['stay_type']);
    $facility_id   = mysqli_real_escape_string($conn, $_POST['facility_id']);
    $facility_id = $_POST['facility_id'];
        if($facility_id == "0") {
            $facility_id = 0;
        }
    $check_in      = $_POST['check_in_date'];
    $check_out     = !empty($_POST['check_out_date']) ? $_POST['check_out_date'] : NULL;
    $adults        = (int)$_POST['adults_count'];
    $children      = (int)$_POST['children_count'];
    $seniors       = (int)$_POST['seniors_count'];
    $total_price   = $_POST['total_price'];

    // 3. Generate a Unique Reference Code (e.g., AQ-829A)
    $ref_code = "AQ-" . strtoupper(substr(md5(time()), 0, 5));

    // 4. Prepare the SQL Query
    // Note: We use NULL for check_out_date if it's not an overnight stay
    $sql = "INSERT INTO bookings (reference_code, guest_name, guest_phone, guest_email, stay_type, 
            check_in_date, check_out_date, adults_count, children_count, seniors_count, 
            facility_id, total_price, booking_status) 
            VALUES ('$ref_code', '$guest_name', '$guest_phone', '$guest_email', '$stay_type', 
            '$check_in', " . ($check_out ? "'$check_out'" : "NULL") . ", $adults, $children, $seniors, 
            $facility_id, $total_price, 'Pending')";

    // 5. Execute and Redirect
    if ($conn->query($sql) === TRUE) {
        header("Location: success.php?ref=$ref_code");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>