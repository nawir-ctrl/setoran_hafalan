<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <title>Rekap Hafalan</title>
        <style>
            body {
                font-family: DejaVu Sans, sans-serif;
                color: #0f172a;
                font-size: 12px;
                line-height: 1.45;
            }
            .header {
                border-bottom: 2px solid #0f172a;
                padding-bottom: 12px;
                margin-bottom: 18px;
            }
            .title {
                font-size: 20px;
                font-weight: bold;
                margin-bottom: 4px;
            }
            .subtitle {
                color: #334155;
                font-size: 11px;
            }
            .meta {
                margin-top: 10px;
                font-size: 11px;
                color: #475569;
            }
            .section {
                margin-bottom: 18px;
            }
            .section-title {
                background: #e2e8f0;
                padding: 8px 10px;
                font-weight: bold;
                margin-bottom: 0;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 12px;
            }
            th, td {
                border: 1px solid #cbd5e1;
                padding: 7px 8px;
                vertical-align: top;
                text-align: left;
            }
            th {
                background: #f8fafc;
                font-weight: bold;
            }
            .muted {
                color: #64748b;
            }
            .footer {
                margin-top: 28px;
                font-size: 11px;
                color: #475569;
            }
            .empty {
                padding: 14px;
                border: 1px solid #cbd5e1;
                background: #f8fafc;
            }
        </style>
    </head>
    <body>
        <div class="header">
            <div class="title">{{ $profilPesantren->nama_pesantren }}</div>
            <div class="subtitle">{{ $profilPesantren->fullAddress() }}</div>
            <div class="subtitle">
                @if ($profilPesantren->telepon)
                    Telp: {{ $profilPesantren->telepon }}
                @endif
                @if ($profilPesantren->email)
                    | Email: {{ $profilPesantren->email }}
                @endif
                @if ($profilPesantren->website)
                    | Website: {{ $profilPesantren->website }}
                @endif
            </div>
            <div class="meta">
                <strong>Dokumen:</strong> Rekap Hafalan Santri<br>
                <strong>Dicetak pada:</strong> {{ $printedAt->format('d M Y H:i') }}<br>
                <strong>Dicetak oleh:</strong> {{ $printedBy->name }} ({{ ucfirst($printedBy->role) }})<br>
                @if ($profilPesantren->nama_pimpinan)
                    <strong>Pimpinan Pesantren:</strong> {{ $profilPesantren->nama_pimpinan }}
                @endif
            </div>
        </div>

        @if (collect($filters)->filter()->isNotEmpty())
            <div class="section">
                <div class="muted">
                    <strong>Filter aktif:</strong>
                    {{ $filters['tanggal'] ?? '-' }}
                    @if (!empty($filters['santri_id'])) | Santri ID: {{ $filters['santri_id'] }} @endif
                    @if (!empty($filters['jenis_hafalan_id'])) | Jenis Hafalan ID: {{ $filters['jenis_hafalan_id'] }} @endif
                    @if (!empty($filters['search'])) | Pencarian: {{ $filters['search'] }} @endif
                </div>
            </div>
        @endif

        @forelse ($rekap as $tanggal => $items)
            <div class="section">
                <div class="section-title">{{ \Illuminate\Support\Carbon::parse($tanggal)->translatedFormat('d F Y') }}</div>
                <table>
                    <thead>
                        <tr>
                            <th style="width: 18%;">Santri</th>
                            <th style="width: 14%;">Kelas</th>
                            <th style="width: 16%;">Jenis Hafalan</th>
                            <th style="width: 24%;">Materi</th>
                            <th style="width: 14%;">Pembina</th>
                            <th style="width: 6%;">Nilai</th>
                            <th style="width: 8%;">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td>{{ $item->santri->user->name }}</td>
                                <td>{{ $item->santri->kelas }}</td>
                                <td>{{ $item->jenisHafalan?->nama ?? '-' }}</td>
                                <td>
                                    @if ($item->surah)
                                        {{ $item->surah }} ayat {{ $item->ayat_dari }}-{{ $item->ayat_sampai }}
                                    @else
                                        {{ $item->materi }}
                                    @endif
                                </td>
                                <td>{{ $item->pembina->user->name ?? 'Admin' }}</td>
                                <td>{{ $item->nilai }}</td>
                                <td>{{ $item->keterangan ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @empty
            <div class="empty">Belum ada data rekap hafalan yang sesuai dengan filter.</div>
        @endforelse

        <div class="footer">
            Dokumen ini dibuat otomatis oleh sistem setoran hafalan {{ $profilPesantren->nama_pesantren }}.
        </div>
    </body>
</html>
