<x-table-list>
    <x-slot name="header">
        <tr>
            <th width="5%">#</th>
            <th width="35%">
                <i class="bi bi-geo-alt me-1"></i> Nama Lokasi
            </th>
            <th width="15%">
                <i class="bi bi-box-seam me-1"></i> Jumlah Barang
            </th>
            <th width="35%">
                <i class="bi bi-list-ul me-1"></i> Daftar Barang
            </th>
            <th width="10%">Aksi</th>
        </tr>
    </x-slot>

    @forelse ($lokasis as $index => $lokasi)
        <tr>
            <td>{{ $lokasis->firstItem() + $index }}</td>
            <td>
                <i class="bi bi-geo-alt-fill text-danger"></i>
                <strong>{{ $lokasi->nama_lokasi }}</strong>
            </td>
            <td>
                @if($lokasi->barang_count > 0)
                    <span class="badge bg-primary">
                        {{ $lokasi->barang_count }} Barang
                    </span>
                @else
                    <span class="badge bg-secondary">0 Barang</span>
                @endif
            </td>
            <td>
                @if($lokasi->barang_count > 0)
                    <button class="btn btn-sm btn-outline-info" 
                            type="button" 
                            data-bs-toggle="collapse" 
                            data-bs-target="#barang-{{ $lokasi->id }}" 
                            aria-expanded="false">
                        <i class="bi bi-eye"></i> Lihat {{ $lokasi->barang_count }} barang
                    </button>
                    <div class="collapse mt-2" id="barang-{{ $lokasi->id }}">
                        <div class="card card-body bg-light">
                            @foreach($lokasi->barang as $barang)
                                <div class="mb-2 pb-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                                    <span class="badge bg-dark me-2">{{ $barang->kode_barang }}</span>
                                    <span>{{ $barang->nama_barang }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <small class="text-muted">
                        <i class="bi bi-inbox"></i> Belum ada barang
                    </small>
                @endif
            </td>
            <td>
                @can('manage lokasi')
                   
                        <x-tombol-aksi href="{{ route('lokasi.edit', $lokasi->id) }}" type="edit" />
                        <x-tombol-aksi :href="route('lokasi.destroy', $lokasi->id)" type="delete" />
                    
                @endcan
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="5" class="text-center">
                <div class="alert alert-danger">
                    Data lokasi belum tersedia.
                </div>
            </td>
        </tr>
    @endforelse
</x-table-list>

<style>
.table td {
    vertical-align: middle;
}
</style>