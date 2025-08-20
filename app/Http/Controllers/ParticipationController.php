<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\EventParticipation;

class ParticipationController extends Controller
{
    
    public function participateFree(Event $event)
    {
       
        if (!session('user_id')) {
            return redirect()->route('signin')->with('error', 'Please login to participate in events.');
        }

       
        if ($event->status !== 'approved') {
            return redirect()->back()->with('error', 'This event is not available for participation.');
        }

       
        if ($event->price > 0) {
            return redirect()->back()->with('error', 'This is a paid event. Please use the payment option.');
        }

        
        if ($event->hasParticipant(session('user_id'))) {
            return redirect()->back()->with('info', 'You are already registered for this event.');
        }

     
        $participation = EventParticipation::create([
            'user_id' => session('user_id'),
            'event_id' => $event->id,
            'type' => 'free',
            'amount_paid' => 0,
            'status' => 'registered',
            'participated_at' => now(),
        ]);

       
        $participant = \App\Models\User::find(session('user_id'));

        //  nTF  organisateur
        \App\Models\Notification::create([
            'user_id' => $event->user_id, 
            'type' => 'participation',
            'title' => '👥 New Participant!',
            'message' => "{$participant->name} joined your free event '{$event->title}'",
            'data' => [
                'event_id' => $event->id,
                'event_title' => $event->title,
                'participant_id' => $participant->id,
                'participant_name' => $participant->name,
            ]
        ]);

       
        \Log::info('New free participation notification', [
            'event_id' => $event->id,
            'event_title' => $event->title,
            'participant_name' => $participant->name,
            'participant_email' => $participant->email,
            'organisateur_id' => $event->user_id,
            'participation_time' => now()
        ]);

        return redirect()->route('user.dashboard')->with('success', "Successfully registered for '{$event->title}'! Check your dashboard.");
    }

    /**
     * Buy/participate in a paid event.
     */
    public function participatePaid(Event $event)
    {
        // Check if user is logged in
        if (!session('user_id')) {
            return redirect()->route('signin')->with('error', 'Please login to purchase event tickets.');
        }

        // Check if event is approved
        if ($event->status !== 'approved') {
            return redirect()->back()->with('error', 'This event is not available for purchase.');
        }

        // Check if event is paid
        if ($event->price <= 0) {
            return redirect()->back()->with('error', 'This is a free event. Please use the free participation option.');
        }

        // Check if user MECHAREKE
        if ($event->hasParticipant(session('user_id'))) {
            return redirect()->back()->with('info', 'You have already purchased this event.');
        }

        // Redirect to payment page
        return redirect()->route('payment.page', ['event_id' => $event->id]);
    }

    
    public function cancel(Event $event)
    {
       
        if (!session('user_id')) {
            return redirect()->route('signin')->with('error', 'Please login first.');
        }

        
        $participation = EventParticipation::where('user_id', session('user_id'))
                                         ->where('event_id', $event->id)
                                         ->first();

        if (!$participation) {
            return redirect()->back()->with('error', 'You are not registered for this event.');
        }

     
        $participation->update(['status' => 'cancelled']);

        return redirect()->back()->with('success', 'Successfully cancelled your participation.');
    }
}
