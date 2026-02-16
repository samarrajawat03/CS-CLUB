<?php
// Includes the security check, session start, and database connection.
include '../includes/admin_header.php'; 

$message = $_SESSION['message'] ?? '';
$message_type = $_SESSION['message_type'] ?? '';
unset($_SESSION['message'], $_SESSION['message_type']);

// Initialize variables for the Add/Edit form
$edit_id = $_GET['edit'] ?? null;
$form_action = 'add_gallery_media';
$page_title_suffix = 'Upload New Media Item';
$media = [
    'title' => '',
    'media_type' => 'Image', // Default type
    'file_path' => '' // Can be file path OR video URL
];

// =============================================
// PHP LOGIC: Fetch media data for editing
// =============================================
if ($edit_id) {
    // Sanitize the ID
    $edit_id = (int)$edit_id;
    $sql = "SELECT * FROM tbl_gallery WHERE media_id = $edit_id";
    $result = $conn->query($sql);

    if ($result && $result->num_rows == 1) {
        $media = $result->fetch_assoc();
        $form_action = 'update_gallery_media';
        $page_title_suffix = 'Edit Media Item (ID: ' . $edit_id . ')';
    } else {
        $message = "Error: Media item not found.";
        $message_type = "error";
        $edit_id = null; // Revert to list view
    }
}

// =============================================
// PHP LOGIC: Fetch all gallery items for list view
// =============================================
$gallery_items = [];
// Order by upload_date, newest first
$sql_list = "SELECT media_id, title, media_type, file_path, upload_date FROM tbl_gallery ORDER BY upload_date DESC";
$result_list = $conn->query($sql_list);

if ($result_list) {
    while ($row = $result_list->fetch_assoc()) {
        $gallery_items[] = $row;
    }
} else {
    $error_message_list = "Database error: " . $conn->error;
}
?>

