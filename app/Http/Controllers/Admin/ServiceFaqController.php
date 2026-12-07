<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceFaq;
use Illuminate\Http\Request;

class ServiceFaqController extends Controller
{
    public function store(Request $request, Service $service)
    {
        $data = $this->validateFaq($request);

        $service->faqs()->create($data);

        return back()->with('success', 'FAQ added successfully.');
    }

    public function update(Request $request, ServiceFaq $faq)
    {
        $faq->update($this->validateFaq($request));

        return back()->with('success', 'FAQ updated successfully.');
    }

    public function destroy(ServiceFaq $faq)
    {
        $faq->delete();

        return back()->with('success', 'FAQ deleted successfully.');
    }

    private function validateFaq(Request $request): array
    {
        $data = $request->validate([
            'question'   => 'required|string|max:500',
            'answer'     => 'required|string',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
