@push('css')
    <!-- JSONDiffPatch Stylesheet -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jsondiffpatch/0.7.7/formatters/styles/html.css" />
@endpush

@push('scripts')
    <!-- JSONDiffPatch is only published as ES modules, so it is exposed to the inline scripts of the page here. -->
    <script type="module">
        import { diff_match_patch as diffMatchPatch } from 'https://cdn.jsdelivr.net/npm/@dmsnell/diff-match-patch@1.1.0/index.js';
        import { create } from 'https://cdnjs.cloudflare.com/ajax/libs/jsondiffpatch/0.7.7/index.js';
        import * as html from 'https://cdnjs.cloudflare.com/ajax/libs/jsondiffpatch/0.7.7/formatters/html.js';

        const differ = create({ textDiff: { diffMatchPatch } });

        window.jsondiffpatch = {
            diff: (left, right) => differ.diff(left, right),
            formatters: { html },
        };
    </script>
@endpush
