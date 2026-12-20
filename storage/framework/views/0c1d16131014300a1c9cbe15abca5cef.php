<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Courses']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Courses']); ?>

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-2">
            Courses
        </h1>

        <p class="text-gray-500">
            Manage and view all courses.
        </p>
    </div>

    <a href="<?php echo e(route('courses.create')); ?>"
       class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded mb-6">
        Create Course
    </a>

    <div class="mb-6">
        <label for="course-search"
               class="block text-sm font-medium text-gray-700 mb-1">
            Search Courses
        </label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            class="w-full max-w-md rounded-md border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-x-auto">

        <table class="w-full min-w-[700px] text-left text-sm">

            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-3 font-semibold">ID</th>
                    <th class="px-4 py-3 font-semibold">Name</th>
                    <th class="px-4 py-3 font-semibold">Duration</th>
                    <th class="px-4 py-3 font-semibold">Fee</th>
                    <th class="px-4 py-3 font-semibold">Difficulty</th>
                    <th class="px-4 py-3 font-semibold">Active</th>
                    <th class="px-4 py-3 font-semibold">Actions</th>
                </tr>
            </thead>

            <tbody id="course-results" class="divide-y divide-gray-200">
                <?php $__empty_1 = true; $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3"><?php echo e($course->id); ?></td>
                        <td class="px-4 py-3"><?php echo e($course->name); ?></td>
                        <td class="px-4 py-3"><?php echo e($course->duration); ?> weeks</td>
                        <td class="px-4 py-3"><?php echo e(number_format($course->fee, 2)); ?></td>
                        <td class="px-4 py-3"><?php echo e($course->difficulty); ?></td>
                        <td class="px-4 py-3"><?php echo e($course->is_active ? 'Yes' : 'No'); ?></td>

                        <td class="px-4 py-3 whitespace-nowrap">
                            <a href="<?php echo e(route('courses.show', $course)); ?>"
                               class="text-blue-600 hover:underline mr-2">
                                View
                            </a>

                            <a href="<?php echo e(route('courses.edit', $course)); ?>"
                               class="text-green-600 hover:underline mr-2">
                                Edit
                            </a>

                            <?php if (isset($component)) { $__componentOriginal838d685df97fa06f0dd63cf6cba769a2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal838d685df97fa06f0dd63cf6cba769a2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.delete-form','data' => ['action' => route('courses.destroy', $course)]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('delete-form'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('courses.destroy', $course))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal838d685df97fa06f0dd63cf6cba769a2)): ?>
<?php $attributes = $__attributesOriginal838d685df97fa06f0dd63cf6cba769a2; ?>
<?php unset($__attributesOriginal838d685df97fa06f0dd63cf6cba769a2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal838d685df97fa06f0dd63cf6cba769a2)): ?>
<?php $component = $__componentOriginal838d685df97fa06f0dd63cf6cba769a2; ?>
<?php unset($__componentOriginal838d685df97fa06f0dd63cf6cba769a2); ?>
<?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="px-4 py-3 text-gray-500">
                            No courses found.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>

        </table>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('course-search');
            const resultsBody = document.getElementById('course-results');

            let searchTimer;
            let courseController = null;

            searchInput.addEventListener('input', function () {
                clearTimeout(searchTimer);

                searchTimer = setTimeout(function () {
                    searchCourses(searchInput.value);
                }, 400);
            });

            async function searchCourses(search) {
                if (courseController) {
                    courseController.abort();
                }

                const requestController = new AbortController();
                courseController = requestController;

                const params = new URLSearchParams({
                    search: search
                });

                try {
                    const response = await fetch(
                        `<?php echo e(route('courses.search')); ?>?${params}`,
                        {
                            signal: requestController.signal
                        }
                    );

                    if (!response.ok) {
                        throw new Error('Failed to load courses');
                    }

                    const courses = await response.json();

                    if (courses.length === 0) {
                        resultsBody.innerHTML = `
                            <tr>
                                <td colspan="7" class="px-4 py-3 text-gray-500">
                                    No courses found.
                                </td>
                            </tr>
                        `;
                        return;
                    }

                    resultsBody.innerHTML = courses.map(course => `
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">${course.id}</td>
                            <td class="px-4 py-3">${escapeHtml(course.name)}</td>
                            <td class="px-4 py-3">${course.duration} weeks</td>
                            <td class="px-4 py-3">${Number(course.fee).toFixed(2)}</td>
                            <td class="px-4 py-3">${escapeHtml(course.difficulty)}</td>
                            <td class="px-4 py-3">${course.is_active ? 'Yes' : 'No'}</td>

                            <td class="px-4 py-3 whitespace-nowrap">
                                <a href="/courses/${course.id}"
                                   class="text-blue-600 hover:underline mr-2">
                                    View
                                </a>

                                <a href="/courses/${course.id}/edit"
                                   class="text-green-600 hover:underline mr-2">
                                    Edit
                                </a>

                                <form action="/courses/${course.id}"
                                      method="POST"
                                      class="inline">
                                    <input type="hidden" name="_token"
                                        value="${document.querySelector('meta[name=csrf-token]').content}">
                                    <input type="hidden" name="_method" value="DELETE">

                                    <button type="submit"
                                            class="text-red-600 hover:underline">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    `).join('');

                } catch (error) {
                    if (error.name === 'AbortError') {
                        return;
                    }

                    resultsBody.innerHTML = `
                        <tr>
                            <td colspan="7" class="px-4 py-3 text-red-600">
                                Error loading courses. Please try again.
                            </td>
                        </tr>
                    `;

                    console.error(error);
                }
            }

            function escapeHtml(value) {
                return String(value ?? '').replace(/[&<>"']/g, function (char) {
                    return {
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#039;'
                    }[char];
                });
            }
        });
    </script>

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
<?php /**PATH /home/sachin/6CS056-Workshops/laravel/resources/views/course/list.blade.php ENDPATH**/ ?>