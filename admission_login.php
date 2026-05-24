<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admission Portal | Login</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .auth-card {
            min-height: 600px;
        }
        .brand-gradient {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
        }
    </style>
</head>
<body class="bg-slate-100">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-9">
            <div class="card border-0 shadow-2xl rounded-3xl overflow-hidden auth-card">
                <div class="row g-0 flex-grow-1 h-100">
                    <!-- Left Side: Visual/Branding -->
                    <div class="col-md-6 brand-gradient d-none d-md-flex flex-column justify-content-center p-12 text-white relative overflow-hidden">
                        <div class="relative z-10">
                            <div class="w-16 h-1 w-24 bg-blue-400 mb-6"></div>
                            <h1 class="text-5xl font-bold mb-4 leading-tight">Your Future <br>Starts Here.</h1>
                            <p class="text-blue-100 text-lg mb-8 opacity-90">Join thousands of students shaping the world through excellence in education.</p>
                            <div class="flex items-center space-x-4">
                                <div class="flex -space-x-2">
                                    <div class="w-10 h-10 rounded-full border-2 border-white bg-slate-300"></div>
                                    <div class="w-10 h-10 rounded-full border-2 border-white bg-slate-400"></div>
                                    <div class="w-10 h-10 rounded-full border-2 border-white bg-slate-500"></div>
                                </div>
                                <span class="text-sm font-medium text-blue-100">500+ New applicants today</span>
                            </div>
                        </div>
                        <!-- API Data Section -->
                        <div class="relative z-10 mt-12 p-4 bg-white/10 rounded-2xl backdrop-blur-sm border border-white/20">
                            <h4 class="text-xs font-bold uppercase tracking-widest text-blue-300 mb-2">Latest Announcement</h4>
                            <p id="announcement-text" class="text-sm text-blue-50 italic">Loading latest news...</p>
                        </div>
                        <!-- Decorative Circle -->
                        <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-blue-500 rounded-full opacity-20"></div>
                    </div>

                    <!-- Right Side: Form -->
                    <div class="col-md-6 bg-white p-8 md:p-12 flex flex-column justify-content-center">
                        <div class="mb-8">
                            <h2 class="text-3xl font-bold text-slate-800 tracking-tight">Welcome Back</h2>
                            <p class="text-slate-500 mt-2">Login to your student dashboard</p>
                        </div>

                        <?php if(isset($_GET['error']) && $_GET['error'] == 'notfound'): ?>
                            <div class="mb-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-600 text-sm font-medium">
                                Account not found or invalid credentials.
                            </div>
                        <?php endif; ?>

                        <?php if(isset($_GET['signup']) && $_GET['signup'] == 'success'): ?>
                            <div class="mb-4 p-3 rounded-xl bg-green-50 border border-green-200 text-green-600 text-sm font-medium">
                                Application submitted successfully! Please login.
                            </div>
                        <?php endif; ?>

                        <form action="process_login.php" method="POST">
                            <div class="mb-4">
                                <label for="email" class="form-label font-semibold text-slate-700 text-sm">Application ID / Email</label>
                                <input type="email" class="form-control p-3 bg-slate-50 border-slate-200 focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all rounded-xl" 
                                       id="email" name="email" placeholder="Enter your email" required>
                            </div>

                            <div class="mb-4">
                                <div class="flex justify-between items-center">
                                    <label for="password" class="form-label font-semibold text-slate-700 text-sm">Password</label>
                                    <a href="forgot_password.php" class="text-xs text-blue-600 hover:text-blue-800 no-underline font-semibold mb-2">Forgot Password?</a>
                                </div>
                                <input type="password" class="form-control p-3 bg-slate-50 border-slate-200 focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all rounded-xl" 
                                       id="password" name="password" placeholder="Enter your password" required>
                            </div>

                            <div class="mb-6 form-check">
                                <input type="checkbox" class="form-check-input border-slate-300 rounded" id="remember">
                                <label class="form-check-label text-slate-600 text-sm" for="remember">Keep me logged in</label>
                            </div>

                            <button type="submit" class="btn btn-primary w-full py-3 font-bold bg-blue-600 border-0 hover:bg-blue-700 transition-all duration-300 shadow-lg rounded-xl transform hover:-translate-y-1">
                                Sign In
                            </button>
                        </form>

                        <div class="mt-8 pt-6 border-t border-slate-100 text-center text-sm">
                            <p class="text-slate-600">
                                Don't have an account? 
                                <a href="register.php" class="text-blue-600 font-bold hover:underline">Apply Now</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Fetching announcement from a public API (Example: JSONPlaceholder)
    async function fetchAnnouncement() {
        try {
            const response = await fetch('https://jsonplaceholder.typicode.com/posts/1');
            const data = await response.json();
            document.getElementById('announcement-text').textContent = data.title;
        } catch (error) {
            document.getElementById('announcement-text').textContent = "Welcome to the 2024 Academic Session.";
        }
    }
    fetchAnnouncement();
</script>
</body>
</html>