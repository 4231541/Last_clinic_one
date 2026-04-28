<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'en' ? 'ltr' : 'rtl' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <title>{{ App\Models\Setting::get('system_name', config('app.name', 'ClinicOne')) }} | @yield('title', __('clinic.dashboard.title'))</title>

    <!-- PWA & Icons -->
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#1f5d96">
    <link rel="apple-touch-icon" href="{{ asset('uploads/settings/' . App\Models\Setting::get('logo', 'favicon.ico')) }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('uploads/settings/' . App\Models\Setting::get('logo', 'favicon.ico')) }}">
    
    <!-- Custom SaaS CSS (No Vite) -->
    <link rel="stylesheet" href="{{ asset('css/saas.css') }}">
    
    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    
    @stack('styles')
</head>
<body>

    <div class="app-container">
        <!-- Overlay للموبايل -->
        <div class="sidebar-overlay" onclick="toggleSidebar()"></div>

        <!-- القائمة الجانبية -->
        @include('layouts.partials.sidebar')

        <!-- المحتوى الرئيسي -->
        <div class="main-wrapper">
            
            <!-- الشريط العلوي -->
            @include('layouts.partials.topbar')

            <!-- منطقة المحتوى الديناميكية -->
            <main class="content-area">
                @if(session('success'))
                    <div style="background-color: rgba(16, 185, 129, 0.1); color: var(--success); padding: 16px; border-radius: var(--radius-md); margin-bottom: 24px; display: flex; align-items: center; gap: 8px; border: 1px solid rgba(16, 185, 129, 0.2);">
                        <i class="ph-fill ph-check-circle" style="font-size: 20px;"></i>
                        <span style="font-size: 14px; font-weight: 500;">{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div style="background-color: rgba(239, 68, 68, 0.1); color: var(--danger); padding: 16px; border-radius: var(--radius-md); margin-bottom: 24px; display: flex; align-items: center; gap: 8px; border: 1px solid rgba(239, 68, 68, 0.2);">
                        <i class="ph-fill ph-x-circle" style="font-size: 20px;"></i>
                        <span style="font-size: 14px; font-weight: 500;">{{ session('error') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div style="background-color: rgba(239, 68, 68, 0.1); color: var(--danger); padding: 16px; border-radius: var(--radius-md); margin-bottom: 24px; border: 1px solid rgba(239, 68, 68, 0.2);">
                        <div class="dashboard-grid" style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                            <i class="ph-fill ph-warning-circle" style="font-size: 20px;"></i>
                            <span style="font-size: 14px; font-weight: 700;">{{ app()->getLocale() === 'en' ? 'Please fix the following errors:' : 'يوجد أخطاء في البيانات:' }}</span>
                        </div>
                        <ul style="margin: 0; padding-right: 28px; font-size: 13px;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                @yield('content')
            </main>
            
        </div>
    </div>

    <!-- Notification Sound -->
    <audio id="notificationSound" src="https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3" preload="auto"></audio>

    <!-- Vanilla JS Logic -->
    <script>
        // Notification Polling
        let lastNotificationCount = null;
        
        async function checkNotifications() {
            try {
                const response = await fetch('{{ route('clinic.notifications.check') }}');
                const data = await response.json();
                
                // Update Badge
                const badge = document.getElementById('notificationBadge');
                const countBadge = document.getElementById('notificationCountBadge');
                if (badge) {
                    badge.textContent = data.count;
                    badge.style.display = data.count > 0 ? 'flex' : 'none';
                }
                if (countBadge) {
                    countBadge.textContent = data.count;
                }

                // Update List
                const list = document.getElementById('notificationList');
                if (list) {
                    if (data.appointments && data.appointments.length > 0) {
                        list.innerHTML = data.appointments.map(app => `
                            <div class="dropdown-item" style="display: block; padding: 12px 16px; border-bottom: 1px solid var(--border-color); cursor: default;">
                                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 4px;">
                                    <span style="font-weight: 700; font-size: 13px; color: var(--primary);">${app.patient_name}</span>
                                    <span style="font-size: 11px; color: var(--text-muted);">${app.time}</span>
                                </div>
                                <div style="font-size: 11px; color: var(--text-muted);">${app.clinic_name} — ${app.date}</div>
                                <div style="margin-top: 8px; display: flex; gap: 6px;">
                                    <form action="/clinic/appointments/${app.id}/confirm" method="POST" style="margin:0">
                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                        <button type="submit" class="btn btn-sm btn-success" style="padding: 2px 8px; font-size: 10px;">تأكيد</button>
                                    </form>
                                    <a href="/clinic/appointments" class="btn btn-sm btn-ghost" style="padding: 2px 8px; font-size: 10px;">عرض</a>
                                </div>
                            </div>
                        `).join('');
                    } else {
                        list.innerHTML = `
                            <div style="padding: 30px; text-align: center; color: var(--text-muted); font-size: 13px;">
                                <i class="ph ph-calendar-blank" style="font-size: 24px; display: block; margin-bottom: 8px; opacity: 0.5;"></i>
                                لا توجد حجوزات جديدة
                            </div>
                        `;
                    }
                }

                // If count increased, play sound
                if (lastNotificationCount !== null && data.count > lastNotificationCount) {
                    const sound = document.getElementById('notificationSound');
                    if (sound) {
                        sound.play().catch(e => console.log('Sound play blocked by browser'));
                    }
                }
                
                lastNotificationCount = data.count;
            } catch (error) {
                console.error('Failed to check notifications:', error);
            }
        }

        // Initial check and set interval
        if ({{ auth()->check() ? 'true' : 'false' }}) {
            checkNotifications();
            setInterval(checkNotifications, 30000); // Every 30 seconds
        }

        // إظهار/إخفاء القوائم المنسدلة
        function toggleDropdown(id, event) {
            if (event) event.stopPropagation();
            const dropdown = document.getElementById(id);
            
            // إغلاق أي قائمة أخرى مفتوحة
            document.querySelectorAll('.dropdown-menu.active').forEach(menu => {
                if (menu.id !== id) menu.classList.remove('active');
            });

            if (dropdown) {
                dropdown.classList.toggle('active');
            }
        }

        // إظهار/إخفاء قائمة المستخدم
        function toggleUserDropdown(event) {
            if (event) event.stopPropagation();
            const profileTrigger = document.getElementById('profileTrigger');
            const userDropdown = document.getElementById('userDropdown');
            
            if (userDropdown) {
                userDropdown.classList.toggle('active');
                if (profileTrigger) {
                    profileTrigger.classList.toggle('open');
                }
            }
            
            // إغلاق أي قائمة أخرى مفتوحة
            document.querySelectorAll('.dropdown-menu.active').forEach(menu => {
                if (menu.id !== 'userDropdown') {
                    menu.classList.remove('active');
                }
            });
        }

        // إظهار/إخفاء القائمة الجانبية في الشاشات الصغيرة
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            const overlay = document.querySelector('.sidebar-overlay');
            
            if (sidebar) {
                sidebar.classList.toggle('active');
            }
            
            if (overlay) {
                overlay.classList.toggle('visible');
                setTimeout(() => overlay.classList.toggle('active'), 10);
            }
        }

        // إغلاق القوائم عند النقر خارجها
        window.onclick = function(event) {
            // إغلاق جميع الـ Dropdowns المفتوحة
            if (!event.target.closest('.dropdown-trigger') && !event.target.closest('.dropdown-menu')) {
                document.querySelectorAll('.dropdown-menu.active').forEach(menu => {
                    menu.classList.remove('active');
                });
                // إغلاق بروفايل المستخدم بشكل خاص إذا لزم الأمر
                const profileTrigger = document.getElementById('profileTrigger');
                const userDropdown = document.getElementById('userDropdown');
                if (userDropdown && userDropdown.classList.contains('active')) {
                    userDropdown.classList.remove('active');
                    profileTrigger.classList.remove('open');
                }
            }
            
            // إغلاق القائمة الجانبية في الموبايل عند النقر خارجها
            if (window.innerWidth <= 992) {
                if (!event.target.closest('.sidebar') && !event.target.closest('.mobile-toggle')) {
                    const sidebar = document.querySelector('.sidebar');
                    const overlay = document.querySelector('.sidebar-overlay');
                    if(sidebar && sidebar.classList.contains('active')) {
                        sidebar.classList.remove('active');
                        if (overlay) {
                            overlay.classList.remove('active');
                            setTimeout(() => overlay.classList.remove('visible'), 250);
                        }
                    }
                }
            }
        }
    </script>
    
    @stack('scripts')
</body>
</html>
