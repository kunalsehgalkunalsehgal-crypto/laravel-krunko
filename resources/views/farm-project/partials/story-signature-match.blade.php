{{-- Optional: match the KRUNKO Our Story bottom logo. Remove its include to undo. --}}
<style id="fp-story-krunko-signature-match">
    .fp-story.krlegacy-new .kl-signature {
        --kl-dark: #152d16;
    }

    /* KRUNKO uses the logo's natural flow and the image's 500px HTML width. */
    .fp-story.krlegacy-new .kl-signature .kl-kaushal-logo {
        position: static;
        display: block;
        width: auto;
        height: auto;
        flex: 0 1 auto;
        overflow: visible;
    }

    /* Override the old desktop and mobile crop rules only in this section. */
    .fp-story.krlegacy-new .kl-signature .kl-kaushal-logo img {
        position: static;
        display: block;
        width: 500px;
        max-width: 100%;
        height: auto;
        object-fit: fill;
    }
</style>
