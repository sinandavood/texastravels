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
              <h6 class="fw-semibold mb-0">Edit Banner</h6>
              <ul class="d-flex align-items-center gap-2">
                <li class="fw-medium">
                  <a href="{{ url('admin-access/dashboard') }}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                  </a>
                </li>
                <li>-</li>
                <li class="fw-medium">Edit Banner</li>
              </ul>
            </div>

            <div class="card h-100 p-0 radius-12">
                <div class="card-body p-24">
                    <div class="row justify-content-center">
                        <div class="col-xxl-12 col-xl-12 col-lg-12">
                            
                            @if(session('success_msg'))
                                <div class="alert alert-success bg-success-100 text-success-600 border-success-100 px-24 py-11 fw-semibold text-lg radius-8 d-flex align-items-center justify-content-between mb-3" role="alert">
                                    <div class="d-flex align-items-center gap-2">
                                        <iconify-icon icon="akar-icons:double-check" class="icon text-xl"></iconify-icon>
                                        {{ session('success_msg') }}
                                    </div>
                                    <button class="remove-button text-success-600 text-xxl close" data-dismiss="alert" aria-label="close" onclick="this.parentElement.remove();">
                                        <iconify-icon icon="iconamoon:sign-times-light" class="icon"></iconify-icon>
                                    </button>
                                </div>
                            @endif

                            @if($errors->any())
                                <div class="alert alert-danger bg-danger-100 text-danger-600 border-danger-100 px-24 py-11 fw-semibold text-lg radius-8 d-flex align-items-center justify-content-between mb-3" role="alert">
                                    <div class="d-flex align-items-center gap-2">
                                        <iconify-icon icon="mdi:alert-circle-outline" class="icon text-xl"></iconify-icon>
                                        <ul class="mb-0">
                                            @foreach($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    <button class="remove-button text-danger-600 text-xxl close" aria-label="close" onclick="this.parentElement.remove();">
                                        <iconify-icon icon="iconamoon:sign-times-light" class="icon"></iconify-icon>
                                    </button>
                                </div>
                            @endif

                            <div class="card border">
                                <div class="card-body">
                                    <form action="{{ route('admin.updateBanner', $banner->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        
                                        <div class="row mb-20">
                                            <div class="col-md-12">
                                                <label for="title" class="form-label fw-semibold text-primary-light text-sm mb-8">Banner Title</label>
                                                <input type="text" class="form-control radius-8" id="title" name="title" value="{{ old('title', $banner->title) }}" placeholder="Enter Banner Title">
                                            </div>
                                        </div>

                                        <div class="row mb-20">
                                            <div class="col-md-6">
                                                <label for="subtitle" class="form-label fw-semibold text-primary-light text-sm mb-8">Subtitle</label>
                                                <input type="text" class="form-control radius-8" id="subtitle" name="subtitle" value="{{ old('subtitle', $banner->subtitle) }}" placeholder="Subtitle text">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="button_text" class="form-label fw-semibold text-primary-light text-sm mb-8">Button Text</label>
                                                <input type="text" class="form-control radius-8" id="button_text" name="button_text" value="{{ old('button_text', $banner->button_text) }}" placeholder="e.g. Learn More">
                                            </div>
                                        </div>

                                        <div class="row mb-20">
                                            <div class="col-md-12">
                                                <label for="button_link" class="form-label fw-semibold text-primary-light text-sm mb-8">Button Link</label>
                                                <input type="text" class="form-control radius-8" id="button_link" name="button_link" value="{{ old('button_link', $banner->button_link) }}" placeholder="https://example.com">
                                            </div>
                                        </div>

                                        <div class="row mb-20">
                                            <label for="upload-file" class="form-label fw-semibold text-primary-light text-sm mb-8">Banner Image</label>
                                            <div class="col-md-4">
                                                <div class="card-body p-24">
                                                    <div class="upload-image-wrapper d-flex align-items-center gap-3">
                                                        <div class="uploaded-img position-relative h-120-px w-120-px border input-form-light radius-8 overflow-hidden border-dashed bg-neutral-50">
                                                            @if($banner->image)
                                                                <img id="uploaded-img__preview" class="w-100 h-100 object-fit-cover" src="{{ asset('storage/'.$banner->image) }}" alt="Current Banner">
                                                            @else
                                                                <img id="uploaded-img__preview" class="w-100 h-100 object-fit-cover d-none" src="" alt="Banner">
                                                            @endif
                                                        </div>

                                                        <label class="upload-file h-120-px w-120-px border input-form-light radius-8 overflow-hidden border-dashed bg-neutral-50 bg-hover-neutral-200 d-flex align-items-center flex-column justify-content-center gap-1" for="upload-file">
                                                            <iconify-icon icon="solar:camera-outline" class="text-xl text-secondary-light"></iconify-icon>
                                                            <span class="fw-semibold text-secondary-light">Change Image</span>
                                                            <input id="upload-file" name="banner_img" type="file" hidden accept=".png, .jpg, .jpeg, .webp">
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <button type="submit" class="btn btn-primary border border-primary-600 text-md px-56 py-12 radius-8">Save Changes</button>
                                        <a href="{{ route('admin.banners') }}" class="btn btn-secondary border text-md px-56 py-12 radius-8">Cancel</a>
                                    </form>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        @include('admin.footer')

    </main>

    @include('admin.scriptcall')

    <script>
        const fileInput = document.getElementById("upload-file");
        const imagePreview = document.getElementById("uploaded-img__preview");

        fileInput.addEventListener("change", (e) => {
            if (e.target.files.length) {
                const src = URL.createObjectURL(e.target.files[0]);
                imagePreview.src = src;
                imagePreview.classList.remove('d-none');
            }
        });
    </script>

</body>
</html>
