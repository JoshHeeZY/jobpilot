<div class="py-8">
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl font-semibold text-gray-900">My CV</h1>
        <p class="mt-1 text-sm text-gray-500">
            Paste your CV here once. JobPilot compares it with each job description you add, so you can see
            how well you match and which skills to highlight.
        </p>

        <form wire:submit="save" class="mt-6 rounded-lg bg-white p-6 shadow-sm">
            <x-input-label for="cvText" value="CV text" />
            <textarea id="cvText" wire:model="cvText" wire:keydown="$set('saved', false)" rows="18"
                      placeholder="Copy everything from your CV (skills, experience, projects, education) and paste it here…"
                      class="mt-1 block w-full rounded-md border-gray-300 font-mono text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
            <x-input-error :messages="$errors->get('cvText')" class="mt-1" />

            <div class="mt-4 flex items-center gap-4">
                <x-primary-button>Save CV</x-primary-button>
                @if ($saved)
                    <span class="text-sm text-emerald-600">Saved ✓</span>
                @endif
            </div>
        </form>

        <p class="mt-4 text-xs text-gray-400">
            Your CV is only visible to you and is never shared.
        </p>
    </div>
</div>
