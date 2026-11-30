<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Court;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class CourtController extends Controller
{
    public function index(): View
    {
        return view('admin.courts.index', [
            'courts' => Court::query()->withCount(['bookings', 'operatingHours'])->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.courts.create', ['court' => new Court]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        if ($request->file('image') !== null) {
            $validated['image'] = $this->storeImage($request->file('image'));
        }

        Court::create($validated);

        return redirect()->route('admin.courts.index')->with('status', 'Lapangan berhasil ditambahkan.');
    }

    public function show(Court $court): View
    {
        return view('admin.courts.show', [
            'court' => $court->loadCount(['bookings', 'operatingHours']),
        ]);
    }

    public function edit(Court $court): View
    {
        return view('admin.courts.edit', compact('court'));
    }

    public function update(Request $request, Court $court): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        if ($request->file('image') !== null) {
            $validated['image'] = $this->storeImage($request->file('image'));
        }

        $oldImage = $court->image;
        $court->update($validated);

        if ($request->file('image') !== null && $oldImage !== null) {
            $this->deleteImage($oldImage);
        }

        return redirect()->route('admin.courts.index')->with('status', 'Lapangan berhasil diperbarui.');
    }

    public function destroy(Court $court): RedirectResponse
    {
        if ($court->bookings()->exists()) {
            return back()->withErrors([
                'court' => 'Lapangan tidak dapat dihapus karena sudah memiliki pemesanan.',
            ]);
        }

        $court->delete();

        if ($court->image !== null) {
            $this->deleteImage($court->image);
        }

        return redirect()->route('admin.courts.index')->with('status', 'Lapangan berhasil dihapus.');
    }

    /**
     * Validation shared by court creation and update.
     *
     * @return array<string, array<int, mixed>>
     */
    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'price_per_hour' => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
            'status' => ['required', Rule::in(['available', 'maintenance', 'inactive'])],
        ];
    }

    private function storeImage(UploadedFile $image): string
    {
        $path = $image->store('courts', 'public');

        if (! is_string($path)) {
            throw new RuntimeException('Foto lapangan gagal disimpan.');
        }

        return $path;
    }

    private function deleteImage(string $path): void
    {
        if (Storage::disk('public')->exists($path) && ! Storage::disk('public')->delete($path)) {
            throw new RuntimeException('Foto lapangan gagal dihapus.');
        }
    }
}
