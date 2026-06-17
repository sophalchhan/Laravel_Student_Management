<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Student Management System')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        .modal-enter {
            animation: modalFadeIn 0.3s ease-out;
        }
        
        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        body.modal-open {
            overflow: hidden;
        }
        
        .sidebar-scroll {
            overflow-y: auto;
            scrollbar-width: thin;
        }
        
        .sidebar-scroll::-webkit-scrollbar {
            width: 5px;
        }
        
        .sidebar-scroll::-webkit-scrollbar-track {
            background: #1e293b;
        }
        
        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: #475569;
            border-radius: 3px;
        }
        
        .sidebar-scroll::-webkit-scrollbar-thumb:hover {
            background: #64748b;
        }

        /* Active sidebar link */
        .sidebar-link-active {
            background: rgba(59, 130, 246, 0.2);
            border-left: 4px solid #3b82f6;
        }

        .sidebar-link {
            transition: all 0.2s ease;
        }

        .sidebar-link:hover {
            background: rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar - Left Side -->
        <aside class="w-64 bg-gradient-to-b from-blue-900 to-blue-800 text-white flex flex-col shadow-2xl">
            <!-- Logo -->
            <div class="p-6 border-b border-blue-700">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold">Student MS</h1>
                        <p class="text-xs text-blue-300">Management System</p>
                    </div>
                </div>
            </div>
            
            <!-- Navigation Menu -->
            <nav class="flex-1 py-6 sidebar-scroll">
                <div class="px-3 space-y-1">
                    <!-- Dashboard -->
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-all duration-200 sidebar-link {{ request()->routeIs('dashboard') ? 'sidebar-link-active' : 'hover:bg-blue-700' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        <span>Dashboard</span>
                    </a>
                    
                    <!-- Students -->
                    <a href="{{ route('students.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-all duration-200 sidebar-link {{ request()->routeIs('students.*') ? 'sidebar-link-active' : 'hover:bg-blue-700' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                        <span>Students</span>
                    </a>

                    {{-- លុបប៊ូតុង Add Student ចេញ --}}
                    {{-- 
                    <button onclick="openModal()" class="w-full flex items-center space-x-3 px-4 py-3 rounded-lg transition-all duration-200 sidebar-link hover:bg-blue-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        <span>Add Student</span>
                    </button>
                    --}}

                    @if(Auth::user()->isAdmin())
                    <!-- Admin Menu -->
                    <div class="pt-4 mt-4 border-t border-blue-700">
                        <p class="px-4 text-xs text-blue-300 uppercase tracking-wider">Admin</p>
                        <a href="{{ route('admin.users.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-all duration-200 sidebar-link hover:bg-blue-700">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                            <span>Manage Users</span>
                        </a>
                    </div>
                    @endif
                </div>
            </nav>
            
            <!-- Footer / User Info -->
            <div class="p-4 border-t border-blue-700">
                <div class="flex items-center space-x-3">
                    <div class="w-9 h-9 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold text-sm">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium truncate">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-blue-300 truncate">{{ Auth::user()->email }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-blue-300 hover:text-white transition-colors" title="Logout">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>
        
        <!-- Main Content - Right Side -->
        <main class="flex-1 overflow-y-auto bg-gray-100">
            <!-- Top Header -->
            <div class="bg-white shadow-sm sticky top-0 z-10">
                <div class="px-8 py-4 flex justify-between items-center">
                    <div>
                        <h2 class="text-2xl font-semibold text-gray-800">
                            @yield('page-title', 'Dashboard')
                        </h2>
                        <p class="text-sm text-gray-500 mt-0.5">
                            @yield('page-subtitle', 'Overview of your system')
                        </p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <!-- Date/Time -->
                        <div class="text-sm text-gray-500 hidden md:block">
                            {{ now()->format('l, d F Y') }}
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Page Content -->
            <div class="px-8 py-6">
                @if(session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-4">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            {{ session('success') }}
                        </div>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded mb-4">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            {{ session('error') }}
                        </div>
                    </div>
                @endif
                
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Modal -->
    <div id="studentModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-lg bg-white modal-enter">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-900">Add New Student</h3>
                <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <form id="studentForm" action="{{ route('students.store') }}" method="POST">
                @csrf
                
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <p id="nameError" class="text-red-500 text-sm mt-1 hidden"></p>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" id="email" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <p id="emailError" class="text-red-500 text-sm mt-1 hidden"></p>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Phone Number</label>
                    <input type="text" name="phone" id="phone" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Address</label>
                    <textarea name="address" id="address" rows="3" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Date of Birth</label>
                    <input type="date" name="date_of_birth" id="date_of_birth" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Gender <span class="text-red-500">*</span></label>
                    <select name="gender" id="gender" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                
                <div class="flex justify-end space-x-2">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">Save</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Open modal
        function openModal() {
            const modal = document.getElementById('studentModal');
            modal.classList.remove('hidden');
            document.body.classList.add('modal-open');
            resetForm();
        }
        
        // Close modal
        function closeModal() {
            const modal = document.getElementById('studentModal');
            modal.classList.add('hidden');
            document.body.classList.remove('modal-open');
            resetForm();
        }
        
        // Reset form and errors
        function resetForm() {
            document.getElementById('studentForm').reset();
            document.getElementById('nameError').classList.add('hidden');
            document.getElementById('emailError').classList.add('hidden');
            document.getElementById('name').classList.remove('border-red-500');
            document.getElementById('email').classList.remove('border-red-500');
        }
        
        // Escape HTML to prevent XSS
        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
        
        // Show success message
        function showSuccessMessage(message) {
            const successDiv = document.createElement('div');
            successDiv.className = 'bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-4';
            successDiv.innerHTML = `<div class="flex items-center"><svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>${message}</div>`;
            const container = document.querySelector('main .px-8.py-6');
            container.insertBefore(successDiv, container.firstChild);
            
            setTimeout(() => {
                successDiv.remove();
            }, 3000);
        }
        
        // Add new student to table
        function addStudentToTable(student) {
            const tbody = document.querySelector('table tbody');
            if (!tbody) return;
            
            const newRow = document.createElement('tr');
            
            const noDataRow = tbody.querySelector('td[colspan="6"]');
            if (noDataRow) {
                tbody.innerHTML = '';
            }
            
            newRow.innerHTML = `
                <td class="px-6 py-4">${student.id}</td>
                <td class="px-6 py-4 font-medium">${escapeHtml(student.name)}</td>
                <td class="px-6 py-4">${escapeHtml(student.email)}</td>
                <td class="px-6 py-4">${student.phone || '-'}</td>
                <td class="px-6 py-4">${student.gender === 'male' ? 'Male' : (student.gender === 'female' ? 'Female' : 'Other')}</td>
                <td class="px-6 py-4 space-x-2">
                    <a href="/students/${student.id}" class="text-blue-600 hover:text-blue-900">View</a>
                    <a href="/students/${student.id}/edit" class="text-yellow-600 hover:text-yellow-900">Edit</a>
                    <form action="/students/${student.id}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this student?')">
                        <input type="hidden" name="_token" value="${document.querySelector('meta[name=\"csrf-token\"]').content}">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                    </form>
                </td>
            `;
            
            tbody.insertBefore(newRow, tbody.firstChild);
        }
        
        // Handle form submission with AJAX
        document.getElementById('studentForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    addStudentToTable(data.student);
                    closeModal();
                    showSuccessMessage(data.message);
                } else if (data.errors) {
                    if (data.errors.name) {
                        document.getElementById('nameError').textContent = data.errors.name[0];
                        document.getElementById('nameError').classList.remove('hidden');
                        document.getElementById('name').classList.add('border-red-500');
                    }
                    if (data.errors.email) {
                        document.getElementById('emailError').textContent = data.errors.email[0];
                        document.getElementById('emailError').classList.remove('hidden');
                        document.getElementById('email').classList.add('border-red-500');
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Something went wrong! Please try again.');
            });
        });
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('studentModal');
            if (event.target === modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>