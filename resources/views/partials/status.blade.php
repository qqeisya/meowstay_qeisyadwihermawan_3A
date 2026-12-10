{{-- Badge status reservasi. Pemakaian: @include('partials.status', ['status' => $item->status]) --}}
<span class="badge-status {{ $status }}">{{ ucfirst($status) }}</span>
