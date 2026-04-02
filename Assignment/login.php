<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechStore | Premium Experience</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; scroll-behavior: smooth; }
        .page { display: none; transition: all 0.3s ease-in-out; }
        .page.active { display: block; animation: fadeIn 0.5s ease-in-out; }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .glass {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }
    </style>
</head>
<body class="gradient-bg min-h-screen">

    <nav class="glass sticky top-0 z-50 px-8 py-4 flex justify-between items-center shadow-sm">
        <div class="flex items-center space-x-3 cursor-pointer group" onclick="showPage('home')">
            <div class="bg-indigo-600 group-hover:bg-indigo-500 transition-colors text-white p-2 rounded-xl font-bold shadow-lg shadow-indigo-200">
                TS
            </div>
            <span class="font-bold text-2xl tracking-tight text-slate-800">TechStore</span>
        </div>
        
        <div class="hidden md:flex items-center space-x-8">
            <button onclick="showPage('home')" class="text-slate-600 hover:text-indigo-600 font-medium transition">Home</button>
            <button onclick="showPage('about')" class="text-slate-600 hover:text-indigo-600 font-medium transition">About</button>
            <button onclick="showPage('login')" class="text-slate-600 hover:text-indigo-600 font-medium transition">Login</button>
            <button onclick="showPage('signup')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-full font-semibold shadow-md transition transform hover:-translate-y-0.5">
                Join Now
            </button>
        </div>
    </nav>

    <main class="container mx-auto mt-12 px-6 pb-20">

        <section id="home" class="page active">
            <div class="relative overflow-hidden bg-slate-900 rounded-[2rem] p-12 text-white mb-16 shadow-2xl">
                <div class="relative z-10 md:w-3/5">
                    <span class="bg-indigo-500/20 text-indigo-300 px-4 py-1 rounded-full text-sm font-bold tracking-wide uppercase">New Arrival</span>
                    <h1 class="text-6xl font-extrabold my-6 leading-tight">Future Tech, <br><span class="text-indigo-400">Today.</span></h1>
                    <p class="text-slate-400 text-lg mb-8 max-w-md">Precision-engineered hardware and software tools designed for the next generation of developers.</p>
                    <div class="flex space-x-4">
                        <button class="bg-indigo-600 hover:bg-indigo-700 px-8 py-4 rounded-2xl font-bold transition">Explore Store</button>
                        <button class="bg-slate-800 hover:bg-slate-700 px-8 py-4 rounded-2xl font-bold transition border border-slate-700">Watch Demo</button>
                    </div>
                </div>
                <div class="absolute -right-20 -top-20 w-96 h-96 bg-indigo-600/20 rounded-full blur-3xl"></div>
            </div>

            <div class="flex justify-between items-end mb-10">
                <div>
                    <h2 class="text-3xl font-bold text-slate-800">Top Picks</h2>
                    <p class="text-slate-500">Hand-selected for your workflow</p>
                </div>
                <button onclick="showPage('user-dash')" class="text-indigo-600 font-semibold hover:underline">View Dashboard →</button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="glass p-5 rounded-[2rem] shadow-sm hover:shadow-xl transition-all duration-300 group cursor-pointer">
                    <div class="overflow-hidden rounded-2xl mb-5">
                        <img src="https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=400&q=80" class="group-hover:scale-110 transition duration-500 w-full h-56 object-cover">
                    </div>
                    <h3 class="font-bold text-lg text-slate-800">MacBook Pro M3</h3>
                    <p class="text-slate-500 text-sm mb-4">Ultimate Workstation</p>
                    <div class="flex justify-between items-center border-t border-slate-100 pt-4">
                        <span class="text-2xl font-bold text-slate-900">$1,999</span>
                        <button class="bg-slate-900 hover:bg-indigo-600 text-white p-3 rounded-xl transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <section id="user-dash" class="page">
            <div class="flex flex-col md:flex-row gap-8">
                <aside class="md:w-64 glass p-6 rounded-3xl h-fit">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-6">Menu</h3>
                    <nav class="space-y-4 font-semibold text-slate-600">
                        <button class="flex items-center space-x-3 text-indigo-600 w-full"><span class="w-2 h-2 bg-indigo-600 rounded-full"></span><span>Overview</span></button>
                        <button class="flex items-center space-x-3 hover:text-indigo-600 transition w-full"><span>Orders</span></button>
                        <button class="flex items-center space-x-3 hover:text-indigo-600 transition w-full"><span>Settings</span></button>
                        <hr class="border-slate-200">
                        <button onclick="showPage('admin-dash')" class="text-red-500 text-sm italic">Admin Access</button>
                    </nav>
                </aside>
                <div class="flex-1">
                    <h2 class="text-3xl font-bold mb-8 text-slate-800">Your Activity</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100">
                            <p class="text-slate-500 font-medium mb-1">Items in Cart</p>
                            <h4 class="text-4xl font-bold text-slate-900">04</h4>
                        </div>
                        <div class="bg-indigo-600 p-8 rounded-3xl shadow-lg text-white">
                            <p class="text-indigo-100 font-medium mb-1">Total Spent</p>
                            <h4 class="text-4xl font-bold">$2,450.00</h4>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="login" class="page">
            <div class="max-w-md mx-auto bg-white p-12 rounded-[2.5rem] shadow-2xl border border-slate-50 mt-10">
                <div class="text-center mb-10">
                    <h2 class="text-4xl font-bold text-slate-900 mb-2">Welcome Back</h2>
                    <p class="text-slate-500">Please enter your details</p>
                </div>
                <div class="space-y-4">
                    <input type="email" placeholder="Email" class="w-full bg-slate-50 border-none p-4 rounded-2xl focus:ring-2 focus:ring-indigo-500 outline-none">
                    <input type="password" placeholder="Password" class="w-full bg-slate-50 border-none p-4 rounded-2xl focus:ring-2 focus:ring-indigo-500 outline-none">
                    <button class="w-full bg-slate-900 hover:bg-indigo-600 text-white font-bold py-4 rounded-2xl shadow-lg transition-all">Sign In</button>
                </div>
                <p class="text-center mt-8 text-slate-500">New user? <button onclick="showPage('signup')" class="text-indigo-600 font-bold">Create Account</button></p>
            </div>
        </section>

    </main>

    <footer class="bg-slate-900 text-slate-400 py-16">
        <div class="container mx-auto px-8 grid grid-cols-1 md:grid-cols-4 gap-12">
            <div class="col-span-2">
                <div class="flex items-center space-x-3 mb-6">
                    <div class="bg-indigo-600 text-white p-1.5 rounded-lg font-bold text-sm">TS</div>
                    <span class="font-bold text-xl text-white">TechStore</span>
                </div>
                <p class="max-w-xs mb-8 leading-relaxed">Providing high-end technical equipment for developers who build the future.</p>
                <div class="flex space-x-4">
                    <div class="w-10 h-10 bg-slate-800 rounded-full flex items-center justify-center hover:bg-indigo-600 transition cursor-pointer">TW</div>
                    <div class="w-10 h-10 bg-slate-800 rounded-full flex items-center justify-center hover:bg-indigo-600 transition cursor-pointer">IG</div>
                </div>
            </div>
            <div>
                <h4 class="text-white font-bold mb-6">Navigation</h4>
                <ul class="space-y-4">
                    <li><button onclick="showPage('home')" class="hover:text-indigo-400 transition">Home</button></li>
                    <li><button onclick="showPage('about')" class="hover:text-indigo-400 transition">About Us</button></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-bold mb-6">Newsletter</h4>
                <p class="text-sm mb-4">Get the latest tech updates.</p>
                <input type="text" placeholder="Email" class="bg-slate-800 border-none p-3 rounded-xl w-full mb-2">
                <button class="bg-indigo-600 text-white w-full py-2.5 rounded-xl font-bold">Subscribe</button>
            </div>
        </div>
    </footer>

    <script>
        function showPage(pageId) {
            document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
            document.getElementById(pageId).classList.add('active');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    </script>
</body>
</html>