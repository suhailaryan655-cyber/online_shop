<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo e(asset('css/Home_style.css')); ?>">
    <title>My Awesome Website</title>

</head>

<body>

    <header>
        <h1>Welcome to My Awesome Website</h1>
        <nav>
            <ul>
                <li><a href="<?php echo e(url('/mainPageUser')); ?>">Home</a></li>
                <li><a href="<?php echo e(url('/mainPageVendor')); ?>">Vendor_Home</a></li>
            </ul>
        </nav>
    </header>

    <h1>Welcome, <?php echo e(Auth::user()->full_name); ?>!</h1>
    <p>This is the regular user dashboard.</p>
    <form method="POST" action="<?php echo e(route('logout')); ?>">
        <?php echo csrf_field(); ?>
        <button type="submit">Logout</button>
    </form><br><br>


<div class="hero">
    <img src="<?php echo e(asset('images/shopping.jpg')); ?>"  alt="Image 1" alt="Hero Image" class="hero-image" >
</div>


    <section class="features" id="features">
        <div class="feature">
            <h3>Feature One</h3>
            <p>Details about feature one. This is an amazing feature that you will love!</p>
        </div>
        <div class="feature">
            <h3>Feature Two</h3>
            <p>Details about feature two. Discover how it can improve your experience.</p>
        </div>
        <div class="feature">
            <h3>Feature Three</h3>
            <p>Details about feature three. This feature makes everything easier!</p>
        </div>
    </section>

    <footer>
        <p>&copy; 2025 My Awesome Website. All rights reserved.</p>
    </footer>

</body>

</html>
<?php /**PATH C:\Users\HP\Desktop\ملفات لارافيل\online_taiz_shop (1)\online_taiz_shop\resources\views/user/mainPageUser.blade.php ENDPATH**/ ?>