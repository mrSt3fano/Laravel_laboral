<div>
    <div class="relative mb-6 w-full">
        <flux:subheading size="lg" class="mb-6">{{ __('Suba aquí su CV y la IA de Google se encarga del resto') }}</flux:subheading>
        <flux:separator variant="subtle" />
    </div>

    <div>
            <form wire:submit.prevent="submit">
                <div class="flex flex-col">
                    <label for="prompt" class="block text-sm font-medium text-gray-700">Prompt</label>
                    <textarea
                        id="prompt"
                        wire:model="prompt"
                        rows="3"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    ></textarea>
                </div>

                <button
                    type="submit"
                    class="mt-4 inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150"
                >
                    Submit
                </button>
            </form>
    </div>

@if ($answer)
    <div>
        {{ $answer }}
    </div>
@endif


</div>
