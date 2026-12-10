<!doctype html>
<html lang="en">

    <head>
        <?php include('../partials/htmlstyle.php'); ?>
    </head>

    <body class="font-size-12" data-topbar="dark">

        <div id="layout-wrapper">

            <?php include('../partials/navigation.php'); ?>

            <?php include('../partials/sidebar.php'); ?>
            
            <div class="main-content">
                <div class="page-content">
                    <div class="container-fluid">

                        <div class="row">

                            <div class="col-md-12">
                                <div class="card">

                                    <div class="pb-2 card-header justify-content-between d-flex align-items-center">
                                        <h4 class="card-title">Acquisition Information</h4>
                                        <div class="gap-1 d-flex align-items-center justify-content-sm-end">
                                            <a class="font-size-12 btn btn-primary" data-bs-toggle="modal" data-bs-target="#popup-form-create" onclick="fn_load_record_edit('create')">
                                                <i class="me-1 mdi mdi-plus"></i>New Acquisition
                                            </a>
                                            <a class="font-size-12 btn btn-primary" data-bs-toggle="modal" data-bs-target="#popup-form-create-new-request">
                                                <i class="me-1 mdi mdi-plus"></i>New Loan Request
                                            </a>
                                            <a class="font-size-12 btn btn-secondary" data-bs-toggle="offcanvas" data-bs-target="#popup-form-filters" aria-controls="popup-form-filters">
                                                <i class="me-1 mdi mdi-filter"></i>Filters
                                            </a>
                                        </div>
                                    </div>

                                    <div class="card-body">

                                        <div class="text-primary text-center">
                                            <div class="mt-4 mb-1">
                                                <i class="me-2 font-size-20 far fa-file"></i>
                                                <strong class="font-size-16">No records yet</strong>
                                            </div>
                                            <p>Create record to see it here.</p>
                                        </div>

                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th class="font-size-11 py-1 text-muted">Acquisition Name</th>
                                                    <th class="font-size-11 py-1 text-muted text-center">Birth Date</th>
                                                    <th class="font-size-11 py-1 text-muted">Current Address</th>
                                                    <th class="font-size-11 py-1 text-muted">Occupation</th>
                                                    <th class="font-size-11 py-1 text-muted text-center">Monthly Income</th>
                                                    <th class="font-size-11 py-1 text-muted">Legal Document</th>
                                                    <th class="font-size-11 py-1 text-muted text-center">Phone Number</th>
                                                    <th class="font-size-11 py-1 text-muted text-center">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php for ($i=1; $i < 6; $i++) { ?>
                                                    <tr>
                                                        <td class="font-size-11 pt-1 pb-0">Chhem Raksmey ឆែម រស្មី</td>
                                                        <td class="font-size-11 pt-1 pb-0 text-center">2000-01-01</td>
                                                        <td class="font-size-11 pt-1 pb-0">Phnom Penh</td>
                                                        <td class="font-size-11 pt-1 pb-0">Software Developer</td>
                                                        <td class="font-size-11 pt-1 pb-0 text-center">560.00</td>
                                                        <td class="font-size-11 pt-1 pb-0">National ID Card - 010234567</td>
                                                        <td class="font-size-11 pt-1 pb-0 text-center">010234567</td>
                                                        <td class="font-size-11 pt-1 pb-0 text-center">
                                                            <div class="btn-group">
                                                                <a class="font-size-16" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                    <i class="bx bx-dots-horizontal"></i>
                                                                </a>
                                                                <div class="dropdown-menu" style="">
                                                                    <a class="font-size-11 dropdown-item" onclick="fn_load_record_detail('view', '123456789')" href="javascript: void(0);" data-bs-toggle="modal" data-bs-target="#popup-form-create">View Detail</a>
                                                                    <a class="font-size-11 dropdown-item" onclick="fn_load_record_edit('edit', '123456789')" href="javascript: void(0);" data-bs-toggle="modal" data-bs-target="#popup-form-create">Edit Detail</a>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>

                                        <div class="justify-content-between d-flex align-items-center">
                                            <span class="text-muted">Showing 1 to 6 of 6 Records</span>
                                            <nav aria-label="Page navigation example">
                                                <ul class="pagination justify-content-end">
                                                    <li class="page-item disabled">
                                                        <a class="page-link" href="#" tabindex="-1">
                                                            <i class="fas fa-angle-double-left"></i>
                                                        </a>
                                                    </li>
                                                    <li class="page-item">
                                                        <a class="page-link" href="#" tabindex="-1">
                                                            <i class="fas fa-angle-left"></i>
                                                        </a>
                                                    </li>
                                                    <li class="page-item"><a class="page-link" href="#">1</a></li>
                                                    <li class="page-item active"><a class="page-link" href="#">2</a></li>
                                                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                                                    <li class="page-item">
                                                        <a class="page-link" href="#" tabindex="-1">
                                                            <i class="fas fa-angle-right"></i>
                                                        </a>
                                                    </li>
                                                    <li class="page-item disabled">
                                                        <a class="page-link" href="#" tabindex="-1">
                                                            <i class="fas fa-angle-double-right"></i>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </nav>
                                        </div>

                                    </div>

                                </div>
                            </div>

                        </div>

                        <div class="offcanvas offcanvas-end" tabindex="-1" id="popup-form-filters" aria-labelledby="popup-form-filtersLabel">

                            <div class="offcanvas-header pb-2">
                                <h5 class="offcanvas-title" id="popup-form-filtersLabel">Filter Records</h5>
                            </div>

                            <div class="offcanvas-body border-top">
                                <div class="row">
                                        
                                    <div class="mb-2 col-md-12">
                                        <label class="form-label font-size-11 mb-1 text-muted">Searching Information</label>
                                        <input type="text" class="form-control" />
                                    </div>
                                 
                                    <div class="mb-2 col-md-12">
                                        <label class="form-label font-size-11 mb-1 text-muted">Date of Birth</label>
                                        <input type="text" class="form-control" />
                                    </div>
                                 
                                    <div class="mb-2 col-md-12">
                                        <label class="form-label font-size-11 mb-1 text-muted">Legal Document Type</label>
                                        <input type="text" class="form-control" />
                                    </div>
                                 
                                    <div class="mb-2 col-md-12">
                                        <label class="form-label font-size-11 mb-1 text-muted">Currenct Address</label>
                                        <input type="text" class="form-control" />
                                    </div>
                                 
                                    <div class="mb-2 col-md-12">
                                        <label class="form-label font-size-11 mb-1 text-muted">Nationality</label>
                                        <input type="text" class="form-control" />
                                    </div>

                                </div>
                            </div>

                            <div class="p-3 border-top d-flex justify-content-center align-items-center gap-2">
                                <a class="font-size-12 btn btn-secondary w-50" data-bs-dismiss="offcanvas" aria-label="Close">
                                    <i class="me-2 mdi mdi-subdirectory-arrow-left"></i>Back
                                </a>
                                <a class="font-size-12 btn btn-primary w-50" data-bs-dismiss="offcanvas" aria-label="Close">
                                    <i class="me-2 mdi mdi-check-bold"></i>Submit
                                </a>
                            </div>

                        </div>

                        <div class="modal fade" id="popup-form-create" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-scrollable modal-xl" role="document">
                                <div class="modal-content">

                                    <div class="modal-header pb-2">
                                        <h5 class="modal-title">Record Detail</h5>
                                        <input type="hidden" id="field_recid" />
                                        <input type="hidden" id="client_action" />
                                    </div>
                                    
                                    <div id="popup-form-record" class="modal-body">
                                        <div class="row">
                                            <div class="mb-2 col-md-3">
                                                <label class="form-label font-size-11 mb-1">Family Name</label>
                                                <input type="text" class="form-control" id="field_family_name" />
                                            </div>
                                            <div class="mb-2 col-md-3">
                                                <label class="form-label font-size-11 mb-1">Giving Name</label>
                                                <input type="text" class="form-control" id="field_giving_name" />
                                            </div>
                                            <div class="mb-2 col-md-3">
                                                <label class="form-label font-size-11 mb-1">Family Name KH</label>
                                                <input type="text" class="form-control" id="field_family_name_kh" />
                                            </div>
                                            <div class="mb-2 col-md-3">
                                                <label class="form-label font-size-11 mb-1">Giving Name KH</label>
                                                <input type="text" class="form-control" id="field_giving_name_kh" />
                                            </div>
                                            <div class="mb-2 col-md-3">
                                                <label class="form-label font-size-11 mb-1">Short Name</label>
                                                <input type="text" class="form-control" id="field_short_name" />
                                            </div>
                                            <div class="mb-2 col-md-3">
                                                <label class="form-label font-size-11 mb-1">Gender</label>
                                                <input type="text" class="form-control" id="field_gender" />
                                            </div>
                                            <div class="mb-2 col-md-3">
                                                <label class="form-label font-size-11 mb-1">Marital Status</label>
                                                <input type="text" class="form-control" id="field_marital_status" />
                                            </div>
                                            <div class="mb-2 col-md-3">
                                                <label class="form-label font-size-11 mb-1">Birth Date</label>
                                                <input type="text" class="form-control" id="field_birth_date" />
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="mb-2 col-md-3">
                                                <label class="form-label font-size-11 mb-1">Birth Country</label>
                                                <input type="text" class="form-control" id="field_birth_country" />
                                            </div>
                                            <div class="mb-2 col-md-3">
                                                <label class="form-label font-size-11 mb-1">Birth Province</label>
                                                <input type="text" class="form-control" id="field_birth_province" />
                                            </div>
                                            <div class="mb-2 col-md-3">
                                                <label class="form-label font-size-11 mb-1">Birth District</label>
                                                <input type="text" class="form-control" id="field_birth_district" />
                                            </div>
                                            <div class="mb-2 col-md-3">
                                                <label class="form-label font-size-11 mb-1">Birth Commune</label>
                                                <input type="text" class="form-control" id="field_birth_commune" />
                                            </div>
                                            <div class="mb-2 col-md-3">
                                                <label class="form-label font-size-11 mb-1">Birth Village</label>
                                                <input type="text" class="form-control" id="field_birth_village" />
                                            </div>
                                            <div class="mb-2 col-md-9">
                                                <label class="form-label font-size-11 mb-1">Birth Address</label>
                                                <input type="text" class="form-control" id="field_birth_address" />
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="mb-2 col-md-3">
                                                <label class="form-label font-size-11 mb-1">Current Country</label>
                                                <input type="text" class="form-control" id="field_current_country" />
                                            </div>
                                            <div class="mb-2 col-md-3">
                                                <label class="form-label font-size-11 mb-1">Current Province</label>
                                                <input type="text" class="form-control" id="field_current_province" />
                                            </div>
                                            <div class="mb-2 col-md-3">
                                                <label class="form-label font-size-11 mb-1">Current District</label>
                                                <input type="text" class="form-control" id="field_current_district" />
                                            </div>
                                            <div class="mb-2 col-md-3">
                                                <label class="form-label font-size-11 mb-1">Current Commune</label>
                                                <input type="text" class="form-control" id="field_current_commune" />
                                            </div>
                                            <div class="mb-2 col-md-3">
                                                <label class="form-label font-size-11 mb-1">Current Village</label>
                                                <input type="text" class="form-control" id="field_current_village" />
                                            </div>
                                            <div class="mb-2 col-md-7">
                                                <label class="form-label font-size-11 mb-1">Current Address</label>
                                                <input type="text" class="form-control" id="field_current_address" />
                                            </div>
                                            <div class="mb-2 col-md-2">
                                                <label class="form-label font-size-11 mb-1">Postal Code</label>
                                                <input type="text" class="form-control" id="field_current_postal_code" />
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="mb-2 col-md-3">
                                                <label class="form-label font-size-11 mb-1">Legal Document Type</label>
                                                <input type="text" class="form-control" id="field_legal_doc_type" />
                                            </div>
                                            <div class="mb-2 col-md-3">
                                                <label class="form-label font-size-11 mb-1">Legal Document No</label>
                                                <input type="text" class="form-control" id="field_legal_doc_no" />
                                            </div>
                                            <div class="mb-2 col-md-2">
                                                <label class="form-label font-size-11 mb-1">Legal Date Expire</label>
                                                <input type="text" class="form-control" id="field_legal_doc_date_expire" />
                                            </div>
                                            <div class="mb-2 col-md-4">
                                                <label class="form-label font-size-11 mb-1">Legal Issue By</label>
                                                <input type="text" class="form-control" id="field_legal_doc_issue_by" />
                                            </div>
                                            <div class="mb-2 col-md-6">
                                                <label class="form-label font-size-11 mb-1">Cccuptation</label>
                                                <input type="text" class="form-control" id="field_occuptation" />
                                            </div>
                                            <div class="mb-2 col-md-3">
                                                <label class="form-label font-size-11 mb-1">Monthly Income</label>
                                                <input type="text" class="form-control" id="field_monthly_income" />
                                            </div>
                                            <div class="mb-2 col-md-3">
                                                <label class="form-label font-size-11 mb-1">Phone Number</label>
                                                <input type="text" class="form-control" id="field_phone_number" />
                                            </div>
                                        </div>
                                    </div>

                                    <div id="popup-form-loading" class="modal-body d-none">
                                        <div class="my-4 text-center">
                                            <div class="spinner-grow text-primary m-1" role="status"></div>
                                            <div class="spinner-grow text-primary m-1" role="status"></div>
                                            <div class="spinner-grow text-primary m-1" role="status"></div>
                                        </div>
                                    </div>
                                    
                                    <div id="popup-form-buttons" class="modal-footer py-2">
                                        <button type="button" data-bs-dismiss="modal" class="font-size-12 btn w-sm btn-secondary" id="btn-record-cancel">
                                            <i class="me-2 mdi mdi-subdirectory-arrow-left"></i>Back
                                        </button>
                                        <button type="button" class="font-size-12 btn w-sm btn-primary" id="btn-record-submit">
                                            <i class="me-2 mdi mdi-check-bold"></i>Submit
                                        </button>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="popup-form-create-new-request" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-scrollable modal-xl" role="document">
                                <div class="modal-content">

                                    <div class="modal-header pb-2">
                                        <h5 class="modal-title">New Loan Request</h5>
                                    </div>
                                    
                                    <div id="popup-form-record" class="modal-body">
                                        <div class="row">
                                            <div class="mb-2 col-md-3">
                                                <label class="form-label font-size-11 mb-1">Branch</label>
                                                <input type="text" class="form-control" id="id_branch" />
                                            </div>
                                            <div class="mb-2 col-md-5">
                                                <label class="form-label font-size-11 mb-1">Dealer / Partner</label>
                                                <input type="text" class="form-control" id="id_dealer" />
                                            </div>
                                            <div class="mb-2 col-md-4">
                                                <label class="form-label font-size-11 mb-1">Request Product</label>
                                                <input type="text" class="form-control" id="id_product" />
                                            </div>
                                            <div class="mb-2 col-md-9">
                                                <label class="form-label font-size-11 mb-1">Request Collateral Name</label>
                                                <input type="text" class="form-control" id="items_name" />
                                            </div>
                                            <div class="mb-2 col-md-3">
                                                <label class="form-label font-size-11 mb-1">Issue Date</label>
                                                <input type="text" class="form-control" id="items_issue_date" />
                                            </div>
                                            <div class="mb-2 col-md-3">
                                                <label class="form-label font-size-11 mb-1">Market Value</label>
                                                <input type="text" class="form-control" id="items_market_value" />
                                            </div>
                                            <div class="mb-2 col-md-3">
                                                <label class="form-label font-size-11 mb-1">Request Amount</label>
                                                <input type="text" class="form-control" id="" />
                                            </div>
                                            <div class="mb-2 col-md-2">
                                                <label class="form-label font-size-11 mb-1">Currency</label>
                                                <input type="text" class="form-control" id="" />
                                            </div>
                                            <div class="mb-2 col-md-2">
                                                <label class="form-label font-size-11 mb-1">Interest Rate</label>
                                                <input type="text" class="form-control" id="" />
                                            </div>
                                            <div class="mb-2 col-md-2">
                                                <label class="form-label font-size-11 mb-1">Tenor</label>
                                                <input type="text" class="form-control" id="" />
                                            </div>
                                        </div>
                                        <div class="row">
                                            
                                            <div class="mb-2 col-md-6">
                                                <label class="form-label font-size-11 mb-1">Primary Acquisition</label>
                                                <input type="text" class="form-control" id="" />
                                            </div>
                                            <div class="mb-2 col-md-12">
                                                <label class="form-label font-size-11 mb-1">CoBorrower Acquisition</label>
                                                <input type="text" class="form-control" id="" />
                                            </div>
                                            <div class="mb-2 col-md-12">
                                                <label class="form-label font-size-11 mb-1">Guarantee Acquisition</label>
                                                <input type="text" class="form-control" id="" />
                                            </div>
                                            
                                        </div>
                                    </div>

                                    <div id="popup-form-loading" class="modal-body d-none">
                                        <div class="my-4 text-center">
                                            <div class="spinner-grow text-primary m-1" role="status"></div>
                                            <div class="spinner-grow text-primary m-1" role="status"></div>
                                            <div class="spinner-grow text-primary m-1" role="status"></div>
                                        </div>
                                    </div>
                                    
                                    <div id="popup-form-buttons" class="modal-footer py-2">
                                        <button type="button" data-bs-dismiss="modal" class="font-size-12 btn w-sm btn-secondary" id="btn-record-cancel">
                                            <i class="me-2 mdi mdi-subdirectory-arrow-left"></i>Back
                                        </button>
                                        <button type="button" class="font-size-12 btn w-sm btn-primary" id="btn-record-submit">
                                            <i class="me-2 mdi mdi-check-bold"></i>Submit
                                        </button>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
        
        <div class="right-bar"></div>
        
        <div class="rightbar-overlay"></div>

        <?php include('../partials/htmlscript.php'); ?>

        <script>

            const records = {
                family_name: "asdfghjkl asdadsad",
                giving_name: "asdfghjkl asdadsad",
                family_name_kh: "asdfghjkl asdadsad",
                giving_name_kh: "asdfghjkl asdadsad",
                short_name: "asdfghjkl asdadsad",
                gender: "asdfghjkl asdadsad",
                marital_status: "asdfghjkl asdadsad",
                birth_date: "asdfghjkl asdadsad",
                birth_country: "asdfghjkl asdadsad",
                birth_province: "asdfghjkl asdadsad",
                birth_district: "asdfghjkl asdadsad",
                birth_commune: "asdfghjkl asdadsad",
                birth_village: "asdfghjkl asdadsad",
                birth_address: "asdfghjkl asdadsad",
                current_country: "asdfghjkl asdadsad",
                current_province: "asdfghjkl asdadsad",
                current_district: "asdfghjkl asdadsad",
                current_commune: "asdfghjkl asdadsad",
                current_village: "asdfghjkl asdadsad",
                current_address: "asdfghjkl asdadsad",
                current_postal_code: "asdfghjkl asdadsad",
                legal_doc_type: "asdfghjkl asdadsad",
                legal_doc_no: "asdfghjkl asdadsad",
                legal_doc_date_expire: "asdfghjkl asdadsad",
                legal_doc_issue_by: "asdfghjkl asdadsad",
                occuptation: "asdfghjkl asdadsad",
                monthly_income: "asdfghjkl asdadsad",
                phone_number: "asdfghjkl asdadsad",
            };

            function fn_tablelist_set () {}

            function fn_form_enable_disabled (fields) {
                document.querySelectorAll('#popup-form-record input, #popup-form-record select, #popup-form-record textarea')
                    .forEach(control => control.disabled = fields);

                document.getElementById('btn-record-submit').hidden = fields;
                
            }

            function fn_form_set_values (recid, client_action, form_records) {

                document.getElementById('field_recid').value = recid;
                document.getElementById('client_action').value = client_action;

                document.getElementById('field_family_name').value           = form_records.family_name ?? "";
                document.getElementById('field_giving_name').value           = form_records.giving_name ?? "";
                document.getElementById('field_family_name_kh').value        = form_records.family_name_kh ?? "";
                document.getElementById('field_giving_name_kh').value        = form_records.giving_name_kh ?? "";
                document.getElementById('field_short_name').value            = form_records.short_name ?? "";
                document.getElementById('field_gender').value                = form_records.gender ?? "";
                document.getElementById('field_marital_status').value        = form_records.marital_status ?? "";
                document.getElementById('field_birth_date').value            = form_records.birth_date ?? "";
                document.getElementById('field_birth_country').value         = form_records.birth_country ?? "";
                document.getElementById('field_birth_province').value        = form_records.birth_province ?? "";
                document.getElementById('field_birth_district').value        = form_records.birth_district ?? "";
                document.getElementById('field_birth_commune').value         = form_records.birth_commune ?? "";
                document.getElementById('field_birth_village').value         = form_records.birth_village ?? "";
                document.getElementById('field_birth_address').value         = form_records.birth_address ?? "";
                document.getElementById('field_current_country').value       = form_records.current_country ?? "";
                document.getElementById('field_current_province').value      = form_records.current_province ?? "";
                document.getElementById('field_current_district').value      = form_records.current_district ?? "";
                document.getElementById('field_current_commune').value       = form_records.current_commune ?? "";
                document.getElementById('field_current_village').value       = form_records.current_village ?? "";
                document.getElementById('field_current_address').value       = form_records.current_address ?? "";
                document.getElementById('field_current_postal_code').value   = form_records.current_postal_code ?? "";
                document.getElementById('field_legal_doc_type').value        = form_records.legal_doc_type ?? "";
                document.getElementById('field_legal_doc_no').value          = form_records.legal_doc_no ?? "";
                document.getElementById('field_legal_doc_date_expire').value = form_records.legal_doc_date_expire ?? "";
                document.getElementById('field_legal_doc_issue_by').value    = form_records.legal_doc_issue_by ?? "";
                document.getElementById('field_occuptation').value           = form_records.occuptation ?? "";
                document.getElementById('field_monthly_income').value        = form_records.monthly_income ?? "";
                document.getElementById('field_phone_number').value          = form_records.phone_number ?? "";

            }

            function fn_form_get_values () {}

            function fn_load_record_listing () {}

            function fn_load_record_edit (client_action, recid) {
                
                fn_show_loading(true);
                fn_form_enable_disabled(false);

                setTimeout(
                    () => {

                        if(client_action === "create") fn_form_set_values(recid, client_action, {});
                        else fn_form_set_values(recid, client_action, records);

                        fn_show_loading(false);
                    },
                    1000 * 2
                );
            }

            function fn_load_record_detail (client_action, recid) {
                
                fn_show_loading(true);
                fn_form_enable_disabled(true);

                setTimeout(
                    () => {
                        fn_form_set_values(recid, client_action, records);
                        fn_show_loading(false);
                    },
                    1000 * 2
                );
            }

            function fn_submit () {
                setTimeout(
                    () => {},
                    1000 * 2
                );
            }

            function fn_submit_create () {}

            function fn_submit_update () {}

            function fn_submit_add_new_load () {}

            function fn_show_message () {}

            function fn_modal_close (popup_id) {
                bootstrap.Modal.getOrCreateInstance(
                    document.getElementById(popup_id)
                ).hide();
            }

            function fn_show_loading (is_display) {
                document.getElementById('popup-form-record').classList.toggle('d-none', is_display);
                document.getElementById('popup-form-buttons').classList.toggle('d-none', is_display);
                document.getElementById('popup-form-loading').classList.toggle('d-none', !is_display);
            }

            document.getElementById('btn-record-submit').addEventListener('click', async function () {
                fn_show_loading(true);

                try {
                    await fn_submit();
                    await new Promise(resolve => setTimeout(resolve, 3000));
                } finally {
                    fn_modal_close('popup-form-create');
                }
            });

        </script>

    </body>

</html>