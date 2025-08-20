<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\EventParticipation;
use Stripe\Stripe;
use Stripe\PaymentIntent;

class PaymentController extends Controller
{
    public function __construct()
    {
        // Stripe  key
        Stripe::setApiKey(config('services.stripe.secret') ?: 'sk_test_dummy_key');
    }

   
    public function showPaymentPage(Request $request)
    {
        $eventId = $request->get('event_id');
        $event = null;

        if ($eventId) {
            $event = Event::find($eventId);
            if (!$event || $event->status !== 'approved') {
                return redirect()->route('events.index')->with('error', 'Event not found or not available.');
            }

            
            if ($event->price <= 0) {
                return redirect()->route('events.index')->with('info', 'This is a free event. Please use the "Participate (Free)" button.');
            }

            // USR LOG IN
            if (!session('user_id')) {
                return redirect()->route('signin')->with('error', 'Please login to purchase event tickets.');
            }

            //USR PRC
            if ($event->hasParticipant(session('user_id'))) {
                return redirect()->route('user.dashboard')->with('info', 'You have already purchased this event.');
            }
        }

        return view('pay', compact('event'));
    }

   //CRT PM
    public function createPaymentIntent(Request $request)
    {
        try {
            $eventId = $request->get('event_id');
            $amount = 1000; 
            $description = 'Sample Payment';

         
            if ($eventId) {
                $event = Event::find($eventId);
                if (!$event) {
                    return response()->json(['error' => 'Event not found'], 404);
                }

                // Check EVN FREE
                if ($event->price <= 0) {
                    return response()->json(['error' => 'This is a free event. Please use the free participation option.'], 400);
                }

                
                if (!session('user_id')) {
                    return response()->json(['error' => 'Please login to purchase tickets'], 401);
                }

               
                if ($event->hasParticipant(session('user_id'))) {
                    return response()->json(['error' => 'You have already purchased this event'], 400);
                }

                $amount = $event->price * 100; 
                $description = "Ticket for: {$event->title}";
            }

          
            $paymentIntent = PaymentIntent::create([
                'amount' => $amount,
                'currency' => 'usd',
                'description' => $description,
                'metadata' => [
                    'event_id' => $eventId,
                    'user_id' => session('user_id'),
                ],
            ]);

            return response()->json([
                'clientSecret' => $paymentIntent->client_secret,
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

   
    public function handlePaymentSuccess(Request $request)
    {
        try {
         
            $paymentIntentId = $request->get('payment_intent') ?? $request->get('payment_intent_id');

            if (!$paymentIntentId) {
                \Log::error('Payment success called without payment intent ID', [
                    'request_data' => $request->all()
                ]);
                return response()->json(['error' => 'Payment intent ID required'], 400);
            }

            \Log::info('Processing payment success', [
                'payment_intent_id' => $paymentIntentId,
                'user_id' => session('user_id')
            ]);

           
            $paymentIntent = PaymentIntent::retrieve($paymentIntentId);

            \Log::info('Retrieved payment intent from Stripe', [
                'payment_intent_id' => $paymentIntentId,
                'status' => $paymentIntent->status,
                'amount' => $paymentIntent->amount,
                'metadata' => $paymentIntent->metadata->toArray()
            ]);

            if ($paymentIntent->status !== 'succeeded') {
                return response()->json(['error' => 'Payment not successful'], 400);
            }

            $eventId = $paymentIntent->metadata->event_id ?? null;
            $userId = $paymentIntent->metadata->user_id ?? null;

            if (!$eventId || !$userId) {
                \Log::error('Missing metadata in payment intent', [
                    'payment_intent_id' => $paymentIntentId,
                    'event_id' => $eventId,
                    'user_id' => $userId,
                    'metadata' => $paymentIntent->metadata->toArray()
                ]);
                return response()->json(['error' => 'Missing event or user information'], 400);
            }

            if ($eventId && $userId) {
                $event = Event::find($eventId);
                
                if ($event) {
                  
                    $participation = EventParticipation::firstOrCreate([
                        'user_id' => $userId,
                        'event_id' => $eventId,
                    ], [
                        'type' => 'paid',
                        'amount_paid' => $paymentIntent->amount / 100, 
                        'status' => 'paid',
                        'participated_at' => now(),
                    ]);

                  
                    \Log::info('Participation created via real Stripe payment', [
                        'participation_id' => $participation->id,
                        'user_id' => $participation->user_id,
                        'event_id' => $participation->event_id,
                        'type' => $participation->type,
                        'amount_paid' => $participation->amount_paid,
                        'status' => $participation->status,
                        'payment_intent_id' => $paymentIntentId
                    ]);

                  
                    session(['last_participation_id' => $participation->id]);
                    session(['dashboard_refresh' => time()]);
                    session(['force_dashboard_refresh' => true]);

                    // USR NTF
                    $buyer = \App\Models\User::find($userId);

                    // Create NTF ORG
                    \App\Models\Notification::create([
                        'user_id' => $event->user_id, 
                        'type' => 'purchase',
                        'title' => '💰 New Purchase!',
                        'message' => "{$buyer->name} purchased '{$event->title}' for \$" . number_format($event->price, 2),
                        'data' => [
                            'event_id' => $event->id,
                            'event_title' => $event->title,
                            'buyer_id' => $buyer->id,
                            'buyer_name' => $buyer->name,
                            'amount_paid' => $event->price,
                            'payment_method' => 'stripe'
                        ]
                    ]);

                    // Send payment confirmation 
                    try {
                        \Mail::to($buyer->email)->send(new \App\Mail\PaymentConfirmation($participation));
                    } catch (\Exception $e) {
                        \Log::warning('Failed to send payment confirmation email', [
                            'user_id' => $buyer->id,
                            'participation_id' => $participation->id,
                            'error' => $e->getMessage()
                        ]);
                    }

                    return response()->json([
                        'success' => true,
                        'message' => '🎉 Payment Successful! Redirecting to dashboard...',
                        'payment_details' => [
                            'event_title' => $event->title,
                            'amount_paid' => number_format($event->price, 2),
                            'payment_date' => now()->format('M d, Y - h:i A'),
                            'event_date' => $event->event_time ? $event->event_time->format('M d, Y - h:i A') : 'TBA',
                            'event_location' => $event->place,
                            'participation_id' => $participation->id,
                            'confirmation_number' => 'TKT-' . str_pad($participation->id, 6, '0', STR_PAD_LEFT),
                            'payment_method' => 'Stripe'
                        ],
                        'redirect_url' => route('user.dashboard')
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Payment successful!',
            ]);

        } catch (\Exception $e) {
            \Log::error('Payment success handling failed', [
                'error' => $e->getMessage(),
                'payment_intent_id' => $paymentIntentId ?? 'unknown',
                'user_id' => session('user_id'),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'error' => 'Failed to process payment success: ' . $e->getMessage(),
                'redirect_url' => route('user.dashboard')
            ], 500);
        }
    }

    public function simulatePayment(Request $request)
    {
        try {
            $eventId = $request->get('event_id');

            if (!session('user_id')) {
                return response()->json(['error' => 'Please login first'], 401);
            }

            if (!$eventId) {
                return response()->json(['error' => 'Event ID is required'], 400);
            }

            $event = Event::find($eventId);
            if (!$event) {
                return response()->json(['error' => 'Event not found'], 404);
            }

            // Check if event is free
            if ($event->price <= 0) {
                return response()->json(['error' => 'This is a free event. Please use the free participation option.'], 400);
            }

            // Check if user already participated
            if ($event->hasParticipant(session('user_id'))) {
                return response()->json(['error' => 'You have already purchased this event'], 400);
            }

            // Create participation 
            $participation = EventParticipation::create([
                'user_id' => session('user_id'),
                'event_id' => $eventId,
                'type' => 'paid',
                'amount_paid' => $event->price,
                'status' => 'paid',
                'participated_at' => now(),
            ]);

        
            \Log::info('Participation created via payment simulation', [
                'participation_id' => $participation->id,
                'user_id' => $participation->user_id,
                'event_id' => $participation->event_id,
                'type' => $participation->type,
                'amount_paid' => $participation->amount_paid,
                'status' => $participation->status
            ]);

            
            session(['last_participation_id' => $participation->id]);
            session(['dashboard_refresh' => time()]);

           
            $buyer = \App\Models\User::find(session('user_id'));

           
            \App\Models\Notification::create([
                'user_id' => $event->user_id, 
                'type' => 'purchase',
                'title' => '💰 New Purchase!',
                'message' => "{$buyer->name} purchased a ticket for '{$event->title}' for \$" . number_format($event->price, 2),
                'data' => [
                    'event_id' => $event->id,
                    'event_title' => $event->title,
                    'buyer_id' => $buyer->id,
                    'buyer_name' => $buyer->name,
                    'amount_paid' => $event->price,
                ]
            ]);

           
            try {
                \Mail::to($buyer->email)->send(new \App\Mail\PaymentConfirmation($participation));
            } catch (\Exception $e) {
                \Log::warning('Failed to send payment confirmation email', [
                    'user_id' => $buyer->id,
                    'participation_id' => $participation->id,
                    'error' => $e->getMessage()
                ]);
            }

            
            session()->forget('user_participations_cache');
            session(['force_dashboard_refresh' => true]);

            return response()->json([
                'success' => true,
                'message' => "🎉 Payment Successful! Redirecting to dashboard...",
                'payment_details' => [
                    'event_title' => $event->title,
                    'amount_paid' => number_format($event->price, 2),
                    'payment_date' => now()->format('M d, Y - h:i A'),
                    'event_date' => $event->event_time ? $event->event_time->format('M d, Y - h:i A') : 'TBA',
                    'event_location' => $event->place,
                    'participation_id' => $participation->id,
                    'confirmation_number' => 'TKT-' . str_pad($participation->id, 6, '0', STR_PAD_LEFT)
                ],
                'redirect_url' => route('user.dashboard')
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
