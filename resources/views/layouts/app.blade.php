<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Event Planner</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">

    <div class="bg-white rounded-3xl shadow-2xl flex flex-col md:flex-row max-w-4xl w-full overflow-hidden min-h-[600px]">
        
        <div class="md:w-5/12 bg-cover bg-center relative text-white flex flex-col items-center justify-center p-8 text-center" 
             style="background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1492684223066-81342ee5ff30?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');">
            
            <h2 class="text-4xl font-bold mb-4">Welcome back</h2>
            <p class="text-sm text-gray-200 mb-8 leading-relaxed">
                To keep connected with us provide us with your information
            </p>
            
            <a href="{{ route('login') }}" class="border-2 border-white/50 bg-white/10 hover:bg-white/20 px-10 py-2 rounded-lg transition duration-300 font-semibold">
                Signin
            </a>
        </div>

        <div class="md:w-7/12 p-8 md:p-12 flex flex-col justify-center bg-[#fcfcfc]">
            <div class="text-center mb-8">
                <h3 class="text-gray-400 font-semibold text-lg">Event <span class="text-purple-600">Planner</span></h3>
                <h1 class="text-3xl font-extrabold text-gray-900 mt-2">Sign Up to Event Planner</h1>
            </div>

            @if($errors->any())
                <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700" role="alert">
                    <ul class="list-disc space-y-1 pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.post') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Your Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Enter your name" required
                           class="w-full px-4 py-3 rounded-lg bg-white border border-gray-100 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 outline-none transition text-sm shadow-sm">
                    @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Your Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Enter your email" required
                           class="w-full px-4 py-3 rounded-lg bg-white border border-gray-100 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 outline-none transition text-sm shadow-sm">
                    @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Password</label>
                    <input type="password" name="password" placeholder="Enter your password" required
                           class="w-full px-4 py-3 rounded-lg bg-white border border-gray-100 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 outline-none transition text-sm shadow-sm">
                    @error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Confirm Password</label>
                    <input type="password" name="password_confirmation" placeholder="Enter your password" required
                           class="w-full px-4 py-3 rounded-lg bg-white border border-gray-100 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 outline-none transition text-sm shadow-sm">
                </div>

                <button type="submit" 
                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-lg transition duration-300 shadow-lg mt-4">
                    Sign Up
                </button>
            </form>
        </div>
    </div>

</body>
</html>