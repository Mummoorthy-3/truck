<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MoMo Truck | Processing Payment</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #0b0e14;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            font-family: sans-serif;
        }

        .loader {
            border: 4px solid rgba(255, 255, 255, 0.1);
            border-top: 4px solid #6366f1;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto 1rem;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .text {
            color: #f3f4f6;
            text-align: center;
            font-size: 1.25rem;
            font-weight: 500;
        }

        .subtext {
            color: #9ca3af;
            text-align: center;
            margin-top: 0.5rem;
            font-size: 0.9rem;
        }
    </style>
</head>

<body>
    <div>
        <div class="loader"></div>
        <div class="text">Redirecting to Secure Payment...</div>
        <div class="subtext">Please do not close or refresh this page.</div>

        @if(config('app.debug'))
        <div style="text-align: center; margin-top: 2rem;">
            <p style="color: #f59e0b; margin-bottom: 1rem;">(Mock Mode Active - Click below to simulate success)</p>
            <form method="post" action="{{ route('payment.verify') }}">
                @csrf
                <input type="hidden" name="razorpay_mock_success" value="true">
                <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                <input type="hidden" name="razorpay_payment_id" value="MOCK_PAY_{{ time() }}">
                <input type="hidden" name="razorpay_order_id" value="{{ $orderId }}">
                <input type="hidden" name="razorpay_signature" value="MOCK_SIG_{{ time() }}">
                <button type="submit" style="background: #6366f1; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;">
                    Simulate Successful Razorpay Payment
                </button>
            </form>
        </div>
        @endif
    </div>

    <form action="{{ route('payment.verify') }}" method="POST" id="razorpay-form" style="display: none;">
        @csrf
        <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
        <input type="hidden" name="razorpay_signature" id="razorpay_signature">
        <input type="hidden" name="razorpay_order_id" id="razorpay_order_id">
        <input type="hidden" name="plan_id" value="{{ $plan->id }}">
    </form>

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        var options = {
            "key": "{{ $keyId }}",
            "amount": "{{ $plan->price * 100 }}",
            "currency": "INR",
            "name": "MoMo Truck",
            "description": "{{ $plan->name }} Subscription",
            "image": "https://your-logo-url.com/logo.png",
            "order_id": "{{ $orderId }}",
            "handler": function (response) {
                document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
                document.getElementById('razorpay_signature').value = response.razorpay_signature;
                document.getElementById('razorpay_order_id').value = response.razorpay_order_id;
                document.getElementById('razorpay-form').submit();
            },
            "prefill": {
                "name": "{{ $user->name }}",
                "email": "{{ $user->email }}"
            },
            "theme": {
                "color": "#6366f1"
            },
            "modal": {
                "ondismiss": function () {
                    window.location.href = "{{ route('plans') }}";
                }
            }
        };
        var rzp1 = new Razorpay(options);

        window.onload = function () {
            rzp1.open();
        };
    </script>
</body>

</html>