@extends('layouts.app')

@section('title', 'Edit Student Data')
@section('page-title', 'Edit Student')


@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <h2 class="text-2xl font-bold mb-6">Edit Student: {{ $student->name }}</h2>

    <form action="{{ route('students.update', $student) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Name <span class="text-red-500">*</span></label>
            <input type="text" name="name" value="{{ old('name', $student->name) }}" class="w-full px-3 py-2 border rounded-lg @error('name') border-red-500 @enderror">
            @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-2">E-mail <span class="text-red-500">*</span></label>
            <input type="email" name="email" value="{{ old('email', $student->email) }}" class="w-full px-3 py-2 border rounded-lg @error('email') border-red-500 @enderror">
            @error('email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Phone Number</label>
            <input type="text" name="phone" value="{{ old('phone', $student->phone) }}" class="w-full px-3 py-2 border rounded-lg">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Address</label>
            <textarea name="address" rows="3" class="w-full px-3 py-2 border rounded-lg">{{ old('address', $student->address) }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-2">DOB</label>
            <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $student->date_of_birth ? $student->date_of_birth->format('Y-m-d') : '') }}" class="w-full px-3 py-2 border rounded-lg">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Gender <span class="text-red-500">*</span></label>
            <select name="gender" class="w-full px-3 py-2 border rounded-lg">
                <option value="male" {{ old('gender', $student->gender) == 'male' ? 'selected' : '' }}>Male</option>
                <option value="female" {{ old('gender', $student->gender) == 'female' ? 'selected' : '' }}>Female</option>
                <option value="other" {{ old('gender', $student->gender) == 'other' ? 'selected' : '' }}>Other</option>
            </select>
        </div>

        <div class="flex justify-end space-x-2">
            <a href="{{ route('students.index') }}" class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600">Update</button>
        </div>
    </form>
</div>
@endsection