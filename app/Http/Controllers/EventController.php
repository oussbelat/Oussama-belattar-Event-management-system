<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;

class EventController extends Controller
{
    // User: create event
    public function create()
    {
        return view('create-event');
    }

    public function store(Request $request)
    {
       
        \Log::info('Event creation attempt', [
            'user_id' => session('user_id'),
            'user_role' => session('role'),
            'request_data' => $request->all()
        ]);

        // Check if user is sign in
        if (!session('user_id')) {
            return redirect()->route('signin')->with('error', 'Please login to create events.');
        }

        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'event_time' => 'required|date|after:now',
                'place' => 'required|string|max:255',
                'image' => 'nullable|image|max:2048',
                'price' => 'nullable|numeric|min:0',
            ]);

            $imagePath = null;
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('events', 'public');
            }

            $event = Event::create([
                'title' => $request->title,
                'description' => $request->description,
                'event_time' => $request->event_time,
                'place' => $request->place,
                'image' => $imagePath,
                'price' => $request->price ?? 0,
                'status' => 'under_review',
                'user_id' => session('user_id'),
            ]);

            \Log::info('Event created successfully', ['event_id' => $event->id]);

            return redirect()->back()->with('success', "Event '{$event->title}' has been submitted for review. You will be notified once it's approved.");

        } catch (\Exception $e) {
            \Log::error('Event creation failed', [
                'error' => $e->getMessage(),
                'user_id' => session('user_id')
            ]);

            return redirect()->back()->with('error', 'Failed to create event: ' . $e->getMessage());
        }
    }

    //  edit event org
    public function edit(Event $event)
    {
        // Check if org dyalo event this event
        if ($event->user_id !== session('user_id')) {
            return redirect()->route('organisateur.dashboard')->with('error', 'You can only edit your own events.');
        }

        // Check if event is not under review 
        if ($event->status === 'under_review') {
            return redirect()->route('organisateur.dashboard')->with('error', 'Cannot edit event while it is under review.');
        }

        return view('edit-event', compact('event'));
    }

    // Organisateur: update event
    public function update(Request $request, Event $event)
    {
       
        if ($event->user_id !== session('user_id')) {
            return redirect()->route('organisateur.dashboard')->with('error', 'You can only edit your own events.');
        }

       
        if ($event->status === 'under_review') {
            return redirect()->route('organisateur.dashboard')->with('error', 'Cannot edit event while it is under review.');
        }

        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'event_time' => 'required|date|after:now',
                'place' => 'required|string|max:255',
                'image' => 'nullable|image|max:2048',
                'price' => 'nullable|numeric|min:0',
            ]);

            $imagePath = $event->image; 
            if ($request->hasFile('image')) {
               
                if ($event->image && \Storage::disk('public')->exists($event->image)) {
                    \Storage::disk('public')->delete($event->image);
                }
                $imagePath = $request->file('image')->store('events', 'public');
            }

            $event->update([
                'title' => $request->title,
                'description' => $request->description,
                'event_time' => $request->event_time,
                'place' => $request->place,
                'image' => $imagePath,
                'price' => $request->price ?? 0,
                'status' => 'under_review', 
            ]);

            \Log::info('Event updated successfully', ['event_id' => $event->id, 'user_id' => session('user_id')]);

            return redirect()->route('organisateur.dashboard')->with('success', "Event '{$event->title}' has been updated and submitted for review again.");

        } catch (\Exception $e) {
            \Log::error('Event update failed', [
                'error' => $e->getMessage(),
                'event_id' => $event->id,
                'user_id' => session('user_id')
            ]);

            return redirect()->back()->with('error', 'Failed to update event: ' . $e->getMessage());
        }
    }

    // Admin: list event b lpagination
    public function adminIndex()
    {
        $events = Event::with('user')->orderBy('created_at', 'desc')->paginate(10); // 10 events per page for admin
        return view('admin.events', compact('events'));
    }

    // Admin: update event 
    public function updateStatus(Request $request, Event $event)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        $event->status = $request->status;
        $event->save();

        return redirect()->back()->with('success', 'Event status updated successfully.');
    }

    // Admin: delete event
    public function destroy(Event $event)
    {
        try {
          
            \Log::info('Admin deleting event', [
                'event_id' => $event->id,
                'event_title' => $event->title,
                'admin_user_id' => session('user_id')
            ]);

          
            $participationsCount = $event->participations()->count();
            $event->participations()->delete();

         
            if ($event->image) {
                \Storage::disk('public')->delete($event->image);
            }

            // Delete the event
            $eventTitle = $event->title;
            $event->delete();

            return redirect()->back()->with('success', "Event '{$eventTitle}' deleted successfully. {$participationsCount} participations were also removed.");

        } catch (\Exception $e) {
            \Log::error('Failed to delete event', [
                'event_id' => $event->id,
                'error' => $e->getMessage()
            ]);

            return redirect()->back()->with('error', 'Failed to delete event: ' . $e->getMessage());
        }
    }

    // User:  approved events 
    public function showApproved()
    {
        $events = Event::approved()->with('user')->orderBy('created_at', 'desc')->paginate(6); // 6 events per page
        return view('show', compact('events'));
    }

    // User: event details
    public function show($id)
    {
        $event = Event::findOrFail($id);
        return view('detailsshow', compact('event')); 
    }
}
