@csrf

<div class="mb-3">
    <label class="form-label">FAQ Question *</label>

    <input type="text"
           name="question"
           class="form-control @error('question') is-invalid @enderror"
           value="{{ old('question', $faq->question ?? '') }}"
           placeholder="Enter FAQ question"
           required>

    @error('question')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">FAQ Answer *</label>

    <textarea name="answer"
              rows="6"
              class="form-control @error('answer') is-invalid @enderror"
              placeholder="Enter FAQ answer"
              required>{{ old('answer', $faq->answer ?? '') }}</textarea>

    @error('answer')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">

    <div class="col-md-6 mb-3">
        <label class="form-label">Sort Order</label>

        <input type="number"
               name="sort_order"
               class="form-control"
               value="{{ old('sort_order', $faq->sort_order ?? 0) }}">
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Status</label>

        <select name="status" class="form-select">

            <option value="1"
                {{ old('status', $faq->status ?? 1) == 1 ? 'selected' : '' }}>
                Active
            </option>

            <option value="0"
                {{ old('status', $faq->status ?? 1) == 0 ? 'selected' : '' }}>
                Inactive
            </option>

        </select>
    </div>

</div>

<div class="mt-3 float-end">
    <button type="submit" class="btn btn-primary">
        Save FAQ
    </button>

    <a href="{{ route('admin.faqs.index') }}"
       class="btn btn-secondary">
        Cancel
    </a>
</div>
