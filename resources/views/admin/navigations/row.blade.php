@php
    $icons = [
        0 => 'fa fa-folder text-warning',
        1 => 'fa fa-folder-open text-warning',
        2 => 'fa fa-angle-right text-muted',
    ];
    $padding    = [0 => 12, 1 => 40, 2 => 80][$depth] ?? 80;
    $childCount = $item->allChildren->count();
    $link       = $item->link;
@endphp

<tr class="{{ $depth === 0 ? 'table-light' : '' }} {{ $item->status ? '' : 'text-muted' }}">

    {{-- Title --}}
    <td class="text-start {{ $depth === 0 ? 'fw-bold' : ($depth === 1 ? 'fw-semibold' : '') }}"
        style="padding-left: {{ $padding }}px !important;">
        <i class="{{ $icons[$depth] ?? $icons[2] }} me-2"></i>
        {{ $item->title }}

        @if($childCount)
            <span class="badge bg-secondary ms-1">{{ $childCount }}</span>
        @endif

        @if($item->open_new_tab)
            <i class="fa fa-external-link-alt text-muted ms-1" title="Opens in new tab"></i>
        @endif
    </td>

    {{-- Route + resolved link --}}
    <td class="text-start">
        @if($item->route_name)
            <code>{{ $item->route_name }}</code>
        @else
            <span class="badge bg-info text-dark">Custom URL</span>
        @endif

        <div class="small mt-1">
            @if($link === '#')
                <span class="text-danger">
                    <i class="fa fa-exclamation-triangle"></i> No link could be built
                </span>
            @else
                <a href="{{ $link }}" target="_blank" rel="noopener" class="text-decoration-none">
                    {{ \Illuminate\Support\Str::after($link, url('/')) ?: '/' }}
                </a>
            @endif
        </div>
    </td>

    {{-- Parent --}}
    <td class="text-center">
        {{ $item->parent?->title ?? 'Main Menu' }}
    </td>

    {{-- Order --}}
    <td class="text-center">{{ $item->sort_order }}</td>

    {{-- Status --}}
    <td class="text-center">
        @if($item->status)
            <span class="badge bg-success">Active</span>
        @else
            <span class="badge bg-secondary">Inactive</span>
        @endif
    </td>

    {{-- Actions --}}
    <td class="text-center text-nowrap">
        <a href="{{ route('navigations.edit', $item->id) }}" class="btn btn-sm btn-primary">
            Edit
        </a>

        @php
            $confirm = $childCount
                ? "Delete \"{$item->title}\" and all its submenus?"
                : "Delete \"{$item->title}\"?";
        @endphp

        <form action="{{ route('navigations.destroy', $item->id) }}"
              method="POST"
              class="d-inline"
              onsubmit="return confirm(@js($confirm))">
            @csrf
            @method('DELETE')

            <button type="submit" class="btn btn-sm btn-danger">
                Delete
            </button>
        </form>
    </td>

</tr>