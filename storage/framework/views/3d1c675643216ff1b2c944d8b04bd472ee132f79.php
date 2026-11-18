<?php $__env->startSection('breadcrumb'); ?>
				<div class="page-banner-content text-center">
								<h3 class="page-banner-heading text-white pb-15"> <?php echo e(__('Quiz')); ?> </h3>

								<!-- Breadcrumb Start-->
								<nav aria-label="breadcrumb">
												<ol class="breadcrumb justify-content-center">
																<li class="breadcrumb-item font-14"><a href="<?php echo e(route('instructor.dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a>
																</li>
																<li class="breadcrumb-item font-14 active"
																				aria-current="page"><?php echo e(__('Quiz List')); ?></li>
												</ol>
								</nav>
				</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content2'); ?>
				<div class="instructor-profile-right-part">
								<div class="instructor-quiz-list-page">

												<!-- progressbar -->
												<ul id="progressbar"
																class="upload-course-item-block d-flex align-items-center justify-content-center">
																<li class="active"
																				id="account"><strong><?php echo e(__('Overview')); ?></strong></li>
																<li class="active"
																				id="quiz"><strong><?php echo e(__('Quiz')); ?></strong></li>
																<li id="assignment"><strong><?php echo e(__('Assignment')); ?></strong></li>
																<li id="personal"><strong><?php echo e(__('Content')); ?></strong></li>
																<li id="instructor"><strong><?php echo e(__('Instructors')); ?></strong></li>
																<li id="confirm"><strong><?php echo e(__('Submit Process')); ?></strong></li>
												</ul>

												<div class="row m-0 quiz-list-page-top mb-4">
																<div class="col-md-7">
																				<div class="quiz-list-page-top-left">
																								<h5 class="text-white mb-2"> <?php echo e(__('Course Name')); ?>: <?php echo e($course->title); ?></h5>
																								<p class="text-white mb-4"><?php echo e(__('Quiz List')); ?></p>
																								<a href="<?php echo e(route('admin.exam.create', [$course->uuid])); ?>"
																											class="create-new-quiz-btn font-medium"><?php echo e(__('Create New Quiz')); ?></a>
																				</div>
																</div>

																<div class="col-md-5">
																				<div class="quiz-list-page-top-right">
																								<img src="<?php echo e(asset('frontend/assets/img/quiz-img/quiz-text-img.png')); ?>"
																													alt="img"
																													class="img-fluid">
																				</div>
																</div>
												</div>

												<div class="row">
																<div class="col-12">
																				<?php if($exams->count() > 0): ?>
																								<div class="table-responsive">
																												<table class="table">
																																<thead>
																																				<tr>
																																								<th scope="col"><?php echo e(__('Quiz Name')); ?></th>
																																								<th scope="col"><?php echo e(__('Quiz Types')); ?></th>
																																								<th scope="col"><?php echo e(__('Total Question')); ?></th>
																																								<th scope="col"><?php echo e(__('Passing Percentage')); ?></th>
																																								<th scope="col"><?php echo e(__('Status')); ?></th>
																																								<th scope="col"><?php echo e(__('Add Question')); ?></th>
																																								<th scope="col"><?php echo e(__('Action')); ?></th>
																																				</tr>
																																</thead>
																																<tbody>
																																				<?php $__currentLoopData = $exams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $exam): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
																																								<tr>
																																												<td><?php echo e($exam->name); ?></td>
																																												<td><?php echo e(ucfirst(str_replace('_', ' ', $exam->type))); ?></td>
																																												<td><?php echo e($exam->questions->count()); ?></td>
																																												<td><?php echo e($exam->passing_percentage); ?></td>
																																												<td>
																																																<?php if($exam->status == 1): ?>
																																																				<div class="quiz-status"><?php echo e(__('Publish')); ?></div>
																																																<?php else: ?>
																																																				<div class="quiz-status unpublish"><?php echo e(__('Unpublish')); ?></div>
																																																<?php endif; ?>
																																												</td>
																																												<td><a style="width: max-content !important; border-radius: 0.4rem !important;"
																																																			href="<?php echo e(route('admin.exam.question', [$exam->uuid, $course->uuid])); ?>"
																																																			class="add-question-btn theme-btn theme-button1 default-hover-btn"><?php echo e(__('Add Question')); ?></a>
																																												</td>
																																												<td>
																																																<div class="dropdown">
																																																				<button type="button"
																																																												id="dropdownMenuButton1"
																																																												data-bs-toggle="dropdown"
																																																												aria-expanded="false">
																																																								<span class="iconify"
																																																														data-icon="charm:menu-meatball"></span>
																																																				</button>
																																																				<ul class="dropdown-menu dropdown-menu-end"
																																																								aria-labelledby="dropdownMenuButton1">

																																																								<?php if($exam->status == 1): ?>
																																																												<li><a class="dropdown-item"
																																																																			href="<?php echo e(route('admin.exam.status-change', [$exam->uuid, 0])); ?>"><span
																																																																										class="iconify"
																																																																										data-icon="ic:outline-publish"></span><?php echo e(__('Unpublish')); ?></a>
																																																												</li>
																																																								<?php else: ?>
																																																												<li><a class="dropdown-item"
																																																																			href="<?php echo e(route('admin.exam.status-change', [$exam->uuid, 1])); ?>"><span
																																																																										class="iconify"
																																																																										data-icon="ic:outline-publish"></span><?php echo e(__('Publish')); ?></a>
																																																												</li>
																																																								<?php endif; ?>
																																																								<li><a class="dropdown-item"
																																																															href="<?php echo e(route('admin.exam.view', [$exam->uuid])); ?>"><span
																																																																						class="iconify"
																																																																						data-icon="carbon:view"></span><?php echo e(__('View')); ?></a>
																																																								</li>
																																																								<li><a class="dropdown-item"
																																																															href="<?php echo e(route('admin.exam.edit', [$exam->uuid])); ?>"><span
																																																																						class="iconify"
																																																																						data-icon="clarity:note-edit-line"></span><?php echo e(__('Edit')); ?></a>
																																																								</li>
																																																								<li><a href="<?php echo e(route('admin.exam.delete', [$exam->uuid])); ?>"
																																																															class="dropdown-item"><span class="iconify"
																																																																						data-icon="gg:trash"></span><?php echo e(__('Delete')); ?></a>
																																																								</li>
																																																				</ul>
																																																</div>
																																												</td>
																																								</tr>
																																				<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

																																</tbody>
																												</table>
																								</div>
																				<?php else: ?>
																								<!-- If there is no data Show Empty Design Start -->
																								<div class="empty-data">
																												<img src="<?php echo e(asset('frontend/assets/img/empty-data-img.png')); ?>"
																																	alt="img"
																																	class="img-fluid">
																												<h5 class="my-3"><?php echo e(__('Empty Quiz')); ?></h5>
																								</div>
																								<!-- If there is no data Show Empty Design End -->
																				<?php endif; ?>

																</div>
												</div>

								</div>

								<br>
								<div class="stepper-action-btns d-flex justify-content-end align-items-center add-more-lesson-box p-0 mr-0">
												<div>
																<?php if(auth()->user()->role == 2): ?>
																				<a href="<?php echo e(route('instructor.course.edit', [$course->uuid, 'step=category'])); ?>"
																							class="theme-btn theme-button3"><?php echo e(__('Back')); ?></a>
																<?php elseif(auth()->user()->role == 1): ?>
																				<a href="<?php echo e(route('admin.course.edit', [$course->uuid, 'step=category'])); ?>"
																							class="theme-btn theme-button3"><?php echo e(__('Back')); ?></a>
																<?php endif; ?>
																
																<?php if(auth()->user()->role == 2): ?>
																				<a style="width: max-content !important; border-radius: 0.4rem !important;"
																							href="<?php echo e(route('instructor.course.edit', [$course->uuid, 'step=assignment'])); ?>"
																							type="button"
																							class="theme-btn theme-button1"><?php echo e(__('Save and continue')); ?></a>
																<?php elseif(auth()->user()->role == 1): ?>
																				<a style="width: max-content !important; border-radius: 0.4rem !important;"
																							href="<?php echo e(route('admin.course.edit', [$course->uuid, 'step=assignment'])); ?>"
																							type="button"
																							class="theme-btn theme-button1"><?php echo e(__('Save and continue')); ?></a>
																<?php endif; ?>
																
												</div>
								</div>
				</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('style'); ?>
				<!-- Video Player css -->
				<link rel="stylesheet"
										href="<?php echo e(asset('frontend/assets/vendor/video-player/plyr.css')); ?>">

				<!-- Summernote CSS - CDN Link -->
				<link href="<?php echo e(asset('common/css/summernote/summernote.min.css')); ?>"
										rel="stylesheet">
				<link href="<?php echo e(asset('common/css/summernote/summernote-lite.min.css')); ?>"
										rel="stylesheet">
				<!-- //Summernote CSS - CDN Link -->
