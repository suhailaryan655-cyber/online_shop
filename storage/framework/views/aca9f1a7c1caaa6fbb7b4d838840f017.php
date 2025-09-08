<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/login.css')); ?>">

</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                
                <p>مرحباً بك! يرجى تسجيل الدخول للمتابعة</p>
            </div>

            <?php if($errors->any()): ?>
                <div class="alert alert-danger">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <p><?php echo e($error); ?></p>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>

            <div class="login-body">
                

        <form action="<?php echo e(route('my_login')); ?>" method="POST">
            <?php echo csrf_field(); ?>

                    <div class="form-group">
                        <label for="email">البريد الالكتروني:</label>
                        <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>" required autocomplete="email"
                            placeholder="أدخل بريدك الإلكتروني">
                    </div>
                    <div class="form-group">
                        <label for="password">كلمة المرور:</label>
                        <input type="password" id="password" name="password" required placeholder="أدخل كلمة المرور">
                    </div>

                    <div class="form-group">
                        <input type="checkbox" name="remember" id="remember">
                        <label for="remember">تذكرني</label>
                    </div>

                    <button type="submit" class="btn-primary">تسجيل الدخول</button>

                </form>
                <div class="forgot-password">
                    <a href="<?php echo e(url('/forgot-password')); ?>">نسيت كلمة المرور؟</a>
                    
                </div>

                <div class="register-links">
                    <p>ليس لديك حساب؟</p>
                    <a href="<?php echo e(route('register_user')); ?>">إنشاء حساب مستخدم</a> |
                    <a href="<?php echo e(route('register_vendor')); ?>">إنشاء حساب بائع</a>
                </div>


            </div>
        </div>
    </div>

    <script src="<?php echo e(asset('js/suggest_email.js')); ?>"></script>
</body>
</html>
<?php /**PATH C:\Users\HP\Desktop\ملفات لارافيل\online_taiz_shop (1)\online_taiz_shop\resources\views/authen/login.blade.php ENDPATH**/ ?>