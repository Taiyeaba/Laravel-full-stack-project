<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recipe Sharing Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }
        .recipe-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .recipe-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        .category-card {
            transition: all 0.3s ease;
        }
        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        
        /* Dropdown Styles */
        .dropdown-content {
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
        }
        
        .dropdown-content.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        
        .dropdown-arrow {
            transition: transform 0.3s ease;
        }
        
        .dropdown-arrow.rotate {
            transform: rotate(180deg);
        }
        
        /* New styles for added sections */
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .floating-card {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
        
        .glow-effect {
            box-shadow: 0 10px 30px rgba(245, 158, 11, 0.2);
        }
        
        .testimonial-card {
            background: linear-gradient(145deg, #ffffff, #f5f5f5);
            border-radius: 20px;
            box-shadow: 20px 20px 60px #d9d9d9, -20px -20px 60px #ffffff;
        }
        
        .feature-icon {
            transition: all 0.4s ease;
        }
        
        .feature-card:hover .feature-icon {
            transform: scale(1.2) rotate(10deg);
        }
        
        /* Category Recipes Styles */
        .category-recipes-container {
            display: none;
        }
        
        .category-recipes-container.active {
            display: block;
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .category-title {
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .category-title:hover {
            color: #f97316;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">

    <!-- Navbar -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <div class="flex items-center space-x-2">
                    <div class="bg-gradient-to-r from-orange-500 to-red-500 w-8 h-8 rounded-full"></div>
                    <a href="/" class="text-2xl font-bold text-gray-800">Recipe<span class="text-orange-500">Share</span></a>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="/" class="text-gray-700 hover:text-orange-500 font-medium transition duration-300">
                        <i class="fas fa-home mr-1"></i> Home
                    </a>
                    <a href="{{ route('recipes.index') }}" class="text-gray-700 hover:text-orange-500 font-medium transition duration-300">
                        <i class="fas fa-utensils mr-1"></i> Recipes
                    </a>
                    <a href="{{ route('categories.index') }}" class="text-gray-700 hover:text-orange-500 font-medium transition duration-300">
                        <i class="fas fa-tags mr-1"></i> Categories
                    </a>
                    
                    @guest
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-orange-500 font-medium transition duration-300">
                            <i class="fas fa-sign-in-alt mr-1"></i> Login
                        </a>
                        <a href="{{ route('register') }}" class="bg-gradient-to-r from-orange-500 to-red-500 text-white px-6 py-2 rounded-full font-medium hover:shadow-lg transition duration-300">
                            <i class="fas fa-user-plus mr-1"></i> Register
                        </a>
                    @endguest

                    @auth
                        <div class="relative">
                            <button id="user-dropdown-button" class="flex items-center space-x-2 text-gray-700 hover:text-orange-500 focus:outline-none">
                                <div class="w-8 h-8 bg-gradient-to-r from-orange-500 to-red-500 rounded-full flex items-center justify-center text-white font-bold">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <span class="font-medium">{{ Auth::user()->name }}</span>
                                <i class="fas fa-chevron-down text-xs dropdown-arrow"></i>
                            </button>
                            
                            <!-- Dropdown Menu -->
                            <div id="user-dropdown" class="dropdown-content absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl py-2 z-50">
                                <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-orange-50 hover:text-orange-600">
                                    <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
                                </a>
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-gray-700 hover:bg-orange-50 hover:text-orange-600">
                                    <i class="fas fa-user mr-2"></i> Profile
                                </a>
                                <a href="{{ route('recipes.my') }}" class="block px-4 py-2 text-gray-700 hover:bg-orange-50 hover:text-orange-600">
                                    <i class="fas fa-book mr-2"></i> My Recipes
                                </a>
                                <a href="{{ route('recipes.favorites') }}" class="block px-4 py-2 text-gray-700 hover:bg-orange-50 hover:text-orange-600">
                                    <i class="fas fa-heart mr-2"></i> Favorites
                                </a>
                                <hr class="my-1">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-red-600 hover:bg-red-50 hover:text-red-700">
                                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endauth
                </div>

                <!-- Mobile menu button -->
                <button id="mobile-menu-button" class="md:hidden text-gray-700 hover:text-orange-500 focus:outline-none">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>

            <!-- Mobile Navigation -->
            <div id="mobile-menu" class="md:hidden hidden py-4 border-t">
                <div class="flex flex-col space-y-4">
                    <a href="/" class="text-gray-700 hover:text-orange-500 font-medium">
                        <i class="fas fa-home mr-3"></i> Home
                    </a>
                    <a href="{{ route('recipes.index') }}" class="text-gray-700 hover:text-orange-500 font-medium">
                        <i class="fas fa-utensils mr-3"></i> Recipes
                    </a>
                    <a href="{{ route('categories.index') }}" class="text-gray-700 hover:text-orange-500 font-medium">
                        <i class="fas fa-tags mr-3"></i> Categories
                    </a>
                    
                    @guest
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-orange-500 font-medium">
                            <i class="fas fa-sign-in-alt mr-3"></i> Login
                        </a>
                        <a href="{{ route('register') }}" class="text-orange-500 font-medium">
                            <i class="fas fa-user-plus mr-3"></i> Register
                        </a>
                    @endguest

                    @auth
                        <hr>
                        <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-orange-500 font-medium">
                            <i class="fas fa-tachometer-alt mr-3"></i> Dashboard
                        </a>
                        <a href="{{ route('profile.edit') }}" class="text-gray-700 hover:text-orange-500 font-medium">
                            <i class="fas fa-user mr-3"></i> Profile
                        </a>
                        <a href="{{ route('recipes.my') }}" class="text-gray-700 hover:text-orange-500 font-medium">
                            <i class="fas fa-book mr-3"></i> My Recipes
                        </a>
                        <a href="{{ route('recipes.favorites') }}" class="text-gray-700 hover:text-orange-500 font-medium">
                            <i class="fas fa-heart mr-3"></i> Favorites
                        </a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="text-red-600 hover:text-red-700 font-medium w-full text-left">
                                <i class="fas fa-sign-out-alt mr-3"></i> Logout
                            </button>
                        </form>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-8">
        <!-- Hero Section -->
        <div class="text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                Welcome to <span class="text-orange-500">Recipe</span><span class="text-red-500">Share</span>
            </h1>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto mb-8">
                Discover amazing recipes, share your culinary creations, and connect with food lovers from around the world!
            </p>
            
            <!-- Search Bar -->
            <div class="max-w-2xl mx-auto mb-10">
                <div class="relative">
                    <input 
                        type="text" 
                        placeholder="Search for recipes, ingredients, or categories..."
                        class="w-full px-6 py-4 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent shadow-sm"
                    >
                    <button class="absolute right-3 top-1/2 transform -translate-y-1/2 bg-gradient-to-r from-orange-500 to-red-500 text-white p-3 rounded-full hover:shadow-lg transition duration-300">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Featured Categories -->
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Popular Categories</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                <div class="category-card bg-white rounded-lg p-4 text-center shadow-sm hover:shadow-md transition duration-300 cursor-pointer" onclick="showCategoryRecipes('italian')">
                    <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-pizza-slice text-orange-500 text-xl"></i>
                    </div>
                    <span class="font-medium text-gray-700">Italian</span>
                </div>
                <div class="category-card bg-white rounded-lg p-4 text-center shadow-sm hover:shadow-md transition duration-300 cursor-pointer" onclick="showCategoryRecipes('mexican')">
                    <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-pepper-hot text-red-500 text-xl"></i>
                    </div>
                    <span class="font-medium text-gray-700">Mexican</span>
                </div>
                <div class="category-card bg-white rounded-lg p-4 text-center shadow-sm hover:shadow-md transition duration-300 cursor-pointer" onclick="showCategoryRecipes('vegetarian')">
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-leaf text-green-500 text-xl"></i>
                    </div>
                    <span class="font-medium text-gray-700">Vegetarian</span>
                </div>
                <div class="category-card bg-white rounded-lg p-4 text-center shadow-sm hover:shadow-md transition duration-300 cursor-pointer" onclick="showCategoryRecipes('chicken')">
                    <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-drumstick-bite text-yellow-500 text-xl"></i>
                    </div>
                    <span class="font-medium text-gray-700">Chicken</span>
                </div>
                <div class="category-card bg-white rounded-lg p-4 text-center shadow-sm hover:shadow-md transition duration-300 cursor-pointer" onclick="showCategoryRecipes('seafood')">
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-fish text-blue-500 text-xl"></i>
                    </div>
                    <span class="font-medium text-gray-700">Seafood</span>
                </div>
                <div class="category-card bg-white rounded-lg p-4 text-center shadow-sm hover:shadow-md transition duration-300 cursor-pointer" onclick="showCategoryRecipes('desserts')">
                    <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-ice-cream text-purple-500 text-xl"></i>
                    </div>
                    <span class="font-medium text-gray-700">Desserts</span>
                </div>
            </div>
        </div>

        <!-- Italian Recipes -->
        <div id="italian-recipes" class="category-recipes-container mb-12">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Italian Recipes</h2>
                <button onclick="hideCategoryRecipes()" class="text-orange-500 hover:text-orange-600 font-medium">
                    <i class="fas fa-times mr-1"></i> Close
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Italian Recipe 1 -->
                <div class="recipe-card bg-white rounded-xl shadow-sm overflow-hidden">
                    <a href="#">
                        <div class="relative h-48">
                            <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" 
                                 alt="Margherita Pizza" 
                                 class="w-full h-full object-cover">
                            <div class="absolute top-4 left-4">
                                <span class="bg-white text-red-600 px-3 py-1 rounded-full text-sm font-medium">
                                    <i class="fas fa-clock mr-1"></i> 45 min
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Classic Margherita Pizza</h3>
                            <p class="text-gray-600 mb-4">Traditional Italian pizza with fresh tomatoes, mozzarella, and basil.</p>
                            <div class="flex items-center justify-between">
                                <span class="bg-orange-100 text-orange-600 px-3 py-1 rounded-full text-sm">Italian</span>
                                <div class="flex items-center text-yellow-500">
                                    <i class="fas fa-star"></i>
                                    <span class="ml-1 text-gray-700">4.8</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Italian Recipe 2 -->
                <div class="recipe-card bg-white rounded-xl shadow-sm overflow-hidden">
                    <a href="#">
                        <div class="relative h-48">
                            <img src="https://images.unsplash.com/photo-1563379926898-05f4575a45d8?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" 
                                 alt="Pasta Carbonara" 
                                 class="w-full h-full object-cover">
                            <div class="absolute top-4 left-4">
                                <span class="bg-white text-orange-600 px-3 py-1 rounded-full text-sm font-medium">
                                    <i class="fas fa-clock mr-1"></i> 30 min
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Pasta Carbonara</h3>
                            <p class="text-gray-600 mb-4">Creamy pasta with eggs, cheese, pancetta, and black pepper.</p>
                            <div class="flex items-center justify-between">
                                <span class="bg-orange-100 text-orange-600 px-3 py-1 rounded-full text-sm">Italian</span>
                                <div class="flex items-center text-yellow-500">
                                    <i class="fas fa-star"></i>
                                    <span class="ml-1 text-gray-700">4.7</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Italian Recipe 3 -->
                <div class="recipe-card bg-white rounded-xl shadow-sm overflow-hidden">
                    <a href="#">
                        <div class="relative h-48">
                            <img src="https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" 
                                 alt="Tiramisu" 
                                 class="w-full h-full object-cover">
                            <div class="absolute top-4 left-4">
                                <span class="bg-white text-orange-600 px-3 py-1 rounded-full text-sm font-medium">
                                    <i class="fas fa-clock mr-1"></i> 60 min
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Tiramisu Dessert</h3>
                            <p class="text-gray-600 mb-4">Classic Italian dessert with layers of coffee-soaked ladyfingers.</p>
                            <div class="flex items-center justify-between">
                                <span class="bg-orange-100 text-orange-600 px-3 py-1 rounded-full text-sm">Italian</span>
                                <div class="flex items-center text-yellow-500">
                                    <i class="fas fa-star"></i>
                                    <span class="ml-1 text-gray-700">4.9</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Mexican Recipes -->
        <div id="mexican-recipes" class="category-recipes-container mb-12">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Mexican Recipes</h2>
                <button onclick="hideCategoryRecipes()" class="text-orange-500 hover:text-orange-600 font-medium">
                    <i class="fas fa-times mr-1"></i> Close
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Mexican Recipe 1 -->
                <div class="recipe-card bg-white rounded-xl shadow-sm overflow-hidden">
                    <a href="#">
                        <div class="relative h-48">
                            <img src="https://images.unsplash.com/photo-1565299585323-38d6b0865b47?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" 
                                 alt="Tacos" 
                                 class="w-full h-full object-cover">
                            <div class="absolute top-4 left-4">
                                <span class="bg-white text-red-600 px-3 py-1 rounded-full text-sm font-medium">
                                    <i class="fas fa-clock mr-1"></i> 25 min
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Beef Tacos</h3>
                            <p class="text-gray-600 mb-4">Crispy tacos with seasoned beef, lettuce, cheese, and salsa.</p>
                            <div class="flex items-center justify-between">
                                <span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-sm">Mexican</span>
                                <div class="flex items-center text-yellow-500">
                                    <i class="fas fa-star"></i>
                                    <span class="ml-1 text-gray-700">4.6</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Mexican Recipe 2 -->
                <div class="recipe-card bg-white rounded-xl shadow-sm overflow-hidden">
                    <a href="#">
                        <div class="relative h-48">
                            <img src="https://images.unsplash.com/photo-1615870216519-2f9fa575fa5c?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" 
                                 alt="Guacamole" 
                                 class="w-full h-full object-cover">
                            <div class="absolute top-4 left-4">
                                <span class="bg-white text-green-600 px-3 py-1 rounded-full text-sm font-medium">
                                    <i class="fas fa-clock mr-1"></i> 15 min
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Fresh Guacamole</h3>
                            <p class="text-gray-600 mb-4">Creamy avocado dip with tomatoes, onions, and lime juice.</p>
                            <div class="flex items-center justify-between">
                                <span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-sm">Mexican</span>
                                <div class="flex items-center text-yellow-500">
                                    <i class="fas fa-star"></i>
                                    <span class="ml-1 text-gray-700">4.8</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Mexican Recipe 3 -->
                <div class="recipe-card bg-white rounded-xl shadow-sm overflow-hidden">
                    <a href="#">
                        <div class="relative h-48">
                            <img src="https://images.unsplash.com/photo-1565299585323-38d6b0865b47?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" 
                                 alt="Burrito" 
                                 class="w-full h-full object-cover">
                            <div class="absolute top-4 left-4">
                                <span class="bg-white text-red-600 px-3 py-1 rounded-full text-sm font-medium">
                                    <i class="fas fa-clock mr-1"></i> 40 min
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Chicken Burrito</h3>
                            <p class="text-gray-600 mb-4">Large flour tortilla filled with chicken, rice, beans, and salsa.</p>
                            <div class="flex items-center justify-between">
                                <span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-sm">Mexican</span>
                                <div class="flex items-center text-yellow-500">
                                    <i class="fas fa-star"></i>
                                    <span class="ml-1 text-gray-700">4.7</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Vegetarian Recipes -->
        <div id="vegetarian-recipes" class="category-recipes-container mb-12">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Vegetarian Recipes</h2>
                <button onclick="hideCategoryRecipes()" class="text-orange-500 hover:text-orange-600 font-medium">
                    <i class="fas fa-times mr-1"></i> Close
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Vegetarian Recipe 1 -->
                <div class="recipe-card bg-white rounded-xl shadow-sm overflow-hidden">
                    <a href="#">
                        <div class="relative h-48">
                            <img src="https://images.unsplash.com/photo-1540420773420-3366772f4999?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" 
                                 alt="Salad" 
                                 class="w-full h-full object-cover">
                            <div class="absolute top-4 left-4">
                                <span class="bg-white text-green-600 px-3 py-1 rounded-full text-sm font-medium">
                                    <i class="fas fa-clock mr-1"></i> 20 min
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Greek Salad</h3>
                            <p class="text-gray-600 mb-4">Fresh vegetables with feta cheese, olives, and olive oil dressing.</p>
                            <div class="flex items-center justify-between">
                                <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-sm">Vegetarian</span>
                                <div class="flex items-center text-yellow-500">
                                    <i class="fas fa-star"></i>
                                    <span class="ml-1 text-gray-700">4.5</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Vegetarian Recipe 2 -->
                <div class="recipe-card bg-white rounded-xl shadow-sm overflow-hidden">
                    <a href="#">
                        <div class="relative h-48">
                            <img src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" 
                                 alt="Vegetable Stir Fry" 
                                 class="w-full h-full object-cover">
                            <div class="absolute top-4 left-4">
                                <span class="bg-white text-green-600 px-3 py-1 rounded-full text-sm font-medium">
                                    <i class="fas fa-clock mr-1"></i> 25 min
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Vegetable Stir Fry</h3>
                            <p class="text-gray-600 mb-4">Mixed vegetables stir-fried with soy sauce and sesame oil.</p>
                            <div class="flex items-center justify-between">
                                <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-sm">Vegetarian</span>
                                <div class="flex items-center text-yellow-500">
                                    <i class="fas fa-star"></i>
                                    <span class="ml-1 text-gray-700">4.6</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Vegetarian Recipe 3 -->
                <div class="recipe-card bg-white rounded-xl shadow-sm overflow-hidden">
                    <a href="#">
                        <div class="relative h-48">
                            <img src="https://images.unsplash.com/photo-1482049016688-2d3e1b311543?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" 
                                 alt="Veggie Burger" 
                                 class="w-full h-full object-cover">
                            <div class="absolute top-4 left-4">
                                <span class="bg-white text-green-600 px-3 py-1 rounded-full text-sm font-medium">
                                    <i class="fas fa-clock mr-1"></i> 30 min
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Veggie Burger</h3>
                            <p class="text-gray-600 mb-4">Plant-based burger patty with fresh vegetables and special sauce.</p>
                            <div class="flex items-center justify-between">
                                <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-sm">Vegetarian</span>
                                <div class="flex items-center text-yellow-500">
                                    <i class="fas fa-star"></i>
                                    <span class="ml-1 text-gray-700">4.7</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Chicken Recipes -->
        <div id="chicken-recipes" class="category-recipes-container mb-12">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Chicken Recipes</h2>
                <button onclick="hideCategoryRecipes()" class="text-orange-500 hover:text-orange-600 font-medium">
                    <i class="fas fa-times mr-1"></i> Close
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Chicken Recipe 1 -->
                <div class="recipe-card bg-white rounded-xl shadow-sm overflow-hidden">
                    <a href="#">
                        <div class="relative h-48">
                            <img src="https://images.unsplash.com/photo-1562967914-608f82629710?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" 
                                 alt="Grilled Chicken" 
                                 class="w-full h-full object-cover">
                            <div class="absolute top-4 left-4">
                                <span class="bg-white text-yellow-600 px-3 py-1 rounded-full text-sm font-medium">
                                    <i class="fas fa-clock mr-1"></i> 35 min
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Grilled Chicken Breast</h3>
                            <p class="text-gray-600 mb-4">Juicy grilled chicken breast with herbs and lemon marinade.</p>
                            <div class="flex items-center justify-between">
                                <span class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full text-sm">Chicken</span>
                                <div class="flex items-center text-yellow-500">
                                    <i class="fas fa-star"></i>
                                    <span class="ml-1 text-gray-700">4.7</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Chicken Recipe 2 -->
                <div class="recipe-card bg-white rounded-xl shadow-sm overflow-hidden">
                    <a href="#">
                        <div class="relative h-48">
                            <img src="https://images.unsplash.com/photo-1601050690597-df0568f70950?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" 
                                 alt="Chicken Curry" 
                                 class="w-full h-full object-cover">
                            <div class="absolute top-4 left-4">
                                <span class="bg-white text-yellow-600 px-3 py-1 rounded-full text-sm font-medium">
                                    <i class="fas fa-clock mr-1"></i> 45 min
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Chicken Tikka Masala</h3>
                            <p class="text-gray-600 mb-4">Creamy Indian chicken curry with aromatic spices.</p>
                            <div class="flex items-center justify-between">
                                <span class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full text-sm">Chicken</span>
                                <div class="flex items-center text-yellow-500">
                                    <i class="fas fa-star"></i>
                                    <span class="ml-1 text-gray-700">4.9</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Chicken Recipe 3 -->
                <div class="recipe-card bg-white rounded-xl shadow-sm overflow-hidden">
                    <a href="#">
                        <div class="relative h-48">
                            <img src="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" 
                                 alt="Chicken Soup" 
                                 class="w-full h-full object-cover">
                            <div class="absolute top-4 left-4">
                                <span class="bg-white text-yellow-600 px-3 py-1 rounded-full text-sm font-medium">
                                    <i class="fas fa-clock mr-1"></i> 60 min
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Chicken Noodle Soup</h3>
                            <p class="text-gray-600 mb-4">Comforting soup with chicken, vegetables, and egg noodles.</p>
                            <div class="flex items-center justify-between">
                                <span class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full text-sm">Chicken</span>
                                <div class="flex items-center text-yellow-500">
                                    <i class="fas fa-star"></i>
                                    <span class="ml-1 text-gray-700">4.8</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Seafood Recipes -->
        <div id="seafood-recipes" class="category-recipes-container mb-12">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Seafood Recipes</h2>
                <button onclick="hideCategoryRecipes()" class="text-orange-500 hover:text-orange-600 font-medium">
                    <i class="fas fa-times mr-1"></i> Close
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Seafood Recipe 1 -->
                <div class="recipe-card bg-white rounded-xl shadow-sm overflow-hidden">
                    <a href="#">
                        <div class="relative h-48">
                            <img src="https://images.unsplash.com/photo-1563379926898-05f4575a45d8?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" 
                                 alt="Grilled Salmon" 
                                 class="w-full h-full object-cover">
                            <div class="absolute top-4 left-4">
                                <span class="bg-white text-blue-600 px-3 py-1 rounded-full text-sm font-medium">
                                    <i class="fas fa-clock mr-1"></i> 25 min
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Grilled Salmon Steak</h3>
                            <p class="text-gray-600 mb-4">Perfectly grilled salmon with lemon butter sauce.</p>
                            <div class="flex items-center justify-between">
                                <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full text-sm">Seafood</span>
                                <div class="flex items-center text-yellow-500">
                                    <i class="fas fa-star"></i>
                                    <span class="ml-1 text-gray-700">4.8</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Seafood Recipe 2 -->
                <div class="recipe-card bg-white rounded-xl shadow-sm overflow-hidden">
                    <a href="#">
                        <div class="relative h-48">
                            <img src="https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" 
                                 alt="Shrimp Scampi" 
                                 class="w-full h-full object-cover">
                            <div class="absolute top-4 left-4">
                                <span class="bg-white text-blue-600 px-3 py-1 rounded-full text-sm font-medium">
                                    <i class="fas fa-clock mr-1"></i> 20 min
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Garlic Shrimp Scampi</h3>
                            <p class="text-gray-600 mb-4">Shrimp sautéed in garlic butter and white wine sauce.</p>
                            <div class="flex items-center justify-between">
                                <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full text-sm">Seafood</span>
                                <div class="flex items-center text-yellow-500">
                                    <i class="fas fa-star"></i>
                                    <span class="ml-1 text-gray-700">4.9</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Seafood Recipe 3 -->
                <div class="recipe-card bg-white rounded-xl shadow-sm overflow-hidden">
                    <a href="#">
                        <div class="relative h-48">
                            <img src="https://images.unsplash.com/photo-1589302168068-964664d93dc0?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" 
                                 alt="Fish Tacos" 
                                 class="w-full h-full object-cover">
                            <div class="absolute top-4 left-4">
                                <span class="bg-white text-blue-600 px-3 py-1 rounded-full text-sm font-medium">
                                    <i class="fas fa-clock mr-1"></i> 30 min
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Fish Tacos</h3>
                            <p class="text-gray-600 mb-4">Crispy fish fillets in soft tortillas with cabbage slaw.</p>
                            <div class="flex items-center justify-between">
                                <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full text-sm">Seafood</span>
                                <div class="flex items-center text-yellow-500">
                                    <i class="fas fa-star"></i>
                                    <span class="ml-1 text-gray-700">4.7</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Desserts Recipes -->
        <div id="desserts-recipes" class="category-recipes-container mb-12">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Desserts Recipes</h2>
                <button onclick="hideCategoryRecipes()" class="text-orange-500 hover:text-orange-600 font-medium">
                    <i class="fas fa-times mr-1"></i> Close
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Dessert Recipe 1 -->
                <div class="recipe-card bg-white rounded-xl shadow-sm overflow-hidden">
                    <a href="#">
                        <div class="relative h-48">
                            <img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" 
                                 alt="Chocolate Cake" 
                                 class="w-full h-full object-cover">
                            <div class="absolute top-4 left-4">
                                <span class="bg-white text-purple-600 px-3 py-1 rounded-full text-sm font-medium">
                                    <i class="fas fa-clock mr-1"></i> 60 min
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Chocolate Lava Cake</h3>
                            <p class="text-gray-600 mb-4">Decadent chocolate cake with a molten chocolate center.</p>
                            <div class="flex items-center justify-between">
                                <span class="bg-purple-100 text-purple-600 px-3 py-1 rounded-full text-sm">Dessert</span>
                                <div class="flex items-center text-yellow-500">
                                    <i class="fas fa-star"></i>
                                    <span class="ml-1 text-gray-700">4.9</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Dessert Recipe 2 -->
                <div class="recipe-card bg-white rounded-xl shadow-sm overflow-hidden">
                    <a href="#">
                        <div class="relative h-48">
                            <img src="https://images.unsplash.com/photo-1488477181946-6428a0291777?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" 
                                 alt="Cheesecake" 
                                 class="w-full h-full object-cover">
                            <div class="absolute top-4 left-4">
                                <span class="bg-white text-purple-600 px-3 py-1 rounded-full text-sm font-medium">
                                    <i class="fas fa-clock mr-1"></i> 90 min
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">New York Cheesecake</h3>
                            <p class="text-gray-600 mb-4">Classic creamy cheesecake with graham cracker crust.</p>
                            <div class="flex items-center justify-between">
                                <span class="bg-purple-100 text-purple-600 px-3 py-1 rounded-full text-sm">Dessert</span>
                                <div class="flex items-center text-yellow-500">
                                    <i class="fas fa-star"></i>
                                    <span class="ml-1 text-gray-700">5.0</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Dessert Recipe 3 -->
                <div class="recipe-card bg-white rounded-xl shadow-sm overflow-hidden">
                    <a href="#">
                        <div class="relative h-48">
                            <img src="https://images.unsplash.com/photo-1499636136210-6f4ee915583e?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" 
                                 alt="Ice Cream" 
                                 class="w-full h-full object-cover">
                            <div class="absolute top-4 left-4">
                                <span class="bg-white text-purple-600 px-3 py-1 rounded-full text-sm font-medium">
                                    <i class="fas fa-clock mr-1"></i> 45 min
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Homemade Ice Cream</h3>
                            <p class="text-gray-600 mb-4">Creamy vanilla ice cream made from fresh ingredients.</p>
                            <div class="flex items-center justify-between">
                                <span class="bg-purple-100 text-purple-600 px-3 py-1 rounded-full text-sm">Dessert</span>
                                <div class="flex items-center text-yellow-500">
                                    <i class="fas fa-star"></i>
                                    <span class="ml-1 text-gray-700">4.8</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Featured Recipes -->
        <div class="mb-12">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Featured Recipes</h2>
                <a href="{{ route('recipes.index') }}" class="text-orange-500 hover:text-orange-600 font-medium">
                    View All <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Recipe Card 1 -->
                <div class="recipe-card bg-white rounded-xl shadow-sm overflow-hidden">
                    <a href="{{ route('recipes.show', 1) }}">
                        <div class="relative h-48">
                            <img src="https://images.unsplash.com/photo-1563379926898-05f4575a45d8?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" 
                                 alt="Spicy Thai Noodles" 
                                 class="w-full h-full object-cover">
                            <div class="absolute top-4 left-4">
                                <span class="bg-white text-orange-600 px-3 py-1 rounded-full text-sm font-medium">
                                    <i class="fas fa-clock mr-1"></i> 30 min
                                </span>
                            </div>
                            <div class="absolute top-4 right-4">
                                <button class="bg-white p-2 rounded-full text-gray-400 hover:text-red-500 favorite-btn" data-recipe-id="1">
                                    <i class="far fa-heart"></i>
                                </button>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Spicy Thai Noodles</h3>
                            <p class="text-gray-600 mb-4">Delicious Thai noodles with peanut sauce and fresh vegetables.</p>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-gradient-to-r from-orange-500 to-red-500 rounded-full flex items-center justify-center text-white font-bold text-sm mr-2">
                                        J
                                    </div>
                                    <span class="text-gray-700">John Doe</span>
                                </div>
                                <div class="flex items-center text-yellow-500">
                                    <i class="fas fa-star"></i>
                                    <span class="ml-1 text-gray-700">4.8</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Recipe Card 2 -->
                <div class="recipe-card bg-white rounded-xl shadow-sm overflow-hidden">
                    <a href="{{ route('recipes.show', 2) }}">
                        <div class="relative h-48">
                            <img src="https://images.unsplash.com/photo-1540420773420-3366772f4999?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" 
                                 alt="Mediterranean Salad" 
                                 class="w-full h-full object-cover">
                            <div class="absolute top-4 left-4">
                                <span class="bg-white text-green-600 px-3 py-1 rounded-full text-sm font-medium">
                                    <i class="fas fa-clock mr-1"></i> 45 min
                                </span>
                            </div>
                            <div class="absolute top-4 right-4">
                                <button class="bg-white p-2 rounded-full text-gray-400 hover:text-red-500 favorite-btn" data-recipe-id="2">
                                    <i class="far fa-heart"></i>
                                </button>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Mediterranean Salad</h3>
                            <p class="text-gray-600 mb-4">Fresh and healthy salad with feta cheese and olive oil dressing.</p>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-gradient-to-r from-green-500 to-teal-500 rounded-full flex items-center justify-center text-white font-bold text-sm mr-2">
                                        S
                                    </div>
                                    <span class="text-gray-700">Sarah Lee</span>
                                </div>
                                <div class="flex items-center text-yellow-500">
                                    <i class="fas fa-star"></i>
                                    <span class="ml-1 text-gray-700">4.9</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Recipe Card 3 -->
                <div class="recipe-card bg-white rounded-xl shadow-sm overflow-hidden">
                    <a href="{{ route('recipes.show', 3) }}">
                        <div class="relative h-48">
                            <img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" 
                                 alt="Chocolate Lava Cake" 
                                 class="w-full h-full object-cover">
                            <div class="absolute top-4 left-4">
                                <span class="bg-white text-purple-600 px-3 py-1 rounded-full text-sm font-medium">
                                    <i class="fas fa-clock mr-1"></i> 60 min
                                </span>
                            </div>
                            <div class="absolute top-4 right-4">
                                <button class="bg-white p-2 rounded-full text-red-500 favorite-btn" data-recipe-id="3">
                                    <i class="fas fa-heart"></i>
                                </button>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Chocolate Lava Cake</h3>
                            <p class="text-gray-600 mb-4">Decadent chocolate cake with a molten center, perfect for dessert.</p>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center text-white font-bold text-sm mr-2">
                                        M
                                    </div>
                                    <span class="text-gray-700">Maria Garcia</span>
                                </div>
                                <div class="flex items-center text-yellow-500">
                                    <i class="fas fa-star"></i>
                                    <span class="ml-1 text-gray-700">5.0</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- New Section: How It Works -->
        <div class="mb-16">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">How It Works</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="feature-card text-center p-6 rounded-2xl bg-white shadow-lg hover:shadow-xl transition duration-300">
                    <div class="w-20 h-20 bg-gradient-to-br from-orange-100 to-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-book-open text-orange-500 text-3xl feature-icon"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Discover Recipes</h3>
                    <p class="text-gray-600">Browse thousands of recipes from home cooks and professional chefs worldwide.</p>
                </div>
                
                <div class="feature-card text-center p-6 rounded-2xl bg-white shadow-lg hover:shadow-xl transition duration-300">
                    <div class="w-20 h-20 bg-gradient-to-br from-green-100 to-teal-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-share-alt text-green-500 text-3xl feature-icon"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Share Your Own</h3>
                    <p class="text-gray-600">Upload your favorite recipes with step-by-step instructions and photos.</p>
                </div>
                
                <div class="feature-card text-center p-6 rounded-2xl bg-white shadow-lg hover:shadow-xl transition duration-300">
                    <div class="w-20 h-20 bg-gradient-to-br from-purple-100 to-pink-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-comments text-purple-500 text-3xl feature-icon"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Connect & Learn</h3>
                    <p class="text-gray-600">Join discussions, share tips, and learn from other cooking enthusiasts.</p>
                </div>
            </div>
        </div>

        <!-- New Section: Top Chefs -->
        <div class="mb-16">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-3xl font-bold text-gray-800">Top Chefs of the Month</h2>
                <a href="/chefs" class="text-orange-500 hover:text-orange-600 font-medium">
                    View All Chefs <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="bg-white rounded-xl p-6 text-center shadow-lg hover:shadow-xl transition duration-300">
                    <div class="w-24 h-24 mx-auto mb-4 relative">
                        <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80" 
                             alt="Chef" 
                             class="w-full h-full object-cover rounded-full border-4 border-orange-100">
                        <div class="absolute -bottom-2 -right-2 bg-yellow-500 text-white w-10 h-10 rounded-full flex items-center justify-center">
                            <i class="fas fa-crown"></i>
                        </div>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">Chef Marco</h3>
                    <p class="text-gray-600 text-sm mb-3">Italian Cuisine Expert</p>
                    <div class="flex justify-center items-center mb-3">
                        <div class="flex text-yellow-400">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                    </div>
                    <div class="flex justify-center space-x-4">
                        <span class="bg-orange-50 text-orange-600 text-sm px-3 py-1 rounded-full">
                            <i class="fas fa-utensils mr-1"></i> 45 Recipes
                        </span>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl p-6 text-center shadow-lg hover:shadow-xl transition duration-300">
                    <div class="w-24 h-24 mx-auto mb-4 relative">
                        <img src="https://images.unsplash.com/photo-1583394838336-acd977736f90?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80" 
                             alt="Chef" 
                             class="w-full h-full object-cover rounded-full border-4 border-green-100">
                        <div class="absolute -bottom-2 -right-2 bg-gray-400 text-white w-10 h-10 rounded-full flex items-center justify-center">
                            <span class="font-bold">#2</span>
                        </div>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">Sarah Chen</h3>
                    <p class="text-gray-600 text-sm mb-3">Asian Fusion Master</p>
                    <div class="flex justify-center items-center mb-3">
                        <div class="flex text-yellow-400">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                    <div class="flex justify-center space-x-4">
                        <span class="bg-green-50 text-green-600 text-sm px-3 py-1 rounded-full">
                            <i class="fas fa-utensils mr-1"></i> 38 Recipes
                        </span>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl p-6 text-center shadow-lg hover:shadow-xl transition duration-300">
                    <div class="w-24 h-24 mx-auto mb-4 relative">
                        <img src="https://images.unsplash.com/photo-1544725176-7c40e5a71c5e?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80" 
                             alt="Chef" 
                             class="w-full h-full object-cover rounded-full border-4 border-blue-100">
                        <div class="absolute -bottom-2 -right-2 bg-amber-600 text-white w-10 h-10 rounded-full flex items-center justify-center">
                            <span class="font-bold">#3</span>
                        </div>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">Alex Johnson</h3>
                    <p class="text-gray-600 text-sm mb-3">BBQ & Grill Specialist</p>
                    <div class="flex justify-center items-center mb-3">
                        <div class="flex text-yellow-400">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="far fa-star"></i>
                        </div>
                    </div>
                    <div class="flex justify-center space-x-4">
                        <span class="bg-blue-50 text-blue-600 text-sm px-3 py-1 rounded-full">
                            <i class="fas fa-utensils mr-1"></i> 52 Recipes
                        </span>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl p-6 text-center shadow-lg hover:shadow-xl transition duration-300">
                    <div class="w-24 h-24 mx-auto mb-4">
                        <img src="https://images.unsplash.com/photo-1489424731084-a5d8b219a5bb?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=400&q=80" 
                             alt="Chef" 
                             class="w-full h-full object-cover rounded-full border-4 border-purple-100">
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">Maria Rodriguez</h3>
                    <p class="text-gray-600 text-sm mb-3">Mexican Cuisine Chef</p>
                    <div class="flex justify-center items-center mb-3">
                        <div class="flex text-yellow-400">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                    </div>
                    <div class="flex justify-center space-x-4">
                        <span class="bg-purple-50 text-purple-600 text-sm px-3 py-1 rounded-full">
                            <i class="fas fa-utensils mr-1"></i> 41 Recipes
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- New Section: Testimonials -->
        <div class="mb-16">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">What Our Users Say</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="testimonial-card p-8 rounded-2xl">
                    <div class="flex items-center mb-6">
                        <div class="w-16 h-16 rounded-full overflow-hidden mr-4">
                            <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=400&q=80" 
                                 alt="User" 
                                 class="w-full h-full object-cover">
                        </div>
                        <div>
                            <h4 class="font-bold text-lg text-gray-800">Emily Parker</h4>
                            <p class="text-gray-600 text-sm">Home Cook for 5 years</p>
                        </div>
                    </div>
                    <div class="text-yellow-400 mb-4">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="text-gray-700 italic">"RecipeShare has transformed my cooking journey! I've discovered amazing recipes and made friends with fellow food lovers from around the world."</p>
                </div>
                
                <div class="testimonial-card p-8 rounded-2xl">
                    <div class="flex items-center mb-6">
                        <div class="w-16 h-16 rounded-full overflow-hidden mr-4">
                            <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80" 
                                 alt="User" 
                                 class="w-full h-full object-cover">
                        </div>
                        <div>
                            <h4 class="font-bold text-lg text-gray-800">Michael Chen</h4>
                            <p class="text-gray-600 text-sm">Professional Chef</p>
                        </div>
                    </div>
                    <div class="text-yellow-400 mb-4">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <p class="text-gray-700 italic">"As a professional chef, I love sharing my recipes and learning new techniques from the community. The platform is intuitive and beautifully designed."</p>
                </div>
                
                <div class="testimonial-card p-8 rounded-2xl">
                    <div class="flex items-center mb-6">
                        <div class="w-16 h-16 rounded-full overflow-hidden mr-4">
                            <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80" 
                                 alt="User" 
                                 class="w-full h-full object-cover">
                        </div>
                        <div>
                            <h4 class="font-bold text-lg text-gray-800">Sophia Williams</h4>
                            <p class="text-gray-600 text-sm">Food Blogger</p>
                        </div>
                    </div>
                    <div class="text-yellow-400 mb-4">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="text-gray-700 italic">"I've been using RecipeShare for my food blog and the response has been incredible! The community is supportive and the recipes are always top-notch."</p>
                </div>
            </div>
        </div>

        <!-- New Section: Recipe of the Day -->
        <div class="mb-16">
            <div class="bg-gradient-to-r from-orange-500 to-red-500 rounded-3xl overflow-hidden shadow-2xl">
                <div class="grid grid-cols-1 lg:grid-cols-2">
                    <div class="p-10 lg:p-14 flex flex-col justify-center text-white">
                        <div class="mb-4">
                            <span class="bg-white/20 backdrop-blur-sm text-white px-4 py-2 rounded-full text-sm font-medium">
                                <i class="fas fa-crown mr-2"></i> Recipe of the Day
                            </span>
                        </div>
                        <h2 class="text-4xl font-bold mb-6">Truffle Risotto with Wild Mushrooms</h2>
                        <p class="text-lg mb-8 opacity-90">Creamy arborio rice cooked with white wine, truffle oil, and a medley of wild mushrooms. Garnished with fresh parmesan and herbs.</p>
                        <div class="flex flex-wrap gap-4 mb-8">
                            <span class="bg-white/20 backdrop-blur-sm px-4 py-2 rounded-full">
                                <i class="fas fa-clock mr-2"></i> 40 min
                            </span>
                            <span class="bg-white/20 backdrop-blur-sm px-4 py-2 rounded-full">
                                <i class="fas fa-user-friends mr-2"></i> Serves 4
                            </span>
                            <span class="bg-white/20 backdrop-blur-sm px-4 py-2 rounded-full">
                                <i class="fas fa-fire mr-2"></i> Medium Difficulty
                            </span>
                        </div>
                        <div class="flex items-center">
                            <img src="https://images.unsplash.com/photo-1600566752355-35792bedcfea?ixlib=rb-1.2.1&auto=format&fit=crop&w=100&q=80" 
                                 alt="Chef" 
                                 class="w-12 h-12 rounded-full border-2 border-white mr-4">
                            <div>
                                <h4 class="font-bold">Chef Lorenzo</h4>
                                <p class="opacity-90">Michelin Star Chef</p>
                            </div>
                        </div>
                    </div>
                    <div class="relative h-64 lg:h-auto">
                        <img src="https://images.unsplash.com/photo-1476124369491-e7addf5db371?ixlib=rb-1.2.1&auto=format&fit=crop&w=1200&q=80" 
                             alt="Truffle Risotto" 
                             class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-r from-orange-500/20 to-red-500/20"></div>
                        <a href="#" class="absolute bottom-6 right-6 bg-white text-orange-600 font-bold px-8 py-3 rounded-full hover:bg-gray-100 transition duration-300 shadow-lg">
                            <i class="fas fa-book-open mr-2"></i> View Recipe
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA Section -->
        @guest
        <div class="bg-gradient-to-r from-orange-500 to-red-500 rounded-2xl p-8 md:p-12 text-center text-white mb-12 glow-effect">
            <h2 class="text-3xl font-bold mb-4">Ready to Share Your Recipes?</h2>
            <p class="text-xl mb-8 opacity-90">Join thousands of food lovers and share your culinary creations!</p>
            <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-6">
                <a href="{{ route('register') }}" class="bg-white text-orange-600 font-bold px-8 py-3 rounded-full hover:bg-gray-100 transition duration-300">
                    <i class="fas fa-user-plus mr-2"></i> Sign Up Free
                </a>
                <a href="{{ route('recipes.index') }}" class="bg-transparent border-2 border-white text-white font-bold px-8 py-3 rounded-full hover:bg-white hover:text-orange-600 transition duration-300">
                    <i class="fas fa-utensils mr-2"></i> Browse Recipes
                </a>
            </div>
        </div>
        @endguest

        <!-- Statistics -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-12">
            <div class="bg-white p-6 rounded-xl text-center shadow-sm hover:shadow-md transition duration-300">
                <div class="text-4xl font-bold text-orange-500 mb-2">1,500+</div>
                <div class="text-gray-600">Recipes</div>
            </div>
            <div class="bg-white p-6 rounded-xl text-center shadow-sm hover:shadow-md transition duration-300">
                <div class="text-4xl font-bold text-red-500 mb-2">300+</div>
                <div class="text-gray-600">Chefs</div>
            </div>
            <div class="bg-white p-6 rounded-xl text-center shadow-sm hover:shadow-md transition duration-300">
                <div class="text-4xl font-bold text-green-500 mb-2">5,000+</div>
                <div class="text-gray-600">Reviews</div>
            </div>
            <div class="bg-white p-6 rounded-xl text-center shadow-sm hover:shadow-md transition duration-300">
                <div class="text-4xl font-bold text-purple-500 mb-2">25+</div>
                <div class="text-gray-600">Categories</div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="bg-gradient-to-r from-orange-500 to-red-500 w-8 h-8 rounded-full"></div>
                        <span class="text-2xl font-bold">RecipeShare</span>
                    </div>
                    <p class="text-gray-400">Sharing the joy of cooking with the world, one recipe at a time.</p>
                </div>
                <div>
                    <h3 class="text-lg font-bold mb-4">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="/" class="text-gray-400 hover:text-white transition">Home</a></li>
                        <li><a href="{{ route('recipes.index') }}" class="text-gray-400 hover:text-white transition">Recipes</a></li>
                        <li><a href="{{ route('categories.index') }}" class="text-gray-400 hover:text-white transition">Categories</a></li>
                        <li><a href="/about" class="text-gray-400 hover:text-white transition">About Us</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-bold mb-4">Community</h3>
                    <ul class="space-y-2">
                        <li><a href="/chefs" class="text-gray-400 hover:text-white transition">Top Chefs</a></li>
                        <li><a href="/trending" class="text-gray-400 hover:text-white transition">Trending Recipes</a></li>
                        <li><a href="/events" class="text-gray-400 hover:text-white transition">Cooking Events</a></li>
                        <li><a href="/blog" class="text-gray-400 hover:text-white transition">Food Blog</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-bold mb-4">Connect With Us</h3>
                    <div class="flex space-x-4 mb-4">
                        <a href="#" class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center hover:bg-orange-500 transition">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center hover:bg-blue-400 transition">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center hover:bg-pink-600 transition">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center hover:bg-red-600 transition">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                    <p class="text-gray-400 text-sm">Subscribe to our newsletter for updates</p>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2024 RecipeShare. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        // Mobile Menu Toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const menu = document.getElementById('mobile-menu');
            const button = document.getElementById('mobile-menu-button');
            
            if (menu && button) {
                if (!menu.contains(event.target) && !button.contains(event.target)) {
                    menu.classList.add('hidden');
                }
            }
        });

        // User Dropdown Toggle
        const userDropdownButton = document.getElementById('user-dropdown-button');
        const userDropdown = document.getElementById('user-dropdown');
        const dropdownArrow = document.querySelector('.dropdown-arrow');

        if (userDropdownButton && userDropdown) {
            // Toggle dropdown on button click
            userDropdownButton.addEventListener('click', function(e) {
                e.stopPropagation();
                userDropdown.classList.toggle('show');
                dropdownArrow.classList.toggle('rotate');
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', function(event) {
                if (!userDropdown.contains(event.target) && !userDropdownButton.contains(event.target)) {
                    userDropdown.classList.remove('show');
                    dropdownArrow.classList.remove('rotate');
                }
            });

            // Close dropdown when clicking on a dropdown item
            userDropdown.querySelectorAll('a, button').forEach(item => {
                item.addEventListener('click', function() {
                    userDropdown.classList.remove('show');
                    dropdownArrow.classList.remove('rotate');
                });
            });
        }

        // Favorite button functionality
        document.querySelectorAll('.favorite-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                const heartIcon = this.querySelector('i');
                
                if (heartIcon.classList.contains('far')) {
                    heartIcon.classList.remove('far');
                    heartIcon.classList.add('fas', 'text-red-500');
                    alert('Added to favorites!');
                } else {
                    heartIcon.classList.remove('fas', 'text-red-500');
                    heartIcon.classList.add('far');
                    alert('Removed from favorites!');
                }
            });
        });

        // Search functionality
        const searchInput = document.querySelector('input[type="text"]');
        const searchButton = document.querySelector('button.bg-gradient-to-r');
        
        if (searchButton && searchInput) {
            searchButton.addEventListener('click', function() {
                const searchTerm = searchInput.value.trim();
                if (searchTerm) {
                    alert(`Searching for: ${searchTerm}`);
                    // In real implementation, you would redirect to search results page
                    // window.location.href = `/recipes?search=${encodeURIComponent(searchTerm)}`;
                }
            });

            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    const searchTerm = searchInput.value.trim();
                    if (searchTerm) {
                        alert(`Searching for: ${searchTerm}`);
                        // In real implementation, you would redirect to search results page
                        // window.location.href = `/recipes?search=${encodeURIComponent(searchTerm)}`;
                    }
                }
            });
        }

        // Category Recipes Functionality
        function showCategoryRecipes(category) {
            // Hide all category recipes containers
            document.querySelectorAll('.category-recipes-container').forEach(container => {
                container.classList.remove('active');
            });
            
            // Show selected category recipes
            const selectedContainer = document.getElementById(`${category}-recipes`);
            if (selectedContainer) {
                selectedContainer.classList.add('active');
                
                // Scroll to the selected category recipes
                selectedContainer.scrollIntoView({ behavior: 'smooth' });
            }
        }
        
        function hideCategoryRecipes() {
            // Hide all category recipes containers
            document.querySelectorAll('.category-recipes-container').forEach(container => {
                container.classList.remove('active');
            });
        }

        // Add some interactive animations
        document.addEventListener('DOMContentLoaded', function() {
            // Animate statistics counter (simplified version)
            const stats = document.querySelectorAll('.bg-white p-6 .text-4xl');
            stats.forEach(stat => {
                const target = parseInt(stat.textContent);
                let current = 0;
                const increment = target / 50;
                
                const updateCount = () => {
                    if (current < target) {
                        current += increment;
                        stat.textContent = Math.floor(current) + '+';
                        setTimeout(updateCount, 30);
                    } else {
                        stat.textContent = target + '+';
                    }
                };
                
                // Start animation when element is in viewport
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            updateCount();
                            observer.unobserve(entry.target);
                        }
                    });
                });
                
                observer.observe(stat.closest('.bg-white'));
            });
        });
    </script>
</body>
</html>