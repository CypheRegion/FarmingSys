<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}

$feedback = "";
$chartData = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['data_file'])) {
    $file = $_FILES['data_file'];

    if ($file['error'] === 0) {
        move_uploaded_file($file['tmp_name'], "input_data.txt");

        $output = shell_exec("python3 main.py compress");

        if ($output) {
            $data = json_decode($output, true);
            $feedback = "<div class='alert alert-success'>Compression successful!</div>";
            $feedback .= "<ul class='list-group mt-3'>";
            $feedback .= "<li class='list-group-item'>Original Size: {$data['original_size']} bytes</li>";
            $feedback .= "<li class='list-group-item'>Compressed Size: {$data['compressed_size']} bytes</li>";
            $feedback .= "<li class='list-group-item'>Compression Ratio: {$data['compression_ratio']}</li>";
            $feedback .= "<li class='list-group-item'>Entropy: {$data['entropy']}</li>";
            $feedback .= "<li class='list-group-item'>Compression Time: {$data['compression_time']}s</li>";
            $feedback .= "</ul>";
            $feedback .= "<a href='{$data['output_file']}' class='btn btn-success mt-3'>Download Compressed File</a>";

            $chartData = json_encode([
                "original" => $data['original_size'],
                "compressed" => $data['compressed_size'],
                "ratio" => $data['compression_ratio']
            ]);
        } else {
            $feedback = "<div class='alert alert-danger'>Compression failed.</div>";
        }
    } else {
        $feedback = "<div class='alert alert-danger'>File upload failed.</div>";
    }
}

// Decompression
if (isset($_POST['decompress'])) {
    $decomp = shell_exec("python3 main.py decompress");
    $feedback = "<div class='alert alert-info'>Decompressed successfully. Check the output file: <strong>decompressed_output.txt</strong></div>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Compression Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5 p-4 bg-white shadow rounded" style="max-width: 700px;">
    <h3 class="text-center mb-4">Welcome, <?php echo htmlspecialchars($username); ?></h3>

    <form method="POST" enctype="multipart/form-data">
        <label class="form-label">Upload Financial Data (CSV or JSON):</label>
        <input type="file" name="data_file" class="form-control" required>
        <button type="submit" class="btn btn-primary w-100 mt-3">Compress File</button>
    </form>

    <!-- Decompression -->
    <form method="POST" class="mt-3">
        <button type="submit" name="decompress" class="btn btn-warning w-100">Decompress File</button>
    </form>

    <!-- Feedback -->
    <div class="mt-4"><?php echo $feedback; ?></div>

    <!-- Chart -->
    <canvas id="compressionChart" class="mt-5" style="display: <?php echo $chartData ? 'block' : 'none'; ?>;"></canvas>

    <!-- Logout -->
    <form method="POST" class="mt-4">
        <button type="submit" name="logout" class="btn btn-danger w-100">Logout</button>
    </form>
</div>

<?php if ($chartData): ?>
<script>
const data = <?php echo $chartData; ?>;
const ctx = document.getElementById('compressionChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Original Size', 'Compressed Size'],
        datasets: [{
            label: 'Size in bytes',
            data: [data.original, data.compressed],
            backgroundColor: ['#0d6efd', '#198754']
        }]
    },
    options: {
        responsive: true,
        plugins: {
            title: { display: true, text: 'Compression Chart' }
        }
    }
});
</script>
<?php endif; ?>
</body>
</html>
