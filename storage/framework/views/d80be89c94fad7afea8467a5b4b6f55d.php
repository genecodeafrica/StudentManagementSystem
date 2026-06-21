<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Federal Polytechnic Bauchi - Student Management'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-green: #1B5E20;
            --secondary-green: #2E7D32;
            --accent-green: #4CAF50;
            --light-green: #E8F5E9;
            --dark-green: #0D3B10;
            --gold: #FFC107;
            --sidebar-width: 280px;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: #f0f2f5;
            overflow-x: hidden;
        }
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, var(--primary-green) 0%, var(--dark-green) 100%);
            color: white;
            z-index: 1000;
            transition: all 0.3s ease;
            overflow-y: auto;
            box-shadow: 4px 0 20px rgba(0,0,0,0.15);
        }
        .sidebar-brand {
            padding: 1.5rem;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.15);
        }
        .sidebar-brand img {
            width: 70px;
            height: 70px;
            object-fit: contain;
            margin-bottom: 0.75rem;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));
        }
        .sidebar-brand h5 {
            margin: 0;
            font-weight: 700;
            font-size: 0.95rem;
            letter-spacing: 0.5px;
            line-height: 1.3;
        }
        .sidebar-brand small {
            color: var(--gold);
            font-size: 0.7rem;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .sidebar-menu { padding: 1rem 0; }
        .sidebar-menu .nav-link {
            color: rgba(255,255,255,0.85);
            padding: 0.85rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.9rem;
            transition: all 0.25s ease;
            text-decoration: none;
            border-left: 4px solid transparent;
            font-size: 0.9rem;
            font-weight: 500;
        }
        .sidebar-menu .nav-link:hover,
        .sidebar-menu .nav-link.active {
            color: white;
            background: rgba(255,255,255,0.12);
            border-left-color: var(--gold);
        }
        .sidebar-menu .nav-link i { font-size: 1.15rem; width: 24px; text-align: center; }
        .sidebar-divider {
            border-top: 1px solid rgba(255,255,255,0.12);
            margin: 0.75rem 1.5rem;
        }
        .sidebar-heading {
            padding: 0 1.5rem;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: rgba(255,255,255,0.5);
            margin-bottom: 0.5rem;
            font-weight: 600;
        }
        .main-content { margin-left: var(--sidebar-width); min-height: 100vh; transition: all 0.3s ease; }
        .top-navbar {
            background: white;
            box-shadow: 0 2px 15px rgba(0,0,0,0.06);
            padding: 1rem 1.75rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .top-navbar h4 { margin: 0; color: var(--primary-green); font-weight: 700; font-size: 1.25rem; }
        .user-dropdown {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            cursor: pointer;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            background: var(--light-green);
            transition: all 0.2s;
        }
        .user-dropdown:hover { background: #d4edda; }
        .user-avatar {
            width: 38px; height: 38px;
            background: linear-gradient(135deg, var(--primary-green), var(--accent-green));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 0.9rem;
        }
        .content-area { padding: 1.75rem; }
        .stat-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            padding: 1.5rem;
            border: none;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 4px; height: 100%;
            background: var(--accent-green);
            border-radius: 16px 0 0 16px;
        }
        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 8px 30px rgba(0,0,0,0.1); }
        .stat-card.primary::before { background: var(--primary-green); }
        .stat-card.success::before { background: #2E7D32; }
        .stat-card.info::before { background: #0288D1; }
        .stat-card.warning::before { background: var(--gold); }
        .stat-card.danger::before { background: #D32F2F; }
        .stat-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #78909C;
            font-weight: 600;
        }
        .stat-value {
            font-size: 1.75rem;
            font-weight: 700;
            color: #263238;
            margin: 0.4rem 0;
        }
        .stat-icon {
            font-size: 2.2rem;
            opacity: 0.15;
            position: absolute;
            right: 1.25rem;
            top: 50%;
            transform: translateY(-50%);
        }
        .data-table {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            overflow: hidden;
        }
        .data-table thead { background: var(--light-green); }
        .data-table th {
            font-weight: 600;
            color: var(--primary-green);
            border-bottom: 2px solid #C8E6C9;
            padding: 1rem 1.25rem;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .data-table td { padding: 1rem 1.25rem; vertical-align: middle; font-size: 0.9rem; }
        .data-table tbody tr:hover { background: #f8faf8; }
        .btn-fpb {
            padding: 0.6rem 1.25rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.25s ease;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
        }
        .btn-fpb-primary {
            background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
            color: white;
            box-shadow: 0 4px 15px rgba(27, 94, 32, 0.3);
        }
        .btn-fpb-primary:hover {
            background: linear-gradient(135deg, var(--dark-green), var(--primary-green));
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(27, 94, 32, 0.4);
        }
        .btn-fpb-success {
            background: linear-gradient(135deg, #2E7D32, #4CAF50);
            color: white;
            box-shadow: 0 4px 15px rgba(46, 125, 50, 0.3);
        }
        .btn-fpb-success:hover {
            background: linear-gradient(135deg, #1B5E20, #2E7D32);
            color: white;
            transform: translateY(-2px);
        }
        .btn-fpb-danger {
            background: linear-gradient(135deg, #D32F2F, #F44336);
            color: white;
        }
        .btn-fpb-danger:hover {
            background: linear-gradient(135deg, #B71C1C, #D32F2F);
            color: white;
            transform: translateY(-2px);
        }
        .btn-fpb-warning {
            background: linear-gradient(135deg, #F9A825, var(--gold));
            color: #333;
        }
        .btn-fpb-warning:hover {
            background: linear-gradient(135deg, #F57F17, #F9A825);
            color: #333;
            transform: translateY(-2px);
        }
        .btn-fpb-sm { padding: 0.4rem 0.75rem; font-size: 0.78rem; border-radius: 8px; }
        .form-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            padding: 2rem;
        }
        .form-label {
            font-weight: 600;
            color: #37474F;
            font-size: 0.82rem;
            margin-bottom: 0.4rem;
        }
        .form-control-fpb {
            border: 2px solid #E0E0E0;
            border-radius: 10px;
            padding: 0.65rem 0.9rem;
            font-size: 0.9rem;
            transition: all 0.2s ease;
            background: #FAFAFA;
        }
        .form-control-fpb:focus {
            border-color: var(--accent-green);
            box-shadow: 0 0 0 4px rgba(76, 175, 80, 0.15);
            background: white;
            outline: none;
        }
        .badge-fpb {
            padding: 0.4rem 0.85rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .badge-active { background: #E8F5E9; color: #1B5E20; }
        .badge-inactive { background: #FFEBEE; color: #C62828; }
        .badge-pending { background: #FFF8E1; color: #F57F17; }
        .badge-completed { background: #E3F2FD; color: #1565C0; }
        .badge-enrolled { background: #E8F5E9; color: #1B5E20; }
        .badge-dropped { background: #FFEBEE; color: #C62828; }
        .badge-paid { background: #E8F5E9; color: #1B5E20; }
        .badge-failed { background: #FFEBEE; color: #C62828; }
        .badge-refunded { background: #F3E5F5; color: #6A1B9A; }
        .badge-draft { background: #FFF8E1; color: #F57F17; }
        .badge-published { background: #E8F5E9; color: #1B5E20; }
        .badge-locked { background: #FFEBEE; color: #C62828; }
        .alert-fpb {
            border-radius: 12px;
            padding: 1rem 1.25rem;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 500;
            border: none;
        }
        .alert-fpb-success {
            background: #E8F5E9;
            color: #1B5E20;
            border-left: 4px solid #4CAF50;
        }
        .alert-fpb-danger {
            background: #FFEBEE;
            color: #C62828;
            border-left: 4px solid #F44336;
        }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        .page-header h5 {
            color: var(--primary-green);
            font-weight: 700;
            font-size: 1.3rem;
            margin: 0;
        }
        .page-header p {
            color: #78909C;
            font-size: 0.85rem;
            margin: 0.25rem 0 0;
        }
        .pagination-fpb .page-link {
            color: var(--primary-green);
            border: 1px solid #E0E0E0;
            padding: 0.5rem 0.85rem;
            font-size: 0.85rem;
            border-radius: 8px;
            margin: 0 2px;
        }
        .pagination-fpb .page-link:hover {
            background: var(--primary-green);
            color: white;
            border-color: var(--primary-green);
        }
        .pagination-fpb .page-item.active .page-link {
            background: var(--primary-green);
            border-color: var(--primary-green);
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in { animation: fadeInUp 0.4s ease; }
        .mobile-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--primary-green);
            cursor: pointer;
        }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.active { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .mobile-toggle { display: block !important; }
        }
        .avatar-circle {
            width: 40px; height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 0.85rem;
            background: linear-gradient(135deg, var(--primary-green), var(--accent-green));
        }
        .section-title {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--primary-green);
            font-weight: 700;
            margin-bottom: 1rem;
        }
    </style>
    <?php echo $__env->yieldContent('styles'); ?>
</head>
<body>
    <div class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Federal Polytechnic Bauchi Logo">
            <h5>The Federal Polytechnic<br>Bauchi</h5>
            <small>Technology for Self Reliance</small>
        </div>
        <div class="sidebar-menu">
            <div class="sidebar-heading">Main Menu</div>
            
            <?php if(auth()->guard()->check()): ?>
                <?php if(Auth::user()->role == 'admin'): ?>
                <a href="<?php echo e(route('dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                    <i class="bi bi-speedometer2"></i><span>Dashboard</span>
                </a>
                <div class="sidebar-divider"></div>
                <div class="sidebar-heading">Management</div>
                <a href="<?php echo e(route('students.index')); ?>" class="nav-link <?php echo e(request()->routeIs('students.*') ? 'active' : ''); ?>">
                    <i class="bi bi-people-fill"></i><span>Students</span>
                </a>
                <a href="<?php echo e(route('teachers.index')); ?>" class="nav-link <?php echo e(request()->routeIs('teachers.*') ? 'active' : ''); ?>">
                    <i class="bi bi-person-workspace"></i><span>Teachers</span>
                </a>
                <a href="<?php echo e(route('courses.index')); ?>" class="nav-link <?php echo e(request()->routeIs('courses.*') ? 'active' : ''); ?>">
                    <i class="bi bi-book-fill"></i><span>Courses</span>
                </a>
                <a href="<?php echo e(route('enrollments.index')); ?>" class="nav-link <?php echo e(request()->routeIs('enrollments.*') ? 'active' : ''); ?>">
                    <i class="bi bi-journal-check"></i><span>Enrollments</span>
                </a>
                <a href="<?php echo e(route('payments.index')); ?>" class="nav-link <?php echo e(request()->routeIs('payments.*') ? 'active' : ''); ?>">
                    <i class="bi bi-credit-card-fill"></i><span>Payments</span>
                </a>
                <a href="<?php echo e(route('results.index')); ?>" class="nav-link <?php echo e(request()->routeIs('results.*') ? 'active' : ''); ?>">
                    <i class="bi bi-award-fill"></i><span>Results</span>
                </a>
                <?php elseif(Auth::user()->role == 'teacher'): ?>
                <a href="<?php echo e(route('teacher.dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('teacher.dashboard') ? 'active' : ''); ?>">
                    <i class="bi bi-speedometer2"></i><span>My Dashboard</span>
                </a>
                <a href="<?php echo e(route('courses.index')); ?>" class="nav-link <?php echo e(request()->routeIs('courses.*') ? 'active' : ''); ?>">
                    <i class="bi bi-book-fill"></i><span>My Courses</span>
                </a>
                <?php elseif(Auth::user()->role == 'student'): ?>
                <a href="<?php echo e(route('student.dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('student.dashboard') ? 'active' : ''); ?>">
                    <i class="bi bi-speedometer2"></i><span>My Dashboard</span>
                </a>
                <a href="<?php echo e(route('courses.index')); ?>" class="nav-link <?php echo e(request()->routeIs('courses.*') ? 'active' : ''); ?>">
                    <i class="bi bi-book-fill"></i><span>My Courses</span>
                </a>
                <a href="<?php echo e(route('student.transcript')); ?>" class="nav-link <?php echo e(request()->routeIs('student.transcript') ? 'active' : ''); ?>">
                    <i class="bi bi-award-fill"></i><span>My Results</span>
                </a>
                <?php endif; ?>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>" class="nav-link <?php echo e(request()->routeIs('login') ? 'active' : ''); ?>">
                    <i class="bi bi-box-arrow-in-right"></i><span>Login</span>
                </a>
                <a href="<?php echo e(route('register')); ?>" class="nav-link <?php echo e(request()->routeIs('register') ? 'active' : ''); ?>">
                    <i class="bi bi-person-plus"></i><span>Register</span>
                </a>
            <?php endif; ?>
        </div>
    </div>
    <div class="main-content">
        <div class="top-navbar">
            <div class="d-flex align-items-center gap-3">
                <button class="mobile-toggle" id="sidebarToggle"><i class="bi bi-list"></i></button>
                <div>
                    <h4><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></h4>
                </div>
            </div>
            <?php if(auth()->guard()->check()): ?>
            <div class="dropdown">
                <div class="user-dropdown" data-bs-toggle="dropdown" style="cursor: pointer;">
                    <div class="text-end me-2 d-none d-md-block">
                        <div style="font-weight: 700; font-size: 0.85rem; color: var(--primary-green);"><?php echo e(Auth::user()->name); ?></div>
                        <div style="font-size: 0.7rem; color: #78909C; text-transform: uppercase;"><?php echo e(Auth::user()->role); ?></div>
                    </div>
                    <div class="user-avatar"><?php echo e(strtoupper(substr(Auth::user()->name, 0, 1))); ?></div>
                </div>
                <ul class="dropdown-menu dropdown-menu-end shadow" style="border: none; border-radius: 12px; margin-top: 0.5rem;">
                    <li><a class="dropdown-item py-2" href="<?php echo e(route('profile')); ?>" style="font-size: 0.9rem;"><i class="bi bi-person me-2 text-success"></i> Profile</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="<?php echo e(route('logout')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="dropdown-item py-2 text-danger" style="font-size: 0.9rem; background: none; border: none; width: 100%; text-align: left;">
                                <i class="bi bi-box-arrow-right me-2"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
            <?php else: ?>
            <a href="<?php echo e(route('login')); ?>" class="btn-fpb btn-fpb-success btn-fpb-sm">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </a>
            <?php endif; ?>
        </div>
        <div class="content-area">
            <?php if(session('success')): ?>
                <div class="alert-fpb alert-fpb-success animate-fade-in">
                    <i class="bi bi-check-circle-fill fs-5"></i>
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="alert-fpb alert-fpb-danger animate-fade-in">
                    <i class="bi bi-exclamation-circle-fill fs-5"></i>
                    <?php echo e(session('error')); ?>

                </div>
            <?php endif; ?>
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });
        setTimeout(function() {
            document.querySelectorAll('.alert-fpb').forEach(function(alert) {
                alert.style.opacity = '0';
                alert.style.transition = 'opacity 0.5s ease';
                setTimeout(function() { alert.remove(); }, 500);
            });
        }, 5000);
    </script>
    <?php echo $__env->yieldContent('scripts'); ?>
</body>
</html><?php /**PATH C:\xampp\htdocs\student-management-system\resources\views/layouts/app.blade.php ENDPATH**/ ?>