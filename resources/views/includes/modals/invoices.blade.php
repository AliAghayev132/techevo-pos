<!-- Modal -->
<div class="modal fade" id="showInvoices" tabindex="-1" data-bs-backdrop="static"
     aria-labelledby="showInvoicesTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="showInvoicesTitle">
                    Fakturalar
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="closeInvoiceModalBtn"></button>
            </div>
            <div class="modal-body">
                <select name="invoice_id" id="invoice_id">
                    <option value="">Faktura seçin</option>
                    @foreach($invoices as $invoice)
                        <option value="{{ $invoice->id }}">{{ $invoice->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Ləğv et
                </button>
                <button type="button" class="btn btn-primary" id="invoiceSaver">
                    Yadda saxla
                </button>
            </div>
        </div>
    </div>
</div>
