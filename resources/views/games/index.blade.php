<x-app>
    <x-slot:title>
        My Games
    </x-slot:title>

    <div class="w-full flex justify-between pb-8">
        <div>
            <p class="text-2xl font-bold">My Games</p>
        </div>
        <div>
            <button class="btn btn-success text-white"><a href="{{ route('games.create') }}">Create New Game</a></button>
        </div>
    </div>

    <div class="overflow-x-auto rounded-box border border-base-content/5 bg-base-100 w-full">
        <table class="table table-zebra w-full">
            <!-- head -->
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Name</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>

                @forelse ($games as $id => $game)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $game['name'] }}</td>
                        <td colspan="8">
                            <button class="btn btn-info text-white">
                                <a href="{{ route('games.show', compact('id')) }}">View</a>
                            </button>
                            <button class="btn btn-error text-white">
                                Delete
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">No games available.</td>
                    </tr>
                @endforelse
        </table>
    </div>

</x-app>
