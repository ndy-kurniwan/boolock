<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Court;
use App\Models\OperatingHour;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OperatingHourController extends Controller
{
    public function index(): View
    {
        return view('admin.operating-hours.index', [
            'operatingHours' => OperatingHour::query()->with('court')->orderBy('day_of_week')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.operating-hours.create', [
            'operatingHour' => new OperatingHour,
            'courts' => Court::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules($request));
        $this->normalizeSchedule($validated, $request);

        OperatingHour::create($validated);

        return redirect()->route('admin.operating-hours.index')->with('status', 'Jam operasional berhasil ditambahkan.');
    }

    public function show(OperatingHour $operatingHour): View
    {
        return view('admin.operating-hours.show', [
            'operatingHour' => $operatingHour->load('court'),
        ]);
    }

    public function edit(OperatingHour $operatingHour): View
    {
        return view('admin.operating-hours.edit', [
            'operatingHour' => $operatingHour,
            'courts' => Court::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, OperatingHour $operatingHour): RedirectResponse
    {
        $validated = $request->validate($this->rules($request, $operatingHour));
        $this->normalizeSchedule($validated, $request);

        $operatingHour->update($validated);

        return redirect()->route('admin.operating-hours.index')->with('status', 'Jam operasional berhasil diperbarui.');
    }

    public function destroy(OperatingHour $operatingHour): RedirectResponse
    {
        $operatingHour->delete();

        return redirect()->route('admin.operating-hours.index')->with('status', 'Jam operasional berhasil dihapus.');
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function rules(Request $request, ?OperatingHour $operatingHour = null): array
    {
        $dayRule = Rule::unique('operating_hours', 'day_of_week')
            ->where(fn ($query) => $query->where('court_id', $request->input('court_id')));

        if ($operatingHour !== null) {
            $dayRule->ignore($operatingHour);
        }

        return [
            'court_id' => ['required', 'integer', 'exists:courts,id'],
            'day_of_week' => ['required', 'integer', 'between:0,6', $dayRule],
            'open_time' => [Rule::requiredIf(! $request->boolean('is_closed')), 'nullable', 'date_format:H:i'],
            'close_time' => [Rule::requiredIf(! $request->boolean('is_closed')), 'nullable', 'date_format:H:i'],
            'is_closed' => ['required', 'boolean'],
        ];
    }

    /**
     * Store closed days with valid required database time values.
     *
     * @param  array<string, mixed>  $validated
     */
    private function normalizeSchedule(array &$validated, Request $request): void
    {
        if ($request->boolean('is_closed')) {
            $validated['open_time'] = '00:00';
            $validated['close_time'] = '00:00';

            return;
        }

        if (CarbonImmutable::createFromFormat('H:i', $validated['close_time'])
            ->lessThanOrEqualTo(CarbonImmutable::createFromFormat('H:i', $validated['open_time']))) {
            throw ValidationException::withMessages([
                'close_time' => 'Jam tutup harus setelah jam buka.',
            ]);
        }
    }
}
