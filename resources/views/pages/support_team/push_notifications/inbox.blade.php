@extends('layouts.master')
@section('page_title', 'My Notifications')

@section('content')

<div class="card border-0 shadow-sm" style="border-radius: 14px; overflow: hidden;">
    <div class="card-header d-flex flex-wrap align-items-center justify-content-between" style="background: linear-gradient(135deg, #063D2E 0%, #0A5C45 100%); color: #FFFFFF; border-bottom: 1.5px solid #C9A35A; gap: 10px;">
        <div>
            <h5 class="font-weight-bold mb-0 text-white">
                <i class="icon-bell3 mr-2 text-warning"></i> Personalized Notifications
            </h5>
            <small style="color: #D1E7DD;">Messages &amp; push alerts sent directly to you by Institute Administration</small>
        </div>

        <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
            <button type="button" id="enableBrowserPushBtn" class="btn btn-sm btn-warning font-weight-bold" style="border-radius: 8px; display: none;">
                <i class="icon-bell2 mr-1"></i> Enable Browser Push Alerts
            </button>
            <form action="{{ route('notifications.read_all') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-light font-weight-semibold" style="border-radius: 8px;">
                    <i class="icon-checkmark4 mr-1"></i> Mark All Read
                </button>
            </form>
        </div>
    </div>

    <div class="list-group list-group-flush">
        @forelse($items as $rec)
            @php
                $parent = $rec->notification;
                $isUnread = is_null($rec->read_at);
                $priority = $parent ? $parent->priority : 'normal';
            @endphp
            <div class="list-group-item p-3 {{ $isUnread ? 'bg-light' : 'bg-white' }}" style="{{ $isUnread ? 'border-left: 4px solid #C9A35A;' : '' }}">
                <div class="d-flex flex-wrap justify-content-between align-items-start" style="gap: 10px;">
                    <div style="flex: 1; min-width: 240px;">
                        <div class="d-flex align-items-center flex-wrap mb-1" style="gap: 8px;">
                            @if($isUnread)
                                <span class="badge badge-success" style="font-size: 0.68rem;">NEW</span>
                            @endif
                            @if($priority === 'urgent')
                                <span class="badge badge-danger" style="font-size: 0.68rem;">URGENT</span>
                            @elseif($priority === 'important')
                                <span class="badge badge-warning text-dark" style="font-size: 0.68rem;">IMPORTANT</span>
                            @endif
                            <h6 class="font-weight-bold mb-0" style="color: #063D2E;">
                                {{ $rec->personalized_title ?: ($parent ? $parent->title : 'Notification') }}
                            </h6>
                        </div>

                        <p class="mb-2 text-dark" style="font-size: 0.92rem; line-height: 1.5; white-space: pre-line;">{{ $rec->personalized_message ?: ($parent ? $parent->message : '') }}</p>

                        <small class="text-muted">
                            From {{ ($parent && $parent->sender) ? $parent->sender->name : 'AL-TAQWA Administration' }}
                            &middot; {{ $rec->created_at ? $rec->created_at->diffForHumans() : 'Just now' }}
                        </small>
                    </div>

                    <div class="d-flex align-items-center" style="gap: 8px;">
                        @if($parent && $parent->action_url)
                            <a href="{{ $parent->action_url }}" class="btn btn-sm btn-primary font-weight-bold" style="border-radius: 8px;">
                                {{ $parent->action_label ?: 'Open Link' }} &rarr;
                            </a>
                        @endif
                        @if($isUnread)
                            <form action="{{ route('notifications.read', $rec->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-success" style="border-radius: 8px;">Mark Read</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="p-5 text-center text-muted">
                <i class="icon-bell2 icon-3x mb-2 opacity-50"></i>
                <h6 class="font-weight-bold text-dark">No Notifications Yet</h6>
                <p class="small mb-0">Personalized updates from your teachers and admin will appear here.</p>
            </div>
        @endforelse
    </div>

    @if(method_exists($items, 'links') && $items->hasPages())
        <div class="card-footer bg-white">
            {{ $items->links() }}
        </div>
    @endif
</div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var btn = document.getElementById('enableBrowserPushBtn');
    if (btn && 'Notification' in window && Notification.permission !== 'granted') {
        btn.style.display = 'inline-block';
        btn.addEventListener('click', function () {
            Notification.requestPermission().then(function (perm) {
                if (perm === 'granted') {
                    btn.style.display = 'none';
                    if (window.AltaqwaNotify) {
                        window.AltaqwaNotify.show('success', 'Browser Push Enabled', 'You will now receive instant desktop/mobile notifications.');
                    }
                }
            });
        });
    }
});
</script>
@endsection
