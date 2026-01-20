<!DOCTYPE html>
<html>
<head>
    <title><?php echo $__env->yieldContent('title'); ?></title>
    <style>
        body { font-family: Arial; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        input[type=text] { width: 200px; padding: 5px; }
        button { padding: 8px 15px; margin: 5px; cursor: pointer; }
        .add-btn { background-color: #4CAF50; color: white; border: none; }
        .edit-btn { background-color: #008CBA; color: white; border: none; }
        .delete-btn { background-color: #f44336; color: white; border: none; }
        .form-container { background-color: #f9f9f9; padding: 20px; margin-bottom: 20px; }
        ul.skills-list { margin: 0; padding-left: 20px; }
    </style>
</head>
<body>

<h1>Employee Management System</h1>
<hr>

<?php echo $__env->yieldContent('content'); ?>

</body>
</html><?php /**PATH C:\xampp\htdocs\Workshop8\app\views/layout.blade.php ENDPATH**/ ?>