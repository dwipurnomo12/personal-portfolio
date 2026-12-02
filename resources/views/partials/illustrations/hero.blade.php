{{-- Developer workspace illustration. Colors come from CSS variables so it follows light/dark mode. --}}
<svg class="illus" viewBox="0 0 520 460" fill="none" xmlns="http://www.w3.org/2000/svg" role="img"
    aria-labelledby="heroIllusTitle">
    <title id="heroIllusTitle">Illustration of a code editor, a browser preview and performance metrics</title>

    <!-- soft backdrop -->
    <circle cx="270" cy="230" r="190" class="il-accent-soft" />
    <circle cx="270" cy="230" r="130" class="il-accent-soft" />

    <!-- browser window (back) -->
    <g class="il-float-slow">
        <rect x="190" y="40" width="290" height="210" rx="16" class="il-surface il-stroke" />
        <path d="M190 56c0-8.8 7.2-16 16-16h258c8.8 0 16 7.2 16 16v20H190V56Z" class="il-soft" />
        <circle cx="210" cy="58" r="5" class="il-dot-red" />
        <circle cx="226" cy="58" r="5" class="il-dot-yellow" />
        <circle cx="242" cy="58" r="5" class="il-dot-green" />
        <rect x="266" y="51" width="150" height="14" rx="7" class="il-surface" />
        <!-- page content -->
        <rect x="210" y="94" width="120" height="12" rx="6" class="il-text" />
        <rect x="210" y="114" width="90" height="8" rx="4" class="il-muted" />
        <rect x="210" y="132" width="64" height="20" rx="10" class="il-accent" />
        <rect x="350" y="92" width="110" height="70" rx="10" class="il-accent-soft" />
        <path d="M362 150l22-26 16 16 14-12 34 22H362Z" class="il-accent" opacity=".55" />
        <circle cx="436" cy="110" r="8" class="il-accent" opacity=".55" />
        <rect x="210" y="178" width="76" height="52" rx="10" class="il-soft" />
        <rect x="296" y="178" width="76" height="52" rx="10" class="il-soft" />
        <rect x="382" y="178" width="78" height="52" rx="10" class="il-soft" />
    </g>

    <!-- code editor (front) -->
    <g class="il-float">
        <rect x="40" y="150" width="300" height="220" rx="16" class="il-editor" />
        <circle cx="62" cy="172" r="5" class="il-dot-red" />
        <circle cx="78" cy="172" r="5" class="il-dot-yellow" />
        <circle cx="94" cy="172" r="5" class="il-dot-green" />
        <text x="300" y="176" text-anchor="end" class="il-code-label">web.php</text>

        <g font-family="ui-monospace, SFMono-Regular, Menlo, monospace" font-size="12">
            <text x="60" y="210" class="il-ln">1</text>
            <text x="80" y="210"><tspan class="il-kw">Route</tspan><tspan class="il-pl">::</tspan><tspan class="il-fn">get</tspan><tspan class="il-pl">(</tspan><tspan class="il-str">'/'</tspan><tspan class="il-pl">, ...);</tspan></text>
            <text x="60" y="232" class="il-ln">2</text>
            <text x="60" y="254" class="il-ln">3</text>
            <text x="80" y="254"><tspan class="il-kw">public function</tspan> <tspan class="il-fn">index</tspan><tspan class="il-pl">()</tspan></text>
            <text x="60" y="276" class="il-ln">4</text>
            <text x="80" y="276" class="il-pl">{</text>
            <text x="60" y="298" class="il-ln">5</text>
            <text x="98" y="298"><tspan class="il-kw">return</tspan> <tspan class="il-fn">view</tspan><tspan class="il-pl">(</tspan><tspan class="il-str">'index'</tspan><tspan class="il-pl">);</tspan></text>
            <text x="60" y="320" class="il-ln">6</text>
            <text x="80" y="320" class="il-pl">}</text>
            <text x="60" y="342" class="il-ln">7</text>
        </g>
        <rect x="80" y="333" width="2" height="13" class="il-caret" />
    </g>

    <!-- performance card -->
    <g class="il-float-fast">
        <rect x="350" y="290" width="150" height="104" rx="14" class="il-surface il-stroke il-shadow" />
        <text x="366" y="314" class="il-card-label">Performance</text>
        <text x="366" y="342" class="il-card-value">98</text>
        <path d="M366 378c14-4 22-14 34-12s18 8 30 0 22-20 38-24 16 2 16 2" class="il-line" />
        <circle cx="468" cy="330" r="16" class="il-ring-bg" />
        <circle cx="468" cy="330" r="16" class="il-ring" stroke-dasharray="98 100" pathLength="100"
            transform="rotate(-90 468 330)" />
    </g>

    <!-- tag badge -->
    <g class="il-float-fast">
        <rect x="14" y="96" width="76" height="40" rx="12" class="il-surface il-stroke il-shadow" />
        <path d="M40 108l-10 8 10 8M64 108l10 8-10 8M56 104l-8 24" class="il-accent-stroke" />
    </g>

    <!-- check badge -->
    <g class="il-float">
        <circle cx="168" cy="402" r="24" class="il-success" />
        <path d="M157 402l8 8 15-16" stroke="#fff" stroke-width="3.5" stroke-linecap="round"
            stroke-linejoin="round" />
    </g>

    <!-- sparkles -->
    <path d="M468 22l4 10 10 4-10 4-4 10-4-10-10-4 10-4 4-10Z" class="il-accent" opacity=".6" />
    <circle cx="150" cy="120" r="4" class="il-accent" opacity=".5" />
    <circle cx="500" cy="270" r="5" class="il-accent" opacity=".35" />
</svg>
