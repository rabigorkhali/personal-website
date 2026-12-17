@extends('backend.system.layouts.master')

@section('content')
    <div class="container-xxl">
        @include('backend.system.partials.errors')

        @if (session('status'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row justify-content-center">
            <div class="col-md-11">
                <div class="card mb-4">
                    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <strong>AI Filmy News Poster (Free)</strong>
                            <div class="small text-muted">Generate Bollywood &amp; Hollywood videos and post to YouTube, Facebook Page, or TikTok.</div>
                        </div>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            @if($youtubeChannel)
                                <span class="badge bg-danger">YT: {{ $youtubeChannel->channel_title }}</span>
                                <form action="{{ route('youtube.disconnect') }}" method="POST" class="d-inline" onsubmit="return confirm('Disconnect YouTube channel?');">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Disconnect YT</button>
                                </form>
                            @else
                                <a href="{{ route('youtube.connect') }}" class="btn btn-sm btn-danger">Connect YouTube</a>
                            @endif

                            @if($facebookPage)
                                <span class="badge bg-primary">FB: {{ $facebookPage->page_name }}</span>
                                <form action="{{ route('facebook.disconnect') }}" method="POST" class="d-inline" onsubmit="return confirm('Disconnect Facebook Page?');">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-primary">Disconnect FB</button>
                                </form>
                            @else
                                <a href="{{ route('facebook.connect') }}" class="btn btn-sm btn-primary">Connect Facebook Page</a>
                            @endif

                            @if($tiktokAccount)
                                <span class="badge bg-dark">TT: {{ $tiktokAccount->display_name }}</span>
                                <form action="{{ route('tiktok.disconnect') }}" method="POST" class="d-inline" onsubmit="return confirm('Disconnect TikTok?');">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-dark">Disconnect TT</button>
                                </form>
                            @else
                                <a href="{{ route('tiktok.connect') }}" class="btn btn-sm btn-dark">Connect TikTok</a>
                            @endif

                            <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#aiVideoModal">
                                + Generate AI Video
                            </button>
                        </div>
                    </div>

                    <div class="card-body">
                        @if(!$youtubeConfigured || !$facebookConfigured || !$tiktokConfigured)
                            <div class="alert alert-info mb-3">
                                <strong>One-time API setup (optional per platform):</strong>
                                <ul class="mb-0 small">
                                    @if(!$youtubeConfigured)
                                        <li><strong>YouTube:</strong> add <code>YOUTUBE_CLIENT_ID</code> / <code>YOUTUBE_CLIENT_SECRET</code>. Redirect: <code>{{ route('youtube.callback') }}</code></li>
                                    @endif
                                    @if(!$facebookConfigured)
                                        <li><strong>Facebook Page:</strong> add <code>FACEBOOK_APP_ID</code> / <code>FACEBOOK_APP_SECRET</code>. Redirect: <code>{{ route('facebook.callback') }}</code></li>
                                    @endif
                                    @if(!$tiktokConfigured)
                                        <li><strong>TikTok:</strong> add <code>TIKTOK_CLIENT_KEY</code> / <code>TIKTOK_CLIENT_SECRET</code>. Redirect: <code>{{ route('tiktok.callback') }}</code></li>
                                    @endif
                                </ul>
                            </div>
                        @endif

                        <div class="table-responsive">
                            <form id="bulkDeleteForm" action="{{ route('ai-video.bulk-delete') }}" method="POST" onsubmit="return confirm('Delete selected video(s) from database AND YouTube?');">
                                @csrf
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <button type="submit" class="btn btn-sm btn-danger" id="bulkDeleteBtn" disabled>
                                        Delete Selected (0)
                                    </button>
                                </div>
                                <table class="table table-sm align-middle mb-0" id="aiVideosTable">
                                    <thead>
                                        <tr>
                                            <th style="width: 36px;">
                                                <input type="checkbox" class="form-check-input" id="selectAllVideos" title="Select All">
                                            </th>
                                            <th>Title / Topic</th>
                                            <th>Prompt</th>
                                            <th>Category</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="aiVideosBody">
                                        @forelse($aiVideos as $video)
                                            <tr>
                                                <td>
                                                    <input type="checkbox" class="form-check-input video-checkbox" name="ids[]" value="{{ $video->id }}">
                                                </td>
                                                <td>
                                                    <div class="fw-semibold">{{ $video->title ?: ucfirst(str_replace('_', ' ', $video->genre)) . ' AI Video' }}</div>
                                                    @if($video->topic)
                                                        <div class="small text-muted">{{ $video->topic }}</div>
                                                    @endif
                                                    @if($video->error_message)
                                                        <div class="small text-danger">{{ $video->error_message }}</div>
                                                    @endif
                                                </td>
                                                <td style="max-width: 260px;">
                                                    @if($video->custom_script)
                                                        <div class="small text-break" style="white-space: pre-wrap; max-height: 6.5em; overflow: auto;" title="{{ $video->custom_script }}">{{ $video->custom_script }}</div>
                                                    @else
                                                        <span class="small text-muted">—</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="badge bg-secondary text-uppercase">{{ str_replace('_', ' ', $video->genre) }}</span>
                                                    <span class="badge bg-light text-dark">{{ $video->format }}</span>
                                                </td>
                                                <td>
                                                    @if($video->status === 'completed')
                                                        <span class="badge bg-success">Completed</span>
                                                    @elseif($video->status === 'failed')
                                                        <span class="badge bg-danger">Failed</span>
                                                    @else
                                                        <span class="badge bg-warning text-dark">{{ ucfirst($video->status) }}</span>
                                                    @endif
                                                    <div class="small text-muted">{{ $video->progress_message }}</div>
                                                </td>
                                                <td class="text-nowrap">
                                                    @if($video->youtube_url)
                                                        <a href="{{ $video->youtube_url }}" target="_blank" class="btn btn-sm btn-danger me-1 mb-1">Watch on YouTube</a>
                                                    @elseif($video->video_path && $youtubeChannel)
                                                        <button type="button" class="btn btn-sm btn-outline-danger me-1 mb-1" onclick="submitSingleUpload('{{ route('ai-video.upload', $video->id) }}')">Post to YouTube</button>
                                                    @endif

                                                    @if($video->facebook_url)
                                                        <a href="{{ $video->facebook_url }}" target="_blank" class="btn btn-sm btn-primary me-1 mb-1">View on Facebook</a>
                                                    @elseif($video->video_path && $facebookPage)
                                                        <button type="button" class="btn btn-sm btn-outline-primary me-1 mb-1" onclick="submitSingleUpload('{{ route('ai-video.upload-facebook', $video->id) }}')">Post to Facebook</button>
                                                    @endif

                                                    @if($video->tiktok_url)
                                                        <a href="{{ $video->tiktok_url }}" target="_blank" class="btn btn-sm btn-dark me-1 mb-1">{{ str_contains((string) $video->tiktok_publish_id, 'inbox') ? 'Open TikTok profile' : 'View on TikTok' }}</a>
                                                    @elseif($video->tiktok_publish_id && $tiktokAccount?->username)
                                                        <a href="https://www.tiktok.com/@{{ $tiktokAccount->username }}" target="_blank" class="btn btn-sm btn-dark me-1 mb-1">Open TikTok profile</a>
                                                    @elseif($video->video_path && $tiktokAccount)
                                                        <button type="button" class="btn btn-sm btn-outline-dark me-1 mb-1" onclick="submitSingleUpload('{{ route('ai-video.upload-tiktok', $video->id) }}')">Post to TikTok</button>
                                                    @endif

                                                    @if($video->video_path)
                                                        <a href="{{ route('ai-video.download', $video->id) }}" class="btn btn-sm btn-outline-secondary me-1 mb-1">Download MP4</a>
                                                        <button type="button" class="btn btn-sm btn-outline-danger me-1 mb-1" onclick="submitDeleteFile('{{ route('ai-video.delete-file', $video->id) }}')">Delete Video</button>
                                                        <div class="mt-2">
                                                            <video controls preload="metadata" style="width: 220px; max-height: 125px; border-radius: 6px; background: #000;" src="{{ route('ai-video.stream', $video->id) }}"></video>
                                                        </div>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center text-muted py-3">
                                                    No AI videos generated yet. Click <strong>+ Generate AI Video</strong> above to create your first one!
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </form>
                        </div>
                        <div class="mt-3 d-flex justify-content-end">
                            {{ $aiVideos->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Generate AI Video Modal -->
    <div class="modal fade" id="aiVideoModal" tabindex="-1" aria-labelledby="aiVideoModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="aiVideoForm" action="{{ route('ai-video.generate') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="aiVideoModalLabel">Generate Free AI Video</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Select Category</label>
                        <div class="d-flex flex-wrap gap-2" id="genreButtons">
                            @foreach([
                                'box_office' => 'Box Office Collection',
                                'upcoming_movies' => 'Upcoming Movies',
                                'top_10_movies' => 'Top 10 Movies',
                                'actor_biography' => 'Actor Biography',
                                'filmy_news' => 'Filmy News',
                                'song' => 'Song (Sung Lyrics)',
                            ] as $key => $label)
                                <input type="radio" class="btn-check" name="genre" id="genre_{{ $key }}" value="{{ $key }}" {{ $key === 'box_office' ? 'checked' : '' }}>
                                <label class="btn btn-outline-primary btn-sm" for="genre_{{ $key }}">{{ $label }}</label>
                            @endforeach
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="aiTopic" class="form-label fw-semibold">Topic (Optional)</label>
                        <input type="text" class="form-control" id="aiTopic" name="topic" maxlength="160" placeholder="e.g. Shah Rukh Khan biography, Top 10 Sci-Fi movies, Today Box Office...">
                    </div>

                    <div class="mb-3">
                        <label for="aiScript" class="form-label fw-semibold">Video Prompt / Instructions (Optional)</label>
                        <textarea class="form-control" id="aiScript" name="custom_script" rows="4" maxlength="20000" placeholder="Describe everything you want the video to cover (e.g. compare Bollywood vs Hollywood box office, include budgets, records, and top 5 movies)..."></textarea>
                        <div class="form-text">AI will use this prompt to write a clean, engaging narrated script covering all your points.</div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="aiFormat" class="form-label fw-semibold">Video Format</label>
                            <select class="form-select" id="aiFormat" name="format">
                                <option value="landscape" selected>Long video (16:9, ~5-30 min)</option>
                                <option value="shorts">YouTube Shorts (9:16, ~1 min)</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="aiPrivacy" class="form-label fw-semibold">YouTube Privacy</label>
                            <select class="form-select" id="aiPrivacy" name="privacy">
                                <option value="public" selected>Public</option>
                                <option value="unlisted">Unlisted</option>
                                <option value="private">Private</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="1" id="autoUploadCheck" name="auto_upload">
                        <label class="form-check-label" for="autoUploadCheck">
                            Automatically post to connected YouTube channel
                            @if(!$youtubeChannel)
                                <span class="text-muted small">(connect YouTube first)</span>
                            @endif
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="aiGenerateBtn">
                        Generate Video Now
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const statusUrl = @json(route('ai-video.status', ['page' => $aiVideos->currentPage()]));
            const csrfToken = @json(csrf_token());
            const youtubeConnected = @json((bool) $youtubeChannel);
            const facebookConnected = @json((bool) $facebookPage);
            const tiktokConnected = @json((bool) $tiktokAccount);
            const tbody = document.getElementById('aiVideosBody');
            const form = document.getElementById('aiVideoForm');
            const genBtn = document.getElementById('aiGenerateBtn');
            const selectAll = document.getElementById('selectAllVideos');
            const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');
            const selectedIds = new Set();
            let pollTimer = null;

            window.submitSingleUpload = function (url) {
                const f = document.createElement('form');
                f.method = 'POST';
                f.action = url;
                const tok = document.createElement('input');
                tok.type = 'hidden';
                tok.name = '_token';
                tok.value = csrfToken;
                f.appendChild(tok);
                document.body.appendChild(f);
                f.submit();
            };

            window.submitDeleteFile = function (url) {
                if (!confirm('Delete this video file only? The database record will be kept.')) return;
                submitSingleUpload(url);
            };

            function syncBulkUi() {
                const boxes = Array.from(document.querySelectorAll('.video-checkbox'));
                const checkedCount = boxes.filter(b => b.checked).length;
                if (bulkDeleteBtn) {
                    bulkDeleteBtn.disabled = checkedCount === 0;
                    bulkDeleteBtn.textContent = 'Delete Selected (' + checkedCount + ')';
                }
                if (selectAll) {
                    selectAll.checked = boxes.length > 0 && checkedCount === boxes.length;
                }
            }

            if (selectAll) {
                selectAll.addEventListener('change', function () {
                    document.querySelectorAll('.video-checkbox').forEach(cb => {
                        cb.checked = selectAll.checked;
                        if (cb.checked) selectedIds.add(String(cb.value));
                        else selectedIds.delete(String(cb.value));
                    });
                    syncBulkUi();
                });
            }

            tbody.addEventListener('change', function (e) {
                if (e.target && e.target.classList.contains('video-checkbox')) {
                    if (e.target.checked) selectedIds.add(String(e.target.value));
                    else selectedIds.delete(String(e.target.value));
                    syncBulkUi();
                }
            });

            function escapeHtml(str) {
                if (!str) return '';
                return String(str).replace(/[&<>"']/g, s => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[s]));
            }

            function renderVideos(videos) {
                if (!videos || !videos.length) return;
                let hasActive = false;
                tbody.innerHTML = videos.map(v => {
                    if (v.status === 'queued' || v.status === 'generating' || v.status === 'uploading') {
                        hasActive = true;
                    }
                    const badge = v.status === 'completed'
                        ? '<span class="badge bg-success">Completed</span>'
                        : (v.status === 'failed'
                            ? '<span class="badge bg-danger">Failed</span>'
                            : '<span class="badge bg-warning text-dark">' + escapeHtml(v.status) + '</span>');

                    let actions = '';
                    if (v.youtube_url) {
                        actions += '<a href="' + escapeHtml(v.youtube_url) + '" target="_blank" class="btn btn-sm btn-danger me-1 mb-1">Watch on YouTube</a>';
                    } else if (v.upload_url && youtubeConnected) {
                        actions += '<button type="button" class="btn btn-sm btn-outline-danger me-1 mb-1" onclick="submitSingleUpload(\'' + escapeHtml(v.upload_url) + '\')">Post to YouTube</button>';
                    }
                    if (v.facebook_url) {
                        actions += '<a href="' + escapeHtml(v.facebook_url) + '" target="_blank" class="btn btn-sm btn-primary me-1 mb-1">View on Facebook</a>';
                    } else if (v.facebook_upload_url && facebookConnected) {
                        actions += '<button type="button" class="btn btn-sm btn-outline-primary me-1 mb-1" onclick="submitSingleUpload(\'' + escapeHtml(v.facebook_upload_url) + '\')">Post to Facebook</button>';
                    }
                    if (v.tiktok_url) {
                        const ttLabel = (v.tiktok_publish_id || '').indexOf('inbox') !== -1 ? 'Open TikTok profile' : 'View on TikTok';
                        actions += '<a href="' + escapeHtml(v.tiktok_url) + '" target="_blank" class="btn btn-sm btn-dark me-1 mb-1">' + ttLabel + '</a>';
                    } else if (v.tiktok_upload_url && tiktokConnected) {
                        actions += '<button type="button" class="btn btn-sm btn-outline-dark me-1 mb-1" onclick="submitSingleUpload(\'' + escapeHtml(v.tiktok_upload_url) + '\')">Post to TikTok</button>';
                    }
                    if (v.download_url) {
                        actions += '<a href="' + escapeHtml(v.download_url) + '" class="btn btn-sm btn-outline-secondary me-1 mb-1">Download MP4</a>';
                        if (v.delete_file_url) {
                            actions += '<button type="button" class="btn btn-sm btn-outline-danger me-1 mb-1" onclick="submitDeleteFile(\'' + escapeHtml(v.delete_file_url) + '\')">Delete Video</button>';
                        }
                        if (v.stream_url) {
                            actions += '<div class="mt-2"><video controls preload="metadata" style="width: 220px; max-height: 125px; border-radius: 6px; background: #000;" src="' + escapeHtml(v.stream_url) + '"></video></div>';
                        }
                    }

                    const checkedAttr = selectedIds.has(String(v.id)) ? ' checked' : '';
                    return '<tr>'
                        + '<td><input type="checkbox" class="form-check-input video-checkbox" name="ids[]" value="' + v.id + '"' + checkedAttr + '></td>'
                        + '<td><div class="fw-semibold">' + escapeHtml(v.title) + '</div>'
                        + (v.topic ? '<div class="small text-muted">' + escapeHtml(v.topic) + '</div>' : '')
                        + (v.error_message ? '<div class="small text-danger">' + escapeHtml(v.error_message) + '</div>' : '')
                        + '</td>'
                        + '<td style="max-width:260px;">' + (v.custom_script
                            ? '<div class="small text-break" style="white-space:pre-wrap;max-height:6.5em;overflow:auto;" title="' + escapeHtml(v.custom_script) + '">' + escapeHtml(v.custom_script) + '</div>'
                            : '<span class="small text-muted">—</span>') + '</td>'
                        + '<td><span class="badge bg-secondary text-uppercase">' + escapeHtml(v.genre.replace(/_/g, ' ')) + '</span> '
                        + '<span class="badge bg-light text-dark">' + escapeHtml(v.format) + '</span></td>'
                        + '<td>' + badge + '<div class="small text-muted">' + escapeHtml(v.progress_message || '') + '</div></td>'
                        + '<td class="text-nowrap">' + actions + '</td>'
                        + '</tr>';
                }).join('');
                syncBulkUi();

                if (hasActive && !pollTimer) {
                    pollTimer = setInterval(pollStatus, 4000);
                } else if (!hasActive && pollTimer) {
                    clearInterval(pollTimer);
                    pollTimer = null;
                }
            }

            function pollStatus() {
                fetch(statusUrl, { headers: { 'Accept': 'application/json' } })
                    .then(r => r.json())
                    .then(data => renderVideos(data.videos))
                    .catch(() => {});
            }

            if (form) {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    genBtn.disabled = true;
                    genBtn.textContent = 'Starting...';

                    const fd = new FormData(form);
                    fetch(form.action, {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                        body: fd
                    })
                    .then(r => r.json())
                    .then(() => {
                        const modalEl = document.getElementById('aiVideoModal');
                        if (window.bootstrap && modalEl) {
                            const inst = bootstrap.Modal.getInstance(modalEl);
                            if (inst) inst.hide();
                        }
                        pollStatus();
                        if (!pollTimer) pollTimer = setInterval(pollStatus, 4000);
                    })
                    .finally(() => {
                        genBtn.disabled = false;
                        genBtn.textContent = 'Generate Video Now';
                    });
                });
            }

            pollStatus();
        })();
    </script>
@endsection
