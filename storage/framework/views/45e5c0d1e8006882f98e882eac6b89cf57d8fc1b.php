<?php $__env->startSection('breadcrumb'); ?>
				<div class="page-banner-content text-center">
								<h3 class="page-banner-heading text-white pb-15"> <?php echo e(__('Upload Self Learning Course')); ?> </h3>

								<!-- Breadcrumb Start-->
								<nav aria-label="breadcrumb">
												<ol class="breadcrumb justify-content-center">
																<li class="breadcrumb-item font-14"><a href="<?php echo e(route('admin.dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
																<li class="breadcrumb-item font-14"><a href="<?php echo e(route('admin.course.index')); ?>"><?php echo e(__('My Courses')); ?></a>
																</li>
																<li class="breadcrumb-item font-14 active"
																				aria-current="page"><?php echo e(__('Upload Course')); ?></li>
												</ol>
								</nav>
				</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content2'); ?>
				<div class="instructor-profile-right-part instructor-upload-course-box-part">
								<div class="instructor-upload-course-box">
												<div class="row">
																<div class="col-12">
																				<div class="card">
																								<div id="msform">
																												<!-- progressbar -->
																												<ul id="progressbar"
																																class="upload-course-item-block d-flex align-items-center justify-content-center">
																																<li class="active"
																																				id="account"><strong><?php echo e(__('Overview')); ?></strong></li>
																																<li class="active"
																																				id="quiz"><strong><?php echo e(__('Quiz')); ?></strong></li>
																																<li class="active"
																																				id="assignment"><strong><?php echo e(__('Assignment')); ?></strong></li>
																																<li class="active"
																																				id="personal"><strong><?php echo e(__('Content')); ?></strong></li>
																																<li id="instructor"><strong><?php echo e(__('Instructors')); ?></strong></li>
																																<li id="confirm"><strong><?php echo e(__('Submit Process')); ?></strong></li>
																												</ul>

																												<!-- Upload Course Step-1 Item Start -->
																												<div class="upload-course-step-item upload-course-overview-step-item">
																																<!-- Upload Course Step-2 Item Start -->
																																<div class="upload-course-step-item upload-course-video-step-item">

																																				<?php if(auth()->user()->role == 2): ?>
																																								<form method="POST"
																																														action="<?php echo e(route('store.lecture', [$course->uuid, $lesson->uuid])); ?>"
																																														class="row g-3 needs-validation"
																																														novalidate
																																														enctype="multipart/form-data">
																																								<?php elseif(auth()->user()->role == 1): ?>
																																												<form method="POST"
																																																		action="<?php echo e(route('admin.store.lecture', [$course->uuid, $lesson->uuid])); ?>"
																																																		class="row g-3 needs-validation"
																																																		novalidate
																																																		enctype="multipart/form-data">
																																				<?php endif; ?>
																																				<?php echo csrf_field(); ?>
																																				<!-- Upload Course Video-4 start -->
																																				<div id="upload-course-video-4">
																																								<div class="upload-course-item-block course-overview-step1 radius-8">

																																												<div class="row mb-30">
																																																<div class="col-md-12">
																																																				<div class="d-flex">
																																																								<div
																																																													class="label-text-title color-heading font-medium font-16 mb-3 mr-15">
																																																												<?php echo e(__('Type')); ?>:
																																																								</div>

																																																								<div>
																																																												<?php if(!$lesson_categories->isEmpty()): ?>
																																																																<?php $__currentLoopData = $lesson_categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
																																																																				<label class="mr-15"><input type="radio"
																																																																															name="type"
																																																																															value="<?php echo e($category->name); ?>"
																																																																															<?php if($category->name == 'Image'): ?> checked <?php endif; ?>
																																																																															class="lecture-type">
																																																																								<?php echo e(__($category->name)); ?></label>
																																																																<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
																																																												<?php endif; ?>

																																																												
																																																								</div>
																																																				</div>
																																																</div>
																																												</div>

																																												

																																												<div class="main-upload-video-processing-box">
																																																<div class="d-flex main-upload-video-processing-item">
																																																				<div class="flex-grow-1 ms-3">
																																																								<div class="row mb-30">
																																																												<div class="col-md-12">
																																																																<label
																																																																							class="label-text-title color-heading font-medium font-16 mb-3"><?php echo e(__('Lecture Resource')); ?>

																																																																				<span class="text-danger">*</span></label>
																																																																<select name="lecture_resource_id"
																																																																								id="lecture_resource_id"
																																																																								class="select2 form-select">
																																																																				<option value=""><?php echo e(__('Select Resource')); ?>

																																																																				</option>
																																																																				<?php $__currentLoopData = $lesson_category_resources; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $resource): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
																																																																								<option value="<?php echo e($resource->id); ?>">
																																																																												<?php echo e($resource->name); ?></option>
																																																																				<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
																																																																</select>

																																																																<?php if($errors->has('lecture_resource_id')): ?>
																																																																				<span class="text-danger"><i
																																																																											class="fas fa-exclamation-triangle"></i>
																																																																								<?php echo e($errors->first('lecture_resource_id')); ?></span>
																																																																<?php endif; ?>

																																																												</div>
																																																								</div>

																																																								<div class="row mb-30">
																																																												<div class="col-md-12">
																																																																<label
																																																																							class="label-text-title color-heading font-medium font-16 mb-3"><?php echo e(__('Lecture Title')); ?>

																																																																				<span class="text-danger">*</span></label>
																																																																<input type="text"
																																																																							name="title"
																																																																							value="<?php echo e(old('title')); ?>"
																																																																							class="form-control"
																																																																							placeholder="<?php echo e(__('First steps')); ?>"
																																																																							required>
																																																												</div>
																																																								</div>
																																																								<div class="row mb-30">
																																																												<div class="col-md-12">
																																																																<label
																																																																							class="label-text-title color-heading font-medium font-16 mb-3"><?php echo e(__('Learner\'s Visibility')); ?>

																																																																				<span class="text-danger">*</span></label>
																																																																<select name="lecture_type"
																																																																								class="form-select"
																																																																								required>
																																																																				<option value="">--Select Option--</option>
																																																																				<option value="1"
																																																																												<?php if(old('lecture_type') == 1): ?> selected <?php endif; ?>>
																																																																								<?php echo e(__('Show')); ?></option>
																																																																				<option value="2"
																																																																												<?php if(old('lecture_type') == 2): ?> selected <?php endif; ?>>
																																																																								<?php echo e(__('Lock')); ?></option>
																																																																</select>
																																																												</div>
																																																								</div>
																																																								<div class="row mb-30 d-none"
																																																													id="fileDuration">
																																																												<div class="col-md-12">
																																																																<label
																																																																							class="label-text-title color-heading font-medium font-16 mb-3"><?php echo e(__('Lesson File Duration')); ?>

																																																																				(00:00) <span class="text-danger">*</span></label>
																																																																<input type="text"
																																																																							name="youtube_file_duration"
																																																																							value="<?php echo e(old('file_duration')); ?>"
																																																																							class="form-control customFileDuration"
																																																																							placeholder="<?php echo e(__('First file duration')); ?>">
																																																																<?php if($errors->has('youtube_file_duration')): ?>
																																																																				<span class="text-danger"><i
																																																																											class="fas fa-exclamation-triangle"></i>
																																																																								<?php echo e($errors->first('youtube_file_duration')); ?></span>
																																																																<?php endif; ?>
																																																												</div>
																																																								</div>
																																																								<?php if($course->drip_content == DRIP_AFTER_DAY): ?>
																																																												<div class="row mb-30"
																																																																	id="drip-day">
																																																																<div class="col-md-12">
																																																																				<label
																																																																											class="label-text-title color-heading font-medium font-16 mb-3"><?php echo e(__('Lesson available after x days')); ?>

																																																																								<span class="text-danger">*</span></label>
																																																																				<input type="number"
																																																																											min=1
																																																																											required
																																																																											name="after_day"
																																																																											value="<?php echo e(old('unlock_date', 0)); ?>"
																																																																											class="form-control"
																																																																											placeholder="Days">
																																																																				<?php if($errors->has('after_day')): ?>
																																																																								<span class="text-danger"><i
																																																																															class="fas fa-exclamation-triangle"></i>
																																																																												<?php echo e($errors->first('after_day')); ?></span>
																																																																				<?php endif; ?>
																																																																</div>
																																																												</div>
																																																								<?php elseif($course->drip_content == DRIP_UNLOCK_DATE): ?>
																																																												<div class="row mb-30"
																																																																	id="drip-date">
																																																																<div class="col-md-12">
																																																																				<div class="input__group text-black">
																																																																								<label
																																																																															class="label-text-title color-heading font-medium font-16 mb-3"><?php echo e(__('Lesson available by date')); ?>

																																																																												<span class="text-danger">*</span></label>
																																																																								<input type="date"
																																																																															name="unlock_date"
																																																																															value="<?php echo e(old('unlock_date')); ?>"
																																																																															class="form-control"
																																																																															required>
																																																																								<?php if($errors->has('unlock_date')): ?>
																																																																												<span class="text-danger"><i
																																																																																			class="fas fa-exclamation-triangle"></i>
																																																																																<?php echo e($errors->first('unlock_date')); ?></span>
																																																																								<?php endif; ?>
																																																																				</div>
																																																																</div>
																																																												</div>
																																																								<?php elseif($course->drip_content == DRIP_PRE_IDS): ?>
																																																												<div class="row mb-30"
																																																																	id="drip-pre-requisite">
																																																																<div class="col-md-12">
																																																																				<label
																																																																											class="label-text-title color-heading font-medium font-16 mb-3"><?php echo e(__('Pre-requisites lesson')); ?>

																																																																								<span class="text-danger">*</span>
																																																																				</label>
																																																																				<select name="pre_ids[]"
																																																																												required
																																																																												class="select2 form-select"
																																																																												multiple>
																																																																								<?php $__currentLoopData = $lessons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pr_lesson): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
																																																																												<optgroup label="<?php echo e($pr_lesson->name); ?>">
																																																																																<?php $__currentLoopData = $pr_lesson->lectures; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pr_lecture): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
																																																																																				<option value="<?php echo e($pr_lecture->id); ?>">
																																																																																								<?php echo e($pr_lecture->title); ?></option>
																																																																																<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
																																																																												</optgroup>
																																																																								<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
																																																																				</select>

																																																																				<?php if($errors->has('pre_ids')): ?>
																																																																								<span class="text-danger"><i
																																																																															class="fas fa-exclamation-triangle"></i>
																																																																												<?php echo e($errors->first('pre_ids')); ?></span>
																																																																				<?php endif; ?>
																																																																</div>
																																																												</div>
																																																								<?php endif; ?>
																																																								<div class="row mb-30">
																																																												<div class="col-md-12 main-upload-video-processing-item-btns">
																																																																<button style="width: max-content !important; border-radius: 0.4rem !important;"
																																																																								type="submit"
																																																																								class="theme-btn upload-video-processing-item-save-btn"><?php echo e(__('Save')); ?></button>
																																																																<?php if(auth()->user()->role == 2): ?>
																																																																				<a href="<?php echo e(route('instructor.course.edit', [$course->uuid, 'step=lesson'])); ?>"
																																																																							class="theme-btn default-hover-btn default-back-btn theme-button3"><?php echo e(__('Back')); ?></a>
																																																																<?php elseif(auth()->user()->role == 1): ?>
																																																																				<a href="<?php echo e(route('admin.course.edit', [$course->uuid, 'step=lesson'])); ?>"
																																																																							class="theme-btn default-hover-btn default-back-btn theme-button3"><?php echo e(__('Back')); ?></a>
																																																																<?php endif; ?>

																																																												</div>
																																																								</div>
																																																				</div>
																																																</div>
																																												</div>

																																								</div>
																																				</div>
																																				<!-- Upload Course Video-4 end -->
																																				</form>
																																</div>
																																<!-- Upload Course Step-6 Item End -->
																												</div>
																								</div>
																				</div>
																</div>
												</div>
								</div>
				</div>
				<input type="hidden"
											value="<?php echo e(old('type')); ?>"
											class="oldTypeYoutube">
