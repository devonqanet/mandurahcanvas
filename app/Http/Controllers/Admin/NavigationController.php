<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Navigation;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

class NavigationController extends Controller
{
    /** 0 = main menu, 1 = area (Mandurah), 2 = service (Camper Trailers). */
    private const MAX_DEPTH = 2;

    public function index()
    {
        $navigations = Navigation::with('allChildren.allChildren')
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->paginate(15);

        // Give every child its parent (no extra queries) so ->link can be
        // built for service items, which need their area.
        foreach ($navigations as $navigation) {
            $this->linkParents($navigation);
        }

        return view('admin.navigations.index', compact('navigations'));
    }

    public function create()
    {
        $parents = $this->parentOptions();

        return view('admin.navigations.create', compact('parents'));
    }

    public function store(Request $request)
    {
        Navigation::create($this->validateNavigation($request));

        return redirect()
            ->route('navigations.index')
            ->with('success', 'Navigation created successfully.');
    }

    public function edit(Navigation $navigation)
    {
        $parents = $this->parentOptions($navigation);

        return view('admin.navigations.edit', compact('navigation', 'parents'));
    }

    public function update(Request $request, Navigation $navigation)
    {
        $navigation->update($this->validateNavigation($request, $navigation));

        return redirect()
            ->route('navigations.index')
            ->with('success', 'Navigation updated successfully.');
    }

    public function destroy(Navigation $navigation)
    {
        $all = $this->allItems();
        $ids = array_merge([$navigation->id], $this->descendantIds($all, $navigation->id));

        // Delete the item and every level below it in one go, so the
        // ON DELETE SET NULL foreign key can't turn submenus into top-level menus.
        DB::transaction(fn () => Navigation::whereIn('id', $ids)->delete());

        $count = count($ids) - 1;

        return redirect()
            ->route('navigations.index')
            ->with('success', $count
                ? "Navigation and {$count} submenu item(s) deleted successfully."
                : 'Navigation deleted successfully.');
    }

    /* ================================================================ */
    /* Validation                                                        */
    /* ================================================================ */

    private function validateNavigation(Request $request, ?Navigation $navigation = null): array
    {
        $all = $this->allItems();

        $validated = $request->validate([
            'title' => 'required|string|max:255',

            'route_name' => [
                'nullable',
                'string',
                'max:255',
                function ($attribute, $value, $fail) {
                    if (filled($value) && ! Route::has(trim($value))) {
                        $fail("The route \"{$value}\" does not exist.");
                    }
                },
            ],

            'url' => 'nullable|string|max:2048|required_without:route_name',

            'parent_id' => [
                'nullable',
                'integer',
                'exists:navigations,id',
                function ($attribute, $value, $fail) use ($navigation, $all) {
                    if (! $value) {
                        return;
                    }

                    $value = (int) $value;

                    if ($navigation && $value === $navigation->id) {
                        $fail('A navigation item cannot be its own parent.');
                        return;
                    }

                    if ($navigation && in_array($value, $this->descendantIds($all, $navigation->id), true)) {
                        $fail('A navigation item cannot be moved under one of its own submenus.');
                        return;
                    }

                    $newDepth = $this->depthOf($all, $value) + 1;
                    $height   = $navigation ? $this->subtreeHeight($all, $navigation->id) : 0;

                    if ($newDepth + $height > self::MAX_DEPTH) {
                        $fail('Menus can only be 3 levels deep (Main › Area › Service).');
                    }
                },
            ],

            'sort_order' => 'nullable|integer|min:0',
            'status'     => 'required|boolean',
        ], [
            'url.required_without' => 'Enter a Laravel route name or a custom URL.',
        ]);

        $validated['route_name']   = filled($validated['route_name'] ?? null) ? trim($validated['route_name']) : null;
        $validated['url']          = filled($validated['url'] ?? null) ? trim($validated['url']) : null;
        $validated['parent_id']    = ($validated['parent_id'] ?? null) ?: null;
        $validated['sort_order']   = (int) ($validated['sort_order'] ?? 0);
        $validated['open_new_tab'] = $request->boolean('open_new_tab'); // unchecked → false

        return $validated;
    }

    /* ================================================================ */
    /* Tree helpers                                                      */
    /* ================================================================ */

    /** Every navigation row, keyed by id. */
    private function allItems(): Collection
    {
        return Navigation::orderBy('sort_order')
            ->get(['id', 'title', 'parent_id', 'sort_order'])
            ->keyBy('id');
    }

    /** 0 for a top-level item, 1 for its child, and so on. */
    private function depthOf(Collection $all, ?int $id): int
    {
        $depth = -1;
        $seen  = [];

        while ($id && ! isset($seen[$id]) && $all->has($id)) {
            $seen[$id] = true;
            $depth++;
            $id = $all[$id]->parent_id;
        }

        return $depth;
    }

    private function descendantIds(Collection $all, int $id): array
    {
        $byParent = $all->groupBy('parent_id');
        $ids      = [];
        $queue    = [$id];

        while ($queue) {
            $current = array_shift($queue);

            foreach ($byParent->get($current, collect()) as $child) {
                if (! in_array($child->id, $ids, true)) {
                    $ids[]   = $child->id;
                    $queue[] = $child->id;
                }
            }
        }

        return $ids;
    }

    /** How many levels sit below this item (0 if it has no children). */
    private function subtreeHeight(Collection $all, int $id, int $guard = 0): int
    {
        if ($guard > 10) {
            return 0;
        }

        $children = $all->where('parent_id', $id);

        if ($children->isEmpty()) {
            return 0;
        }

        return 1 + $children->max(fn ($c) => $this->subtreeHeight($all, $c->id, $guard + 1));
    }

    /**
     * Options for the "Parent Menu" dropdown, in tree order:
     *   Services
     *   Services › Mandurah
     * Only items that can still take children; never the item itself
     * or anything below it.
     */
    private function parentOptions(?Navigation $navigation = null): array
    {
        $all      = $this->allItems();
        $byParent = $all->groupBy(fn ($n) => $n->parent_id ?? 0);

        $excluded = $navigation
            ? array_merge([$navigation->id], $this->descendantIds($all, $navigation->id))
            : [];

        $height = $navigation ? $this->subtreeHeight($all, $navigation->id) : 0;

        $options = [];

        $walk = function ($parentKey, $depth, $prefix) use (&$walk, &$options, $byParent, $excluded, $height) {
            foreach ($byParent->get($parentKey, collect())->sortBy('sort_order') as $item) {
                if (in_array($item->id, $excluded, true)) {
                    continue;
                }

                $label = $prefix ? $prefix . ' › ' . $item->title : $item->title;

                // Item can be a parent if the moved item (plus its own children) still fits.
                if ($depth + 1 + $height <= self::MAX_DEPTH) {
                    $options[] = ['id' => $item->id, 'label' => $label, 'depth' => $depth];
                }

                if ($depth + 1 < self::MAX_DEPTH) {
                    $walk($item->id, $depth + 1, $label);
                }
            }
        };

        $walk(0, 0, '');

        return $options;
    }

    private function linkParents(Navigation $navigation): void
    {
        foreach ($navigation->allChildren as $child) {
            $child->setRelation('parent', $navigation);
            $this->linkParents($child);
        }
    }
}