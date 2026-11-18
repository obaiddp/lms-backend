<?php $__env->startSection('content'); ?>
<!-- Page content area start -->
<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="breadcrumb__content">
                    <div class="breadcrumb__content__left">
                        <div class="breadcrumb__title">
                            <h2><?php echo e(__('Course Lessons')); ?></h2>
                        </div>
                    </div>
                    <div class="breadcrumb__content__right">
                        <nav aria-label="breadcrumb">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a
                                        href="<?php echo e(route('admin.dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
                                <li class="breadcrumb-item active" aria-current="page"><?php echo e(__('Course Lessons')); ?></li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <?php if($course->course_type == COURSE_TYPE_GENERAL || $course->course_type == COURSE_TYPE_LIVE_CLASS): ?>
        <div class="row">
            <div class="col-md-12">
                <div class="customers__area bg-style mb-30">
                    <div class="item-title d-flex justify-content-between">
                        <h2><?php echo e(__('Course Lessons and Lectures')); ?></h2>
                    </div>

                    <!-- View Curriculum Start -->
                    <div class="admin-course-watch-page-area">
                        <div class="curriculum-content">
                            <div class="accordion" id="accordionExample">
                                <?php $__empty_1 = true; $__currentLoopData = @$course->lessons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $lesson): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading<?php echo e($key); ?>">
                                        <button
                                            class="accordion-button font-medium font-18 <?php echo e($key == 0 ? '' : 'collapsed'); ?>"
                                            type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo e($key); ?>"
                                            aria-expanded="<?php echo e($key == 0 ? 'true' : 'false'); ?>"
                                            aria-controls="collapseOne">
                                            <?php echo e($lesson->name); ?>

                                        </button>
                                    </h2>
                                    <div id="collapse<?php echo e($key); ?>"
                                        class="accordion-collapse collapse <?php echo e($key == 0 ? 'show' : ''); ?>"
                                        aria-labelledby="heading<?php echo e($key); ?>" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <div class="play-list">

                                                <!-- Note End-->
                                                <!-- If User Logged In then add Class Name in play-list-item = "venobox"-->
                                                <!-- If Preview has for this course add Class Name in play-list-item = "preview-enabled"-->
                                                <!-- Note Start-->
                                                <?php if($course->course_type == COURSE_TYPE_GENERAL): ?>
                                                    <?php $__empty_2 = true; $__currentLoopData = $lesson->lectures; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lecture): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                                    <?php if($lecture->type == 'video'): ?>
                                                    <a title="See video preview"
                                                        class="edit-lecture-preview-show d-flex align-items-center justify-content-between color-heading font-medium font-16 mb-3"
                                                        data-bs-toggle="modal"
                                                        href="#html5VideoPlayerModal<?php echo e($lecture->id); ?>">
                                                        <div class="d-flex flex-grow-1">
                                                            <div><img
                                                                    src="<?php echo e(asset('frontend/assets/img/courses-img/play.svg')); ?>"
                                                                    alt="play"></div>
                                                            <div class="font-medium font-16 lecture-edit-title">
                                                                <?php echo e($lecture->title); ?></div>
                                                        </div>

                                                        <div class="upload-course-video-6-text flex-shrink-0">
                                                            <span class="see-preview-video font-medium font-16">Preview
                                                            </span>
                                                            <span class="video-time-count"><?php echo e($lecture->file_duration); ?></span>
                                                        </div>
                                                    </a>

                                                    <!-- HTML5 Video Player Modal Start-->
                                                    <div class="modal fade VideoTypeModal"
                                                        id="html5VideoPlayerModal<?php echo e($lecture->id); ?>" tabindex="-1"
                                                        aria-hidden="true">

                                                        <div class="modal-header border-bottom-0">
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                aria-label="Close"><span class="iconify"
                                                                    data-icon="akar-icons:cross"></span></button>
                                                        </div>
                                                        <div class="modal-dialog modal-dialog-centered">
                                                            <div class="modal-content">
                                                                <div class="modal-body">
                                                                    <div class="video-player-area">
                                                                        <!-- HTML 5 Video -->
                                                                        <video class="js-player" id="playerVideoHTML5"
                                                                            playsinline controls controlsList="nodownload">
                                                                            <source
                                                                                src="<?php echo e(getVideoFile($lecture->file_path)); ?>"
                                                                                type="video/mp4" />
                                                                        </video>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <?php elseif($lecture->type == 'youtube'): ?>
                                                    <a class="edit-lecture-preview-show d-flex align-items-center justify-content-between color-heading font-medium font-16 mb-3"
                                                        data-bs-toggle="modal"
                                                        href="#newVideoPlayerModal<?php echo e($lecture->id); ?>">
                                                        <div class="d-flex flex-grow-1">
                                                            <div><img
                                                                    src="<?php echo e(asset('frontend/assets/img/courses-img/play.svg')); ?>"
                                                                    alt="play"></div>
                                                            <div class="font-medium font-16 lecture-edit-title">
                                                                <?php echo e($lecture->title); ?></div>
                                                        </div>

                                                        <div class="upload-course-video-6-text flex-shrink-0">
                                                            <span
                                                                class="see-preview-video font-medium font-16">Preview</span>
                                                            <span class="video-time-count"><?php echo e($lecture->file_duration); ?></span>
                                                        </div>
                                                    </a>

                                                    <!-- Youtube Video Player Modal Start-->
                                                    <div class="modal fade VideoTypeModal"
                                                        id="newVideoPlayerModal<?php echo e($lecture->id); ?>" tabindex="-1"
                                                        aria-hidden="true">

                                                        <div class="modal-header border-bottom-0">
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                aria-label="Close"><span class="iconify"
                                                                    data-icon="akar-icons:cross"></span></button>
                                                        </div>
                                                        <div class="modal-dialog modal-dialog-centered">
                                                            <div class="modal-content">
                                                                <div class="modal-body">
                                                                    <div class="video-player-area">
                                                                        <!-- Youtube Video -->
                                                                        <div class="plyr__video-embed js-player"
                                                                            id="playerVideoYoutube">
                                                                            <iframe
                                                                                src="https://www.youtube.com/embed/<?php echo e($lecture->url_path); ?>"
                                                                                allowfullscreen allowtransparency
                                                                                allow="autoplay"></iframe>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <?php elseif($lecture->type == 'vimeo'): ?>
                                                    <a class="edit-lecture-preview-show d-flex align-items-center justify-content-between color-heading font-medium font-16 mb-3"
                                                        data-bs-toggle="modal"
                                                        href="#vimeoVideoPlayerModal<?php echo e($lecture->id); ?>">
                                                        <div class="d-flex flex-grow-1">
                                                            <div><img
                                                                    src="<?php echo e(asset('frontend/assets/img/courses-img/play.svg')); ?>"
                                                                    alt="play"></div>
                                                            <div class="font-medium font-16 lecture-edit-title">
                                                                <?php echo e($lecture->title); ?></div>
                                                        </div>

                                                        <div class="upload-course-video-6-text flex-shrink-0">
                                                            <span class="see-preview-video font-medium font-16">Preview
                                                                Video</span>
                                                        </div>
                                                    </a>

                                                    <!-- Vimeo Video Player Modal Start-->
                                                    <div class="modal fade VideoTypeModal"
                                                        id="vimeoVideoPlayerModal<?php echo e($lecture->id); ?>" tabindex="-1"
                                                        aria-hidden="true">

                                                        <div class="modal-header border-bottom-0">
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                aria-label="Close"><span class="iconify"
                                                                    data-icon="akar-icons:cross"></span></button>
                                                        </div>
                                                        <div class="modal-dialog modal-dialog-centered">
                                                            <div class="modal-content">
                                                                <div class="modal-body">
                                                                    <div class="video-player-area">
                                                                        <!-- Vimeo Video -->
                                                                        <div class="plyr__video-embed"
                                                                            id="playerVideoVimeo">
                                                                            <iframe
                                                                                src="https://player.vimeo.com/video/<?php echo e($lecture->url_path); ?>?loop=false&amp;byline=false&amp;portrait=false&amp;title=false&amp;speed=true&amp;transparent=0&amp;gesture=media"
                                                                                allowfullscreen allowtransparency
                                                                                allow="autoplay"></iframe>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- Vimeo Video Player Modal End-->
                                                    <?php elseif($lecture->type == 'text'): ?>
                                                    <a type="button" data-lecture_text="<?php echo e($lecture->text); ?>"
                                                        class="lectureText edit-lecture-preview-show d-flex align-items-center justify-content-between color-heading font-medium font-16 mb-3"
                                                        data-bs-toggle="modal" href="#textUploadModal">
                                                        <div class="d-flex flex-grow-1">
                                                            <div><img
                                                                    src="<?php echo e(asset('frontend/assets/img/courses-img/text.svg')); ?>"
                                                                    alt="text"></div>
                                                            <div class="font-medium font-16 lecture-edit-title">
                                                                <?php echo e($lecture->title); ?></div>
                                                        </div>

                                                        <div class="upload-course-video-6-text flex-shrink-0">
                                                            <span
                                                                class="see-preview-video font-medium font-16">Preview</span>
                                                            <span class="video-time-count"><?php echo e($lecture->file_duration); ?></span>
                                                        </div>
                                                    </a>
                                                    <?php elseif($lecture->type == 'image'): ?>
                                                    <a data-lecture_image="<?php echo e(getImageFile($lecture->image)); ?>"
                                                        class="lectureImage edit-lecture-preview-show d-flex align-items-center justify-content-between color-heading font-medium font-16 mb-3"
                                                        data-bs-toggle="modal" href="#imageUploadModal">
                                                        <div class="d-flex flex-grow-1">
                                                            <div><img
                                                                    src="<?php echo e(asset('frontend/assets/img/courses-img/preview-image.svg')); ?>"
                                                                    alt="image"></div>
                                                            <div class="font-medium font-16 lecture-edit-title">
                                                                <?php echo e($lecture->title); ?></div>
                                                        </div>

                                                        <div class="upload-course-video-6-text flex-shrink-0">
                                                            <span class="see-preview-video font-medium font-16">Preview
                                                                Image </span>
                                                        </div>
                                                    </a>
                                                    <?php elseif($lecture->type == 'pdf'): ?>
                                                    <a class="edit-lecture-preview-show d-flex align-items-center justify-content-between color-heading font-medium font-16 mb-3"
                                                        data-maxwidth="800px" target="_blank"
                                                        href="<?php echo e(getImageFile($lecture->pdf)); ?>">
                                                        <div class="d-flex flex-grow-1">
                                                            <div><img
                                                                    src="<?php echo e(asset('frontend/assets/img/courses-img/file-pdf.svg')); ?>"
                                                                    alt="PDF"></div>
                                                            <div class="font-medium font-16 lecture-edit-title">
                                                                <?php echo e($lecture->title); ?></div>
                                                        </div>

                                                        <div class="upload-course-video-6-text flex-shrink-0">
                                                            <span class="see-preview-video font-medium font-16">Preview
                                                                PDF</span>
                                                        </div>
                                                    </a>
                                                    <?php elseif($lecture->type == 'slide_document'): ?>
                                                    <a data-lecture_slide="<?php echo e($lecture->slide_document); ?>"
                                                        class="lectureSlide edit-lecture-preview-show d-flex align-items-center justify-content-between color-heading font-medium font-16 mb-3"
                                                        data-bs-toggle="modal" href="#slideModal">
                                                        <div class="d-flex flex-grow-1">
                                                            <div><img
                                                                    src="<?php echo e(asset('frontend/assets/img/courses-img/slide-preview.svg')); ?>"
                                                                    alt="Slide Doc"></div>
                                                            <div class="font-medium font-16 lecture-edit-title">
                                                                <?php echo e($lecture->title); ?></div>
                                                        </div>

                                                        <div class="upload-course-video-6-text flex-shrink-0">
                                                            <span class="see-preview-video font-medium font-16">Preview
                                                                Slide</span>
                                                        </div>
                                                    </a>
                                                    <?php elseif($lecture->type == 'audio'): ?>
                                                    <a class="edit-lecture-preview-show d-flex align-items-center justify-content-between color-heading font-medium font-16 mb-3"
                                                        data-bs-toggle="modal" href="#audioPlayerModal<?php echo e($lecture->id); ?>">
                                                        <div class="d-flex flex-grow-1">
                                                            <div>
                                                                <img src="<?php echo e(asset('frontend/assets/img/courses-img/preview-audio-o.svg')); ?>"
                                                                    alt="play">
                                                            </div>
                                                            <div class="font-medium font-16 lecture-edit-title">
                                                                <?php echo e($lecture->title); ?></div>
                                                        </div>

                                                        <div class="upload-course-video-6-text flex-shrink-0">
                                                            <span
                                                                class="see-preview-video font-medium font-16">Preview</span>
                                                        </div>
                                                    </a>

                                                    <!-- Audio Player Modal Start-->
                                                    <div class="modal fade venoBoxTypeModal"
                                                        id="audioPlayerModal<?php echo e($lecture->id); ?>" tabindex="-1"
                                                        aria-hidden="true">

                                                        <div class="modal-header border-bottom-0">
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                aria-label="Close"><span class="iconify"
                                                                    data-icon="akar-icons:cross"></span></button>
                                                        </div>
                                                        <div class="modal-dialog modal-dialog-centered">
                                                            <div class="modal-content">
                                                                <div class="modal-body">
                                                                    <!--Audio -->
                                                                    <audio class="js-player" id="player" controls>
                                                                        <source src="<?php echo e(getVideoFile($lecture->audio)); ?>"
                                                                            type="audio/mp3" >
                                                                    </audio>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- Audio Player Modal End-->
                                                    <?php endif; ?>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                                    <div class="row">
                                                        <p><?php echo e(__('No Data Found')); ?></p>
                                                    </div>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <?php $__empty_2 = true; $__currentLoopData = $lesson->live_class; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $liveClass): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                                        <a title="See video preview"
                                                            class="edit-lecture-preview-show d-flex align-items-center justify-content-between color-heading font-medium font-16 mb-3"
                                                            data-bs-toggle="modal"
                                                            href="#html5VideoPlayerModal<?php echo e($liveClass->id); ?>">
                                                            <div class="d-flex flex-grow-1">
                                                                <div><img
                                                                        src="<?php echo e(asset('frontend/assets/img/courses-img/play.svg')); ?>"
                                                                        alt="play"></div>
                                                                <div class="font-medium font-16 lecture-edit-title">
                                                                    <?php echo e($liveClass->title); ?></div>
                                                            </div>

                                                            <div class="upload-course-video-6-text flex-shrink-0">
                                                                <span class="see-preview-video font-medium font-16">Preview
                                                                </span>
                                                                <span class="video-time-count"><?php echo e($liveClass->duration); ?></span>
                                                            </div>
                                                        </a>

                                                        <!-- HTML5 Video Player Modal Start-->
                                                        <div class="modal fade VideoTypeModal"
                                                            id="html5VideoPlayerModal<?php echo e($liveClass->id); ?>" tabindex="-1"
                                                            aria-hidden="true">

                                                            <div class="modal-header border-bottom-0">
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                    aria-label="Close"><span class="iconify"
                                                                        data-icon="akar-icons:cross"></span></button>
                                                            </div>
                                                            <div class="modal-dialog modal-dialog-centered">
                                                                <div class="modal-content">
                                                                    <div class="modal-body">
                                                                        <div class="video-player-area">
                                                                            <!-- HTML 5 Video -->
                                                                            <video class="js-player" id="playerVideoHTML5"
                                                                                playsinline controls controlsList="nodownload">
                                                                                <source
                                                                                    src="<?php echo e(getVideoFile($liveClass->path)); ?>"
                                                                                    type="video/mp4" />
                                                                            </video>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                                    <div class="row">
                                                        <p><?php echo e(__('No Data Found')); ?></p>
                                                    </div>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="row">
                                    <p><?php echo e(__('No Data Found')); ?></p>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <!-- View Curriculam Start -->

                </div>
            </div>
        </div>
        <?php else: ?>
        <?php if($course->scorm_course): ?>
        <div class="row">
            <div class="col-md-12">
                <div class="customers__area bg-style mb-30">
                    <div class="item-title d-flex justify-content-between">
                        <h2><?php echo e(__('SCORM Course')); ?></h2>
                    </div>

                    <!-- View Curriculum Start -->
                    <div class="admin-course-watch-page-area">
                        <iframe id="scorm_player" class="scorm-content" frameBorder="0" src="<?php echo e(asset("scorm/".$course->scorm_course?->uuid.'/'.$course->scorm_course?->entry_url)); ?>"
                            width="100%" title="Scorm course"></iframe>
                    </div>
                    <!-- View Curriculam Start -->

                </div>
            </div>
        </div>
        <?php endif; ?>
      
        <?php endif; ?>

        <div class="row">
            <div class="col-md-12">
                <div class="profile__timeline__area bg-style">
                    <div class="item-title">
                        <h2><?php echo e(__('Enrolled Students')); ?></h2>
                    </div>
                    <div class="profile__table">
                        <table class="table-style">
                            <thead>
                            <tr>
                                <th><?php echo e(__('Image')); ?></th>
                                <th><?php echo e(__('Student')); ?></th>
                                <th><?php echo e(__('Enrollment Expired at')); ?></th>
                                <th><?php echo e(__('Enrollment Validity')); ?></th>
                                <th><?php echo e(__('Enrollment Status')); ?></th>
                            </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $studentEnrollment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td>
                                        <a target="_blank" href="<?php echo e(route('student.view', [$studentEnrollment->uuid])); ?>"><img src="<?php echo e(getImageFile($studentEnrollment->user->image_path)); ?>" alt="course" class="img-fluid" width="80"></a>
                                    </td>
                                    <td>
                                        <span class="data-text"><a target="_blank" href="<?php echo e(route('student.view', [$studentEnrollment->uuid])); ?>"><?php echo e($studentEnrollment->name); ?></a></span>
                                    </td>
                                    <td class="font-15 color-heading">
                                        <?php echo e($studentEnrollment->end_date); ?>

                                    </td>
                                    <td class="font-15 color-heading">
                                        <?php echo e((checkIfExpired($studentEnrollment)) ? (checkIfLifetime($studentEnrollment->end_date) ? __('Lifetime') : \Carbon\Carbon::now()->diffForHumans( \Carbon\Carbon::parse($studentEnrollment->end_date), true).' '.__(' left') ) : __('Expired')); ?>

                                    </td>
                                    <td>
                                        <span id="hidden_id" style="display: none"><?php echo e($studentEnrollment->id); ?></span>
                                        <select name="status" class="status label-inline font-weight-bolder mb-1 badge badge-info">
                                            <option value="<?php echo e(ACCESS_PERIOD_ACTIVE); ?>" <?php if($studentEnrollment->status == ACCESS_PERIOD_ACTIVE): ?> selected <?php endif; ?>><?php echo e(__('Active')); ?></option>
                                            <option value="<?php echo e(ACCESS_PERIOD_DEACTIVATE); ?>" <?php if($studentEnrollment->status == ACCESS_PERIOD_DEACTIVATE): ?> selected <?php endif; ?>><?php echo e(__('Revoke')); ?></option>
                                        </select>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="4" class="text-center"><?php echo e(__("No Student Found")); ?></td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                        <div class="mt-3">
                            <?php echo e($students->links()); ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Page content area end -->


