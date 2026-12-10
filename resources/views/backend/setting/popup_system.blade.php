<x-backend.layouts.master>
    <div class="col-md-10">
        <h1>Popup System</h1>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('warning'))
            <div class="alert alert-warning">{{ session('warning') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Add Popup</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.popup.system.add') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="package_amount_id" class="form-label">Package</label>
                            <select class="form-select" id="package_amount_id" name="package_amount_id" required>
                                <option value="">Select a package</option>
                                @foreach ($packageAmounts as $packageAmount)
                                    <option value="{{ $packageAmount->id }}"
                                        {{ (string) old('package_amount_id') === (string) $packageAmount->id ? 'selected' : '' }}>
                                        {{ ucfirst(str_replace('_', ' ', $packageAmount->package_name)) }}
                                        ({{ ucfirst(str_replace('_', ' ', $packageAmount->type ?? 'package')) }})
                                        - {{ $packageAmount->currency }} {{ number_format((float) $packageAmount->amount, 2) }}
                                        @if ($packageAmount->duration)
                                            / {{ $packageAmount->duration }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            @if ($packageAmounts->isEmpty())
                                <small class="text-danger">Add a package in Package Amount settings first.</small>
                            @endif
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="title" name="title"
                                value="{{ old('title') }}" maxlength="255">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="popup_type" class="form-label">Popup Type</label>
                            <select class="form-select" id="popup_type" name="popup_type" required>
                                <option value="">Select type</option>
                                <option value="popup" {{ old('popup_type') === 'popup' ? 'selected' : '' }}>Popup</option>
                                <option value="property" {{ old('popup_type') === 'property' ? 'selected' : '' }}>Property</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="placement_url" class="form-label">Placement URL</label>
                            <input type="text" class="form-control" id="placement_url" name="placement_url"
                                value="{{ old('placement_url') }}" maxlength="255">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="navigate_link" class="form-label">Navigate Link</label>
                            <input type="text" class="form-control" id="navigate_link" name="navigate_link"
                                value="{{ old('navigate_link') }}" maxlength="255">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="audience_type" class="form-label">Audience</label>
                            <select class="form-select" id="audience_type" name="audience_type" required>
                                <option value="">Select audience</option>
                                <option value="tutor" {{ old('audience_type') === 'tutor' ? 'selected' : '' }}>Tutors</option>
                                <option value="parents" {{ old('audience_type') === 'parents' ? 'selected' : '' }}>Parents</option>
                                <option value="all" {{ old('audience_type') === 'all' ? 'selected' : '' }}>All</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="1" {{ old('status', '1') === '1' ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('status') === '0' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="image" class="form-label">Image or video (optional)</label>
                            <input type="file" class="form-control" id="image" name="image"
                                accept="image/jpeg,image/png,image/gif,image/webp,video/*"
                                data-popup-media-input data-preview-target="newPopupMediaPreview">
                            <small class="text-muted d-block">Images: up to 2 MB. Videos: MP4, MOV, AVI, WebM or MKV, up to 100 MB. Videos upload to R2 without compression.</small>
                            <div id="newPopupMediaPreview" class="mt-2"></div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Popup
                    </button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Saved Popups</h5>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Package</th>
                            <th>Title</th>
                            <th>Type</th>
                            <th>Audience</th>
                            <th>Placement URL</th>
                            <th>Navigate Link</th>
                            <th>Media</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($popupSystems as $popupSystem)
                            <tr>
                                <td>
                                    @if ($popupSystem->packageAmount)
                                        {{ ucfirst(str_replace('_', ' ', $popupSystem->packageAmount->package_name)) }}
                                        <br>
                                        <small class="text-muted">
                                            {{ $popupSystem->packageAmount->currency }}
                                            {{ number_format((float) $popupSystem->packageAmount->amount, 2) }}
                                            @if ($popupSystem->packageAmount->duration)
                                                / {{ $popupSystem->packageAmount->duration }}
                                            @endif
                                        </small>
                                    @else
                                        <span class="text-muted">No package selected</span>
                                    @endif
                                </td>
                                <td>{{ $popupSystem->title ?: '—' }}</td>
                                <td>{{ ucfirst($popupSystem->popup_type) }}</td>
                                <td>{{ ucfirst($popupSystem->audience_type) }}</td>
                                <td>{{ $popupSystem->placement_url ?: '—' }}</td>
                                <td>{{ $popupSystem->navigate_link ?: '—' }}</td>
                                <td>
                                    @if ($popupSystem->image)
                                        @php
                                            $mediaUrl = Storage::disk('r2')->url($popupSystem->image);
                                            $isVideo = in_array(strtolower(pathinfo($popupSystem->image, PATHINFO_EXTENSION)), ['mp4', 'mov', 'avi', 'webm', 'mkv', '3gp', '3g2'], true);
                                        @endphp
                                        <button type="button" class="btn btn-link p-0" data-bs-toggle="modal"
                                            data-bs-target="#popupMediaModal{{ $popupSystem->id }}">
                                            @if ($isVideo)
                                                <video muted preload="metadata" style="max-width: 100px; max-height: 60px;">
                                                    <source src="{{ $mediaUrl }}" type="video/mp4">
                                                </video>
                                            @else
                                                <img src="{{ $mediaUrl }}" alt="{{ $popupSystem->title ?: 'Popup image' }}"
                                                    style="max-width: 100px; max-height: 60px;">
                                            @endif
                                            <span class="d-block small">View</span>
                                        </button>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $popupSystem->status === '1' ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $popupSystem->status === '1' ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="text-nowrap">
                                    <button type="button" class="btn btn-sm btn-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editPopupModal{{ $popupSystem->id }}">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <form action="{{ route('admin.popup.system.delete', $popupSystem->id) }}"
                                        method="POST" class="d-inline"
                                        onsubmit="return confirm('Delete this popup system?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted">No popup systems have been added.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @foreach ($popupSystems as $popupSystem)
            <div class="modal fade" id="editPopupModal{{ $popupSystem->id }}" tabindex="-1"
                aria-labelledby="editPopupModalLabel{{ $popupSystem->id }}" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                    <div class="modal-content">
                        <form action="{{ route('admin.popup.system.update', $popupSystem->id) }}"
                            method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="_popup_system_id" value="{{ $popupSystem->id }}">

                            <div class="modal-header">
                                <h5 class="modal-title" id="editPopupModalLabel{{ $popupSystem->id }}">Edit Popup</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="edit_package_amount_id_{{ $popupSystem->id }}" class="form-label">Package</label>
                                        <select class="form-select" id="edit_package_amount_id_{{ $popupSystem->id }}"
                                            name="package_amount_id" required>
                                            <option value="">Select a package</option>
                                            @foreach ($packageAmounts as $packageAmount)
                                                <option value="{{ $packageAmount->id }}"
                                                    {{ (string) old('package_amount_id', $popupSystem->package_amount_id) === (string) $packageAmount->id ? 'selected' : '' }}>
                                                    {{ ucfirst(str_replace('_', ' ', $packageAmount->package_name)) }}
                                                    ({{ ucfirst(str_replace('_', ' ', $packageAmount->type ?? 'package')) }})
                                                    - {{ $packageAmount->currency }} {{ number_format((float) $packageAmount->amount, 2) }}
                                                    @if ($packageAmount->duration)
                                                        / {{ $packageAmount->duration }}
                                                    @endif
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="edit_title_{{ $popupSystem->id }}" class="form-label">Title</label>
                                        <input type="text" class="form-control" id="edit_title_{{ $popupSystem->id }}"
                                            name="title" value="{{ old('title', $popupSystem->title) }}" maxlength="255">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="edit_popup_type_{{ $popupSystem->id }}" class="form-label">Popup Type</label>
                                        <select class="form-select" id="edit_popup_type_{{ $popupSystem->id }}" name="popup_type" required>
                                            <option value="popup" {{ old('popup_type', $popupSystem->popup_type) === 'popup' ? 'selected' : '' }}>Popup</option>
                                            <option value="property" {{ old('popup_type', $popupSystem->popup_type) === 'property' ? 'selected' : '' }}>Property</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="edit_placement_url_{{ $popupSystem->id }}" class="form-label">Placement URL</label>
                                        <input type="text" class="form-control" id="edit_placement_url_{{ $popupSystem->id }}"
                                            name="placement_url" value="{{ old('placement_url', $popupSystem->placement_url) }}" maxlength="255">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="edit_navigate_link_{{ $popupSystem->id }}" class="form-label">Navigate Link</label>
                                        <input type="text" class="form-control" id="edit_navigate_link_{{ $popupSystem->id }}"
                                            name="navigate_link" value="{{ old('navigate_link', $popupSystem->navigate_link) }}" maxlength="255">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="edit_audience_type_{{ $popupSystem->id }}" class="form-label">Audience</label>
                                        <select class="form-select" id="edit_audience_type_{{ $popupSystem->id }}" name="audience_type" required>
                                            <option value="tutor" {{ old('audience_type', $popupSystem->audience_type) === 'tutor' ? 'selected' : '' }}>Tutors</option>
                                            <option value="parents" {{ old('audience_type', $popupSystem->audience_type) === 'parents' ? 'selected' : '' }}>Parents</option>
                                            <option value="all" {{ old('audience_type', $popupSystem->audience_type) === 'all' ? 'selected' : '' }}>All</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="edit_status_{{ $popupSystem->id }}" class="form-label">Status</label>
                                        <select class="form-select" id="edit_status_{{ $popupSystem->id }}" name="status" required>
                                            <option value="1" {{ old('status', $popupSystem->status) === '1' ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ old('status', $popupSystem->status) === '0' ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="edit_image_{{ $popupSystem->id }}" class="form-label">Replace media (optional)</label>
                                        <input type="file" class="form-control" id="edit_image_{{ $popupSystem->id }}"
                                            name="image" accept="image/jpeg,image/png,image/gif,image/webp,video/*"
                                            data-popup-media-input data-preview-target="editMediaPreview{{ $popupSystem->id }}">
                                        <small class="text-muted d-block">Images up to 2 MB; videos up to 100 MB. Videos upload to R2 without compression.</small>
                                        <div id="editMediaPreview{{ $popupSystem->id }}" class="mt-2"></div>
                                        @if ($popupSystem->image)
                                            @php
                                                $editMediaUrl = Storage::disk('r2')->url($popupSystem->image);
                                                $editIsVideo = in_array(strtolower(pathinfo($popupSystem->image, PATHINFO_EXTENSION)), ['mp4', 'mov', 'avi', 'webm', 'mkv', '3gp', '3g2'], true);
                                            @endphp
                                            @if ($editIsVideo)
                                                <video class="mt-2" controls preload="metadata"
                                                    style="max-width: 240px; max-height: 140px;">
                                                    <source src="{{ $editMediaUrl }}" type="video/mp4">
                                                </video>
                                            @else
                                                <img class="mt-2" src="{{ $editMediaUrl }}"
                                                    alt="{{ $popupSystem->title ?: 'Popup image' }}"
                                                    style="max-width: 120px; max-height: 70px;">
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary">Save Changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach

        @foreach ($popupSystems as $popupSystem)
            @if ($popupSystem->image)
                @php
                    $previewUrl = Storage::disk('r2')->url($popupSystem->image);
                    $previewIsVideo = in_array(strtolower(pathinfo($popupSystem->image, PATHINFO_EXTENSION)), ['mp4', 'mov', 'avi', 'webm', 'mkv', '3gp', '3g2'], true);
                @endphp
                <div class="modal fade popup-media-modal" id="popupMediaModal{{ $popupSystem->id }}"
                    tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">{{ $popupSystem->title ?: 'Popup media preview' }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body text-center">
                                @if ($previewIsVideo)
                                    <video controls autoplay muted playsinline class="w-100" style="max-height: 75vh;">
                                        <source src="{{ $previewUrl }}">
                                        Your browser does not support video playback.
                                    </video>
                                @else
                                    <img src="{{ $previewUrl }}" alt="{{ $popupSystem->title ?: 'Popup image' }}"
                                        class="img-fluid" style="max-height: 75vh;">
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    </div>

    <script>
        document.querySelectorAll('[data-popup-media-input]').forEach(function (input) {
            input.addEventListener('change', function () {
                var preview = document.getElementById(input.dataset.previewTarget);
                if (!preview) {
                    return;
                }

                if (input.dataset.objectUrl) {
                    URL.revokeObjectURL(input.dataset.objectUrl);
                }
                preview.innerHTML = '';

                var file = input.files && input.files[0];
                if (!file) {
                    return;
                }

                var objectUrl = URL.createObjectURL(file);
                input.dataset.objectUrl = objectUrl;

                if (file.type.indexOf('video/') === 0 || /\.(mp4|mov|avi|webm|mkv)$/i.test(file.name)) {
                    var video = document.createElement('video');
                    video.controls = true;
                    video.preload = 'metadata';
                    video.style.maxWidth = '100%';
                    video.style.maxHeight = '240px';
                    video.src = objectUrl;
                    preview.appendChild(video);
                    return;
                }

                var image = document.createElement('img');
                image.src = objectUrl;
                image.alt = 'Selected media preview';
                image.className = 'img-fluid';
                image.style.maxHeight = '240px';
                preview.appendChild(image);
            });
        });

        document.querySelectorAll('.popup-media-modal').forEach(function (modal) {
            modal.addEventListener('shown.bs.modal', function () {
                modal.querySelectorAll('video').forEach(function (video) {
                    var playback = video.play();
                    if (playback && typeof playback.catch === 'function') {
                        playback.catch(function (error) {
                            console.warn('Popup preview video could not autoplay.', error);
                        });
                    }
                });
            });

            modal.addEventListener('hidden.bs.modal', function () {
                modal.querySelectorAll('video').forEach(function (video) {
                    video.pause();
                    video.currentTime = 0;
                });
            });
        });
    </script>

    @if ($errors->any() && old('_popup_system_id'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var modal = document.getElementById('editPopupModal{{ old('_popup_system_id') }}');
                if (modal) {
                    new bootstrap.Modal(modal).show();
                }
            });
        </script>
    @endif
</x-backend.layouts.master>
