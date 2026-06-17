@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Welcome Section -->
    <div class="bg-blue-500 rounded-lg shadow-lg p-6 text-white">
        <h1 class="text-3xl font-bold mb-2">សួស្តី! {{ auth()->user()->name }}</h1>
        <p class="text-lg opacity-90">
            អ្នកបានចូលជា 
            <span class="font-bold bg-white/20 px-3 py-1 rounded-full">
                {{ ucfirst(auth()->user()->role ?? 'User') }}
            </span>
        </p>
    </div>

    <!-- Quick Navigation Buttons -->
    {{-- <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- Dashboard Button -->
        <a href="{{ route('dashboard') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-all duration-200 flex items-center justify-between group">
            <div class="flex items-center space-x-4">
                <div class="bg-blue-100 rounded-full p-3 group-hover:bg-blue-200 transition-colors">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Dashboard</h3>
                    <p class="text-sm text-gray-500">ទិដ្ឋភាពទូទៅនៃប្រព័ន្ធ</p>
                </div>
            </div>
            <div class="text-blue-600 group-hover:translate-x-1 transition-transform">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </div>
        </a>

        <!-- Students Button -->
        <a href="{{ route('students.index') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-all duration-200 flex items-center justify-between group">
            <div class="flex items-center space-x-4">
                <div class="bg-green-100 rounded-full p-3 group-hover:bg-green-200 transition-colors">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Students</h3>
                    <p class="text-sm text-gray-500">គ្រប់គ្រងទិន្នន័យសិស្ស</p>
                </div>
            </div>
            <div class="text-green-600 group-hover:translate-x-1 transition-transform">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </div>
        </a>
    </div> --}}

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Students -->
        <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm uppercase font-semibold">សិស្សសរុប</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $totalStudents }}</p>
                    <p class="text-green-600 text-sm mt-2">
                        <span class="font-semibold">{{ $studentsThisMonth }}</span> នាក់ក្នុងខែនេះ
                    </p>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Active Students -->
        <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm uppercase font-semibold">សិស្សសកម្ម</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $activeStudents }}</p>
                    <p class="text-gray-600 text-sm mt-2">
                        {{ $totalStudents > 0 ? round(($activeStudents / $totalStudents) * 100, 1) : 0 }}% នៃសិស្សសរុប
                    </p>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- New Students (7 days) -->
        <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm uppercase font-semibold">សិស្សថ្មី (7ថ្ងៃ)</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $studentsLast7Days }}</p>
                    <p class="text-purple-600 text-sm mt-2">
                        បានចុះឈ្មោះថ្មីៗ
                    </p>
                </div>
                <div class="bg-purple-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Gender Distribution Summary -->
        <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm uppercase font-semibold">ការចែកចាយភេទ</p>
                    <p class="text-sm mt-2">
                        <span class="text-blue-600 font-semibold">ប្រុស: {{ $maleStudents }}</span><br>
                        <span class="text-pink-600 font-semibold">ស្រី: {{ $femaleStudents }}</span><br>
                        <span class="text-gray-600 font-semibold">ផ្សេងៗ: {{ $otherStudents }}</span>
                    </p>
                </div>
                <div class="bg-yellow-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Monthly Student Chart -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">ស្ថិតិសិស្សប្រចាំខែ</h3>
            <canvas id="monthlyChart" height="250"></canvas>
        </div>

        <!-- Gender Distribution Chart -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">សមាមាត្រភេទ</h3>
            <canvas id="genderChart" height="250"></canvas>
        </div>
    </div>

    <!-- Recent Students Table -->
    {{-- <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg font-bold text-gray-800">សិស្សថ្មីៗ</h3>
            <a href="{{ route('students.index') }}" class="text-blue-600 hover:text-blue-900 text-sm flex items-center">
                មើលទាំងអស់ 
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ឈ្មោះ</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">អ៊ីមែល</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ភេទ</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ចុះឈ្មោះកាលពី</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">សកម្មភាព</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($recentStudents as $student)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium">{{ $student->name }}</td>
                        <td class="px-6 py-4">{{ $student->email }}</td>
                        <td class="px-6 py-4">
                            @if($student->gender == 'male') 
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs">ប្រុស</span>
                            @elseif($student->gender == 'female') 
                                <span class="px-2 py-1 bg-pink-100 text-pink-800 rounded-full text-xs">ស្រី</span>
                            @else 
                                <span class="px-2 py-1 bg-gray-100 text-gray-800 rounded-full text-xs">ផ្សេងៗ</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">{{ $student->created_at->diffForHumans() }}</td>
                        <td class="px-6 py-4">
                            <a href="{{ route('students.show', $student) }}" class="text-blue-600 hover:text-blue-900">មើល</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">មិនមានទិន្នន័យសិស្សទេ</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div> --}}

    <!-- Quick Actions -->
    {{-- <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">សកម្មភាពរហ័ស</h3>
        <div class="flex flex-wrap gap-4">
            <button onclick="openModal()" class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600 transition-colors flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                បន្ថែមសិស្សថ្មី
            </button>
            <a href="{{ route('students.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition-colors flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
                គ្រប់គ្រងសិស្ស
            </a>
        </div>
    </div> --}}
</div>

<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Monthly Statistics Chart
    const monthlyCtx = document.getElementById('monthlyChart')?.getContext('2d');
    if (monthlyCtx) {
        new Chart(monthlyCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode(array_column($monthlyStats, 'month')) !!},
                datasets: [{
                    label: 'ចំនួនសិស្សថ្មី',
                    data: {!! json_encode(array_column($monthlyStats, 'count')) !!},
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                }
            }
        });
    }

    // Gender Distribution Chart
    const genderCtx = document.getElementById('genderChart')?.getContext('2d');
    if (genderCtx) {
        new Chart(genderCtx, {
            type: 'doughnut',
            data: {
                labels: ['ប្រុស', 'ស្រី', 'ផ្សេងៗ'],
                datasets: [{
                    data: [{{ $maleStudents }}, {{ $femaleStudents }}, {{ $otherStudents }}],
                    backgroundColor: [
                        'rgb(59, 130, 246)',
                        'rgb(236, 72, 153)',
                        'rgb(107, 114, 128)'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                }
            }
        });
    }
</script>
@endsection