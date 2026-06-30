<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

        <title>OPERASIONAL V1</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <script src="https://cdn.tailwindcss.com"></script>

        <script>
            tailwind.config = {
                darkMode: 'class',
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['Figtree', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        },
                    },
                },
            }
        </script>

        <style>
            @keyframes fadeUp {
                from {
                    opacity: 0;
                    transform: translateY(24px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            @keyframes floatSoft {
                0%, 100% {
                    transform: translateY(0);
                }
                50% {
                    transform: translateY(-10px);
                }
            }

            @keyframes glowPulse {
                0%, 100% {
                    box-shadow: 0 0 0 rgba(37, 99, 235, 0);
                }
                50% {
                    box-shadow: 0 0 30px rgba(37, 99, 235, 0.25);
                }
            }

            @keyframes shineMove {
                0% {
                    transform: translateX(-120%);
                }
                100% {
                    transform: translateX(120%);
                }
            }

            .animate-fade-up {
                animation: fadeUp 0.7s ease-out both;
            }

            .animate-float-soft {
                animation: floatSoft 5s ease-in-out infinite;
            }

            .animate-glow-pulse {
                animation: glowPulse 2.8s ease-in-out infinite;
            }

            .login-button-shine::before {
                content: "";
                position: absolute;
                top: 0;
                left: 0;
                width: 45%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(255,255,255,0.45), transparent);
                transform: translateX(-120%);
            }

            .login-button-shine:hover::before {
                animation: shineMove 0.9s ease-in-out;
            }

            [x-cloak] {
                display: none !important;
            }
        </style>
    </head>

    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen bg-slate-950 relative overflow-hidden">
            <div class="absolute inset-0">
                <div class="absolute -top-32 -left-32 w-96 h-96 bg-blue-600 rounded-full blur-3xl opacity-30"></div>
                <div class="absolute top-32 -right-32 w-96 h-96 bg-cyan-500 rounded-full blur-3xl opacity-25"></div>
                <div class="absolute -bottom-32 left-1/3 w-96 h-96 bg-indigo-600 rounded-full blur-3xl opacity-25"></div>
            </div>

            <div class="relative min-h-screen flex items-center justify-center px-4 py-10">
                <?php echo e($slot); ?>

            </div>
        </div>

        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    </body>
</html><?php /**PATH C:\Users\rakaa\Herd\operasional-v1\resources\views/layouts/guest.blade.php ENDPATH**/ ?>