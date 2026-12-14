<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1.0">
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #fff;
            padding: 30px;
            border: 1px solid #e2e8f0;
        }
        .header {
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 2px solid #212529;
        }
        .header h1 {
            color: #212529;
            margin: 0;
            font-size: 22px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .content {
            padding: 20px 0;
        }
        .blog-title {
            color: #212529;
            font-size: 22px;
            margin-bottom: 10px;
        }
        .blog-meta {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 18px;
        }
        .button {
            display: inline-block;
            padding: 12px 28px;
            background-color: #212529;
            color: #fff !important;
            text-decoration: none;
            font-weight: bold;
            margin: 18px 0;
        }
        .footer {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #eee;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Wisherpro Blog</h1>
        </div>

        <div class="content">
            <h2 class="blog-title">{{ $blog->title }}</h2>

            <p class="blog-meta">
                By {{ $blog->author_name ?: 'Wisherpro Editorial' }} &bull;
                {{ $blog->reading_time }} min read &bull;
                {{ ($blog->published_at ?? $blog->created_at ?? now())->format('M d, Y') }}
            </p>

            <p>{{ $blog->seo_description }}</p>

            <p style="text-align: center;">
                <a href="{{ route('blog.show', $blog->slug) }}" class="button">Read Full Article</a>
            </p>
        </div>

        <div class="footer">
            <p>If you no longer wish to receive these emails, <a href="{{ route('unsubscribe', $subscriber ? $subscriber->verification_token : 'invalid') }}">click here to unsubscribe</a>.</p>
            <p>&copy; {{ date('Y') }} Wisherpro. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
