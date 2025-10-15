{{-- Preloader Component --}}
<div id="preloader" class="fixed inset-0 z-[9999] flex items-center justify-center bg-gradient-to-br from-white via-gray-50 to-blue-50">
    <div class="text-center">
        {{-- Logo with animations --}}
        <div class="relative inline-block">
            {{-- Main logo with smooth scale animation --}}
            <img 
                src="https://i.postimg.cc/T2cDbJPL/Gold-Luxury-Royal-Crown-Logo.png" 
                alt="Kamed Logo" 
                class="w-32 h-32 sm:w-40 sm:h-40 md:w-48 md:h-48 logo-breathe"
            >
        </div>
    </div>
</div>

<style>
    /* Logo breathing animation */
    @keyframes breathe {
        0%, 100% {
            transform: scale(1);
            opacity: 1;
        }
        50% {
            transform: scale(1.05);
            opacity: 0.95;
        }
    }

    .logo-breathe {
        animation: breathe 2s ease-in-out infinite;
    }

    /* Fade out animation for preloader */
    .preloader-hidden {
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.5s ease, visibility 0.5s ease;
    }
</style>
