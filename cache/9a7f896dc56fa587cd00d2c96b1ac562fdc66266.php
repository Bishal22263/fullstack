

<?php $__env->startSection('title','Employee Database'); ?>

<?php $__env->startSection('content'); ?>
<h2>Employee List</h2>
<a href="index.php?action=create"><button class="add-btn">Add Employee</button></a>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Job Title</th>
        <th>Skills</th>
        <th>Actions</th>
    </tr>
    <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <tr>
        <td><?php echo e($e['id']); ?></td>
        <td><?php echo e($e['name']); ?></td>
        <td><?php echo e($e['title']); ?></td>
        <td>
            <ul class="skills-list">
                <?php $__currentLoopData = explode(',', $e['skills']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e(trim($skill)); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </td>
        <td>
            <a href="index.php?action=edit&id=<?php echo e($e['id']); ?>">
                <button class="edit-btn">Edit</button>
            </a>
            <a href="index.php?action=delete&id=<?php echo e($e['id']); ?>" 
               onclick="return confirm('Are you sure you want to delete this employee?')">
                <button class="delete-btn">Delete</button>
            </a>
        </td>
    </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</table>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\Workshop8\app\views/employee/index.blade.php ENDPATH**/ ?>