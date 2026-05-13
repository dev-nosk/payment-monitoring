<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e(config('app.name', 'Payment Monitor')); ?></title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css">

    <style>
        :root{
            --primary-green:#198754;
            --primary-green-dark:#146c43;
            --soft-bg:#f6f8f7;
            --border:#e5e7eb;
        }

        body{
            background: var(--soft-bg);
        }

        .navbar{
            background: linear-gradient(135deg, var(--primary-green), var(--primary-green-dark)) !important;
        }

        .navbar-brand{
            font-weight:600;
            letter-spacing:.5px;
        }

        .btn-primary{
            background: var(--primary-green);
            border-color: var(--primary-green);
            border-radius:8px;
        }

        .btn-primary:hover{
            background: var(--primary-green-dark);
            border-color: var(--primary-green-dark);
        }

        .btn{
            border-radius:8px;
        }

        .table{
            background:#fff;
            border-radius:12px;
            overflow:hidden;
            box-shadow:0 2px 10px rgba(0,0,0,0.04);
        }

        .table thead{
            background:#f1f7f3;
        }

        .table-hover tbody tr:hover{
            background:#f5fbf7;
        }

        .card-soft{
            background:#fff;
            border:1px solid var(--border);
            border-radius:12px;
            padding:16px;
            box-shadow:0 2px 8px rgba(0,0,0,0.03);
        }

        .badge-paid     { background:#198754;color:#fff;padding:.25rem .5rem;border-radius:.25rem;}
        .badge-pending  { background:#ffc107;color:#000;padding:.25rem .5rem;border-radius:.25rem;}
        .badge-failed   { background:#dc3545;color:#fff;padding:.25rem .5rem;border-radius:.25rem;}
        .badge-refunded { background:#6c757d;color:#fff;padding:.25rem .5rem;border-radius:.25rem;}

        .modal-content{
            border-radius:12px;
            border:none;
            box-shadow:0 10px 30px rgba(0,0,0,0.15);
        }

        .navbar-text{
            color:#fff !important;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="<?php echo e(url('/')); ?>">
            💳 Payment Monitor
        </a>

        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <?php if(auth()->guard()->check()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('payments.index')); ?>">Payments</a>
                    </li>
                <?php endif; ?>
            </ul>

            <ul class="navbar-nav ms-auto align-items-center">
                <?php if(auth()->guard()->guest()): ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(route('login')); ?>">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(route('register')); ?>">Register</a></li>
                <?php else: ?>
                    <li class="nav-item me-3">
                        <span class="navbar-text">
                            <?php echo e(auth()->user()->name); ?>

                            (<?php echo e(auth()->user()->roles->pluck('name')->join(', ')); ?>)
                        </span>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="<?php echo e(route('logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button class="btn btn-light btn-sm">Logout</button>
                        </form>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="container">

    <?php if(session('status')): ?>
        <div class="alert alert-success"><?php echo e(session('status')); ?></div>
    <?php endif; ?>

    <?php echo $__env->yieldContent('content'); ?>

</main>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>

<script>
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});
</script>

<?php echo $__env->yieldPushContent('scripts'); ?>

</body>
</html><?php /**PATH C:\xampp\htdocs\payment-monitor\resources\views/layouts/app.blade.php ENDPATH**/ ?>