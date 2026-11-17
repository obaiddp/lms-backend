<?php $__env->startSection('meta'); ?>
<?php
$metaData = getMeta('support_faq');
?>

<meta name="description" content="<?php echo e(__($metaData['meta_description'])); ?>">
<meta name="keywords" content="<?php echo e(__($metaData['meta_keyword'])); ?>">

<!-- Open Graph meta tags for social sharing -->
<meta property="og:type" content="Learning">
<meta property="og:title" content="<?php echo e(__($metaData['meta_title'])); ?>">
<meta property="og:description" content="<?php echo e(__($metaData['meta_description'])); ?>">
<meta property="og:image" content="<?php echo e(__($metaData['og_image'])); ?>">
<meta property="og:url" content="<?php echo e(url()->current()); ?>">

<meta property="og:site_name" content="<?php echo e(__(get_option('app_name'))); ?>">

<!-- Twitter Card meta tags for Twitter sharing -->
<meta name="twitter:card" content="Learning">
<meta name="twitter:title" content="<?php echo e(__($metaData['meta_title'])); ?>">
<meta name="twitter:description" content="<?php echo e(__($metaData['meta_description'])); ?>">
<meta name="twitter:image" content="<?php echo e(__($metaData['og_image'])); ?>">
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>

<div class="pt-20">
    <header class="breadcrumb-section px-3 xl:px-0">
        <nav aria-label="breadcrumb" class="home-page-container">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item">
                    <a href="<?php echo e(route('home')); ?>" class="aileron">
                        <i class="fas fa-home"></i>
                        Home
                    </a>
                </li>
                <li class="breadcrumb-separator">
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4.5 2.25L8.25 6L4.5 9.75" stroke="#77878F" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </li>
                <li class="breadcrumb-item active aileron" aria-current="page">Support Ticket</li>
            </ol>
        </nav>
    </header>


    <!-- FAQ Area Start -->
    <section class="faq-area support-tickets-page section-t-space">
        <div class="container">
            <div class="row">
                <div class="section-title text-center">
                    <h3 class="section-heading aileron"><?php echo e(__(get_option('support_faq_title'))); ?></h3>
                    <p class="section-sub-heading aileron"><?php echo e(__(get_option('support_faq_subtitle'))); ?></p>
                </div>
            </div>
            <div class="row">

                <!-- Tab Content-->
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="accordion" id="accordionExample">
                            <?php $count = true ?>
                            <?php $__currentLoopData = $faqQuestions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $faqQuestion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="heading<?php echo e($faqQuestion->id); ?>">
                                    <button class="accordion-button font-medium font-18 <?php echo e($count ? null : 'collapsed'); ?>" type="button" data-bs-toggle="collapse" style="background-color: #F0F5F2; border-radius: 10px 10px 0 0; padding: 20px;" data-bs-target="#collapse<?php echo e($faqQuestion->id); ?>"
                                        aria-expanded="<?php echo e($count ? 'true' : 'false'); ?>" aria-controls="collapse<?php echo e($faqQuestion->id); ?>">
                                        <?php echo e($key+1); ?>. <?php echo e(__($faqQuestion->question)); ?>


                                    </button>
                                </h2>
                                <div id="collapse<?php echo e($faqQuestion->id); ?>" style="background-color: #F0F5F2; border-radius: 0 0 10px 10px; padding: 20px;" class="accordion-collapse collapse <?php echo e($count ? 'show' : null); ?>" aria-labelledby="heading<?php echo e($faqQuestion->id); ?>" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <?php echo e(__($faqQuestion->answer)); ?>

                                    </div>
                                </div>
                            </div>
                            <?php $count = false ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="is-that-helpful-content text-center mt-30 pt-4">
                            <h5 class="mb-3"><?php echo e(__(get_option('ticket_title'))); ?></h5>
                            <h4 class="mb-3"><?php echo e(__(get_option('ticket_subtitle'))); ?></h4>
                            <div class="is-that-helpful-btns">
                                <a href="<?php echo e(route('student.support-ticket.create')); ?>" class="theme-btn theme-button1 default-hover-btn"><?php echo e(__('Create New Ticket')); ?></a>
                                <a href="<?php echo e(route('student.support-ticket.create')); ?>" class="theme-btn theme-button1 default-hover-btn green-theme-btn"><?php echo e(__('View Ticket')); ?></a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
    </section>
    <!-- FAQ Area End -->
</div>
<style>
    .breadcrumb-section {
        background: #F0F5F2 !important;
        padding-top: 10px !important;
        padding-bottom: 5px !important;
        width: 100%;
    }

    .breadcrumb {
        display: flex;
        align-items: center;
        padding: 0;
        margin: 0;
        list-style: none;
    }

    .breadcrumb-item {
        display: flex;
        align-items: center;
    }

    .breadcrumb-item a {
        text-decoration: none;
        color: inherit;
    }

    .breadcrumb-separator {
        margin: 0 8px;
        color: #6c757d;
    }

    .breadcrumb-item.active {
        color: #6c757d;
    }
</style>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/obaid/lms2/lms-backend/resources/views/frontend/student/support_ticket/faq.blade.php ENDPATH**/ ?>