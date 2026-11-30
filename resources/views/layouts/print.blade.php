<!DOCTYPE html>
<html data-bs-theme="light" lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Document') - {{ config('app.name', 'TMS') }}</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicons/favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,500,600,700%7cPoppins:300,400,500,600,700,800,900&amp;display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/theme.min.css') }}" rel="stylesheet">
    <style>
        body {
            background-color: #edf2f9;
            color: #232e3c;
            font-size: 13px;
        }
        .print-container {
            max-width: 840px;
            margin: 20px auto;
            background: #ffffff;
            padding: 32px;
            box-shadow: 0 7px 14px 0 rgba(65, 69, 88, 0.1), 0 3px 6px 0 rgba(0, 0, 0, 0.07);
            border-radius: 0.375rem;
        }
        .table-print th {
            background-color: #edf2f9 !important;
            color: #232e3c;
            font-weight: 600;
        }
        .table-print td, .table-print th {
            padding: 8px 12px;
            border: 1px solid #d8e2ef;
        }
        .stamp-box {
            border: 1px dashed #9da9bb;
            height: 90px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #748194;
            font-size: 11px;
            border-radius: 4px;
        }
        @media print {
            body {
                background: #ffffff !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .print-container {
                box-shadow: none !important;
                padding: 0 !important;
                margin: 0 !important;
                max-width: 100% !important;
            }
            .no-print {
                display: none !important;
            }
            @page {
                size: A4;
                margin: 12mm;
            }
        }
    </style>
</head>
<body>
    <div class="no-print container" style="max-width: 840px;">
        <div class="card mt-3 mb-0 shadow-sm">
            <div class="card-body py-2 px-3 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <img class="me-2" src="{{ asset('assets/img/icons/spot-illustrations/falcon.png') }}" alt="" width="26" />
                    <span class="fw-semi-bold text-800 fs-10">Official Print Preview</span>
                </div>
                <div>
                    <button onclick="window.print()" class="btn btn-falcon-primary btn-sm px-3">
                        <span class="fas fa-print me-1"></span> Print / Save as PDF
                    </button>
                    <button onclick="window.close()" class="btn btn-falcon-default btn-sm px-3 ms-1">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="print-container">
        @yield('content')
    </div>

    <script src="{{ asset('vendors/fontawesome/all.min.js') }}"></script>
</body>
</html>
