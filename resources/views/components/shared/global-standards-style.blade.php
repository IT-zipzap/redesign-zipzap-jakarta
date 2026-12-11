<style>
    /* ===== ZIPZAP GLOBAL UI STANDARDS ===== */
    /* Typography: consistent H1/H2 weight, size & line-height */
    h1 { font-size: clamp(2rem, 3.5vw, 3rem) !important; font-weight: 800 !important; line-height: 1.12 !important; letter-spacing: -0.02em !important; }
    h2 { font-size: clamp(1.5rem, 2.5vw, 2.25rem) !important; font-weight: 800 !important; line-height: 1.2 !important; letter-spacing: -0.02em !important; }
    h3 { font-weight: 800; letter-spacing: -0.01em; }

    /* Standard eyebrow / badge */
    .eyebrow-std {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.4rem 1rem;
        border-radius: 9999px;
        font-size: 0.72rem;
        line-height: 1;
        font-weight: 800;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        background-color: #FFF1F2;
        color: #EB1B21;
        border: 1px solid rgba(254, 202, 202, 0.8);
        box-shadow: 0 1px 2px rgba(17, 24, 39, 0.05);
    }
    .eyebrow-std .dot { width: 0.375rem; height: 0.375rem; border-radius: 9999px; background-color: #EB1B21; }
    .eyebrow-std--light { background-color: rgba(255,255,255,0.15); color: #ffffff; border-color: rgba(255,255,255,0.22); }
    .eyebrow-std--light .dot { background-color: #ffffff; }

    /* Standard red underline for H2 */
    .h2-underline {
        height: 0.375rem;
        width: 6rem;
        border-radius: 9999px;
        background: linear-gradient(90deg, transparent, #EB1B21, transparent);
        margin-top: 1rem;
        margin-left: auto;
        margin-right: auto;
    }
    .h2-underline-left { margin-left: 0; margin-right: auto; }
    .h2-underline--light { background: linear-gradient(90deg, transparent, rgba(255,255,255,0.85), transparent); }

    /* Standard section spacing */
    .section-std { padding-top: 3rem; padding-bottom: 3rem; }
    @media (min-width: 1024px) { .section-std { padding-top: 5rem; padding-bottom: 5rem; } }

    /* Shared brand gradient background */
    .section-brand-blend,
    .section-dark-hero {
        background:
            radial-gradient(circle at 10% 15%, rgba(255, 255, 255, 0.25) 0%, rgba(255, 255, 255, 0.06) 35%, transparent 60%),
            radial-gradient(circle at 90% 90%, rgba(74, 4, 7, 0.75) 0%, rgba(74, 4, 7, 0.3) 45%, transparent 70%),
            linear-gradient(125deg, #EB1B21 0%, #C4141A 28%, #8A0A0F 62%, #420407 100%);
    }
</style>
