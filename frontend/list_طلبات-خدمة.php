**list_طلبات-خدمة.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طلبات_خدمة</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .emerald-600 {
            color: #008E77;
        }
        .teal-500 {
            color: #0097A7;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4">
        <header class="bg-white shadow-md p-4 mb-4">
            <nav class="flex justify-between items-center">
                <a href="index.php" class="text-lg font-bold">Dashboard</a>
                <div class="flex items-center">
                    <p class="mr-2">Hello, <?= $_SESSION['username'] ?></p>
                    <a href="logout.php" class="text-red-600 hover:text-red-800">Logout</a>
                </div>
            </nav>
        </header>
        <main class="bg-white shadow-md p-4 rounded-lg">
            <h2 class="text-lg font-bold mb-4">List of Service Requests</h2>
            <div class="flex justify-between items-center mb-4">
                <button class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_طلبات-خدمة.php'">Add New Item</button>
                <div class="flex items-center">
                    <input type="search" id="search" class="w-full p-2 pl-10 text-sm text-gray-700 bg-gray-100 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600" placeholder="Search...">
                    <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="searchRecords()">Search</button>
                </div>
            </div>
            <table class="w-full border-collapse border border-gray-300">
                <thead>
                    <tr>
                        <th class="border border-gray-300 px-4 py-2">ID</th>
                        <th class="border border-gray-300 px-4 py-2">Name</th>
                        <th class="border border-gray-300 px-4 py-2">Action</th>
                    </tr>
                </thead>
                <tbody id="records">
                    <!-- Records will be fetched from AJAX call -->
                </tbody>
            </table>
        </main>
    </div>

    <script>
        const searchInput = document.getElementById('search');
        const recordsTable = document.getElementById('records');

        function searchRecords() {
            const searchQuery = searchInput.value.trim();
            if (searchQuery) {
                fetch('../backend/طلبات-خدمة.php', {
                    method: 'GET',
                    params: { search: searchQuery }
                })
                .then(response => response.json())
                .then(data => {
                    recordsTable.innerHTML = '';
                    data.forEach(record => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td class="border border-gray-300 px-4 py-2">${record.id}</td>
                            <td class="border border-gray-300 px-4 py-2">${record.name}</td>
                            <td class="border border-gray-300 px-4 py-2">
                                <a href="edit_طلبات-خدمة.php?id=${record.id}" class="text-emerald-600 hover:text-emerald-800">Edit</a>
                                <button class="text-red-600 hover:text-red-800" onclick="deleteRecord(${record.id})">Delete</button>
                            </td>
                        `;
                        recordsTable.appendChild(row);
                    });
                });
            } else {
                fetch('../backend/طلبات-خدمة.php')
                .then(response => response.json())
                .then(data => {
                    recordsTable.innerHTML = '';
                    data.forEach(record => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td class="border border-gray-300 px-4 py-2">${record.id}</td>
                            <td class="border border-gray-300 px-4 py-2">${record.name}</td>
                            <td class="border border-gray-300 px-4 py-2">
                                <a href="edit_طلبات-خدمة.php?id=${record.id}" class="text-emerald-600 hover:text-emerald-800">Edit</a>
                                <button class="text-red-600 hover:text-red-800" onclick="deleteRecord(${record.id})">Delete</button>
                            </td>
                        `;
                        recordsTable.appendChild(row);
                    });
                });
            }
        }

        function deleteRecord(id) {
            if (confirm('Are you sure you want to delete this record?')) {
                fetch('../backend/طلبات-خدمة.php', {
                    method: 'DELETE',
                    params: { id }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Record deleted successfully!');
                        searchRecords();
                    } else {
                        alert('Error deleting record!');
                    }
                });
            }
        }

        searchRecords();
    </script>
</body>
</html>

Note: This code assumes that you have a backend PHP file `../backend/طلبات-خدمة.php` that handles GET and DELETE requests for the service requests data. You will need to implement this backend logic separately.