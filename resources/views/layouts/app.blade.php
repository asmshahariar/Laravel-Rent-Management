<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- Custom Notification CSS -->
        <style>
            .notification {
                position: fixed;
                top: 20px;
                right: 20px;
                padding: 15px 20px;
                border-radius: 5px;
                color: white;
                font-weight: 500;
                z-index: 9999;
                max-width: 400px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                transform: translateX(100%);
                transition: transform 0.3s ease-in-out;
            }
            .notification.show {
                transform: translateX(0);
            }
            .notification.success {
                background-color: #10b981;
            }
            .notification.error {
                background-color: #ef4444;
            }
            .notification.warning {
                background-color: #f59e0b;
            }
            .notification.info {
                background-color: #3b82f6;
            }
            .notification .close {
                float: right;
                margin-left: 10px;
                cursor: pointer;
                font-weight: bold;
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>

            <!-- Footer Ad -->
            <footer class="bg-white border-t border-gray-200 mt-12">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                    <x-ad-display placement="footer" />
                </div>
            </footer>
        </div>
        
        <!-- Custom Notification System -->
        <script>
            // Custom notification system
            function showNotification(message, type = 'success') {
                // Remove existing notifications
                const existingNotifications = document.querySelectorAll('.notification');
                existingNotifications.forEach(notification => notification.remove());

                // Create notification element
                const notification = document.createElement('div');
                notification.className = `notification ${type}`;
                notification.innerHTML = `
                    <span class="close" onclick="this.parentElement.remove()">&times;</span>
                    ${message}
                `;

                // Add to body
                document.body.appendChild(notification);

                // Show notification
                setTimeout(() => {
                    notification.classList.add('show');
                }, 100);

                // Auto remove after 5 seconds
                setTimeout(() => {
                    notification.classList.remove('show');
                    setTimeout(() => {
                        if (notification.parentElement) {
                            notification.remove();
                        }
                    }, 300);
                }, 5000);
            }

            // Global notification functions
            window.toastr = {
                success: (message) => showNotification(message, 'success'),
                error: (message) => showNotification(message, 'error'),
                warning: (message) => showNotification(message, 'warning'),
                info: (message) => showNotification(message, 'info')
            };

            // Wait for DOM to be fully loaded
            document.addEventListener('DOMContentLoaded', function() {
                // Display flash messages
                @if(session('success'))
                    showNotification('{{ session('success') }}', 'success');
                @endif

                @if(session('error'))
                    showNotification('{{ session('error') }}', 'error');
                @endif

                @if(session('warning'))
                    showNotification('{{ session('warning') }}', 'warning');
                @endif

                @if(session('info'))
                    showNotification('{{ session('info') }}', 'info');
                @endif

                // Display validation errors
                @if($errors->any())
                    @foreach($errors->all() as $error)
                        showNotification('{{ $error }}', 'error');
                    @endforeach
                @endif

                // Start real-time notification polling
                startNotificationPolling();
            });

            // Real-time notification polling
            function startNotificationPolling() {
                // Check for new notifications every 5 seconds
                setInterval(function() {
                    checkForNewNotifications();
                }, 5000);
            }

            // Check for new notifications
            function checkForNewNotifications() {
                fetch('/api/notifications/unread-count', {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        updateNotificationBadge(data.count);
                    }
                })
                .catch(error => {
                    console.log('Notification check failed:', error);
                });
            }

            // Update notification badge
            function updateNotificationBadge(count) {
                const notificationButton = document.querySelector('button[onclick*="toggleNotificationDropdown"]');
                if (notificationButton) {
                    let badge = notificationButton.querySelector('.notification-badge');
                    
                    if (count > 0) {
                        if (!badge) {
                            badge = document.createElement('span');
                            badge.className = 'notification-badge absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center animate-pulse';
                            notificationButton.appendChild(badge);
                        }
                        badge.textContent = count > 9 ? '9+' : count;
                        badge.style.display = 'flex';
                    } else if (badge) {
                        badge.style.display = 'none';
                    }
                }
            }

            // Toggle notification dropdown
            function toggleNotificationDropdown() {
                const dropdown = document.getElementById('notificationDropdown');
                if (dropdown) {
                    dropdown.classList.toggle('hidden');
                    if (!dropdown.classList.contains('hidden')) {
                        loadNotifications();
                    }
                }
            }

            // Load notifications in dropdown
            function loadNotifications() {
                fetch('/api/notifications', {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        displayNotifications(data.notifications);
                    }
                })
                .catch(error => {
                    console.log('Failed to load notifications:', error);
                });
            }

            // Display notifications in dropdown
            function displayNotifications(notifications) {
                const notificationList = document.getElementById('notificationList');
                if (!notificationList) return;

                if (notifications.length === 0) {
                    notificationList.innerHTML = `
                        <div class="p-8 text-center text-gray-500">
                            <div class="w-16 h-16 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5zM4.828 7l2.586 2.586a2 2 0 002.828 0L12.828 7H4.828zM4 7h8l-2 2H6l-2-2z"></path>
                                </svg>
                            </div>
                            <p class="text-lg font-medium text-gray-600">No notifications</p>
                            <p class="text-sm text-gray-400 mt-1">You're all caught up!</p>
                        </div>
                    `;
                    return;
                }

                notificationList.innerHTML = notifications.map(notification => {
                    const isRead = notification.read_at !== null;
                    const timeAgo = getTimeAgo(new Date(notification.created_at));
                    
                    return `
                        <div class="p-4 border-b border-gray-100 hover:bg-gray-50 cursor-pointer transition-colors duration-200 ${!isRead ? 'bg-blue-50 border-l-4 border-l-blue-500' : ''}" 
                             onclick="markNotificationAsRead(${notification.id})">
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0">
                                    <div class="w-10 h-10 ${!isRead ? 'bg-blue-100' : 'bg-gray-100'} rounded-full flex items-center justify-center">
                                        <svg class="w-5 h-5 ${!isRead ? 'text-blue-600' : 'text-gray-500'}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between">
                                        <p class="text-sm font-semibold ${!isRead ? 'text-gray-900' : 'text-gray-700'}">
                                            ${notification.data.sender_name || 'System'}
                                        </p>
                                        ${!isRead ? '<div class="w-2 h-2 bg-blue-500 rounded-full animate-pulse"></div>' : ''}
                                    </div>
                                    <p class="text-sm text-gray-600 mt-1 line-clamp-2">
                                        ${notification.data.message_preview || notification.data.property_title || 'New notification'}
                                    </p>
                                    <p class="text-xs text-gray-500 mt-2 flex items-center">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        ${timeAgo}
                                    </p>
                                </div>
                            </div>
                        </div>
                    `;
                }).join('');
            }

            // Get time ago string
            function getTimeAgo(date) {
                const now = new Date();
                const diffInSeconds = Math.floor((now - date) / 1000);
                
                if (diffInSeconds < 60) return 'Just now';
                if (diffInSeconds < 3600) return `${Math.floor(diffInSeconds / 60)}m ago`;
                if (diffInSeconds < 86400) return `${Math.floor(diffInSeconds / 3600)}h ago`;
                if (diffInSeconds < 2592000) return `${Math.floor(diffInSeconds / 86400)}d ago`;
                return date.toLocaleDateString();
            }

            // Mark notification as read
            function markNotificationAsRead(notificationId) {
                fetch(`/api/notifications/${notificationId}/read`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update notification count
                        checkForNewNotifications();
                        // Reload notifications in dropdown
                        loadNotifications();
                    }
                })
                .catch(error => {
                    console.log('Failed to mark notification as read:', error);
                });
            }

            // Mark all notifications as read
            function markAllAsRead() {
                fetch('/api/notifications/mark-all-read', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update notification count
                        checkForNewNotifications();
                        // Reload notifications in dropdown
                        loadNotifications();
                    }
                })
                .catch(error => {
                    console.log('Failed to mark all notifications as read:', error);
                });
            }

            // Close dropdown when clicking outside
            document.addEventListener('click', function(event) {
                const dropdown = document.getElementById('notificationDropdown');
                const button = document.querySelector('button[onclick*="toggleNotificationDropdown"]');
                
                if (dropdown && !dropdown.contains(event.target) && !button.contains(event.target)) {
                    dropdown.classList.add('hidden');
                }
            });
        </script>
    </body>
</html>
