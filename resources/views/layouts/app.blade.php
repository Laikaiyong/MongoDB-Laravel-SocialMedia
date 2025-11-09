<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Social Media') - Social Media App</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', 'Cantarell', sans-serif;
            background-color: #f5f5f5;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Navbar */
        nav {
            background-color: white;
            border-bottom: 1px solid #eaeaea;
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .nav-brand {
            font-size: 24px;
            font-weight: bold;
            color: #1a8917;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 20px;
            list-style: none;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: color 0.2s;
        }

        .nav-links a:hover {
            color: #1a8917;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 24px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background-color: #1a8917;
            color: white;
        }

        .btn-primary:hover {
            background-color: #157c10;
        }

        .btn-secondary {
            background-color: #f0f0f0;
            color: #333;
            border: 1px solid #ddd;
        }

        .btn-secondary:hover {
            background-color: #e0e0e0;
        }

        .btn-danger {
            background-color: #e74c3c;
            color: white;
        }

        .btn-danger:hover {
            background-color: #c0392b;
        }

        /* Layout */
        .layout {
            display: grid;
            grid-template-columns: 280px 1fr 320px;
            gap: 20px;
            max-width: 1200px;
            margin: 20px auto;
        }

        .sidebar {
            padding: 20px;
            background: white;
            border-radius: 12px;
            height: fit-content;
            position: sticky;
            top: 80px;
        }

        .sidebar-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #1a8917;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .sidebar-nav a {
            padding: 12px 16px;
            text-decoration: none;
            color: #333;
            border-radius: 8px;
            transition: background-color 0.2s;
            display: block;
        }

        .sidebar-nav a:hover {
            background-color: #f0f0f0;
        }

        .sidebar-nav a.active {
            background-color: #e8f5e9;
            color: #1a8917;
            font-weight: 600;
        }

        .main {
            min-height: 70vh;
        }

        .main-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid #eaeaea;
        }

        .right-sidebar {
            padding: 20px;
            background: white;
            border-radius: 12px;
            height: fit-content;
            position: sticky;
            top: 80px;
        }

        /* Alerts */
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alert-warning {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeeba;
        }

        /* Form */
        .form-group {
            margin-bottom: 15px;
        }

        .form-label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-input,
        .form-textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-family: inherit;
            font-size: 14px;
        }

        .form-input:focus,
        .form-textarea:focus {
            outline: none;
            border-color: #1a8917;
            box-shadow: 0 0 0 3px rgba(26, 137, 23, 0.1);
        }

        .form-textarea {
            resize: vertical;
            min-height: 100px;
        }

        .form-error {
            color: #e74c3c;
            font-size: 13px;
            margin-top: 5px;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .layout {
                grid-template-columns: 1fr 320px;
            }

            .sidebar {
                display: none;
            }
        }

        @media (max-width: 768px) {
            .layout {
                grid-template-columns: 1fr;
            }

            .right-sidebar {
                display: none;
            }

            .nav-container {
                padding: 0 10px;
            }

            .nav-links {
                gap: 10px;
                font-size: 14px;
            }
        }
    </style>

    @stack('styles')
</head>
<body>
    <!-- Navigation -->
    <nav>
        <div class="nav-container">
            <a href="{{ route('dashboard') }}" class="nav-brand">Social</a>

            <ul class="nav-links">
                @auth
                    <li><a href="{{ route('dashboard') }}">Feed</a></li>
                    <li><a href="{{ route('posts.create') }}">+ Post</a></li>
                    <li><a href="{{ route('search') }}">Search</a></li>
                    <li><a href="{{ route('profile.index') }}">Profile</a></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-secondary">Logout</button>
                        </form>
                    </li>
                @else
                    <li><a href="{{ route('login') }}" class="btn btn-primary">Login</a></li>
                    <li><a href="{{ route('register') }}" class="btn btn-secondary">Register</a></li>
                @endauth
            </ul>
        </div>
    </nav>

    @auth
        <div class="layout">
            <!-- Left Sidebar -->
            <aside class="sidebar">
                <div class="sidebar-title">Navigation</div>
                <nav class="sidebar-nav">
                    <a href="{{ route('dashboard') }}" class="@if(Route::currentRouteName() == 'dashboard') active @endif">
                        🏠 Feed
                    </a>
                    <a href="{{ route('posts.create') }}" class="@if(Route::currentRouteName() == 'posts.create') active @endif">
                        ✍️ Create Post
                    </a>
                    <a href="{{ route('search') }}" class="@if(Route::currentRouteName() == 'search') active @endif">
                        🔍 Search
                    </a>
                    <a href="{{ route('profile.index') }}" class="@if(Route::currentRouteName() == 'profile.index' || Route::currentRouteName() == 'profile.edit') active @endif">
                        👤 Profile
                    </a>
                </nav>
            </aside>

            <!-- Main Content -->
            <main class="main">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <span>⚠️</span>
                        <div>
                            <strong>Please fix the following errors:</strong>
                            <ul style="margin-left: 20px; margin-top: 5px;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success">
                        <span>✅</span>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">
                        <span>❌</span>
                        <div>{{ session('error') }}</div>
                    </div>
                @endif

                @yield('content')
            </main>

            <!-- Right Sidebar -->
            <aside class="right-sidebar">
                <div style="background: #f0f0f0; padding: 16px; border-radius: 12px;">
                    <div style="font-size: 13px; color: #666;">Logged in as</div>
                    <div style="font-size: 16px; font-weight: 600; margin-top: 8px;">
                        {{ Auth::user()->profile['full_name'] ?? Auth::user()->username }}
                    </div>
                    <div style="font-size: 13px; color: #666; margin-top: 4px;">
                        {{ '@'  . Auth::user()->username }}
                    </div>
                    <hr style="margin: 12px 0; border: none; border-top: 1px solid #ddd;">
                    <div style="font-size: 12px; color: #666;">
                        <div>📮 Posts: {{ Auth::user()->stats['posts_count'] }}</div>
                        <div>👥 Followers: {{ Auth::user()->stats['followers_count'] }}</div>
                        <div>🔗 Following: {{ Auth::user()->stats['following_count'] }}</div>
                    </div>
                </div>
            </aside>
        </div>
    @else
        <div style="max-width: 1200px; margin: 0 auto;">
            @yield('content')
        </div>
    @endauth

    @stack('scripts')
</body>
</html>
