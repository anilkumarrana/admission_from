<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admission Portal | Apply Now</title>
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
            padding: 40px 0;
        }
        .brand-gradient {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
        }
    </style>
</head>
<body class="bg-slate-100">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-11 col-xl-10">
            <div class="card border-0 shadow-2xl rounded-3xl overflow-hidden">
                <div class="row g-0">
                    <!-- Left Side: Information -->
                    <div class="col-md-5 brand-gradient d-none d-md-flex flex-column justify-content-between p-12 text-white">
                        <div>
                            <h2 class="text-3xl font-bold mb-6">Begin Your Journey</h2>
                            <ul class="space-y-4">
                                <li class="flex items-center space-x-3">
                                    <div class="bg-blue-400 bg-opacity-30 rounded-full p-1"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg></div>
                                    <span>Fast application process</span>
                                </li>
                                <li class="flex items-center space-x-3">
                                    <div class="bg-blue-400 bg-opacity-30 rounded-full p-1"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg></div>
                                    <span>Real-time status tracking</span>
                                </li>
                                <li class="flex items-center space-x-3">
                                    <div class="bg-blue-400 bg-opacity-30 rounded-full p-1"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg></div>
                                    <span>Secure document portal</span>
                                </li>
                            </ul>
                        </div>
                        <div class="pt-8 border-t border-blue-400 border-opacity-30">
                            <p class="text-sm opacity-80">Need help? contact our support team at <br><strong>admissions@university.edu</strong></p>
                        </div>
                    </div>

                    <!-- Right Side: Registration Form -->
                    <div class="col-md-7 bg-white p-8 md:p-12">
                        <div class="mb-8">
                            <h2 class="text-3xl font-bold text-slate-800 tracking-tight">Create Account</h2>
                            <p class="text-slate-500 mt-2">Submit your details for the academic year 2024-25</p>
                        </div>

                        <?php if(isset($_GET['error']) && $_GET['error'] == 'exists'): ?>
                            <div class="mb-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-600 text-sm font-medium">
                                This email is already registered. Please login instead.
                            </div>
                        <?php endif; ?>

                        <form id="registrationForm" action="process_registration.php" method="POST">
                            <div class="row">
                                <div class="col-md-12 mb-4">
                                    <label for="fullname" class="form-label font-semibold text-slate-700 text-sm">Full Name</label>
                                    <input type="text" class="form-control p-3 bg-slate-50 border-slate-200 focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all rounded-xl" 
                                           id="fullname" name="fullname" placeholder="Enter your name" required>
                                </div>
                                
                                <div class="col-md-6 mb-4">
                                    <label for="email" class="form-label font-semibold text-slate-700 text-sm">Email Address</label>
                                    <input type="email" class="form-control p-3 bg-slate-50 border-slate-200 focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all rounded-xl" 
                                           id="email" name="email" placeholder="Enter your email" required>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="phone" class="form-label font-semibold text-slate-700 text-sm">Phone Number</label>
                                    <input type="tel" class="form-control p-3 bg-slate-50 border-slate-200 focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all rounded-xl" 
                                           id="phone" name="phone" placeholder="Enter your phone number" required>
                                </div>

                                <div class="col-md-12 mb-4">
                                    <label for="course" class="form-label font-semibold text-slate-700 text-sm">Preferred Course</label>
                                    <select class="form-select p-3 bg-slate-50 border-slate-200 focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all rounded-xl" id="course" name="course" required>
                                        <option value="" selected disabled>Select a course</option>
                                        <!-- Courses will be loaded via API -->
                                    </select>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="password" class="form-label font-semibold text-slate-700 text-sm">Create Password</label>
                                    <input type="password" class="form-control p-3 bg-slate-50 border-slate-200 focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all rounded-xl" 
                                           id="password" name="password" placeholder="Enter your password" required>
                                </div>

                                <div class="col-md-6 mb-6">
                                    <label for="confirm_password" class="form-label font-semibold text-slate-700 text-sm">Confirm Password</label>
                                    <input type="password" class="form-control p-3 bg-slate-50 border-slate-200 focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all rounded-xl" 
                                           id="confirm_password" name="confirm_password" placeholder="Confirm your password" required>
                                    <p id="passwordError" class="text-red-500 text-sm mt-2 hidden">Passwords do not match.</p>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-full py-3 font-bold bg-blue-600 border-0 hover:bg-blue-700 transition-all duration-300 shadow-lg rounded-xl transform hover:-translate-y-1">
                                Register Account
                            </button>
                        </form>

                        <div class="mt-8 pt-6 border-t border-slate-100 text-center text-sm">
                            <p class="text-slate-600">
                                Already registered? 
                                <a href="admission_login.php" class="text-blue-600 font-bold hover:underline">Login here</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>
</div>

<script>
    // API Data Fetch: Load courses dynamically
    document.addEventListener('DOMContentLoaded', async () => {
        const courseSelect = document.getElementById('course');
        try {
            const response = await fetch('api_get_courses.php');
            const courses = await response.json();
            
            courses.forEach(course => {
                const option = document.createElement('option');
                option.value = course.id;
                option.textContent = course.name;
                courseSelect.appendChild(option);
            });
        } catch (error) {
            console.error('Error fetching courses:', error);
        }
    });

    document.getElementById('registrationForm').addEventListener('submit', function(e) {
        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('confirm_password');
        const errorDisplay = document.getElementById('passwordError');

        if (password.value !== confirmPassword.value) {
            // Prevent form submission
            e.preventDefault();
            
            // Show error message
            errorDisplay.classList.remove('hidden');
            
            // Highlight the fields
            confirmPassword.classList.add('border-red-500', 'ring-2', 'ring-red-200');
            password.classList.add('border-red-500', 'ring-2', 'ring-red-200');
            
            // Scroll to the password field for better UX
            password.focus();
        } else {
            errorDisplay.classList.add('hidden');
        }
    });
</script>
</body>
</html>