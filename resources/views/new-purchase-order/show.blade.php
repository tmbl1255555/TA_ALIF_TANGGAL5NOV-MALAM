<x-layout>
    <x-slot:title>Detail Purchase Order</x-slot:title>

    <div class="container-fluid py-4">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="card mb-4">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Purchase Order #{{ $po->po_number }}</h5>
                    <div>
                        @if($po->status !== 'draft')
                            <a href="{{ route('new-purchase-orders.pdf', $po->id) }}" 
                               class="btn btn-secondary" target="_blank">
                                <i class="fas fa-file-pdf"></i> Export PDF
                            </a>
                        @endif
                        @if($po->status === 'draft' || $po->status === 'sent')
                            <a href="{{ route('new-purchase-orders.prices.edit', $po->id) }}" 
                               class="btn btn-warning">
                                <i class="fas fa-edit"></i> Update Harga
                            </a>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-body">
                <!-- Informasi PO -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="mb-3">Informasi PO:</h6>
                        <table class="table table-sm">
                            <tr>
                                <td width="150">Nomor PR</td>
                                <td>: {{ $po->purchaseRequest->pr_number }}</td>
                            </tr>
                            <tr>
                                <td>Nomor PO</td>
                                <td>: {{ $po->po_number }}</td>
                            </tr>
                            <tr>
                                <td>Tanggal PO</td>
                                <td>: {{ $po->po_date ? $po->po_date->format('d/m/Y') : '-' }}</td>
                            </tr>
                            <tr>
                                <td>Status</td>
                                <td>: 
                                    @if($po->status === 'draft')
                                        <span class="badge bg-warning">Draft</span>
                                    @elseif($po->status === 'sent')
                                        <span class="badge bg-info">Terkirim</span>
                                    @elseif($po->status === 'confirmed')
                                        <span class="badge bg-primary">Dikonfirmasi</span>
                                    @elseif($po->status === 'received')
                                        <span class="badge bg-success">Diterima</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6 class="mb-3">Informasi Supplier:</h6>
                        <table class="table table-sm">
                            <tr>
                                <td width="150">Nama</td>
                                <td>: {{ $po->supplier->name }}</td>
                            </tr>
                            <tr>
                                <td>Telepon</td>
                                <td>: {{ $po->supplier->phone }}</td>
                            </tr>
                            <tr>
                                <td>Email</td>
                                <td>: {{ $po->supplier->email }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Daftar Item -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Jumlah</th>
                                <th>Satuan</th>
                                <th class="text-end">Harga</th>
                                <th>Status Harga</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($po->items as $item)
                                <tr>
                                    <td>{{ $item->product_name }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ $item->unit }}</td>
                                    <td class="text-end">
                                        {{ number_format($item->final_unit_price ?? $item->unit_price) }}
                                        @if($item->is_estimated_price)
                                            <span class="badge bg-warning">Estimasi</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->is_estimated_price)
                                            <span class="badge bg-warning">Estimasi</span>
                                            @if($item->price_notes)
                                                <br><small class="text-muted">{{ $item->price_notes }}</small>
                                            @endif
                                        @else
                                            <span class="badge bg-success">Final</span>
                                        @endif
                                    </td>
                                    <td class="text-end">{{ number_format($item->quantity * ($item->final_unit_price ?? $item->unit_price)) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-end">Total</th>
                                <th class="text-end">{{ number_format($po->total_amount) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                @if($po->notes)
                    <div class="mt-4">
                        <h6>Catatan:</h6>
                        <p class="mb-0">{{ $po->notes }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Tombol Aksi -->
        @if($po->status === 'draft')
            <div class="mt-4">
                @if(!$po->prices_confirmed)
                    <a href="{{ route('new-purchase-orders.prices.edit', $po->id) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Update Harga
                    </a>
                @endif

                <form action="{{ route('new-purchase-orders.mark-sent', $po->id) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-primary" 
                            onclick="return confirm('Tandai PO ini sebagai terkirim?')"
                            {{ !$po->prices_confirmed ? 'disabled' : '' }}>
                        <i class="fas fa-paper-plane"></i> Kirim ke Supplier
                    </button>
                </form>
                
                @if(!$po->prices_confirmed)
                    <div class="text-danger mt-2">
                        <small><i class="fas fa-exclamation-circle"></i> PO tidak dapat dikirim sebelum semua harga dikonfirmasi</small>
                    </div>
                @endif
            </div>
        @endif
    </div>
</x-layout>