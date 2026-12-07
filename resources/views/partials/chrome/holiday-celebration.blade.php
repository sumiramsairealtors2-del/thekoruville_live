<div class="holiday-celebration" aria-hidden="true" hidden>
    @if ($newYear)
        @foreach ([
            ['x' => 14, 'y' => 28, 'delay' => 0],
            ['x' => 86, 'y' => 38, 'delay' => 5],
        ] as $burst)
            <div class="holiday-firework" style="--x: {{ $burst['x'] }}%; --y: {{ $burst['y'] }}%; --delay: {{ $burst['delay'] }}s">
                @for ($spark = 0; $spark < 10; $spark++)
                    <span class="holiday-firework__spark" style="--angle: {{ $spark * 36 }}deg"></span>
                @endfor
            </div>
        @endforeach
    @else
        @foreach ([
            ['x' => 8, 'y' => 27, 'delay' => -2],
            ['x' => 18, 'y' => 65, 'delay' => -5],
            ['x' => 86, 'y' => 23, 'delay' => -4],
            ['x' => 93, 'y' => 56, 'delay' => -7],
            ['x' => 78, 'y' => 78, 'delay' => -1],
        ] as $star)
            <span class="holiday-twinkle" style="--x: {{ $star['x'] }}%; --y: {{ $star['y'] }}%; --delay: {{ $star['delay'] }}s"></span>
        @endforeach
    @endif
</div>
