<div class="bg-light rounded-4 py-5 px-4 px-md-5">
    <div class="text-center mb-5">
        <div class="feature bg-success text-white rounded-3 mb-3"><i class="bi bi-check-circle"></i></div>
        <h1 class="fw-bolder">Thank You!</h1>
        <p class="lead fw-normal text-success mb-0">{{ session('success') }}</p>
    </div>
    <div class="row gx-5 justify-content-center">
        <div class="col-lg-8 col-xl-6">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Submitted Information</h5>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Name:</dt>
                        <dd class="col-sm-8">{{ session('contact_data')['name'] }}</dd>

                        <dt class="col-sm-4">Email:</dt>
                        <dd class="col-sm-8">{{ session('contact_data')['email'] }}</dd>

                        <dt class="col-sm-4">Phone:</dt>
                        <dd class="col-sm-8">{{ session('contact_data')['phone'] }}</dd>

                        <dt class="col-sm-4">Message:</dt>
                        <dd class="col-sm-8">{{ session('contact_data')['message'] }}</dd>
                    </dl>
                </div>
            </div>
            <div class="d-grid gap-2">
                <a href="{{ route('index') }}" class="btn btn-primary btn-lg">Back to Home</a>
                <a href="{{ route('contact') }}" class="btn btn-outline-primary btn-lg">Send Another Message</a>
            </div>
        </div>
    </div>
</div>