<!--  Text Upload Modal Start -->
<div class="modal fade textUploadModal venoBoxTypeModal" id="textUploadModal" tabindex="-1" aria-hidden="true">
    <div class="modal-header border-bottom-0">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><span class="iconify"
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
<div class="modal fade textUploadModal venoBoxTypeModal" id="imageUploadModal" tabindex="-1" aria-hidden="true">
    <div class="modal-header border-bottom-0">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><span class="iconify"
                data-icon="akar-icons:cross"></span></button>
    </div>
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-body">
                <img src="" alt="" class="img-fluid getLectureImage">
            </div>
        </div>
    </div>
</div>
<!-- Image Upload Modal End -->

<!-- Slide Show Upload Modal Start-->
<div class="modal fade venoBoxTypeModal" id="slideModal" tabindex="-1" aria-hidden="true">
    <div class="modal-header border-bottom-0">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><span class="iconify"
                data-icon="akar-icons:cross"></span></button>
    </div>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body">
                <iframe class="getLectureSlide" src="" width="100%" height="400" frameborder="0"
                    scrolling="no"></iframe>
            </div>
        </div>
    </div>
</div>
<!-- Slide Show Upload Modal End-->

<!-- Audio Player Modal Start-->
<div class="modal fade venoBoxTypeModal" id="audioPlayerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-header border-bottom-0">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><span class="iconify"
                data-icon="akar-icons:cross"></span></button>
    </div>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body">
                <!--Audio -->
                <audio class="getLectureAudio" src="" type="audio/mp3" style="width: 550px" controls
                    controlsList="nodownload">
                </audio>
            </div>
        </div>
    </div>
