<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title>SurevyCXM - QDegrees</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo e(asset('dashboard-css/style.css')); ?>" rel="stylesheet">
    <link rel="icon" type="image/png" href="<?php echo e(asset('dashboard-img/favicon.png')); ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <link href="https://cdn.jsdelivr.net/npm/@coreui/coreui-pro@5.9.0/dist/css/coreui.min.css" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <link href="<?php echo e(asset('dashboard-css/ai-style.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('dashboard-css/ai-style-2.css')); ?>" rel="stylesheet">

    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

</head>


<body>
    <header class="mainHeader">
        <div class="container-fluid">
            <figure class="mb-0">
                <img src="<?php echo e(asset('dashboard-img/logo.svg')); ?>" alt="" style="width: 90px; height: auto;">
                
            </figure>
        </div>

    </header>

    <div class="sideBar">
        <div class="sideBarMenu">
            <ul class="mt-3">
                <li class="<?php echo e(request()->routeIs('summary.dashboard') ? 'current' : ''); ?>">
                    <a href="<?php echo e(route('summary.dashboard')); ?>" wire:navigate>Dashboard</a>
                </li>
                <li class="<?php echo e(request()->routeIs('demo.dashboard') ? 'current' : ''); ?>">
                    <a href="<?php echo e(route('demo.dashboard')); ?>" wire:navigate>Geographical Drilldown </a>
                </li>
                <li class="<?php echo e(request()->routeIs('sentiment.chart') ? 'current' : ''); ?>">
                    <a href="<?php echo e(route('sentiment.chart')); ?>">Category & Sentiment</a>
                </li>
                <li class="<?php echo e(request()->routeIs('demo.nps.search') ? 'current' : ''); ?>">
                    <a href="<?php echo e(route('demo.nps.search')); ?>" wire:navigate>NPS Search</a>
                </li>
                <li class="<?php echo e(request()->routeIs('regionNps') ? 'current' : ''); ?>">
                    <a href="<?php echo e(route('regionNps')); ?>">State Wise NPS </a>
                </li>
                <li class="<?php echo e(request()->routeIs('demo.crosstab') ? 'current' : ''); ?>">
                    <a href="<?php echo e(route('demo.crosstab')); ?>" wire:navigate>Crosstab</a>
                </li>
                <li class="<?php echo e(request()->routeIs('demo.quadrant') ? 'current' : ''); ?>">
                    <a href="<?php echo e(route('demo.quadrant')); ?>">Quadrant</a>
                </li>
                <li class="<?php echo e(request()->routeIs('demo.social.media.tabs') ? 'current' : ''); ?>">
                    <a href="<?php echo e(route('demo.social.media.tabs')); ?>" wire:navigate>Social Media VOC</a>
                </li>
                <li class="<?php echo e(request()->routeIs('user') ? 'current' : ''); ?>">
                    <a href="<?php echo e(route('user')); ?>" wire:navigate>User Management</a>
                </li>
                <li class="<?php echo e(request()->routeIs('ai.index') ? 'current' : ''); ?>">
                    <a href="<?php echo e(route('ai.index')); ?>" wire:navigate>Ai Analyzer</a>
                </li>
            </ul>

            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="logoutBtn mt-4">
                    <img src="<?php echo e(asset('dashboard-img/logoutIocn.svg')); ?>" alt="Log Out" width="20"> Log Out
                </button>
            </form>
        </div>
    </div>

    <main>
        <?php echo $__env->yieldContent('content'); ?>

        

        


    </main>

    <!-- AI Chat Floating Button -->
    <?php if(!request()->routeIs('ai.index')): ?>
        <div class="ai-chat-container">
            <div class="ai-chat-float" onclick="window.location.href='<?php echo e(route('ai.index')); ?>'">
                <div class="ai-chat-bubble">
                    <lottie-player src="<?php echo e(asset('dashboard-img/ai-robot-chatbot.json')); ?>" background="transparent"
                        speed="1" style="width: 60px; height: 60px;" loop autoplay>
                    </lottie-player>
                </div>
                <div class="ai-chat-tooltip">
                    <div class="ai-chat-heading">QDex AI</div>
                    <div class="ai-chat-subtext">Ask me anything</div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <style>

    </style>

    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>

</body>

</html>
<?php /**PATH C:\laragon\www\surveyCXM\resources\views/demo/app.blade.php ENDPATH**/ ?>