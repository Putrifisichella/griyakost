<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PropertyController extends Controller
{
    public function index(): View
    {
        $properties = Property::query()
            ->orderBy('id')
            ->with([
                'images',
                'roomTypes.rooms.rentals' => fn ($q) => $q->where('status', 'active'),
            ])
            ->get();

        return view('admin.properties.index', compact('properties'));
    }

    public function edit(Property $property): View
    {
        $property->load([
            'images' => fn ($q) => $q->orderByDesc('is_primary')->orderBy('sort_order'),
            'roomTypes.rooms.rentals' => fn ($q) => $q->where('status', 'active'),
        ]);

        return view('admin.properties.edit', compact('property'));
    }

    public function update(Request $request, Property $property): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'address' => ['required', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $property->update([
            'name' => $validated['name'],
            'address' => $validated['address'],
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.properties.edit', $property)
            ->with('success', 'Informasi properti berhasil diperbarui.');
    }

    public function storeImage(Request $request, Property $property): RedirectResponse
    {
        $validated = $request->validate([
            'image' => ['required', 'image', 'max:3072'],
            'caption' => ['nullable', 'string', 'max:150'],
            'is_primary' => ['nullable', 'boolean'],
        ]);

        $path = $request->file('image')->store('properties', 'public');
        $isPrimary = $request->boolean('is_primary') || ! $property->images()->exists();

        if ($isPrimary) {
            $property->images()->update(['is_primary' => false]);
        }

        $property->images()->create([
            'image_path' => $path,
            'caption' => $validated['caption'] ?? $property->name,
            'sort_order' => (int) ($property->images()->max('sort_order') ?? 0) + 1,
            'is_primary' => $isPrimary,
        ]);

        return redirect()
            ->route('admin.properties.edit', $property)
            ->with('success', 'Foto properti berhasil ditambahkan.');
    }

    public function setPrimaryImage(Property $property, PropertyImage $image): RedirectResponse
    {
        abort_unless($image->property_id === $property->id, 404);

        $property->images()->update(['is_primary' => false]);
        $image->update(['is_primary' => true]);

        return redirect()
            ->route('admin.properties.edit', $property)
            ->with('success', 'Foto utama properti berhasil diperbarui.');
    }

    public function destroyImage(Property $property, PropertyImage $image): RedirectResponse
    {
        abort_unless($image->property_id === $property->id, 404);

        if ($image->image_path && Storage::disk('public')->exists($image->image_path)) {
            Storage::disk('public')->delete($image->image_path);
        }

        $wasPrimary = $image->is_primary;
        $image->delete();

        if ($wasPrimary) {
            $fallback = $property->images()->orderBy('sort_order')->first();
            $fallback?->update(['is_primary' => true]);
        }

        return redirect()
            ->route('admin.properties.edit', $property)
            ->with('success', 'Foto properti berhasil dihapus.');
    }

    public function storeRoomType(Request $request, Property $property): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'monthly_price' => ['required', 'integer', 'min:0'],
            'capacity' => ['required', 'integer', 'min:1', 'max:10'],
            'description' => ['nullable', 'string', 'max:1000'],
            'facilities_text' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $slug = Str::slug($validated['name']);

        $request->merge(['generated_slug' => $slug]);
        $request->validate([
            'generated_slug' => [
                Rule::unique('room_types', 'slug')->where('property_id', $property->id),
            ],
        ], [
            'generated_slug.unique' => 'Tipe kamar dengan nama serupa sudah ada di properti ini.',
        ]);

        $property->roomTypes()->create([
            'name' => $validated['name'],
            'slug' => $slug,
            'monthly_price' => $validated['monthly_price'],
            'capacity' => $validated['capacity'],
            'description' => $validated['description'] ?? null,
            'facilities' => $this->parseFacilities($validated['facilities_text'] ?? ''),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('admin.properties.edit', $property)
            ->with('success', 'Tipe kamar baru berhasil ditambahkan.');
    }

    public function updateRoomType(Request $request, RoomType $roomType): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'monthly_price' => ['required', 'integer', 'min:0'],
            'capacity' => ['required', 'integer', 'min:1', 'max:10'],
            'description' => ['nullable', 'string', 'max:1000'],
            'facilities_text' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $roomType->update([
            'name' => $validated['name'],
            'monthly_price' => $validated['monthly_price'],
            'capacity' => $validated['capacity'],
            'description' => $validated['description'] ?? null,
            'facilities' => $this->parseFacilities($validated['facilities_text'] ?? ''),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.properties.edit', $roomType->property_id)
            ->with('success', "Tipe kamar {$roomType->name} berhasil diperbarui.");
    }

    public function storeRoom(Request $request, RoomType $roomType): RedirectResponse
    {
        $validated = $request->validate([
            'room_number' => [
                'required',
                'string',
                'max:30',
                Rule::unique('rooms', 'room_number')->where('room_type_id', $roomType->id),
            ],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $roomType->rooms()->create([
            'room_number' => $validated['room_number'],
            'notes' => $validated['notes'] ?? null,
            'is_active' => true,
        ]);

        return redirect()
            ->route('admin.properties.edit', $roomType->property_id)
            ->with('success', "Kamar {$validated['room_number']} berhasil ditambahkan.");
    }

    public function updateRoom(Request $request, Room $room): RedirectResponse
    {
        $validated = $request->validate([
            'room_number' => [
                'required',
                'string',
                'max:30',
                Rule::unique('rooms', 'room_number')
                    ->where('room_type_id', $room->room_type_id)
                    ->ignore($room->id),
            ],
            'is_active' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $room->update([
            'room_number' => $validated['room_number'],
            'is_active' => $request->boolean('is_active'),
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('admin.properties.edit', $room->roomType->property_id)
            ->with('success', "Data kamar {$room->room_number} berhasil diperbarui.");
    }

    public function destroyRoom(Room $room): RedirectResponse
    {
        $propertyId = $room->roomType->property_id;

        if ($room->rentals()->exists()) {
            return redirect()
                ->route('admin.properties.edit', $propertyId)
                ->with('error', 'Kamar yang sudah memiliki riwayat sewa tidak dapat dihapus. Nonaktifkan kamar sebagai gantinya.');
        }

        $room->delete();

        return redirect()
            ->route('admin.properties.edit', $propertyId)
            ->with('success', 'Kamar berhasil dihapus.');
    }

    private function parseFacilities(string $text): ?array
    {
        $items = array_values(array_filter(array_map(
            static fn (string $line): string => trim($line),
            preg_split('/[\r\n,]+/', $text) ?: []
        )));

        return $items !== [] ? $items : null;
    }
}
