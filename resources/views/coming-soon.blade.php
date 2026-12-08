<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Cemara Sore — 2027</title>
    <meta name="description" content="Sabar ya, kami lagi nyiapin tempat ngopi paling nyaman buat kamu pulang. Intip progresnya di Instagram @cemarasore atau ngobrol langsung via WhatsApp.">
    <meta name="theme-color" content="#102F15">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://cemarasore.com/">
    <meta property="og:title" content="Cemara Sore — Segera Hadir 2027">
    <meta property="og:description" content="Sabar ya, kami lagi nyiapin tempat ngopi paling nyaman buat kamu pulang.">

    <link rel="icon" type="image/png" href="{{ asset('images/brand/cemara-sore-icon.png') }}">
    <link rel="stylesheet" href="https://fonts.cdnfonts.com/css/aileron">

    <style>
        :root {
            --pine: #102F15;
            --sand: #D8CBB7;
            --ink: #102F15;
            --ink-muted: rgba(16, 47, 21, 0.72);
            --ink-line: rgba(16, 47, 21, 0.18);
            --sand-line: rgba(216, 203, 183, 0.2);
            --white: #FFFFFF;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html, body {
            min-height: 100%;
            background: var(--pine);
            color: var(--ink);
            font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Subtle Tactile Paper Grain */
        .grain {
            position: relative;
        }
        .grain::before {
            content: "";
            position: absolute;
            inset: 0;
            pointer-events: none;
            opacity: 0.085;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
            background-size: 160px 160px;
            z-index: 0;
        }
        .grain > * {
            position: relative;
            z-index: 1;
        }

        /* Split Layout */
        .page {
            min-height: 100svh;
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
        }

        /* LEFT PANEL: Warm Textured Sand (#D8CBB7) */
        .panel-sand {
            background-color: var(--sand);
            color: var(--ink);
            padding: clamp(28px, 4.5vw, 56px);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 56px;
        }

        .brand-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding-bottom: 22px;
            border-bottom: 1px solid var(--ink-line);
        }

        .brand-mark {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-mark img {
            width: 34px;
            height: 34px;
            object-fit: contain;
            display: block;
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .brand-mark:hover img {
            transform: scale(1.06);
        }

        .brand-name {
            font-family: "Aileron", "Helvetica Neue", Helvetica, Arial, sans-serif;
            font-weight: 900;
            font-size: 15px;
            line-height: 1.02;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: var(--ink);
        }

        .year-label {
            font-family: "Aileron", "Helvetica Neue", Helvetica, Arial, sans-serif;
            font-size: 11px;
            font-weight: 800;
            line-height: 1;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--ink-muted);
        }

        .editorial-body {
            max-width: 540px;
            margin: auto 0;
            padding: 16px 0;
        }

        .kicker {
            font-family: "Aileron", "Helvetica Neue", Helvetica, Arial, sans-serif;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--ink-muted);
            margin-bottom: 18px;
        }

        h1 {
            font-family: "Aileron", "Helvetica Neue", Helvetica, Arial, sans-serif;
            font-weight: 900;
            font-size: clamp(2.15rem, 4.6vw, 4rem);
            line-height: 1.02;
            letter-spacing: -0.03em;
            text-transform: uppercase;
            color: var(--ink);
            margin-bottom: 24px;
        }

        .lead {
            font-size: clamp(0.95rem, 1.35vw, 1.08rem);
            line-height: 1.68;
            color: var(--ink-muted);
            max-width: 440px;
        }

        .sand-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            min-height: 36px;
            padding-top: 20px;
            border-top: 1px solid var(--ink-line);
            font-family: "Aileron", "Helvetica Neue", Helvetica, Arial, sans-serif;
            font-size: 10.5px;
            font-weight: 700;
            line-height: 1;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: var(--ink-muted);
        }

        /* RIGHT PANEL: Deep Pine (#102F15) */
        .panel-pine {
            background-color: var(--pine);
            color: var(--white);
            padding: clamp(28px, 4.5vw, 56px);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 48px;
        }

        .pine-spacer {
            height: 1px;
        }

        .contact-block {
            margin: auto 0;
        }

        .contact-heading {
            font-family: "Aileron", "Helvetica Neue", Helvetica, Arial, sans-serif;
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            color: rgba(216, 203, 183, 0.65);
            margin-bottom: 18px;
        }

        .contact-list {
            border-top: 1px solid var(--sand-line);
        }

        .contact-row {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 20px 0;
            border-bottom: 1px solid var(--sand-line);
            color: var(--white);
            text-decoration: none;
            transition: color 0.25s ease, transform 0.3s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .contact-row:last-child {
            border-bottom: none;
            padding-bottom: 4px;
        }

        .contact-row:hover {
            color: var(--sand);
            transform: translateX(6px);
        }

        .contact-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            border: 1px solid var(--sand-line);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--sand);
            flex-shrink: 0;
            transition: background-color 0.25s ease, color 0.25s ease, border-color 0.25s ease, transform 0.3s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .contact-row:hover .contact-icon {
            background-color: var(--sand);
            border-color: var(--sand);
            color: var(--pine);
            transform: scale(1.05);
        }

        .contact-icon svg {
            width: 17px;
            height: 17px;
            display: block;
        }

        .contact-meta {
            min-width: 0;
        }

        .contact-type {
            display: block;
            font-family: "Aileron", "Helvetica Neue", Helvetica, Arial, sans-serif;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: rgba(216, 203, 183, 0.65);
            margin-bottom: 4px;
        }

        .contact-value {
            display: block;
            font-family: "Aileron", "Helvetica Neue", Helvetica, Arial, sans-serif;
            font-size: clamp(1rem, 1.45vw, 1.18rem);
            font-weight: 800;
            letter-spacing: -0.01em;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .pine-foot {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 36px;
            padding-top: 20px;
            border-top: 1px solid var(--sand-line);
            text-align: center;
        }

        .copyright {
            font-family: "Aileron", "Helvetica Neue", Helvetica, Arial, sans-serif;
            font-size: 10.5px;
            font-weight: 700;
            line-height: 1;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: rgba(216, 203, 183, 0.55);
        }

        /* Subtle Editorial Entrance Animations */
        @keyframes revealUp {
            from {
                opacity: 0;
                transform: translateY(16px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes revealDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .brand-bar { animation: revealDown 0.65s cubic-bezier(0.22, 1, 0.36, 1) both; }
        .kicker { animation: revealUp 0.7s cubic-bezier(0.22, 1, 0.36, 1) 0.08s both; }
        h1 { animation: revealUp 0.75s cubic-bezier(0.22, 1, 0.36, 1) 0.16s both; }
        .lead { animation: revealUp 0.75s cubic-bezier(0.22, 1, 0.36, 1) 0.26s both; }
        .sand-foot { animation: revealUp 0.7s cubic-bezier(0.22, 1, 0.36, 1) 0.36s both; }

        .contact-heading { animation: revealUp 0.7s cubic-bezier(0.22, 1, 0.36, 1) 0.22s both; }
        .contact-row:nth-child(1) { animation: revealUp 0.7s cubic-bezier(0.22, 1, 0.36, 1) 0.30s both; }
        .contact-row:nth-child(2) { animation: revealUp 0.7s cubic-bezier(0.22, 1, 0.36, 1) 0.38s both; }
        .contact-row:nth-child(3) { animation: revealUp 0.7s cubic-bezier(0.22, 1, 0.36, 1) 0.46s both; }
        .pine-foot { animation: revealUp 0.7s cubic-bezier(0.22, 1, 0.36, 1) 0.54s both; }

        @media (prefers-reduced-motion: reduce) {
            .brand-bar, .kicker, h1, .lead, .sand-foot,
            .contact-heading, .contact-row, .pine-foot {
                animation: none !important;
                opacity: 1 !important;
                transform: none !important;
            }
        }

        /* Responsive Mobile Stack */
        @media (max-width: 900px) {
            .page {
                grid-template-columns: 1fr;
            }
            .panel-sand {
                gap: 40px;
                padding: 26px 22px 38px;
            }
            .panel-pine {
                gap: 34px;
                padding: 34px 22px 28px;
            }
            .editorial-body {
                padding: 8px 0;
            }
            .sand-foot,
            .pine-spacer {
                display: none;
            }
        }
    </style>
</head>
<body>

    <div class="page">
        <!-- LEFT / TOP: WARM TEXTURED SAND -->
        <section class="panel-sand grain">
            <div class="brand-bar">
                <div class="brand-mark">
                    <img src="{{ asset('images/brand/cemara-sore-icon.png') }}" alt="Cemara Sore">
                    <span class="brand-name">Cemara<br>Sore</span>
                </div>
                <span class="year-label">Est. 2027</span>
            </div>

            <div class="editorial-body">
                <p class="kicker">Coming Soon</p>
                <h1>Sesuatu Yang Teduh<br>Sedang Disiapkan.</h1>
                <p class="lead">
                    Sabar ya, kami lagi nyiapin tempat ngopi paling nyaman buat kamu pulang. Intip progresnya di Instagram atau ngobrol langsung sama kami via WhatsApp.
                </p>
            </div>

            <div class="sand-foot">
                <span>Coffee House</span>
                <span>Segera Dibuka</span>
            </div>
        </section>

        <!-- RIGHT / BOTTOM: DEEP PINE CONTACT LIST -->
        <aside class="panel-pine grain">
            <div class="pine-spacer" aria-hidden="true"></div>

            <div class="contact-block">
                <p class="contact-heading">Kontak</p>

                <div class="contact-list">
                    <a href="https://www.instagram.com/cemarasore/" target="_blank" rel="noopener noreferrer" class="contact-row">
                        <span class="contact-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                            </svg>
                        </span>
                        <div class="contact-meta">
                            <span class="contact-type">Instagram</span>
                            <span class="contact-value">@cemarasore</span>
                        </div>
                    </a>

                    <a href="https://wa.me/6282135675628" target="_blank" rel="noopener noreferrer" class="contact-row">
                        <span class="contact-icon">
                            <svg viewBox="0 0 32 32" fill="currentColor" aria-hidden="true">
                                <path d="M16.002 3C8.832 3 3 8.832 3 16.002c0 2.295.6 4.535 1.737 6.51L3 29l6.655-1.745a12.94 12.94 0 0 0 6.347 1.662h.005C23.172 28.917 29 23.085 29 15.915 29 8.745 23.172 3 16.002 3zm0 23.72h-.004a10.75 10.75 0 0 1-5.48-1.5l-.393-.233-3.95 1.036 1.055-3.85-.256-.407a10.72 10.72 0 0 1-1.643-5.764C5.33 10.088 10.12 5.3 16.006 5.3c2.852 0 5.533 1.112 7.55 3.13a10.61 10.61 0 0 1 3.124 7.555c0 5.887-4.79 10.735-10.678 10.735zm5.857-8.005c-.32-.16-1.9-.937-2.194-1.044-.295-.107-.51-.16-.724.16-.214.321-.83 1.044-1.018 1.258-.188.214-.375.241-.696.08-.321-.16-1.356-.5-2.583-1.594-.955-.852-1.6-1.904-1.787-2.225-.188-.321-.02-.495.14-.655.145-.144.321-.375.482-.562.16-.188.214-.321.321-.536.107-.214.054-.402-.027-.562-.08-.16-.723-1.741-.991-2.384-.261-.627-.526-.542-.723-.552-.187-.01-.402-.011-.616-.011-.214 0-.562.08-.857.402-.295.321-1.125 1.098-1.125 2.678s1.152 3.107 1.312 3.322c.161.214 2.266 3.46 5.49 4.852.767.331 1.365.529 1.832.677.77.245 1.47.21 2.024.127.618-.092 1.9-.777 2.168-1.527.268-.75.268-1.393.188-1.527-.08-.134-.295-.214-.616-.375z"/>
                            </svg>
                        </span>
                        <div class="contact-meta">
                            <span class="contact-type">WhatsApp</span>
                            <span class="contact-value">Sapa via WhatsApp</span>
                        </div>
                    </a>

                    <a href="mailto:cemarasore@gmail.com" class="contact-row">
                        <span class="contact-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                        </span>
                        <div class="contact-meta">
                            <span class="contact-type">Email</span>
                            <span class="contact-value">cemarasore@gmail.com</span>
                        </div>
                    </a>
                </div>
            </div>

            <div class="pine-foot">
                <span class="copyright">&copy; {{ date('Y') }} Cemara Sore. All Rights Reserved.</span>
            </div>
        </aside>
    </div>

</body>
</html>