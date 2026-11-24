<?php

namespace App\Http\Controllers;

use App\CalendarSourceType;
use App\Http\Requests\ImportCalendarRequest;
use App\Models\CalendarEvent;
use App\Models\CalendarSource;
use App\Services\CalendarImporter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CalendarController extends Controller
{
    /**
     * Display the imported calendar events.
     */
    public function index(Request $request): Response
    {
        $userId = $request->user()->id;

        return Inertia::render('Calendar/Index', [
            'events' => CalendarEvent::where('user_id', $userId)
                ->with(['calendarSource', 'course'])
                ->when($request->input('source'), fn ($query, string $sourceId): mixed => $query->where('calendar_source_id', $sourceId))
                ->when($request->input('search'), fn ($query, string $search): mixed => $query->where('title', 'like', '%'.$search.'%'))
                ->orderBy('starts_at')
                ->paginate(20)
                ->withQueryString(),
            'sources' => CalendarSource::where('user_id', $userId)->orderBy('name')->get(),
            'filters' => $request->only(['source', 'search']),
        ]);
    }

    /**
     * Import an ICS file exported from Google or Apple Calendar.
     */
    public function import(ImportCalendarRequest $request, CalendarImporter $importer): RedirectResponse
    {
        $contents = (string) $request->file('calendar_file')->get();

        if (! str_contains(strtoupper($contents), 'BEGIN:VCALENDAR')) {
            return redirect()->back()->withErrors([
                'calendar_file' => 'Failā nav atrasts derīgs ICS kalendārs.',
            ]);
        }

        $sourceType = CalendarSourceType::from($request->string('source_type')->toString());
        $sourceName = $request->string('name')->toString() ?: $sourceType->label().' · '.now()->toDateString();

        $source = CalendarSource::firstOrCreate(
            [
                'user_id' => $request->user()->id,
                'name' => $sourceName,
                'source_type' => $sourceType,
            ],
            ['imported_at' => now()],
        );

        $source->update(['imported_at' => now()]);

        $events = $importer->parse($contents);
        $imported = 0;

        foreach ($events as $event) {
            CalendarEvent::updateOrCreate(
                [
                    'user_id' => $request->user()->id,
                    'calendar_source_id' => $source->id,
                    'external_uid' => $event['uid'],
                ],
                [
                    'title' => $event['title'],
                    'description' => $event['description'],
                    'location' => $event['location'],
                    'starts_at' => $event['starts_at'],
                    'ends_at' => $event['ends_at'],
                    'all_day' => $event['all_day'],
                ],
            );

            $imported++;
        }

        return redirect()->route('calendar.index')
            ->with('success', "Importēti {$imported} kalendāra notikumi.");
    }

    /**
     * Remove a single calendar event.
     */
    public function destroyEvent(CalendarEvent $calendarEvent): RedirectResponse
    {
        $this->authorize('delete', $calendarEvent);

        $calendarEvent->delete();

        return redirect()->route('calendar.index')->with('success', 'Kalendāra notikums ir dzēsts.');
    }
}
