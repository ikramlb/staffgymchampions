<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<style>
    @import url('https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;600;700&display=swap');

    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
        font-family: 'Rajdhani', 'Arial', sans-serif;
        background: #ffffff;
        color: #111;
        font-size: 14px;
    }

    /* ── PAGE WRAPPER ── */
    .page {
        width: 100%;
        min-height: 297mm;
        padding: 0;
        position: relative;
    }

    /* ── HEADER ── */
    .header {
        background: #0a0a12;
        padding: 32px 40px;
        position: relative;
        overflow: hidden;
    }
    .header::after {
        content: '';
        position: absolute;
        bottom: 0; left: 0; right: 0;
        height: 3px;
        background: linear-gradient(90deg, #e8001d, #ff2040, #e8001d);
    }
    .header-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .logo-area {
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .logo-img {
        width: 72px;
        height: 72px;
        object-fit: contain;
        flex-shrink: 0;
    }
    .gym-name {
        font-size: 26px;
        font-weight: 700;
        color: #ffffff;
        letter-spacing: 3px;
        text-transform: uppercase;
        line-height: 1;
    }
    .gym-name em {
        color: #e8001d;
        font-style: normal;
    }
    .gym-sub {
        font-size: 10px;
        color: #c9a84c;
        letter-spacing: 4px;
        text-transform: uppercase;
        margin-top: 4px;
    }
    .invoice-label {
        text-align: right;
    }
    .invoice-title {
        font-size: 32px;
        font-weight: 700;
        color: #e8001d;
        letter-spacing: 4px;
        text-transform: uppercase;
        line-height: 1;
    }
    .invoice-num {
        font-size: 12px;
        color: rgba(255,255,255,0.65);
        letter-spacing: 2px;
        margin-top: 4px;
    }
    .invoice-date {
        font-size: 11px;
        color: rgba(255,255,255,0.5);
        letter-spacing: 1px;
        margin-top: 2px;
    }

    /* ── RED ACCENT BAR ── */
    .accent-bar {
        background: #e8001d;
        height: 4px;
        width: 100%;
    }

    /* ── BODY ── */
    .body {
        padding: 36px 40px;
    }

    /* ── MEMBER INFO ── */
    .section-title {
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 4px;
        text-transform: uppercase;
        color: #e8001d;
        margin-bottom: 12px;
        padding-bottom: 6px;
        border-bottom: 1px solid #f0f0f0;
    }

    .info-grid {
        display: table;
        width: 100%;
        margin-bottom: 32px;
    }
    .info-col {
        display: table-cell;
        width: 50%;
        vertical-align: top;
        padding-right: 20px;
    }
    .info-col:last-child { padding-right: 0; }

    .info-row {
        display: flex;
        margin-bottom: 8px;
        align-items: baseline;
    }
    .info-key {
        font-size: 10px;
        font-weight: 600;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: #555;
        width: 110px;
        flex-shrink: 0;
    }
    .info-val {
        font-size: 14px;
        font-weight: 600;
        color: #111;
        letter-spacing: 1px;
    }

    /* ── SUBSCRIPTION TABLE ── */
    .sub-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 28px;
        font-size: 13px;
    }
    .sub-table thead tr {
        background: #0a0a12;
        color: #fff;
    }
    .sub-table thead th {
        padding: 12px 16px;
        text-align: left;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 3px;
        text-transform: uppercase;
    }
    .sub-table tbody td {
        padding: 14px 16px;
        border-bottom: 1px solid #f0f0f0;
        color: #222;
        font-weight: 500;
        letter-spacing: 0.5px;
    }
    .sub-table tbody tr:nth-child(even) td {
        background: #fafafa;
    }
    .badge {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 2px;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
    }
    .badge-active   { background: #1a7a3c; color: #ffffff; border: 1px solid #145c2e; }
    .badge-expiring { background: #b9720a; color: #ffffff; border: 1px solid #8f5807; }
    .badge-expired  { background: #c0001a; color: #ffffff; border: 1px solid #8f0013; }

    /* ── TOTAL BOX ── */
    .total-section {
        display: table;
        width: 100%;
        margin-bottom: 32px;
    }
    .total-spacer { display: table-cell; width: 55%; }
    .total-box {
        display: table-cell;
        width: 45%;
        background: #0a0a12;
        border-radius: 3px;
        padding: 20px 24px;
        vertical-align: top;
    }
    .total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }
    .total-row:last-child { margin-bottom: 0; }
    .total-label {
        font-size: 10px;
        font-weight: 600;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: rgba(255,255,255,0.6);
    }
    .total-val {
        font-size: 13px;
        font-weight: 600;
        color: rgba(255,255,255,0.85);
        letter-spacing: 1px;
    }
    .total-divider {
        border: none;
        border-top: 1px solid rgba(255,255,255,0.15);
        margin: 10px 0;
    }
    .total-final-label {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: rgba(255,255,255,0.85);
    }
    .total-final-val {
        font-size: 22px;
        font-weight: 700;
        color: #c9a84c;
        letter-spacing: 2px;
    }

    /* ── STATUS STRIP ── */
    .status-strip {
        background: #f7f7f7;
        border: 1px solid #eee;
        border-left: 4px solid #e8001d;
        border-radius: 2px;
        padding: 12px 16px;
        margin-bottom: 32px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .status-dot {
        width: 8px; height: 8px;
        border-radius: 50%;
        flex-shrink: 0;
    }
    .dot-active   { background: #1a7a3c; }
    .dot-expiring { background: #b9720a; }
    .dot-expired  { background: #c0001a; }
    .status-text {
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 1px;
        color: #333;
    }

    /* ── FOOTER ── */
    .footer {
        position: absolute;
        bottom: 0; left: 0; right: 0;
        background: #0a0a12;
        padding: 16px 40px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .footer::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 2px;
        background: linear-gradient(90deg, #e8001d, #ff2040, #e8001d);
    }
    .footer-left {
        font-size: 10px;
        color: rgba(255,255,255,0.5);
        letter-spacing: 2px;
        text-transform: uppercase;
    }
    .footer-mid {
        font-size: 10px;
        color: rgba(201,168,76,0.85);
        letter-spacing: 2px;
        text-transform: uppercase;
    }
    .footer-right {
        font-size: 10px;
        color: rgba(255,255,255,0.4);
        letter-spacing: 1px;
    }

    /* ── WATERMARK ── */
    .watermark {
        position: fixed;
        top: 50%; left: 50%;
        transform: translate(-50%, -50%) rotate(-35deg);
        font-size: 80px;
        font-weight: 900;
        letter-spacing: 8px;
        text-transform: uppercase;
        color: rgba(232,0,29,0.04);
        white-space: nowrap;
        pointer-events: none;
        z-index: 0;
    }
</style>
</head>
<body>
<div class="page">
    <div class="watermark">GYM CHAMPIONS</div>

    <!-- HEADER -->
    <div class="header">
        <div class="header-inner">
            <div class="logo-area">
                <img class="logo-img" src="{{ public_path('images/logo.png') }}" alt="Logo">
                <div>
                    <div class="gym-name">Staff<em>Gym</em>Champions</div>
                    <div class="gym-sub">Elite Member Management</div>
                </div>
            </div>
            <div class="invoice-label">
                <div class="invoice-title">Invoice</div>
                <div class="invoice-num">#SGC-{{ str_pad($member->id, 5, '0', STR_PAD_LEFT) }}</div>
                <div class="invoice-date">{{ now()->format('d / m / Y') }}</div>
            </div>
        </div>
    </div>

    <div class="accent-bar"></div>

    <!-- BODY -->
    <div class="body">

        <!-- MEMBER INFO -->
        <div class="section-title">Member Information</div>
        <div class="info-grid">
            <div class="info-col">
                <div class="info-row">
                    <span class="info-key">Full Name</span>
                    <span class="info-val">{{ $member->full_name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-key">CIN</span>
                    <span class="info-val">{{ $member->cin }}</span>
                </div>
                <div class="info-row">
                    <span class="info-key">Phone</span>
                    <span class="info-val">{{ $member->phone }}</span>
                </div>
                @if($member->address)
                <div class="info-row">
                    <span class="info-key">Address</span>
                    <span class="info-val">{{ $member->address }}</span>
                </div>
                @endif
            </div>
            <div class="info-col">
                <div class="info-row">
                    <span class="info-key">Registered By</span>
                    <span class="info-val">{{ $staff->name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-key">Issue Date</span>
                    <span class="info-val">{{ now()->format('d/m/Y') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-key">Start Date</span>
                    <span class="info-val">{{ $member->start_date->format('d/m/Y') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-key">End Date</span>
                    <span class="info-val">{{ $member->end_date->format('d/m/Y') }}</span>
                </div>
            </div>
        </div>

        <!-- STATUS -->
        <div class="status-strip">
            <div class="status-dot dot-{{ $member->status === 'active' ? 'active' : ($member->status === 'expiring_soon' ? 'expiring' : 'expired') }}"></div>
            <span class="status-text">
                Subscription Status:
                <strong>
                    {{ $member->status === 'active' ? 'ACTIVE' : ($member->status === 'expiring_soon' ? 'EXPIRING SOON' : 'EXPIRED') }}
                </strong>
                —
                @if($member->days_left > 0)
                    {{ $member->days_left }} days remaining
                @else
                    Expired {{ abs($member->days_left) }} days ago
                @endif
            </span>
        </div>

        <!-- SUBSCRIPTION TABLE -->
        <div class="section-title">Subscription Details</div>
        <table class="sub-table">
            <thead>
                <tr>
                    <th>Description</th>
                    <th>Duration</th>
                    <th>Start</th>
                    <th>End</th>
                    <th>Status</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Gym Membership</strong><br><span style="font-size:11px;color:#666;">{{ $member->subscription_label }} Subscription</span></td>
                    <td>{{ $member->subscription_label }}</td>
                    <td>{{ $member->start_date->format('d/m/Y') }}</td>
                    <td>{{ $member->end_date->format('d/m/Y') }}</td>
                    <td>
                        <span class="badge badge-{{ $member->status === 'active' ? 'active' : ($member->status === 'expiring_soon' ? 'expiring' : 'expired') }}">
                            {{ $member->status === 'active' ? 'Active' : ($member->status === 'expiring_soon' ? 'Expiring' : 'Expired') }}
                        </span>
                    </td>
                    <td><strong>{{ number_format($member->price, 2) }} DH</strong></td>
                </tr>
            </tbody>
        </table>

        <!-- TOTAL -->
        <div class="total-section">
            <div class="total-spacer"></div>
            <div class="total-box">
                <div class="total-row">
                    <span class="total-label">Subtotal</span>
                    <span class="total-val">{{ number_format($member->price, 2) }} DH</span>
                </div>
                <div class="total-row">
                    <span class="total-label">Tax</span>
                    <span class="total-val">0.00 DH</span>
                </div>
                <hr class="total-divider">
                <div class="total-row">
                    <span class="total-final-label">Total</span>
                    <span class="total-final-val">{{ number_format($member->price, 2) }} DH</span>
                </div>
            </div>
        </div>

        <div style="font-size:10px;color:#777;letter-spacing:1px;text-align:center;margin-top:16px;">
            Thank you for choosing StafGymChampions — Keep pushing your limits!
        </div>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        <span class="footer-left">StafGymChampions</span>
        <span class="footer-mid">Elite Member System</span>
        <span class="footer-right">Invoice #SGC-{{ str_pad($member->id, 5, '0', STR_PAD_LEFT) }} — {{ now()->format('Y') }}</span>
    </div>
</div>
</body>
</html>