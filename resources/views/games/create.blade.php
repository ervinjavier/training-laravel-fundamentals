<x-app>
    <x-slot:title>
        New Game
    </x-slot:title>
    <div class="w-full flex justify-between pb-8">
        <div>
            <p class="text-2xl font-bold">New Game</p>
        </div>
    </div>
    <form class="w-full " method="post" action="{{ route('games.store') }}">
        @csrf

        <div>
            <div class="card bg-base-100 w-full shrink-0 shadow-xl">
                <div class="card-body">
                    <fieldset class="fieldset">
                        <label class="text-xl font-bold" for="name">Name</label>
                        <input id="name" name="name" type="name" type="text" placeholder="Name here"
                            class="input w-full" value="{{ old('name') }}" required />
                        @error('name')
                            <div>{{ $message }}</div>
                        @enderror
                        <button type="submit" class="btn btn-success text-white">
                            Create New Game
                        </button>
                    </fieldset>
                </div>
            </div>
        </div>
    </form>
</x-app>
