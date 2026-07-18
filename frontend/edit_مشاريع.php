**edit_مشاريع.php**

<?php
// Session validation
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get project ID from URL
$id = $_GET['id'];

// Fetch existing record details via GET
$url = '../backend/مشاريع.php?id=' . $id;
$response = file_get_contents($url);
$data = json_decode($response, true);

// Check if data exists
if ($data) {
    $title = $data['title'];
    $description = $data['description'];
    $status = $data['status'];
} else {
    header('Location: list_مشاريع.php');
    exit;
}

// Include header and footer
include 'header.php';
?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12 2xl:p-12">
    <div class="bg-white rounded-lg shadow-md p-4">
        <h2 class="text-slate-900 font-bold text-lg mb-4">Edit Project</h2>
        <form id="edit-project-form">
            <div class="mb-4">
                <label for="title" class="text-slate-900 font-bold text-sm">Title:</label>
                <input type="text" id="title" name="title" class="w-full p-2 text-slate-900 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500" value="<?= $title ?>">
            </div>
            <div class="mb-4">
                <label for="description" class="text-slate-900 font-bold text-sm">Description:</label>
                <textarea id="description" name="description" class="w-full p-2 text-slate-900 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500"><?= $description ?></textarea>
            </div>
            <div class="mb-4">
                <label for="status" class="text-slate-900 font-bold text-sm">Status:</label>
                <select id="status" name="status" class="w-full p-2 text-slate-900 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500">
                    <option value="active" <?= $status == 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="inactive" <?= $status == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">Save Changes</button>
        </form>
    </div>
</div>

<script>
    // Fetch existing record details via GET
    fetch('../backend/مشاريع.php?id=<?= $id ?>')
        .then(response => response.json())
        .then(data => {
            document.getElementById('title').value = data.title;
            document.getElementById('description').value = data.description;
            document.getElementById('status').value = data.status;
        })
        .catch(error => console.error(error));

    // Submit form via AJAX PUT request
    document.getElementById('edit-project-form').addEventListener('submit', function(event) {
        event.preventDefault();
        const formData = new FormData(this);
        fetch('../backend/مشاريع.php', {
            method: 'PUT',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = 'list_مشاريع.php';
                } else {
                    console.error(data.error);
                }
            })
            .catch(error => console.error(error));
    });
</script>

<?php
// Include footer
include 'footer.php';
?>


**backend/مشاريع.php**

<?php
// Check if PUT request
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Get project ID from URL
    $id = $_GET['id'];

    // Get project data from form
    $title = $_POST['title'];
    $description = $_POST['description'];
    $status = $_POST['status'];

    // Update project in database
    // Replace with your actual database query
    $query = "UPDATE مشاريع SET title = '$title', description = '$description', status = '$status' WHERE id = '$id'";
    $result = mysqli_query($conn, $query);

    // Check if update was successful
    if ($result) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['error' => 'Failed to update project']);
    }
} else {
    // Fetch existing record details via GET
    $id = $_GET['id'];
    $query = "SELECT * FROM مشاريع WHERE id = '$id'";
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_assoc($result);

    // Output data as JSON
    echo json_encode($data);
}
?>


Note: This code assumes you have a `header.php` and `footer.php` file that includes the HTML header and footer respectively. You should replace the database query in the `backend/مشاريع.php` file with your actual database query.