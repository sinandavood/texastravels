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
                    <h6 class="fw-semibold mb-0">Add Banner</h6>
                    <ul class="d-flex align-items-center gap-2">
                        <li class="fw-medium">
                            <a href="{{ url('admin-access/dashboard') }}" class="d-flex align-items-center gap-1 hover-text-primary">
                                <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                                Dashboard
                            </a>
                        </li>
                        <li>-</li>
                        <li class="fw-medium">Add Banner</li>
                    </ul>
                </div>

                <div class="card h-100 p-0 radius-12">
                    <div class="card-body p-24">
                        <div class="row justify-content-center">
                            <div class="col-xxl-10 col-xl-10 col-lg-10">

                                {{-- Success Message --}}
                                @if(session('success_msg'))
                                    <div class="alert alert-success alert-dismissable bg-success-100 text-success-600 border-success-100 px-24 py-11 mb-3 fw-semibold text-lg radius-8 d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center gap-2">
                                            <iconify-icon icon="akar-icons:double-check" class="icon text-xl"></iconify-icon>
                                            {{ session('success_msg') }}
                                        </div>
                                        <button class="remove-button text-success-600 text-xxl line-height-1 close" onclick='this.parentElement.classList.add("alert-hide");'>
                                            <iconify-icon icon="iconamoon:sign-times-light" class="icon"></iconify-icon>
                                        </button>
                                    </div>
                                @endif

                                {{-- Validation Errors --}}
                                @if ($errors->any())
                                    <div class="alert alert-danger bg-danger-100 text-danger-600 border-danger-100 px-24 py-11 mb-3 fw-semibold text-md radius-8">
                                        <ul class="mb-0 ps-3">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <form action="{{ route('admin.postBanner') }}" method="POST" enctype="multipart/form-data">
                                    @csrf

                                    <div class="row mb-20">
                                        <div class="col-md-6">
                                            <label for="title" class="form-label fw-semibold text-primary-light text-sm mb-8">Title</label>
                                            <input type="text" name="title" id="title" class="form-control radius-8" placeholder="Enter banner title">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="subtitle" class="form-label fw-semibold text-primary-light text-sm mb-8">Subtitle</label>
                                            <input type="text" name="subtitle" id="subtitle" class="form-control radius-8" placeholder="Enter subtitle">
                                        </div>
                                    </div>

                                    <div class="row mb-20">
                                        <div class="col-md-6">
                                            <label for="button_text" class="form-label fw-semibold text-primary-light text-sm mb-8">Button Text</label>
                                            <input type="text" name="button_text" id="button_text" class="form-control radius-8" placeholder="e.g. Learn More">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="button_link" class="form-label fw-semibold text-primary-light text-sm mb-8">Button Link</label>
                                            <input type="url" name="button_link" id="button_link" class="form-control radius-8" placeholder="https://example.com/page">
                                        </div>
                                    </div>

                                    <div class="row mb-20">
                                        <div class="col-md-6">
                                            <label for="starts_at" class="form-label fw-semibold text-primary-light text-sm mb-8">Start Date (optional)</label>
                                            <input type="date" name="starts_at" id="starts_at" class="form-control radius-8">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="ends_at" class="form-label fw-semibold text-primary-light text-sm mb-8">End Date (optional)</label>
                                            <input type="date" name="ends_at" id="ends_at" class="form-control radius-8">
                                        </div>
                                    </div>

                                    <div class="row mb-20">
                                        <div class="col-md-6">
                                            <label for="banner_img" class="form-label fw-semibold text-primary-light text-sm mb-8">Banner Image<span class="text-danger-600">*</span></label>
                                            
                                            <div class="upload-image-wrapper d-flex align-items-center gap-3">
                                                <div class="uploaded-img position-relative h-120-px w-120-px border input-form-light radius-8 overflow-hidden border-dashed bg-neutral-50 d-none">
                                                    <button type="button" class="uploaded-img__remove position-absolute top-0 end-0 z-1 text-2xxl line-height-1 me-8 mt-8 d-flex">
                                                        <iconify-icon icon="radix-icons:cross-2" class="text-xl text-danger-600"></iconify-icon>
                                                    </button>
                                                    <img id="uploaded-img__preview" class="w-100 h-100 object-fit-cover" src="" alt="Banner Preview">
                                                </div>

                                                <label class="upload-file h-120-px w-120-px border input-form-light radius-8 overflow-hidden border-dashed bg-neutral-50 bg-hover-neutral-200 d-flex align-items-center flex-column justify-content-center gap-1" for="upload-file">
                                                    <iconify-icon icon="solar:camera-outline" class="text-xl text-secondary-light"></iconify-icon>
                                                    <span class="fw-semibold text-secondary-light">Upload</span>
                                                    <input id="upload-file" name="banner_img" type="file" hidden accept=".png, .jpg, .jpeg, .webp" required>
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <button type="submit" class="btn btn-primary border border-primary-600 text-md px-56 py-12 radius-8">
                                        Save Banner
                                    </button>
                                    <a href="{{ route('admin.banners') }}" class="btn btn-outline-secondary text-md px-56 py-12 radius-8">
                                        Cancel
                                    </a>
                                </form>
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
            const uploadedImgContainer = document.querySelector(".uploaded-img");
            const removeButton = document.querySelector(".uploaded-img__remove");

            fileInput.addEventListener("change", (e) => {
                if (e.target.files.length) {
                    const src = URL.createObjectURL(e.target.files[0]);
                    imagePreview.src = src;
                    uploadedImgContainer.classList.remove('d-none');
                }
            });

            removeButton.addEventListener("click", () => {
                imagePreview.src = "";
                uploadedImgContainer.classList.add('d-none');
                fileInput.value = ""; 
            });
        </script>
    </body>
</html>
