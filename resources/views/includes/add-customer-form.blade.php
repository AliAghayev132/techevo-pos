<div class="col-md-6">
    <div class="card">
        <div class="card-body">
            <div class="offcanvas offcanvas-end ticket-offcanvas" data-bs-backdrop="static" tabindex="-1" id="staticCustomer"
                 aria-labelledby="staticCustomerLabel">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title" id="staticCustomerLabel">
                        Müştəri əlavə edin
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close" id="customerCreateClose"></button>
                </div>
                <div class="offcanvas-body">
                    <form action="{{ route('customers.store') }}" method="POST" id="customerForm">
                        @csrf
                        <div class="col-md-12">
                            <div class="row gx-3">
                                <div class="row">
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Ad</label>
                                        <input type="text" class="form-control" id="name" name="name" placeholder="Ad" autocomplete="off">
                                        <small id="name-error" class="text-danger"></small>
                                    </div>

                                    <div class="mb-3">
                                        <label for="last_name" class="form-label">Soyad</label>
                                        <input type="text" class="form-control" id="last_name" name="last_name" placeholder="Soyad" autocomplete="off">
                                        <small id="last_name-error" class="text-danger"></small>
                                    </div>

                                    <div class="mb-3">
                                        <label for="phone" class="form-label">Telefon</label>
                                        <input type="tel" id="phone" name="phone" maxlength="12" placeholder="55-555-55-55"
                                               class="form-control" autocomplete="off">
                                        <small id="phone-error" class="text-danger"></small>
                                    </div>
                                    <div class="mb-3">
                                        <label for="birthday" class="form-label">Doğum günü</label>
                                        <div class="input-group">
                                            <input type="date" class="form-control datepicker-opens-left" id="birthday" name="birthday" autocomplete="off">
                                        </div>
                                        <small id="date-error" class="text-danger"></small>
                                    </div>
                                    <div class="mb-3">
                                        <label for="customer_origin_id"
                                               class="form-label">Mənbə</label>
                                        <select name="customer_origin_id" id="customer_origin_id"
                                                class="form-control">
                                            <option value="">Birini seçin</option>
                                        </select>
                                        <small id="customer_origin_id-error" class="text-danger"></small>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="mb-3">
                                        <button type="button" class="btn btn-primary float-end" id="saveCustomerButton">
                                            Yadda saxla
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('phone').addEventListener('input', function (e) {
        var x = e.target.value.replace(/\D/g, '').match(/(\d{0,2})(\d{0,3})(\d{0,2})(\d{0,2})/);
        e.target.value = !x[2] ? x[1] : x[1] + '-' + x[2] + (x[3] ? '-' + x[3] : '') + (x[4] ? '-' + x[4] : '');
    });
</script>


