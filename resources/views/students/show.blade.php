@extends('layouts.app')

@section('title', 'students_detail')
@section('page-title', 'Student Information')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <h2 class="text-2xl font-bold mb-6">Student Detail</h2>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <p class="text-gray-600">ID:</p>
            <p class="font-semibold">{{ $student->id }}</p>
        </div>
        <div>
            <p class="text-gray-600">Name:</p>
            <p class="font-semibold">{{ $student->name }}</p>
        </div>
        <div>
            <p class="text-gray-600">E-mail:</p>
            <p class="font-semibold">{{ $student->email }}</p>
        </div>
        <div>
            <p class="text-gray-600">Phone:</p>
            <p class="font-semibold">{{ $student->phone ?? '-' }}</p>
        </div>
        <div>
            <p class="text-gray-600">Address:</p>
            <p class="font-semibold">{{ $student->address ?? '-' }}</p>
        </div>
        <div>
            <p class="text-gray-600">DOB:</p>
            <p class="font-semibold">{{ $student->date_of_birth ? $student->date_of_birth->format('d/m/Y') : '-' }}</p>
        </div>
        <div>
            <p class="text-gray-600">Gender:</p>
            <p class="font-semibold">
                @if($student->gender == 'male') Male
                @elseif($student->gender == 'female') Female
                @else Other @endif
            </p>
        </div>
        <div>
            <p class="text-gray-600">Created:</p>
            <p class="font-semibold">{{ $student->created_at->format('d/m/Y H:i') }}</p>
        </div>
    </div>

    <div class="mt-6 flex justify-end space-x-2">
        <a href="{{ route('students.index') }}" class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400">Back</a>
        <a href="{{ route('students.edit', $student) }}" class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600">Edit</a>
    </div>
</div>
@endsection