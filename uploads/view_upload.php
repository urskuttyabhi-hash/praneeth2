<?php
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$upload_handler = new UploadHandler();
$uploads = $upload_handler->scanFiles($_SESSION['user_id']);

$file_id = isset($_GET['file']) ? $_GET['file'] : null;
$current_file = null;

if ($file_id) {
    $current_file = $upload_handler->getFileInfo($file_id);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Uploads - Stop Online Harassment</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .uploads-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        
        .upload-card {
            background: white;
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        
        .upload-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .upload-preview {
            width: 100%;
            height: 150px;
            background: #f4f4f4;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px;
            overflow: hidden;
        }
        
        .upload-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .upload-preview .file-icon {
            font-size: 48px;
        }
        
        .upload-info {
            margin-top: 10px;
        }
        
        .upload-info p {
            margin: 5px 0;
            font-size: 12px;
            color: #666;
        }
        
        .upload-actions {
            margin-top: 10px;
            display: flex;
            gap: 10px;
        }
        
        .btn-small {
            padding: 5px 10px;
            font-size: 12px;
            text-decoration: none;
            border-radius: 3px;
            display: inline-block;
        }
        
        .btn-view {
            background: #3498db;
            color: white;
        }
        
        .btn-delete {
            background: #e74c3c;
            color: white;
        }
        
        .btn-download {
            background: #27ae60;
            color: white;
        }
        
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
        }
        
        .modal-content {
            position: relative;
            margin: 5% auto;
            padding: 20px;
            width: 80%;
            max-width: 800px;
            background: white;
            border-radius: 10px;
        }
        
        .close {
            position: absolute;
            right: 20px;
            top: 10px;
            font-size: 28px;
            cursor: pointer;
        }
        
        .preview-image {
            width: 100%;
            max-height: 500px;
            object-fit: contain;
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <div class="logo">
                <h1>Stop Harassment</h1>
            </div>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="harassment.php">Report</a></li>
                <li><a href="view_upload.php">My Uploads</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>
    
    <main>
        <h2>My Uploaded Files</h2>
        
        <?php if (empty($uploads)): ?>
            <div class="info" style="text-align: center; padding: 40px; background: #f4f4f4; border-radius: 10px;">
                <p>No files uploaded yet.</p>
                <a href="harassment.php" class="btn">Upload Your First File</a>
            </div>
        <?php else: ?>
            <div class="uploads-container">
                <?php foreach ($uploads as $upload): ?>
                    <?php if (!in_array($upload['name'], ['upload_log.txt', 'deletion_log.txt'])): ?>
                        <div class="upload-card">
                            <div class="upload-preview">
                                <?php
                                $extension = strtolower($upload['extension']);
                                if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif'])):
                                ?>
                                    <img src="<?php echo htmlspecialchars($upload['path']); ?>" alt="Preview">
                                <?php else: ?>
                                    <div class="file-icon">
                                        📄
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="upload-info">
                                <strong><?php echo htmlspecialchars($upload['name']); ?></strong>
                                <p>Size: <?php echo round($upload['size'] / 1024, 2); ?> KB</p>
                                <p>Uploaded: <?php echo $upload['modified']; ?></p>
                            </div>
                            <div class="upload-actions">
                                <a href="<?php echo htmlspecialchars($upload['path']); ?>" target="_blank" class="btn-small btn-view">View</a>
                                <a href="download_file.php?file=<?php echo urlencode($upload['name']); ?>" class="btn-small btn-download">Download</a>
                                <button onclick="deleteFile('<?php echo htmlspecialchars($upload['name']); ?>')" class="btn-small btn-delete">Delete</button>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
    
    <!-- Modal for viewing images -->
    <div id="imageModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <img id="modalImage" class="preview-image" src="">
        </div>
    </div>
    
    <script>
        function deleteFile(filename) {
            if (confirm('Are you sure you want to delete this file? This action cannot be undone.')) {
                fetch('delete_upload.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'filename=' + encodeURIComponent(filename)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Error deleting file: ' + data.error);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while deleting the file.');
                });
            }
        }
        
        // Modal functionality
        var modal = document.getElementById('imageModal');
        var modalImg = document.getElementById('modalImage');
        var closeBtn = document.getElementsByClassName('close')[0];
        
        document.querySelectorAll('.upload-card img').forEach(img => {
            img.addEventListener('click', function() {
                modal.style.display = 'block';
                modalImg.src = this.src;
            });
        });
        
        closeBtn.onclick = function() {
            modal.style.display = 'none';
        }
        
        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>