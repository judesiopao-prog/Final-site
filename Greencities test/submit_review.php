<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $review = mysqli_real_escape_string($conn, $_POST['review']);

    // NEW: location field (optional)
    $location = isset($_POST['location']) 
        ? mysqli_real_escape_string($conn, $_POST['location']) 
        : "";

    $imageName = "";

    if (!empty($_FILES['image']['name'])) {

        $targetDir = "uploads/";
        $imageName = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $imageName;

        move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile);
    }

    // UPDATED SQL (includes location)
    $sql = "INSERT INTO reviews (name, review, location, image)
            VALUES ('$name', '$review', '$location', '$imageName')";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php?success=1");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>