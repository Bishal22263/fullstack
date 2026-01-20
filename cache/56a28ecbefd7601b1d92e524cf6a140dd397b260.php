

<?php $__env->startSection('title','Create Employee'); ?>

<?php $__env->startSection('content'); ?>
<div class="form-container">
    <h2>Add New Employee</h2>
    <form method="post" action="index.php?action=store">
        <input type="text" name="name" placeholder="Name" required><br><br>
        <input type="text" name="title" placeholder="Job Title" required><br><br>
        <input type="text" name="skills" placeholder="Skills (comma separated)" required><br><br>
        <button type="submit" class="add-btn">Add Employee</button>
    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\Workshop8\app\views/employee/create.blade.php ENDPATH**/ ?>