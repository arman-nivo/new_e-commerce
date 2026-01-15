<html lang="<?php echo e(app()->getLocale()); ?>">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?php echo e(config('app.name', 'Laravel')); ?></title>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/js/app.js']); ?>

    <!-- Optional: Bootstrap 5 for improved UI -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Inter', sans-serif;
        }

        .navbar {
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .navbar-brand {
            font-weight: 600;
            color: #0d6efd !important;
        }

        .nav-link {
            color: #495057 !important;
            transition: color 0.2s ease;
        }

        .nav-link:hover {
            color: #0d6efd !important;
        }

        main {
            padding-top: 3rem;
            padding-bottom: 3rem;
        }

        .container {
            max-width: 1100px;
        }
    </style>
</head>

<body>
    <div id="app">
        <main style="background: linear-gradient(to right, #4a7691 0%, #75ba75 100%);">
            <div class="container">
                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<?php /**PATH /Users/hello/Documents/laravel/genzeefashion_new/resources/views/layouts/app.blade.php ENDPATH**/ ?>