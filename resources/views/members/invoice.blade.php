<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<style>
    @import url('https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&display=swap');

    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
        font-family: 'Rajdhani', 'Arial', sans-serif;
        background: #ffffff;
        color: #111;
        font-size: 14px;
    }

    @page {
        margin: 0;
    }

    /* ── PAGE / OUTER FRAME ── */
    .page {
        width: 100%;
        max-width: 480px;
        margin: 0 auto;
        border: 2px solid #111;
        padding: 30px 36px;
        position: relative;
    }

    /* ── LOGO ── */
    .logo-wrap {
        text-align: center;
        margin-bottom: 8px;
    }
    .logo-wrap img {
        width: 130px;
        height: auto;
    }
    .gym-title {
        text-align: center;
        font-size: 26px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        margin-bottom: 18px;
    }

    /* ── DIVIDER WITH DIAMOND ── */
    .divider {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 24px;
    }
    .divider .line {
        flex: 1;
        height: 1px;
        background: #111;
    }
    .divider .diamond {
        width: 8px;
        height: 8px;
        background: #111;
        transform: rotate(45deg);
        flex-shrink: 0;
    }

    /* ── RECEIPT TITLE ── */
    .recu-title {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 18px;
    }
    .recu-title .icon {
        width: 30px;
        height: 30px;
        flex-shrink: 0;
    }

    /* ── META INFO (facture / date / caissier) ── */
    .meta-row {
        font-size: 15px;
        margin-bottom: 6px;
    }
    .meta-row .label {
        font-weight: 500;
    }
    .meta-row .value {
        font-weight: 700;
    }
    .meta-block {
        margin-bottom: 20px;
    }

    hr.sep {
        border: none;
        border-top: 1px solid #111;
        margin: 20px 0;
    }

    /* ── SECTION HEADER (client info) ── */
    .section-heading {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 18px;
    }
    .section-heading .icon {
        width: 24px;
        height: 24px;
        flex-shrink: 0;
    }

    .field-row {
        font-size: 15px;
        margin-bottom: 16px;
        display: flex;
        align-items: baseline;
        gap: 6px;
    }
    .field-row .field-label {
        white-space: nowrap;
    }
    .field-row .field-line {
        flex: 1;
        border-bottom: 1px solid #111;
        min-height: 18px;
        font-weight: 700;
        padding-bottom: 2px;
    }

    /* ── SERVICE TABLE ── */
    .service-table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
        font-size: 15px;
    }
    .service-table thead th {
        background: #eeeeee;
        border: 1px solid #111;
        padding: 12px 10px;
        font-weight: 700;
        text-align: center;
    }
    .service-table tbody td {
        border: 1px solid #111;
        padding: 14px 10px;
    }
    .service-table tbody td:last-child {
        text-align: center;
        font-weight: 700;
    }

    /* ── PAYMENT SUMMARY ── */
    .pay-row {
        font-size: 15px;
        margin-bottom: 6px;
    }
    .pay-row .value {
        font-weight: 700;
    }

    /* ── THANK YOU ── */
    .thanks-divider {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 26px 0 10px;
    }
    .thanks-divider .line {
        flex: 1;
        height: 1px;
        background: #111;
    }
    .thanks-text {
        text-align: center;
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 10px;
    }
    .dashed-sep {
        border: none;
        border-top: 1px dashed #111;
        margin-bottom: 20px;
    }

    /* ── DISCLAIMER BOX ── */
    .disclaimer-box {
        border: 1px solid #111;
        border-radius: 6px;
        padding: 14px 16px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 24px;
    }
    .disclaimer-box .icon {
        width: 26px;
        height: 26px;
        flex-shrink: 0;
        margin-top: 2px;
    }
    .disclaimer-box .text-fr {
        font-size: 13px;
        font-weight: 700;
        text-align: center;
        line-height: 1.4;
    }
    .disclaimer-box .text-ar {
        text-align: center;
        margin-top: 8px;
    }
    .disclaimer-box .text-ar img {
        height: 20px;
        width: auto;
    }

    /* ── FOOTER ── */
    .footer {
        border-top: 1px solid #111;
        padding-top: 14px;
        text-align: center;
    }
    .footer-name {
        font-size: 15px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
    }
    .footer-sub {
        font-size: 12px;
        color: #444;
        margin-top: 2px;
    }
