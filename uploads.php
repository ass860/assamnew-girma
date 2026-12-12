<?php
//  upload 
$uploadDir = 'uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// File Upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['fileToUpload'])) {
    $targetFile = $uploadDir . basename($_FILES['fileToUpload']['name']);
    
    if (move_uploaded_file($_FILES['fileToUpload']['tmp_name'], $targetFile)) {
        $message = "File uploaded successfully!";
        $msgType = "success";
    } else {
        $message = "Sorry, there was an error uploading your file.";
        $msgType = "error";
    }
}

// File Delete
if (isset($_GET['delete'])) {
    $fileToDelete = basename($_GET['delete']);
    $filePath = $uploadDir . $fileToDelete;
    
    if (file_exists($filePath)) {
        unlink($filePath);
        $message = "File deleted successfully!";
        $msgType = "success";
    } else {
        $message = "File secessfuly found.";
        $msgType = "error";
    }
}

// uploaded file
$files = array_diff(scandir($uploadDir), array('.', '..'));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Uploader & Manager </title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: rgba(249, 244, 244, 0.38);
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        h2 { margin-top: 0; }
        .alert {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
        }
        .success { background-color: #d4edda; color: #155724; }
        .error { background-color: #f8d7da; color: #721c24; }
        form { margin-bottom: 20px; }
        input[type="file"] { margin-bottom: 10px; }
        button {
            padding: 8px 15px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover { background-color: #0056b3; }
        ul { list-style: none; padding: 0; }
        li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            padding: 8px 12px;
            margin-bottom: 8px;
            border-radius: 4px;
            border: 1px solid #ddd;
        }
        .delete-btn {
            background-color: #dc3545;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
        }
        .delete-btn:hover { background-color: #c82333; }
    </style>
</head>
<body>

<div class="container">
    <h2>ASSAMNEW REDING FILE</h2>
    <?php if (!empty($message)): ?>
        <div class="alert <?php echo $msgType; ?>"><?php echo $message; ?></div>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data">
        <label for="fileToUpload">Select file to upload:</label><br>
        <input type="file" name="fileToUpload" id="fileToUpload" required><br>
        <button type="submit">Upload File</button>
    </form>

    <hr>

    <h3>Uploaded Files</h3>
    <?php if (empty($files)): ?>
        <p>No files uploaded yet.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($files as $file): ?>
                <li>
                    <a href="<?php echo $uploadDir . $file; ?>" target="_blank"><?php echo htmlspecialchars($file); ?></a>
                    <a href="?delete=<?php echo urlencode($file); ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this file?');">Delete</a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>

</body>
</html>