</div>
<!-- Audio Player Modal End-->
<?php $__env->stopSection(); ?>

<?php $__env->startPush('style'); ?>
<link rel="stylesheet" href="<?php echo e(asset('frontend/assets/fonts/feather/feather.css')); ?>">

<!-- Video Player css -->
<link rel="stylesheet" href="<?php echo e(asset('frontend/assets/vendor/video-player/plyr.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startPush('script'); ?>
<!--Feather Icon-->
<script src="<?php echo e(asset('frontend/assets/js/feather.min.js')); ?>"></script>

<!-- Video Player js -->
<script src="<?php echo e(asset('frontend/assets/vendor/video-player/plyr.js')); ?>"></script>
<script>
    const players = Array.from(document.querySelectorAll('.js-player')).map((p) => new Plyr(p));
</script>
<!-- Video Player js -->

<script>
    "use strict"
    $('.lectureText').on('click', function () {
        var text = $(this).data("lecture_text")
        $('.getLectureText').html(text)
    })

    $('.lectureImage').on('click', function () {
        var image = $(this).data("lecture_image")
        $('.getLectureImage').attr('src', image)
    })

    $('.lectureSlide').on('click', function () {
        var slide = $(this).data("lecture_slide")
        $('.getLectureSlide').attr('src', slide)
    })
