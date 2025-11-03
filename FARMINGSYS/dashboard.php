<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

// Handle logout
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}

$feedback = "";

// Handle file upload and compression
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['data_file'])) {
    $file = $_FILES['data_file'];

    if ($file['error'] === 0) {
        $tmp_name = $file['tmp_name'];
        $input_file = "input_data.txt";
        move_uploaded_file($tmp_name, $input_file);

        // Execute Python script for compression
        $output = shell_exec("python3 main.py");

        if ($output) {
            $output_json = json_decode($output, true);

            $original_size = $output_json['original_size'];
            $compressed_size = $output_json['compressed_size'];
            $compression_ratio = round($output_json['compression_ratio'], 4);
            $entropy = round($output_json['entropy'], 4);
            $compression_time = round($output_json['compression_time'], 4);
            $decompression_time = round($output_json['decompression_time'], 4);
            $output_file = $output_json['output_file'];

            $feedback = "<div class='alert alert-success'>Compression Successful!</div>";
            $feedback .= "<ul class='list-group mt-3'>";
            $feedback .= "<li class='list-group-item'>Original File Size: {$original_size} bytes</li>";
            $feedback .= "<li class='list-group-item'>Compressed File Size: {$compressed_size} bytes</li>";
            $feedback .= "<li class='list-group-item'>Compression Ratio: {$compression_ratio}</li>";
            $feedback .= "<li class='list-group-item'>Entropy: {$entropy} bits/symbol</li>";
            $feedback .= "<li class='list-group-item'>Compression Time: {$compression_time} seconds</li>";
            $feedback .= "<li class='list-group-item'>Decompression Time: {$decompression_time} seconds</li>";
            $feedback .= "</ul>";
            $feedback .= "<a href='{$output_file}' class='btn btn-success mt-3'>Download Compressed File</a>";
        } else {
            $feedback = "<div class='alert alert-danger'>Compression failed. Please try again.</div>";
        }
    } else {
        $feedback = "<div class='alert alert-danger'>File upload failed. Ensure it's a valid file.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compression Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="text-center">Welcome, <?php echo htmlspecialchars($username); ?>!</h2>

    <!-- File Upload Form -->
    <form method="POST" action="" enctype="multipart/form-data" class="mt-3">
        <label class="form-label">Upload Data File (CSV or JSON):</label>
        <input type="file" name="data_file" class="form-control" required>
        <button type="submit" class="btn btn-primary mt-3 w-100">Compress</button>
    </form>

    <!-- Feedback Message -->
    <?php echo $feedback; ?>

    <!-- Logout Button -->
    <form method="POST" action="" class="mt-4">
        <button type="submit" name="logout" class="btn btn-danger w-100">Logout</button>
    </form>
</div>

</body>
</html>
