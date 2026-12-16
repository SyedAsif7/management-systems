<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AL-TAQWA Verification Code</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #FAF9F5;
            font-family: 'Georgia', serif, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            color: #14261F;
        }
        table {
            border-collapse: collapse;
        }
        .email-wrapper {
            width: 100%;
            background-color: #FAF9F5;
            padding: 30px 15px;
        }
        .email-container {
            max-width: 580px;
            margin: 0 auto;
            background-color: #FFFFFF;
            border-radius: 16px;
            overflow: hidden;
            border: 2px solid #C9A35A;
            box-shadow: 0 8px 30px rgba(6, 61, 46, 0.08);
        }
        .header-banner {
            background: linear-gradient(135deg, #063D2E 0%, #0A5C45 100%);
            padding: 30px 20px 24px 20px;
            text-align: center;
            border-bottom: 3px solid #C9A35A;
        }
        .bismillah {
            font-size: 11px;
            color: #C9A35A;
            letter-spacing: 2px;
            font-weight: bold;
            margin-bottom: 10px;
            text-transform: uppercase;
        }
        .brand-title {
            color: #FFFFFF;
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin: 0;
        }
        .brand-motto {
            color: #D4AF37;
            font-size: 10.5px;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            margin-top: 6px;
        }
        .content-body {
            padding: 32px 30px 28px 30px;
            text-align: center;
            color: #2D3748;
            line-height: 1.6;
        }
        .greeting {
            font-size: 16px;
            color: #063D2E;
            font-weight: bold;
            margin-bottom: 12px;
        }
        .purpose-badge {
            display: inline-block;
            background-color: #FAF8F2;
            color: #063D2E;
            border: 1px solid #C9A35A;
            padding: 5px 16px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 0.5px;
            margin-bottom: 20px;
            text-transform: uppercase;
        }
        .otp-box {
            background-color: #FAF8F2;
            border: 2px dashed #C9A35A;
            border-radius: 12px;
            padding: 18px 24px;
            margin: 22px auto;
            max-width: 320px;
        }
        .otp-code {
            font-size: 34px;
            font-weight: bold;
            letter-spacing: 10px;
            color: #063D2E;
            font-family: 'Courier New', Courier, monospace;
            padding-left: 10px;
        }
        .security-note {
            font-size: 12px;
            color: #718096;
            margin-top: 24px;
            padding-top: 18px;
            border-top: 1px solid #E2E8F0;
        }
        .footer-banner {
            background-color: #063D2E;
            color: #A0AEC0;
            font-size: 11px;
            text-align: center;
            padding: 18px 20px;
            line-height: 1.5;
        }
        .footer-banner a {
            color: #C9A35A;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="email-wrapper">
    <div class="email-container">
        <!-- Header Banner -->
        <div class="header-banner">
            <div class="bismillah">&#9670; BISMILLAHIR RAHMANIR RAHEEM &#9670;</div>
            <h1 class="brand-title">AL-TAQWA INSTITUTE OF ISLAMIC STUDIES</h1>
            <div class="brand-motto">Taleem &bull; Tarbiyah &bull; Tazkiyah</div>
        </div>

        <!-- Body Content -->
        <div class="content-body">
            <div class="purpose-badge">{{ $purposeTitle }}</div>

            <div class="greeting">Assalamu Alaikum wa Rahmatullahi wa Barakatuh,</div>

            <p style="font-size: 14.5px; color: #4A5568; margin-top: 4px;">
                {{ $purposeMessage }}
            </p>

            <div class="otp-box">
                <div style="font-size: 11px; color: #9F7E3A; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 6px;">
                    Your One-Time Verification Code
                </div>
                <div class="otp-code">{{ $otpCode }}</div>
            </div>

            <p style="font-size: 13px; color: #E53E3E; font-weight: 600; margin-top: 10px;">
                &#9200; Valid for 10 minutes only.
            </p>

            <div class="security-note">
                <strong>Important Security Notice:</strong> Never share this code with anyone, including AL-TAQWA staff. If you did not initiate this request, please safely ignore this email.
            </div>
        </div>

        <!-- Footer -->
        <div class="footer-banner">
            AL-TAQWA Institute of Islamic Studies &bull; Official Digital Sanctuary<br>
            <a href="https://www.altaqwauniversity.com">altaqwauniversity.com</a> &bull; Seeking Knowledge is an Obligation
        </div>
    </div>
</div>

</body>
</html>
