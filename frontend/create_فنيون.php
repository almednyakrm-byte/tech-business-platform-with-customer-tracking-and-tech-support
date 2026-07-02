**create_فنيون.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Include header
include 'header.php';

// Include navigation
include 'navigation.php';

// Include form
include 'create_فنيون_form.php';

// Include footer
include 'footer.php';
?>


**create_فنيون_form.php**

<?php
// Include form header
include 'form_header.php';
?>

<div class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8">
    <form id="create_فنيون_form" class="space-y-6" method="POST" action="../backend/فنيون.php">
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700">اسم الفني</label>
            <input type="text" id="name" name="name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600" required>
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">البريد الإلكتروني</label>
            <input type="email" id="email" name="email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600" required>
        </div>

        <div>
            <label for="phone" class="block text-sm font-medium text-gray-700">رقم الهاتف</label>
            <input type="tel" id="phone" name="phone" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600" required>
        </div>

        <div>
            <label for="address" class="block text-sm font-medium text-gray-700">العنوان</label>
            <textarea id="address" name="address" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600" required></textarea>
        </div>

        <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-600">حفظ</button>
    </form>
</div>

<?php
// Include form footer
include 'form_footer.php';
?>


**form_header.php**

<div class="bg-white shadow-md rounded-md p-4">
    <h2 class="text-lg font-medium text-gray-900">إضافة فني جديد</h2>
</div>


**form_footer.php**

<div class="bg-white shadow-md rounded-md p-4 mt-4">
    <p class="text-sm text-gray-500">جميع الحقوق محفوظة.</p>
</div>


**footer.php**

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/jquery.validate.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation-unobtrusive@3.2.12/dist/jquery.validate.unobtrusive.min.js"></script>

<script>
    $(document).ready(function() {
        $('#create_فنيون_form').validate({
            rules: {
                name: {
                    required: true
                },
                email: {
                    required: true,
                    email: true
                },
                phone: {
                    required: true,
                    phone: true
                },
                address: {
                    required: true
                }
            },
            messages: {
                name: {
                    required: 'الاسم مطلوب.'
                },
                email: {
                    required: 'البريد الإلكتروني مطلوب.',
                    email: 'البريد الإلكتروني غير صحيح.'
                },
                phone: {
                    required: 'رقم الهاتف مطلوب.',
                    phone: 'رقم الهاتف غير صحيح.'
                },
                address: {
                    required: 'العنوان مطلوب.'
                }
            },
            submitHandler: function(form) {
                $.ajax({
                    type: 'POST',
                    url: '../backend/فنيون.php',
                    data: $(form).serialize(),
                    success: function(data) {
                        if (data === 'success') {
                            window.location.href = 'list_فنيون.php';
                        } else {
                            alert('حدث خطأ أثناء الحفظ.');
                        }
                    }
                });
            }
        });
    });
</script>


**header.php** and **navigation.php** are assumed to be already created and include the necessary HTML and CSS for the header and navigation of the application.