<?php $__env->stopSection(); ?>

<?php $__env->startPush('style'); ?>
				<link rel="stylesheet"
										href="<?php echo e(asset('frontend/assets/css/custom/img-view.css')); ?>">

				<link rel="stylesheet"
										href="<?php echo e(asset('common/css/select2.css')); ?>">
				<!-- Summernote CSS - CDN Link -->
				<link href="<?php echo e(asset('common/css/summernote/summernote.min.css')); ?>"
										rel="stylesheet">
				<link href="<?php echo e(asset('common/css/summernote/summernote-lite.min.css')); ?>"
										rel="stylesheet">
				<!-- //Summernote CSS - CDN Link -->
<?php $__env->stopPush(); ?>

<?php $__env->startPush('script'); ?>
				<script src="<?php echo e(asset('common/js/select2.min.js')); ?>"></script>
				<script src="<?php echo e(asset('frontend/assets/js/custom/form-validation.js')); ?>"></script>
				<script src="<?php echo e(asset('frontend/assets/js/custom/img-view.js')); ?>"></script>
				<script src="<?php echo e(asset('frontend/assets/js/custom/upload-lesson.js')); ?>"></script>

				<!-- Summernote JS - CDN Link -->
				<script src="<?php echo e(asset('common/js/summernote/summernote-lite.min.js')); ?>"></script>
				<script>
								$(document).ready(function() {
												// $('#lecture_resources').select2();

												$('.select2').select2();
												$("#summernote").summernote({
																dialogsInBody: true
												});
												$('.dropdown-toggle').dropdown();
								});
				</script>
				<!-- //Summernote JS - CDN Link -->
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

<?php echo $__env->make('layouts.instructor', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/obaid/lms2/lms-backend/resources/views/instructor/course/upload-lecture.blade.php ENDPATH**/ ?>