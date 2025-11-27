<!-- meta tags and other links -->
<!DOCTYPE html>
<html lang="en" data-theme="light">
    
    @include('admin.head')
    
    <body>
    
        @include('admin.navigator')

        <main class="dashboard-main">
            
            @include('admin.header')
            
            <div class="dashboard-main-body">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
                    <h6 class="fw-semibold mb-0">Manage Banners</h6>
                    <ul class="d-flex align-items-center gap-2">
                        <li class="fw-medium">
                            <a href="{{url('admin-access/dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
                                <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                                Dashboard
                            </a>
                        </li>
                        <li>-</li>
                        <li class="fw-medium">Banners</li>
                    </ul>
                </div>

                <div class="card p-24 radius-12">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Homepage Banners</h5>
                        <a href="{{ route('admin.addBanner') }}" class="btn btn-primary">Add New Banner</a>
                    </div>

                    @if(session('success_msg'))
                        <div class="alert alert-success">{{ session('success_msg') }}</div>
                    @endif

                    @if($banners->count() > 0)
                        <ul id="banner-list" class="list-unstyled mt-3">
                            @foreach($banners as $b)
                                <li class="d-flex align-items-center justify-content-between border p-3 mb-2 radius-8" data-id="{{ $b->id }}">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ asset('storage/'.$b->image) }}" alt="{{ $b->title }}" style="width:120px; height:auto; border-radius:6px;">
                                        <div>
                                            <strong>{{ $b->title ?? 'Untitled' }}</strong><br>
                                            <small>{{ $b->subtitle ?? '' }}</small>
                                            <div class="text-muted small mt-1">Status: <span class="{{ $b->status == 'Active' ? 'text-success' : 'text-danger' }}">{{ $b->status }}</span></div>
                                        </div>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin.editBanner', $b->id) }}" class="btn btn-sm btn-outline-info">Edit</a>
                                        <a href="{{ route('admin.deleteBanner', $b->id) }}" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this banner?')">Delete</a>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                        <button id="save-order" class="btn btn-success mt-3">Save Order</button>
                    @else
                        <div class="alert alert-info mt-3">No banners found.</div>
                    @endif
                </div>
            </div>

            @include('admin.footer')

        </main>

        @include('admin.scriptcall')

        <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
        <script>
            const el = document.getElementById('banner-list');
            if (el) {
                const sortable = Sortable.create(el, { animation: 150 });
                document.getElementById('save-order').addEventListener('click', () => {
                    const positions = Array.from(el.children).map((li, i) => ({
                        id: li.getAttribute('data-id'),
                        pos: i
                    }));
                    fetch('{{ route("admin.reorderBanners") }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ positions })
                    })
                    .then(res => res.json())
                    .then(r => {
                        if (r.status === 'ok') alert('Order saved successfully');
                    });
                });
            }
        </script>
    </body>
</html>
