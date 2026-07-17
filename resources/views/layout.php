<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Kualifikasi Tender</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #1e3a8a; /* Deep Blue */
            --primary-light: #3b82f6;
            --primary-dark: #1e40af;
            --secondary: #0ea5e9; /* Light blue accent */
            --bg-color: #f3f4f6;
            --text-dark: #1f2937;
            --text-gray: #6b7280;
            --white: #ffffff;
            --border-color: #e5e7eb;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-dark);
            -webkit-font-smoothing: antialiased;
        }

        /* Top Navigation Bar */
        .top-navbar {
            background-color: var(--white);
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 40px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            position: relative;
            z-index: 10;
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
        }
        
        .logo-container span {
            color: #f59e0b; /* Yellow accent like SiKaP */
        }

        .top-menu {
            display: flex;
            gap: 25px;
        }

        .top-menu a {
            text-decoration: none;
            color: var(--primary);
            font-weight: 600;
            font-size: 14px;
            transition: color 0.3s;
            text-transform: uppercase;
        }

        .top-menu a:hover {
            color: var(--secondary);
        }

        .top-actions {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .btn-outline {
            border: 1px solid var(--primary);
            color: var(--primary);
            background: transparent;
            padding: 6px 16px;
            border-radius: 4px;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-outline:hover {
            background: var(--primary);
            color: var(--white);
        }
        
        .btn-solid {
            background: var(--primary);
            color: var(--white);
            padding: 6px 16px;
            border-radius: 4px;
            border: none;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-solid:hover {
            background: var(--primary-dark);
        }

        /* Hero Section with Secondary Menu */
        .hero-section {
            background-image: linear-gradient(135deg, rgba(30, 58, 138, 0.9), rgba(59, 130, 246, 0.8));
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            height: 350px;
            position: relative;
        }

        .secondary-menu {
            display: flex;
            justify-content: center;
            padding-top: 25px;
            gap: 30px;
            flex-wrap: wrap;
        }

        .secondary-menu a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            padding-bottom: 5px;
            transition: all 0.3s;
        }

        .secondary-menu a:hover {
            color: var(--white);
        }

        .secondary-menu a.active {
            color: var(--white);
            border-bottom: 3px solid var(--white);
            background: rgba(255, 255, 255, 0.1);
            padding: 5px 15px;
            border-radius: 4px 4px 0 0;
            margin-top: -5px;
        }

        /* Main Content Area */
        .main-container {
            max-width: 1100px;
            margin: 0 auto;
            margin-top: -150px; /* Overlap the hero section */
            position: relative;
            z-index: 5;
            padding-bottom: 50px;
        }

        .content-card {
            background-color: var(--white);
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            padding: 30px;
            min-height: 500px;
        }
        
        /* Shared UI Elements (Tables, Buttons, Alerts) */
        .page-title {
            color: var(--primary);
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f3f4f6;
        }
        
        .alert-info {
            background-color: #0f766e;
            color: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        
        .alert-info h4 {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
            font-size: 16px;
        }
        
        .alert-info ol {
            margin-left: 20px;
            font-size: 13px;
            line-height: 1.6;
        }
        
        .action-bar {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-bottom: 20px;
        }
        
        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--primary);
            color: white;
            padding: 8px 16px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .btn-action:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
        }
        
        .btn-action.warning { background: #f59e0b; color: white; }
        .btn-action.warning:hover { background: #d97706; }
        .btn-action.danger { background: #ef4444; color: white; }
        .btn-action.danger:hover { background: #dc2626; }
        .btn-action.success { background: #10b981; color: white; }
        .btn-action.success:hover { background: #059669; }
        
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        
        table th {
            background: #f8fafc;
            padding: 12px 15px;
            text-align: left;
            color: var(--text-gray);
            font-weight: 600;
            border-bottom: 2px solid var(--border-color);
        }
        
        table td {
            padding: 15px;
            border-bottom: 1px solid var(--border-color);
            vertical-align: middle;
            color: var(--text-dark);
        }
        
        table tr:hover {
            background-color: #f8fafc;
        }
        
        .badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            display: inline-block;
        }
        .badge.verified { background: #dcfce7; color: #166534; border: 1px solid #166534; }
        .badge.unverified { background: #fee2e2; color: #991b1b; border: 1px solid #991b1b; }
        
        /* Form styling */
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--text-dark);
            font-size: 14px;
        }
        .form-control, 
        input[type="text"], 
        input[type="number"], 
        input[type="date"], 
        input[type="tel"], 
        input[type="email"], 
        input[type="password"], 
        select, 
        textarea {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.3s;
            font-family: inherit;
        }
        .form-control:focus,
        input[type="text"]:focus, 
        input[type="number"]:focus, 
        input[type="date"]:focus, 
        input[type="tel"]:focus, 
        input[type="email"]:focus, 
        input[type="password"]:focus, 
        select:focus, 
        textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
    </style>
</head>
<body>

    <!-- Top Navbar -->
    <div class="top-navbar">
        <div class="logo-container">
            <i class="fas fa-check-circle" style="color: #f59e0b;"></i>
            Si<span>KaP</span> <span style="font-size: 14px; font-weight: 500; color: #6b7280; margin-left: 10px;">TENDER</span>
        </div>
        <div class="top-menu">
            <a href="/">BERANDA</a>
            <a href="#">MONITORING</a>
            <a href="#">KONTAK</a>
            <a href="#">SUMBER REFERENSI</a>
        </div>
        <div class="top-actions">
            <button class="btn-outline">ENGLISH</button>
            <button class="btn-solid">BAHASA</button>
            <button class="btn-solid" style="background: var(--primary-dark);">AKUN <i class="fas fa-chevron-down"></i></button>
        </div>
    </div>

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="secondary-menu" id="secondaryMenu">
            <a href="/" data-path="/">DASHBOARD</a>
            <a href="/companies" data-path="/companies">IDENTITAS</a>
            <a href="/statements" data-path="/statements">IZIN / AKTA</a>
            <a href="/personnels" data-path="/personnels">SDM / MANAJERIAL</a>
            <a href="/work-experiences" data-path="/work-experiences">PENGALAMAN</a>
            <a href="/equipments" data-path="/equipments">PERALATAN</a>
            <a href="/financials" data-path="/financials">PAJAK</a>
            <a href="/tender-packages" data-path="/tender-packages">PENILAIAN</a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-container">
        <div class="content-card">
            <?= $content ?? '' ?>
        </div>
    </div>

    <script>
        // Set active state on secondary menu based on current URL
        document.addEventListener('DOMContentLoaded', function() {
            const currentPath = window.location.pathname;
            const menuLinks = document.querySelectorAll('#secondaryMenu a');
            
            let matched = false;
            menuLinks.forEach(link => {
                const path = link.getAttribute('data-path');
                if (path !== '/' && currentPath.startsWith(path)) {
                    link.classList.add('active');
                    matched = true;
                }
            });
            
            if (!matched && currentPath === '/') {
                document.querySelector('#secondaryMenu a[data-path="/"]').classList.add('active');
            }
        });
    </script>
</body>
</html>
