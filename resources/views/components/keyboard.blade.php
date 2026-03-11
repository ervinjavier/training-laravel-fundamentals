<div class="w-full">
    @foreach ($keygroups as $keys)
        <div class="w-full p-2 text-center" >
            @foreach ($keys as $key)
                <button class="btn btn-xl mx-2" type="submit" name="guess" value="{{ $key }}"
                    @disabled(is_array($disabledKeys) ? in_array($key, $disabledKeys) : $disabledKeys)>
                    {{ $key }}
                </button>
            @endforeach
        </div>
    @endforeach
</div>
