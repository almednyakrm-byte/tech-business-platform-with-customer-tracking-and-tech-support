**list_خدمات.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>خدمات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .emerald-600 {
            color: #008E73;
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
                <a href="index.php" class="text-lg font-bold text-emerald-600">الرئيسية</a>
                <div class="flex items-center">
                    <span class="text-lg font-bold text-teal-500"><?= $_SESSION['username']; ?></span>
                    <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded ml-4" onclick="location.href='logout.php'">تسجيل الخروج</button>
                </div>
            </nav>
        </header>
        <div class="bg-white shadow-md p-4 mb-4">
            <h2 class="text-lg font-bold text-emerald-600">قائمة الخدمات</h2>
            <button class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded mb-4" onclick="location.href='create_خدمات.php'">إضافة خدمة جديدة</button>
            <input type="search" class="w-full p-2 mb-4" id="search" placeholder="بحث...">
            <table class="w-full">
                <thead>
                    <tr>
                        <th class="px-4 py-2">اسم الخدمة</th>
                        <th class="px-4 py-2">وصف الخدمة</th>
                        <th class="px-4 py-2">حذف</th>
                        <th class="px-4 py-2">تعديل</th>
                    </tr>
                </thead>
                <tbody id="records">
                    <?php
                    // Fetch records from backend
                    $records = json_decode(file_get_contents('../backend/خدمات.php'), true);
                    foreach ($records as $record) {
                        ?>
                        <tr>
                            <td class="px-4 py-2"><?= $record['name']; ?></td>
                            <td class="px-4 py-2"><?= $record['description']; ?></td>
                            <td class="px-4 py-2">
                                <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteRecord(<?= $record['id']; ?>)">حذف</button>
                            </td>
                            <td class="px-4 py-2">
                                <a href="edit_خدمات.php?id=<?= $record['id']; ?>" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded">تعديل</a>
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Search bar filtering
        const searchInput = document.getElementById('search');
        const recordsTable = document.getElementById('records');
        searchInput.addEventListener('input', () => {
            const searchValue = searchInput.value.toLowerCase();
            const records = recordsTable.children;
            for (let i = 0; i < records.length; i++) {
                const record = records[i];
                const name = record.children[0].textContent.toLowerCase();
                const description = record.children[1].textContent.toLowerCase();
                if (name.includes(searchValue) || description.includes(searchValue)) {
                    record.style.display = 'table-row';
                } else {
                    record.style.display = 'none';
                }
            }
        });

        // Delete record via AJAX
        function deleteRecord(id) {
            fetch('../backend/خدمات.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id: id })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('تم حذف الخدمة بنجاح');
                    location.reload();
                } else {
                    alert('حدث خطأ أثناء حذف الخدمة');
                }
            })
            .catch(error => console.error(error));
        }
    </script>
</body>
</html>

**backend/خدمات.php**

<?php
// Fetch records from database
$records = array(
    array('id' => 1, 'name' => 'خدمة 1', 'description' => 'وصف خدمة 1'),
    array('id' => 2, 'name' => 'خدمة 2', 'description' => 'وصف خدمة 2'),
    array('id' => 3, 'name' => 'خدمة 3', 'description' => 'وصف خدمة 3')
);
echo json_encode($records);
?>

Note: This is a basic example and you should replace the backend script with your actual database connection and query to fetch records.