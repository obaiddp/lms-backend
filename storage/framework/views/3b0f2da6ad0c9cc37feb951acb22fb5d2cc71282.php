<?php $__env->startSection('content'); ?>
    <!-- Page content area start -->
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="breadcrumb__content">
                        <div class="breadcrumb__content__left">
                            <div class="breadcrumb__title">
                                <h2><?php echo e(__('Edit User')); ?></h2>
                            </div>
                        </div>
                        <div class="breadcrumb__content__right">
                            <nav aria-label="breadcrumb">
                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
                                    <li class="breadcrumb-item"><a href="<?php echo e(route('user.index')); ?>"><?php echo e(__('All Users')); ?></a></li>
                                    <li class="breadcrumb-item active" aria-current="page"><?php echo e(__($title)); ?></li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="form-horizontal__item bg-style">
                        <div class="item-top mb-30">
                            <h2><?php echo e(__('Edit User')); ?></h2>
                        </div>
                        <form action="<?php echo e(route('user.update', [$user->id])); ?>" method="post" enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>

                            <div class="custom-form-group mb-3 row">
                                <label for="name" class="col-lg-3 text-lg-right text-black"> <?php echo e(__('Name')); ?> </label>
                                <div class="col-lg-9">
                                    <input type="text" name="name" id="name" value="<?php echo e($user->name); ?>" class="form-control flat-input" placeholder="<?php echo e(__('Name')); ?>">
                                    <?php if($errors->has('name')): ?>
                                        <span class="text-danger"><i class="fas fa-exclamation-triangle"></i> <?php echo e($errors->first('name')); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="custom-form-group mb-3 row">
                                <label for="email" class="col-lg-3 text-lg-right text-black"> <?php echo e(__('Email')); ?> </label>
                                <div class="col-lg-9">
                                    <input type="email" name="email" id="email" value="<?php echo e($user->email); ?>" class="form-control flat-input" placeholder="<?php echo e(__('Email')); ?>">
                                    <?php if($errors->has('email')): ?>
                                        <span class="text-danger"><i class="fas fa-exclamation-triangle"></i> <?php echo e($errors->first('email')); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="custom-form-group mb-3 row">
                                <label class="col-lg-3 text-lg-right text-black"><?php echo e(__('Area
                                    Code')); ?></label>
                                <div class="col-lg-9">
                                    <div class="input__group">
                                        <select class="form-control" name="area_code">
                                            <option value><?php echo e(__("Select Code")); ?></option>
                                            <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($country->phonecode); ?>" <?php if(old('area_code', $user->area_code)==$country->
                                                phonecode): ?> selected <?php endif; ?>><?php echo e($country->short_name.'('.$country->phonecode.')'); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>
                                    <?php if($errors->has('area_code')): ?>
                                    <span class="text-danger"><i class="fas fa-exclamation-triangle"></i> <?php echo e($errors->first('area_code')); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="custom-form-group mb-3 row">
                                <label for="phone_number" class="col-lg-3 text-lg-right text-black"> <?php echo e(__('Phone')); ?> </label>
                                <div class="col-lg-9">
                                    <input type="text" name="phone_number" id="phone_number" value="<?php echo e($user->phone_number); ?>" class="form-control flat-input" placeholder="<?php echo e(__('Phone')); ?>">
                                    <?php if($errors->has('phone_number')): ?>
                                        <span class="text-danger"><i class="fas fa-exclamation-triangle"></i> <?php echo e($errors->first('phone_number')); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="custom-form-group mb-3 row">
                                <label for="address" class="col-lg-3 text-lg-right text-black"> <?php echo e(__('Address')); ?> </label>
                                <div class="col-lg-9">
                                    <textarea name="address" id="address" class="form-control" placeholder="<?php echo e(__('Address')); ?>"><?php echo e($user->address); ?></textarea>
                                    <?php if($errors->has('address')): ?>
                                        <span class="text-danger"><i class="fas fa-exclamation-triangle"></i> <?php echo e($errors->first('address')); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="custom-form-group mb-3 row">
                                <label for="role_name" class="col-lg-3 text-lg-right text-black"> <?php echo e(__('Select Role')); ?> </label>
                                <div class="col-lg-9">
                                    <select name="role_name" id="role_name" class="form-control">
                                        <option value=""><?php echo e(__('Select Role')); ?></option>
                                        <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($role->name); ?>"  <?php if(count($user->getRoleNames()) > 0): ?> <?php echo e($user->getRoleNames()[0] == $role->name ? 'selected' : ''); ?><?php endif; ?> ><?php echo e($role->name); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <?php if($errors->has('role_name')): ?>
                                        <span class="text-danger"><i class="fas fa-exclamation-triangle"></i> <?php echo e($errors->first('role_name')); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-12 text-right">
                                    <?php echo $__env->make('layouts.element.form.update-button', [], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Page content area end -->
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/obaid/lms2/lms-backend/resources/views/admin/user/edit.blade.php ENDPATH**/ ?>