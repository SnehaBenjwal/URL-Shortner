<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>URL Shortener</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            background: #f0f2f5;
            color: #333;
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        h1 {
            text-align: center;
            font-size: 2.5rem;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 8px;
        }

        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 40px;
            font-size: 1rem;
        }

        .card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            padding: 32px;
            margin-bottom: 32px;
        }

        .form-group {
            display: flex;
            gap: 12px;
        }

        .form-group input[type="url"] {
            flex: 1;
            padding: 14px 18px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            outline: none;
            transition: border-color 0.2s;
        }

        .form-group input[type="url"]:focus {
            border-color: #4f46e5;
        }

        .btn {
            padding: 14px 28px;
            background: #4f46e5;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
            white-space: nowrap;
        }

        .btn:hover {
            background: #4338ca;
        }

        .alert {
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 0.95rem;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #6ee7b7;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.95rem;
        }

        th {
            text-align: left;
            padding: 12px 16px;
            background: #f8fafc;
            color: #555;
            font-weight: 600;
            border-bottom: 2px solid #e5e7eb;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        td {
            padding: 14px 16px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background: #f8fafc;
        }

        .short-url-link {
            color: #4f46e5;
            text-decoration: none;
            font-weight: 600;
        }

        .short-url-link:hover {
            text-decoration: underline;
        }

        .original-url {
            max-width: 300px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            color: #555;
            display: block;
        }

        .badge {
            display: inline-block;
            padding: 4px 10px;
            background: #ede9fe;
            color: #4f46e5;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #888;
        }

        .empty-state p {
            font-size: 1rem;
        }

        .section-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #1a1a2e;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔗 URL Shortener</h1>
        <p class="subtitle">Paste a long URL and get a short, shareable link instantly.</p>

        <div class="card">
            @if(session('success'))
                <div class="alert alert-success">
                    ✅ {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-error">
                    ❌ {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('shorten') }}" method="POST">
                @csrf
                <div class="form-group">
                    <input
                        type="url"
                        name="original_url"
                        placeholder="Enter URL (e.g. https://example.com/very/long/url)"
                        value="{{ old('original_url') }}"
                        required
                    >
                    <button type="submit" class="btn">Shorten</button>
                </div>
            </form>
        </div>

        <div class="card">
            <div class="section-title">Shortened URLs</div>

            @if($urls->isEmpty())
                <div class="empty-state">
                    <p>No URLs shortened yet. Enter a URL above to get started!</p>
                </div>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Original URL</th>
                            <th>Short URL</th>
                            <th>Clicks</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($urls as $url)
                            <tr>
                                <td>{{ $url->id }}</td>
                                <td>
                                    <span class="original-url" title="{{ $url->original_url }}">
                                        {{ $url->original_url }}
                                    </span>
                                </td>
                                <td>
                                    <a
                                        href="{{ url('/' . $url->short_code) }}"
                                        class="short-url-link"
                                        target="_blank"
                                    >
                                        {{ url('/' . $url->short_code) }}
                                    </a>
                                </td>
                                <td>
                                    <span class="badge">{{ $url->click_count }}</span>
                                </td>
                                <td>{{ $url->created_at->format('Y-m-d H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</body>
</html>
