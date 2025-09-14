@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Complete Payment</div>

                <div class="card-body">
                    <h4>Order Summary</h4>
                    <p><strong>Order ID:</strong> #{{ $order->id }}</p>
                    <p><strong>Total Amount:</strong> ${{ number_format($order->total_amount, 2) }}</p>

                    <div id="payment-form">
                        <form id="payment-form">
                            <div id="card-element" class="form-control mb-3" style="height: 40px; padding: 10px;"></div>
                            <button id="submit-button" class="btn btn-primary w-100">
                                Pay ${{ number_format($order->total_amount, 2) }}
                            </button>
                        </form>
                    </div>

                    <div id="payment-message" class="mt-3" style="display: none;"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Load Stripe.js -->
<script src="https://js.stripe.com/v3/"></script>
<script>
    const stripe = Stripe('{{ config('services.stripe.key') }}');
    const elements = stripe.elements();
    const cardElement = elements.create('card');
    cardElement.mount('#card-element');

    const form = document.getElementById('payment-form');
    const submitButton = document.getElementById('submit-button');
    const paymentMessage = document.getElementById('payment-message');

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        
        submitButton.disabled = true;
        paymentMessage.style.display = 'none';

        try {
            const { error } = await stripe.createPaymentMethod({
                type: 'card',
                card: cardElement,
            });

            if (error) {
                throw error;
            }

            const response = await fetch('{{ route('payment.create-session') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ order_id: {{ $order->id }} })
            });

            const session = await response.json();

            if (session.error) {
                throw new Error(session.error);
            }

            const { error: redirectError } = await stripe.redirectToCheckout({
                sessionId: session.id
            });

            if (redirectError) {
                throw redirectError;
            }

        } catch (error) {
            paymentMessage.style.display = 'block';
            paymentMessage.innerHTML = `<div class="alert alert-danger">${error.message}</div>`;
            submitButton.disabled = false;
        }
    });
</script>
@endsection