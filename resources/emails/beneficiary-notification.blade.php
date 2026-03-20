<!DOCTYPE html>
<html>
<head>
    <title>You've received money</title>
    <style>
        body { font-family: 'Inter', sans-serif; background: #f4f4f4; padding: 20px; }
        .container { max-width: 500px; margin: 0 auto; background: white; border-radius: 12px; padding: 30px; }
        .header { text-align: center; margin-bottom: 30px; }
        .logo { color: #0D5152; font-size: 24px; font-weight: bold; }
        .logo span { color: #F27457; }
        .amount-box { background: #03A6A6; padding: 30px; border-radius: 8px; text-align: center; margin: 20px 0; }
        .amount { font-size: 48px; font-weight: bold; color: white; }
        .details { background: #F2FAFA; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #A0CDCD; }
        .row:last-child { border-bottom: none; }
        .label { color: #A0CDCD; }
        .value { color: #0D5152; font-weight: 500; }
        .footer { text-align: center; margin-top: 30px; color: #A0CDCD; font-size: 12px; }
        .button { background: #0D5152; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px; display: inline-block; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">Vault<span>Bank</span></div>
        </div>
        
        <p style="color: #0D5152; font-size: 18px;">Hello,</p>
        <p style="color: #666;">You've received a transfer from a VaultBank customer.</p>
        
        <div class="amount-box">
            <div style="color: rgba(255,255,255,0.8); font-size: 14px; margin-bottom: 10px;">Amount Received</div>
            <div class="amount">${{ number_format($transferDetails['amount'], 2) }}</div>
        </div>
        
        <div class="details">
            <div class="row">
                <span class="label">From</span>
                <span class="value">{{ $transferDetails['sender_name'] }}</span>
            </div>
            <div class="row">
                <span class="label">Account</span>
                <span class="value">**** {{ substr($transferDetails['sender_account'], -4) }}</span>
            </div>
            <div class="row">
                <span class="label">Date</span>
                <span class="value">{{ now()->format('M d, Y h:i A') }}</span>
            </div>
            <div class="row">
                <span class="label">Reference</span>
                <span class="value">{{ $transferDetails['reference'] }}</span>
            </div>
            @if(!empty($transferDetails['description']))
            <div class="row">
                <span class="label">Description</span>
                <span class="value">{{ $transferDetails['description'] }}</span>
            </div>
            @endif
        </div>
        
        <div style="text-align: center; margin-top: 30px;">
            <p style="color: #666; margin-bottom: 20px;">The funds should be available in your account immediately.</p>
            <a href="#" class="button">View Transaction</a>
        </div>
        
        <div class="footer">
            <p>This is an automated notification. Please do not reply.</p>
            <p>&copy; {{ date('Y') }} VaultBank. All rights reserved.</p>
        </div>
    </div>
</body>
</html>