</style>
</head>
<body>
<div class="page">

    <!-- LOGO -->
    <div class="logo-wrap">
        <img src="{{ public_path('images/logo.png') }}" alt="Logo">
    </div>
    <div class="gym-title">{{ $gymName ?? 'GYM CHAMPIONS - EL JADIDA' }}</div>

    <div class="divider">
        <div class="line"></div>
        <div class="diamond"></div>
        <div class="line"></div>
    </div>

    <!-- RECEIPT TITLE -->
    <div class="recu-title">
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="#111" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
            <polyline points="14 2 14 8 20 8"></polyline>
            <line x1="16" y1="13" x2="8" y2="13"></line>
            <line x1="16" y1="17" x2="8" y2="17"></line>
            <line x1="10" y1="9" x2="8" y2="9"></line>
        </svg>
        Reçu de Paiement
    </div>

    <div class="meta-block">
        <div class="meta-row"><span class="label">Facture n° :</span> <span class="value">GYM-{{ now()->format('Y') }}-{{ str_pad($payment->id ?? 1, 3, '0', STR_PAD_LEFT) }}</span></div>
        <div class="meta-row"><span class="label">Date :</span> <span class="value">{{ now()->format('d/m/Y H:i') }}</span></div>
        <div class="meta-row"><span class="label">Caissier :</span> <span class="value">{{ $staff->name ?? 'Admin' }}</span></div>
    </div>

    <hr class="sep">

    <!-- CLIENT INFO -->
    <div class="section-heading">
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="#111" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
            <circle cx="12" cy="7" r="4"></circle>
        </svg>
        Informations du client
    </div>

    <div class="field-row">
        <span class="field-label">Nom et prénom :</span>
        <span class="field-line">{{ $member->full_name ?? '' }}</span>
    </div>
    <div class="field-row">
        <span class="field-label">Téléphone :</span>
        <span class="field-line">{{ $member->phone ?? '' }}</span>
    </div>

    <hr class="sep">

    <!-- SERVICE TABLE -->
    <table class="service-table">
        <thead>
            <tr>
                <th>Service</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $member->subscription_label ?? 'Abonnement mensuel' }}</td>
                <td>{{ number_format($member->price ?? 0, 2) }} DH</td>
            </tr>
        </tbody>
    </table>

    <!-- PAYMENT SUMMARY -->
    <div class="pay-row"><span>Montant payé :</span> <span class="value">{{ number_format($member->price ?? 0, 2) }} DH</span></div>
    <div class="pay-row"><span>Mode de paiement :</span> <span class="value">{{ $paymentMethod ?? 'Espèces' }}</span></div>

    <!-- THANK YOU -->
    <div class="thanks-divider">
        <div class="line"></div>
        <svg width="14" height="14" viewBox="0 0 24 24" fill="#111"><path d="M12 2l2.9 6.9L22 9.3l-5.5 4.8L18.2 22 12 17.8 5.8 22l1.7-7.9L2 9.3l7.1-0.4z"/></svg>
        <div class="line"></div>
    </div>
    <div class="thanks-text">Merci pour votre confiance</div>
    <hr class="dashed-sep">

    <!-- DISCLAIMER -->
    <div class="disclaimer-box">
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="#111" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 2l8 4v6c0 5-3.5 9-8 10-4.5-1-8-5-8-10V6z"></path>
            <polyline points="9 12 11 14 15 10"></polyline>
        </svg>
        <div>
            <div class="text-fr">Tout paiement effectué est définitif.<br>Aucun remboursement ne sera accordé.</div>
            <div class="text-ar"><img src="{{ public_path('images/disclaimer-arabic.png') }}" alt=""></div>
        </div>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        <div class="footer-name">{{ $gymName ?? 'GYM CHAMPIONS - EL JADIDA' }}</div>
        <div class="footer-sub">Reçu officiel</div>
    </div>

</div>
</body>
</html>
