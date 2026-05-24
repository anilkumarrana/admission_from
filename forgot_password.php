<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admission Portal | Forgot Password</title>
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
        .brand-gradient {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
        }
    </style>
</head>
<body class="bg-slate-100">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card border-0 shadow-2xl rounded-3xl overflow-hidden bg-white">
                <div class="brand-gradient h-3 rounded-t-3xl"></div>
                <div class="p-8 bg-white">
                    <div class="text-center mb-8">
                        <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </div>
                        <h2 class="text-3xl font-bold text-slate-800 tracking-tight">Reset Password</h2>
                        <p class="text-slate-500 mt-2 text-sm">Recover your admission account access</p>
                    </div>

                    <form action="process_forgot_password.php" method="POST">
                        <!-- Email Field -->
                        <div class="mb-6">
                            <label for="email" class="form-label font-semibold text-slate-700 text-sm">Registered Email</label>
                            <input type="email" class="form-control p-3 bg-slate-50 border-slate-200 focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all rounded-xl" 
                                   id="email" name="email" placeholder="Enter your email" required>
                        </div>

                        <!-- Reset Button -->
                        <button type="submit" class="btn btn-primary w-full py-3 font-bold bg-blue-600 border-0 hover:bg-blue-700 transition-all duration-300 shadow-lg rounded-xl mb-6">
                            Send Reset Link
                        </button>
                        
                        <div class="text-center">
                            <a href="admission_login.php" class="text-sm text-slate-500 hover:text-blue-600 font-medium transition-colors no-underline">
                                &larr; Back to Login
                            </a>
                        </div>
                    </form>
                </div>
            </div>
            <div class="text-center mt-6">
                <small class="text-slate-400">&copy; 2024 University Admissions</small>
            </div>
        </div>
    </div>
</div>

</body>
</html>