<x-app>
    <x-slot:title>
        {{ ucwords(str_replace('_', ' ', $challenge->category)) }}
    </x-slot:title>

    <h1>{{ $name }}</h1>
    <div>
        <p class="text-right">
            <span class='text-2xl '>Remaining Lives:</span>
            @for ($i = 0; $i < $challenge->lives; $i++)
                <span class="text-red-500 text-5xl">♥</span>
            @endfor

        </p>
    </div>
    <div class="font-bold text-center text-3xl mt-12">
        Category: {{ ucwords(str_replace('_', ' ', $challenge->category)) }}
    </div>
    <div class="text-center font-bold">
        <p class="text-center text-8xl mb-8">{{ $challenge }}</p>
        @if ($challenge->isCompleted())
            <div class="text-2xl">Congratulations!</div>
        @elseif ($challenge->isFailed())
            <div>You failed! The word we are looking for is <br> <span class="text-2xl">{{ $challenge->word }}</span>
            </div>
        @endif
    </div>
    <br />
    <div class="my-3">
        <form method="post" action="{{ route('games.update', compact('id')) }}">
            @method('put')
            @csrf

            @error('guess')
                <div>{{ $message }}</div>
            @enderror
            <x-keyboard :disabled-keys="$disabledKeys" />

            @if (!$challenge->isOver())
                <div class="text-center pt-8">
                    <button class="btn btn-neutral btn-lg" type="submit" name="skip" value=true>
                        Skip Challenge
                    </button>
                </div>
            @else
                <div class="text-center pt-8">
                    <button class="btn btn-neutral btn-lg" type="submit" name="skip" value=true>
                        <a href="{{ route('games.show', compact('id')) }}">Next Challenge</a>
                    </button>
                </div>
            @endif
        </form>
    </div>
</x-app>
