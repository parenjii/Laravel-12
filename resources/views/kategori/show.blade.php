<div>
    <h1>Kategori : {{ $kategori->kategori }}</h1>
    <ol>
        @forelse($kategori->products as $i => $p)
            <li>{{ $p->nama }} : {{ $p->qty }}</li>
        @empty
            <li>Tidak ada product</li>
        @endforelse
    </ol>
</div>
