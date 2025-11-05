@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Update Harga PO #{{ $po->po_number }}</h1>
        <a href="{{ route('new-purchase-orders.show', $po->id) }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
            Kembali
        </a>
    </div>

    @if ($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('new-purchase-orders.prices.update', $po->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <p><strong>Supplier:</strong> {{ $po->supplier->name }}</p>
                <p><strong>Tanggal:</strong> {{ $po->po_date->format('d/m/Y') }}</p>
            </div>

            <table class="min-w-full divide-y divide-gray-200 mb-4">
                <thead>
                    <tr>
                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Item
                        </th>
                        <th class="px-6 py-3 bg-gray-50 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Quantity
                        </th>
                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Satuan
                        </th>
                        <th class="px-6 py-3 bg-gray-50 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Harga Satuan
                        </th>
                        <th class="px-6 py-3 bg-gray-50 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Estimasi?
                        </th>
                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Catatan Harga
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($po->items as $item)
                    <tr>
                        <td class="px-6 py-4">
                            {{ $item->product_name }}
                            <input type="hidden" name="items[{{ $loop->index }}][id]" value="{{ $item->id }}">
                        </td>
                        <td class="px-6 py-4 text-right">
                            {{ number_format($item->quantity, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $item->unit }}
                        </td>
                        <td class="px-6 py-4">
                            <input type="number" 
                                   name="items[{{ $loop->index }}][unit_price]" 
                                   value="{{ old("items.{$loop->index}.unit_price", $item->unit_price) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                   step="0.01"
                                   required>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <input type="checkbox" 
                                   name="items[{{ $loop->index }}][is_estimated_price]"
                                   value="1"
                                   {{ old("items.{$loop->index}.is_estimated_price", $item->is_estimated_price) ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </td>
                        <td class="px-6 py-4">
                            <input type="text" 
                                   name="items[{{ $loop->index }}][price_notes]"
                                   value="{{ old("items.{$loop->index}.price_notes", $item->price_notes) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                   placeholder="Catatan harga estimasi...">
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="flex justify-end space-x-4 mt-4">
                <button type="submit" 
                        name="action" 
                        value="update" 
                        class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                    Simpan Perubahan
                </button>
                
                <button type="submit" 
                        name="action" 
                        value="confirm" 
                        class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded"
                        onclick="return confirm('Yakin ingin mengkonfirmasi semua harga? Harga tidak dapat diubah lagi setelah dikonfirmasi.')">
                    Konfirmasi Semua Harga
                </button>
            </div>
        </form>
    </div>
</div>
@endsection