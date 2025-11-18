<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Community Recipes API</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            color-scheme: light dark;
        }
        body {
            margin: 0;
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #0f172a;
            color: #e2e8f0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        .card {
            width: min(960px, 100%);
            background: rgba(15, 23, 42, 0.9);
            border: 1px solid rgba(148, 163, 184, 0.2);
            border-radius: 1.5rem;
            padding: 3rem;
            box-shadow: 0 10px 45px rgba(15, 23, 42, 0.6);
        }
        h1 {
            font-size: clamp(2rem, 4vw, 3rem);
            margin-bottom: 1rem;
            color: #f8fafc;
        }
        p {
            color: #cbd5f5;
            line-height: 1.7;
        }
        .pill {
            display: inline-flex;
            align-items: center;
            gap: .75rem;
            padding: .8rem 1.5rem;
            border-radius: 999px;
            border: 1px solid rgba(248, 250, 252, 0.2);
            margin-right: .75rem;
            margin-top: .75rem;
            font-size: .95rem;
            color: #f8fafc;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }
        .tile {
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(148, 163, 184, 0.2);
            border-radius: 1rem;
            padding: 1.5rem;
        }
        .tile h3 {
            margin-top: 0;
            margin-bottom: .5rem;
            color: #f8fafc;
        }
        a {
            color: #38bdf8;
            text-decoration: none;
        }
        code {
            background: rgba(15, 23, 42, 0.8);
            padding: .35rem .5rem;
            border-radius: .5rem;
            font-size: .9rem;
            border: 1px solid rgba(148, 163, 184, 0.3);
        }
        footer {
            margin-top: 2.5rem;
            font-size: .9rem;
            color: #94a3b8;
        }
    </style>
</head>
<body>
<main class="card">
    <p class="pill">Laravel 11 · JSON:API · Scout · Spatie Media Library</p>
    <h1>Community Recipes API</h1>
    <p>
        A headless API for curating and discovering community recipes. Includes nutrition-focused recipe builder,
        tagging, rating, search-as-you-type powered by Meilisearch, and moderator tooling with role-gated approvals.
    </p>

    <div class="grid">
        <div class="tile">
            <h3>Base URL</h3>
            <code>{{ url('/api/v1') }}</code>
            <p>JSON:API compliant resources for recipes, tags, and ratings.</p>
        </div>
        <div class="tile">
            <h3>Search</h3>
            <code>GET /api/search?q=term</code>
            <p>Scout + Meilisearch live search with filters and pagination.</p>
        </div>
        <div class="tile">
            <h3>Moderation</h3>
            <code>GET /api/moderation/recipes/pending</code>
            <p>Role-gated approval workflow for moderators and admins.</p>
        </div>
        <div class="tile">
            <h3>Media</h3>
            <code>POST /api/v1/recipes/{id}/media</code>
            <p>Spatie Media Library uploads with conversions & galleries.</p>
        </div>
    </div>

    <footer>
        Explore the full API reference in <a href="{{ url('/README.md') }}">README.md</a> or check
        `HOW_TO_RUN.md` for setup instructions.
    </footer>
</main>
</body>
</html>

