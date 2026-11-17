<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps([
'title' => '',
'subtitle' => '',
'breadcrumbs' => [],
'additionalClasses' => '',
'marginTop' => '',
'height' => '',
'height2' => '',
]) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps([
'title' => '',
'subtitle' => '',
'breadcrumbs' => [],
'additionalClasses' => '',
'marginTop' => '',
'height' => '',
'height2' => '',
]); ?>
<?php foreach (array_filter(([
'title' => '',
'subtitle' => '',
'breadcrumbs' => [],
'additionalClasses' => '',
'marginTop' => '',
'height' => '',
'height2' => '',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>

<header class="page-banner-header gradient-bg position-relative detail about <?php echo e($additionalClasses); ?>">
    <div class="course-header <?php echo e($height); ?>">
        <svg width="1440" height="581" viewBox="0 0 1440 581" fill="none" xmlns="http://www.w3.org/2000/svg">
            <g opacity="0.1">
                <path d="M-0.5 125H1439.5" stroke="white" />
                <path d="M-0.5 112H1439.5" stroke="white" />
                <path d="M-0.5 99H1439.5" stroke="white" />
                <path d="M-0.5 86H1439.5" stroke="white" />
                <path d="M-0.5 73H1439.5" stroke="white" />
                <path d="M-0.5 60H1439.5" stroke="white" />
                <path d="M-0.5 47H1439.5" stroke="white" />
                <path d="M-0.5 34H1439.5" stroke="white" />
                <path d="M-0.5 21H1439.5" stroke="white" />
                <path d="M-0.5 8H1439.5" stroke="white" />
                <path d="M-1 138H1439" stroke="white" />
                <path d="M-1 151H1439" stroke="white" />
                <path d="M-1 164H1439" stroke="white" />
                <path d="M-1 177H1439" stroke="white" />
                <path d="M-1 190H1439" stroke="white" />
                <path d="M-1 203H1439" stroke="white" />
                <path d="M-1 216H1439" stroke="white" />
                <path d="M-1 229H1439" stroke="white" />
                <path d="M-1 242H1439" stroke="white" />
                <path d="M-1 255H1439" stroke="white" />
                <path d="M-1 268H1439" stroke="white" />
                <path d="M-1 281H1439" stroke="white" />
                <path d="M-1 294H1439" stroke="white" />
                <path d="M-1 307H1439" stroke="white" />
                <path d="M-1 320H1439" stroke="white" />
                <path d="M-1 333H1439" stroke="white" />
                <path d="M-1 346H1439" stroke="white" />
                <path d="M-1 359H1439" stroke="white" />
                <path d="M-1 372H1439" stroke="white" />
                <path d="M-1 385H1439" stroke="white" />
                <path d="M-1 398H1439" stroke="white" />
                <path d="M-1 411H1439" stroke="white" />
                <path d="M-1 424H1439" stroke="white" />
                <path d="M-1 437H1439" stroke="white" />
                <path d="M-1 450H1439" stroke="white" />
                <path d="M-1 463H1439" stroke="white" />
                <path d="M-1 476H1439" stroke="white" />
                <path d="M-1 489H1439" stroke="white" />
                <path d="M-1 502H1439" stroke="white" />
                <path d="M-1 515H1439" stroke="white" />
                <path d="M-1 528H1439" stroke="white" />
                <path d="M-1 541H1439" stroke="white" />
                <path d="M-1 554H1439" stroke="white" />
                <path d="M-1 567H1439" stroke="white" />
                <path d="M-1 580H1439" stroke="white" />
                <path d="M12 -5V580" stroke="white" />
                <path d="M25 -5V580" stroke="white" />
                <path d="M38 -5V580" stroke="white" />
                <path d="M51 -5V580" stroke="white" />
                <path d="M64 -5V580" stroke="white" />
                <path d="M77 -5V580" stroke="white" />
                <path d="M90 -5V580" stroke="white" />
                <path d="M103 -5V580" stroke="white" />
                <path d="M116 -5V580" stroke="white" />
                <path d="M129 -5V580" stroke="white" />
                <path d="M142 -5V580" stroke="white" />
                <path d="M155 -5V580" stroke="white" />
                <path d="M168 -5V580" stroke="white" />
                <path d="M181 -5V580" stroke="white" />
                <path d="M194 -5V580" stroke="white" />
                <path d="M207 -5V580" stroke="white" />
                <path d="M220 -5V580" stroke="white" />
                <path d="M233 -5V580" stroke="white" />
                <path d="M246 -5V580" stroke="white" />
                <path d="M259 -5V580" stroke="white" />
                <path d="M272 -5V580" stroke="white" />
                <path d="M285 -5V580" stroke="white" />
                <path d="M298 -5V580" stroke="white" />
                <path d="M311 -5V580" stroke="white" />
                <path d="M324 -5V580" stroke="white" />
                <path d="M337 -5V580" stroke="white" />
                <path d="M350 -5V580" stroke="white" />
                <path d="M363 -5V580" stroke="white" />
                <path d="M376 -5V580" stroke="white" />
                <path d="M389 -5V580" stroke="white" />
                <path d="M402 -5V580" stroke="white" />
                <path d="M415 -5V580" stroke="white" />
                <path d="M428 -5V580" stroke="white" />
                <path d="M441 -5V580" stroke="white" />
                <path d="M454 -5V580" stroke="white" />
                <path d="M467 -5V580" stroke="white" />
                <path d="M480 -5V580" stroke="white" />
                <path d="M493 -5V580" stroke="white" />
                <path d="M506 -5V580" stroke="white" />
                <path d="M519 -5V580" stroke="white" />
                <path d="M532 -5V580" stroke="white" />
                <path d="M545 -5V580" stroke="white" />
                <path d="M558 -5V580" stroke="white" />
                <path d="M571 -5V580" stroke="white" />
                <path d="M584 -5V580" stroke="white" />
                <path d="M597 -5V580" stroke="white" />
                <path d="M610 -5V580" stroke="white" />
                <path d="M623 -5V580" stroke="white" />
                <path d="M636 -5V580" stroke="white" />
                <path d="M649 -5V580" stroke="white" />
                <path d="M662 -5V580" stroke="white" />
                <path d="M675 -5V580" stroke="white" />
                <path d="M688 -5V580" stroke="white" />
                <path d="M701 -5V580" stroke="white" />
                <path d="M714 -5V580" stroke="white" />
                <path d="M727 -5V580" stroke="white" />
                <path d="M740 -5V580" stroke="white" />
                <path d="M753 -5V580" stroke="white" />
                <path d="M766 -5V580" stroke="white" />
                <path d="M779 -5V580" stroke="white" />
                <path d="M792 -5V580" stroke="white" />
                <path d="M805 -5V580" stroke="white" />
                <path d="M818 -5V580" stroke="white" />
                <path d="M831 -5V580" stroke="white" />
                <path d="M844 -5V580" stroke="white" />
                <path d="M857 -5V580" stroke="white" />
                <path d="M870 -5V580" stroke="white" />
                <path d="M883 -5V580" stroke="white" />
                <path d="M896 -5V580" stroke="white" />
                <path d="M909 -5V580" stroke="white" />
                <path d="M922 -5V580" stroke="white" />
                <path d="M935 -5V580" stroke="white" />
                <path d="M948 -5V580" stroke="white" />
                <path d="M961 -5V580" stroke="white" />
                <path d="M974 -5V580" stroke="white" />
                <path d="M987 -5V580" stroke="white" />
                <path d="M1000 -5V580" stroke="white" />
                <path d="M1013 -5V580" stroke="white" />
                <path d="M1026 -5V580" stroke="white" />
                <path d="M1039 -5V580" stroke="white" />
                <path d="M1052 -5V580" stroke="white" />
                <path d="M1065 -5V580" stroke="white" />
                <path d="M1078 -5V580" stroke="white" />
                <path d="M1091 -5V580" stroke="white" />
                <path d="M1104 -5V580" stroke="white" />
                <path d="M1117 -5V580" stroke="white" />
                <path d="M1130 -5V580" stroke="white" />
                <path d="M1143 -5V580" stroke="white" />
                <path d="M1156 -5V580" stroke="white" />
                <path d="M1169 -5V580" stroke="white" />
                <path d="M1182 -5V580" stroke="white" />
                <path d="M1195 -5V580" stroke="white" />
                <path d="M1208 -5V580" stroke="white" />
                <path d="M1221 -5V580" stroke="white" />
                <path d="M1234 -5V580" stroke="white" />
                <path d="M1247 -5V580" stroke="white" />
                <path d="M1260 -5V580" stroke="white" />
                <path d="M1273 -5V580" stroke="white" />
                <path d="M1286 -5V580" stroke="white" />
                <path d="M1299 -5V580" stroke="white" />
                <path d="M1312 -5V580" stroke="white" />
                <path d="M1325 -5V580" stroke="white" />
                <path d="M1338 -5V580" stroke="white" />
                <path d="M1351 -5V580" stroke="white" />
                <path d="M1364 -5V580" stroke="white" />
                <path d="M1377 -5V580" stroke="white" />
                <path d="M1390 -5V580" stroke="white" />
                <path d="M1403 -5V580" stroke="white" />
                <path d="M1416 -5V580" stroke="white" />
                <path d="M1429 -5V580" stroke="white" />
            </g>
        </svg>
    </div>

    <div class="course-header-bg">
        <svg class="<?php echo e($height2); ?>" width="1280" height="388" viewBox="0 0 1420 429" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 9.99999C0 4.47715 4.47715 0 10 0H1410C1415.52 0 1420 4.47715 1420 10V290C1420 366.768 1357.77 429 1281 429H9.99997C4.47712 429 0 424.523 0 419V9.99999Z" fill="white" />
            <path fill-rule="evenodd" clip-rule="evenodd" d="M1419.65 299.932C1415.09 364.514 1366.41 416.914 1303.57 427.176C1320.08 416.527 1346.41 392.147 1349.73 354.099C1350 350.983 1352.45 348.449 1355.54 347.953C1372.92 345.16 1402.81 332.902 1419.65 299.932Z" fill="url(#paint0_linear_0_1)" />
            <defs>
                <linearGradient id="paint0_linear_0_1" x1="1414.5" y1="396" x2="1354.5" y2="348.5" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#CBD5E1" />
                    <stop offset="0.60943" stop-color="#A7ABB0" />
                </linearGradient>
            </defs>
        </svg>
    </div>

    <div class="section-overlay new-page-section">
        <div class="home-page-container">
            <div class="page-banner-content text-center">
                <svg class="mx-auto" width="116" height="84" viewBox="0 0 116 84" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g clip-path="url(#clip0_125_2271)">
                        <path d="M0.654297 80.8447C10.0109 82.0348 23.1324 86.3845 31.2922 79.8233C36.5203 75.6198 40.8659 70.3104 44.8869 65.0062C52.7349 54.6534 58.3415 40.2363 60.0953 27.5051C62.1351 12.6978 46.7264 15.8257 41.8143 25.8522C34.8128 40.1434 38.2962 66.5058 56.5774 70.9016C77.5546 75.9466 88.4765 50.6713 93.1552 35.2344C96.5041 24.1857 110.163 -7.0157 102.856 1.98869C98.32 7.57835 91.7403 11.0525 87.3638 16.6629C85.0738 19.5982 87.2943 19.7335 89.7797 17.715C93.8505 14.4083 97.7243 10.3399 100.725 6.07283C101.234 5.34769 104.024 0.538946 105.143 2.20662C108.769 7.61548 109.931 14.5069 113.543 20.1058" stroke="#8DC03E" stroke-width="2" stroke-linecap="round" />
                        <path d="M95.126 17.2481C101.64 18.9777 108.096 20.0496 114.604 21.4754C116.602 21.9132 113.885 21.6921 113.258 21.7307" stroke="#8DC03E" stroke-width="2" stroke-linecap="round" />
                    </g>
                    <defs>
                        <clipPath id="clip0_125_2271">
                            <rect width="116" height="84" fill="white" />
                        </clipPath>
                    </defs>
                </svg>

                <?php if($title): ?>
                <h3 class="page-banner-heading pb-15"><?php echo e($title); ?></h3>
                <?php endif; ?>

                <?php if(count($breadcrumbs) > 0): ?>
                <nav aria-label="breadcrumb" class="cat-text">
                    <ol class="breadcrumb justify-content-center">
                        <li class="me-2">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.875 16.25V12.5C11.875 12.3343 11.8092 12.1753 11.6919 12.0581C11.5747 11.9409 11.4158 11.875 11.25 11.875H8.75C8.58424 11.875 8.42527 11.9409 8.30806 12.0581C8.19085 12.1753 8.125 12.3343 8.125 12.5V16.25C8.125 16.4158 8.05915 16.5747 7.94194 16.692C7.82473 16.8092 7.66576 16.875 7.5 16.875H3.75C3.58424 16.875 3.42527 16.8092 3.30806 16.692C3.19085 16.5747 3.125 16.4158 3.125 16.25V9.02345C3.1264 8.93696 3.14509 8.85162 3.17998 8.77245C3.21486 8.69329 3.26523 8.62191 3.32812 8.56252L9.57812 2.88283C9.69334 2.77742 9.84384 2.71896 10 2.71896C10.1562 2.71896 10.3067 2.77742 10.4219 2.88283L16.6719 8.56252C16.7348 8.62191 16.7851 8.69329 16.82 8.77245C16.8549 8.85162 16.8736 8.93696 16.875 9.02345V16.25C16.875 16.4158 16.8092 16.5747 16.6919 16.692C16.5747 16.8092 16.4158 16.875 16.25 16.875H12.5C12.3342 16.875 12.1753 16.8092 12.0581 16.692C11.9408 16.5747 11.875 16.4158 11.875 16.25Z" stroke="#5F6C72" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </li>
                        <?php $__currentLoopData = $breadcrumbs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $breadcrumb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="breadcrumb-item font-14 <?php echo e($loop->last ? 'active' : ''); ?>">
                            <?php if(!$loop->last && isset($breadcrumb['url'])): ?>
                            <a href="<?php echo e($breadcrumb['url']); ?>"><?php echo e($breadcrumb['text']); ?></a>
                            <?php else: ?>
                            <?php echo e($breadcrumb['text']); ?>

                            <?php endif; ?>
                        </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ol>
                </nav>
                <?php endif; ?>
            </div>
            <?php if($subtitle): ?>
            <div class="page-banner-new-title <?php echo e($marginTop); ?>">
                <?php echo e($subtitle); ?>

            </div>
            <?php endif; ?>
        </div>
    </div>
</header><?php /**PATH /home/obaid/lms2/lms-backend/resources/views/components/frontend/partials/header.blade.php ENDPATH**/ ?>