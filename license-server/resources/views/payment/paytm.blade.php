<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MoMo Truck | Paytm Checkout</title>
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
            border-top: 4px solid #00baf2;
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
            margin-bottom: 2rem;
        }

        .mock-btn {
            background: #00baf2;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1rem;
        }
    </style>
</head>

<body>
    <div>
        <div class="loader"></div>
        <div class="text">Redirecting to Paytm...</div>
        <div class="subtext">Please do not close or refresh this page.</div>

        <!-- This form would normally auto-submit to Paytm's secure URL -->
        <form method="post" action="https://securegw-stage.paytm.in/order/process" name="paytm_form" id="paytm_form"
            style="display:none;">
            @foreach($paytmParams as $name => $value)
                <input type="hidden" name="{{ $name }}" value="{{ $value }}">
            @endforeach
            <input type="hidden" name="CHECKSUMHASH" value="{{ $checksum }}">
        </form>

        <!-- Mock button for testing locally since we don't have a real Paytm checksum generator running -->
        <div style="text-align: center;">
            <p style="color: #f59e0b; margin-bottom: 1rem;">(Mock Mode Active - Click below to simulate success)</p>
            <form method="post" action="{{ route('payment.verify') }}">
                @csrf
                <input type="hidden" name="paytm_mock_success" value="true">
                <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                <input type="hidden" name="TXNID" value="MOCK_PTM_{{ time() }}">
                <button type="submit" class="mock-btn">Simulate Successful Paytm Payment</button>
            </form>
        </div>
    </div>

    <script type="text/javascript">
        // Real implementation would uncomment this
        // document.paytm_form.submit();
    </script>
</body>

</html>