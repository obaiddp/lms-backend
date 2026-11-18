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

<?php $__env->startSection('header-new'); ?>
				<div class="page-banner-content text-center"
									style="margin-top: 20px; margin-bottom: 20px;">
								<h4 class="pb-15"> <?php echo e(__('Upload Self Learning Course')); ?> </h4>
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
																																<li id="quiz"><strong><?php echo e(__('Quiz')); ?></strong></li>
																																<li id="assignment"><strong><?php echo e(__('Assignment')); ?></strong></li>
																																<li id="personal"><strong><?php echo e(__('Content')); ?></strong></li>
																																<li id="instructor"><strong><?php echo e(__('Instructors')); ?></strong></li>
																																<li id="confirm"><strong><?php echo e(__('Submit process')); ?></strong></li>
																												</ul>

																												<div class="upload-course-step-item upload-course-overview-step-item">
																																<!-- Upload Course Overview-2 start -->

																																<?php if(auth()->user()->role == 2): ?>
																																				<form method="POST"
																																										action="<?php echo e(route('course.update.category', [$course->uuid])); ?>"
																																										enctype="multipart/form-data"
																																										class="row g-3 needs-validation"
																																										novalidate>
																																				<?php elseif(auth()->user()->role == 1): ?>
																																								<form method="POST"
																																														action="<?php echo e(route('admin.course.update.category', [$course->uuid])); ?>"
																																														enctype="multipart/form-data"
																																														class="row g-3 needs-validation"
																																														novalidate>
																																<?php endif; ?>
																																<?php echo csrf_field(); ?>
																																<div id="upload-course-overview-2">
																																				<div class="row">
																																								<div class="col-md-6">
																																												<div class="upload-course-item-block-title mb-3">
																																																<h6 class="font-20"><?php echo e(__('Category & Tags')); ?></h6>
																																												</div>
																																												<div class="row">
																																																<div class="col-md-6 mb-30">
																																																				<label
																																																											class="label-text-title color-heading font-medium font-16 mb-3"><?php echo e(__('Course Category')); ?>

																																																				</label>
																																																				<select name="category_id"
																																																												id="category_id"
																																																												class="form-select"
																																																												required>
																																																								<option value=""><?php echo e(__('Select Category')); ?></option>
																																																								<?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
																																																												<option value="<?php echo e($category->id); ?>"
																																																																				<?php if(old('category_id')): ?> <?php echo e(old('category_id') == $category->id ? 'selected' : ''); ?> <?php else: ?>
                                                            <?php echo e($course->category_id == $category->id ? 'selected' : ''); ?> <?php endif; ?>>
																																																																<?php echo e($category->name); ?></option>
																																																								<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
																																																				</select>
																																																				<?php if($errors->has('category_id')): ?>
																																																								<span class="text-danger"><i
																																																															class="fas fa-exclamation-triangle"></i>
																																																												<?php echo e($errors->first('category_id')); ?></span>
																																																				<?php endif; ?>
																																																</div>
																																																<div class="col-md-6 mb-30">
																																																				<label
																																																											class="label-text-title color-heading font-medium font-16 mb-3"><?php echo e(__('Course Subcategory')); ?>

																																																				</label>
																																																				<select name="subcategory_id"
																																																												id="subcategory_id"
																																																												class="form-select"
																																																												required>
																																																								<option value=""><?php echo e(__('Select Subcategory')); ?></option>
																																																								<?php $__currentLoopData = $subcategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subcategory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
																																																												<option value="<?php echo e($subcategory->id); ?>"
																																																																				<?php echo e($subcategory->id == $course->subcategory_id ? 'selected' : ''); ?>>
																																																																<?php echo e($subcategory->name); ?></option>
																																																								<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
																																																				</select>

																																																				<?php if($errors->has('subcategory_id')): ?>
																																																								<span class="text-danger"><i
																																																															class="fas fa-exclamation-triangle"></i>
																																																												<?php echo e($errors->first('subcategory_id')); ?></span>
																																																				<?php endif; ?>
																																																</div>
																																												</div>
																																												<div class="row">
																																																<div class="col-md-12 mb-30">
																																																				<label
																																																											class="label-text-title color-heading font-medium font-16 mb-3"><?php echo e(__('Tags')); ?>

																																																				</label>
																																																				<select name="tag[]"
																																																												class="select2"
																																																												multiple>
																																																								<?php $__currentLoopData = $tags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
																																																												<option value="<?php echo e($tag->id); ?>"
																																																																				<?php if(in_array($tag->id, $selected_tags)): ?> selected <?php endif; ?>>
																																																																<?php echo e($tag->name); ?></option>
																																																								<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
																																																				</select>
																																																				<?php if($errors->has('tag')): ?>
																																																								<span class="text-danger"><i
																																																															class="fas fa-exclamation-triangle"></i>
																																																												<?php echo e($errors->first('tag')); ?></span>
																																																				<?php endif; ?>
																																																</div>
																																												</div>
																																												<div class="upload-course-item-block-title mb-3">
																																																<h6 class="font-20"><?php echo e(__('Pricing')); ?></h6>
																																												</div>
																																												<div class="row">
																																																<div class="col-md-6 mb-30">
																																																				<label
																																																											class="label-text-title color-heading font-medium font-16 mb-3"><?php echo e(__('Course Price')); ?>

																																																								<span class="cursor tooltip-show-btn share-referral-big-btn primary-btn get-referral-btn border-0"
																																																														data-toggle="popover"
																																																														data-bs-placement="bottom"
																																																														data-bs-content="">
																																																												!
																																																								</span>
																																																				</label>
																																																				<input type="number"
																																																											name="price"
																																																											value="<?php echo e($course->price == '0' ? '' : $course->price); ?>"
																																																											min="1"
																																																											maxlength="11"
																																																											class="form-control price"
																																																											placeholder="price"
																																																											required="required">

																																																				<?php if($errors->has('price')): ?>
																																																								<span class="text-danger"><i
																																																															class="fas fa-exclamation-triangle"></i>
																																																												<?php echo e($errors->first('price')); ?></span>
																																																				<?php endif; ?>
																																																</div>
																																																<div class="col-md-6 mb-30">
																																																				<label
																																																											class="label-text-title color-heading font-medium font-16 mb-3"><?php echo e(__('Old Price')); ?>

																																																								<span class="cursor tooltip-show-btn share-referral-big-btn primary-btn get-referral-btn border-0"
																																																														data-toggle="popover"
																																																														data-bs-placement="bottom"
																																																														data-bs-content="">
																																																												!
																																																								</span>
																																																				</label>
																																																				<input type="number"
																																																											name="old_price"
																																																											value="<?php echo e($course->old_price == '0' ? '' : $course->old_price); ?>"
																																																											min="1"
																																																											maxlength="11"
																																																											class="form-control old_price"
																																																											placeholder="Old Price"
																																																											required="required">

																																																				<?php if($errors->has('old_price')): ?>
																																																								<span class="text-danger"><i
																																																															class="fas fa-exclamation-triangle"></i>
																																																												<?php echo e($errors->first('old_price')); ?></span>
																																																				<?php endif; ?>
																																																</div>
																																												</div>
																																												<div class="row align-items-center">
																																																<div class="col-12">
																																																				<label
																																																											class="label-text-title color-heading font-medium font-16 mb-3"><?php echo e(__('Course Thumbnail')); ?>

																																																								<span class="cursor tooltip-show-btn share-referral-big-btn primary-btn get-referral-btn border-0"
																																																														data-toggle="popover"
																																																														data-bs-placement="bottom"
																																																														data-bs-content="">
																																																												!
																																																								</span>
																																																				</label>
																																																</div>
																																																<div class="col-md-6 mb-30">
																																																				<div class="upload-img-box mt-3 height-200">
																																																								<?php if($course->image): ?>
																																																												<img src="<?php echo e(getImageFile($course->image)); ?>">
																																																								<?php else: ?>
																																																												<img src="">
																																																								<?php endif; ?>
																																																								<input type="file"
																																																															name="image"
																																																															id="image"
																																																															accept="image/*"
																																																															onchange="previewFile(this)"
																																																															<?php if(!$course->image): ?> required <?php endif; ?>>
																																																								<div class="upload-img-box-icon">
																																																												<i class="fa fa-camera"></i>
																																																												<p class="m-0"><?php echo e(__('Image')); ?></p>
																																																								</div>
																																																				</div>
																																																				<?php if($errors->has('image')): ?>
																																																								<span class="text-danger"><i
																																																															class="fas fa-exclamation-triangle"></i>
																																																												<?php echo e($errors->first('image')); ?></span>
																																																				<?php endif; ?>
																																																</div>
																																																<div class="col-md-6 mb-30">
																																																				<p class="font-14 color-gray">
																																																								<?php echo e(__('Recomended image format & size')); ?>:
																																																								575px X 450px (1MB)</p>
																																																				<p class="font-14 color-gray"><?php echo e(__('Accepted image filetype')); ?>:
																																																								jpg,
																																																								jpeg, png</p>
																																																</div>
																																												</div>
																																								</div>
																																								<div class="col-md-6">
																																												<div class="upload-course-item-block-title mb-3">
																																																<h6 class="font-20"><?php echo e(__('Learners Accessibility & Others')); ?></h6>
																																												</div>
																																												<div class="row">
																																																<div class="col-md-12 mb-30">
																																																				<label
																																																											class="label-text-title color-heading font-medium font-16 mb-3"><?php echo e(__('Request course as')); ?>

																																																				</label>
																																																				<select name="status"
																																																												class="form-select status"
																																																												required>
																																																								<?php
																																																												$status = old('status', $course->status);
																																																								?>
																																																								<option value="<?php echo e(STATUS_UPCOMING_REQUEST); ?>"
																																																																<?php echo e(in_array($status, [STATUS_UPCOMING_REQUEST, STATUS_UPCOMING_APPROVED]) ? 'selected' : ''); ?>>
																																																												<?php echo e(__('Upcoming')); ?></option>
																																																								<option value="<?php echo e(STATUS_APPROVED); ?>"
																																																																<?php echo e(in_array($status, [STATUS_APPROVED, STATUS_REJECTED, STATUS_HOLD, STATUS_SUSPENDED, STATUS_DELETED]) ? 'selected' : ''); ?>>
																																																												<?php echo e(__('Publish')); ?></option>
																																																				</select>
																																																				<div class="form-text">
																																																								<?php echo e(__('If you select as upcoming then it will be show as upcoming in frontend after approval.')); ?>

																																																				</div>
																																																</div>
																																																<div class="col-md-12 mb-30">
																																																				<label
																																																											class="label-text-title color-heading font-medium font-16 mb-3"><?php echo e(__('Course Access Period')); ?>

																																																				</label>
																																																				<input type="number"
																																																											name="access_period"
																																																											value="<?php echo e(old('access_period', $course->access_period)); ?>"
																																																											min="0"
																																																											class="form-control"
																																																											placeholder="<?php echo e(__('If there is no expiry duration, leave the field blank.')); ?> ">

																																																				<?php if($errors->has('access_period')): ?>
																																																								<span class="text-danger"><i
																																																															class="fas fa-exclamation-triangle"></i>
																																																												<?php echo e($errors->first('access_period')); ?></span>
																																																				<?php endif; ?>
																																																				<div class="form-text">
																																																								<?php echo e(__('Enrollment will expire after this number of days. Set 0 for no expiration')); ?>

																																																				</div>
																																																</div>
																																																
																																																<div class="col-md-6 mb-30">
																																																				<label
																																																											class="label-text-title color-heading font-medium font-16 mb-3"><?php echo e(__('Drip Content')); ?>

																																																				</label>
																																																				<select name="drip_content"
																																																												class="form-select drip_content"
																																																												required>
																																																								<option value="<?php echo e(DRIP_SHOW_ALL); ?>"
																																																																<?php echo e(old('drip_content', $course->drip_content) == DRIP_SHOW_ALL ? 'selected' : ''); ?>>
																																																												<?php echo e(dripType(DRIP_SHOW_ALL)); ?></option>
																																																								<option value="<?php echo e(DRIP_SEQUENCE); ?>"
																																																																<?php echo e(old('drip_content', $course->drip_content) == DRIP_SEQUENCE ? 'selected' : ''); ?>>
																																																												<?php echo e(dripType(DRIP_SEQUENCE)); ?></option>
																																																								<option value="<?php echo e(DRIP_AFTER_DAY); ?>"
																																																																<?php echo e(old('drip_content', $course->drip_content) == DRIP_AFTER_DAY ? 'selected' : ''); ?>>
																																																												<?php echo e(dripType(DRIP_AFTER_DAY)); ?></option>
																																																								<option value="<?php echo e(DRIP_UNLOCK_DATE); ?>"
																																																																<?php echo e(old('drip_content', $course->drip_content) == DRIP_UNLOCK_DATE ? 'selected' : ''); ?>>
																																																												<?php echo e(dripType(DRIP_UNLOCK_DATE)); ?></option>
																																																								<option value="<?php echo e(DRIP_PRE_IDS); ?>"
																																																																<?php echo e(old('drip_content', $course->drip_content) == DRIP_PRE_IDS ? 'selected' : ''); ?>>
																																																												<?php echo e(dripType(DRIP_PRE_IDS)); ?></option>
																																																				</select>
																																																				<div id="drip-help-text-<?php echo e(DRIP_SHOW_ALL); ?>"
																																																									class="d-none drip-help-text form-text">
																																																								<?php echo e(dripTypeHelpText(DRIP_SHOW_ALL)); ?>

																																																				</div>
																																																				<div id="drip-help-text-<?php echo e(DRIP_SEQUENCE); ?>"
																																																									class="d-none drip-help-text form-text">
																																																								<?php echo e(dripTypeHelpText(DRIP_SEQUENCE)); ?>

																																																				</div>
																																																				<div id="drip-help-text-<?php echo e(DRIP_AFTER_DAY); ?>"
																																																									class="d-none drip-help-text form-text">
																																																								<?php echo e(dripTypeHelpText(DRIP_AFTER_DAY)); ?>

																																																				</div>
																																																				<div id="drip-help-text-<?php echo e(DRIP_UNLOCK_DATE); ?>"
																																																									class="d-none drip-help-text form-text">
																																																								<?php echo e(dripTypeHelpText(DRIP_UNLOCK_DATE)); ?>

																																																				</div>
																																																				<div id="drip-help-text-<?php echo e(DRIP_PRE_IDS); ?>"
																																																									class="d-none drip-help-text form-text">
																																																								<?php echo e(dripTypeHelpText(DRIP_PRE_IDS)); ?>

																																																				</div>
																																																</div>
																																																
																																																<div class="col-md-6 mb-30">
																																																				<label
																																																											class="label-text-title color-heading font-medium font-16 mb-3"><?php echo e(__('Learners Accessibility')); ?>

																																																								<span class="cursor tooltip-show-btn share-referral-big-btn primary-btn get-referral-btn border-0"
																																																														data-toggle="popover"
																																																														data-bs-placement="bottom"
																																																														data-bs-content="">
																																																												!
																																																								</span>
																																																				</label>
																																																				<select name="learner_accessibility"
																																																												class="form-select learner_accessibility"
																																																												required>
																																																								<option value=""><?php echo e(__('Select Option')); ?></option>
																																																								<option value="paid"
																																																																<?php if(old('learner_accessibility')): ?> <?php echo e(old('learner_accessibility') == 'paid' ? 'selected' : ''); ?>

                                                            <?php else: ?> <?php echo e($course->learner_accessibility == 'paid' ? 'selected' : ''); ?> <?php endif; ?>>
																																																												<?php echo e(__('Paid')); ?></option>
																																																								<option value="free"
																																																																<?php if(old('learner_accessibility')): ?> <?php echo e(old('learner_accessibility') == 'free' ? 'selected' : ''); ?>

                                                            <?php else: ?> <?php echo e($course->learner_accessibility == 'free' ? 'selected' : ''); ?> <?php endif; ?>>
																																																												<?php echo e(__('Free')); ?></option>
																																																				</select>
																																																</div>
																																												</div>
																																												<div class="row">
																																																<div class="col-md-6 mb-30">
																																																				<label
																																																											class="label-text-title color-heading font-medium font-16 mb-3"><?php echo e(__('Language')); ?>

																																																								<span class="cursor tooltip-show-btn share-referral-big-btn primary-btn get-referral-btn border-0"
																																																														data-toggle="popover"
																																																														data-bs-placement="bottom"
																																																														data-bs-content="">
																																																												!
																																																								</span>
																																																				</label>
																																																				<select name="course_language_id"
																																																												id="course_language_id"
																																																												class="form-select"
																																																												required>
																																																								<option value="">Select Language</option>
																																																								<?php $__currentLoopData = $course_languages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course_language): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
																																																												<option value="<?php echo e($course_language->id); ?>"
																																																																				<?php if(old('course_language_id')): ?> <?php echo e(old('course_language_id') == $course_language->id ? 'selected' : ''); ?> <?php else: ?> <?php echo e($course->course_language_id == $course_language->id ? 'selected' : ''); ?> <?php endif; ?>>
																																																																<?php echo e($course_language->name); ?></option>
																																																								<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
																																																				</select>
																																																				<?php if($errors->has('course_language_id')): ?>
																																																								<span class="text-danger"><i
																																																															class="fas fa-exclamation-triangle"></i>
																																																												<?php echo e($errors->first('course_language_id')); ?></span>
																																																				<?php endif; ?>
																																																</div>
																																																<div class="col-md-6 mb-30">
																																																				<label
																																																											class="label-text-title color-heading font-medium font-16 mb-3"><?php echo e(__('Difficulty Level')); ?>

																																																								<span class="cursor tooltip-show-btn share-referral-big-btn primary-btn get-referral-btn border-0"
																																																														data-toggle="popover"
																																																														data-bs-placement="bottom"
																																																														data-bs-content="">
																																																												!
																																																								</span>
																																																				</label>
																																																				<select name="difficulty_level_id"
																																																												id="difficulty_level_id"
																																																												class="form-select"
																																																												required>
																																																								<option value=""><?php echo e(__('Select Difficulty Level')); ?>

																																																								</option>
																																																								<?php $__currentLoopData = $difficulty_levels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $difficulty_level): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
																																																												<option value="<?php echo e($difficulty_level->id); ?>"
																																																																				<?php if(old('difficulty_level_id')): ?> <?php echo e(old('difficulty_level_id') == $difficulty_level->id ? 'selected' : ''); ?> <?php else: ?> <?php echo e($course->difficulty_level_id == $difficulty_level->id ? 'selected' : ''); ?> <?php endif; ?>>
																																																																<?php echo e($difficulty_level->name); ?></option>
																																																								<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
																																																				</select>

																																																				<?php if($errors->has('difficulty_level_id')): ?>
																																																								<span class="text-danger"><i
																																																															class="fas fa-exclamation-triangle"></i>
																																																												<?php echo e($errors->first('difficulty_level_id')); ?></span>
																																																				<?php endif; ?>

																																																</div>
																																												</div>
																																												<div class="row">
																																														<div class="col-md-6 mb-30">
																																															
																																																<label><?php echo e(__('Classes')); ?> <span class="text-danger"></span></label>
																																																<input type="number" name="classes" value="<?php echo e($course->classes); ?>" placeholder="<?php echo e(__('Classes')); ?>" class="form-control">
																																																<?php if($errors->has('classes')): ?>
																																																	<span class="text-danger"><i class="fas fa-exclamation-triangle"></i> <?php echo e($errors->first('classes')); ?></span>
																																																<?php endif; ?>
																																															
																																														</div>

																																														<div class="col-md-6 mb-30">
																																															
																																															<label><?php echo e(__('Duration')); ?> <span class="text-danger"></span></label>
																																															<input type="number" name="duration" value="<?php echo e($course->duration); ?>" placeholder="<?php echo e(__('Duration')); ?>" class="form-control">
																																															<?php if($errors->has('duration')): ?>
																																																<span class="text-danger"><i class="fas fa-exclamation-triangle"></i> <?php echo e($errors->first('duration')); ?></span>
																																															<?php endif; ?>
																																														
																																													</div>
																																												</div>
																																												<div class="row">
																																													<div class="col-md-12 mb-30">
																																														<label><?php echo e(__('Duration Type')); ?> <span class="text-danger"></span></label>
																																														<br>
																																														<input type="radio"
																																														checked
																																														<?php echo e($course->duration_type == 1 ? 'checked' : ''); ?>

																																														id="1"
																																														name="duration_type"
																																														value="1">
																																														<label for="1"><?php echo e(__('Hours')); ?></label>
																																				
																																				
																																				
																																														<input style="margin-left: 5px" type="radio"
																																													  
																																														<?php echo e($course->duration_type == 2 ? 'checked' : ''); ?>

																																														id="2"
																																														name="duration_type"
																																														value="2">
																																														<label for="1"><?php echo e(__('Days')); ?></label>
																																				
																																													  
																																				
																																														<input style="margin-left: 5px" type="radio"
																																													 
																																														<?php echo e($course->duration_type == 3 ? 'checked' : ''); ?>

																																														id="3"
																																														name="duration_type"
																																														value="3">
																																														<label for="1"><?php echo e(__('Months')); ?></label>
																																													</div>
																																												</div>
																																												<div class="row align-items-center">
																																																<div class="col-md-6 pe-0">
																																																				<div class="col-12">
																																																								<label
																																																															class="label-text-title color-heading font-medium font-16 mb-3"><?php echo e(__('Course Introduction Video')); ?>

																																																												(<?php echo e(__('Optional')); ?>)</label>
																																																				</div>
																																																				<div class="col-md-12 mb-30">
																																																								<input type="radio"
																																																															<?php echo e($course->intro_video_check == 1 ? 'checked' : ''); ?>

																																																															id="video_check"
																																																															class="intro_video_check"
																																																															name="intro_video_check"
																																																															value="1">
																																																								<label for="video_check"><?php echo e(__('Video Upload')); ?></label><br>
																																																								<input type="radio"
																																																															<?php echo e($course->intro_video_check == 2 ? 'checked' : ''); ?>

																																																															id="youtube_check"
																																																															class="intro_video_check"
																																																															name="intro_video_check"
																																																															value="2">
																																																								<label for="youtube_check"><?php echo e(__('Youtube Video')); ?>

																																																												(<?php echo e(__('write only video Id')); ?>)</label><br>
																																																				</div>
																																																</div>
																																																<div class="col-md-6">
																																																				<div class="col-md-12 mb-30">
																																																								<input type="file"
																																																															name="video"
																																																															id="video"
																																																															accept="video/mp4"
																																																															class="form-control d-none">
																																																								<input type="text"
																																																															name="youtube_video_id"
																																																															id="youtube_video_id"
																																																															placeholder="<?php echo e(__('Type your youtube video ID')); ?>"
																																																															value="<?php echo e($course->youtube_video_id); ?>"
																																																															class="form-control d-none">
																																																				</div>
																																																				<?php if($course->video): ?>
																																																								<div class="col-md-12 mb-30 d-none videoSource">
																																																												<div class="video-player-area ">
																																																																<video id="player"
																																																																							playsinline
																																																																							controls
																																																																							data-poster="<?php echo e(getImageFile(@$course->image)); ?>"
																																																																							controlsList="nodownload">
																																																																				<source src="<?php echo e(getVideoFile(@$course->video)); ?>"
																																																																												type="video/mp4">
																																																																</video>
																																																												</div>
																																																								</div>
																																																				<?php endif; ?>
																																																				<?php if($course->youtube_video_id): ?>
																																																								<div class="col-md-12 mb-30 d-none videoSourceYoutube">
																																																												<div class="video-player-area ">
																																																																<div class="plyr__video-embed"
																																																																					id="playerVideoYoutube">
																																																																				<iframe src="https://www.youtube.com/embed/<?php echo e(@$course->youtube_video_id); ?>"
																																																																												allowfullscreen
																																																																												allowtransparency
																																																																												allow="autoplay">
																																																																				</iframe>
																																																																</div>
																																																												</div>
																																																								</div>
																																																				<?php endif; ?>
																																																				<?php if($errors->has('video')): ?>
																																																								<span class="text-danger"><i
																																																															class="fas fa-exclamation-triangle"></i>
																																																												<?php echo e($errors->first('video')); ?></span>
																																																				<?php endif; ?>
																																																</div>
																																												</div>
																																								</div>
																																				</div>
																																				<div class="stepper-action-btns d-flex justify-content-end p-0 mr-0">
																																								<?php if(auth()->user()->role == 2): ?>
																																												<a href="<?php echo e(route('instructor.course.edit', [$course->uuid, 'step=overview'])); ?>"
																																															class="theme-btn theme-button3 show-last-phase-back-btn"><?php echo e(__('Back')); ?></a>
																																								<?php elseif(auth()->user()->role == 1): ?>
																																												<a href="<?php echo e(route('admin.course.edit', [$course->uuid, 'step=overview'])); ?>"
																																															class="theme-btn theme-button3 show-last-phase-back-btn"><?php echo e(__('Back')); ?></a>
																																								<?php endif; ?>
																																								<button style="width: max-content !important; border-radius: 0.4rem !important;"
																																																type="submit"
																																																class="theme-btn default-hover-btn theme-button1"><?php echo e(__('Save
																																																                                            and continue')); ?></button>
																																				</div>
																																</div>
																																</form>
																																<!-- Upload Course Overview-2 end -->
																												</div>
																								</div>
																				</div>
																</div>
												</div>
								</div>
				</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('style'); ?>
				<link rel="stylesheet"
										href="<?php echo e(asset('common/css/select2.css')); ?>">
				<link rel="stylesheet"
										href="<?php echo e(asset('frontend/assets/css/custom/img-view.css')); ?>">
				<!-- Video Player css -->
				<link rel="stylesheet"
										href="<?php echo e(asset('frontend/assets/vendor/video-player/plyr.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startPush('script'); ?>
				<script src="<?php echo e(asset('common/js/select2.min.js')); ?>"></script>
				<script src="<?php echo e(asset('frontend/assets/js/custom/img-view.js')); ?>"></script>
				<script src="<?php echo e(asset('frontend/assets/js/custom/upload-course.js')); ?>"></script>

				<!-- Video Player js -->
				<script src="<?php echo e(asset('frontend/assets/vendor/video-player/plyr.js')); ?>"></script>
				<script>
								const zai_player1 = new Plyr('#playerVideoYoutube');
				</script>
				<!-- Video Player js -->

				<script>
								"use strict"
								$(function() {
												var intro_video_check = "<?php echo e($course->intro_video_check); ?>";
												console.log(intro_video_check)
												introVideoCheck(intro_video_check);
								})
								$(".intro_video_check").click(function() {
												var intro_video_check = $("input[name='intro_video_check']:checked").val();
												introVideoCheck(intro_video_check);
								});

								function introVideoCheck(intro_video_check) {
												if (intro_video_check == 1) {
																$('#video').removeClass('d-none');
																$('.videoSource').removeClass('d-none');
																$('.videoSourceYoutube').addClass('d-none');
																$('#youtube_video_id').addClass('d-none');
												}

												if (intro_video_check == 2) {
																$('#video').addClass('d-none');
																$('.videoSource').addClass('d-none');
																$('.videoSourceYoutube').removeClass('d-none');
																$('#youtube_video_id').removeClass('d-none');
												}
								}


								$(document).on('change', ':input[name=drip_content]', function() {
												let dripValue = $(':input[name=drip_content]').val();
												$('.drip-help-text').addClass('d-none');
												$('#drip-help-text-' + dripValue).removeClass('d-none');
								});

								$(':input[name=drip_content]').trigger('change');
				</script>

				<!-- Video Player js -->
				<script src="<?php echo e(asset('frontend/assets/vendor/video-player/plyr.js')); ?>"></script>
				<script>
								const aysha_player = new Plyr('#player');
								const aysha_player2 = new Plyr('#youtubePlayer');
				</script>
				<!-- Video Player js -->
<?php $__env->stopPush(); ?>
<style>
				.close-btn-add-course {
								position: absolute;
								top: 1rem !important;
								right: 0.4rem !important;
								width: 3rem !important;
				}

				a.close-btn2-add-course.default-delete-btn-red.default-hover-btn {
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

<?php echo $__env->make('layouts.instructor', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/obaid/lms2/lms-backend/resources/views/instructor/course/edit-category.blade.php ENDPATH**/ ?>