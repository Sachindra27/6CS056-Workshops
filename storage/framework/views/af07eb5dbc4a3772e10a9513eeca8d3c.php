<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Student Details']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Student Details']); ?>

    <div class="max-w-2xl mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                Student Details
            </h1>

            <p class="text-gray-500 mt-1">
                View the student's information.
            </p>
        </div>

        <div class="divide-y divide-gray-200">

            <div class="py-3">
                <p class="text-sm text-gray-500">ID</p>
                <p class="font-medium text-gray-800"><?php echo e($student->id); ?></p>
            </div>

            <div class="py-3">
                <p class="text-sm text-gray-500">Name</p>
                <p class="font-medium text-gray-800"><?php echo e($student->name); ?></p>
            </div>

            <div class="py-3">
                <p class="text-sm text-gray-500">Email</p>
                <p class="font-medium text-gray-800"><?php echo e($student->email); ?></p>
            </div>

            <div class="py-3">
                <p class="text-sm text-gray-500">Phone</p>
                <p class="font-medium text-gray-800"><?php echo e($student->phone); ?></p>
            </div>

            <div class="py-3">
                <p class="text-sm text-gray-500">Address</p>
                <p class="font-medium text-gray-800"><?php echo e($student->address); ?></p>
            </div>

            <div class="py-3">
                <p class="text-sm text-gray-500">Date of Birth</p>
                <p class="font-medium text-gray-800">
                    <?php echo e($student->date_of_birth?->format('d M Y') ?? 'Not available'); ?>

                </p>
            </div>

            <div class="py-3">
                <p class="text-sm text-gray-500">Age</p>
                <p class="font-medium text-gray-800">
                    <?php echo e($student->age ?? 'Not available'); ?>

                </p>
            </div>

        </div>

        <div class="flex flex-wrap items-center gap-3 mt-6">

            <a href="<?php echo e(route('students.edit', $student)); ?>"
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                Edit Student
            </a>

            <a href="<?php echo e(route('students.index')); ?>"
               class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded">
                Back to Students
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
<?php /**PATH /home/sachin/6CS056-Workshops/laravel/resources/views/student/detail.blade.php ENDPATH**/ ?>