**edit_مواقع-بناء.php**

<?php
// Session validation
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Fetch existing record details via GET
$url = '../backend/مواقع-بناء.php?id=' . $id;
$existingRecord = json_decode(file_get_contents($url), true);

// Check if record exists
if (empty($existingRecord)) {
    echo 'Record not found!';
    exit;
}

// Set page title and content
$pageTitle = 'Edit مواقع بناء';
$pageContent = require_once 'template.php';

// Include template
require_once 'template.php';
?>

<script>
    // Fetch existing record details via GET
    fetch('../backend/مواقع-بناء.php?id=<?php echo $id; ?>')
        .then(response => response.json())
        .then(data => {
            // Populate form fields
            document.getElementById('name').value = data.name;
            document.getElementById('description').value = data.description;
        })
        .catch(error => console.error('Error:', error));
</script>

<form id="edit-form" class="max-w-md mx-auto p-8 bg-white rounded-lg shadow-lg">
    <h2 class="text-2xl font-bold text-slate-900 mb-4">Edit مواقع بناء</h2>
    <div class="mb-4">
        <label for="name" class="block text-sm font-medium text-slate-900">Name:</label>
        <input type="text" id="name" name="name" class="block w-full p-2 mt-1 text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
    </div>
    <div class="mb-4">
        <label for="description" class="block text-sm font-medium text-slate-900">Description:</label>
        <textarea id="description" name="description" class="block w-full p-2 mt-1 text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-indigo-500 focus:border-indigo-500"></textarea>
    </div>
    <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-500 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Save Changes</button>
</form>

<script>
    // Submit form via AJAX PUT request
    document.getElementById('edit-form').addEventListener('submit', function(event) {
        event.preventDefault();
        const formData = new FormData(this);
        fetch('../backend/مواقع-بناء.php', {
            method: 'PUT',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = 'list_مواقع-بناء.php';
                } else {
                    console.error('Error:', data.error);
                }
            })
            .catch(error => console.error('Error:', error));
    });
</script>


**template.php**

<?php
// Include header and footer
require_once 'header.php';
require_once 'footer.php';
?>

<?php echo $pageTitle; ?>
<?php echo $pageContent; ?>


**header.php**

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
</head>
<body>
    <div class="container mx-auto p-4">
        <?php echo $pageContent; ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"></script>
</body>
</html>


**footer.php**

</div>
</body>
</html>