<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Course Details']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Course Details']); ?>

    <div class="max-w-2xl mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                Course Details
            </h1>

            <p class="text-gray-500 mt-1">
                View the course information.
            </p>
        </div>

        <div class="divide-y divide-gray-200">

            <div class="py-3">
                <p class="text-sm text-gray-500">ID</p>
                <p class="font-medium text-gray-800"><?php echo e($course->id); ?></p>
            </div>

            <div class="py-3">
                <p class="text-sm text-gray-500">Name</p>
                <p class="font-medium text-gray-800"><?php echo e($course->name); ?></p>
            </div>

            <div class="py-3">
                <p class="text-sm text-gray-500">Description</p>
                <p class="font-medium text-gray-800"><?php echo e($course->description); ?></p>
            </div>

            <div class="py-3">
                <p class="text-sm text-gray-500">Duration</p>
                <p class="font-medium text-gray-800">
                    <?php echo e($course->duration); ?> weeks
                </p>
            </div>

            <div class="py-3">
                <p class="text-sm text-gray-500">Fee</p>
                <p class="font-medium text-gray-800">
                    <?php echo e(number_format($course->fee, 2)); ?>

                </p>
            </div>

            <div class="py-3">
                <p class="text-sm text-gray-500">Difficulty</p>
                <p class="font-medium text-gray-800"><?php echo e($course->difficulty); ?></p>
            </div>

            <div class="py-3">
                <p class="text-sm text-gray-500">Active</p>
                <p class="font-medium <?php echo e($course->is_active ? 'text-green-600' : 'text-red-600'); ?>">
                    <?php echo e($course->is_active ? 'Yes' : 'No'); ?>

                </p>
            </div>

        </div>

        <div class="flex flex-wrap items-center gap-3 mt-6">

            <a href="<?php echo e(route('courses.edit', $course)); ?>"
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                Edit Course
            </a>

            <a href="<?php echo e(route('courses.index')); ?>"
               class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded">
                Back to Courses
            </a>

        </div>

    </div>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $attributes = $__attributesOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__attributesOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $component = $__componentOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__componentOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?>
<?php /**PATH /home/sachin/6CS056-Workshops/laravel/resources/views/course/detail.blade.php ENDPATH**/ ?>