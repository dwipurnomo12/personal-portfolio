@extends('admin.layouts.main')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row align-items-center">
                            <div class="col-6">
                                <h5 class="mb-0"><b>Social Links</b></h5>
                                <small class="text-muted">Shown as icons on the portfolio and used for SEO.</small>
                            </div>
                            <div class="col-6">
                                <a href="javascript:void(0)" class="btn btn-primary float-end" id="btn_add_link">Add
                                    Link</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="table_id" class="table table-striped table-hover align-middle" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>Platform</th>
                                        <th>URL</th>
                                        <th>Order</th>
                                        <th>Status</th>
                                        <th>Opsi</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add / Edit modal -->
    <div class="modal fade" tabindex="-1" role="dialog" id="modal_link" data-bs-backdrop="static">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal_link_title">Add Link</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="form_link">
                    <input type="hidden" id="link_id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="platform" class="form-label">Platform <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text" style="width: 46px; justify-content: center;">
                                    <i id="platform_icon" class="fa-brands fa-github"></i>
                                </span>
                                <select class="form-select" id="platform" name="platform">
                                    @foreach ($platforms as $key => $platform)
                                        <option value="{{ $key }}" data-icon="{{ $platform['icon'] }}"
                                            data-placeholder="{{ $platform['placeholder'] }}">{{ $platform['label'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="text-danger d-none js-error" id="platform_error"></div>
                        </div>
                        <div class="mb-3">
                            <label for="url" class="form-label"><span id="url_label">URL</span> <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="url" name="url">
                            <div class="text-danger d-none js-error" id="url_error"></div>
                        </div>
                        <div class="mb-3">
                            <label for="label" class="form-label">Custom Label <small
                                    class="text-muted">(optional)</small></label>
                            <input type="text" class="form-control" id="label" name="label"
                                placeholder="Defaults to the platform name">
                            <div class="text-danger d-none js-error" id="label_error"></div>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label for="sort_order" class="form-label">Order</label>
                                <input type="number" min="0" class="form-control" id="sort_order" name="sort_order"
                                    value="0">
                                <div class="text-danger d-none js-error" id="sort_order_error"></div>
                            </div>
                            <div class="col-6 mb-3 d-flex align-items-end">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" type="checkbox" id="is_active" checked>
                                    <label class="form-check-label" for="is_active">Active</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" id="btn_save">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            const table = $('#table_id').DataTable({
                order: [
                    [2, 'asc']
                ]
            });
            const token = $("meta[name='csrf-token']").attr('content');
            const esc = (v) => $('<div>').text(v ?? '').html();

            function loadDataTable() {
                $.getJSON('/admin/social-links/get-data', function(response) {
                    table.clear();
                    $.each(response.data, function(_, v) {
                        table.row.add($(`
                            <tr>
                                <td><i class="${esc(v.icon)} me-2" style="width:18px"></i>${esc(v.name)}</td>
                                <td><a href="${esc(v.href)}" target="_blank" rel="noopener">${esc(v.url)}</a></td>
                                <td>${esc(v.sort_order)}</td>
                                <td>${v.is_active
                                    ? '<span class="badge bg-success">Active</span>'
                                    : '<span class="badge bg-secondary">Hidden</span>'}</td>
                                <td>
                                    <a href="javascript:void(0)" data-id="${v.id}" class="btn btn-icon btn-warning btn-lg mb-2 js-edit"><i class="ti ti-edit"></i></a>
                                    <a href="javascript:void(0)" data-id="${v.id}" class="btn btn-icon btn-danger btn-lg mb-2 js-delete"><i class="ti ti-trash"></i></a>
                                </td>
                            </tr>`));
                    });
                    table.draw(false);
                });
            }

            function syncPlatform() {
                const $opt = $('#platform option:selected');
                $('#platform_icon').attr('class', $opt.data('icon'));
                $('#url').attr('placeholder', $opt.data('placeholder'));
                $('#url_label').text($('#platform').val() === 'email' ? 'Email Address' : 'URL');
            }

            function resetForm() {
                $('#form_link')[0].reset();
                $('#link_id').val('');
                $('#is_active').prop('checked', true);
                $('.js-error').addClass('d-none').html('');
                syncPlatform();
            }

            $('#platform').on('change', syncPlatform);

            $('#btn_add_link').on('click', function() {
                resetForm();
                $('#modal_link_title').text('Add Link');
                $('#modal_link').modal('show');
            });

            $('body').on('click', '.js-edit', function() {
                resetForm();
                $.getJSON(`/admin/social-links/${$(this).data('id')}/edit`, function(response) {
                    const d = response.data;
                    $('#link_id').val(d.id);
                    $('#platform').val(d.platform);
                    $('#url').val(d.url);
                    $('#label').val(d.label);
                    $('#sort_order').val(d.sort_order);
                    $('#is_active').prop('checked', !!d.is_active);
                    syncPlatform();
                    $('#modal_link_title').text('Edit Link');
                    $('#modal_link').modal('show');
                });
            });

            $('#form_link').on('submit', function(e) {
                e.preventDefault();
                const id = $('#link_id').val();
                const data = {
                    _token: token,
                    platform: $('#platform').val(),
                    url: $('#url').val(),
                    label: $('#label').val(),
                    sort_order: $('#sort_order').val() || 0,
                    is_active: $('#is_active').is(':checked') ? 1 : 0,
                };
                if (id) data._method = 'PUT';

                $('.js-error').addClass('d-none').html('');
                $.ajax({
                    url: id ? `/admin/social-links/${id}` : '/admin/social-links',
                    type: 'POST',
                    data: data,
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: response.message,
                            showConfirmButton: true,
                            timer: 3000
                        });
                        $('#modal_link').modal('hide');
                        loadDataTable();
                    },
                    error: function(error) {
                        $.each(error.responseJSON || {}, function(field, messages) {
                            $(`#${field}_error`).removeClass('d-none').html(esc(messages[0]));
                        });
                    }
                });
            });

            $('body').on('click', '.js-delete', function() {
                const id = $(this).data('id');
                Swal.fire({
                    title: 'Are you sure?',
                    text: 'Delete this data',
                    icon: 'warning',
                    showCancelButton: true,
                    cancelButtonText: 'Cancel',
                    confirmButtonText: 'YES, DELETE!'
                }).then((result) => {
                    if (!result.isConfirmed) return;
                    $.ajax({
                        url: `/admin/social-links/${id}`,
                        type: 'DELETE',
                        data: {
                            _token: token
                        },
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                title: response.message,
                                showConfirmButton: true,
                                timer: 3000
                            });
                            loadDataTable();
                        }
                    });
                });
            });

            loadDataTable();
        });
    </script>
@endsection
