<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <script src="<?php echo e(asset('js/register_vendor_script.js')); ?>"></script>

    <link rel="stylesheet" href="<?php echo e(asset('css/register_user.css')); ?>">


</head>
<body>
    <header>
        <nav class="container">
            <ul class="nav">
                <li class="nav-item">
                    <a class="nav-link " href="<?php echo e(url('/login_reg')); ?>">Login</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(url('/reg_user')); ?>">Register</a>
                </li>
            </ul>
        </nav>
    </header>


    <div class="container_body">
        <div class="form-group">
            <button class="menu-toggle">☰ Account Type</button>
            <nav class="nav2">
                <ul class="nav-list">
                    <li><a href="<?php echo e(url('/reg_vendor')); ?>">بائع</a></li>
                    <li><a href="<?php echo e(url('/reg_user')); ?>">مستخدم</a></li>
                </ul>
            </nav>

        </div>

<div class="container_user_form">
        <?php if(session('error')): ?>
            <div class="alert alert-danger">
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>
        <?php if(session('success')): ?>
            <div class="alert alert-success">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>
<form action="<?php echo e(route('user_reg')); ?>" method="POST">
    <?php echo csrf_field(); ?>
    <div class="form-group">
        <label for="user_type">User Account Type:</label>
        <select name="user_type" id="user_type" required onchange="updateRoleID()">
            <option value="user">مستخدم</option> <!-- خيار افتراضي -->
            <option value="vendor">بائع</option>
        </select>
    </div>
    <div class="form-group">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required>
    </div>
    <div class="form-group">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>
    </div>
    <div class="form-group">
        <label for="full_name">Full Name:</label>
        <input type="text" id="full_name" name="full_name" required>
    </div>
    <div class="form-group">
        <label for="phone">Phone:</label>
        <input type="text" id="phone" name="phone" required>
    </div>
    <div class="form-group">
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>
    </div>
    <div class="form-group">
        <label for="password_confirmation">Confirm Password:</label>
        <input type="password" id="password_confirmation" name="password_confirmation" required>
    </div>
    <input type="number" id="role_id" name="role_id" value="3" hidden> <!-- Default role ID for user -->
    <button type="submit">Register</button>
</form>

    </div>
</div>
    <script src="<?php echo e(asset('js/login_auth.js')); ?>"></script>
    <script src="<?php echo e(asset('js/register_vendor_script.js')); ?>"></script>

</body>
</html>
<?php /**PATH C:\Users\HP\Desktop\ملفات لارافيل\online_taiz_shop (1)\online_taiz_shop\resources\views/authen/register_user.blade.php ENDPATH**/ ?>