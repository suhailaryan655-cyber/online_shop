<?php $__env->startSection('content'); ?>
<div class="container mt-4 mb-4 p-3 d-flex justify-content-center">
    <div class="card p-4 text-center" style="width: 400px;">
        <div class="image d-flex flex-column justify-content-center align-items-center">
            <button class="btn btn-secondary">
                <img src="" height="100" width="100" />
            </button>
            





<h2>صفحة البروفايل</h2> --}}

<p>الاسم: <?php echo e($user->full_name); ?></p>
<p>البريد: <?php echo e($user->email); ?></p>
<p>نوع الحساب:
    <?php switch($user->role?->role_name):
        case ('Admin'): ?>
            Admin
            <?php break; ?>
        <?php case ('Vendor'): ?>
            Vendor
            <?php break; ?>
        <?php default: ?>
            User
    <?php endswitch; ?>
</p>




            

    


            <!-- أيقونات التواصل -->
            <div class="gap-3 mt-3 icons d-flex flex-row justify-content-center align-items-center">
                <span><i class="fa fa-twitter"></i></span>
                <span><i class="fa fa-facebook-f"></i></span>
                <span><i class="fa fa-instagram"></i></span>
                <span><i class="fa fa-linkedin"></i></span>
            </div>

              <!-- الأزرار -->
        <div class=" d-flex justify-content-center mt-3 gap-3">
            <!-- زر  تعديل -->
            <a href="<?php echo e(route('profile.edit', Auth::user()->id)); ?>" class="btn btn-primary px-4">
                تعديل الملف
            </a>

            <!-- زر تسجيل الخروج -->
            <a href="<?php echo e(route('logout')); ?>" class="btn btn-danger px-4"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                تسجيل خروج
            </a>
            <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="d-none">
                <?php echo csrf_field(); ?>
            </form> <br>

            <div class="text mt-3">
                <span>هذا هو ملفك الشخصي يحتوي على معلوماتك الأساسية ويمكنك تعديله في أي وقت.</span>
            </div>


        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\HP\Desktop\ملفات لارافيل\online_taiz_shop (1)\online_taiz_shop\resources\views/dashboard/profile.blade.php ENDPATH**/ ?>