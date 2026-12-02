<table class="table">
    <thead><tr><th>Profesi</th><th>Level</th><th>Lama belajar</th><th>Perkiraan penghasilan</th></tr></thead>
    <tbody>
        @foreach ($paths as $path)
            <tr>
                <td><a href="{{ route('paths.show', $path) }}">{{ $path->title }}</a><span class="sub">{{ $path->summary }}</span></td>
                <td class="num" data-label="Level">{{ $path->difficulty_label }}</td>
                <td class="num" data-label="Lama belajar">{{ $path->duration_text ?: '–' }}</td>
                <td class="num" data-label="Penghasilan">{{ \Illuminate\Support\Str::after($path->salary_text ?? '–', 'Perkiraan ') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
