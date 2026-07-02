**edit_طلبات-خدمة.php**

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Fetch existing record details
$record = json_decode(file_get_contents('../backend/طلبات-خدمة.php?id=' . $id), true);

// Check if record exists
if (empty($record)) {
    echo 'Record not found';
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Service Request</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
        <h2 class="text-lg font-bold text-emerald-600 mb-4">Edit Service Request</h2>
        <form id="edit-form">
            <div class="mb-4">
                <label for="title" class="block text-sm font-medium text-gray-700">Title</label>
                <input type="text" id="title" name="title" class="block w-full p-2 mt-1 text-sm text-gray-700 border-gray-300 rounded-md" value="<?= $record['title']; ?>">
            </div>
            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                <textarea id="description" name="description" class="block w-full p-2 mt-1 text-sm text-gray-700 border-gray-300 rounded-md"><?= $record['description']; ?></textarea>
            </div>
            <div class="mb-4">
                <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                <select id="status" name="status" class="block w-full p-2 mt-1 text-sm text-gray-700 border-gray-300 rounded-md">
                    <option value="pending" <?= $record['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="in_progress" <?= $record['status'] == 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                    <option value="completed" <?= $record['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                </select>
            </div>
            <button type="submit" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">Update</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#edit-form').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/طلبات-خدمة.php',
                    data: $(this).serialize() + '&id=' + <?= $id; ?>,
                    success: function(response) {
                        if (response.success) {
                            window.location.href = 'list_<?= $mod_slug; ?>.php';
                        } else {
                            alert('Error updating record');
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>


**Note:** Replace `<?= $mod_slug; ?>` with the actual value of the `$mod_slug` variable.

**backend/طلبات-خدمة.php**

<?php
// Update existing record
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $id = $_GET['id'];
    $data = json_decode(file_get_contents('php://input'), true);
    $record = update_record($id, $data);
    echo json_encode(['success' => true]);
} else {
    // Fetch existing record details
    $id = $_GET['id'];
    $record = get_record($id);
    echo json_encode($record);
}

function update_record($id, $data) {
    // Update record logic here
    // Return updated record
}

function get_record($id) {
    // Fetch record logic here
    // Return record details
}
?>


**Note:** Replace the `update_record` and `get_record` functions with your actual database logic.