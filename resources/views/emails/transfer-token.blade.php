<!DOCTYPE html>
<html>
<head>
    <title>Your Transfer Token</title>
    <style>
        body { font-family: 'Inter', sans-serif; background: #f4f4f4; padding: 20px; }
        .container { max-width: 500px; margin: 0 auto; background: white; border-radius: 12px; padding: 30px; }
        .header { text-align: center; margin-bottom: 30px; }
        .logo { color: #0D5152; font-size: 24px; font-weight: bold; }
        .logo span { color: #F27457; }
        .token-box { background: #0D5152; padding: 30px; border-radius: 8px; text-align: center; margin: 20px 0; }
        .token-label { color: #A0CDCD; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; }
        .token { font-size: 48px; letter-spacing: 8px; font-weight: bold; color: white; }
        .expires { color: #F27457; font-size: 14px; text-align: center; }
        .footer { text-align: center; margin-top: 30px; color: #A0CDCD; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">Vault<span>Bank</span></div>
        </div>
        
        <p style="color: #0D5152;">Hello {{ $user->name }},</p>
        <p style="color: #666;">You're about to transfer <strong>${{ number_format($amount, 2) }}</strong>. Use the token below to complete your transfer.</p>
        
        <div class="token-box">
            <div class="token-label">Verification Token</div>
            <div class="token">{{ $token }}</div>
        </div>
        
        <p class="expires">⏰ This token expires in 15 minutes</p>
        
        <div class="footer">
            <p>This is an automated message. Please do not reply.</p>
            <p>&copy; {{ date('Y') }} VaultBank. All rights reserved.</p>
        </div>
    </div>
</body>
</html>