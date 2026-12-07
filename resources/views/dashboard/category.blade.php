<x-app-layout>
    <div class="max-w-7xl mx-auto p-6">
        <h2 class="text-2xl font-bold mb-6">
            {{ $category }} Leads & Contacts
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Contacts --}}
            <div class="bg-white shadow rounded-lg p-4">
                <h3 class="text-lg font-semibold text-gray-700 mb-3">Contacts</h3>
                @if($contacts->count())
                    <ul class="space-y-2">
                        @foreach($contacts as $contact)
                            <li class="p-2 border rounded hover:bg-gray-50">
                                <div class="flex justify-between">
                                    <span class="font-medium">{{ $contact->name }}</span>
                                    <span class="text-xs text-gray-500">Contact</span>
                                </div>
                                <div class="text-xs text-gray-500">
                                    Status: {{ optional($contact->latestFollowUp)->status }}
                                </div>
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-4">{{ $contacts->links() }}</div>
                @else
                    <p class="text-sm text-gray-500">No {{ $category }} contacts found.</p>
                @endif
            </div>

            {{-- Leads --}}
            <div class="bg-white shadow rounded-lg p-4">
                <h3 class="text-lg font-semibold text-gray-700 mb-3">Leads</h3>
                @if($leads->count())
                    <ul class="space-y-2">
                        @foreach($leads as $lead)
                            <li class="p-2 border rounded hover:bg-gray-50">
                                <div class="flex justify-between">
                                    <span class="font-medium">{{ $lead->name }}</span>
                                    <span class="text-xs text-gray-500">Lead</span>
                                </div>
                                <div class="text-xs text-gray-500">
                                    Status: {{ optional($lead->latestFollowUp)->status }}
                                </div>
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-4">{{ $leads->links() }}</div>
                @else
                    <p class="text-sm text-gray-500">No {{ $category }} leads found.</p>
                @endif
            </div>
        </div>

        <div class="mt-6">
            <a href="{{ route('dashboard.user') }}" 
               class="inline-block text-sm text-blue-600 font-medium hover:underline">
               ← Back to Dashboard
            </a>
        </div>
    </div>
</x-app-layout>
