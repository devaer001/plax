<!DOCTYPE html>
<html>
<head>
    <title>Transfer Notification</title>
    <style>
        body { font-family: 'Inter', sans-serif; background: #f4f4f4; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 12px; padding: 30px; }
        .header { text-align: center; margin-bottom: 30px; }
        .logo { color: #0D5152; font-size: 24px; font-weight: bold; }
        .logo span { color: #F27457; }
        .details { background: #F2FAFA; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #A0CDCD; }
        .row:last-child { border-bottom: none; }
        .label { color: #A0CDCD; }
        .value { color: #0D5152; font-weight: 600; }
        .footer { text-align: center; margin-top: 30px; color: #A0CDCD; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">Vault<span>Bank</span></div>
            <p style="color: #0D5152; margin-top: 5px;">Secure Transfer Notification</p>
        </div>
        
        @if($type == 'sender')
            <p style="color: #0D5152;">Your transfer has been processed successfully.</p>
        @else
            <p style="color: #0D5152;">Incoming Wire.</p>
        @endif
        
        <div class="details">
            <div class="row">
                <span class="label">Amount</span>
                <span class="value">${{ number_format($transferDetails['amount'], 2) }}</span>
            </div>
            <div class="row">
                <span class="label">From</span>
                <span class="value">{{ $transferDetails['from_account'] }}</span>
            </div>
            <div class="row">
                <span class="label">To</span>
                <span class="value">{{ $transferDetails['to_account'] }}</span>
            </div>
            @if(!empty($transferDetails['description']))
            <div class="row">
                <span class="label">Description</span>
                <span class="value">{{ $transferDetails['description'] }}</span>
            </div>
            @endif
            <div class="row">
                <span class="label">Date & Time</span>
                <span class="value">{{ now()->format('M d, Y · h:i A') }}</span>
            </div>
            <div class="row">
                <span class="label">Reference</span>
                <span class="value">{{ $transferDetails['reference'] }}</span>
            </div>
        </div>
        @if($type == 'sender')
        <div style="text-align: center; margin-top: 20px;">
            <a href="{{ url('/dashboard/transactions') }}" style="background: #0D5152; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px; display: inline-block;">
                View Transaction
            </a>
        </div>
        @endif

        <div class="footer">
            <p>This is an automated message. Please do not reply to this email.</p>
            <p>&copy; {{ date('Y') }} VaultBank. All rights reserved.</p>
        </div>
    </div>
</body>
</html>