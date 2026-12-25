<div class="d-flex flex-wrap gap-1 justify-content-end">
    @if ($version->scheduleConfig)
        <a href="{{ route('schedules.index', ['schedule_version_id' => $version->id]) }}" class="btn btn-sm btn-outline-secondary">Jadwal</a>
        <a href="{{ route('schedules.conflicts', ['schedule_version_id' => $version->id]) }}" class="btn btn-sm btn-outline-info">Konflik</a>
        @if ($version->status === 'published')
            @can('view.schedule-occurrences')
                <a href="{{ route('schedule-occurrences.index', ['schedule_version_id' => $version->id]) }}" class="btn btn-sm btn-outline-success">Sesi Aktual</a>
            @endcan
            @can('generate.schedule-occurrences')
                <a href="{{ route('schedule-occurrences.create', ['schedule_version_id' => $version->id]) }}" class="btn btn-sm btn-outline-primary">Generate Sesi</a>
            @endcan
        @endif
    @endif

    @if ($version->status === 'draft')
        @can('update.schedule-versions')
            <a href="{{ route('schedule-versions.edit', $version) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
        @endcan
        @can('delete.schedule-versions')
            <form method="POST" action="{{ route('schedule-versions.destroy', $version) }}" class="d-inline" onsubmit="return confirm('Hapus versi draft v{{ $version->version_number }}?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
            </form>
        @endcan
        @can('review.schedule-versions')
            <form method="POST" action="{{ route('schedule-versions.submit-review', $version) }}" class="d-inline" onsubmit="return confirm('Ajukan versi v{{ $version->version_number }} untuk review?')">
                @csrf
                <button type="submit" class="btn btn-sm btn-primary">Ajukan Review</button>
            </form>
        @endcan
    @elseif ($version->status === 'review')
        @can('review.schedule-versions')
            <form method="POST" action="{{ route('schedule-versions.return-to-draft', $version) }}" class="d-inline" onsubmit="return confirm('Kembalikan versi v{{ $version->version_number }} ke status Draft?')">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-secondary">Kembalikan ke Draft</button>
            </form>
        @endcan
        @can('publish.schedule-versions')
            <a href="{{ route('schedule-versions.publish-confirm', $version) }}" class="btn btn-sm btn-success">Publikasikan</a>
        @endcan
    @elseif ($version->status === 'published')
        @can('archive.schedule-versions')
            <form method="POST" action="{{ route('schedule-versions.archive', $version) }}" class="d-inline" onsubmit="return confirm('Arsipkan versi publikasi v{{ $version->version_number }}? Jadwal aktif akan ditandai diarsipkan.')">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger">Arsipkan</button>
            </form>
        @endcan
    @endif
</div>
