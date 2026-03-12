<!DOCTYPE html>
<html>
<head>
    <title>Insert Page</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="grid md:grid-cols-2 gap-8 p-8 min-h-screen bg-gray-50">
    <!-- Left side - Title -->
    <h2 class="text-6xl font-bold text-[#3e4095] self-center">Geekhub <br> Staff Database</h2>
    
    <!-- Right side - Form -->
    <div class="bg-white rounded-2xl shadow-lg p-8 border border-gray-100">
        <form action="insert.php" method="POST" class="space-y-6">
            <!-- First Name -->
            <div class="space-y-1">
                <label class="block text-sm font-medium text-gray-700">First Name</label>
                <input 
                    name="first_name" 
                    required 
                    type="text" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#3e4095] focus:border-transparent transition duration-200"
                    placeholder="Enter first name"
                >
            </div>

            <!-- Last Name -->
            <div class="space-y-1">
                <label class="block text-sm font-medium text-gray-700">Last Name</label>
                <input 
                    name="last_name" 
                    required 
                    type="text" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#3e4095] focus:border-transparent transition duration-200"
                    placeholder="Enter last name"
                >
            </div>

            <!-- Gender -->
            <div class="space-y-2">
                <span class="block text-sm font-medium text-gray-700">Gender</span>
                <div class="flex gap-6">
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="radio" name="gender" value="male" required class="w-4 h-4 text-[#3e4095] focus:ring-[#3e4095]">
                        <span class="text-gray-700">Male</span>
                    </label>
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="radio" name="gender" value="female" required class="w-4 h-4 text-[#3e4095] focus:ring-[#3e4095]">
                        <span class="text-gray-700">Female</span>
                    </label>
                </div>
            </div>

            <!-- Email -->
            <div class="space-y-1">
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input 
                    name="email" 
                    required 
                    type="email" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#3e4095] focus:border-transparent transition duration-200"
                    placeholder="Enter email address"
                >
            </div>
            
            <!-- Position -->
              <div class="space-y-1">
                <label class="block text-sm font-medium text-gray-700">Position</label>
                <input 
                    name="position" 
                    required 
                    type="text" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#3e4095] focus:border-transparent transition duration-200"
                    placeholder="Enter position"
                >
            </div>

            <!-- Country -->
            <div class="space-y-1">
                <label class="block text-sm font-medium text-gray-700">Country</label>
                <input 
                    name="country" 
                    required 
                    type="text" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#3e4095] focus:border-transparent transition duration-200"
                    placeholder="Enter country"
                >
            </div>

            <!-- Address -->
            <div class="space-y-1">
                <label class="block text-sm font-medium text-gray-700">Address</label>
                <textarea 
                    name="address" 
                    required 
                    rows="3"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#3e4095] focus:border-transparent transition duration-200 resize-none"
                    placeholder="Enter address"
                ></textarea>
            </div>

            <!-- Submit Button -->
            <button 
                type="submit"
                class="w-full bg-[#3e4095] text-white py-2 px-4 rounded-lg hover:bg-[#2e2f7a] transition duration-200 font-medium focus:outline-none focus:ring-2 focus:ring-[#3e4095] focus:ring-offset-2"
            >
                Submit
            </button>
        </form>
    </div>
</body>
</html>