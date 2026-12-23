{{-- Signature divider: sits on the seam between two sections, adds no height --}}
<div class="sd" aria-hidden="true">
    <div class="sd__row">
        <span class="sd__line"></span>
        <span class="sd__dot"></span>
        <span class="sd__gem"><i class="fa-solid fa-graduation-cap"></i></span>
        <span class="sd__dot"></span>
        <span class="sd__line sd__line--end"></span>
    </div>
</div>

@once
    <style>
        .sd { position: relative; height: 0; z-index: 5; pointer-events: none; }
        .sd__row { position: absolute; inset-inline: 0; top: -24px; height: 48px; display: flex; align-items: center; gap: 14px; direction: ltr; max-width: 1180px; margin-inline: auto; padding-inline: 16px; box-sizing: border-box; }
        .sd__line { position: relative; flex: 1; min-width: 0; height: 1px; overflow: hidden; background: linear-gradient(90deg, transparent, rgba(34, 211, 238, .5) 45%, #f5d27a); }
        .sd__line--end { background: linear-gradient(90deg, #f5d27a, rgba(236, 72, 153, .5) 55%, transparent); }
        .sd__line::after { content: ""; position: absolute; inset: 0; background: linear-gradient(90deg, transparent 40%, #fff 50%, transparent 60%); transform: translateX(-100%); animation: sdGlint 6s ease-in-out infinite; }
        .sd__line--end::after { animation-delay: 1.2s; }
        @keyframes sdGlint { 45%, 100% { transform: translateX(100%); } }
        .sd__dot { flex: 0 0 auto; width: 6px; height: 6px; transform: rotate(45deg); background: #f5d27a; box-shadow: 0 0 10px #f5d27a; }
        .sd__gem { flex: 0 0 auto; display: grid; place-items: center; width: 34px; height: 34px; transform: rotate(45deg); border: 1px solid #f5d27a; border-radius: 9px; background: linear-gradient(135deg, #0e7490, #1e3a8a 50%, #9d174d); box-shadow: 0 0 0 4px #0a1433, 0 0 0 5px rgba(245, 210, 122, .35), 0 0 26px rgba(99, 102, 241, .7); }
        .sd__gem i { transform: rotate(-45deg); color: #fde6a8; font-size: .95rem; }
        @media (prefers-reduced-motion: reduce) { .sd__line::after { animation: none; } }
    </style>
@endonce