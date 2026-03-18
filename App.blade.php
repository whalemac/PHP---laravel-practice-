<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assignment Submission Tracker</title>
    <style>
        /* ── Reset & Base ── */
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: #f0f4f8;
            color: #1e293b;
            min-height: 100vh;
        }

        /* ── Nav ── */
        nav {
            background: #1e40af;
            padding: 0 2rem;
            display: flex;
            align-items: center;
            height: 60px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .2);
        }

        nav a {
            color: #fff;
            text-decoration: none;
            font-size: 1.1rem;
            font-weight: 600;
            letter-spacing: .02em;
        }

        nav a:hover {
            opacity: .85;
        }

        /* ── Container ── */
        .container {
            max-width: 960px;
            margin: 2rem auto;
            padding: 0 1.25rem;
        }

        /* ── Page Header ── */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
        }

        .page-header h1 {
            font-size: 1.6rem;
            font-weight: 700;
            color: #1e293b;
        }

        /* ── Buttons ── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            padding: .5rem 1.1rem;
            border-radius: 6px;
            font-size: .9rem;
            font-weight: 600;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: filter .15s;
        }

        .btn:hover {
            filter: brightness(.9);
        }

        .btn-primary {
            background: #1e40af;
            color: #fff;
        }

        .btn-warning {
            background: #d97706;
            color: #fff;
        }

        .btn-danger {
            background: #dc2626;
            color: #fff;
        }

        .btn-secondary {
            background: #64748b;
            color: #fff;
        }

        /* ── Flash Message ── */
        .alert {
            padding: .85rem 1.1rem;
            border-radius: 8px;
            margin-bottom: 1.25rem;
            font-size: .92rem;
            font-weight: 500;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        /* ── Validation errors ── */
        .error-list {
            background: #fee2e2;
            border: 1px solid #fecaca;
            border-radius: 8px;
            padding: .85rem 1.1rem .85rem 1.5rem;
            margin-bottom: 1.25rem;
            color: #991b1b;
            font-size: .9rem;
        }

        .error-list li {
            margin-top: .25rem;
        }

        .field-error {
            color: #dc2626;
            font-size: .82rem;
            margin-top: .3rem;
            display: block;
        }

        /* ── Card ── */
        .card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, .08);
            overflow: hidden;
        }

        /* ── Table ── */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: .92rem;
        }

        thead th {
            background: #1e40af;
            color: #fff;
            padding: .85rem 1rem;
            text-align: left;
            font-weight: 600;
            letter-spacing: .03em;
            font-size: .82rem;
            text-transform: uppercase;
        }

        tbody tr {
            border-bottom: 1px solid #e2e8f0;
        }

        tbody tr:last-child {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        td {
            padding: .85rem 1rem;
            vertical-align: middle;
        }

        .actions {
            display: flex;
            gap: .5rem;
        }

        /* ── Status Badge ── */
        .badge {
            display: inline-block;
            padding: .2rem .7rem;
            border-radius: 999px;
            font-size: .78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .badge-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-submitted {
            background: #dcfce7;
            color: #166534;
        }

        /* ── Empty State ── */
        .empty {
            text-align: center;
            padding: 3rem 1rem;
            color: #94a3b8;
        }

        .empty svg {
            margin-bottom: .75rem;
            opacity: .4;
        }

        .empty p {
            font-size: 1rem;
        }

        /* ── Form ── */
        .form-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, .08);
            padding: 2rem;
            max-width: 600px;
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        label {
            display: block;
            font-size: .88rem;
            font-weight: 600;
            margin-bottom: .4rem;
            color: #374151;
        }

        label .required {
            color: #dc2626;
            margin-left: .2rem;
        }

        input[type="text"],
        select {
            width: 100%;
            padding: .6rem .85rem;
            border: 1.5px solid #d1d5db;
            border-radius: 6px;
            font-size: .95rem;
            background: #fff;
            color: #1e293b;
            transition: border-color .15s, box-shadow .15s;
        }

        input[type="text"]:focus,
        select:focus {
            outline: none;
            border-color: #1e40af;
            box-shadow: 0 0 0 3px rgba(30, 64, 175, .15);
        }

        input.is-invalid,
        select.is-invalid {
            border-color: #dc2626;
        }

        .form-actions {
            display: flex;
            gap: .75rem;
            margin-top: 1.75rem;
        }
    </style>
</head>

<body>

    <nav>
        <a href="{{ route('submissions.index') }}">📋 Assignment Submission Tracker</a>
    </nav>

    <div class="container">

        {{-- Flash success message --}}
        @if (session('success'))
            <div class="alert alert-success">
                ✅ {{ session('success') }}
            </div>
        @endif

        {{-- Global validation errors --}}
        @if ($errors->any())
            <div class="alert-error"
                style="background:#fee2e2;border:1px solid #fecaca;border-radius:8px;padding:.85rem 1.1rem;margin-bottom:1.25rem;">
                <strong style="color:#991b1b;">⚠ Please fix the following errors:</strong>
                <ul class="error-list" style="margin:0;padding:0;list-style:disc inside;">
                    @foreach ($errors->all() as $error)
                        <li style="color:#991b1b;margin-top:.25rem;font-size:.9rem;">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

    </div>

</body>

</html>