
<nav class="bg-gray-800 text-white px-4 py-4 sm:px-6">
    <div class="max-w-7xl mx-auto flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

        <a href="<?php echo e(url('/')); ?>"
           class="text-xl font-bold">
            Training Institute
        </a>

        <div class="flex flex-col gap-3 md:flex-row md:items-center md:gap-6">

            <?php if(auth()->guard()->guest()): ?>
                <a href="<?php echo e(url('/register')); ?>"
                   class="hover:text-blue-300">
                    Register
                </a>

                <a href="<?php echo e(route('login')); ?>"
                   class="hover:text-blue-300">
                    Login
                </a>
            <?php endif; ?>

            <?php if(auth()->guard()->check()): ?>
                <span class="text-gray-200">
                    Welcome, <?php echo e(auth()->user()->name); ?>

                    (<?php echo e(ucfirst(auth()->user()->role)); ?>)
                </span>

                <a href="<?php echo e(route('students.index')); ?>"
                   class="hover:text-blue-300 <?php echo e(request()->routeIs('students.*') ? 'text-blue-300 font-semibold' : ''); ?>">
                    Students
                </a>

                <a href="<?php echo e(route('courses.index')); ?>"
                   class="hover:text-blue-300 <?php echo e(request()->routeIs('courses.*') ? 'text-blue-300 font-semibold' : ''); ?>">
                    Courses
                </a>

                <form method="POST" action="<?php echo e(url('/logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit"
                            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">
                        Log Out
                    </button>
                </form>
            <?php endif; ?>

        </div>
    </div>
</nav>
<?php /**PATH /home/sachin/6CS056-Workshops/laravel/resources/views/components/navbar.blade.php ENDPATH**/ ?>