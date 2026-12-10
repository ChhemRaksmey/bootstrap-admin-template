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
                                        <h4 class="card-title">Acquisition Loan Request</h4>
                                        <div class="gap-1 d-flex align-items-center justify-content-sm-end">
                                            <a class="font-size-12 btn btn-primary" data-bs-toggle="modal" data-bs-target="#popup-form-create">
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
                                                    <th class="font-size-11 py-1 text-muted text-center">Request Date</th>
                                                    <th class="font-size-11 py-1 text-muted text-center">Branch</th>
                                                    <th class="font-size-11 py-1 text-muted">Request Product</th>
                                                    <th class="font-size-11 py-1 text-muted text-end">Amount</th>
                                                    <th class="font-size-11 py-1 text-muted">Collateral Name</th>
                                                    <th class="font-size-11 py-1 text-muted text-end">Market Value</th>
                                                    <th class="font-size-11 py-1 text-muted">Acquistions</th>
                                                    <th class="font-size-11 py-1 text-muted text-center">Status</th>
                                                    <th class="font-size-11 py-1 text-muted text-center">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php for ($i=1; $i < 6; $i++) { ?>
                                                    <tr>
                                                        <td class="font-size-11 py-2 text-center">2000-01-01 14:27</td>
                                                        <td class="font-size-11 py-2 text-center">OPO</td>
                                                        <td class="font-size-11 py-2">Moveable Car Loan - 24 Months</td>
                                                        <td class="font-size-11 py-2 text-end">2,5000.00 USD</td>
                                                        <td class="font-size-11 py-2">TOYOTA HILANDER 2006 V6</td>
                                                        <td class="font-size-11 py-2 text-end">2,0000.00 USD</td>
                                                        <td class="font-size-11 py-2">
                                                            <div>(Primary) Chhem Raksmey ឆែម រស្មី</div>
                                                            <div>(CoBorrower) Chhem Raksmey ឆែម រស្មី</div>
                                                            <div>(Guarantee) Chhem Raksmey ឆែម រស្មី</div>
                                                        </td>
                                                        <td class="font-size-11 py-2 text-center"><span class="badge bg-info">Requested</span></td>
                                                        <td class="font-size-11 pt-1 pb-0 text-center">
                                                            <div class="btn-group">
                                                                <a class="text-primary" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                    <i data-feather="more-horizontal"></i>
                                                                </a>
                                                                <div class="dropdown-menu" style="">
                                                                    <a class="font-size-11 dropdown-item" href="javascript: void(0);" data-bs-toggle="modal" data-bs-target="#popup-form-create">View</a>
                                                                    <div class="dropdown-divider"></div>
                                                                    <a class="font-size-11 dropdown-item" href="javascript: void(0);" data-bs-toggle="modal" data-bs-target="#popup-form-create">Edit Request</a>
                                                                    <a class="font-size-11 dropdown-item" href="javascript: void(0);" data-bs-toggle="modal" data-bs-target="#popup-form-create">Upload Documents</a>
                                                                    <a class="font-size-11 dropdown-item" href="javascript: void(0);" data-bs-toggle="modal" data-bs-target="#popup-form-create">CBC Enquiry Check</a>
                                                                    <div class="dropdown-divider"></div>
                                                                    <a class="font-size-11 dropdown-item" href="javascript: void(0);" data-bs-toggle="modal" data-bs-target="#popup-form-create">Review</a>
                                                                    <a class="font-size-11 dropdown-item" href="javascript: void(0);" data-bs-toggle="modal" data-bs-target="#popup-form-create">Authorize</a>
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

                        <div class="offcanvas offcanvas-end" tabindex="-1" id="popup-form-filters">

                            <div class="offcanvas-header pb-2">
                                <h5 class="offcanvas-title">Filter Records</h5>
                            </div>

                            <div class="offcanvas-body border-top">
                                <div class="row">
                                        
                                    <div class="mb-2 col-md-12">
                                        <label class="form-label font-size-11 mb-1 text-muted">Searching Information</label>
                                        <input type="text" class="form-control" />
                                    </div>
                                 
                                    <div class="mb-2 col-md-12">
                                        <label class="form-label font-size-11 mb-1 text-muted">Request Branch</label>
                                        <input type="text" class="form-control" />
                                    </div>
                                 
                                    <div class="mb-2 col-md-12">
                                        <label class="form-label font-size-11 mb-1 text-muted">Dealer / Partner</label>
                                        <input type="text" class="form-control" />
                                    </div>
                                 
                                    <div class="mb-2 col-md-12">
                                        <label class="form-label font-size-11 mb-1 text-muted">Request Product</label>
                                        <input type="text" class="form-control" />
                                    </div>
                                 
                                    <div class="mb-2 col-md-6">
                                        <label class="form-label font-size-11 mb-1 text-muted">Request Tenor</label>
                                        <input type="text" class="form-control" />
                                    </div>
                                 
                                    <div class="mb-2 col-md-6">
                                        <label class="form-label font-size-11 mb-1 text-muted">Request Currency</label>
                                        <input type="text" class="form-control" />
                                    </div>
                                 
                                    <div class="mb-2 col-md-12">
                                        <label class="form-label font-size-11 mb-1 text-muted">Request Status</label>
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
                                        <button type="button" class="font-size-12 btn w-sm btn-info" id="btn-record-submit">
                                            <i class="me-2 fas fa-trash-alt"></i>Cancel
                                        </button>
                                        <button type="button" class="font-size-12 btn w-sm btn-success" id="btn-record-approve">
                                            <i class="me-2 mdi mdi-check-bold"></i>Approve
                                        </button>
                                        <button type="button" class="font-size-12 btn w-sm btn-danger" id="btn-record-delete">
                                            <i class="me-2 fas fa-trash-alt"></i>Delete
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

    </body>

</html>