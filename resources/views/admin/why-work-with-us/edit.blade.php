@extends('admin.layout')

@section('content')
<div class="p-6 max-w-5xl" x-data="whyUsForm(@js($cards))">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Why Work With Us</h1>
        <button type="button"
                @click="addCard()"
                class="px-4 py-2 text-sm font-semibold rounded-lg bg-emerald-600 text-white hover:bg-emerald-700 cursor-pointer">
            + Add Card
        </button>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 rounded-lg bg-green-100 text-green-800 text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-4 p-3 rounded-lg bg-red-100 text-red-800 text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.why-work-with-us.update') }}"
          method="POST"
          class="bg-white rounded-xl shadow border border-gray-200 p-6 space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Small Top Label</label>
                <input type="text"
                       name="section_label"
                       value="{{ old('section_label', $section->section_label) }}"
                       class="w-full border rounded-lg px-3.5 py-2.5 text-sm"
                       required>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Main Heading</label>
                <input type="text"
                       name="heading"
                       value="{{ old('heading', $section->heading) }}"
                       class="w-full border rounded-lg px-3.5 py-2.5 text-sm"
                       required>
            </div>
        </div>

        <div class="space-y-4">
            <h2 class="text-base font-bold text-gray-800">Feature Cards</h2>

            <template x-for="(card, index) in cards" :key="index">
                <div class="border border-gray-200 rounded-xl p-4 bg-gray-50 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-gray-500"
                              x-text="'Card #' + (index + 1)"></span>
                        <button type="button"
                                @click="removeCard(index)"
                                x-show="cards.length > 1"
                                class="text-xs font-semibold text-red-600 hover:text-red-800 cursor-pointer">
                            Remove
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Icon</label>
                            <select :name="'cards[' + index + '][icon]'"
                                    x-model="card.icon"
                                    class="w-full border rounded-lg px-3 py-2 text-sm bg-white">
                                <option value="award">Badge / Quality</option>
                                <option value="wrench">Tools / Installation</option>
                                <option value="tag">Price Tag</option>
                                <option value="headset">Support Headset</option>
                                <option value="shield">Shield / Safety</option>
                                <option value="clock">Clock / On-Time</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Card Title</label>
                            <input type="text"
                                   :name="'cards[' + index + '][title]'"
                                   x-model="card.title"
                                   class="w-full border rounded-lg px-3 py-2 text-sm bg-white"
                                   required>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Short Description</label>
                            <input type="text"
                                   :name="'cards[' + index + '][description]'"
                                   x-model="card.description"
                                   class="w-full border rounded-lg px-3 py-2 text-sm bg-white">
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <div class="pt-2">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-lg text-sm cursor-pointer">
                Save Section
            </button>
        </div>
    </form>
</div>

<script>
    function whyUsForm(initialCards) {
        return {
            cards: Array.isArray(initialCards) && initialCards.length ? initialCards : [
                { icon: 'award', title: '', description: '' }
            ],
            addCard() {
                this.cards.push({ icon: 'award', title: '', description: '' });
            },
            removeCard(idx) {
                if (this.cards.length > 1) {
                    this.cards.splice(idx, 1);
                }
            }
        };
    }
</script>
@endsection