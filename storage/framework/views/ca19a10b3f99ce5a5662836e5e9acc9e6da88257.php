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

																																				<?php if($course->lessons->count() > 0): ?>
																																								<!-- Upload Course Video-2 start -->

																																								<div id="upload-course-video-2">
																																												<div class="upload-course-item-block course-overview-step1 radius-8">
																																																<div class="upload-course-item-block-title mb-3">
																																																				<p class="color-para">Section list of <span
																																																														class="color-heading">“<?php echo e($course->title); ?>”</span></p>
																																																</div>
																																																<?php if($course->lectures->count() > 0): ?>
																																																				<div id="upload-course-video-6"
																																																									class="upload-course-video-6">
																																																								<div class="accordion mb-30"
																																																													id="video-upload-done-phase">
																																																												<?php $__currentLoopData = $course->lessons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $lesson): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
																																																																<div class="accordion-item video-upload-final-item mb-2">
																																																																				<div class="accordion-header mb-0"
																																																																									id="headingOne">
																																																																								<button class="accordion-button upload-introduction-title-box d-flex align-items-center justify-content-between"
																																																																																type="button"
																																																																																data-bs-toggle="collapse"
																																																																																data-bs-target="#collapse<?php echo e($key); ?>"
																																																																																aria-expanded="true"
																																																																																aria-controls="collapse<?php echo e($key); ?>">
																																																																												<span
																																																																																		class="font-16 ps-4"><?php echo e($lesson->name); ?></span>
																																																																												<span
																																																																																		class="d-flex upload-course-video-6-duration-count">
																																																																																		<span class="upload-course-duration-text font-14 color-para font-medium">
																																																																																			<span class="iconify" data-icon="octicon:device-desktop-24"></span>
																																																																																			
																																																																																			<?php echo e(__('Lectures')); ?> 
																																																																																			<span class="color-heading">(<?php echo e($lesson->lectures->count()); ?>)</span>
																																																																																		</span>
																																																																																
																																																																												</span>
																																																																								</button>
																																																																				</div>
																																																																				<div id="collapse<?php echo e($key); ?>"
																																																																									class="accordion-collapse collapse <?php echo e($key == 0 ? 'show' : ''); ?> "
																																																																									aria-labelledby="heading<?php echo e($key); ?>"
																																																																									data-bs-parent="#video-upload-done-phase">
																																																																								<div class="accordion-body">
																																																																												<?php $__empty_1 = true; $__currentLoopData = $lesson->lectures; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lecture): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
																																																																																<div
																																																																																					class="main-upload-video-processing-item removable-item">

																																																																																				<div
																																																																																									class="main-upload-video-processing-img-wrap-edit-img">

																																																																																								
																																																																																								<?php if($lecture->resource?->type == 'Video' && ($lecture->resource?->file_extension) && ($lecture->resource?->file_name)): ?>
																																																																																												<a target="_blank"
																																																																																															href="<?php echo e(route('admin.resource.viewfull', ['file_ext' => $lecture->resource->file_extension, 'file_path' => $lecture->resource->file_name])); ?>"
																																																																																															class="lecturePdf edit-lecture-preview-show d-flex align-items-center justify-content-between color-heading font-medium font-16 mb-3"
																																																																																															title="View Lecture">
																																																																																																<div
																																																																																																					class="d-flex flex-grow-1">
																																																																																																				<div><img src="<?php echo e(asset('frontend/assets/img/courses-img/play.svg')); ?>"
																																																																																																													alt="play">
																																																																																																				</div>
																																																																																																				<div
																																																																																																									class="font-medium font-16 lecture-edit-title">
																																																																																																								<?php echo e($lecture->title); ?>

																																																																																																				</div>
																																																																																																</div>

																																																																																												</a>
																																																																																										
                                                                                                																																																												</div>
                                                                                            																																																																				
																																																																																								<?php elseif($lecture->resource?->type == 'Youtube'): ?>
																																																																																												<a target="_blank"
																																																																																															href="<?php echo e(route('admin.resource.viewfullother', ['resource_id' => $lecture->resource->id])); ?>"
																																																																																															class="lecturePdf edit-lecture-preview-show d-flex align-items-center justify-content-between color-heading font-medium font-16 mb-3"
																																																																																															title="View Lecture">
																																																																																																<div
																																																																																																					class="d-flex flex-grow-1">
																																																																																																				<div><img src="<?php echo e(asset('frontend/assets/img/courses-img/play.svg')); ?>"
																																																																																																													alt="play">
																																																																																																				</div>
																																																																																																				<div
																																																																																																									class="font-medium font-16 lecture-edit-title">
																																																																																																								<?php echo e($lecture->title); ?>

																																																																																																				</div>
																																																																																																</div>

																																																																																												</a>
																																																																																												
																																																																																								<?php elseif($lecture->resource?->type == 'Text'): ?>
																																																																																												<a target="_blank"
																																																																																															href="<?php echo e(route('admin.resource.viewfullother', ['resource_id' => $lecture->resource->id])); ?>"
																																																																																															class="lecturePdf edit-lecture-preview-show d-flex align-items-center justify-content-between color-heading font-medium font-16 mb-3"
																																																																																															title="View Lecture">
																																																																																																<div
																																																																																																					class="d-flex flex-grow-1">
																																																																																																				<div><img src="<?php echo e(asset('frontend/assets/img/courses-img/text.svg')); ?>"
																																																																																																													alt="text">
																																																																																																				</div>
																																																																																																				<div
																																																																																																									class="font-medium font-16 lecture-edit-title">
																																																																																																								<?php echo e($lecture->title); ?>

																																																																																																				</div>
																																																																																																</div>

																																																																																												</a>
																																																																																												
																																																																																								<?php elseif($lecture->resource?->type == 'Image' && ($lecture->resource?->file_extension) && ($lecture->resource?->file_name)): ?>
																																																																																												<a target="_blank"
																																																																																															href="<?php echo e(route('admin.resource.viewfull', ['file_ext' => $lecture->resource->file_extension, 'file_path' => $lecture->resource->file_name])); ?>"
																																																																																															class="lecturePdf edit-lecture-preview-show d-flex align-items-center justify-content-between color-heading font-medium font-16 mb-3"
																																																																																															title="View Lecture">
																																																																																																<div
																																																																																																					class="d-flex flex-grow-1">
																																																																																																				<div><img src="<?php echo e(asset('frontend/assets/img/courses-img/preview-image.svg')); ?>"
																																																																																																													alt="image">
																																																																																																				</div>
																																																																																																				<div
																																																																																																									class="font-medium font-16 lecture-edit-title">
																																																																																																								<?php echo e($lecture->title); ?>

																																																																																																				</div>
																																																																																																</div>

																																																																																												</a>

																																																																																											
																																																																																								<?php elseif($lecture->resource?->type == 'PDF' && ($lecture->resource?->file_extension) && ($lecture->resource?->file_name)): ?>
																																																																																												<a target="_blank"
																																																																																															href="<?php echo e(route('admin.resource.viewfull', ['file_ext' => $lecture->resource->file_extension, 'file_path' => $lecture->resource->file_name])); ?>"
																																																																																															class="lecturePdf edit-lecture-preview-show d-flex align-items-center justify-content-between color-heading font-medium font-16 mb-3"
																																																																																															title="View Lecture">
																																																																																																<div
																																																																																																					class="d-flex flex-grow-1">
																																																																																																				<div><img src="<?php echo e(asset('frontend/assets/img/courses-img/file-pdf.svg')); ?>"
																																																																																																													alt="PDF">
																																																																																																				</div>
																																																																																																				<div
																																																																																																									class="font-medium font-16 lecture-edit-title">
																																																																																																								<?php echo e($lecture->title); ?>

																																																																																																				</div>
																																																																																																</div>

																																																																																												</a>

																																																																																											
																																																																																								<?php elseif($lecture->resource?->type == 'Slide Document' && ($lecture->resource?->file_extension) && ($lecture->resource?->file_name)): ?>
																																																																																												
																																																																																												<a target="_blank"
																																																																																															href="<?php echo e(route('admin.resource.viewfull', ['file_ext' => $lecture->resource->file_extension, 'file_path' => $lecture->resource->file_name])); ?>"
																																																																																															class="lecturePdf edit-lecture-preview-show d-flex align-items-center justify-content-between color-heading font-medium font-16 mb-3"
																																																																																															title="View Lecture">
																																																																																																<div
																																																																																																					class="d-flex flex-grow-1">
																																																																																																				<div><img src="<?php echo e(asset('frontend/assets/img/courses-img/slide-preview.svg')); ?>"
																																																																																																													alt="Slide Doc">
																																																																																																				</div>
																																																																																																				<div
																																																																																																									class="font-medium font-16 lecture-edit-title">
																																																																																																								<?php echo e($lecture->title); ?>

																																																																																																				</div>
																																																																																																</div>

																																																																																												</a>

																																																																																											
																																																																																								<?php elseif($lecture->resource?->type == 'Audio' && ($lecture->resource?->file_extension) && ($lecture->resource?->file_name)): ?>
																																																																																												<a target="_blank"
																																																																																															href="<?php echo e(route('admin.resource.viewfull', ['file_ext' => $lecture->resource->file_extension, 'file_path' => $lecture->resource->file_name])); ?>"
																																																																																															class="lecturePdf edit-lecture-preview-show d-flex align-items-center justify-content-between color-heading font-medium font-16 mb-3"
																																																																																															title="View Lecture">
																																																																																																<div
																																																																																																					class="d-flex flex-grow-1">
																																																																																																				<div>
																																																																																																								<img src="<?php echo e(asset('frontend/assets/img/courses-img/preview-audio-o.svg')); ?>"
																																																																																																													alt="play">
																																																																																																				</div>
																																																																																																				<div
																																																																																																									class="font-medium font-16 lecture-edit-title">
																																																																																																								<?php echo e($lecture->title); ?>

																																																																																																				</div>
																																																																																																</div>

																																																																																												</a>

																																																																																												<?php elseif($lecture->quiz_id != null): ?>
                                                                                              
																																																																																												<a target="_blank"  href="<?php echo e(route('admin.exam.view', ['uuid'=>$lecture->quiz?->uuid])); ?>" class="lecturePdf edit-lecture-preview-show d-flex align-items-center justify-content-between color-heading font-medium font-16 mb-3" title="View Lecture">
																																																																																													<div class="d-flex flex-grow-1">
																																																																																														<div>
																																																																																															<img
																																																																																																src="<?php echo e(asset('frontend/assets/img/courses-img/preview-audio-o.svg')); ?>"
																																																																																																alt="play">
																																																																																														</div>
																																																																																														<div class="font-medium font-16 lecture-edit-title"><?php echo e($lecture->title); ?></div>
																																																																																													</div>
																																																																																												  
																																																																																												</a>
																																																																					
																																																																					
																																																																																												<?php elseif($lecture->assignment_id != null): ?>
																																																																																												  
																																																																																												
																																																																																													<div class="d-flex flex-grow-1">
																																																																																														<div>
																																																																																															<img
																																																																																																src="<?php echo e(asset('frontend/assets/img/courses-img/preview-audio-o.svg')); ?>"
																																																																																																alt="play">
																																																																																														</div>
																																																																																														<div class="font-medium font-16 lecture-edit-title"><?php echo e($lecture->title); ?></div>
																																																																																													</div>
																																																																																												  
																																																																																													
																																																																																								<?php endif; ?>

																																																																																				</div>

																																																																																				<div class="d-flex">
																																																																																								<div class="flex-shrink-0">
																																																																																												<div
																																																																																																	class="video-upload-done-phase-action-btns font-14 color-heading text-center font-medium">
																																																																																																<?php if(auth()->user()->role == 2): ?>
																																																																																																				<a href="<?php echo e(route('edit.lecture', [$course->uuid, $lesson->uuid, $lecture->uuid])); ?>"
																																																																																																							type="button"
																																																																																																							class="upload-course-video-edit-btn upload-course-video-main-edit-btn font-14 color-para font-medium bg-transparent border-0 mx-2"><span
																																																																																																														class="iconify"
																																																																																																														data-icon="clarity:note-edit-line"></span><?php echo e(__('Edit')); ?></a>
																																																																																																<?php elseif(auth()->user()->role == 1): ?>
																																																																																																				<?php if($lecture->resource_id != null): ?>
																																																																																																				<a href="<?php echo e(route('admin.edit.lecture', [$course->uuid, $lesson->uuid, $lecture->uuid , $lecture->resource_id])); ?>"
																																																																																																					type="button"
																																																																																																					class="upload-course-video-edit-btn upload-course-video-main-edit-btn font-14 color-para font-medium bg-transparent border-0 mx-2"><span
																																																																																																		 				class="iconify" data-icon="clarity:note-edit-line"></span><?php echo e(__('Edit')); ?></a>
																																																																																																				<?php elseif($lecture->quiz_id != null): ?>
																																																																																																				<a href="<?php echo e(route('admin.edit.quiz.lecture', [$course->uuid, $lesson->uuid, $lecture->uuid , $lecture->quiz_id])); ?>"
																																																																																																					type="button"
																																																																																																					class="upload-course-video-edit-btn upload-course-video-main-edit-btn font-14 color-para font-medium bg-transparent border-0 mx-2"><span
																																																																																																		 				class="iconify" data-icon="clarity:note-edit-line"></span><?php echo e(__('Edit')); ?></a>
																																																																																																				<?php elseif($lecture->assignment_id != null): ?>
																																																																																																					<a href="<?php echo e(route('admin.edit.assignment.lecture', [$course->uuid, $lesson->uuid, $lecture->uuid , $lecture->assignment_id])); ?>"
																																																																																																						type="button"
																																																																																																						class="upload-course-video-edit-btn upload-course-video-main-edit-btn font-14 color-para font-medium bg-transparent border-0 mx-2"><span
																																																																																																							class="iconify" data-icon="clarity:note-edit-line"></span><?php echo e(__('Edit')); ?></a>
																																																																																																				<?php endif; ?>
																																																																																																<?php endif; ?>



																																																																																																<?php if(auth()->user()->role == 2): ?>
																																																																																																				<a href="javascript:void(0);"
																																																																																																							data-url="<?php echo e(route('delete.lecture', [$course->uuid, $lecture->uuid])); ?>"
																																																																																																							class="upload-course-video-edit-btn font-14 color-para font-medium bg-transparent border-0 mx-2 delete"><span
																																																																																																														class="iconify"
																																																																																																														data-icon="ant-design:delete-outlined"></span><?php echo e(__('Delete')); ?></a>
																																																																																																<?php elseif(auth()->user()->role == 1): ?>
																																																																																																				<a href="javascript:void(0);"
																																																																																																							data-url="<?php echo e(route('admin.delete.lecture', [$course->uuid, $lecture->uuid])); ?>"
																																																																																																							class="upload-course-video-edit-btn font-14 color-para font-medium bg-transparent border-0 mx-2 delete"><span
																																																																																																														class="iconify"
																																																																																																														data-icon="ant-design:delete-outlined"></span><?php echo e(__('Delete')); ?></a>
																																																																																																<?php endif; ?>
																																																																																												</div>
																																																																																								</div>
																																																																																				</div>

																																																																																</div>

																																																																												<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
																																																																																<div
																																																																																					class="d-flex justify-content-between align-items-center">

																																																																																				<div
																																																																																									class="upload-introduction-box-content-img">
																																																																																								<img src="<?php echo e(asset('frontend/assets/img/instructor-img/upload-lesson-icon.png')); ?>"
																																																																																													alt="upload">
																																																																																				</div>

																																																																																				<div>
																																																																																								<?php if(auth()->user()->role == 2): ?>
																																																																																												<button type="button"
																																																																																																				data-name="<?php echo e($lesson->name); ?>"
																																																																																																				data-route="<?php echo e(route('lesson.update', [$course->uuid, $lesson->uuid])); ?>"
																																																																																																				class=" upload-course-video-edit-btn font-14 color-para font-medium bg-transparent border-0 editLesson"
																																																																																																				data-bs-toggle="modal"
																																																																																																				data-bs-target="#becomeAnInstructor">
																																																																																																<span class="iconify"
																																																																																																						data-icon="clarity:note-edit-line"></span><?php echo e(__('Edit')); ?>

																																																																																												</button>
																																																																																								<?php elseif(auth()->user()->role == 1): ?>
																																																																																												<button type="button"
																																																																																																				data-name="<?php echo e($lesson->name); ?>"
																																																																																																				data-route="<?php echo e(route('admin.lesson.update', [$course->uuid, $lesson->uuid])); ?>"
																																																																																																				class=" upload-course-video-edit-btn font-14 color-para font-medium bg-transparent border-0 editLesson"
																																																																																																				data-bs-toggle="modal"
																																																																																																				data-bs-target="#becomeAnInstructor">
																																																																																																<span class="iconify"
																																																																																																						data-icon="clarity:note-edit-line"></span><?php echo e(__('Edit')); ?>

																																																																																												</button>
																																																																																								<?php endif; ?>
																																																																																								<?php if(auth()->user()->role == 2): ?>
																																																																																												<button class="upload-course-video-edit-btn font-14 color-para font-medium bg-transparent border-0 deleteItem"
																																																																																																				data-formid="delete_row_form_<?php echo e($lesson->uuid); ?>">
																																																																																																<span class="iconify"
																																																																																																						data-icon="ant-design:delete-outlined"></span><?php echo e(__('Delete')); ?>

																																																																																												</button>
																																																																																								<?php elseif(auth()->user()->role == 1): ?>
																																																																																												<button class="upload-course-video-edit-btn font-14 color-para font-medium bg-transparent border-0 deleteItem"
																																																																																																				data-formid="delete_row_form_<?php echo e($lesson->uuid); ?>">
																																																																																																<span class="iconify"
																																																																																																						data-icon="ant-design:delete-outlined"></span><?php echo e(__('Delete')); ?>

																																																																																												</button>
																																																																																								<?php endif; ?>
																																																																																								<?php if(auth()->user()->role == 2): ?>
																																																																																												<form action="<?php echo e(route('lesson.delete', [$lesson->uuid])); ?>"
																																																																																																		method="post"
																																																																																																		id="delete_row_form_<?php echo e($lesson->uuid); ?>">
																																																																																												<?php elseif(auth()->user()->role == 1): ?>
																																																																																																<form action="<?php echo e(route('admin.lesson.delete', [$lesson->uuid])); ?>"
																																																																																																						method="post"
																																																																																																						id="delete_row_form_<?php echo e($lesson->uuid); ?>">
																																																																																								<?php endif; ?>

																																																																																								<?php echo e(method_field('DELETE')); ?>

																																																																																								<input type="hidden"
																																																																																															name="_token"
																																																																																															value="<?php echo e(csrf_token()); ?>">
																																																																																								</form>
																																																																																				</div>
																																																																																</div>
																																																																												<?php endif; ?>

																																																																												
																																																																												<div class="row">

																																																																																<div class="col">
																																																																																				<div
																																																																																									class="mt-3 lecture-edit-upload-btn">

																																																																																								<?php if(auth()->user()->role == 1): ?>
																																																																																												<a href="<?php echo e(route('admin.upload.lecture', [$course->uuid, $lesson->uuid])); ?>"
																																																																																															class="common-upload-video-btn color-heading font-13 font-medium ms-0 mt-4">
																																																																																																<span class="iconify"
																																																																																																						data-icon="feather:upload-cloud"></span><?php echo e(__('Upload lesson')); ?></a>
																																																																																													
																																																																																												<a href="<?php echo e(route('admin.upload.quiz.lecture', [$course->uuid, $lesson->uuid])); ?>"
																																																																																																							class="common-upload-lesson-btn font-13 font-medium">
																																																																																																							<span class="iconify" data-icon="feather:upload-cloud"></span><?php echo e(__('Upload Quiz')); ?></a>
																																																																																				
																																																																																												<a href="<?php echo e(route('admin.upload.assignment.lecture', [$course->uuid, $lesson->uuid])); ?>"
																																																																																																								class="common-upload-lesson-btn font-13 font-medium">
																																																																																																								<span class="iconify" data-icon="feather:upload-cloud"></span><?php echo e(__('Upload Assignment')); ?></a>
																																																																																								<?php elseif(auth()->user()->role == 2): ?>
																																																																																												<a href="<?php echo e(route('upload.lecture', [$course->uuid, $lesson->uuid])); ?>"
																																																																																															class="common-upload-video-btn color-heading font-13 font-medium ms-0 mt-4">
																																																																																																<span class="iconify"
																																																																																																						data-icon="feather:upload-cloud"></span><?php echo e(__('Upload lesson')); ?></a>
																																																																																								<?php endif; ?>
																																																																																				</div>
																																																																																</div>
																																																																																<?php if(count($lesson->lectures)): ?>
																																																																																				<div class="col">
																																																																																								<div
																																																																																													class="mt-3 lecture-edit-upload-btn text-end">
																																																																																												<?php if(auth()->user()->role == 2): ?>
																																																																																																<button type="button"
																																																																																																								data-name="<?php echo e($lesson->name); ?>"
																																																																																																								data-route="<?php echo e(route('lesson.update', [$course->uuid, $lesson->uuid])); ?>"
																																																																																																								class=" upload-course-video-edit-btn font-14 color-para font-medium bg-transparent border-0 editLesson"
																																																																																																								data-bs-toggle="modal"
																																																																																																								data-bs-target="#becomeAnInstructor">
																																																																																																				<span class="iconify"
																																																																																																										data-icon="clarity:note-edit-line"></span><?php echo e(__('Edit Section')); ?>

																																																																																																</button>
																																																																																												<?php elseif(auth()->user()->role == 1): ?>
																																																																																																<button type="button"
																																																																																																								data-name="<?php echo e($lesson->name); ?>"
																																																																																																								data-route="<?php echo e(route('admin.lesson.update', [$course->uuid, $lesson->uuid])); ?>"
																																																																																																								class=" upload-course-video-edit-btn font-14 color-para font-medium bg-transparent border-0 editLesson"
																																																																																																								data-bs-toggle="modal"
																																																																																																								data-bs-target="#becomeAnInstructor">
																																																																																																				<span class="iconify"
																																																																																																										data-icon="clarity:note-edit-line"></span><?php echo e(__('Edit Section')); ?>

																																																																																																</button>
																																																																																												<?php endif; ?>

																																																																																								</div>
																																																																																				</div>
																																																																																<?php endif; ?>
																																																																												</div>
																																																																								</div>
																																																																				</div>
																																																																</div>
																																																												<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

																																																								</div>
																																																				</div>
																																																<?php else: ?>
																																																				<?php $__currentLoopData = $course->lessons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lesson): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
																																																								<div class="upload-video-introduction-box-wrap">

																																																												<!-- upload-video-introduction-box -->
																																																												<div class="upload-video-introduction-box">

																																																																<div
																																																																					class="upload-introduction-title-box d-flex align-items-center justify-content-between">
																																																																				<h6 class="font-16"><?php echo e($lesson->name); ?></h6>
																																																																				<div
																																																																									class="d-flex upload-course-video-6-duration-count">
																																																																								<div
																																																																													class="upload-course-duration-text font-14 color-para font-medium">
																																																																												<span class="iconify"
																																																																																		data-icon="octicon:device-desktop-24"></span>Video<span
																																																																																		class="color-heading">(0)</span>
																																																																								</div>
																																																																								<div
																																																																													class="upload-course-duration-text font-14 color-para font-medium">
																																																																												<span class="iconify"
																																																																																		data-icon="ant-design:clock-circle-outlined"></span>Duration<span
																																																																																		class="color-heading">(0)</span>
																																																																								</div>
																																																																				</div>
																																																																</div>

																																																																<div
																																																																					class="upload-introduction-box-content d-flex align-items-center justify-content-between">
																																																																				<div
																																																																									class="upload-introduction-box-content-left d-flex align-items-center">
																																																																								<div class="upload-introduction-box-content-img">
																																																																												<img src="<?php echo e(asset('frontend/assets/img/instructor-img/upload-lesson-icon.png')); ?>"
																																																																																	alt="upload">
																																																																								</div>
																																																																								<?php if(auth()->user()->role == 2): ?>
																																																																												<a href="<?php echo e(route('upload.lecture', [$course->uuid, $lesson->uuid])); ?>"
																																																																															class="common-upload-lesson-btn font-13 font-medium">
																																																																																<span class="iconify"
																																																																																						data-icon="feather:upload-cloud"></span><?php echo e(__('Upload lesson')); ?></a>
																																																																								<?php elseif(auth()->user()->role == 1): ?>
																																																																												<a href="<?php echo e(route('admin.upload.lecture', [$course->uuid, $lesson->uuid])); ?>"
																																																																															class="common-upload-lesson-btn font-13 font-medium">
																																																																																<span class="iconify"
																																																																																						data-icon="feather:upload-cloud"></span><?php echo e(__('Upload lesson')); ?></a>
																																																																																						<a href="<?php echo e(route('admin.upload.quiz.lecture', [$course->uuid, $lesson->uuid])); ?>"
																																																																																							class="common-upload-lesson-btn font-13 font-medium">
																																																																																							<span class="iconify" data-icon="feather:upload-cloud"></span><?php echo e(__('Upload Quiz')); ?></a>
																																																																				
																																																																																							<a href="<?php echo e(route('admin.upload.assignment.lecture', [$course->uuid, $lesson->uuid])); ?>"
																																																																																								class="common-upload-lesson-btn font-13 font-medium">
																																																																																								<span class="iconify" data-icon="feather:upload-cloud"></span><?php echo e(__('Upload Assignment')); ?></a>
																																																																								<?php endif; ?>
																																																																				</div>
																																																																				<div class="d-flex">

																																																																								<?php if(auth()->user()->role == 2): ?>
																																																																												<button type="button"
																																																																																				data-name="<?php echo e($lesson->name); ?>"
																																																																																				data-route="<?php echo e(route('lesson.update', [$course->uuid, $lesson->uuid])); ?>"
																																																																																				class="upload-course-video-edit-btn font-14 color-para font-medium bg-transparent border-0 editLesson"
																																																																																				data-bs-toggle="modal"
																																																																																				data-bs-target="#becomeAnInstructor">
																																																																																<span class="iconify"
																																																																																						data-icon="clarity:note-edit-line"></span><?php echo e(__('Edit')); ?></button>
																																																																								<?php elseif(auth()->user()->role == 1): ?>
																																																																												<button type="button"
																																																																																				data-name="<?php echo e($lesson->name); ?>"
																																																																																				data-route="<?php echo e(route('admin.lesson.update', [$course->uuid, $lesson->uuid])); ?>"
																																																																																				class="upload-course-video-edit-btn font-14 color-para font-medium bg-transparent border-0 editLesson"
																																																																																				data-bs-toggle="modal"
																																																																																				data-bs-target="#becomeAnInstructor">
																																																																																<span class="iconify"
																																																																																						data-icon="clarity:note-edit-line"></span><?php echo e(__('Edit')); ?></button>
																																																																								<?php endif; ?>
																																																																								<button class="upload-course-video-edit-btn font-14 color-para font-medium bg-transparent border-0 deleteItem"
																																																																																data-formid="delete_row_form_<?php echo e($lesson->uuid); ?>">
																																																																												<span class="iconify"
																																																																																		data-icon="ant-design:delete-outlined"></span><?php echo e(__('Delete')); ?></button>
																																																																								<?php if(auth()->user()->role == 2): ?>
																																																																												<form action="<?php echo e(route('lesson.delete', [$lesson->uuid])); ?>"
																																																																																		method="post"
																																																																																		id="delete_row_form_<?php echo e($lesson->uuid); ?>">
																																																																												<?php elseif(auth()->user()->role == 1): ?>
																																																																																<form action="<?php echo e(route('admin.lesson.delete', [$lesson->uuid])); ?>"
																																																																																						method="post"
																																																																																						id="delete_row_form_<?php echo e($lesson->uuid); ?>">
																																																																								<?php endif; ?>

																																																																								<?php echo e(method_field('DELETE')); ?>

																																																																								<input type="hidden"
																																																																															name="_token"
																																																																															value="<?php echo e(csrf_token()); ?>">
																																																																								</form>
																																																																				</div>

																																																																</div>

																																																												</div>

																																																								</div>
																																																				<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
																																																<?php endif; ?>

																																												</div>

																																												<div class="add-more-section-wrap d-none">
																																																<?php if(auth()->user()->role == 2): ?>
																																																				<form method="POST"
																																																										action="<?php echo e(route('lesson.store', [$course->uuid])); ?>"
																																																										class="row g-3 needs-validation"
																																																										novalidate>
																																																				<?php elseif(auth()->user()->role == 1): ?>
																																																								<form method="POST"
																																																														action="<?php echo e(route('admin.lesson.store', [$course->uuid])); ?>"
																																																														class="row g-3 needs-validation"
																																																														novalidate>
																																																<?php endif; ?>

																																																<?php echo csrf_field(); ?>
																																																<div class="row mb-30">
																																																				<div class="col-md-12">
																																																								<label
																																																															class="label-text-title color-heading font-medium font-16 mb-3">Section
																																																												title of the course “ <?php echo e($course->title); ?>

																																																												”</label>
																																																								<input type="text"
																																																															name="name"
																																																															value="<?php echo e(old('name')); ?>"
																																																															required
																																																															class="form-control"
																																																															placeholder="Section title">
																																																								<?php if($errors->has('name')): ?>
																																																												<span class="text-danger"><i
																																																																			class="fas fa-exclamation-triangle"></i>
																																																																<?php echo e($errors->first('name')); ?></span>
																																																								<?php endif; ?>
																																																				</div>
																																																</div>
																																																<div
																																																					class="stepper-action-btns d-flex justify-content-end align-items-center">
																																																				<div>
																																																								<a href="javascript:void(0);"
																																																											class="theme-btn theme-button3 cancel-add-more-section"><?php echo e(__('Cancel')); ?></a>
																																																								<button style="border-radius: 0.4rem !important;"
																																																																type="submit"
																																																																class="theme-btn default-hover-btn theme-button1"><?php echo e(__('Save')); ?></button>
																																																				</div>
																																																</div>
																																																</form>
																																												</div>

																																												<div
																																																	class="stepper-action-btns d-flex justify-content-between align-items-center add-more-lesson-box">
																																																<div>
																																																				<?php if(auth()->user()->role == 2): ?>
																																																								<a href="<?php echo e(route('instructor.course.edit', [$course->uuid, 'step=assignment'])); ?>"
																																																											class="theme-btn theme-button3"><?php echo e(__('Back')); ?></a>
																																																				<?php elseif(auth()->user()->role == 1): ?>
																																																								<a href="<?php echo e(route('admin.course.edit', [$course->uuid, 'step=assignment'])); ?>"
																																																											class="theme-btn theme-button3"><?php echo e(__('Back')); ?></a>
																																																				<?php endif; ?>
																																																				<?php if($course->lectures->count() > 0): ?>
																																																								<?php if(auth()->user()->role == 2): ?>
																																																												<a style="width: max-content !important; border-radius: 0.4rem !important;"
																																																															href="<?php echo e(route('instructor.course.edit', [$course->uuid, 'step=instructors'])); ?>"
																																																															type="button"
																																																															class="theme-btn theme-button1"><?php echo e(__('Save and continue')); ?></a>
																																																								<?php elseif(auth()->user()->role == 1): ?>
																																																												<a style="width: max-content !important; border-radius: 0.4rem !important;"
																																																															href="<?php echo e(route('admin.course.edit', [$course->uuid, 'step=instructors'])); ?>"
																																																															type="button"
																																																															class="theme-btn theme-button1"><?php echo e(__('Save and continue')); ?></a>

																																																												
																																																								<?php endif; ?>
																																																				<?php endif; ?>
																																																</div>

																																																<!-- When click this button show: "add-more-section-wrap" -->
																																																<a href="javascript:void (0);"
																																																			type="button"
																																																			class="add-more-section-btn font-14 color-heading font-medium"><span
																																																										class="iconify"
																																																										data-icon="akar-icons:circle-plus"></span><?php echo e(__('Add More Section')); ?>

																																																</a>
																																												</div>

																																								</div>

																																								<!-- Upload Course Video-2 end -->

																																								
																																				<?php else: ?>
																																								<!-- Upload Course Video-1 start -->
																																								<?php if(auth()->user()->role == 2): ?>
																																												<form method="POST"
																																																		action="<?php echo e(route('lesson.store', [$course->uuid])); ?>"
																																																		class="row g-3 needs-validation"
																																																		novalidate>
																																												<?php elseif(auth()->user()->role == 1): ?>
																																																<form method="POST"
																																																						action="<?php echo e(route('admin.lesson.store', [$course->uuid])); ?>"
																																																						class="row g-3 needs-validation"
																																																						novalidate>
																																				<?php endif; ?>
																																								<?php echo csrf_field(); ?>
																																								<div id="upload-course-video-1">

																																												<div class="upload-course-item-block course-overview-step1 radius-8">
																																																<div class="upload-course-item-block-title mb-3">
																																																				<p class="color-para">
																																																								<?php echo e(__('To Upload your course videos please create your section and lesson details first!')); ?>

																																																				</p>
																																																</div>

																																																<div class="row mb-30">
																																																				<div class="col-md-12">
																																																								<label
																																																															class="label-text-title color-heading font-medium font-16 mb-3"><?php echo e(__('Section title of the coures')); ?>

																																																												“ <?php echo e($course->title); ?>

																																																												”</label>
																																																								<input type="text"
																																																															name="name"
																																																															value="<?php echo e(old('name')); ?>"
																																																															class="form-control"
																																																															placeholder="Introduction"
																																																															required>
																																																								<?php if($errors->has('name')): ?>
																																																												<span class="text-danger"><i
																																																																			class="fas fa-exclamation-triangle"></i>
																																																																<?php echo e($errors->first('name')); ?></span>
																																																								<?php endif; ?>
																																																				</div>
																																																</div>
																																												</div>

																																												<div class="stepper-action-btns d-flex justify-content-end ">
																																																<?php if(auth()->user()->role == 2): ?>
																																																				<a href="<?php echo e(route('instructor.course.edit', [$course->uuid, 'step=assignment'])); ?>"
																																																							class="theme-btn theme-button3"><?php echo e(__('Back')); ?></a>
																																																<?php elseif(auth()->user()->role == 1): ?>
																																																				<a href="<?php echo e(route('admin.course.edit', [$course->uuid, 'step=assignment'])); ?>"
																																																							class="theme-btn theme-button3"><?php echo e(__('Back')); ?></a>
																																																<?php endif; ?>
																																																<button style="width: max-content !important; border-radius: 0.4rem !important;"
																																																								type="submit"
																																																								class="theme-btn default-hover-btn theme-button1"><?php echo e(__('Save and continue')); ?></button>
																																												</div>

																																								</div>
																																								</form>

																																								<!-- Upload Course Video-1 end -->
																																				<?php endif; ?>
																																</div>
																																<!-- Upload Course Step-6 Item End -->
																												</div>
																								</div>
																				</div>
																</div>
												</div>
								</div>
				</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('modal'); ?>
				<!--  Lesson Update Modal Start -->
				<div class="modal fade edit_modal"
									id="becomeAnInstructor"
									tabindex="-1"
									aria-labelledby="becomeAnInstructorLabel"
									aria-hidden="true">
								<div class="modal-dialog modal-dialog-centered">
												<div class="modal-content">
																<div class="modal-header">
																				<h6 class="modal-title"
																								id="becomeAnInstructorLabel"><?php echo e(__('Edit Lesson Name')); ?></h6>
																				<button type="button"
																												class="btn-close"
																												data-bs-dismiss="modal"
																												aria-label="Close"></button>
																</div>

																<form method="POST"
																						id="updateEditModal"
																						action=""
																						class="needs-validation">
																				<?php echo csrf_field(); ?>
																				<div class="modal-body">

																								<div class="row mb-30">
																												<div class="col-md-12">
																																<label
																																							class="label-text-title color-heading font-medium font-16 mb-2"><?php echo e(__('Name')); ?></label>
																																<input type="text"
																																							name="name"
																																							class="form-control"
																																							id="lessonName"
																																							placeholder="Write your lesson name"
																																							value=""
																																							required>
																												</div>
																												<?php if($errors->has('name')): ?>
																																<span class="text-danger"><i class="fas fa-exclamation-triangle"></i>
																																				<?php echo e($errors->first('name')); ?></span>
																												<?php endif; ?>
																								</div>

																								<div class="modal-footer d-flex justify-content-center align-items-center">
																												<button type="submit"
																																				class="theme-btn theme-button1 default-hover-btn"><?php echo e(__('Submit')); ?></button>
																								</div>
																				</div>
																</form>
												</div>
								</div>
				</div>
				<!-- Lesson Update Modal End -->

				<!--  Text Upload Modal Start -->
				<div class="modal fade textUploadModal venoBoxTypeModal"
									id="textUploadModal"
									tabindex="-1"
									aria-hidden="true">
								<div class="modal-header border-bottom-0">
												<button type="button"
																				class="btn-close"
																				data-bs-dismiss="modal"
																				aria-label="Close"><span class="iconify"
																						data-icon="akar-icons:cross"></span></button>
								</div>
								<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
												<div class="modal-content">
																<div class="modal-body">
																				<p class="getLectureText"></p>
																</div>
												</div>
								</div>
				</div>
				<!-- Text Upload Modal End -->

				<!-- Image Upload Modal Start -->
				<div class="modal fade textUploadModal venoBoxTypeModal"
									id="imageUploadModal"
									tabindex="-1"
									aria-hidden="true">
								<div class="modal-header border-bottom-0">
												<button type="button"
																				class="btn-close"
																				data-bs-dismiss="modal"
																				aria-label="Close"><span class="iconify"
																						data-icon="akar-icons:cross"></span></button>
								</div>
								<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
												<div class="modal-content">
																<div class="modal-body">
																				<img src=""
																									alt=""
																									class="img-fluid getLectureImage">
																</div>
												</div>
								</div>
				</div>
				<!-- Image Upload Modal End -->

				<!-- Slide Show Upload Modal Start-->
				<div class="modal fade venoBoxTypeModal"
									id="slideModal"
									tabindex="-1"
									aria-hidden="true">
								<div class="modal-header border-bottom-0">
												<button type="button"
																				class="btn-close"
																				data-bs-dismiss="modal"
																				aria-label="Close"><span class="iconify"
																						data-icon="akar-icons:cross"></span></button>
								</div>
								<div class="modal-dialog modal-dialog-centered">
												<div class="modal-content">
																<div class="modal-body">
																				<iframe class="getLectureSlide"
																												src=""
																												width="100%"
																												height="400"
																												frameborder="0"
																												scrolling="no"></iframe>
																</div>
												</div>
								</div>
				</div>
				<!-- Slide Show Upload Modal End-->

				<!-- PDF Show Upload Modal Start-->
				<div class="modal fade venoBoxTypeModal"
									id="pdfModal"
									tabindex="-1"
									aria-hidden="true">
								<div class="modal-header border-bottom-0">
												<button type="button"
																				class="btn-close"
																				data-bs-dismiss="modal"
																				aria-label="Close"><span class="iconify"
																						data-icon="akar-icons:cross"></span></button>
								</div>
								<div class="modal-dialog modal-dialog-centered">
												<div class="modal-content">
																<div class="modal-body">
																				<embed src=""
																											class="getLecturePdf pdf-reader-frame">
																</div>
												</div>
								</div>
				</div>
				<!-- PDF Show Upload Modal End-->

				<!-- Audio Player Modal Start-->
				<div class="modal fade venoBoxTypeModal"
									id="audioPlayerModal"
									tabindex="-1"
									aria-hidden="true">
								<div class="modal-header border-bottom-0">
												<button type="button"
																				class="btn-close"
																				data-bs-dismiss="modal"
																				aria-label="Close"><span class="iconify"
																						data-icon="akar-icons:cross"></span></button>
								</div>
								<div class="modal-dialog modal-dialog-centered">
												<div class="modal-content">
																<div class="modal-body">
																				<!--Audio -->
																				<audio class="getLectureAudio js-player"
																											src=""
																											type="audio/mp3"
																											style="width: 550px"
																											controls
																											controlsList="nodownload">
																				</audio>
																</div>
												</div>
								</div>
				</div>
				<!-- Audio Player Modal End-->

				<!-- HTML5 Video Player Modal Start-->
				<div class="modal fade VideoTypeModal"
									id="html5VideoPlayerModal"
									tabindex="-1"
									aria-hidden="true">
								<div class="modal-header border-bottom-0">
												<button type="button"
																				class="btn-close"
																				data-bs-dismiss="modal"
																				aria-label="Close"><span class="iconify"
																						data-icon="akar-icons:cross"></span></button>
								</div>
								<div class="modal-dialog modal-dialog-centered">
												<div class="modal-content">
																<div class="modal-body">
																				<div class="video-player-area">
																								<!-- HTML 5 Video -->
																								<video width="738"
																															height="80%"
																															class="getNormalVideo js-player"
																															controls
																															controlsList="nodownload">
																								</video>
																				</div>
																</div>
												</div>
								</div>
				</div>
				<!-- HTML5 Video Player Modal End-->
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
				<!-- Video Player js -->

				<script>
								const players = Array.from(document.querySelectorAll('.js-player')).map((p) => new Plyr(p));
				</script>

				<!-- Summernote JS - CDN Link -->
				<script src="<?php echo e(asset('common/js/summernote/summernote-lite.min.js')); ?>"></script>
				<script>
								$(document).ready(function() {
												$("#summernote").summernote({
																dialogsInBody: true
												});
												$('.dropdown-toggle').dropdown();
								});
				</script>
				<!-- //Summernote JS - CDN Link -->

				<script>
								"use strict"
								$('.lectureText').on('click', function() {
												var text = $(this).data("lecture_text")
												$('.getLectureText').html(text)
								})

								$('.lectureImage').on('click', function() {
												var image = $(this).data("lecture_image")
												$('.getLectureImage').attr('src', image)
								})

								$('.lectureSlide').on('click', function() {
												var slide = $(this).data("lecture_slide")
												$('.getLectureSlide').attr('src', slide)
								})

								$('.normalVideo').on('click', function() {
												var video = $(this).data("normal_video")
												$('.getNormalVideo').attr('src', video)
								})

								$('.lectureAudio').on('click', function() {
												var audio = $(this).data("lecture_audio")
												$('.getLectureAudio').attr('src', audio)
								})

								$('.lecturePdf').on('click', function() {
												var pdf = $(this).data("lecture_pdf")
												$('.getLecturePdf').attr('src', pdf)
								})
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

<?php echo $__env->make('layouts.instructor', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/obaid/lms2/lms-backend/resources/views/instructor/course/lesson.blade.php ENDPATH**/ ?>