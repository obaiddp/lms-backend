<?php $__env->startSection('content'); ?>
    <!-- Page content area start -->
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="breadcrumb__content">
                        <div class="breadcrumb__content__left">
                            <div class="breadcrumb__title">
                                <h2><?php echo e(__('Student Profile')); ?></h2>
                            </div>
                        </div>
                        <div class="breadcrumb__content__right">
                            <nav aria-label="breadcrumb">
                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
                                    <li class="breadcrumb-item"><a href="<?php echo e(route('instructor.index')); ?>"><?php echo e(__('All Instructors')); ?></a></li>
                                    <li class="breadcrumb-item active" aria-current="page"><?php echo e(__('Student Profile')); ?></li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-5">
                    <div class="profile__item bg-style">
                        <div class="profile__item__top">
                            <div class="user-img">
                                <img src="<?php echo e(asset($student->user ? $student->user->image_path  : '')); ?>" alt="img">
                            </div>
                            <div class="user-text">
                                <h2><?php echo e($student->name); ?></h2>
                            </div>
                        </div>
                        <div class="profile__item__content">
                            <h2><?php echo e(__('Personal Information')); ?></h2>
                            <p>
                                <?php echo e($student->about_me); ?>

                            </p>
                        </div>
                        <ul class="profile__item__list">
                            <li>
                                <div class="list-item">
                                    <h2><?php echo e(__('Name')); ?>:</h2>
                                    <p><?php echo e($student->name); ?></p>
                                </div>
                            </li>
                            <li>
                                <div class="list-item">
                                    <h2><?php echo e(__('Phone')); ?>:</h2>
                                    <p><?php echo e($student->phone_number); ?></p>
                                </div>
                            </li>
                            <li>
                                <div class="list-item">
                                    <h2><?php echo e(__('Email')); ?>:</h2>
                                    <p><?php echo e($student->user ? $student->user->email : ''); ?></p>
                                </div>
                            </li>
                            
                            <li>
                                <div class="list-item">
                                    <h2><?php echo e(__('Location')); ?>:</h2>
                                    
                                    <p><?php echo e($student->city ?  $student->city.', ' : ''); ?>  <?php echo e($student->country ? $student->country->country_name : ''); ?> </p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>



                <?php if($getTrialClass != null): ?>
                <div class="col-lg-8 col-md-7">
                    <div class="profile__timeline__area bg-style">
                        <div class="item-title">
                            <h2><?php echo e(__('Free Class Details')); ?>


                                <?php if($getTrialClass->approved): ?>
                                    <?php if(!$getTrialClass->status): ?>
                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('add_classes')): ?>
                                        <a style="margin-left:5px" class="btn-btn primary mr-30" href="<?php echo e(route('classes.create_free_class_individual',['id'=>$getTrialClass->id])); ?>" title="Schedule Free Class">
                                            <span style="color:white; font-size:12px;padding:14px" class="badge bg-success"><?php echo e(__('Schedule Class')); ?></span>
                                        </a>
                                    
                                    <?php endif; ?>
                                <?php endif; ?>
                
                            <?php endif; ?>
                            </h2>
                          
                        </div>

                        <div class="profile__item bg-style">
                            <ul class="profile__item__list">
                                <li>
                                    <div class="list-item">
                                        <h2 style="margin-right:5px"><?php echo e(__('Preferred Date')); ?>: </h2>
                                        <p> <?php echo e(date('d-m-Y',strtotime($getTrialClass->prefer_date))); ?><br></p>
                                    </div>
                                </li>

                                <li>
                                    <div class="list-item">
                                        <h2 style="margin-right:5px"><?php echo e(__('Preferred Time')); ?>: </h2>
                                        <p> <?php echo e(date('h:i A',strtotime($getTrialClass->prefer_time))); ?><br></p>
                                    </div>
                                </li>

                                <?php if($getTrialClass->course_id): ?>
                                    <li>
                                        <div class="list-item">
                                            <h2 style="margin-right:5px"><?php echo e(__('Course')); ?>: </h2>
                                            <p> <?php echo e($getTrialClass->course?->title); ?><br></p>
                                        </div>
                                    </li>
                                <?php endif; ?>
                            

                                <li>
                                    <div class="list-item">
                                        <h2 style="margin-right:5px"><?php echo e(__('No. Of Joined Students')); ?>: </h2>
                                        <p> <?php echo e($student->no_of_joined_students); ?><br></p>
                                    </div>
                                </li>


                                <li>
                                    <div class="list-item">
                                        <h2 style="margin-right:5px"><?php echo e(__('Preferred Teacher')); ?>: </h2>
                                        <p> <?php echo e($student->preferred_teacher); ?><br></p>
                                    </div>
                                </li>

                                <li>
                                    <div class="list-item">
                                        <h2 style="margin-right:5px"><?php echo e(__('Learn About CEF Online')); ?>: </h2>
                                        <p> <?php echo e($student->learn_about_lms); ?><br></p>
                                    </div>
                                </li>

                                



                            
                            </ul>
                        </div>

           
                    </div>
                </div>
                <?php endif; ?>

                
                <div class="col-lg-8 col-md-7">
                    <div class="profile__status__area">
                        <div class="row">
                            <div class="col-lg-12 col-md-12">
                                <div class="status__item bg-style">
                                    <div class="status-img">
                                        <img src="<?php echo e(asset('admin/images/status-icon/done.png')); ?>" alt="icon">
                                    </div>
                                    <div class="status-text">
                                        <h2><?php echo e(studentCoursesCount($student->user_id)); ?></h2>
                                        <p><?php echo e(__('Total Enrolled Courses')); ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="profile__timeline__area bg-style">
                        <div class="item-title">
                            <h2><?php echo e(__('Enrolled Courses')); ?></h2>
                        </div>
                        <div class="profile__table">
                            <table class="table-style">
                                <thead>
                                <tr>
                                    <th><?php echo e(__('Enrollment ID')); ?></th>
                                    <th><?php echo e(__('Course ID')); ?></th>
                                    <th><?php echo e(__('Image')); ?></th>
                                    <th><?php echo e(__('Title')); ?></th>
                                    <th><?php echo e(__('Validity')); ?></th>
                                    <th><?php echo e(__('Fee')); ?></th>
                                    <th><?php echo e(__('Admission Fee')); ?></th>
                                    <th><?php echo e(__('Course Type')); ?></th>
                                    <th><?php echo e(__('Created At')); ?></th>
                                    <th><?php echo e(__('Invoice Created At')); ?></th>
                                    <th><?php echo e(__('Action')); ?></th>
                                </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $enrollments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $enrollment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td>
                                            <?php echo e($enrollment->id); ?>

                                        </td>
                                        <td>
                                            <?php echo e($enrollment->course_id); ?>

                                        </td>
                                        <td>
                                            <?php if(isset($enrollment->course->uuid)): ?>
                                                <a target="_blank" href="<?php echo e(route('admin.course.view', [$enrollment->course->uuid])); ?>"><img src="<?php echo e(getImageFile(@$enrollment->course->image_path)); ?>" alt="course" class="img-fluid" width="80"></a>
                                            <?php else: ?>
                                                <img src="<?php echo e(getImageFile(@$enrollment->course->image_path)); ?>" alt="course" class="img-fluid" width="80">
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if(isset($enrollment->course->uuid)): ?>
                                                <span class="data-text"><a target="_blank" href="<?php echo e(route('admin.course.view', [$enrollment->course->uuid])); ?>"><?php echo e(@$enrollment->course->title); ?></a></span>
                                            <?php else: ?>
                                                <span class="data-text"><?php echo e(@$enrollment->course->title); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php echo e($enrollment->end_date); ?>

                                        </td>
                                        <td>
                                            <?php
                                                if($enrollment->discount_type == 0){
                                                    $discountValue = $enrollment->discount;
                                                }
                                                else if($enrollment->discount_type == 1){
                                                    $temp1 = $enrollment->discount/100;
                                                    $discountValue = $enrollment->original_price * $temp1;
                                                    
                                                }
                                            ?>
                                            <?php if($enrollment->original_price && $enrollment->original_price != 0.00): ?>
                                                Rs. <?php echo e(number_format($enrollment->net_original_price)); ?>

                                                <?php if($discountValue > 0): ?>  (-<?php echo e($discountValue); ?>)   <?php endif; ?>
                                            <?php endif; ?>
                                            
                                        </td>
                                        <td>
                                            <?php
                                                if($enrollment->discount_type_admission_fee == 0){
                                                    $discountValueAdmission = $enrollment->discount_admission_fee;
                                                }
                                                else if($enrollment->discount_type_admission_fee == 1){
                                                    $temp2 = $enrollment->discount_admission_fee/100;
                                                    $discountValueAdmission = $enrollment->admission_fee * $temp2;
                                                }
                                            ?>
                                            <?php if($enrollment->admission_fee && $enrollment->admission_fee != 0.00): ?>
                                                <?php echo e($enrollment->admission_fee); ?> (-<?php echo e($discountValueAdmission); ?>) (<?php echo e($enrollment->net_admission_fee); ?>)
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php
                                                if($enrollment->course?->course_type == 3){
                                                    $courseType = 'Live';
                                                }
                                                else{
                                                    $courseType = 'Self Learning';
                                                }
                                            ?>
                                            <?php echo e($courseType); ?>

                                        </td>
                                        <td>
                                            <?php echo e($enrollment->created_at ? $enrollment->created_at->toDateTimeString() : null); ?>

                                        </td>

                                        <td>
                                            <?php echo e($enrollment->invoice_generated_at ? date('Y-m-d h:i A',strtotime($enrollment->invoice_generated_at)) : null); ?>

                                        </td>

                                        <td>
                                            <span id="hidden_id" style="display: none"><?php echo e($enrollment->id); ?></span>
                                            <select name="status" class="status label-inline font-weight-bolder mb-1 badge badge-info">
                                                <option value="<?php echo e(ACCESS_PERIOD_ACTIVE); ?>" <?php if($enrollment->status == ACCESS_PERIOD_ACTIVE): ?> selected <?php endif; ?>><?php echo e(__('Active')); ?></option>
                                                <option value="<?php echo e(ACCESS_PERIOD_DEACTIVATE); ?>" <?php if($enrollment->status == ACCESS_PERIOD_DEACTIVATE): ?> selected <?php endif; ?>><?php echo e(__('Revoke')); ?></option>
                                                <?php if($enrollment->course?->course_type == 3): ?>
                                                <option value="generate_invoice"><?php echo e(__('Generate Invoice')); ?></option>
                                                <?php endif; ?>
                                            </select>

                                            <?php if($enrollment->course?->course_type == 3  ): ?>
                                                <?php if($enrollment->main_price != null): ?>
                                                    <?php if($enrollment->original_price == null): ?>
                                                        <div class="action__buttons">
                                                        <button class="ms-3">
                                                            <span data-formid="delete_row_form_<?php echo e($enrollment->id); ?>" class="deleteItem">
                                                                <img src="<?php echo e(asset('admin/images/icons/trash-2.svg')); ?>" alt="trash">
                                                            </span>
                                                        </button>
                                                    
                                                        <form action="<?php echo e(route('student_payment.delete_payment_enrollment', $enrollment->id)); ?>" method="post" id="delete_row_form_<?php echo e($enrollment->id); ?>">
                                                            <?php echo e(method_field('DELETE')); ?>

                                                            <input type="hidden" name="_token" value="<?php echo e(csrf_token()); ?>">
                                                        </form>
                                                        </div>
                                                    <?php elseif($enrollment->main_price == 0.00): ?>
                                                        <div class="action__buttons">
                                                        <button class="ms-3">
                                                            <span data-formid="delete_row_form_<?php echo e($enrollment->id); ?>" class="deleteItem">
                                                                <img src="<?php echo e(asset('admin/images/icons/trash-2.svg')); ?>" alt="trash">
                                                            </span>
                                                        </button>
                                                    
                                                        <form action="<?php echo e(route('student_payment.delete_payment_enrollment', $enrollment->id)); ?>" method="post" id="delete_row_form_<?php echo e($enrollment->id); ?>">
                                                            <?php echo e(method_field('DELETE')); ?>

                                                            <input type="hidden" name="_token" value="<?php echo e(csrf_token()); ?>">
                                                        </form>
                                                        </div>
                                                    <?php endif; ?>
                                                <?php elseif($enrollment->main_price == null && $enrollment->price == null && $enrollment->original_price == null): ?>
                                                    <div class="action__buttons">
                                                    <button class="ms-3">
                                                        <span data-formid="delete_row_form_<?php echo e($enrollment->id); ?>" class="deleteItem">
                                                            <img src="<?php echo e(asset('admin/images/icons/trash-2.svg')); ?>" alt="trash">
                                                        </span>
                                                    </button>
                                                
                                                    <form action="<?php echo e(route('student_payment.delete_payment_enrollment', $enrollment->id)); ?>" method="post" id="delete_row_form_<?php echo e($enrollment->id); ?>">
                                                        <?php echo e(method_field('DELETE')); ?>

                                                        <input type="hidden" name="_token" value="<?php echo e(csrf_token()); ?>">
                                                    </form>
                                                    </div>
                                                <?php endif; ?>

                                             
                                            <?php endif; ?>
                                           

                                        </td>
                                      
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                            <div class="mt-3">
                                <?php echo e(@$enrollments->links()); ?>

                            </div>
                        </div>
                    </div>









                


                </div>
            </div>


            <hr>
            <div class="row">
                <div class="col-lg-12 col-md-12">
                        <!-- NEW: Other Records (Payments / Invoices / Purchases) -->
                        <div class="profile__timeline__area bg-style mt-4">
                            <div class="item-title">
                                <h2><?php echo e(__('Monthly Fee History/ Paid')); ?></h2>
                            </div>
                        
                            <div class="profile__table">
                                <table class="table-style">
                                    <thead>
                                        <tr>
                                            <th style="width:100px"><?php echo e(__('Payment ID')); ?></th>
                                            <th style="width:30px"><?php echo e(__('Course')); ?></th>
                                            <th style="width:100px"><?php echo e(__('Fee')); ?></th>
                                            <th style="width:100px"><?php echo e(__('Admission Fee')); ?></th>
                                            <th style="width:100px"><?php echo e(__('Method')); ?></th>
                                            <th style="width:100px"><?php echo e(__('Status')); ?></th>
                                            <th style="width:100px"><?php echo e(__('Trans ID')); ?></th>
                                            
                                            <th style="width:100px"><?php echo e(__('Month')); ?></th>
                                            <th style="width:100px"><?php echo e(__('Year')); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__empty_1 = true; $__currentLoopData = $paidPayments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                            <tr class="removable-item">
                                                <td style="width:100px">
                                                    <?php echo e("LMS-P-".$payment->order?->id); ?>

                                                </td>
                                                <td style="width:100px">
                                                    <?php if($payment->course): ?>
                                                        <a href="<?php echo e(route('admin.course.view', [$payment->course->uuid])); ?>" class="btn-action mr-30" title="View Details">
                                                        <?php echo e($payment->course->title); ?>

                                                        </a>
                                                    <?php endif; ?> 
                                                </td>
                                                <td>
                                                    <?php
                                                        if($payment->discount_type == 0){
                                                            $discountValue = $payment->discount;
                                                        }
                                                        else if($payment->discount_type == 1){
                                                            $temp1 = $payment->discount/100;
                                                            $discountValue = $payment->original_price * $temp1;

                                                        }
                                                    ?>
                                                    <?php if($payment->original_price): ?>
                                                        <?php echo e(get_currency_symbol()); ?> <?php echo e($payment->original_price); ?> (-<?php echo e($discountValue); ?>) (<?php echo e($payment->net_original_price); ?>)  
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php
                                                        if($payment->discount_type_admission_fee == 0){
                                                            $discountValueAdmission = $payment->discount_admission_fee;
                                                        }
                                                        else if($payment->discount_type_admission_fee == 1){
                                                            $temp2 = $payment->discount_admission_fee/100;
                                                            $discountValueAdmission = $payment->admission_fee * $temp2;
                                                        }
                                                    ?>
                                                    <?php if($payment->admission_fee): ?>
                                                        <?php echo e(get_currency_symbol()); ?> <?php echo e($payment->admission_fee); ?> (-<?php echo e($discountValueAdmission); ?>) (<?php echo e($payment->net_admission_fee); ?>)
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php
                                                        if($payment->order?->payment_method == 'meezan_bank'){
                                                            // $paymentMethod = 'Meezan Bank';
                                                            $paymentMethod = 'meezan_bank';
                                                        }
                                                        else if($payment->order?->payment_method == 'faysal_bank'){
                                                            // $paymentMethod = 'Faysal Bank';
                                                            $paymentMethod = 'faysal_bank';
                                                        }
                                                        else{
                                                            $paymentMethod = $payment->order?->payment_method;
                                                        }
                                                    ?>
                                                    <?php echo e($paymentMethod); ?>

                                                </td>
                                                <td>
                                                    <button class="btn btn-success btn-sm" title="Paid">Paid</button>
                                                </td>
                                            
                                                <td style="width:100px">
                                                    <?php echo e($payment->order?->payment_id); ?>

                                                </td>
                                            
                                            
                                                
                                            
                                            
                                    
                                                <td>
                                                    <?php
                                                        if ($payment->month){
                                                             $shortMonthName = \Carbon\Carbon::create()->month($payment->month)->format('M');
                                                        } 
                                                        else{
                                                            $shortMonthName = date('M',strtotime($payment->created_at));
                                                        }
                                                    ?>
                                                        <?php echo e($shortMonthName); ?>

                                                </td>

                                                <td>
                                                    <?php if($payment->year): ?>
                                                        <?php echo e($payment->year); ?>

                                                    <?php else: ?>
                                                         <?php echo e(date('Y',strtotime($payment->created_at))); ?>

                                                    <?php endif; ?>
                                                   
                                                </td>

                                                
                                            </tr>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                    <tr>
                                                        <td colspan="6" class="text-center"><?php echo e(__('No records found')); ?></td>
                                                    </tr>
                                                <?php endif; ?>
                                    </tbody>
                                </table>
                            
                                <div class="mt-3">
                                    <?php echo e($paidPayments->links()); ?>

                                </div>
                            </div>
                        </div>
                        <!-- END NEW -->
                </div>
            </div>


            <hr>
            <div class="row">
                <div class="col-lg-12 col-md-12">
                        <!-- NEW: Other Records (Payments / Invoices / Purchases) -->
                        <div class="profile__timeline__area bg-style mt-4">
                            <div class="item-title">
                                <h2><?php echo e(__('Monthly Fee History/ Pending')); ?></h2>
                            </div>
                        
                            <div class="profile__table">
                                <table class="table-style">
                                    <thead>
                                        <tr>
                                            <th><?php echo e(__('ID')); ?></th>
                                            <th><?php echo e(__('Course')); ?></th>
                                            <th><?php echo e(__('Fee')); ?></th>
                                            <th><?php echo e(__('Admission Fee')); ?></th>
                                            <th><?php echo e(__('Status')); ?></th>
                                            <th><?php echo e(__('Month')); ?></th>
                                            <th><?php echo e(__('Year')); ?></th>
                                            <th><?php echo e(__('Action')); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                         <?php
                                            $i = 0;
                                        ?>
                                        <?php $__empty_1 = true; $__currentLoopData = $pendingPayments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                            <tr class="removable-item">
                                                    <td>
                                                        <?php echo e(++$i); ?>

                                                    </td>
                                              
                                                    <td>
                                                        <?php if($payment->course): ?>
                                                            <a href="<?php echo e(route('admin.course.view', [$payment->course?->uuid])); ?>" class="btn-action mr-30" title="View Details">
                                                            <?php echo e($payment->course->title); ?>

                                                            </a>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                            if($payment->discount_type == 0){
                                                                $discountValue = $payment->discount;
                                                            }
                                                            else if($payment->discount_type == 1){
                                                                $temp1 = $payment->discount/100;
                                                                $discountValue = $payment->original_price * $temp1;

                                                            }
                                                        ?>
                                                        <?php if($payment->original_price && $payment->original_price != 0.00): ?>
                                                            <?php echo e(get_currency_symbol()); ?> <?php echo e($payment->original_price); ?> (-<?php echo e($discountValue); ?>) (<?php echo e($payment->net_original_price); ?>)  
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                            if($payment->discount_type_admission_fee == 0){
                                                                $discountValueAdmission = $payment->discount_admission_fee;
                                                            }
                                                            else if($payment->discount_type_admission_fee == 1){
                                                                $temp2 = $payment->discount_admission_fee/100;
                                                                $discountValueAdmission = $payment->admission_fee * $temp2;
                                                            }
                                                        ?>
                                                        <?php if($payment->admission_fee && $payment->admission_fee != 0.00): ?>
                                                            <?php echo e(get_currency_symbol()); ?> <?php echo e($payment->admission_fee); ?> (-<?php echo e($discountValueAdmission); ?>) (<?php echo e($payment->net_admission_fee); ?>)
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-danger btn-sm" title="Unpaid">UnPaid</button>
                                                        
                                                    </td>
                                                    <td>
                                                        <?php
                                                            if ($payment->month){
                                                                 $shortMonthName = \Carbon\Carbon::create()->month($payment->month)->format('M');
                                                            } 
                                                            else{
                                                                $shortMonthName = date('M',strtotime($payment->created_at));
                                                            }
                                                        ?>
                                                            <?php echo e($shortMonthName); ?>

                                                    </td>
                                                
                                                    <td>
                                                        <?php if($payment->year): ?>
                                                            <?php echo e($payment->year); ?>

                                                        <?php else: ?>
                                                             <?php echo e(date('Y',strtotime($payment->created_at))); ?>

                                                        <?php endif; ?>
                                                    
                                                    </td>
                                                    <td>
                                                        
                                                        <div class="action__buttons">
                                                               <?php if($payment->invoice_pdf_path): ?>
                                                                <a href="<?php echo e(route('admin.cart.download.voucher', $payment->id)); ?>"
                                                                   class="btn btn-sm btn-success mt-1" target="_blank">
                                                                    <?php echo e(__('Download PDF')); ?>

                                                                </a>
                                                            <?php endif; ?>


                                                        <a href="<?php echo e(route('student_payment.edit_payment_3', $payment->id)); ?>" class="btn-action mr-30" title="Edit Details">
                                                            <img src="<?php echo e(asset('admin/images/icons/edit-2.svg')); ?>" alt="edit">
                                                        </a>
                                                        <button class="ms-3">
                                                            <span data-formid="delete_row_form_<?php echo e($payment->id); ?>" class="deleteItem">
                                                                <img src="<?php echo e(asset('admin/images/icons/trash-2.svg')); ?>" alt="trash">
                                                            </span>
                                                        </button>
                                                    
                                                        <form action="<?php echo e(route('student_payment.delete_payment', $payment->id)); ?>" method="post" id="delete_row_form_<?php echo e($payment->id); ?>">
                                                            <?php echo e(method_field('DELETE')); ?>

                                                            <input type="hidden" name="_token" value="<?php echo e(csrf_token()); ?>">
                                                        </form>

                                                        </div>
                                                    </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                            <tr>
                                                <td colspan="6" class="text-center"><?php echo e(__('No records found')); ?></td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            
                                <div class="mt-3">
                                    <?php echo e($pendingPayments->links()); ?>

                                </div>
                            </div>
                        </div>
                        <!-- END NEW -->
                </div>
            </div>


         


        </div>
    </div>
    <!-- Page content area end -->
