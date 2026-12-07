<div class="card">
    <div class="card-body">

        <div class="mb-3">
            <label>Page Name *</label>
            <input type="text" name="page_name"
                   class="form-control"
                   value="{{ old('page_name', $page->page_name ?? '') }}"
                   required>
        </div>

        <div class="mb-3">
            <label>Page Slug *</label>
            <input type="text" name="slug"
                   class="form-control"
                   value="{{ old('slug', $page->slug ?? '') }}"
                   required>
            <small class="text-muted">
                Example: homepage, aboutpage, contactpage
            </small>
        </div>

        <hr>

        <h5>SEO Settings</h5>

        <div class="mb-3">
            <label>Meta Title</label>
            <input type="text" name="meta_title"
                   class="form-control"
                   maxlength="255"
                   value="{{ old('meta_title', $page->meta_title ?? '') }}">
        </div>

        <div class="mb-3">
            <label>Meta Keywords</label>
            <textarea name="meta_keywords"
                      class="form-control"
                      rows="3">{{ old('meta_keywords', $page->meta_keywords ?? '') }}</textarea>
        </div>

        <div class="mb-3">
            <label>Meta Description</label>
            <textarea name="meta_description"
                      class="form-control"
                      rows="4"
                      maxlength="500">{{ old('meta_description', $page->meta_description ?? '') }}</textarea>
        </div>

        <div class="mb-3">
            <label>Canonical URL</label>
            <input type="url" name="canonical_url"
                   class="form-control"
                   value="{{ old('canonical_url', $page->canonical_url ?? '') }}">
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-select">
                <option value="1"
                    @selected(old('status', $page->status ?? 1) == 1)>
                    Active
                </option>

                <option value="0"
                    @selected(old('status', $page->status ?? 1) == 0)>
                    Inactive
                </option>
            </select>
        </div>

    </div>
</div>

<button type="submit" class="btn btn-primary mt-3">
    Save Page
</button>