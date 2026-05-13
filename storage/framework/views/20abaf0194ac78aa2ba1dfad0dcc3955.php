<?php $__env->startSection('content'); ?>

<div class="card-soft d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Payments</h4>

    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('payments.create')): ?>
        <button id="btnNewPayment" class="btn btn-primary">
            + New Payment
        </button>
    <?php endif; ?>
</div>

<table id="paymentsTable" class="table table-striped table-bordered table-hover" style="width:100%">
    <thead>
        <tr>
            <th>ID</th>
            <th>Reference</th>
            <th>Payer</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Method</th>
            <th>Paid at</th>
            <th>Created by</th>
            <th>Actions</th>
        </tr>
    </thead>
</table>


<div class="modal fade" id="paymentModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <form id="paymentForm">

                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Payment</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div id="formErrors" class="alert alert-danger d-none"></div>

                    <input type="hidden" name="id" id="payment_id">

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Reference</label>
                            <input class="form-control" name="reference" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Payer name</label>
                            <input class="form-control" name="payer_name" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Amount</label>
                            <input type="number" step="0.01" class="form-control" name="amount" required>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Currency</label>
                            <input class="form-control" name="currency" value="USD" maxlength="3" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($s); ?>"><?php echo e(ucfirst($s)); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Method</label>
                            <input class="form-control" name="method">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Paid at</label>
                            <input type="datetime-local" class="form-control" name="paid_at">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Notes</label>
                            <textarea class="form-control" name="notes" rows="2"></textarea>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>

            </form>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
$(function () {

    const dataUrl  = <?php echo json_encode(route('payments.data'), 15, 512) ?>;
    const storeUrl = <?php echo json_encode(route('payments.store'), 15, 512) ?>;
    const baseUrl  = <?php echo json_encode(url('payments'), 15, 512) ?> + '/';

    const modal = new bootstrap.Modal('#paymentModal');
    const $form = $('#paymentForm');
    const $errors = $('#formErrors');

    const table = $('#paymentsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: dataUrl,
        order: [[0,'desc']],
        columns: [
            {data:'id'},
            {data:'reference'},
            {data:'payer_name'},
            {data:'amount'},
            {data:'status'},
            {data:'method'},
            {data:'paid_at'},
            {data:'creator_name', orderable:false, searchable:false},
            {data:'actions', orderable:false, searchable:false}
        ]
    });

    function resetForm(){
        $form[0].reset();
        $('#payment_id').val('');
        $errors.addClass('d-none').empty();
    }

    function showErrors(xhr){
        let msg = 'Request failed';

        if(xhr.status === 422 && xhr.responseJSON?.errors){
            msg = '<ul>' +
                Object.values(xhr.responseJSON.errors)
                .flat()
                .map(e => `<li>${e}</li>`)
                .join('') +
            '</ul>';
        }

        $errors.html(msg).removeClass('d-none');
    }

    $('#btnNewPayment').click(function(){
        resetForm();
        modal.show();
    });

    $(document).on('click','.js-edit-payment',function(){
        const id = $(this).data('id');

        $.get(baseUrl + id).done(function(p){
            resetForm();

            $('#payment_id').val(p.id);
            $('[name=reference]').val(p.reference);
            $('[name=payer_name]').val(p.payer_name);
            $('[name=amount]').val(p.amount);
            $('[name=currency]').val(p.currency);
            $('[name=status]').val(p.status);
            $('[name=method]').val(p.method);
            $('[name=paid_at]').val(p.paid_at ? p.paid_at.substring(0,16) : '');
            $('[name=notes]').val(p.notes);

            modal.show();
        });
    });

    $form.submit(function(e){
        e.preventDefault();

        const id = $('#payment_id').val();
        const url = id ? baseUrl + id : storeUrl;

        let data = $form.serializeArray();
        if(id) data.push({name:'_method',value:'PUT'});

        $.ajax({
            url,
            method:'POST',
            data,
            success:function(){
                modal.hide();
                table.ajax.reload(null,false);
            },
            error:showErrors
        });
    });

    $(document).on('click','.js-delete-payment',function(){
        if(!confirm('Delete this payment?')) return;

        $.ajax({
            url: baseUrl + $(this).data('id'),
            method:'POST',
            data:{_method:'DELETE'},
            success:function(){
                table.ajax.reload(null,false);
            }
        });
    });

});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\payment-monitor\resources\views/payments/index.blade.php ENDPATH**/ ?>