<?php $__env->stopPush(); ?>

<?php $__env->startPush('script'); ?>
				<script>
								$(function() {
												'use strict'
												$('.editLesson').on('click', function(e) {
																e.preventDefault();
																$('#lessonName').val($(this).data('name'))
																let route = $(this).data('route');

																$('#updateEditModal').attr("action", route)
												})
								})
				</script>
				<script src="<?php echo e(asset('frontend/assets/js/custom/form-validation.js')); ?>"></script>
				<script src="<?php echo e(asset('frontend/assets/js/custom/upload-lesson.js')); ?>"></script>
				<script src="<?php echo e(asset('frontend/assets/js/custom/index.js')); ?>"></script>

				<!-- Video Player js -->
				<script src="<?php echo e(asset('frontend/assets/vendor/video-player/plyr.js')); ?>"></script>
				<script>
								"use strict"
								const zai_player = new Plyr('#player');
								const zai_player1 = new Plyr('#playerVideoYoutube');
								const zai_player2 = new Plyr('#playerVideoHTML5');
								const zai_player3 = new Plyr('#playerVideoVimeo');
				</script>
<?php $__env->stopPush(); ?>
<style>
				.close-btn-add-course {
								position: absolute;
								top: 1rem !important;
								right: 0.4rem !important;
								width: 3rem !important;
				}

				a.close-btn2-add-course {
								display: flex;
								justify-content: center;
								align-items: center;
								min-width: 1.5rem !important;
								height: 1.5rem !important;
								max-width: 1.5rem !important;
								border-radius: 100%;
				}

				ul#progressbar {
								position: sticky;
								top: 5rem !important;
								z-index: 998;
								background: white;
				}
</style>

<?php echo $__env->make('layouts.instructor', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/obaid/lms2/lms-backend/resources/views/instructor/course/exam/edit_index.blade.php ENDPATH**/ ?>