<?php $__env->startSection('breadcrumb'); ?>
    <div class="page-banner-content text-center">
        <h3 class="page-banner-heading text-white pb-15"> <?php echo e(__('Profile')); ?> </h3>

        <!-- Breadcrumb Start-->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center">
                <li class="breadcrumb-item font-14"><a href="<?php echo e(route('instructor.dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
                <li class="breadcrumb-item font-14 active" aria-current="page"><?php echo e(__('Profile')); ?></li>
            </ol>
        </nav>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content3'); ?>
    <div class="instructor-profile-right-part">
        <form method="POST" action="<?php echo e(route('save.profile', [$instructor->uuid])); ?>" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <div class="instructor-profile-info-box">
                <div class="profile-top mb-4">
                    <div class="d-flex align-items-center">
                        <div class="profile-image radius-50">
                            <img class="avater-image" id="target1" src="<?php echo e(getImageFile($user->image_path)); ?>" alt="img">
                            <div class="custom-fileuplode">
                                <label for="fileuplode" class="file-uplode-btn bg-hover text-white radius-50"><span class="iconify" data-icon="bx:bx-edit"></span></label>
                                <input type="file" id="fileuplode" name="image" accept="image/*" class="putImage1" onchange="previewFile(this)">
                            </div>
                        </div>
                        <div class="author-info">
                            <p class="font-medium font-15 color-heading"><?php echo e(__('Select Your Picture')); ?></p>
                            <p class="font-14"><?php echo e(__('Accepted Image Files')); ?>: JPEG, JPG, PNG <br> <?php echo e(__('Accepted Size')); ?>: 300 x 300 (1MB)</p>
                        </div>
                    </div>
                    <?php if($errors->has('image')): ?>
                        <span class="text-danger"><i class="fas fa-exclamation-triangle"></i> <?php echo e($errors->first('image')); ?></span>
                    <?php endif; ?>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-30">
                        <label class="font-medium font-15 color-heading"><?php echo e(__('First Name')); ?></label>
                        <input type="text" name="first_name" value="<?php echo e($instructor->first_name); ?>" class="form-control" placeholder="<?php echo e(__('First Name')); ?>">
                        <?php if($errors->has('first_name')): ?>
                            <span class="text-danger"><i class="fas fa-exclamation-triangle"></i> <?php echo e($errors->first('first_name')); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-6 mb-30">
                        <label class="font-medium font-15 color-heading"><?php echo e(__('Last Name')); ?></label>
                        <input type="text" name="last_name" value="<?php echo e($instructor->last_name); ?>" class="form-control" placeholder="<?php echo e(__('Last Name')); ?>">
                        <?php if($errors->has('last_name')): ?>
                            <span class="text-danger"><i class="fas fa-exclamation-triangle"></i> <?php echo e($errors->first('last_name')); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 mb-30">
                        <label class="font-medium font-15 color-heading"><?php echo e(__('Email')); ?></label>
                        <input type="email" name="email" value="<?php echo e($user->email); ?>" class="form-control" placeholder="<?php echo e(__('Type your email')); ?>">
                        <?php if($errors->has('email')): ?>
                            <span class="text-danger"><i class="fas fa-exclamation-triangle"></i> <?php echo e($errors->first('email')); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 mb-30">
                        <label class="font-medium font-15 color-heading"><?php echo e(__('Professional Title')); ?></label>
                        <input type="text" name="professional_title" value="<?php echo e($instructor->professional_title); ?>" class="form-control" placeholder="<?php echo e(__('Type your professional title')); ?>">
                        <?php if($errors->has('professional_title')): ?>
                            <span class="text-danger"><i class="fas fa-exclamation-triangle"></i> <?php echo e($errors->first('professional_title')); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 mb-30">
                        <label class="font-medium font-15 color-heading"><?php echo e(__('Phone Number')); ?></label>
                        <input type="text" name="phone_number" value="<?php echo e($instructor->phone_number); ?>" class="form-control" placeholder="<?php echo e(__('Type your phone number')); ?>">

                        <?php if($errors->has('phone_number')): ?>
                            <span class="text-danger"><i class="fas fa-exclamation-triangle"></i> <?php echo e($errors->first('phone_number')); ?></span>
                        <?php endif; ?>

                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 mb-30">
                        <label class="font-medium font-15 color-heading"><?php echo e(__('Bio')); ?></label>
                        <textarea class="form-control" name="about_me" id="exampleFormControlTextarea1" rows="3" placeholder="<?php echo e(__('Type about yourself')); ?>"><?php echo e($instructor->about_me); ?></textarea>
                        <?php if($errors->has('about_me')): ?>
                            <span class="text-danger"><i class="fas fa-exclamation-triangle"></i> <?php echo e($errors->first('about_me')); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 mb-30">
                    <label class="font-medium font-15 color-heading"><?php echo e(__('Gender')); ?></label>
                    <div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" id="inlineRadio1" value="Male" <?php echo e($instructor->gender == 'Male' ? 'checked' : ''); ?>>
                        <label class="form-check-label" for="inlineRadio1"><?php echo e(__('Male')); ?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" id="inlineRadio2" value="Female" <?php echo e($instructor->gender == 'Female' ? 'checked' : ''); ?> >
                        <label class="form-check-label" for="inlineRadio2"><?php echo e(__('Female')); ?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" id="inlineRadio3" value="Others" <?php echo e($instructor->gender == 'Others' ? 'checked' : ''); ?> >
                        <label class="form-check-label" for="inlineRadio3"><?php echo e(__('Others')); ?></label>
                    </div>
                    </div>
                    <?php if($errors->has('gender')): ?>
                        <span class="text-danger"><i class="fas fa-exclamation-triangle"></i> <?php echo e($errors->first('gender')); ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="instructor-profile-info-box">
                <h6 class="instructor-info-box-title"><?php echo e(__('Social Links')); ?></h6>

                <?php
                    $social_link = json_decode($instructor->social_link);
                    if (collect($social_link)->filter()->isEmpty()) {
                        $isCheck = 0;
                    }
                    else{
                        $isCheck = 1; 
                    }
                ?>
                <div class="row">
                    <div class="col-md-6 mb-30">
                        <label class="font-medium font-15 color-heading"><?php echo e(__('Facebook')); ?></label>
                        
                        <input type="text" name="social_link[facebook]" value="<?php echo e($instructor->social_link ? $isCheck ? $social_link->facebook : '' : ''); ?>" class="form-control"
                               placeholder="https://facebook.com">
                    </div>
                    <div class="col-md-6 mb-30">
                        <label class="font-medium font-15 color-heading"><?php echo e(__('Twitter')); ?></label>
                        <input type="text" name="social_link[twitter]" value="<?php echo e($instructor->social_link ? $isCheck ? $social_link->twitter : '' : ''); ?>" class="form-control"
                               placeholder="https://twitter.com">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-30">
                        <label class="font-medium font-15 color-heading"><?php echo e(__('Linkedin')); ?></label>
                        <input type="text" name="social_link[linkedin]" value="<?php echo e($instructor->social_link ? $isCheck ? $social_link->linkedin : '' : ''); ?>" class="form-control"
                               placeholder="https://linkedin.com">
                    </div>
                    <div class="col-md-6 mb-30">
                        <label class="font-medium font-15 color-heading"><?php echo e(__('Pinterest')); ?></label>
                        <input type="text" name="social_link[pinterest]" value="<?php echo e($instructor->social_link ? $isCheck ? $social_link->pinterest : '' : ''); ?>" class="form-control"
                               placeholder="https://pinterest.com">
                    </div>
                </div>
            </div>
            <div class="instructor-profile-info-box">
                <h6 class="instructor-info-box-title"><?php echo e(__('Skills')); ?></h6>
                <div class="row">
                    <div class="col-md-12 mb-30">
                        <label class="font-medium font-15 color-heading"><?php echo e(__('Skills Name')); ?></label>
                        <select name="skills[]"  class="form-control select2" multiple>
                            <?php $__currentLoopData = $skills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($skill->id); ?>" <?php echo e(in_array($skill->id, $instructor->skills->pluck('id')->toArray())?'selected':''); ?>><?php echo e($skill->title); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php if($errors->has('skills')): ?>
                            <span class="text-danger"><i class="fas fa-exclamation-triangle"></i> <?php echo e($errors->first('skills')); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="instructor-profile-info-box">
                <h6 class="instructor-info-box-title"><?php echo e(__('Certifications')); ?></h6>
                <div class="certificates">
                    <div class="certificate-item">
                        <?php if($instructor->certificates): ?>
                            <?php $__currentLoopData = $instructor->certificates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $certificate): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="row mb-30 removable-item">
                                    <div class="col-md-8">
                                        <label class="font-medium font-15 color-heading"><?php echo e(__('Title of the Certificate')); ?></label>
                                        <input type="text" name="certificate_title[]" value="<?php echo e($certificate->name); ?>" class="form-control"
                                               placeholder="<?php echo e(__('Title of the Certificate')); ?>">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="font-medium font-15 color-heading"><?php echo e(__('Date')); ?></label>
                                        <input type="text" name="certificate_date[]" value="<?php echo e($certificate->passing_year); ?>" class="form-control" placeholder="<?php echo e(__('Date')); ?>">
                                    </div>
                                    <div class="col-md-1">
                                        <div class="mt-45">
                                            <a href="javascript:void(0);" class="remove-item"><i class="fa fa-trash"></i></a>
                                        </div>
                                    </div>
                                </div>

                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php else: ?>
                            <div class="row mb-30">
                                <div class="col-md-8">
                                    <label class="font-medium font-15 color-heading"><?php echo e(__('Title of the Certificate')); ?></label>
                                    <input type="text" name="certificate_title[]" class="form-control" placeholder="<?php echo e(__('Title of the Certificate')); ?>">
                                </div>
                                <div class="col-md-3">
                                    <label class="font-medium font-15 color-heading"><?php echo e(__('Year')); ?></label>
                                    <input type="text" name="certificate_date[]" class="form-control" placeholder="<?php echo e(__('Year')); ?>">
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="row mb-30">
                        <div class="col-12">
                            <a href="javascript:void(0);" class="theme-btn border-1 theme-border add-more-certificate">
                                <span class="iconify me-2" data-icon="akar-icons:circle-plus"></span><?php echo e(__('Add More Certificate')); ?>

                            </a>
                        </div>
                    </div>
                </div>


            </div>

            <div class="instructor-profile-info-box">
                <h6 class="instructor-info-box-title"><?php echo e(__('Awards')); ?></h6>

                <div class="awards">
                    <div class="award-item">
                        <?php if($instructor->awards): ?>
                            <?php $__currentLoopData = $instructor->awards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $award): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="instructor-add-extra-field-box mb-30 removable-item">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <label class="font-medium font-15 color-heading"><?php echo e(__('Title of the Award')); ?></label>
                                            <input type="text" name="award_title[]" value="<?php echo e($award->name); ?>" class="form-control" placeholder="<?php echo e(__('Title of the Award')); ?>">
                                        </div>

                                        <div class="col-md-3">
                                            <label class="font-medium font-15 color-heading"><?php echo e(__('Year')); ?></label>
                                            <input type="text" name="award_year[]" value="<?php echo e($award->winning_year); ?>" class="form-control" placeholder="<?php echo e(__('Year')); ?>">
                                        </div>
                                        <div class="col-md-1">
                                            <div class="mt-45">
                                                <a href="javascript:void(0);" class="remove-item"><i class="fa fa-trash"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php else: ?>
                            <div class="instructor-add-extra-field-box mb-30">
                                <div class="row">
                                    <div class="col-md-8">
                                        <label class="font-medium font-15 color-heading"><?php echo e(__('Title of the Award')); ?></label>
                                        <input type="text" name="award_title[]" class="form-control" placeholder="<?php echo e(__('Title of the Award')); ?>">
                                    </div>

                                    <div class="col-md-3">
                                        <label class="font-medium font-15 color-heading"><?php echo e(__('Year')); ?></label>
                                        <input type="text" name="award_year[]" class="form-control" placeholder="<?php echo e(__('Year')); ?>">
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="instructor-add-extra-field-box">
                        <div class="row mb-30">
                            <div class="col-12">
                                <a href="javascript:void(0);" class="theme-btn border-1 theme-border add-more-award">
                                    <span class="iconify me-2" data-icon="akar-icons:circle-plus"></span><?php echo e(__('Add More Award')); ?>

                                </a>
                            </div>
                        </div>
                    </div>

                </div>


            </div>

            <div class="col-12">
                <button type="submit" class="theme-btn theme-button1 theme-button3 font-15 fw-bold"><?php echo e(__('Save Profile Now')); ?></button>
            </div>
        </form>

    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('style'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('common/css/select2.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('admin/css/custom/image-preview.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startPush('script'); ?>
    <script src="<?php echo e(asset('common/js/select2.min.js')); ?>"></script>
    <script src="<?php echo e(asset('admin/js/custom/image-preview.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/assets/js/custom/instructor-profile.js')); ?>"></script>
    <script>
         $('.select2').select2({
            width: '100%'
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.instructor', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/obaid/lms2/lms-backend/resources/views/instructor/profile.blade.php ENDPATH**/ ?>