<div class="gallery-management-page">
    <h1 class="page-title-admin"><i class="fas fa-images"></i> Manage Club Gallery</h1>
    
    <?php if ($message): ?>
        <div class="message-<?php echo htmlspecialchars($message_type); ?>"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <!-- 1. ADD/EDIT GALLERY MEDIA FORM -->
    <div class="content-box">
        <h2><?php echo $page_title_suffix; ?></h2>
        
        <!-- NOTE: enctype="multipart/form-data" is essential for photo uploads -->
        <form method="POST" action="process.php" class="form-vertical" enctype="multipart/form-data">
            <input type="hidden" name="action" value="<?php echo htmlspecialchars($form_action); ?>">
            
            <?php if ($edit_id): ?>
                <input type="hidden" name="media_id" value="<?php echo $edit_id; ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label for="media_type">Media Type (Required)</label>
                <select id="media_type" name="media_type" class="form-control" required 
                        onchange="toggleMediaInput(this.value)">
                    <option value="Image" <?php echo ($media['media_type'] == 'Image') ? 'selected' : ''; ?>>Image (Photo/Poster)</option>
                    <option value="Video" <?php echo ($media['media_type'] == 'Video') ? 'selected' : ''; ?>>Video (YouTube Link)</option>
                </select>
            </div>

            <div class="form-group">
                <label for="title">Title/Caption (Optional)</label>
                <input type="text" id="title" name="title" class="form-control" maxlength="150" value="<?php echo htmlspecialchars($media['title'] ?? ''); ?>">
            </div>
            
            <!-- Dynamic Input based on Media Type -->
            <div class="form-group" id="imageInputGroup" style="<?php echo ($media['media_type'] == 'Image') ? 'display: block;' : 'display: none;'; ?>">
                <label for="file_upload">Upload Image File (Max 2MB, JPG/PNG)</label>
                <input type="file" id="file_upload" name="file_upload" class="form-control file-input">
                <?php if ($edit_id && $media['media_type'] == 'Image' && $media['file_path']): ?>
                    <p class="file-info">Current Image: <a href="<?php echo '../' . htmlspecialchars($media['file_path']); ?>" target="_blank">View Image</a> (Will be replaced if a new file is uploaded)</p>
                    <input type="hidden" name="current_file_path" value="<?php echo htmlspecialchars($media['file_path']); ?>">
                <?php endif; ?>
            </div>

            <div class="form-group" id="videoInputGroup" style="<?php echo ($media['media_type'] == 'Video') ? 'display: block;' : 'display: none;'; ?>">
                <label for="video_link">YouTube Video Link/URL (Required for Video Type)</label>
                <input type="url" id="video_link" name="video_link" class="form-control" placeholder="E.g., https://www.youtube.com/watch?v=..." value="<?php echo ($media['media_type'] == 'Video') ? htmlspecialchars($media['file_path'] ?? '') : ''; ?>">
                <small class="text-secondary">Only the direct YouTube URL is needed.</small>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-admin-primary">
                    <i class="fas fa-cloud-upload-alt"></i> 
                    <?php echo ($edit_id) ? 'Update Media' : 'Upload Media'; ?>
                </button>
                
                <?php if ($edit_id): ?>
                    <a href="manage_gallery.php" class="btn-admin-secondary">Cancel Edit</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- JavaScript to toggle visibility of File/Video fields -->
    <script>
        function toggleMediaInput(type) {
            const imageGroup = document.getElementById('imageInputGroup');
            const videoGroup = document.getElementById('videoInputGroup');
            
            if (type === 'Image') {
                imageGroup.style.display = 'block';
                videoGroup.style.display = 'none';
                // Remove required status from unused field (best handled server-side, but client-side helps UX)
                document.getElementById('video_link').removeAttribute('required');
                document.getElementById('file_upload').setAttribute('required', 'required');
            } else if (type === 'Video') {
                imageGroup.style.display = 'none';
                videoGroup.style.display = 'block';
                document.getElementById('video_link').setAttribute('required', 'required');
                document.getElementById('file_upload').removeAttribute('required');
            }
        }
        // Initialize on page load for edit mode
        document.addEventListener('DOMContentLoaded', () => {
             const initialType = document.getElementById('media_type').value;
             toggleMediaInput(initialType);
        });
    </script>

    <!-- 2. GALLERY LIST -->
    <div class="content-box">
        <h2>Gallery Items (<?php echo count($gallery_items); ?> Total)</h2>
        
        <?php if (isset($error_message_list)): ?>
            <div class="message-error"><?php echo htmlspecialchars($error_message_list); ?></div>
        <?php elseif (count($gallery_items) > 0): ?>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title/Caption</th>
                            <th>Type</th>
                            <th>Preview/Link</th>
                            <th>Upload Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($gallery_items as $item): 
                            $is_image = ($item['media_type'] == 'Image');
                            $link_url = $is_image ? '../' . $item['file_path'] : $item['file_path'];
                            $link_text = $is_image ? '<i class="fas fa-image"></i> View' : '<i class="fab fa-youtube"></i> Link';
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['media_id']); ?></td>
                            <td><?php echo htmlspecialchars($item['title'] ?? 'N/A'); ?></td>
                            <td>
                                <span class="status-<?php echo $is_image ? 'info' : 'warning'; ?> btn-small">
                                    <i class="fas fa-<?php echo $is_image ? 'camera' : 'video'; ?>"></i> 
                                    <?php echo htmlspecialchars($item['media_type']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?php echo htmlspecialchars($link_url); ?>" target="_blank" title="<?php echo htmlspecialchars($item['file_path']); ?>">
                                    <?php echo $link_text; ?>
                                </a>
                            </td>
                            <td><?php echo date('d M Y h:i A', strtotime($item['upload_date'])); ?></td>
                            <td>
                                <!-- Edit Link -->
                                <a href="manage_gallery.php?edit=<?php echo htmlspecialchars($item['media_id']); ?>" class="btn-admin-info btn-small" title="Edit Item">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                
                                <!-- Form for Deletion -->
                                <form method="POST" action="process.php" style="display:inline;" onsubmit="return confirm('Are you sure you want to permanently delete this gallery item (ID: <?php echo htmlspecialchars($item['media_id']); ?>)? This will also delete the uploaded file if it is an image.');">
                                    <input type="hidden" name="action" value="delete_gallery_media">
                                    <input type="hidden" name="media_id" value="<?php echo htmlspecialchars($item['media_id']); ?>">
                                    <input type="hidden" name="file_path" value="<?php echo htmlspecialchars($item['file_path']); ?>">
                                    <input type="hidden" name="media_type" value="<?php echo htmlspecialchars($item['media_type']); ?>">
                                    <button type="submit" class="btn-admin-danger btn-small" title="Delete Item">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p>The gallery is currently empty. Upload a new image or add a video link!</p>
        <?php endif; ?>
    </div>

</div>

<?php
// Close the page content wrapper and the admin wrapper div opened in admin_header.php
?>
            </div> 
        </div> 
    </div>
    <!-- Link to admin JavaScript -->
    <script src="../js/admin.js"></script>
</body>
</html>