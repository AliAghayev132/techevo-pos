<li class="item {{ $item['type'] }}">
    @if ($item['type'] === 'directory')
        <div class="directory-name">
            <span class="toggle">▶</span>
            <strong>{{ $item['name'] }}</strong>
        </div>
        <ul class="nested">
            @foreach ($item['contents'] as $child)
                @include('pages.backups.item', ['item' => $child])
            @endforeach
        </ul>
    @else
        <div class="file-name">
            <a href="{{ $item['path'] }}" download>{{ $item['name'] }}</a>
        </div>
    @endif
</li>
