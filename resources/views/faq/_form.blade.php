<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Question</label>
    <input type="text" name="question" value="{{ old('question', $faq->question ?? '') }}"
        class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-400"
        placeholder="Ex: Quels sont vos horaires ?" required>
    @error('question') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Réponse</label>
    <textarea name="answer" rows="4"
        class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-400"
        placeholder="Ex: Nous sommes ouverts du lundi au samedi de 9h à 20h." required>{{ old('answer', $faq->answer ?? '') }}</textarea>
    @error('answer') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
</div>

<div class="flex items-center gap-2">
    <input type="checkbox" name="active" id="active" value="1"
        {{ old('active', $faq->active ?? true) ? 'checked' : '' }}>
    <label for="active" class="text-sm text-gray-700">Actif</label>
</div>
