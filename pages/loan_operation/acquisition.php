<!doctype html>
<html lang="en">

    <head>
        <?php include('../partials/htmlstyle.php'); ?>
    </head>

    <body class="font-size-12" data-sidebar="light" data-topbar="dark" data-layout-mode="light">

        <div id="layout-wrapper">

            <?php include('../partials/navigation.php'); ?>

            <?php include('../partials/sidebar.php'); ?>
            
            <div class="main-content">
                <div class="page-content">
                    <div class="container-fluid">

                        <div class="row">
                            <div class="col-md-12">

                                <div class="pb-3 justify-content-between d-flex align-items-center">
                                    <h4 class="card-title">Acquisition Information</h4>
                                    <div class="gap-1 d-flex align-items-center justify-content-sm-end">
                                        <a class="font-size-12 btn btn-primary" data-bs-toggle="modal" data-bs-target="#popup-form-create">
                                            <i class="me-1 mdi mdi-plus"></i>New Acquisition
                                        </a>
                                        <a class="font-size-12 btn btn-secondary" data-bs-toggle="offcanvas" data-bs-target="#popup-form-filters" aria-controls="popup-form-filters">
                                            <i class="me-1 mdi mdi-filter"></i>Filters
                                        </a>
                                    </div>
                                </div>

                                <div class="card">
                                    <div class="card-body">

                                        <?php
                                            $list_records = [
                                                [
                                                    "Acquisition Name" => "Chhem Raksmey ឆែម រស្មី",
                                                    "Birth Date"       => "2000-01-01",
                                                    "Current Address"  => "Phnom Penh",
                                                    "Occupation"       => "Software Developer",
                                                    "Monthly Income"   => "560.00",
                                                    "Legal Document"   => "National ID Card - 010234567",
                                                    "Phone Number"     => "010234567",
                                                ]
                                            ];
                                        ?>

                                        <?php if (sizeof($list_records) <= 0) { ?>
                                            <div class="text-primary text-center">
                                                <div class="mt-4 mb-1">
                                                    <i class="me-2 font-size-20 far fa-file"></i>
                                                    <strong class="font-size-16">No records yet</strong>
                                                </div>
                                                <p>Create record to see it here.</p>
                                            </div>
                                        <?php } else { ?>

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
                                                    <?php for ($i=1; $i < 10; $i++) { ?>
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
                                                                        <a class="font-size-11 dropdown-item" href="javascript: void(0);" data-bs-toggle="modal" data-bs-target="#popup-form-view">View Detail</a>
                                                                        <a class="font-size-11 dropdown-item" href="javascript: void(0);" data-bs-toggle="modal" data-bs-target="#popup-form-create">Edit Detail</a>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    <?php } ?>
                                                </tbody>
                                            </table>

                                            <div class="justify-content-between d-flex align-items-center">
                                                <span class="text-muted">Showing 1 to 6 of 6 Records</span>
                                                <nav aria-label="Page navigation">
                                                    <ul class="pagination justify-content-end mb-0">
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

                                        <?php } ?>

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
                            <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">

                                    <div class="modal-header pb-2">
                                        <h5 class="modal-title">Record Detail</h5>
                                        <input type="hidden" id="field_recid" />
                                        <input type="hidden" id="client_action" />
                                    </div>
                                    
                                    <div class="modal-body">
                                        
                                        <ul class="nav nav-tabs nav-tabs-custom" role="tablist">
                                            <li class="nav-item">
                                                <a data-bs-toggle="tab" role="tab" class="nav-link py-1 active" href="#tab-master" aria-selected="true">
                                                    <span class="d-none d-sm-block">Master</span>
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a data-bs-toggle="tab" role="tab" class="nav-link py-1" href="#tab-address-birth">
                                                    <span class="d-none d-sm-block">Birth Address</span>
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a data-bs-toggle="tab" role="tab" class="nav-link py-1" href="#tab-address-current">
                                                    <span class="d-none d-sm-block">Current Address</span>
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a data-bs-toggle="tab" role="tab" class="nav-link py-1" href="#tab-emplyments">
                                                    <span class="d-none d-sm-block">Emplyments</span>
                                                </a>
                                            </li>
                                        </ul>

                                        <div class="tab-content p-3 text-muted">

                                            <div role="tabpanel" id="tab-master" class="tab-pane active">
                                                <div class="row">
                                                    <div class="mb-2 col-md-4">
                                                        <label class="form-label font-size-11 mb-1">Family Name</label>
                                                        <input type="text" class="form-control" id="field_family_name" />
                                                    </div>
                                                    <div class="mb-2 col-md-4">
                                                        <label class="form-label font-size-11 mb-1">Giving Name</label>
                                                        <input type="text" class="form-control" id="field_giving_name" />
                                                    </div>
                                                    <div class="mb-2 col-md-4">
                                                        <label class="form-label font-size-11 mb-1">Short Name</label>
                                                        <input type="text" class="form-control" id="field_short_name" />
                                                    </div>
                                                    <div class="mb-2 col-md-4">
                                                        <label class="form-label font-size-11 mb-1">Family Name KH</label>
                                                        <input type="text" class="form-control" id="field_family_name_kh" />
                                                    </div>
                                                    <div class="mb-2 col-md-4">
                                                        <label class="form-label font-size-11 mb-1">Giving Name KH</label>
                                                        <input type="text" class="form-control" id="field_giving_name_kh" />
                                                    </div>
                                                    <div class="mb-2 col-md-4">
                                                        <label class="form-label font-size-11 mb-1">Gender</label>
                                                        <select class="form-control" data-trigger="" id="field_gender">
                                                            <option value="">blank</option>
                                                            <option value="Choice 1">Choice 1</option>
                                                            <option value="Choice 2">Choice 2</option>
                                                            <option value="Choice 3">Choice 3</option>
                                                            <option value="Choice 4">Choice 4</option>
                                                            <option value="Choice 5">Choice 5</option>
                                                            <option value="Choice 6">Choice 6</option>
                                                            <option value="Choice 7">Choice 7</option>
                                                            <option value="Choice 8">Choice 8</option>
                                                            <option value="Choice 9">Choice 9</option>
                                                            <option value="Choice 10">Choice 10</option>
                                                            <option value="Choice 11">Choice 11</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-2 col-md-4">
                                                        <label class="form-label font-size-11 mb-1">Marital Status</label>
                                                        <select class="form-control" data-trigger="" id="field_marital_status">
                                                            <option value="">blank</option>
                                                            <option value="Choice 1">Choice 1</option>
                                                            <option value="Choice 2">Choice 2</option>
                                                            <option value="Choice 3">Choice 3</option>
                                                            <option value="Choice 4">Choice 4</option>
                                                            <option value="Choice 5">Choice 5</option>
                                                            <option value="Choice 6">Choice 6</option>
                                                            <option value="Choice 7">Choice 7</option>
                                                            <option value="Choice 8">Choice 8</option>
                                                            <option value="Choice 9">Choice 9</option>
                                                            <option value="Choice 10">Choice 10</option>
                                                            <option value="Choice 11">Choice 11</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-2 col-md-3">
                                                        <label class="form-label font-size-11 mb-1">Birth Date</label>
                                                        <input type="text" class="form-control" id="field_birth_date" />
                                                    </div>
                                                    <div class="mb-2 col-md-5">
                                                        <label class="form-label font-size-11 mb-1">Legal Document Type</label>
                                                        <select class="form-control" data-trigger="" id="field_legal_doc_type">
                                                            <option value="">blank</option>
                                                            <option value="Choice 1">Choice 1</option>
                                                            <option value="Choice 2">Choice 2</option>
                                                            <option value="Choice 3">Choice 3</option>
                                                            <option value="Choice 4">Choice 4</option>
                                                            <option value="Choice 5">Choice 5</option>
                                                            <option value="Choice 6">Choice 6</option>
                                                            <option value="Choice 7">Choice 7</option>
                                                            <option value="Choice 8">Choice 8</option>
                                                            <option value="Choice 9">Choice 9</option>
                                                            <option value="Choice 10">Choice 10</option>
                                                            <option value="Choice 11">Choice 11</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-2 col-md-4">
                                                        <label class="form-label font-size-11 mb-1">Legal Document No</label>
                                                        <input type="text" class="form-control" id="field_legal_doc_no" />
                                                    </div>
                                                    <div class="mb-2 col-md-3">
                                                        <label class="form-label font-size-11 mb-1">Legal Date Expire</label>
                                                        <input type="text" class="form-control" id="field_legal_doc_date_expire" />
                                                    </div>
                                                    <div class="mb-2 col-md-5">
                                                        <label class="form-label font-size-11 mb-1">Legal Issue By</label>
                                                        <select class="form-control" data-trigger="" id="field_legal_doc_issue_by">
                                                            <option value="">blank</option>
                                                            <option value="Choice 1">Choice 1</option>
                                                            <option value="Choice 2">Choice 2</option>
                                                            <option value="Choice 3">Choice 3</option>
                                                            <option value="Choice 4">Choice 4</option>
                                                            <option value="Choice 5">Choice 5</option>
                                                            <option value="Choice 6">Choice 6</option>
                                                            <option value="Choice 7">Choice 7</option>
                                                            <option value="Choice 8">Choice 8</option>
                                                            <option value="Choice 9">Choice 9</option>
                                                            <option value="Choice 10">Choice 10</option>
                                                            <option value="Choice 11">Choice 11</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                            <div role="tabpanel" id="tab-address-birth" class="tab-pane">
                                                <div class="row">
                                                    <div class="mb-2 col-md-6">
                                                        <label class="form-label font-size-11 mb-1">Birth Country</label>
                                                        <select class="form-control" data-trigger="" id="field_birth_country">
                                                            <option value="">blank</option>
                                                            <option value="Choice 1">Choice 1</option>
                                                            <option value="Choice 2">Choice 2</option>
                                                            <option value="Choice 3">Choice 3</option>
                                                            <option value="Choice 4">Choice 4</option>
                                                            <option value="Choice 5">Choice 5</option>
                                                            <option value="Choice 6">Choice 6</option>
                                                            <option value="Choice 7">Choice 7</option>
                                                            <option value="Choice 8">Choice 8</option>
                                                            <option value="Choice 9">Choice 9</option>
                                                            <option value="Choice 10">Choice 10</option>
                                                            <option value="Choice 11">Choice 11</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-2 col-md-6">
                                                        <label class="form-label font-size-11 mb-1">Birth Province</label>
                                                        <select class="form-control" data-trigger="" id="field_birth_province">
                                                            <option value="">blank</option>
                                                            <option value="Choice 1">Choice 1</option>
                                                            <option value="Choice 2">Choice 2</option>
                                                            <option value="Choice 3">Choice 3</option>
                                                            <option value="Choice 4">Choice 4</option>
                                                            <option value="Choice 5">Choice 5</option>
                                                            <option value="Choice 6">Choice 6</option>
                                                            <option value="Choice 7">Choice 7</option>
                                                            <option value="Choice 8">Choice 8</option>
                                                            <option value="Choice 9">Choice 9</option>
                                                            <option value="Choice 10">Choice 10</option>
                                                            <option value="Choice 11">Choice 11</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-2 col-md-6">
                                                        <label class="form-label font-size-11 mb-1">Birth District</label>
                                                        <select class="form-control" data-trigger="" id="field_birth_district">
                                                            <option value="">blank</option>
                                                            <option value="Choice 1">Choice 1</option>
                                                            <option value="Choice 2">Choice 2</option>
                                                            <option value="Choice 3">Choice 3</option>
                                                            <option value="Choice 4">Choice 4</option>
                                                            <option value="Choice 5">Choice 5</option>
                                                            <option value="Choice 6">Choice 6</option>
                                                            <option value="Choice 7">Choice 7</option>
                                                            <option value="Choice 8">Choice 8</option>
                                                            <option value="Choice 9">Choice 9</option>
                                                            <option value="Choice 10">Choice 10</option>
                                                            <option value="Choice 11">Choice 11</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-2 col-md-6">
                                                        <label class="form-label font-size-11 mb-1">Birth Commune</label>
                                                        <select class="form-control" data-trigger="" id="field_birth_commune">
                                                            <option value="">blank</option>
                                                            <option value="Choice 1">Choice 1</option>
                                                            <option value="Choice 2">Choice 2</option>
                                                            <option value="Choice 3">Choice 3</option>
                                                            <option value="Choice 4">Choice 4</option>
                                                            <option value="Choice 5">Choice 5</option>
                                                            <option value="Choice 6">Choice 6</option>
                                                            <option value="Choice 7">Choice 7</option>
                                                            <option value="Choice 8">Choice 8</option>
                                                            <option value="Choice 9">Choice 9</option>
                                                            <option value="Choice 10">Choice 10</option>
                                                            <option value="Choice 11">Choice 11</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-2 col-md-6">
                                                        <label class="form-label font-size-11 mb-1">Birth Village</label>
                                                        <select class="form-control" data-trigger="" id="field_birth_village">
                                                            <option value="">blank</option>
                                                            <option value="Choice 1">Choice 1</option>
                                                            <option value="Choice 2">Choice 2</option>
                                                            <option value="Choice 3">Choice 3</option>
                                                            <option value="Choice 4">Choice 4</option>
                                                            <option value="Choice 5">Choice 5</option>
                                                            <option value="Choice 6">Choice 6</option>
                                                            <option value="Choice 7">Choice 7</option>
                                                            <option value="Choice 8">Choice 8</option>
                                                            <option value="Choice 9">Choice 9</option>
                                                            <option value="Choice 10">Choice 10</option>
                                                            <option value="Choice 11">Choice 11</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-2 col-md-6">
                                                        <label class="form-label font-size-11 mb-1">Birth Address</label>
                                                        <input type="text" class="form-control" id="field_birth_address" />
                                                    </div>
                                                </div>
                                            </div>

                                            <div role="tabpanel" id="tab-address-current" class="tab-pane">
                                                <div class="row">
                                                    <div class="mb-2 col-md-6">
                                                        <label class="form-label font-size-11 mb-1">Province</label>
                                                        <select class="form-control" data-trigger="" id="field_current_province">
                                                            <option value="">blank</option>
                                                            <option value="Choice 1">Choice 1</option>
                                                            <option value="Choice 2">Choice 2</option>
                                                            <option value="Choice 3">Choice 3</option>
                                                            <option value="Choice 4">Choice 4</option>
                                                            <option value="Choice 5">Choice 5</option>
                                                            <option value="Choice 6">Choice 6</option>
                                                            <option value="Choice 7">Choice 7</option>
                                                            <option value="Choice 8">Choice 8</option>
                                                            <option value="Choice 9">Choice 9</option>
                                                            <option value="Choice 10">Choice 10</option>
                                                            <option value="Choice 11">Choice 11</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-2 col-md-6">
                                                        <label class="form-label font-size-11 mb-1">District</label>
                                                        <select class="form-control" data-trigger="" id="field_current_district">
                                                            <option value="">blank</option>
                                                            <option value="Choice 1">Choice 1</option>
                                                            <option value="Choice 2">Choice 2</option>
                                                            <option value="Choice 3">Choice 3</option>
                                                            <option value="Choice 4">Choice 4</option>
                                                            <option value="Choice 5">Choice 5</option>
                                                            <option value="Choice 6">Choice 6</option>
                                                            <option value="Choice 7">Choice 7</option>
                                                            <option value="Choice 8">Choice 8</option>
                                                            <option value="Choice 9">Choice 9</option>
                                                            <option value="Choice 10">Choice 10</option>
                                                            <option value="Choice 11">Choice 11</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-2 col-md-6">
                                                        <label class="form-label font-size-11 mb-1">Commune</label>
                                                        <select class="form-control" data-trigger="" id="field_current_commune">
                                                            <option value="">blank</option>
                                                            <option value="Choice 1">Choice 1</option>
                                                            <option value="Choice 2">Choice 2</option>
                                                            <option value="Choice 3">Choice 3</option>
                                                            <option value="Choice 4">Choice 4</option>
                                                            <option value="Choice 5">Choice 5</option>
                                                            <option value="Choice 6">Choice 6</option>
                                                            <option value="Choice 7">Choice 7</option>
                                                            <option value="Choice 8">Choice 8</option>
                                                            <option value="Choice 9">Choice 9</option>
                                                            <option value="Choice 10">Choice 10</option>
                                                            <option value="Choice 11">Choice 11</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-2 col-md-6">
                                                        <label class="form-label font-size-11 mb-1">Village</label>
                                                        <select class="form-control" data-trigger="" id="field_current_village">
                                                            <option value="">blank</option>
                                                            <option value="Choice 1">Choice 1</option>
                                                            <option value="Choice 2">Choice 2</option>
                                                            <option value="Choice 3">Choice 3</option>
                                                            <option value="Choice 4">Choice 4</option>
                                                            <option value="Choice 5">Choice 5</option>
                                                            <option value="Choice 6">Choice 6</option>
                                                            <option value="Choice 7">Choice 7</option>
                                                            <option value="Choice 8">Choice 8</option>
                                                            <option value="Choice 9">Choice 9</option>
                                                            <option value="Choice 10">Choice 10</option>
                                                            <option value="Choice 11">Choice 11</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-2 col-md-6">
                                                        <label class="form-label font-size-11 mb-1">Address</label>
                                                        <input type="text" class="form-control" id="field_current_address" />
                                                    </div>
                                                    <div class="mb-2 col-md-3">
                                                        <label class="form-label font-size-11 mb-1">Postal Code</label>
                                                        <input type="text" class="form-control" id="field_current_postal_code" />
                                                    </div>
                                                </div>
                                            </div>

                                            <div role="tabpanel" id="tab-emplyments" class="tab-pane">
                                                <div class="row">
                                                    <div class="mb-2 col-md-6">
                                                        <label class="form-label font-size-11 mb-1">Occuptation</label>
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

                                        </div>

                                    </div>
                                    
                                    <div class="modal-footer py-2">
                                        <button type="button" data-bs-dismiss="modal" class="font-size-12 btn w-sm btn-secondary">
                                            <i class="me-2 mdi mdi-subdirectory-arrow-left"></i>Back
                                        </button>
                                        <button type="button" data-bs-dismiss="modal" class="font-size-12 btn w-sm btn-primary">
                                            <i class="me-2 mdi mdi-check-bold"></i>Submit
                                        </button>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="popup-form-view" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">

                                    <div class="modal-header pb-2">
                                        <h5 class="modal-title">Record Detail</h5>
                                        <input type="hidden" id="field_recid" />
                                        <input type="hidden" id="client_action" />
                                    </div>
                                    
                                    <div class="modal-body">
                                        
                                        <ul class="nav nav-tabs nav-tabs-custom" role="tablist">
                                            <li class="nav-item">
                                                <a data-bs-toggle="tab" role="tab" class="nav-link py-1 active" href="#tab-master" aria-selected="true">
                                                    <span class="d-none d-sm-block">Master</span>
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a data-bs-toggle="tab" role="tab" class="nav-link py-1" href="#tab-address-birth">
                                                    <span class="d-none d-sm-block">Birth Address</span>
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a data-bs-toggle="tab" role="tab" class="nav-link py-1" href="#tab-address-current">
                                                    <span class="d-none d-sm-block">Current Address</span>
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a data-bs-toggle="tab" role="tab" class="nav-link py-1" href="#tab-emplyments">
                                                    <span class="d-none d-sm-block">Emplyments</span>
                                                </a>
                                            </li>
                                        </ul>

                                        <div class="tab-content p-3 text-muted">

                                            <div role="tabpanel" id="tab-master" class="tab-pane active">
                                                <div class="row">
                                                    <div class="mb-2 col-md-4">
                                                        <label class="form-label font-size-11 mb-1">Family Name</label>
                                                        <input disabled class="form-control" />
                                                    </div>
                                                    <div class="mb-2 col-md-4">
                                                        <label class="form-label font-size-11 mb-1">Giving Name</label>
                                                        <input disabled class="form-control" />
                                                    </div>
                                                    <div class="mb-2 col-md-4">
                                                        <label class="form-label font-size-11 mb-1">Short Name</label>
                                                        <input disabled class="form-control" />
                                                    </div>
                                                    <div class="mb-2 col-md-4">
                                                        <label class="form-label font-size-11 mb-1">Family Name KH</label>
                                                        <input disabled class="form-control" />
                                                    </div>
                                                    <div class="mb-2 col-md-4">
                                                        <label class="form-label font-size-11 mb-1">Giving Name KH</label>
                                                        <input disabled class="form-control" />
                                                    </div>
                                                    <div class="mb-2 col-md-4">
                                                        <label class="form-label font-size-11 mb-1">Gender</label>
                                                        <input disabled class="form-control" />
                                                    </div>
                                                    <div class="mb-2 col-md-4">
                                                        <label class="form-label font-size-11 mb-1">Marital Status</label>
                                                        <input disabled class="form-control" />
                                                    </div>
                                                    <div class="mb-2 col-md-3">
                                                        <label class="form-label font-size-11 mb-1">Birth Date</label>
                                                        <input disabled class="form-control" />
                                                    </div>
                                                    <div class="mb-2 col-md-5">
                                                        <label class="form-label font-size-11 mb-1">Legal Document Type</label>
                                                        <input disabled class="form-control" />
                                                    </div>
                                                    <div class="mb-2 col-md-4">
                                                        <label class="form-label font-size-11 mb-1">Legal Document No</label>
                                                        <input disabled class="form-control" />
                                                    </div>
                                                    <div class="mb-2 col-md-3">
                                                        <label class="form-label font-size-11 mb-1">Legal Date Expire</label>
                                                        <input disabled class="form-control" />
                                                    </div>
                                                    <div class="mb-2 col-md-5">
                                                        <label class="form-label font-size-11 mb-1">Legal Issue By</label>
                                                        <input disabled class="form-control" />
                                                    </div>
                                                </div>
                                            </div>

                                            <div role="tabpanel" id="tab-address-birth" class="tab-pane">
                                                <div class="row">
                                                    <div class="mb-2 col-md-6">
                                                        <label class="form-label font-size-11 mb-1">Birth Country</label>
                                                        <input disabled class="form-control" />
                                                    </div>
                                                    <div class="mb-2 col-md-6">
                                                        <label class="form-label font-size-11 mb-1">Birth Province</label>
                                                        <input disabled class="form-control" />
                                                    </div>
                                                    <div class="mb-2 col-md-6">
                                                        <label class="form-label font-size-11 mb-1">Birth District</label>
                                                        <input disabled class="form-control" />
                                                    </div>
                                                    <div class="mb-2 col-md-6">
                                                        <label class="form-label font-size-11 mb-1">Birth Commune</label>
                                                        <input disabled class="form-control" />
                                                    </div>
                                                    <div class="mb-2 col-md-6">
                                                        <label class="form-label font-size-11 mb-1">Birth Village</label>
                                                        <input disabled class="form-control" />
                                                    </div>
                                                    <div class="mb-2 col-md-6">
                                                        <label class="form-label font-size-11 mb-1">Birth Address</label>
                                                        <input disabled class="form-control" />
                                                    </div>
                                                </div>
                                            </div>

                                            <div role="tabpanel" id="tab-address-current" class="tab-pane">
                                                <div class="row">
                                                    <div class="mb-2 col-md-6">
                                                        <label class="form-label font-size-11 mb-1">Province</label>
                                                        <input disabled class="form-control" />
                                                    </div>
                                                    <div class="mb-2 col-md-6">
                                                        <label class="form-label font-size-11 mb-1">District</label>
                                                        <input disabled class="form-control" />
                                                    </div>
                                                    <div class="mb-2 col-md-6">
                                                        <label class="form-label font-size-11 mb-1">Commune</label>
                                                        <input disabled class="form-control" />
                                                    </div>
                                                    <div class="mb-2 col-md-6">
                                                        <label class="form-label font-size-11 mb-1">Village</label>
                                                        <input disabled class="form-control" />
                                                    </div>
                                                    <div class="mb-2 col-md-6">
                                                        <label class="form-label font-size-11 mb-1">Address</label>
                                                        <input type="text" class="form-control" />
                                                    </div>
                                                    <div class="mb-2 col-md-3">
                                                        <label class="form-label font-size-11 mb-1">Postal Code</label>
                                                        <input type="text" class="form-control" />
                                                    </div>
                                                </div>
                                            </div>

                                            <div role="tabpanel" id="tab-emplyments" class="tab-pane">
                                                <div class="row">
                                                    <div class="mb-2 col-md-6">
                                                        <label class="form-label font-size-11 mb-1">Occuptation</label>
                                                        <input disabled class="form-control" />
                                                    </div>
                                                    <div class="mb-2 col-md-3">
                                                        <label class="form-label font-size-11 mb-1">Monthly Income</label>
                                                        <input disabled class="form-control" />
                                                    </div>
                                                    <div class="mb-2 col-md-3">
                                                        <label class="form-label font-size-11 mb-1">Phone Number</label>
                                                        <input disabled class="form-control" />
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                    </div>
                                    
                                    <div class="modal-footer py-2">
                                        <button type="button" data-bs-dismiss="modal" class="font-size-12 btn w-sm btn-secondary">
                                            <i class="me-2 mdi mdi-subdirectory-arrow-left"></i>Back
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

            var e = document.querySelectorAll("[data-trigger]");
            for (i = 0; i < e.length; ++i) {
                var a = e[i];
                new Choices(a, {
                    placeholderValue: " set in the config",
                    searchPlaceholderValue: "This is a search placeholder",
                });
            }

            flatpickr("#field_birth_date");
            flatpickr("#field_legal_doc_date_expire");
            
            
        </script>

    </body>

</html>