</script>

<script type="text/javascript">
    'use strict';
	//For Scorm course body
	$(document).ready(function(){
	  var width = $('#scorm_player').width();
	  $('#scorm_player').attr("height", width/2);
	  window.onresize = function(event) {
	    var width = $('#scorm_player').width();
	    $('#scorm_player').attr("height", width/2);
	  };
	});

    $(".status").change(function () {
        var id = $(this).closest('tr').find('#hidden_id').html();
        var status_value = $(this).closest('tr').find('.status option:selected').val();
        Swal.fire({
            title: "<?php echo e(__('Are you sure to change status?')); ?>",
            text: "<?php echo e(__('You won`t be able to revert this!')); ?>",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "<?php echo e(__('Yes, Change it!')); ?>",
            cancelButtonText: "<?php echo e(__('No, cancel!')); ?>",
            reverseButtons: true
        }).then(function (result) {
            if (result.value) {
                $.ajax({
                    type: "POST",
                    url: "<?php echo e(route('admin.student.changeEnrollmentStatus')); ?>",
                    data: {"status": status_value, "id": id, "_token": "<?php echo e(csrf_token()); ?>",},
                    datatype: "json",
                    success: function (data) {
                        toastr.options.positionClass = 'toast-bottom-right';
                        toastr.success('', '<?php echo e(__("Enrollment status has been updated")); ?>');
                    },
                    error: function () {
                        alert("Error!");
                    },
                });
            } else if (result.dismiss === "cancel") {
            }
        });
    });
	//End for Scorm course body
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/obaid/lms2/lms-backend/resources/views/admin/course/view.blade.php ENDPATH**/ ?>