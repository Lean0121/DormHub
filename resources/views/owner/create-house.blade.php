<x-app-layout>
    <nav class="bg-white border-b-4 border-orange-500 p-4">
        <div class="max-w-7xl mx-auto flex justify-between">
            <span class="font-bold text-orange-600">DormHub: Register Your Property</span>
            <a href="{{ route('owner.dashboard') }}" class="text-gray-500 hover:text-orange-500">Back to Dashboard</a>
        </div>
    </nav>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-orange-200">
                <div class="p-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6 border-b-2 border-orange-100 pb-2">Boarding House Details</h2>
                    
                    <form action="{{ route('owner.house.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Boarding House Name</label>
                            <input type="text" name="name" required placeholder="e.g. Dancel's Boarding House"
                                   class="w-full border-gray-300 focus:border-orange-500 focus:ring-orange-500 rounded-md">
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Complete Address (Calapan City)</label>
                            <textarea name="address" rows="3" required placeholder="Street, Barangay, Calapan City"
                                      class="w-full border-gray-300 focus:border-orange-500 focus:ring-orange-500 rounded-md"></textarea>
                        </div>

                        <div class="mb-6">
                            <label class="block text-gray-700 font-bold mb-2">Description (Optional)</label>
                            <textarea name="description" rows="2" placeholder="Tell tenants about your place..."
                                      class="w-full border-gray-300 focus:border-orange-500 focus:ring-orange-500 rounded-md"></textarea>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 px-6 rounded shadow-lg transition duration-200 transform hover:scale-105">
                                Register My Boarding House
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>