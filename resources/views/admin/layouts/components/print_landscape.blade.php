@push('css')
    <style>
        /* The print preview frame is A4 portrait by default and would cut off wide tables. */
        body.landscape #print-modal {
            width: 1122px;
            margin: 0 0 0 -589px;
        }

        /* The preview hides overflow, so a table that is still too wide needs a scrollbar. */
        body.landscape #print-modal-content {
            overflow: auto !important;
        }

        @media print {
            @page {
                margin: 0.5cm;
            }

            body {
                margin: 0;
                padding: 0;
            }
        }
    </style>
@endpush
