<div class="mb-3">
    <label>Blog Title *</label>
    <input type="text" name="title" class="form-control"
        value="{{ old('title', $blog->title ?? '') }}" required>
</div>

<div class="mb-3">
    <label>Slug</label>
    <input type="text" name="slug" class="form-control"
        value="{{ old('slug', $blog->slug ?? '') }}">
</div>

<div class="mb-3">
    <label>Category</label>
    <input type="text" name="category" class="form-control"
        value="{{ old('category', $blog->category ?? 'Blog') }}" required>
</div>

<div class="mb-3">
    <label>Featured Image</label>
    <input type="file" name="image" class="form-control"
        accept="image/jpeg,image/png,image/webp">

    @if(isset($blog) && $blog->image)
        <img src="{{ asset('images/blogs/'.$blog->image) }}"
             width="120" class="mt-2">
    @endif
</div>

<div class="mb-3">
    <label>Image Alt Text</label>
    <input type="text" name="alt_text" class="form-control"
        value="{{ old('alt_text', $blog->alt_text ?? '') }}">
</div>

<div class="mb-3">
    <label>Short Description *</label>
    <textarea name="short_description" class="form-control"
        rows="4" required>{{ old('short_description', $blog->short_description ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label>Blog Content *</label>
    <textarea name="content" id="content-editor" class="form-control" rows="5" required>{{ old('content', $blog->content ?? '') }}</textarea>
</div>

<hr>

<h5>SEO Settings</h5>

<div class="mb-3">
    <label>Meta Title</label>
    <input type="text" name="meta_title" class="form-control"
        value="{{ old('meta_title', $blog->meta_title ?? '') }}">
</div>

<div class="mb-3">
    <label>Meta Description</label>
    <textarea name="meta_description" class="form-control">{{ old('meta_description', $blog->meta_description ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label>Meta Keywords</label>
    <input type="text" name="meta_keywords" class="form-control"
        value="{{ old('meta_keywords', $blog->meta_keywords ?? '') }}">
</div>

<div class="mb-3">
    <label>Publish Date</label>
    <input type="datetime-local" name="published_at"
        class="form-control"
        value="{{ old('published_at',
            isset($blog) && $blog->published_at
                ? $blog->published_at->format('Y-m-d\TH:i')
                : '') }}">
</div>

<div class="mb-3">
    <label>Status</label>
    <select name="status" class="form-select">
        <option value="0"
            {{ (string)old('status', $blog->status ?? 0) === '0' ? 'selected' : '' }}>
            Draft
        </option>

        <option value="1"
            {{ (string)old('status', $blog->status ?? 0) === '1' ? 'selected' : '' }}>
            Published
        </option>
    </select>
</div>

<!--<script src="https://cdn.ckeditor.com/4.21.0/standard/ckeditor.js"></script>-->

<!--<script>-->
<!--    CKEDITOR.replace('content-editor', {-->
<!--        allowedContent: true,-->
<!--        extraAllowedContent: 'div(*)[*]{*};span(*)[*]{*};p(*)[*]{*};h1 h2 h3 h4 h5 h6; i(*)',-->
<!--        protectedSource: [],-->
<!--        entities: false,-->
<!--        basicEntities: false-->
<!--    });-->
<!--</script>-->
