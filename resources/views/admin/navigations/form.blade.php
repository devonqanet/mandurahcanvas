@php
    $special = [
        'serviceareadetailpage' => 'Area page — the link is built from the menu title (e.g. "Mandurah").',
        'servicedetailpage'     => 'Service page — put it under an area; the link uses that area and the service with this title.',
    ];
@endphp

<div class="card mt-3">

    @if ($errors->any())
        <div class="card-header">
            <div class="alert alert-danger mb-0">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="card-body">

        <div class="mb-3">
            <label for="title" class="form-label">Menu Title *</label>
            <input type="text"
                   id="title"
                   name="title"
                   class="form-control @error('title') is-invalid @enderror"
                   value="{{ old('title', $navigation->title ?? '') }}"
                   required>
            <div class="form-text">
                For area and service items, use the same title as the area or service record.
            </div>
        </div>

        <div class="mb-3">
            <label for="parent_id" class="form-label">Parent Menu</label>

            <select id="parent_id"
                    name="parent_id"
                    class="form-select @error('parent_id') is-invalid @enderror">
                <option value="">— Main Menu —</option>

                @foreach($parents as $parent)
                    <option value="{{ $parent['id'] }}"
                        @selected((string) old('parent_id', $navigation->parent_id ?? '') === (string) $parent['id'])>
                        {{ str_repeat('— ', $parent['depth']) }}{{ $parent['label'] }}
                    </option>
                @endforeach
            </select>

            <div class="form-text">
                Up to 3 levels: Main menu › Area › Service.
            </div>
        </div>

        <div class="mb-3">
            <label for="route_name" class="form-label">Laravel Route Name</label>
            <input type="text"
                   id="route_name"
                   name="route_name"
                   list="route-name-list"
                   class="form-control @error('route_name') is-invalid @enderror"
                   value="{{ old('route_name', $navigation->route_name ?? '') }}"
                   placeholder="homepage">

            <datalist id="route-name-list">
                <option value="homepage">
                <option value="aboutpage">
                <option value="servicespage">
                <option value="serviceareadetailpage">
                <option value="servicedetailpage">
                <option value="gallerypage">
                <option value="faqpage">
                <option value="blogpage">
                <option value="contactpage">
            </datalist>

            <div class="form-text">
                Recommended. The link is built from this, so it keeps working if the domain changes.
                @foreach($special as $name => $help)
                    <br><code>{{ $name }}</code>: {{ $help }}
                @endforeach
            </div>
        </div>

        <div class="mb-3">
            <label for="url" class="form-label">Custom URL</label>
            <input type="text"
                   id="url"
                   name="url"
                   class="form-control @error('url') is-invalid @enderror"
                   value="{{ old('url', $navigation->url ?? '') }}"
                   placeholder="https://example.com or /some-page">
            <div class="form-text">
                Used only when there is no route name, or when the route's link can't be built.
            </div>
        </div>

        <div class="mb-3">
            <label for="sort_order" class="form-label">Sort Order</label>
            <input type="number"
                   id="sort_order"
                   name="sort_order"
                   min="0"
                   class="form-control @error('sort_order') is-invalid @enderror"
                   value="{{ old('sort_order', $navigation->sort_order ?? 0) }}">
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select id="status" name="status" class="form-select">
                <option value="1" @selected((string) old('status', (int) ($navigation->status ?? 1)) === '1')>
                    Active
                </option>
                <option value="0" @selected((string) old('status', (int) ($navigation->status ?? 1)) === '0')>
                    Inactive
                </option>
            </select>
        </div>

        <div class="form-check mb-3">
            <input type="hidden" name="open_new_tab" value="0">
            <input type="checkbox"
                   name="open_new_tab"
                   value="1"
                   class="form-check-input"
                   id="open_new_tab"
                   @checked(old('open_new_tab', $navigation->open_new_tab ?? false))>

            <label class="form-check-label" for="open_new_tab">
                Open in new tab
            </label>
        </div>

    </div>
</div>

<button type="submit" class="btn btn-primary mt-3 float-end">
    Save Navigation
</button>