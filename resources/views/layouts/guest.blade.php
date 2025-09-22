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
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
            <div>
                <a href="/">
                    <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
                {{ $slot }}
            </div>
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
            });
        </script>
    </body>
</html>
