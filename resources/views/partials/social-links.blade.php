{{-- Usage: @include('partials.social-links', ['class' => 'social-links-lg']) --}}
@if (!empty($socialLinks) && $socialLinks->isNotEmpty())
    <ul class="social-links {{ $class ?? '' }}">
        @foreach ($socialLinks as $link)
            <li>
                <a href="{{ $link->href }}" @if ($link->platform !== 'email') target="_blank" rel="noopener me" @endif
                    aria-label="{{ $link->name }}" title="{{ $link->name }}">
                    <i class="{{ $link->icon }}" aria-hidden="true"></i>
                </a>
            </li>
        @endforeach
    </ul>
@endif
