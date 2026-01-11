@extends('layout')

@section('content')
<div class="max-w-6xl mx-auto p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Gadget Shop</h1>
        <a href="{{ route('gadgets.create') }}" 
           class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-200 shadow-md">
           + Add New Gadget
        </a>
    </div>

    @if ($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded shadow-sm">
            <div class="flex">
                <div class="ml-3">
                    <p class="text-sm text-red-700 font-bold">Please correct the following errors:</p>
                    <ul class="mt-1 list-disc list-inside text-sm text-red-600">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <div class="bg-white shadow-md rounded-lg overflow-hidden border border-gray-200 p-6">
        <form action="{{ route('gadgets.store') }}" method="POST" class="space-y-5">
            @csrf

            <!-- Model Name -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Gadget Model Name</label>
                <input type="text" name="name" value="{{ old('name') }}" 
                       placeholder="e.g. iPhone 15 Pro"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-150">
            </div>

            <!-- Type -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Gadget Type</label>
                <select name="type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-150">
                    <option value="">-- Select Type --</option>
                    <option value="Phone" {{ old('type') == 'Phone' ? 'selected' : '' }}>Phone</option>
                    <option value="Laptop" {{ old('type') == 'Laptop' ? 'selected' : '' }}>Laptop</option>
                    <option value="Tablet" {{ old('type') == 'Tablet' ? 'selected' : '' }}>Tablet</option>
                    <option value="Other" {{ old('type') == 'Other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>

            <!-- Brand -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Brand</label>
                <input type="text" name="brand" value="{{ old('brand') }}" 
                       placeholder="e.g. Apple"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-150">
            </div>

            <!-- Price -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Price ($)</label>
                <div class="relative">
                    <span class="absolute left-3 top-2 text-gray-500 font-medium">$</span>
                    <input type="number" step="0.01" name="price" value="{{ old('price') }}" 
                           placeholder="0.00"
                           class="w-full pl-8 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-150">
                </div>
            </div>

            <!-- Available -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Available</label>
                <select name="available" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-150">
                    <option value="1" {{ old('available') == '1' ? 'selected' : '' }}>Available</option>
                    <option value="0" {{ old('available') == '0' ? 'selected' : '' }}>Not Available</option>
                </select>
            </div>

            <div class="pt-4">
                <button type="submit" 
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg shadow-md transition duration-200 transform active:scale-[0.98]">
                    Save Gadget to Inventory
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
