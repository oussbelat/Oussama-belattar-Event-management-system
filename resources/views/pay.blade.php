<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Payment - Secure Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://js.stripe.com/v3/"></script>
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .payment-container {
            padding: 2rem 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .payment-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            max-width: 900px;
            margin: 0 auto;
        }

        .payment-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }

        .payment-body {
            padding: 2rem;
        }

        .event-summary {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        #card-element {
            padding: 15px;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            background: #fff;
            transition: border-color 0.3s ease;
        }

        #card-element:focus-within {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .pay-button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 15px 30px;
            font-size: 18px;
            font-weight: 600;
            border-radius: 10px;
            transition: transform 0.2s ease;
        }

        .pay-button:hover {
            transform: translateY(-2px);
        }

        .pay-button:disabled {
            opacity: 0.6;
            transform: none;
        }

        .security-badges {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 1rem;
        }

        .security-badge {
            background: #f8f9fa;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            color: #6c757d;
        }

        .loading-spinner {
            display: none;
        }

        .payment-methods {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin: 1rem 0;
        }

        .payment-method {
            width: 40px;
            height: 25px;
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
            opacity: 0.7;
        }
    </style>
</head>
<body>

<div class="payment-container d-flex justify-content-center">
    <div class="container">
        <div class="payment-card">
            <div class="payment-header">
                <h2 class="mb-2">
                    <i class="fas fa-credit-card me-2"></i>
                    Secure Payment
                </h2>
                <p class="mb-0 opacity-75">Complete your event registration</p>
            </div>

            <div class="payment-body">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="event-summary">
                            <h5 class="mb-3">
                                <i class="fas fa-calendar-alt text-primary me-2"></i>
                                Order Summary
                            </h5>

                            @if(isset($event) && $event)
                                    <div class="d-flex align-items-center mb-3">
                                        @if($event->image)
                                            <img src="{{ asset('storage/'.$event->image) }}"
                                                 class="rounded me-3" width="60" height="60"
                                                 style="object-fit: cover;">
                                        @else
                                            <div class="bg-primary rounded me-3 d-flex align-items-center justify-content-center"
                                                 style="width: 60px; height: 60px;">
                                                <i class="fas fa-calendar text-white"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <h6 class="mb-1">{{ $event->title }}</h6>
                                            <small class="text-muted">{{ Str::limit($event->description, 50) }}</small>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center">
                                        <span>Event Ticket</span>
                                        <strong class="text-primary">${{ number_format($event->price, 2) }}</strong>
                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <strong>Total</strong>
                                        <strong class="text-primary h5">${{ number_format($event->price, 2) }}</strong>
                                    </div>
                            @else
                                <div class="d-flex justify-content-between align-items-center">
                                    <span>Sample Payment</span>
                                    <strong class="text-primary">$10.00</strong>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong>Total</strong>
                                    <strong class="text-primary h5">$10.00</strong>
                                </div>
                            @endif
                        </div>

                       
                        <div class="text-center">
                            <div class="security-badges">
                                <div class="security-badge">
                                    <i class="fas fa-lock me-1"></i>
                                    SSL Secured
                                </div>
                                <div class="security-badge">
                                    <i class="fas fa-shield-alt me-1"></i>
                                    256-bit Encryption
                                </div>
                            </div>
                        </div>
                    </div>

                  
                    <div class="col-lg-6">
                        <h5 class="mb-3">
                            <i class="fas fa-credit-card text-primary me-2"></i>
                            Payment Details
                        </h5>

                 
                        <div class="payment-methods">
                            <div class="payment-method" style="background-image: url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCA0MCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjQwIiBoZWlnaHQ9IjI0IiByeD0iNCIgZmlsbD0iIzAwNTFBNSIvPgo8cGF0aCBkPSJNMTYuNzUgMTJIMTMuMjVWMTAuNUgxNi43NVYxMloiIGZpbGw9IndoaXRlIi8+CjwvcGF0aD4KPC9zdmc+')"></div>
                            <div class="payment-method" style="background-image: url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCA0MCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjQwIiBoZWlnaHQ9IjI0IiByeD0iNCIgZmlsbD0iI0VCMDAxQiIvPgo8cGF0aCBkPSJNMTYuNzUgMTJIMTMuMjVWMTAuNUgxNi43NVYxMloiIGZpbGw9IndoaXRlIi8+CjwvcGF0aD4KPC9zdmc+')"></div>
                            <div class="payment-method" style="background-image: url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCA0MCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjQwIiBoZWlnaHQ9IjI0IiByeD0iNCIgZmlsbD0iIzAwNzlDMSIvPgo8cGF0aCBkPSJNMTYuNzUgMTJIMTMuMjVWMTAuNUgxNi43NVYxMloiIGZpbGw9IndoaXRlIi8+CjwvcGF0aD4KPC9zdmc+')"></div>
                        </div>

                        <form id="payment-form">
                            @csrf
                            <div class="mb-4">
                                <label class="form-label">Card Information</label>
                                <div id="card-element"></div>
                            </div>

                            <button id="submit" class="btn pay-button text-white w-100 mb-3" type="submit">
                                <span id="button-text">
                                    <i class="fas fa-lock me-2"></i>
                                    Pay Now
                                    @if(isset($event) && $event)
                                        ${{ number_format($event->price, 2) }}
                                    @else
                                        $10.00
                                    @endif
                                </span>
                                <div class="loading-spinner" id="spinner">
                                    <div class="spinner-border spinner-border-sm" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                </div>
                            </button>

                            <div id="payment-message" class="text-center"></div>
                        </form>

                        <div class="text-center mt-3">
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Your payment is processed securely by Stripe
                            </small>
                        </div>

                        <div class="text-center mt-3">
                            <a href="{{ route('events.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>
                                Back to Events
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
  
    const stripePublishableKey = '{{ config("services.stripe.key") }}' || 'pk_test_dummy_key';
    const stripe = Stripe(stripePublishableKey);
    const elements = stripe.elements();

  
    const cardElement = elements.create('card', {
        style: {
            base: {
                fontSize: '16px',
                color: '#424770',
                '::placeholder': {
                    color: '#aab7c4',
                },
            },
            invalid: {
                color: '#9e2146',
            },
        },
    });

    cardElement.mount('#card-element');

    const form = document.getElementById('payment-form');
    const submitButton = document.getElementById('submit');
    const buttonText = document.getElementById('button-text');
    const spinner = document.getElementById('spinner');
    const message = document.getElementById('payment-message');

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        setLoading(true);

        try {
            
            const stripeKey = '{{ config("services.stripe.key") }}';

            if (!stripeKey || stripeKey === 'pk_test_dummy_key') {
                
                const response = await fetch('/payment/simulate', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    },
                    body: JSON.stringify({
                        event_id: '{{ isset($event) && $event ? $event->id : "" }}'
                    })
                });

                const result = await response.json();

                if (result.error) {
                    showMessage(result.error, 'error');
                } else {
                    showMessage('✅ Payment simulation successful! Redirecting...', 'success');
                    setTimeout(() => {
                        window.location.href = result.redirect_url || '{{ route("events.index") }}';
                    }, 2000);
                }
            } else {
                const response = await fetch('/pay', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    },
                    body: JSON.stringify({
                        event_id: '{{ isset($event) && $event ? $event->id : "" }}'
                    })
                });

                const {clientSecret, error: serverError} = await response.json();

                if (serverError) {
                    showMessage(serverError, 'error');
                    setLoading(false);
                    return;
                }

                const {error, paymentIntent} = await stripe.confirmCardPayment(clientSecret, {
                    payment_method: {
                        card: cardElement,
                    }
                });

                if (error) {
                    showMessage(error.message, 'error');
                } else if (paymentIntent.status === 'succeeded') {
                    try {
                        const successResponse = await fetch('/payment/success', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                            },
                            body: JSON.stringify({
                                payment_intent: paymentIntent.id,
                                payment_intent_id: paymentIntent.id,
                                event_id: '{{ isset($event) && $event ? $event->id : "" }}'
                            })
                        });

                        const successResult = await successResponse.json();

                        if (successResult.success) {
                            // Show payment confirmation
                            showPaymentConfirmation();
                            showMessage('✅ Payment successful! Participation recorded. Redirecting...', 'success');

                            // Redirect to dashboard
                            setTimeout(() => {
                                window.location.href = successResult.redirect_url || '{{ route("user.dashboard") }}';
                            }, 3000);
                        } else {
                            showMessage('Payment successful but failed to record participation: ' + (successResult.error || 'Unknown error'), 'error');
                        }
                    } catch (err) {
                        showMessage('Payment successful but failed to record participation: ' + err.message, 'error');
                        //  redirect  ldashboard after settime li darete
                        setTimeout(() => {
                            window.location.href = '{{ route("user.dashboard") }}';
                        }, 5000);
                    }
                }
            }
        } catch (err) {
            showMessage('An unexpected error occurred: ' + err.message, 'error');
        }

        setLoading(false);
    });

    function setLoading(isLoading) {
        if (isLoading) {
            submitButton.disabled = true;
            buttonText.style.display = 'none';
            spinner.style.display = 'inline-block';
        } else {
            submitButton.disabled = false;
            buttonText.style.display = 'inline';
            spinner.style.display = 'none';
        }
    }

    function showMessage(text, type) {
        message.textContent = text;
        message.className = `text-center ${type === 'error' ? 'text-danger' : 'text-success'}`;
    }

    function showPaymentConfirmation() {
        const confirmationHtml = `
            <div class="alert alert-success  border-0 shadow-lg">
                <div class="text-center">
                    <div class="mb-3">
                        <i class="fas fa-check-circle text-success" style="font-size: 3rem;"></i>
                    </div>
                    <h4 class="text-success mb-3">🎉 Payment Successful!</h4>
                    <div class="payment-receipt bg-light p-3 rounded mb-3">
                        <h6 class="mb-2"><strong>Payment Receipt</strong></h6>
                        <div class="row text-start">
                            <div class="col-6"><strong>Event:</strong></div>
                            <div class="col-6">{{ $event->title ?? 'Event' }}</div>
                        </div>
                        <div class="row text-start">
                            <div class="col-6"><strong>Amount Paid:</strong></div>
                            <div class="col-6 text-success"><strong>\${{ number_format($event->price ?? 0, 2) }}</strong></div>
                        </div>
                        <div class="row text-start">
                            <div class="col-6"><strong>Date:</strong></div>
                            <div class="col-6">${new Date().toLocaleDateString()}</div>
                        </div>
                        <div class="row text-start">
                            <div class="col-6"><strong>Event Date:</strong></div>
                            <div class="col-6">{{ $event->event_time ? $event->event_time->format('M d, Y') : 'TBA' }}</div>
                        </div>
                        <div class="row text-start">
                            <div class="col-6"><strong>Location:</strong></div>
                            <div class="col-6">{{ $event->place ?? 'TBA' }}</div>
                        </div>
                        <div class="row text-start">
                            <div class="col-6"><strong>Confirmation #:</strong></div>
                            <div class="col-6"><code>TKT-${Date.now().toString().slice(-6)}</code></div>
                        </div>
                    </div>
                    <p class="mb-3">
                        <i class="fas fa-info-circle text-info me-2"></i>
                        Your ticket has been added to your dashboard. You will be redirected shortly.
                    </p>
                    <div class="d-flex justify-content-center gap-2">
                        <a href="{{ route('user.dashboard') }}" class="btn btn-primary">
                            <i class="fas fa-tachometer-alt me-2"></i>Go to Dashboard
                        </a>
                        <a href="{{ route('events.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-calendar me-2"></i>Browse More Events
                        </a>
                    </div>
                </div>
            </div>
        `;

      
        document.querySelector('.payment-container').innerHTML = confirmationHtml;
    }

    cardElement.on('change', ({error}) => {
        if (error) {
            showMessage(error.message, 'error');
        } else {
            showMessage('', '');
        }
    });
</script>

</body>
</html>
