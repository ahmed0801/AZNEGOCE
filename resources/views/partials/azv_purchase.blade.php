    <style>
    /* ───────── Achats : avancement de réception (préfixe azr-) ───────── */
    .azr{display:flex;flex-wrap:wrap;align-items:center;gap:10px 16px;margin-top:11px;padding:9px 12px;background:#f8fafc;border:1px solid #e8edf3;border-radius:12px}
    .azr-bar{flex:0 0 190px;max-width:100%}
    .azr-track{height:9px;border-radius:999px;background:#e2e8f0;overflow:hidden}
    .azr-fill{height:100%;border-radius:999px;background:#f59e0b;transition:width .3s}
    .azr-fill.full{background:#16a34a}.azr-fill.zero{background:#cbd5e1}
    .azr-pct{display:block;margin-top:3px;font-size:.7rem;font-weight:700;color:#64748b;letter-spacing:.2px}
    .azr-stats{display:flex;flex-wrap:wrap;gap:8px}
    .azr-s{display:flex;flex-direction:column;align-items:center;min-width:86px;padding:4px 12px;background:#fff;border:1px solid #e2e8f0;border-radius:10px;line-height:1.15}
    .azr-s small{font-size:.64rem;font-weight:700;text-transform:uppercase;letter-spacing:.4px;color:#64748b}
    .azr-s b{font-size:1.08rem;color:#0f172a}
    .azr-s.rec b{color:#15803d}.azr-s.rest b{color:#b45309}.azr-s.rest.done b{color:#15803d}
    .azr-note{font-size:.76rem;font-weight:600;color:#92400e;background:#fef3c7;border-radius:999px;padding:2px 10px}
    .azr-done-msg{display:inline-flex;align-items:center;gap:6px;font-size:.82rem;font-weight:700;color:#166534}
    .azr-mini{width:90px;height:7px;border-radius:999px;background:#e2e8f0;overflow:hidden;display:inline-block;vertical-align:middle}
    .azr-mini i{display:block;height:100%;background:#f59e0b}.azr-mini.full i{background:#16a34a}.azr-mini.zero i{background:#cbd5e1}
    .azv-t td.azr-rec-n{color:#15803d;font-weight:700}.azv-t td.azr-rest-n{color:#b45309;font-weight:700}.azv-t td.azr-rest-n.done{color:#15803d}.azv-t td.azr-zero{color:#dc2626;font-weight:700}
    .azv-t td.azv-nowrap{white-space:nowrap}
    .azv-t .azv-art small{font-size:.76rem}
    .azv-lines{padding:6px 18px 16px;background:#f8fafc;border-top:1px solid #eef1f5;border-radius:0 0 14px 14px}
    .azv-lines h6{font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.4px;color:#475569;margin:12px 0 8px}
    .azv-lines .azv-tw{max-height:none;background:#fff}
    .azv-late-chip{background:#fee2e2;color:#991b1b}
    @media(max-width:640px){.azr-bar{flex-basis:100%}}
    </style>
