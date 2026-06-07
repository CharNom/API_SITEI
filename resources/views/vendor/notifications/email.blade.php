<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Creed Creatives</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&family=Inter:wght@400;500&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            line-height: 1.6;
            background: linear-gradient(135deg, #0a1128 0%, #1e3a5f 100%);
            padding: 40px 20px;
        }
        
        .email-wrapper {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }
        
        .email-header {
            background: linear-gradient(135deg, #0a1f44 0%, #1a3a5c 50%, #0a1f44 100%);
            padding: 40px 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .email-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 107, 0, 0.1) 0%, transparent 70%);
            animation: pulse 8s ease-in-out infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.5; }
            50% { transform: scale(1.1); opacity: 0.8; }
        }
        
        .logo-container {
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }
        
        .logo {
            max-width: 180px;
            height: auto;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.2));
        }
        
        .company-name {
            font-family: 'Outfit', sans-serif;
            font-size: 28px;
            font-weight: 700;
            color: #ffffff;
            margin-top: 15px;
            letter-spacing: 0.5px;
            position: relative;
            z-index: 1;
        }
        
        .header-accent {
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, #ff6b00, #ff8c00);
            margin: 15px auto 0;
            border-radius: 2px;
            position: relative;
            z-index: 1;
        }
        
        .email-body {
            padding: 45px 35px;
            background: #ffffff;
        }
        
        .greeting {
            font-family: 'Outfit', sans-serif;
            font-size: 26px;
            font-weight: 700;
            color: #dc2626;
            margin-bottom: 25px;
            line-height: 1.3;
        }
        
        .content-text {
            font-size: 15px;
            color: #4b5563;
            margin-bottom: 20px;
            line-height: 1.7;
        }
        
        .action-container {
            text-align: center;
            margin: 35px 0;
        }
        
        .action-button {
            display: inline-block;
            padding: 16px 40px;
            font-family: 'Outfit', sans-serif;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);
            color: #ffffff;
        }
        
        .action-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }
        
        .action-button:hover::before {
            left: 100%;
        }
        
        .action-button:hover {
            background: linear-gradient(135deg, #b91c1c 0%, #dc2626 100%);
            box-shadow: 0 6px 20px rgba(220, 38, 38, 0.3);
            transform: translateY(-2px);
        }
        
        .divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, #e5e7eb, transparent);
            margin: 35px 0;
        }
        
        .warning-box {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 20px;
            border-radius: 8px;
            margin: 25px 0;
        }
        
        .warning-box p {
            color: #92400e;
            font-size: 14px;
            margin: 0;
            line-height: 1.6;
        }
        
        .info-box {
            background: #f0f9ff;
            border-left: 4px solid #0284c7;
            padding: 20px;
            border-radius: 8px;
            margin: 25px 0;
        }
        
        .info-box p {
            color: #075985;
            font-size: 14px;
            margin: 0;
            line-height: 1.6;
        }
        
        .salutation {
            font-size: 15px;
            color: #4b5563;
            margin-top: 30px;
        }
        
        .company-signature {
            font-weight: 600;
            color: #0a1f44;
            margin-top: 5px;
        }
        
        .email-footer {
            background: #f9fafb;
            padding: 30px 35px;
            border-top: 3px solid #ff6b00;
        }
        
        .subcopy {
            font-size: 13px;
            color: #6b7280;
            line-height: 1.6;
            padding: 20px;
            background: #ffffff;
            border-left: 4px solid #ff6b00;
            border-radius: 8px;
        }
        
        .subcopy-url {
            color: #0a1f44;
            word-break: break-all;
            font-weight: 500;
            text-decoration: none;
        }
        
        .footer-branding {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
        }
        
        .footer-text {
            font-size: 12px;
            color: #9ca3af;
            line-height: 1.5;
        }
        
        .footer-link {
            color: #ff6b00;
            text-decoration: none;
            font-weight: 500;
        }
        
        .footer-link:hover {
            text-decoration: underline;
        }
        
        /* Responsive */
        @media only screen and (max-width: 600px) {
            body {
                padding: 20px 10px;
            }
            
            .email-header {
                padding: 30px 20px;
            }
            
            .company-name {
                font-size: 24px;
            }
            
            .email-body {
                padding: 30px 25px;
            }
            
            .greeting {
                font-size: 22px;
            }
            
            .action-button {
                padding: 14px 30px;
                font-size: 15px;
            }
            
            .email-footer {
                padding: 25px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <!-- Header -->
        <div class="email-header">
            <div class="logo-container">
                <img src="https://creedcreatives.com/wp-content/uploads/2022/07/Creed-Light.png" alt="Creed Creatives" class="logo">
            </div>
            <div class="company-name">Creed Creatives</div>
            <div class="header-accent"></div>
        </div>
        
        <!-- Body -->
        <div class="email-body">
            {{-- Greeting --}}
            @if (! empty($greeting))
                <h1 class="greeting">{{ $greeting }}</h1>
            @else
                <h1 class="greeting">Reset Password</h1>
            @endif

            {{-- Intro Lines --}}
            @foreach ($introLines as $line)
                <p class="content-text">{{ $line }}</p>
            @endforeach

            {{-- Warning Box --}}
            <div class="warning-box">
                <p><strong>⚠️ Perhatian:</strong> Link reset password ini akan kadaluarsa dalam 60 menit. Jika Anda tidak meminta reset password, abaikan email ini.</p>
            </div>

            {{-- Action Button --}}
            @isset($actionText)
                <div class="action-container">
                    <a href="{{ $actionUrl }}" class="action-button" target="_blank">
                        {{ $actionText }}
                    </a>
                </div>
            @endisset

            {{-- Info Box --}}
            <div class="info-box">
                <p><strong>💡 Tips Keamanan:</strong> Pastikan password baru Anda kuat dengan kombinasi huruf besar, huruf kecil, angka, dan simbol. Minimal 8 karakter.</p>
            </div>

            {{-- Outro Lines --}}
            @if (count($outroLines) > 0)
                <div class="divider"></div>
                @foreach ($outroLines as $line)
                    <p class="content-text">{{ $line }}</p>
                @endforeach
            @endif

            {{-- Salutation --}}
            <div class="salutation">
                @if (! empty($salutation))
                    {{ $salutation }}
                @else
                    @lang('Salam,')
                @endif
                <div class="company-signature">Tim Security Creed Creatives</div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="email-footer">
            {{-- Subcopy --}}
            @isset($actionText)
                <div class="subcopy">
                    @lang(
                        "If you're having trouble clicking the \":actionText\" button, copy and paste the URL below into your web browser:",
                        [
                            'actionText' => $actionText,
                        ]
                    )
                    <br><br>
                    <a href="{{ $actionUrl }}" class="subcopy-url" target="_blank">{{ $displayableActionUrl }}</a>
                </div>
            @endisset
            
            <div class="footer-branding">
                <p class="footer-text">
                    © {{ date('Y') }} Creed Creatives. All rights reserved.<br>
                    Email ini dikirim dari sistem otomatis untuk keamanan akun Anda.<br>
                    Jika Anda memiliki pertanyaan, hubungi <a href="mailto:support@creedcreatives.com" class="footer-link">support@creedcreatives.com</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>