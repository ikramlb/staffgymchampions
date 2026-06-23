<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StafGymChampion — Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@900&family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --red:  #e8001d;
            --red2: #ff2040;
            --dark: #060408;
        }

        html, body {
            width: 100%; min-height: 100vh;
            background: var(--dark);
            font-family: 'Montserrat', sans-serif;
            color: #f0f0f0;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* ═══════════════════════════════════════════════
           LAYER 0 — ATHLETE IMAGES (fixed, full height)
           Woman: left half | Man: right half
           They overlap in the center behind the card
        ═══════════════════════════════════════════════ */
        .ath {
            position: fixed;
            top: 0; bottom: 0;
            height: 100vh;
            z-index: 0;
            pointer-events: none;
        }

        /* Woman — left side, full silhouette, not cropped, like maquette */
        .ath-woman {
            left: 0;
            width: 46%;
        }
        .ath-woman img {
            width: 100%; height: 100%;
            object-fit: contain;
            object-position: right top;
            display: block;
            filter: brightness(0.88) contrast(1.18) saturate(0.85);
            -webkit-mask-image: linear-gradient(to right, black 5%, black 52%, transparent 90%);
            mask-image:         linear-gradient(to right, black 5%, black 52%, transparent 90%);
        }

        /* Man — right side, full silhouette, not cropped, like maquette */
        .ath-man {
            right: 0;
            width: 46%;
        }
        .ath-man img {
            width: 100%; height: 100%;
            object-fit: contain;
            object-position: left top;
            display: block;
            filter: brightness(0.88) contrast(1.18) saturate(0.85);
            -webkit-mask-image: linear-gradient(to left, black 5%, black 52%, transparent 90%);
            mask-image:         linear-gradient(to left, black 5%, black 52%, transparent 90%);
        }

        /* ═══════════════════════════════════════════════
           LAYER 1 — HEX PATTERN (globally tiled, subtle)
        ═══════════════════════════════════════════════ */
        .hex-bg {
            position: fixed; inset: 0; z-index: 1; pointer-events: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='56' height='100'%3E%3Cpath d='M28 66L0 50V17L28 1l28 16v33L28 66zm0-6l22-13V23L28 7 6 20v24l22 13z' fill='none' stroke='rgba(232,0,29,0.06)' stroke-width='1'/%3E%3C/svg%3E");
            background-size: 56px 100px;
            opacity: 1;
        }

        /* ═══════════════════════════════════════════════
           LAYER 2 — MAQUETTE DIAGONAL LINES
           Left side: ~8 parallel lines all angled same
           direction (top-right to bottom-left), dark
           metallic stripes + 1 glowing red line.
           Right side: mirror image opposite angle.
           They do NOT cross — each side has its own
           parallel group creating a chevron/V shape.
        ═══════════════════════════════════════════════ */
        .glares {
            position: fixed; inset: 0; z-index: 2;
            pointer-events: none; overflow: hidden;
        }

        .gl {
            position: absolute;
            top: -40%; height: 180%;
            transform-origin: 50% 50%;
        }

        /*
          LEFT SIDE — lines lean: top-left → bottom-right
          All same angle -28deg, spaced left to right,
          getting brighter/thinner toward the red line.
          They are anchored on the LEFT half of screen.
        */
        /* wide dark stripes far left — thick, very dark */
        .ll1 { left:-2%;  width:22px; transform:rotate(-28deg);
                background:linear-gradient(to bottom, transparent 10%, rgba(18,8,8,0.9) 40%, rgba(18,8,8,0.9) 60%, transparent 90%); }
        .ll2 { left: 3%;  width:16px; transform:rotate(-28deg);
                background:linear-gradient(to bottom, transparent 10%, rgba(20,10,10,0.8) 40%, rgba(20,10,10,0.8) 60%, transparent 90%); }
        .ll3 { left: 7%;  width:12px; transform:rotate(-28deg);
                background:linear-gradient(to bottom, transparent 10%, rgba(22,12,12,0.75) 40%, rgba(22,12,12,0.75) 60%, transparent 90%); }
        .ll4 { left:11%;  width: 9px; transform:rotate(-28deg);
                background:linear-gradient(to bottom, transparent 10%, rgba(25,14,14,0.7) 40%, rgba(25,14,14,0.7) 60%, transparent 90%); }
        .ll5 { left:14%;  width: 6px; transform:rotate(-28deg);
                background:linear-gradient(to bottom, transparent 10%, rgba(28,16,16,0.65) 40%, rgba(28,16,16,0.65) 60%, transparent 90%); }
        .ll6 { left:16%;  width: 4px; transform:rotate(-28deg);
                background:linear-gradient(to bottom, transparent 10%, rgba(35,18,18,0.7) 40%, rgba(35,18,18,0.7) 60%, transparent 90%); }
        .ll7 { left:18%;  width: 2px; transform:rotate(-28deg);
                background:linear-gradient(to bottom, transparent 10%, rgba(50,25,25,0.8) 40%, rgba(50,25,25,0.8) 60%, transparent 90%); }
        /* Red glow bloom */
        .ll-glow { left:19%; width:24px; transform:rotate(-28deg);
                   background:linear-gradient(to bottom, transparent 10%, rgba(232,0,29,0.22) 40%, rgba(232,0,29,0.22) 60%, transparent 90%);
                   filter:blur(7px); }
        /* THE red line */
        .ll-red { left:20.5%; width:2px; transform:rotate(-28deg);
                  background:linear-gradient(to bottom,
                    transparent 0%, rgba(232,0,29,0) 8%,
                    rgba(232,0,29,1) 35%, rgba(232,0,29,1) 65%,
                    rgba(232,0,29,0) 92%, transparent 100%);
                  opacity:0.92; }
        /* thin secondary red */
        .ll-red2 { left:22%; width:1px; transform:rotate(-28deg);
                   background:linear-gradient(to bottom,
                    transparent 0%, rgba(232,0,29,0) 8%,
                    rgba(232,0,29,0.5) 35%, rgba(232,0,29,0.5) 65%,
                    rgba(232,0,29,0) 92%, transparent 100%); }

        /*
          RIGHT SIDE — lines lean: top-right → bottom-left
          Mirror of left, angle +28deg, anchored right half.
        */
        .rl1 { right:-2%;  width:22px; transform:rotate(28deg);
                background:linear-gradient(to bottom, transparent 10%, rgba(18,8,8,0.9) 40%, rgba(18,8,8,0.9) 60%, transparent 90%); }
        .rl2 { right: 3%;  width:16px; transform:rotate(28deg);
                background:linear-gradient(to bottom, transparent 10%, rgba(20,10,10,0.8) 40%, rgba(20,10,10,0.8) 60%, transparent 90%); }
        .rl3 { right: 7%;  width:12px; transform:rotate(28deg);
                background:linear-gradient(to bottom, transparent 10%, rgba(22,12,12,0.75) 40%, rgba(22,12,12,0.75) 60%, transparent 90%); }
        .rl4 { right:11%;  width: 9px; transform:rotate(28deg);
                background:linear-gradient(to bottom, transparent 10%, rgba(25,14,14,0.7) 40%, rgba(25,14,14,0.7) 60%, transparent 90%); }
        .rl5 { right:14%;  width: 6px; transform:rotate(28deg);
                background:linear-gradient(to bottom, transparent 10%, rgba(28,16,16,0.65) 40%, rgba(28,16,16,0.65) 60%, transparent 90%); }
        .rl6 { right:16%;  width: 4px; transform:rotate(28deg);
                background:linear-gradient(to bottom, transparent 10%, rgba(35,18,18,0.7) 40%, rgba(35,18,18,0.7) 60%, transparent 90%); }
        .rl7 { right:18%;  width: 2px; transform:rotate(28deg);
                background:linear-gradient(to bottom, transparent 10%, rgba(50,25,25,0.8) 40%, rgba(50,25,25,0.8) 60%, transparent 90%); }
        /* Red glow bloom */
        .rl-glow { right:19%; width:24px; transform:rotate(28deg);
                   background:linear-gradient(to bottom, transparent 10%, rgba(232,0,29,0.22) 40%, rgba(232,0,29,0.22) 60%, transparent 90%);
                   filter:blur(7px); }
        /* THE red line */
        .rl-red { right:20.5%; width:2px; transform:rotate(28deg);
                  background:linear-gradient(to bottom,
                    transparent 0%, rgba(232,0,29,0) 8%,
                    rgba(232,0,29,1) 35%, rgba(232,0,29,1) 65%,
                    rgba(232,0,29,0) 92%, transparent 100%);
                  opacity:0.92; }
        /* thin secondary red */
        .rl-red2 { right:22%; width:1px; transform:rotate(28deg);
                   background:linear-gradient(to bottom,
                    transparent 0%, rgba(232,0,29,0) 8%,
                    rgba(232,0,29,0.5) 35%, rgba(232,0,29,0.5) 65%,
                    rgba(232,0,29,0) 92%, transparent 100%); }

        /* ═══════════════════════════════════════════════
           LAYER 3 — CENTRE DARKNESS + TOP/BOTTOM FADE
           Keeps centre readable without killing athletes
        ═══════════════════════════════════════════════ */
        .vignette {
            position: fixed; inset: 0; z-index: 3; pointer-events: none;
            background:
                /* top fade only — keep athletes fully visible */
                linear-gradient(to bottom,
                    rgba(6,4,8,0.45) 0%,
                    transparent 18%),
                /* bottom fade */
                linear-gradient(to top,
                    rgba(6,4,8,0.60) 0%,
                    transparent 18%);
        }

        /* ═══════════════════════════════════════════════
           LAYER 10 — SCROLLABLE PAGE CONTENT
        ═══════════════════════════════════════════════ */
        .page {
            position: relative; z-index: 10;
            width: 100%; min-height: 100vh;
            display: flex; flex-direction: column;
            align-items: center;
            padding: 36px 20px 52px;
        }

        /* ────────────────────────────────────
           LOGO BLOCK
        ──────────────────────────────────── */
        .logo-block {
            display: flex; flex-direction: column;
            align-items: center; text-align: center;
            margin-bottom: 24px;
        }

        .logo-img {
            width: 185px; height: 180px;
            object-fit: contain;
            display: block; margin: 0 auto 14px;
            filter: drop-shadow(0 0 16px rgba(232,0,29,0.75))
                    drop-shadow(0 0 45px rgba(232,0,29,0.35));
            animation: logopulse 3s ease-in-out infinite;
        }
        @keyframes logopulse {
            0%,100% { filter: drop-shadow(0 0 13px rgba(232,0,29,0.6))  drop-shadow(0 0 36px rgba(232,0,29,0.25)); }
            50%      { filter: drop-shadow(0 0 28px rgba(232,0,29,0.95)) drop-shadow(0 0 58px rgba(232,0,29,0.45)); }
        }

        /*
          STAF — Orbitron, matches maquette exactly:
          - NOT huge, moderate size ~24px
          - Very wide letter-spacing
          - Bright red
        */
        .logo-staf {
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
            font-size: 18px;
            letter-spacing: 14px;
            margin-right: -14px; /* compensate for trailing space */
            color: var(--red2);
            text-transform: uppercase;
            line-height: 1;
            margin-bottom: 7px;
        }

        /*
          GYM CHAMPIONS — Montserrat, matches maquette:
          - Lighter weight, smaller
          - Light grey color
          - Wide spacing
        */
        .logo-sub {
            font-family: 'Montserrat', sans-serif;
            font-weight: 400;
            font-size: 11px;
            letter-spacing: 9px;
            margin-right: -9px;
            color: #b8b8b8;
            text-transform: uppercase;
            line-height: 1;
        }

        /* Small red accent line — as requested */
        .logo-line {
            width: 160px; height: 2px;
            background: linear-gradient(90deg, transparent, var(--red2) 30%, var(--red2) 70%, transparent);
            box-shadow: 0 0 10px rgba(232,0,29,0.85);
            margin-top: 10px;
            border-radius: 1px;
        }

        /* ────────────────────────────────────
           CARD — 4-layer chamfer border system
           TRUE BLACK interior like the maquette
        ──────────────────────────────────── */
        .card-l1 {
            width: 100%; max-width: 596px;
            /* outer border: vivid red gradient */
            background: linear-gradient(140deg,
                rgba(232,0,29,0.95) 0%,
                rgba(170,0,12,0.55) 50%,
                rgba(232,0,29,0.2)  100%);
            padding: 1.5px;
            clip-path: polygon(
                28px 0, calc(100% - 28px) 0,
                100% 28px, 100% calc(100% - 28px),
                calc(100% - 28px) 100%, 28px 100%,
                0 calc(100% - 28px), 0 28px
            );
            filter: drop-shadow(0 0 26px rgba(232,0,29,0.38))
                    drop-shadow(0 0 52px rgba(232,0,29,0.1));
        }

        .card-l2 {
            /* gap between borders: very dark */
            background: #0e0b14;
            padding: 6px;
            clip-path: polygon(
                27px 0, calc(100% - 27px) 0,
                100% 27px, 100% calc(100% - 27px),
                calc(100% - 27px) 100%, 27px 100%,
                0 calc(100% - 27px), 0 27px
            );
        }

        .card-l3 {
            /* inner border: dimmer red */
            background: rgba(232,0,29,0.22);
            padding: 1px;
            clip-path: polygon(
                21px 0, calc(100% - 21px) 0,
                100% 21px, 100% calc(100% - 21px),
                calc(100% - 21px) 100%, 21px 100%,
                0 calc(100% - 21px), 0 21px
            );
        }

        .card-l4 {
            /* ← TRUE BLACK, just like the maquette */
            background: #080608;
            padding: 48px 50px 44px;
            clip-path: polygon(
                20px 0, calc(100% - 20px) 0,
                100% 20px, 100% calc(100% - 20px),
                calc(100% - 20px) 100%, 20px 100%,
                0 calc(100% - 20px), 0 20px
            );
            position: relative;
        }

        /* Top/bottom inner glow lines */
        .edge {
            position: absolute; left: 8%; right: 8%;
            height: 1px; z-index: 0;
        }
        .edge-t {
            top: 0;
            background: linear-gradient(90deg,
                transparent, #ff2040 22%, #ff2040 78%, transparent);
            box-shadow: 0 0 12px 2px rgba(232,0,29,0.7);
        }
        .edge-b {
            bottom: 0;
            background: linear-gradient(90deg,
                transparent, rgba(232,0,29,0.38) 22%, rgba(232,0,29,0.38) 78%, transparent);
        }

        form { position: relative; z-index: 1; }

        @media (max-width: 520px) {
            .card-l4 { padding: 34px 20px 30px; }
        }

        /* ────────────────────────────────────
           FIELDS
        ──────────────────────────────────── */
        .field { margin-bottom: 26px; }

        .field-label {
            display: block;
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            font-size: 10.5px;
            letter-spacing: 5px;
            text-transform: uppercase;
            color: #ffffff;
            margin-bottom: 12px;
        }

        .field-row { display: flex; gap: 12px; align-items: center; }

        /* Octagon icon badge */
        .badge {
            position: relative; width: 54px; height: 54px;
            flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
        }
        .badge .oct {
            position: absolute; inset: 0; width: 100%; height: 100%;
        }
        .badge .ico {
            position: relative; z-index: 1;
            width: 22px; height: 22px;
            stroke: var(--red2); fill: none;
            stroke-width: 1.7;
            stroke-linecap: round; stroke-linejoin: round;
        }

        /* ────────────────────────────────────
           INPUT — dark bg, NO white, NO autofill
        ──────────────────────────────────── */
        .iw { flex: 1; position: relative; }

        .iw input {
            -webkit-appearance: none;
            appearance: none;
            display: block;
            width: 100%; height: 54px;
            /* dark purple-black background */
            background-color: rgba(16, 11, 22, 0.82) !important;
            border: 1px solid rgba(255,255,255,0.09);
            border-radius: 4px;
            padding: 0 48px 0 20px;
            color: #d8d8d8;
            font-family: 'Montserrat', sans-serif;
            font-weight: 400;
            font-size: 14px;
            letter-spacing: 0.3px;
            outline: none;
            transition: border-color .25s, background-color .25s;
            caret-color: var(--red2);
        }
        .iw input::placeholder {
            color: rgba(255,255,255,0.2);
            font-size: 13px;
            font-weight: 300;
        }
        .iw input:focus {
            border-color: rgba(232,0,29,0.55);
            background-color: rgba(20, 8, 12, 0.92) !important;
        }

        /* Nuclear autofill override — keeps dark bg in Chrome */
        .iw input:-webkit-autofill,
        .iw input:-webkit-autofill:hover,
        .iw input:-webkit-autofill:focus,
        .iw input:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 9999px #110d1a inset !important;
            box-shadow:         0 0 0 9999px #110d1a inset !important;
            -webkit-text-fill-color: #d8d8d8 !important;
            transition: background-color 9999s ease 0s;
        }

        .eye-btn {
            position: absolute; right: 14px; top: 50%;
            transform: translateY(-50%);
            background: none; border: none; cursor: pointer;
            padding: 5px; color: rgba(255,255,255,0.28);
            transition: color .2s;
            display: flex; align-items: center;
        }
        .eye-btn:hover { color: var(--red2); }
        .eye-btn svg {
            width: 19px; height: 19px; display: block;
            fill: none; stroke: currentColor;
            stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
        }

        .ferr {
            font-size: 11px; color: var(--red2);
            margin-top: 6px; letter-spacing: 0.8px; font-weight: 600;
        }

        /* ────────────────────────────────────
           EXTRAS ROW
        ──────────────────────────────────── */
        .extras {
            display: flex; align-items: center;
            justify-content: space-between;
            margin: 4px 0 32px;
        }

        .remember {
            display: flex; align-items: center; gap: 11px;
            cursor: pointer; user-select: none;
            font-family: 'Montserrat', sans-serif;
            font-size: 13px; font-weight: 400;
            color: rgba(255,255,255,0.72);
        }
        .remember input[type="checkbox"] { display: none; }
        .chk {
            width: 18px; height: 18px; flex-shrink: 0;
            border: 1.5px solid rgba(232,0,29,0.5);
            border-radius: 2px;
            display: flex; align-items: center; justify-content: center;
            transition: border-color .2s;
        }
        .remember input:checked ~ .chk { border-color: var(--red2); }
        .remember input:checked ~ .chk::after {
            content: ''; width: 8px; height: 8px; background: var(--red2);
        }

        .forgot {
            font-family: 'Montserrat', sans-serif;
            font-size: 13px; font-weight: 700;
            color: var(--red2); text-decoration: none;
            transition: opacity .2s;
        }
        .forgot:hover { opacity: 0.65; }

        /* ────────────────────────────────────
           SUBMIT BUTTON
        ──────────────────────────────────── */
        .btn-submit {
            width: 100%; height: 56px;
            background: linear-gradient(180deg,
                #430008 0%, #210003 55%, #120002 100%);
            border: 1px solid rgba(232,0,29,0.72);
            border-radius: 4px;
            font-family: 'Montserrat', sans-serif;
            font-weight: 800; font-size: 13px;
            letter-spacing: 8px; text-transform: uppercase;
            color: #ffffff; cursor: pointer;
            position: relative; overflow: hidden;
            display: flex; align-items: center;
            justify-content: center; gap: 14px;
            transition: box-shadow .3s, border-color .3s, background .3s;
            box-shadow:
                0 4px 22px rgba(232,0,29,0.28),
                inset 0 0 14px rgba(232,0,29,0.2),
                inset 0 1px 0 rgba(255,80,80,0.28);
        }
        .btn-submit::before {
            content: '';
            position: absolute; top: 0; left: 4%; right: 4%; height: 1px;
            background: linear-gradient(90deg,
                transparent, rgba(255,100,100,1) 40%,
                rgba(255,100,100,1) 60%, transparent);
        }
        .btn-submit:hover {
            border-color: rgba(232,0,29,1);
            background: linear-gradient(180deg,
                #5b000b 0%, #2d0005 55%, #1c0003 100%);
            box-shadow:
                0 4px 38px rgba(232,0,29,0.55),
                inset 0 0 22px rgba(232,0,29,0.32),
                inset 0 1px 0 rgba(255,80,80,0.35);
        }
        .btn-submit:active { transform: scale(0.99); }
        .btn-chev { font-size: 20px; font-weight: 200; line-height: 1; }

        /* ════════════════════════════════════════
           FEATURES STRIP
        ════════════════════════════════════════ */
        .strip-l1 {
            width: 100%; max-width: 596px;
            margin-top: 22px; padding: 1px;
            background: linear-gradient(135deg,
                rgba(232,0,29,0.48) 0%, rgba(232,0,29,0.1) 100%);
            clip-path: polygon(
                14px 0, calc(100% - 14px) 0,
                100% 14px, 100% calc(100% - 14px),
                calc(100% - 14px) 100%, 14px 100%,
                0 calc(100% - 14px), 0 14px
            );
            filter: drop-shadow(0 0 10px rgba(232,0,29,0.1));
        }
        .strip-l2 {
            background: #080608;
            display: flex; padding: 20px 8px;
            clip-path: polygon(
                13px 0, calc(100% - 13px) 0,
                100% 13px, 100% calc(100% - 13px),
                calc(100% - 13px) 100%, 13px 100%,
                0 calc(100% - 13px), 0 13px
            );
        }

        .feat {
            flex: 1; display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            gap: 6px; position: relative; padding: 0 4px;
        }
        .feat:not(:last-child)::after {
            content: ''; position: absolute;
            right: 0; top: 12%; bottom: 12%;
            width: 1px; background: rgba(255,255,255,0.06);
        }
        .feat svg {
            width: 26px; height: 26px; fill: none;
            stroke: var(--red2); stroke-width: 1.5;
            stroke-linecap: round; stroke-linejoin: round;
        }
        .feat-t {
            font-family: 'Montserrat', sans-serif;
            font-size: 9px; font-weight: 700;
            letter-spacing: 0.8px; color: #eee;
            text-align: center; text-transform: uppercase;
        }
        .feat-s {
            font-family: 'Montserrat', sans-serif;
            font-size: 7.5px; font-weight: 400;
            letter-spacing: 0.4px;
            color: rgba(255,255,255,0.38);
            text-align: center; text-transform: uppercase;
        }

        @media (max-width: 580px) {
            .strip-l2 { flex-wrap: wrap; padding: 14px 8px; gap: 14px 0; }
            .feat { flex: 0 0 50%; }
            .feat:nth-child(2)::after { display: none; }
        }

        /* ── FOOTER ── */
        .footer {
            width: 100%; max-width: 596px;
            text-align: center; margin-top: 28px;
            padding-top: 16px;
            border-top: 1px solid rgba(232,0,29,0.14);
            font-family: 'Montserrat', sans-serif;
            font-size: 10px; font-weight: 400;
            letter-spacing: 2.5px; text-transform: uppercase;
            color: rgba(255,255,255,0.28);
        }
        .footer em { color: var(--red2); font-style: normal; }
    </style>
</head>
<body>

{{-- ════ LAYER 0: Athletes ════ --}}
<div class="ath ath-woman">
    <img src="{{ asset('images/woman.png') }}" alt=""
         onerror="this.style.display='none'">
</div>
<div class="ath ath-man">
    <img src="{{ asset('images/man.png') }}" alt=""
         onerror="this.style.display='none'">
</div>

{{-- ════ LAYER 1: Hex ════ --}}
<div class="hex-bg"></div>

{{-- ════ LAYER 2: Maquette diagonal lines ════ --}}
<div class="glares">
    {{-- LEFT: dark metallic stripes → red line --}}
    <div class="gl ll1"></div>
    <div class="gl ll2"></div>
    <div class="gl ll3"></div>
    <div class="gl ll4"></div>
    <div class="gl ll5"></div>
    <div class="gl ll6"></div>
    <div class="gl ll7"></div>
    <div class="gl ll-glow"></div>
    <div class="gl ll-red"></div>
    <div class="gl ll-red2"></div>
    {{-- RIGHT: mirror --}}
    <div class="gl rl1"></div>
    <div class="gl rl2"></div>
    <div class="gl rl3"></div>
    <div class="gl rl4"></div>
    <div class="gl rl5"></div>
    <div class="gl rl6"></div>
    <div class="gl rl7"></div>
    <div class="gl rl-glow"></div>
    <div class="gl rl-red"></div>
    <div class="gl rl-red2"></div>
</div>

{{-- ════ LAYER 3: Vignette ════ --}}
<div class="vignette"></div>

{{-- ════ PAGE ════ --}}
<div class="page">

    {{-- LOGO --}}
    <div class="logo-block">
        <img class="logo-img"
             src="{{ asset('images/logo.png') }}"
             alt="GC"
             onerror="this.style.display='none'">
        <div class="logo-staf">STAF</div>
        <div class="logo-sub">GYM CHAMPIONS</div>
        <div class="logo-line"></div>
    </div>

    {{-- CARD --}}
    <div class="card-l1">
        <div class="card-l2">
            <div class="card-l3">
                <div class="card-l4">
                    <div class="edge edge-t"></div>
                    <div class="edge edge-b"></div>

                    <form method="POST" action="{{ route('login.post') ?? '#' }}">
                        @csrf

                        {{-- USERNAME --}}
                        <div class="field">
                            <label class="field-label">Username</label>
                            <div class="field-row">
                                <div class="badge">
                                    <svg class="oct" viewBox="0 0 54 54">
                                        <polygon
                                            points="14,1 40,1 53,14 53,40 40,53 14,53 1,40 1,14"
                                            fill="rgba(232,0,29,0.09)"
                                            stroke="rgba(232,0,29,0.75)"
                                            stroke-width="1.3"/>
                                    </svg>
                                    <svg class="ico" viewBox="0 0 24 24">
                                        <circle cx="12" cy="7" r="4"/>
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                    </svg>
                                </div>
                                <div class="iw">
                                    <input
                                        type="text"
                                        name="username"
                                        placeholder="Enter your username"
                                        value="{{ old('username') }}"
                                        required
                                        autocomplete="off">
                                </div>
                            </div>
                            @error('username')
                                <p class="ferr">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- PASSWORD --}}
                        <div class="field">
                            <label class="field-label">Password</label>
                            <div class="field-row">
                                <div class="badge">
                                    <svg class="oct" viewBox="0 0 54 54">
                                        <polygon
                                            points="14,1 40,1 53,14 53,40 40,53 14,53 1,40 1,14"
                                            fill="rgba(232,0,29,0.09)"
                                            stroke="rgba(232,0,29,0.75)"
                                            stroke-width="1.3"/>
                                    </svg>
                                    <svg class="ico" viewBox="0 0 24 24">
                                        <rect x="3" y="11" width="18" height="11" rx="2"/>
                                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                    </svg>
                                </div>
                                <div class="iw">
                                    <input
                                        type="password"
                                        id="pwd"
                                        name="password"
                                        placeholder="Enter your password"
                                        required>
                                    <button type="button" class="eye-btn" onclick="togglePwd()">
                                        <svg viewBox="0 0 24 24">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            @error('password')
                                <p class="ferr">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- EXTRAS --}}
                        <div class="extras">
                            <label class="remember">
                                <input type="checkbox" name="remember">
                                <span class="chk"></span>
                                Remember Me
                            </label>
                            <a href="#" class="forgot">Forgot Password?</a>
                        </div>

                        {{-- SUBMIT --}}
                        <button type="submit" class="btn-submit">
                            ENTER  THE  GYM
                            <span class="btn-chev">›</span>
                        </button>

                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- FEATURES --}}
    <div class="strip-l1">
        <div class="strip-l2">
            <div class="feat">
                <svg viewBox="0 0 24 24">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    <path d="M9 12l2 2 4-4"/>
                </svg>
                <div class="feat-t">Premium Access</div>
                <div class="feat-s">Exclusive Content</div>
            </div>
            <div class="feat">
                <svg viewBox="0 0 24 24">
                    <rect x="18" y="3" width="4" height="18"/>
                    <rect x="10" y="8" width="4" height="13"/>
                    <rect x="2"  y="13" width="4" height="8"/>
                </svg>
                <div class="feat-t">Track Progress</div>
                <div class="feat-s">Analyze &amp; Improve</div>
            </div>
            <div class="feat">
                <svg viewBox="0 0 24 24">
                    <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/>
                    <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/>
                    <path d="M4 22h16"/>
                    <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/>
                    <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/>
                    <path d="M18 2H6v7a6 6 0 0 0 12 0V2z"/>
                </svg>
                <div class="feat-t">Achieve More</div>
                <div class="feat-s">Be Your Best</div>
            </div>
            <div class="feat">
                <svg viewBox="0 0 24 24">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
                <div class="feat-t">Elite Community</div>
                <div class="feat-s">Stronger Together</div>
            </div>
        </div>
    </div>

    {{-- FOOTER --}}
    <div class="footer">
        &copy; 2026 <em>Gym Champions</em>. All Rights Reserved.
    </div>

</div>

<script>
function togglePwd() {
    const p = document.getElementById('pwd');
    p.type = p.type === 'password' ? 'text' : 'password';
}
</script>
</body>
</html>