<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
<script>
'use strict';

$(".status").change(function () {
    var id = $(this).closest('tr').find('#hidden_id').html();
    var selectedValue = $(this).val();

        console.log(selectedValue);
    // if (selectedValue.startsWith('change_status_')) {
    //     var status_value = selectedValue.replace('change_status_', '');
    //     Swal.fire({
    //         title: "<?php echo e(__('Are you sure to change status?')); ?>",
    //         text: "<?php echo e(__('You won`t be able to revert this!')); ?>",
    //         icon: "warning",
    //         showCancelButton: true,
    //         confirmButtonText: "<?php echo e(__('Yes, Change it!')); ?>",
    //         cancelButtonText: "<?php echo e(__('No, cancel!')); ?>",
    //         reverseButtons: true
    //     }).then(function (result) {
    //         if (result.value) {
    //             $.ajax({
    //                 type: "POST",
    //                 url: "<?php echo e(route('admin.student.changeEnrollmentStatus')); ?>",
    //                 data: {"status": status_value, "id": id, "_token": "<?php echo e(csrf_token()); ?>"},
    //                 success: function () {
    //                     toastr.options.positionClass = 'toast-bottom-right';
    //                     toastr.success('', '<?php echo e(__("Enrollment status has been updated")); ?>');
    //                 },
    //                 error: function () {
    //                     alert("Error!");
    //                 },
    //             });
    //         }
    //     });
    // }
    if (selectedValue == 1 || selectedValue == 0) {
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
                    data: {"status": selectedValue, "id": id, "_token": "<?php echo e(csrf_token()); ?>"},
                    success: function () {
                        toastr.options.positionClass = 'toast-bottom-right';
                        toastr.success('', '<?php echo e(__("Enrollment status has been updated")); ?>');
                    },
                    error: function () {
                        alert("Error!");
                    },
                });
            }
        });
    }  
    else if (selectedValue === 'generate_invoice') {
        Swal.fire({
            title: "<?php echo e(__('Generate Invoice?')); ?>",
            text: "<?php echo e(__('An invoice will be generated for this enrollment.')); ?>",
            icon: "question",
            showCancelButton: true,
            confirmButtonText: "<?php echo e(__('Yes, Generate')); ?>",
            cancelButtonText: "<?php echo e(__('Cancel')); ?>",
            reverseButtons: true
        }).then(function (result) {
            if (result.value) {
                $.ajax({
                    type: "POST",
                    url: "<?php echo e(route('admin.student.generateInvoice')); ?>", // 👈 you will define this route later
                    data: {"enrollment_id": id, "_token": "<?php echo e(csrf_token()); ?>"},
                    success: function (response) {
                        toastr.options.positionClass = 'toast-bottom-right';
                        toastr.success('', '<?php echo e(__("Invoice generated successfully")); ?>');
                    },
                    error: function () {
                        toastr.error('', '<?php echo e(__("Failed to generate invoice")); ?>');
                    },
                });
            }
        });
    }
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/obaid/lms2/lms-backend/resources/views/admin/student/view.blade.php ENDPATH**/ ?>