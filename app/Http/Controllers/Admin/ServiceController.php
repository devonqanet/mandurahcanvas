<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Userhelper;
use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Servicearea;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    public function index()
    {
        if ($this->isArea()) {
            $serviceareas = Servicearea::orderBy('sort_order')
                ->paginate(15);

            return view('admin.servicearea.index', compact('serviceareas'));
        }

        $services = Service::withCount([
            'images',
            'faqs',
            'beforeAfters'
        ])
        ->orderBy('sort_order')
        ->paginate(15);

        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        if ($this->isArea()) {
            return view('admin.servicearea.create');
        }

        return view('admin.services.create', [
            'serviceareas' => $this->serviceAreaOptions(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateRecord($request);

        $data['slug'] = Str::slug(
            ($data['slug'] ?? '') ?: $data['title']
        );

        // A service is created once, not once per service area.
        unset($data['service_area_id']);

        if ($request->hasFile('banner_image')) {
            $data['banner_image'] = Userhelper::imageuploadHelper(
                $request->file('banner_image'),
                Str::slug($data['title'])
            );
        }

        if ($this->isArea() && $request->hasFile('area_image')) {
            $data['area_image'] = Userhelper::imageuploadHelper(
                $request->file('area_image'),
                Str::slug($data['title'])
            );
        }

        $record = $this->modelClass()::create($data);

        if (! $this->isArea()) {
            $this->uploadGallery($request, $record);
        }

        return redirect()
            ->route($this->routePrefix() . '.edit', $record)
            ->with('success', $this->label() . ' created successfully.');
    }

    public function show($id)
    {
        $record = $this->findRecord($id);

        if ($this->isArea()) {
            return view('admin.servicearea.show', [
                'servicearea' => $record
            ]);
        }

        $record->load([
            'images',
            'faqs',
            'beforeAfters'
        ]);

        return view('admin.services.show', [
            'service' => $record
        ]);
    }

    
    public function edit($id)
    {
        $record = $this->findRecord($id);
    
        if ($this->isArea()) {
            return view('admin.servicearea.edit', [
                'servicearea' => $record
            ]);
        }
    
        $record->load([
            'images',
            'faqs',
            'beforeAfters'
        ]);
    
        return view('admin.services.edit', [
            'service' => $record,
            'serviceareas' => $this->serviceAreaOptions(),
        ]);
    }
    
    
    public function update(Request $request, $id)
    {
        $record = $this->findRecord($id);
    
        // Validate request
        $data = $this->validateRecord($request, $record);
    
        // Generate slug
        $data['slug'] = Str::slug(
            ($data['slug'] ?? '') ?: $data['title']
        );
    
        unset($data['service_area_id']);
    
        // Old and new image folder names
        $oldFolder = Str::slug($record->title);
        $newFolder = Str::slug($data['title']);
    
        // Move existing folder if service title changes
        if ($oldFolder !== $newFolder) {
            $this->moveFolder($oldFolder, $newFolder);
        }
    
        // Ensure destination folder exists
        $folderPath = public_path("images/{$newFolder}");
    
        if (!File::isDirectory($folderPath)) {
            File::makeDirectory($folderPath, 0755, true);
        }
    
        // Upload banner image
        if ($request->hasFile('banner_image')) {
    
            // Delete old banner image from new folder
            $this->deleteImage(
                $newFolder,
                $record->banner_image
            );
    
            $data['banner_image'] = Userhelper::imageuploadHelper(
                $request->file('banner_image'),
                $newFolder
            );
        }
    
        // Upload area image
        if ($this->isArea() && $request->hasFile('area_image')) {
    
            $this->deleteImage(
                $newFolder,
                $record->area_image
            );
    
            $data['area_image'] = Userhelper::imageuploadHelper(
                $request->file('area_image'),
                $newFolder
            );
        }
    
        // Update service record
        $record->update($data);
    
        // Upload gallery images for normal services
        if (!$this->isArea()) {
            $this->uploadGallery($request, $record);
        }
    
        return back()->with(
            'success',
            $this->label() . ' updated successfully.'
        );
    }


/**
 * Move or merge an image folder.
 */



    public function destroy($id)
    {
        $record = $this->findRecord($id);

        $folder = Str::slug($record->title);

        if (! $this->isArea()) {

            foreach ($record->images as $image) {
                $this->deleteImage($folder, $image->image);
                $image->delete();
            }

            foreach ($record->beforeAfters as $item) {
                $this->deleteImage($folder, $item->before_image);
                $this->deleteImage($folder, $item->after_image);

                $item->delete();
            }
        }

        $this->deleteImage($folder, $record->banner_image);

        if ($this->isArea()) {
            $this->deleteImage($folder, $record->area_image);
        }

        $record->delete();

        return redirect()
            ->route($this->routePrefix() . '.index')
            ->with('success', $this->label() . ' deleted successfully.');
    }

    /* Helpers */

    private function isArea(): bool
    {
        return request()->routeIs('service.area.*');
    }

    private function modelClass(): string
    {
        return $this->isArea()
            ? Servicearea::class
            : Service::class;
    }

    private function routePrefix(): string
    {
        return $this->isArea()
            ? 'service.area'
            : 'services';
    }

    private function label(): string
    {
        return $this->isArea()
            ? 'Service area'
            : 'Service';
    }

    private function serviceAreaOptions()
    {
        return Servicearea::orderBy('sort_order')
            ->orderBy('title')
            ->pluck('title', 'id');
    }

    private function findRecord($id): Model
    {
        $class = $this->modelClass();

        return (new $class)->resolveRouteBinding($id)
            ?? abort(404);
    }

    private function validateRecord(
        Request $request,
        ?Model $record = null
    ): array {

        $table = (new ($this->modelClass()))->getTable();

        $rules = [
            'title' => 'required|string|max:255',

            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique($table, 'slug')->ignore($record?->id),
            ],

            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',

            'banner_image' => 'nullable|image|max:5120',
            'banner_subtitle' => 'nullable|string|max:500',

            'heading' => 'nullable|string|max:255',
            'description' => 'nullable|string',

            'status' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ];

        if ($this->isArea()) {

            $rules['area_image'] = 'nullable|image|max:5120';

        } else {

            $rules += [
                'icon' => 'required',

                'service_area_id' => 'nullable|integer|exists:serviceareas,id',

                'gallery' => 'nullable|array',
                'gallery.*' => 'image|max:5120',

                'show_gallery' => 'nullable|boolean',
                'show_faq' => 'nullable|boolean',
                'show_before_after' => 'nullable|boolean',
                'show_related' => 'nullable|boolean',
            ];
        }

        $data = $request->validate($rules);

        foreach ([
            'status',
            'show_gallery',
            'show_faq',
            'show_before_after',
            'show_related'
        ] as $flag) {

            if (isset($rules[$flag]) || array_key_exists($flag, $rules)) {
                $data[$flag] = $request->boolean($flag);
            }
        }

        unset($data['gallery']);

        return $data;
    }

    private function uploadGallery(
        Request $request,
        Service $service
    ): void {

        if (! $request->hasFile('gallery')) {
            return;
        }

        $sort = $service->images()->max('sort_order') ?? -1;

        foreach ($request->file('gallery') as $image) {

            if (! $image || ! $image->isValid()) {
                continue;
            }

            $service->images()->create([
                'image' => Userhelper::imageuploadHelper(
                    $image,
                    Str::slug($service->title)
                ),

                'alt_text' => $service->title,
                'sort_order' => ++$sort,
            ]);
        }
    }

    private function deleteImage(
        string $folder,
        ?string $filename
    ): void {
    
        if (!$filename) {
            return;
        }
    
        $path = public_path("images/{$folder}/{$filename}");
    
        if (File::exists($path)) {
            File::delete($path);
        }
    }

    private function moveFolder(
        string $from,
        string $to
    ): void {
    
        $fromPath = public_path("images/{$from}");
        $toPath = public_path("images/{$to}");
    
        // Nothing to move
        if (!File::isDirectory($fromPath)) {
            return;
        }
    
        // Create destination folder
        if (!File::isDirectory($toPath)) {
            File::makeDirectory($toPath, 0755, true);
        }
    
        // Move all files and subdirectories
        foreach (File::allFiles($fromPath) as $file) {
    
            $relativePath = $file->getRelativePathname();
    
            $destination = $toPath . DIRECTORY_SEPARATOR . $relativePath;
    
            $destinationDirectory = dirname($destination);
    
            if (!File::isDirectory($destinationDirectory)) {
                File::makeDirectory(
                    $destinationDirectory,
                    0755,
                    true
                );
            }
    
            // Avoid overwriting existing files
            if (!File::exists($destination)) {
    
                File::move(
                    $file->getPathname(),
                    $destination
                );
    
            }
        }
    
        // Remove old folder after moving files
        File::deleteDirectory($fromPath);
    }
}
