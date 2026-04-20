<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

```
<div class="bg-white rounded-lg shadow-lg p-8 w-full max-w-sm">
    
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">
        <i class="fas fa-user-plus mr-2 text-blue-600"></i>Create Account
    </h2>
    
    <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                <i class="fas fa-user mr-1 text-blue-600"></i> Full Name
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-user text-gray-400"></i>
                </div>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    placeholder=" Enter your full name"
                    value="{{ old('name') }}"
                    class="w-full pl-10 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-500 @enderror"
                    required
                >
            </div>
            @error('name')
                <p class="mt-1 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
            @enderror
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                <i class="fas fa-envelope mr-1 text-blue-600"></i> Email Address
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-envelope text-gray-400"></i>
                </div>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    placeholder=" Enter your email"
                    value="{{ old('email') }}"
                    class="w-full pl-10 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('email') border-red-500 @enderror"
                    required
                >
            </div>
            @error('email')
                <p class="mt-1 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                <i class="fas fa-key mr-1 text-blue-600"></i> Password
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-lock text-gray-400"></i>
                </div>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    placeholder=" Enter password"
                    class="w-full pl-10 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('password') border-red-500 @enderror"
                    required
                >
            </div>
            @error('password')
                <p class="mt-1 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
            @enderror
        </div>

        <!-- Admin Key -->
        <div>
            <label for="admin_key" class="block text-sm font-medium text-gray-700 mb-1">
                <i class="fas fa-user-shield mr-1 text-blue-600"></i> Admin Key (optional)
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-key text-gray-400"></i>
                </div>
                <input 
                    type="text" 
                    id="admin_key" 
                    name="admin_key" 
                    placeholder=" Enter admin key (if any)"
                    class="w-full pl-10 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
            </div>
        </div>

        <!-- Submit -->
        <button 
            type="submit"
            class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 transition-colors font-medium mt-6 flex items-center justify-center gap-2"
        >
            <i class="fas fa-user-plus"></i> Register
        </button>

        <!-- Login Link -->
        <p class="text-center text-sm text-gray-600">
            <i class="fas fa-sign-in-alt mr-1 text-gray-400"></i>
            Already have an account?
            <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                Log In <i class="fas fa-arrow-right ml-1 text-xs"></i>
            </a>
        </p>
    </form>

    <!-- Errors -->
    @if ($errors->any())
        <div class="mt-4 p-3 bg-red-100 text-red-700 rounded-md text-sm">
            <i class="fas fa-exclamation-circle mr-1"></i>
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif
</div>
```

</body>
</html>
