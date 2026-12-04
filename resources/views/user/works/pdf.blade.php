<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>{{ $work->title }}</title>

    <style>
        @page {
            margin: 2.5cm 2cm;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11pt;
            line-height: 1.7;
            color: #222;
        }

        h1 {
            margin-bottom: 8px;
            font-size: 20pt;
        }

        .metadata {
            margin-bottom: 24px;
            color: #555;
            font-size: 10pt;
        }

        .content {
            white-space: normal;
            text-align: justify;
        }

        .content p {
            margin: 0 0 10px;
        }

        h2 {
            margin-bottom: 10px;
            font-size: 14pt;
        }   
    </style>
</head>

<body>
    <h1>{{ $work->title }}</h1>

    <div class="metadata">
        <div>Penulis: {{ $work->user->name ?? '-' }}</div>
        <div>Kategori: {{ $work->category->name ?? '-' }}</div>
        <div>Genre: {{ $work->genre->name ?? '-' }}</div>
        <div>Tanggal dibuat: {{ $work->created_at->format('d-m-Y') }}</div>
    </div>

    <h2>Konten Karya</h2>
    <div class="content">
        {!! nl2br(e($work->content)) !!} //n12br digunakan untuk menampilkan konten karya dengan format
    </div>
</body>

</html>