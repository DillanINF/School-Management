<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'School Management System'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#EEF2FF',
                            100: '#E0E7FF',
                            500: '#6366F1',
                            600: '#4F46E5',
                            700: '#4338CA',
                            900: '#312E81'
                        },
                        secondary: '#10B981',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    boxShadow: {
                        'soft': '0 2px 15px -3px rgba(0, 0, 0, 0.07), 0 10px 20px -2px rgba(0, 0, 0, 0.04)',
                        'card': '0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06)',
                    }
                }
            }
        }
    </script>
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        
        /* Smooth scrollbar - Minimalist */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #ffffff;
        }
        ::-webkit-scrollbar-thumb {
            background: #000000;
            border-radius: 3px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #333333;
        }
        
        /* Sidebar - Minimalist Black & White */
        .sidebar-link {
            transition: all 0.2s ease;
            position: relative;
            border-left: 2px solid transparent;
        }
        .sidebar-link:hover {
            background: #f8f8f8;
            border-left: 2px solid #000000;
        }
        .sidebar-link.active {
            background: #f5f5f5;
            border-left: 2px solid #000000;
            color: #000000;
            font-weight: 500;
        }
        
        /* Submenu */
        .submenu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }
        .submenu.active {
            max-height: 600px;
        }
        
        /* Card - Minimalist */
        .card-minimal {
            background: #ffffff;
            border: 1px solid #e5e5e5;
            transition: all 0.3s ease;
        }
        .card-minimal:hover {
            border-color: #000000;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }
        
        /* Buttons - Minimalist */
        .btn-black {
            background: #000000;
            color: #ffffff;
            transition: all 0.2s ease;
        }
        .btn-black:hover {
            background: #333333;
        }
        .btn-white {
            background: #ffffff;
            color: #000000;
            border: 1px solid #000000;
            transition: all 0.2s ease;
        }
        .btn-white:hover {
            background: #000000;
            color: #ffffff;
        }
        
        /* Stats Card - Minimalist */
        .stat-card {
            background: #ffffff;
            border: 1px solid #e5e5e5;
            transition: all 0.3s ease;
        }
        .stat-card:hover {
            border-color: #000000;
            transform: translateY(-2px);
        }
        
        /* Table - Minimalist */
        .table-minimal {
            background: #ffffff;
            border: 1px solid #e5e5e5;
        }
        .table-minimal thead {
            background: #fafafa;
            border-bottom: 2px solid #000000;
        }
        .table-minimal tbody tr {
            border-bottom: 1px solid #f0f0f0;
            transition: background 0.2s ease;
        }
        .table-minimal tbody tr:hover {
            background: #fafafa;
        }
        
        /* Input - Minimalist */
        .input-minimal {
            border: 1px solid #e5e5e5;
            transition: all 0.2s ease;
        }
        .input-minimal:focus {
            border-color: #000000;
            outline: none;
            box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.05);
        }
        
        /* Badge - Minimalist */
        .badge-black {
            background: #000000;
            color: #ffffff;
            font-size: 0.75rem;
            padding: 0.25rem 0.75rem;
            border-radius: 4px;
        }
        .badge-white {
            background: #ffffff;
            color: #000000;
            border: 1px solid #000000;
            font-size: 0.75rem;
            padding: 0.25rem 0.75rem;
            border-radius: 4px;
        }
        
        /* Loading - Minimalist */
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        .loading {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        
        /* Divider */
        .divider {
            height: 1px;
            background: #e5e5e5;
        }
        
        /* Shadow - Minimal */
        .shadow-minimal {
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
        }
        .shadow-minimal-lg {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }
    </style>
</head>
<body class="bg-white min-h-screen">
