<style>
    .legal-page {
        --legal-ink: #17352b;
        --legal-muted: #63756e;
        --legal-green: #07533d;
        --legal-gold: #c9a35a;
        padding: 2rem 0 3.5rem;
    }

    html {
        scroll-behavior: smooth;
    }

    .legal-page .content {
        max-width: 1180px;
        margin: 0 auto;
    }

    .legal-page__hero {
        position: relative;
        overflow: hidden;
        margin-bottom: 1.5rem;
        padding: clamp(1.75rem, 5vw, 3.5rem);
        border: 1px solid rgba(201, 163, 90, 0.32);
        border-radius: 20px;
        background: linear-gradient(125deg, #fff 0%, #f4f7f2 100%);
        box-shadow: 0 18px 50px rgba(3, 37, 28, 0.14);
    }

    .legal-page__hero::after {
        position: absolute;
        right: -3rem;
        bottom: -7rem;
        width: 18rem;
        height: 18rem;
        border: 1px solid rgba(201, 163, 90, 0.24);
        border-radius: 50%;
        box-shadow: 0 0 0 2rem rgba(201, 163, 90, 0.05), 0 0 0 4rem rgba(201, 163, 90, 0.04);
        content: "";
        pointer-events: none;
    }

    .legal-page__eyebrow {
        display: inline-block;
        margin-bottom: 0.8rem;
        color: var(--legal-green);
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
    }

    .legal-page__title {
        position: relative;
        z-index: 1;
        margin: 0 0 0.75rem;
        color: var(--legal-ink);
        font-family: var(--font-serif, Georgia, serif);
        font-size: clamp(2rem, 5vw, 3.25rem);
        font-weight: 700;
        letter-spacing: -0.035em;
    }

    .legal-page__summary {
        max-width: 42rem;
        margin-bottom: 1.25rem;
        color: var(--legal-muted);
        font-size: 1rem;
        line-height: 1.75;
    }

    .legal-page__updated {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        margin: 0;
        padding: 0.5rem 0.8rem;
        border: 1px solid #e4e9e3;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.8);
        color: var(--legal-ink);
        font-size: 0.82rem;
        font-weight: 600;
    }

    .legal-page__updated::before {
        width: 0.45rem;
        height: 0.45rem;
        border-radius: 50%;
        background: var(--legal-gold);
        content: "";
    }

    .legal-page__navigation {
        position: sticky;
        top: 1.25rem;
        padding: 1.25rem;
        border: 1px solid rgba(201, 163, 90, 0.25);
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.97);
        box-shadow: 0 10px 30px rgba(3, 37, 28, 0.1);
    }

    .legal-page__navigation-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin: 0 0 0.8rem;
        color: var(--legal-muted);
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        cursor: pointer;
        list-style: none;
    }

    .legal-page__navigation-title::-webkit-details-marker {
        display: none;
    }

    .legal-page__navigation-title::after {
        width: 0.45rem;
        height: 0.45rem;
        margin-left: 0.75rem;
        border-right: 2px solid currentColor;
        border-bottom: 2px solid currentColor;
        content: "";
        transform: rotate(45deg);
        transition: transform 180ms ease;
    }

    .legal-page__navigation:not([open]) .legal-page__navigation-title {
        margin-bottom: 0;
    }

    .legal-page__navigation[open] .legal-page__navigation-title::after {
        transform: rotate(225deg);
    }

    .legal-page__navigation a {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        margin-top: 0.35rem;
        padding: 0.55rem 0.65rem;
        border: 1px solid #e7ece8;
        border-radius: 8px;
        background: #f9fbf9;
        color: var(--legal-muted);
        font-size: 0.82rem;
        line-height: 1.4;
        text-decoration: none;
        transition: color 180ms ease, background-color 180ms ease, border-color 180ms ease, transform 180ms ease;
    }

    .legal-page__navigation a::after {
        flex: 0 0 auto;
        width: 0.4rem;
        height: 0.4rem;
        border-top: 1.5px solid currentColor;
        border-right: 1.5px solid currentColor;
        content: "";
        transform: rotate(45deg);
    }

    .legal-page__navigation a:hover,
    .legal-page__navigation a:focus-visible {
        border-color: var(--legal-gold);
        background: #f1f6f2;
        color: var(--legal-green);
        outline: 2px solid rgba(201, 163, 90, 0.28);
        outline-offset: 1px;
        transform: translateX(2px);
    }

    .legal-page__document-card {
        overflow: hidden;
        border: 1px solid rgba(201, 163, 90, 0.25);
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 18px 50px rgba(3, 37, 28, 0.12);
    }

    .legal-page__document {
        padding: clamp(1.4rem, 4vw, 3rem);
        color: #35463f;
        font-size: 0.98rem;
        line-height: 1.85;
    }

    .legal-page__document > p:first-child {
        margin-bottom: 1.75rem;
        color: var(--legal-muted);
        font-size: 0.85rem;
    }

    .legal-page__document h3,
    .legal-page__document h4,
    .legal-page__document h5 {
        margin: 2.15rem 0 0.8rem;
        padding-left: 0.9rem;
        border-left: 3px solid var(--legal-gold);
        color: var(--legal-ink);
        font-weight: 700;
        line-height: 1.45;
        scroll-margin-top: 7.5rem;
    }

    .legal-page__document h3 {
        font-size: 1.25rem;
    }

    .legal-page__document h4 {
        font-size: 1.12rem;
    }

    .legal-page__document h5 {
        font-size: 1rem;
    }

    .legal-page__document h4:first-of-type {
        margin-top: 0;
    }

    .legal-page__document p {
        margin-bottom: 1rem;
    }

    .legal-page__document ul {
        margin: 0 0 1.25rem;
        padding-left: 1.35rem;
    }

    .legal-page__document li {
        margin-bottom: 0.45rem;
        padding-left: 0.2rem;
    }

    .legal-page__document li::marker {
        color: var(--legal-gold);
    }

    .legal-page__document a {
        color: var(--legal-green);
        font-weight: 600;
        text-decoration-color: rgba(7, 83, 61, 0.35);
        text-underline-offset: 3px;
    }

    .legal-page-animations .legal-page__document > * {
        opacity: 0;
        transform: translateY(14px);
        transition: opacity 500ms ease, transform 500ms ease;
    }

    .legal-page-animations .legal-page__document > *.is-visible {
        opacity: 1;
        transform: translateY(0);
    }

    @media (max-width: 767.98px) {
        .legal-page {
            padding: 1rem 0 2rem;
        }

        .legal-page__navigation {
            position: relative;
            margin-bottom: 0;
        }

        .legal-page__document-column {
            padding-top: 1.25rem;
        }

        .legal-page__navigation-links {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.15rem 0.5rem;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        html {
            scroll-behavior: auto !important;
        }

        .legal-page *,
        .legal-page *::before,
        .legal-page *::after {
            scroll-behavior: auto !important;
            transition-duration: 0.01ms !important;
        }

        .legal-page-animations .legal-page__document > * {
            opacity: 1;
            transform: none;
        }
    }

    /* Mobile spacing fix - Terms of Use */
    @media (max-width: 991.98px) {
        .legal-page__document-column {
            margin-top: 20px;
        }
    }

</style>