<div class="col-md-6">
    <div class="card">
        <div class="card-body">
            <!-- Static backdrop -->
            <button id="addTicketFormButtonShower" class="btn btn-primary d-none" type="button"
                    data-bs-toggle="offcanvas" data-bs-target="#staticBackdrop" aria-controls="staticBackdrop">
                Toggle static offcanvas
            </button>

            <div class="offcanvas offcanvas-end ticket-offcanvas" data-bs-backdrop="static" tabindex="-1" id="staticBackdrop"
                 aria-labelledby="staticBackdropLabel">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title" id="staticBackdropLabel">
                        Ticket əlavə edin
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                    <form action="{{ route('tickets.store') }}" method="POST" id="ticketForm">
                        <input type="hidden" name="ticket_id" id="ticket_id">
                        @csrf
                        <div class="input-group">
                            <input type="tel" id="phone" name="phone" class="form-control" placeholder="55-555-55-55" maxlength="12"
                                   autocomplete="off">
                            <button class="btn btn-primary" type="button" id="phoneSearch">
                                Axtar
                            </button>
                        </div>

                        <div class="col-md-12">
                            <div class="row gx-3">
                                <div class="row">
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Ad</label>
                                        <input type="text" class="form-control" id="name" name="name" placeholder="Ad" autocomplete="off">
                                    </div>

                                    <div class="mb-3">
                                        <label for="last_name" class="form-label">Soyad</label>
                                        <input type="text" class="form-control" id="last_name" name="last_name" placeholder="Soyad" autocomplete="off">
                                    </div>

                                    <div class="mb-3">
                                        <label for="birthday" class="form-label">Doğum günü</label>
                                        <div class="input-group">
                                            <input type="date" class="form-control datepicker-opens-left" id="birthday" name="birthday" autocomplete="off">
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="customer_origin_id"
                                               class="form-label">Mənbə</label>
                                        <select name="customer_origin_id" id="customer_origin_id"
                                                class="form-control">
                                            <option value="">Birini seçin</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="m-0">
                                        <label class="form-label" for="problem_id">Problemlər</label>
                                        <select class="form-select select2" name="problem_id[]" id="problem_id" multiple="multiple">
                                            <option></option>
                                            @foreach($problems as $problem)
                                                <option value="{{ $problem->id }}">{{ $problem->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="m-0">
                                        <label class="form-label" for="problem_id">Status</label>
                                        <select class="form-select" name="status_id" id="status_id">
                                            <option>Birini seçin</option>
                                            @foreach($statuses as $status)
                                                <option value="{{ $status->id }}">{{ $status->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="cost" class="form-label">Qiymət</label>
                                        <input type="number" class="form-control" id="cost" name="cost" placeholder="Qiymət" step=".01">
                                    </div>
                                    <div class="mb-3">
                                        <label for="maya" class="form-label">Maya</label>
                                        <input type="number" class="form-control" id="maya" name="maya" placeholder="Maya" step=".01">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label" for="description">Məlumat</label>
                                        <textarea class="form-control" rows="2" id="description" name="description"></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <button type="button" class="btn btn-primary float-end" id="saveTicket">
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


