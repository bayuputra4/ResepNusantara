<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>{{ route('resep.index') }}</loc>
    </url>
    @foreach ($reseps as $resep)
        <url>
            <loc>{{ route('resep.show', $resep->slug) }}</loc>
            @if ($resep->updated_at)
                <lastmod>{{ $resep->updated_at->toAtomString() }}</lastmod>
            @endif
        </url>
    @endforeach
</urlset>
