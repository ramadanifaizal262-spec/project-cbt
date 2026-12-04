
@extends('layouts.app')

@section('title', 'Dashboard User')

@section('content')

<div class="app-shell">

    @include('partials.sidebar')

    <main class="main-area">

        <header class="page-header">
            <div>
                <h1>Dashboard</h1>
                <p>
                    Selamat datang, {{ auth()->user()->name }}.
                    Mari terus berkarya!
                </p>
            </div>

            <span class="status">Akun Aktif</span>
        </header>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <section class="stat-grid">

            <div class="stat-card">
                <span>Total Karya Saya</span>
                <h2>{{ $totalWorks }}</h2>
            </div>

            <div class="stat-card">
                <span>Karya Terbaru</span>
                <h2>{{ $latestWorks->count() }}</h2>
            </div>

            <div class="stat-card">
                <span>Total Komentar</span>
                <h2>{{ $totalComments }}</h2>
            </div>

            <div class="stat-card">
                <span>Riwayat Baca</span>
                <h2>{{ $totalReadingHistories }}</h2>
            </div>

        </section>

        {{-- Chart diagram jumlah--}}
        <section class="content-card">
            <div class="card-heading">
                <div>
                    <h2>Pembaca Karya Saya</h2>
                    <p>Jumlah pembaca tiap karya kamu.</p>
                </div>
            </div>
            <div style="max-width: 250px;">
                <canvas id="chartPembaca"></canvas>
            </div>
        </section>

        <section class="content-card">

            <div class="card-heading">
                <div>
                    <h2>Karya Terbaru Saya</h2>
                    <p>Karya tulis yang terakhir kamu buat.</p>
                </div>

                <a href="{{ route('works.create') }}"
                   class="btn-primary">
                    + Buat Karya
                </a>
            </div>

            <form method="GET" class="filter-form">
                <input type="text" name="search" placeholder="Cari judul karya..." value="{{ request('search') }}">

                <select name="category">
                    <option value="">Semua Kategori</option>
                    <option value="Cerpen" @selected(request('category') == 'Cerpen')>Cerpen</option>
                    <option value="Puisi" @selected(request('category') == 'Puisi')>Puisi</option>
                    <option value="Artikel" @selected(request('category') == 'Artikel')>Artikel</option>
                    <option value="Esai" @selected(request('category') == 'Esai')>Esai</option>
                    <option value="Opini" @selected(request('category') == 'Opini')>Opini</option>
                </select>

                <select name="genre">
                    <option value="">Semua Genre</option>
                    <option value="Fiksi" @selected(request('genre') == 'Fiksi')>Fiksi</option>
                    <option value="Non Fiksi" @selected(request('genre') == 'Non Fiksi')>Non Fiksi</option>
                    <option value="Persahabatan" @selected(request('genre') == 'Persahabatan')>Persahabatan</option>
                    <option value="Kehidupan" @selected(request('genre') == 'Kehidupan')>Kehidupan</option>
                    <option value="Pendidikan" @selected(request('genre') == 'Pendidikan')>Pendidikan</option>
                </select>

                <button type="submit" class="btn-primary">Cari</button>
            </form>

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Karya</th>
                            <th>Kategori</th>
                            <th>Genre</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($latestWorks as $work)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $work->title }}</td>
                                <td>{{ $work->category->name ?? '-' }}</td>
                                <td>{{ $work->genre->name ?? '-' }}</td>
                                <td>{{ $work->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <a href="{{ route('works.show', $work->id) }}">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty">
                                    Kamu belum memiliki karya.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>

            </div>

            <div class="card-footer">
                <a href="{{ route('works.index') }}" class="btn-outline">
                    Lihat Semua Karya
                </a>
            </div>

        </section>

    </main>

</div>

{{-- Chart --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const labels = @json($chartLabels);
    const data = @json($chartData);
    const kosong = labels.length === 1 && labels[0] === 'Belum ada data';
 
    new Chart(document.getElementById('chartPembaca'), {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: data,
                backgroundColor: kosong ? ['#e5e0d8'] : ['#f97316', '#18181b', '#fb923c', '#d6ccc2', '#c2410c', '#52525b']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
</script>

@endsection

