<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LibridaHotel Navbar Scroll</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .nav-text {
            display: inline-block;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .nav-text::after {
            content: "";
            display: block;
            width: 0;
            height: 2px;
            background: #307e91;
            transition: width 0.3s;
        }

        .nav-text:hover::after {
            width: 100%;
        }

        .nav-text.active {
            color: #307e91 !important;
            font-weight: 700;
        }

        nav {
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }
    </style>
</head>

<body class="bg-gray-100">

    <!-- Navbar -->
    <nav id="navbar"
        class="fixed w-full z-20 top-0 start-0 border-b border-transparent bg-transparent transition-all duration-300">
        <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto px-6 p-4">
            <a href="#" id="logo-text" class="text-xl font-bold text-white">LibridaHotel</a>

            <!-- Menu Button (mobile) -->
            <button
                class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-white rounded-lg md:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200"
                aria-controls="navbar-sticky" aria-expanded="false">
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 17 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M1 1h15M1 7h15M1 13h15" />
                </svg>
            </button>

            <div class="hidden md:flex md:items-center md:space-x-8" id="navbar-menu">
                <a href="#home" class="nav-text text-white text-[14px] font-semibold">Home</a>
                <a href="#about" class="nav-text text-white text-[14px] font-semibold">About</a>
                <a href="#rooms" class="nav-text text-white text-[14px] font-semibold">Rooms</a>
                <a href="#booking" class="nav-text text-white text-[14px] font-semibold">Book Now</a>
            </div>
        </div>
    </nav>

    <script>
        const navbar = document.getElementById('navbar');
        const logoText = document.getElementById('logo-text');
        const navLinks = document.querySelectorAll('.nav-text');

        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.remove('bg-transparent', 'border-transparent');
                navbar.classList.add('bg-white', 'border-gray-200', 'shadow-md');
                logoText.classList.replace('text-white', 'text-gray-700');
                navLinks.forEach(link => link.classList.replace('text-white', 'text-gray-700'));
            } else {
                navbar.classList.add('bg-transparent', 'border-transparent');
                navbar.classList.remove('bg-white', 'border-gray-200', 'shadow-md');
                logoText.classList.replace('text-gray-700', 'text-white');
                navLinks.forEach(link => link.classList.replace('text-gray-700', 'text-white'));
            }
        });
    </script>

</body>

</html>
