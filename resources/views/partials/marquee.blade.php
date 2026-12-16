        @if ($skills->isNotEmpty())
        <!-- Skills ticker -->
        <div class="marquee" aria-hidden="true">
            <div class="marquee-track">
                @for ($copy = 0; $copy < 2; $copy++)
                    <div class="marquee-group">
                        @foreach ($skills as $skill)
                            <span>{{ $skill->name }}</span>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>
        @endif
