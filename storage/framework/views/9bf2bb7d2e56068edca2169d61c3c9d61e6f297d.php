<?php $__env->startSection('meta'); ?>
<?php
$metaData = getMeta('course');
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
<div class="bg-page course-list">
    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.frontend.partials.header','data' => ['title' => 'A broad selection of courses','subtitle' => 'We found '.e($total_courses).' courses available for you','breadcrumbs' => [
        ['text' => 'Home', 'url' => url('/')],
        ['text' => 'Courses']
    ],'marginTop' => 'lg-mt-10','height' => 'h-25 md-h-30 lg-h-35','height2' => 'h-17 sm-h-21 md-h-19']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('frontend.partials.header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'A broad selection of courses','subtitle' => 'We found '.e($total_courses).' courses available for you','breadcrumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([
        ['text' => 'Home', 'url' => url('/')],
        ['text' => 'Courses']
    ]),'margin-top' => 'lg-mt-10','height' => 'h-25 md-h-30 lg-h-35','height2' => 'h-17 sm-h-21 md-h-19']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
    <!-- Courses Page Area Start -->
    <section class="courses-page-area section-t-space bg-white">
        <div class="home-page-container">
            <div class="row shop-content" style="width: 100%">
                <!-- Courses Sidebar start-->
                <?php echo $__env->make('frontend.course.render-sidebar-filter-part', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <!-- Courses Sidebar End-->
                <!-- Show all course area start-->
                <div class="col-md-12 col-lg-9 col-xl-9 show-all-course-area-wrap">
                    <!-- <div class="show-all-course-area"> -->
                        <!-- all courses grid Start-->
                        <!-- <div id="loading" class="no-course-found text-center d-none">
                            <div id="inner-status"><img src="<?php echo e(asset('frontend/assets/img/loader.svg')); ?>" alt="img" /></div>
                        </div> -->
                      
                        <div id="course-container">
                            <?php echo $__env->make('frontend.course.render-course-list', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                        </div>
                        <!-- all courses grid End-->

                    <!-- </div> -->
                </div>
                <!-- Show all course area End-->
            </div>
        </div>
    </section>
    <!-- Courses Page Area End -->
</div>

<!-- some important hidden id for filter.js -->
<input type="hidden" class="route" value="<?php echo e(route('getFilterCourse')); ?>">
<input type="hidden" class="fetch-data-route" value="<?php echo e(route('course.fetch-data')); ?>">
<input type="hidden" class="search_route" value="<?php echo e(route('search-course.list')); ?>">


<?php $__env->stopSection(); ?>
<?php $__env->startPush('script'); ?>
<script>
    var paginateRoute = "<?php echo e(route('courses')); ?>"
</script>
<script src="<?php echo e(asset('frontend/assets/js/course/filter.js')); ?>"></script>
<script src="<?php echo e(asset('frontend/assets/js/course/addToCart.js')); ?>"></script>
<script src="<?php echo e(asset('frontend/assets/js/course/addToWishlist.js')); ?>"></script>
<script src="<?php echo e(asset('frontend/assets/js/custom/search-course.js')); ?>"></script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/obaid/lms2/lms-backend/resources/views/frontend/course/course-list.blade.php ENDPATH**/ ?>