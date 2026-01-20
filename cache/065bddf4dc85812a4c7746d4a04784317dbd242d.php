

<?php $__env->startSection('title','Edit Employee'); ?>

<?php $__env->startSection('content'); ?>
<div class="form-container">
    <h2>Edit Employee</h2>
    <form method="post" action="index.php?action=update">
        <input type="hidden" name="id" value="<?php echo e($employee['id']); ?>">

        <input type="text" name="name" value="<?php echo e($employee['name']); ?>" required><br><br>
        <input type="text" name="title" value="<?php echo e($employee['title']); ?>" required><br><br>
        <input type="text" name="skills" value="<?php echo e($employee['skills']); ?>" required><br><br>

        <button type="submit" class="add-btn">Update Employee</button>
    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\Workshop8\app\views/employee/edit.blade.php ENDPATH**/ ?>