<div class="reward-card animate-fade">
    <div style="height: 200px; background: rgba(255,255,255,0.02); border-radius: 16px; margin-bottom: 20px; display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden;">
        @if($reward->image)
            <img src="{{ asset('storage/' . $reward->image) }}" alt="{{ $reward->name }}" style="width: 100%; height: 100%; object-fit: cover; opacity: 0.6; transition: 0.3s;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.6'">
        @else
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#334155" stroke-width="1.5"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>
        @endif
        <div style="position: absolute; bottom: 10px; right: 10px; background: rgba(6, 182, 212, 0.2); color: var(--secondary); padding: 4px 10px; border-radius: 8px; font-size: 12px; font-weight: 700; backdrop-filter: blur(4px);">
            {{ number_format($reward->points_required) }} pts
        </div>
    </div>
    <h3 style="color: white; margin-bottom: 8px; font-size: 18px;">{{ $reward->name }}</h3>
    <p style="color: var(--gray); font-size: 13px; margin-bottom: 16px;">{{ Str::limit($reward->description, 60) }}</p>
    <button onclick="openRedeemModal('{{ $reward->id }}', '{{ addslashes($reward->name) }}', '{{ number_format($reward->points_required) }}', '{{ $reward->image ? asset('storage/' . $reward->image) : '' }}')" class="btn-premium btn-primary-premium" style="width: 100%; justify-content: center; margin-top: 10px; font-size: 14px; padding: 12px;">
        Tukarkan Sekarang
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
    </button>
</div>
