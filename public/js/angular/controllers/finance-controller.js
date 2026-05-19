angular.module('financeController', [])
.controller('financeProjectsController', ['http', '$http' ,'$scope', function (http, $http, $scope) {
    $scope.page = 1;
    $scope.offset = 0;
    $scope.items = 30;

    $scope.Math = window.Math;
    $scope.project_status = [
        '',
        'Waiting for Approval',
        'Activated',
        'Cancelled',
    ];

    $scope.finance_remarks = [
        'SD - SOA DELIVERED',
        'OD - OVER-DUE',
        'FD - FULLY PAID',
        'W/B - PARTIAL PAYMENT W/ BAL',
        'PW/O 2307 - PAID WITH 2307 BALANCE',
        'PW/C 2307 - PAID WITH CLEARED 2307',
        'FREE',
        'EXDEAL'
    ];

    $scope.payment_collections = [];
    $scope.payment_collection_contact = {};
    $scope.projects = [];
    $scope.project_payment_collection = {};

    $scope.loadProjects = function () {
        http.getFinanceProjects().then(function (output) {
            $scope.projects = output.data;
        }, function (err) {
    
        });
    }

    $scope.viewCollectionDetails = function (p) {
        console.log(p);
        http.getPaymentCollectionDetails(p.company_id).then(function (output) {
            var response = output.data;
            $scope.payment_collections = response;

            $scope.project_payment_collection = {
                id : (p.payment_collection_id ? p.payment_collection_id : 0),
                project_id : p.id,
                soa_number : p.soa_number,
                soa_date : p.soa_date,
                soa_subtotal : p.soa_subtotal,
                soa_tax : p.soa_tax,
                soa_total : p.soa_total,
                payment_mode : p.payment_mode,
                bank : p.bank,
                check_number : p.check_number ? p.check_number : '',
                amount_collected : p.amount_collected,
                date_collected_obj : p.date_collected ? new Date(p.date_collected) : new Date(),
                date_collected : p.date_collected ? new Date(p.date_collected).toLocaleDateString('en-us') : new Date().toLocaleDateString('en-us'),
                payment_collection_contact_id : p.payment_collection_contact_id,
                wht_income_payments : p.wht_income_payments,
                income_payment_amount : p.income_payment_amount,
                tax_witheld : p.tax_witheld,
                atc : p.atc,
                quarter : p.quarter,
                file_2307 : p.file_2307,
                current_file_2307 : p.file_2307,
                amount_2307 : p.amount_2307,
                finance_remarks : p.finance_remarks,
                or_number : p.or_number,
                or_file : p.or_file,
                current_or_file : p.or_file,
                payor_name : p.payor_name,
                billing_address : p.billing_address
            };

            $scope.viewPaymentCollectionContactDetails($scope.project_payment_collection.payment_collection_contact_id);
            $('#modalCollection').modal('show');
        });
    }

    $scope.convertDateToStr = function (obj, str) {
        $scope.project_payment_collection.date_collected = new Date(obj).toLocaleDateString('en-us');
    }
    
    $scope.viewPaymentCollectionContactDetails = function (id) {
        $scope.payment_collections.forEach(function(c) {
            if(c.id == id) {
                $scope.payment_collection_contact = c;
            }
        })
    }

    $scope.submitCollection = function () {
        $scope.payment_collection_processing = true;
        var formData = new FormData();
        for(i in $scope.project_payment_collection) {
            formData.append(i, $scope.project_payment_collection[i]);
        }
        http.submitPaymentCollection($scope.project_payment_collection.project_id, formData).then(function (output) {
            var response = output.data;
            $scope.loadProjects();

            $scope.payment_collection_processing = false;

            $('#modalCollection').modal('hide');
        }).catch(function (err) {
            alert("Something went wrong.\nPlease try again.");
            $scope.payment_collection_processing = false;
        })
    }

    $scope.uploadSignedSoa = function (soa) {
        $scope.soa = soa;
        $('#modalSignedSOA').modal('show');
    }

    $scope.chooseFile = function() {
        $('#soa-file').click();
    }

    $scope.submitSignedSOA = function () {
        $scope.soa_uploading = true;
        var data = new FormData();
        data.append('id', $scope.soa.soa_id);
        data.append('project_id', $scope.soa.id);
        data.append('file', $scope.soa.file);
        data.append('soa_number', $scope.soa.soa_number);

        $http({
            url : '/api/projects/' + $scope.soa.id + '/signed-soa',
            method : 'POST',
            data : data,
            headers : {
                'Content-Type' : undefined
            }
        }).then(function(output) {
            $scope.loadProjects();
            $scope.soa_uploading = false;
            $('#modalSignedSOA').modal('hide');
        }, function (err) {
            $scope.soa_uploading = false;
        })
    }

    $scope.$watch('soa.file', function (q) {
        if(q != undefined) {
            $scope.soa.filename = q.name;
            
            var reader = new FileReader();
            reader.addEventListener("load", function () {
                document.getElementById('i-preview').src = reader.result;
            }, false);

            reader.readAsDataURL(q);
        }
    });

    $scope.goToPage = function (page) {
        $scope.page = page;
        $scope.offset = ($scope.page * $scope.items) - $scope.items;
    }

    $scope.paginate = function (p) {
        $scope.page = $scope.page + p;
        $scope.offset = ($scope.page * $scope.items) - $scope.items;
    }

    $scope.$watch('search', function (s) {
        if(s) {
            $scope.page = 1;
            $scope.offset = ($scope.page * $scope.items) - $scope.items;
        }
    })

    $scope.loadProjects();

}])
.controller('SOAController', ['http', '$scope', '$location','$window', function (http, $scope, $location, $window) {
    var path = $location.path().split('/');
    $scope.project_id = path[path.length-1];

    $scope.soa = {}

    $scope.processing = false;

    $scope.date_model = null;
    $scope.datepicker_title = 'Date';

    $scope.taxtypes = [
        '', 'Vatable 12%', 'Non-Vatable', 'Peza'
    ];

    $scope.modes = [
        '', 'Check', 'Cash', 'Bank Transfer'
    ];

    $scope.showDatePicker = function (model) {
        $scope.date = $scope.soa[model] ? new Date($scope.soa[model]) : new Date();
        $scope.date_model = model;
        $scope.datepicker_title = 'Payment Due Date';
        $('#datepicker').modal('show');
    }

    $scope.selectDate = function (date) {
        date = new Date(date);
        $scope.soa[$scope.date_model] = date.toLocaleDateString('en-us');

        $('#datepicker').modal('hide');
    }

    $scope.getSOADetails = function (id) {
        http.getSOADetails(id).then(function (output) {
            var response = output.data;
            $scope.soa = response.project;
            $scope.event = response.event;

            if(!$scope.soa.soa_number) {
                var code = (id / 1000000).toFixed(6);
                if($scope.soa.fcode == 'O') {
                    $scope.soa.soa_number = 'SOA-' + new Date().getFullYear() + '-' +  code.toString().replace('.', '');
                    $scope.soa.soa_subtotal = $scope.soa.quotation_subtotal;
                    $scope.soa.tax_percent = 0.12;
                }
                else {
                    $scope.soa.soa_subtotal = $scope.soa.quotation_subtotal;
                    $scope.soa.soa_number = 'AR-SOA-' + code.toString().replace('.', '');
                    $scope.soa.tax_percent = 0;
                }

                $scope.soa.soa_tax = $scope.soa.quotation_tax;
                $scope.soa.soa_total = $scope.soa.quotation_total;
                $scope.soa.soa_date = new Date().toLocaleDateString('en-us');

                if($scope.soa.soa_total > 0) {
                    $scope.soa.worded_amount = numberToWord($scope.soa.soa_total) + ' Pesos';
                    if(($scope.soa.soa_total * 10) % 10 > 0) {
                        console.log($scope.soa.soa_total.toString().indexOf('.'));
                        var decimals = $scope.soa.soa_total.toFixed(2).substring($scope.soa.soa_total.toFixed(2).indexOf('.') + 1);
                        console.log(decimals);
                        $scope.soa.worded_amount += ' And ' + numberToWord(decimals) + ' Centavos';
                    }
        
                    $scope.soa.worded_amount += ' Only';
                }
            }

            $scope.directory_summary = response.directory_summary;

            $scope.directory_summary_obj = {};
            response.directory_summary.forEach(function (d) {
                $scope.directory_summary_obj[d.id] = d;
            });
        })
    }
    // $scope.getDirectorySummaryDetails = function (id) {
    //     $scope.directory_summary_details = $scope.directory_summary_obj[id];
    // }
    
    $scope.$watch('soa.biller_id',function (id) {
        if(id) {
            $scope.directory_summary_details = $scope.directory_summary_obj[id];
        }
    })

    $scope.getSOADetails($scope.project_id);

    $scope.submitSOA = function () {
        if(!$scope.soa.biller_id) {
            alert("Please select a contact person");
            return;
        }

        $scope.processing = true;
        http.updateSOADetails($scope.project_id, $scope.soa).then(function (output) {
            var response = output.data;
            $scope.processing = false;

            $window.location.href="/projects/soa/preview/" + $scope.project_id;
        }, function (err) {
            $scope.processing
        })
    }

    function numberToWord(s) {
        // System for American Numbering 
        var th_val = ['', 'thousand', 'million', 'billion', 'trillion'];
        var dg_val = ['zero', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine'];
        var tn_val = ['ten', 'eleven', 'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen', 'seventeen', 'eighteen', 'nineteen'];
        var tw_val = ['twenty', 'thirty', 'forty', 'fifty', 'sixty', 'seventy', 'eighty', 'ninety'];

        s = s.toString();
        s = s.replace(/[\, ]/g, '');
        if (s != parseFloat(s))
            return 'not a number ';
        var x_val = s.indexOf('.');
        if (x_val == -1)
            x_val = s.length;
        if (x_val > 15)
            return 'too big';
        var n_val = s.split('');
        var str_val = '';
        var sk_val = 0;
        for (var i = 0; i < x_val; i++) {
            if ((x_val - i) % 3 == 2) {
                if (n_val[i] == '1') {
                    str_val += tn_val[Number(n_val[i + 1])] + ' ';
                    i++;
                    sk_val = 1;
                } else if (n_val[i] != 0) {
                    str_val += tw_val[n_val[i] - 2] + ' ';
                    sk_val = 1;
                }
            } else if (n_val[i] != 0) {
                str_val += dg_val[n_val[i]] + ' ';
                if ((x_val - i) % 3 == 0)
                    str_val += 'hundred ';
                sk_val = 1;
            }
            if ((x_val - i) % 3 == 1) {
                if (sk_val)
                    str_val += th_val[(x_val - i - 1) / 3] + ' ';
                sk_val = 0;
            }
        }
        // if (x_val != s.length) {
        //     var y_val = s.length;
        //     str_val += 'and ';

        //     var dec_point = s.substring(x_val + 1);
        //     str_val += numberToWord(parseInt(dec_point));
        // }
        return str_val.replace(/\s+/g, ' ');
    }
}])
.controller('reportController', ['http', '$scope', function(http, $scope) {
    $scope.editor = {};

    ClassicEditor
        .create( document.querySelector('.ng-editor') )
        .then( editor => {
            $scope.editor = editor;
        })
        .catch( error => {
            console.error( error );
    });

    http.getReportSummary().then(function(output) {
        $scope.summary = output.data;
        $scope.notes = $scope.summary.notes;
        $scope.editor.setData($scope.notes.expense_notes)
    }, function (err) {
        console.log(err);
    });


    $scope.saveExpenseNotes = function () {
        $scope.notes.expense_notes = $scope.editor.getData();
        http.saveExpenseNotes($scope.notes).then(function (output) {
            $scope.editor.setData(output.data);
            alert('Expense Note has been saved!');
        });
    }
}])
.controller('liquidationController', ['http', '$scope', function (http, $scope) {

    $scope.page = 1;
    $scope.offset = 0;
    $scope.items = 25;

    $scope.importing = false;

    $scope.Math = window.Math;

    $scope.quarters = [
        'First', 'Second', 'Third', 'Fourth'
    ];

    $scope.filter = {};
    $scope.filter_by = 'All';

    $scope.filter_options = [
        'All', 'Month', 'Quarter', 'Year'
    ];

    $scope.months = [
        {id : '01', 'month' : 'Jan', 'full' : 'January'},
        {id : '02', 'month' : 'Feb', 'full' : 'February'},
        {id : '03', 'month' : 'Mar', 'full' : 'March'},
        {id : '04', 'month' : 'Apr', 'full' : 'April'},
        {id : '05', 'month' : 'May', 'full' : 'May'},
        {id : '06', 'month' : 'Jun', 'full' : 'June'},
        {id : '07', 'month' : 'Jul', 'full' : 'July'},
        {id : '08', 'month' : 'Aug', 'full' : 'August'},
        {id : '09', 'month' : 'Sep', 'full' : 'September'},
        {id : '10', 'month' : 'Oct', 'full' : 'October'},
        {id : '11', 'month' : 'Nov', 'full' : 'November'},
        {id : '12', 'month' : 'Dec', 'full' : 'December'},
    ];

    $scope.receipt_types = [
        'Official Receipt',
        'Sales Invoice',
        'Collection Receipt',
        'OR - Non-VAT',
        'SI - Non-VAT',
        'Acknowledgement Receipt',
        'Salaries and Wages',
        'Government Receipts',
    ];

    $scope.export_parameters = [
        {id : 1, parameter : 'Official Receipt', include : true},
        {id : 2, parameter : 'Sales Invoice', include : true},
        {id : 3, parameter : 'Collection Receipt', include : true},
        {id : 4, parameter : 'OR - Non-Vat', include : true},
        {id : 5, parameter : 'SI - Non-Vat', include : true},
        {id : 5, parameter : 'Acknowledgement Receipt', include : true},
    ];

    var current_date = new Date();
    $scope.years = [];
    for(y = current_date.getFullYear(); y >= current_date.getFullYear() - 10; y--) {
        $scope.years.push(y);
    }

    $scope.loadData = function() {
        http.getLiquidationReport().then(function (output) {
            var response = output.data;
            $scope.liquidations = response.list.map(function (l) {
                l.receipt_date = new Date(l.receipt_date).toLocaleDateString('en-us');
                return l;
            });
            
            //storing values in object for faster retrieval
            $scope.summary = {};
            response.summary.forEach(function (s) {
                var amount = s.total_amount ? s.total_amount : 0
                $scope.summary[s.id] = amount;
            })
            
            //need enabled identifier for filtering
            $scope.expense_descriptions = response.descriptions.map(function(d) {
                d.enabled = true;
                return d;
            });

            //Getting the total amount of filtered items
            $scope.overall_total = 0;
            $scope.expense_descriptions.forEach(function(d) {
                if(d.enabled) {
                    $scope.overall_total += $scope.summary[d.id];
                }
            });
        });
    }

    $scope.filterData = function () {
        var descriptions = $scope.expense_descriptions.filter(function (s) {
            return s.enabled;
        })
        .map(function (s) {
            return s.id;
        })

        var params = {
            filter : $scope.filter_by,
            month : $scope.filter.month,
            quarter : $scope.filter.quarter,
            year : $scope.filter.year,
            descriptions : descriptions
        };
        http.filterLiquidationReport(params).then(function (output) {
            var response = output.data;
            $scope.liquidations = response.list.map(function (l) {
                l.receipt_date = new Date(l.receipt_date).toLocaleDateString('en-us');
                return l;
            });

            //storing values in object for faster retrieval
            $scope.summary = {};
            response.summary.forEach(function (s) {
                var amount = s.total_amount ? s.total_amount : 0
                $scope.summary[s.id] = amount;
            })

            //Getting the total amount of filtered items
            $scope.overall_total = 0;
            $scope.expense_descriptions.forEach(function(d) {
                if(d.enabled) {
                    if($scope.summary[d.id] != undefined) {
                        $scope.overall_total += $scope.summary[d.id];
                    }
                }
            });

        }, function (err) {

        })
    }

    $scope.changeFilter = function (f) {
        if(f == 'Month') {
            var date = new Date();
            $scope.filter.month = $scope.months[date.getMonth()].id;
            $scope.filter.year = date.getFullYear();
        }
    }

    $scope.editRecord = function (e) {
        $scope.expense = angular.copy(e);
        $scope.date = new Date($scope.expense.receipt_date);
        $('#expenseModal').modal('show');
    }

    $scope.showDescriptionList = function() {
        $('#descriptionsModal').modal('show');   
    }

    $scope.addDescription = function (desc) {
        http.addDescription(desc).then(function (output) {
            var response = output.data;
            response.enabled = true;
            $scope.expense_descriptions.push(response);
            $scope.description = null;
        }, function (err) {
            console.log(err);
            alert('Something went wrong.\nPlease try again.');
        })
    }

    $scope.deleteDescription = function (id, idx) {
        if(confirm('Are you sure?')) {
            http.deleteDescription(id).then(function (output) {
                var response = output.data;
                $scope.expense_descriptions.splice(idx, 1);
            }, function (err) {
                console.log(err);
                alert('Something went wrong.\nPlease try again.');
            })
        }
    }

    $scope.addRecord = function () {
        $scope.expense = {};
        $scope.expense.month = '01';
        $scope.expense.year = new Date().getFullYear();
        $('#expenseModal').modal('show');
    }

    $scope.deleteRecord = function (l) {
        if(confirm("Are you sure?")) {
            http.deleteExpenseRecord(l.id).then(function (output) {
                $scope.loadData();
            })
        }
    }

    $scope.selecteDate = function (date) {
        var month = date.getMonth() + 1;
        var quarter = Math.ceil(month / 3);

        $scope.expense.quarter = $scope.quarters[quarter - 1];
        $scope.expense.receipt_date = date.toLocaleDateString('en-us');
    }

    $scope.saveExpense = function () {
        if($scope.expense.id) {
            http.updateExpenseRecord($scope.expense).then(function(output) {
                $scope.loadData();
            }, function(err) {
                alert('Something went wrong.\nPlease try again');
            })
        }
        else {
            http.saveExpenseRecord($scope.expense).then(function(output) {
                $scope.loadData();
            }, function(err) {
                alert('Something went wrong.\nPlease try again');
            })
        }
    }

    $scope.openExportModal = function() {
        $('#exportModal').modal('show');
    }

    $scope.toggleParameter = function(idx, include) {
        $scope.export_parameters[idx].include = !include;
    }

    $scope.exportData = function() {
        $scope.exporting = true;
        var receipt_types = $scope.export_parameters.filter(function (r) {
            return r.include;
        }).map(function (r) {
            return r.parameter;
        });

        var data = {};
        if($scope.filter_by == 'Month') {
            var month = parseInt($scope.filter.month) - 1;
            data.title = $scope.months[month].full + '-' + $scope.filter.year;
        }
        else if($scope.filter_by == 'Quarter') {
            data.title = $scope.filter.quarter + ' Quarter of ' + $scope.filter.year;
        }
        else if($scope.filter_by == 'Year') {
            data.title = 'Year ' + $scope.filter.year;
        }
        else {
            data.title = 'Overall Expenses Summary';
        }

        data.summary = $scope.expense_descriptions.filter(function (e) {
            return e.enabled;
        })
        .map(function(e) {
            e.amount = $scope.summary[e.id];
            return e;
        });

        data.records = $scope.liquidations.filter(function(l) {
            return receipt_types.indexOf(l.receipt_type) >= 0;
        });

        http.exportExpenses(data).then(function(output) {
            var response = output.data;
            window.location.href = '/uploads/excel/liquidation/export/' + response.filename;
            $scope.exporting = false;
        }, function(err) {
            $scope.exporting = false;
            alert('Something went wrong.\nPlease try again.');
            // window.location.reload();
            console.log(err);
        })
    }
    
    $scope.openImportModal = function () {
        $scope.file = null;
        $('#importModal').modal('show');
    }

    $scope.viewReceipts = function () {
        $scope.current_year = new Date().getFullYear();

        http.getExpenseReceipts($scope.current_year).then(function (output) {
            var response = output.data;
            $scope.files = response;
        });
        $('#modalFiles').modal('show');
    }

    $scope.openReceiptSelector = function () {
        $('#file-receipts').click();
    }

    $scope.importData = function () {
        $scope.importing = true;
        var data = new FormData();
        data.append('file', $scope.file);
        http.importExpensesFile(data).then(function (output) {
            var response = output.data;
            
            $scope.notification = 'Successfully Imported ' + response.data.length + ' Records';

            $scope.loadData();

            $scope.importing = false;
            $('#importModal').modal('show');
        }, function (err) {
            alert('Something went wrong.\nPlease try again.')
            console.log(err);
            $scope.importing = false;
        })
    }

    $scope.paginate = function (step) {
        $scope.page = $scope.page + step;
        $scope.offset = ($scope.page * $scope.items) - $scope.items;
    }

    $scope.goToLast = function () {
        $scope.page = Math.ceil($scope.liquidations.length / $scope.items);
        $scope.offset = ($scope.page * $scope.items) - $scope.items;
    }

    $scope.goToFirst = function () {
        $scope.page = 1;
        $scope.offset = 0;
    }

    $scope.getExpenseFileByYear = function (year) {
        $scope.current_year = year;

        http.getExpenseReceipts($scope.current_year).then(function (output) {
            var response = output.data;
            $scope.files = response;
        });
    }

    $scope.deleteFile = function (idx, file) {
        if(confirm('Are you sure?')) {
            http.deleteExpenseFile($scope.current_year, file).then(function (output) {
                var response = output.data;
                $scope.files.splice(idx, 1);
            }, function (err) {
                console.log(err)
                alert('Something went wrong.\nPlease Try Again.');
            })
        }
    }

    $scope.$watch('receipt', function (r) {
        if(r != undefined) {
            $scope.uploading_file = true;
            var formData = new FormData();
            formData.append('file', r);
            http.uploadExpenseFile($scope.current_year, formData).then(function (output) {
                var response = output.data;
                $scope.files = response;
                $scope.uploading_file = false;
            }, function (err) {
                console.log(err);
                alert('Something went wrong.\nPlease Try Again.');
            });
        }
    })

    $scope.loadData();
}])
.controller('salesReportController', ['http', '$scope', '$window', function (http, $scope, $window) {
    $scope.show_summary = true;
    $scope.loading_summary = true;
    $scope.loading_detailed_summary = true;
    $scope.exporting = false;
    $scope.detailed_summary = {};
    $scope.quarters = [
        'First', 'Second', 'Third', 'Fourth'
    ];
    $scope.months = [
        {id : '01', 'quarter' : 'First','month' : 'Jan', 'full' : 'January'},
        {id : '02', 'quarter' : 'First','month' : 'Feb', 'full' : 'February'},
        {id : '03', 'quarter' : 'First','month' : 'Mar', 'full' : 'March'},
        {id : '04', 'quarter' : 'Second','month' : 'Apr', 'full' : 'April'},
        {id : '05', 'quarter' : 'Second','month' : 'May', 'full' : 'May'},
        {id : '06', 'quarter' : 'Second','month' : 'Jun', 'full' : 'June'},
        {id : '07', 'quarter' : 'Third','month' : 'Jul', 'full' : 'July'},
        {id : '08', 'quarter' : 'Third','month' : 'Aug', 'full' : 'August'},
        {id : '09', 'quarter' : 'Third','month' : 'Sep', 'full' : 'September'},
        {id : '10', 'quarter' : 'Fourth','month' : 'Oct', 'full' : 'October'},
        {id : '11', 'quarter' : 'Fourth','month' : 'Nov', 'full' : 'November'},
        {id : '12', 'quarter' : 'Fourth','month' : 'Dec', 'full' : 'December'},
    ];
    $scope.sales = [];

    $scope.date = new Date();

    var quarter = $scope.months[$scope.date.getMonth()].quarter;
    $scope.filter = {
        filter_by : 'Month',
        month : ($scope.date.getMonth() + 1) <= 9 ? '0' + ($scope.date.getMonth() + 1) : ($scope.date.getMonth() + 1),
        year : $scope.date.getFullYear(),
        quarter : quarter,
        fcode : 'O'
    }


    $scope.years = [];
    for(y = $scope.date.getFullYear(); y >= $scope.date.getFullYear() - 10; y--) {
        $scope.years.push(y);
    }

    $scope.filterResult = function () {
        $scope.loadReports($scope.filter);
    }

    $scope.loadReports = function (filter) {
        http.getSalesReport($scope.filter).then(function (output) {
            var response = output.data;
            $scope.sales = {};
            $scope.sales.collected = response.collected.map(function (s) {
                s.date_collected = s.date_collected ? new Date(s.date_collected).toLocaleDateString('en-us') : '';
                s.soa_due_date = s.soa_due_date ? new Date(s.soa_due_date).toLocaleDateString('en-us') : '';
                s.overdue = !s.amount_collected ? (new Date(s.soa_due_date) < new Date() ? true : false) : false;
                s.valid_peza = new Date(s.peza_date).getFullYear() == new Date().getFullYear();
                return s;
            });
    
            $scope.sales.uncollected = response.uncollected.map(function (s) {
                s.activation_date = s.activation_date ? new Date(s.activation_date).toLocaleDateString('en-us') : '';
                s.soa_due_date = s.soa_due_date ? new Date(s.soa_due_date).toLocaleDateString('en-us') : '';
                s.overdue = !s.amount_collected ? (new Date(s.soa_due_date) < new Date() ? true : false) : false;
                s.valid_peza = new Date(s.peza_date).getFullYear() == new Date().getFullYear();
                return s;
            });
        });


        http.getHandlerSalesReport($scope.filter).then(function (output) {
            var response = output.data;
            $scope.handlers = response.handlers.filter(function (h) {
                if(h.total_sales > 0) {
                    return true;
                }
                return false;
            });

            $scope.summary = response.summary;

            $scope.loading_summary = false;
        }, function (err) {
            console.log(err);
        });

        http.getDetailedSalesReportSummary($scope.filter).then(function (output) {
            var response = output.data;
            $scope.detailed_summary = response;
            $scope.loading_detailed_summary = false;
        }, function (err) {
            $scope.loading_detailed_summary = false;
        });
    }

    $scope.filterByFcode = function (fcode) {
        $scope.filter.fcode = fcode;
        http.getSalesReport($scope.filter).then(function (output) {
            var response = output.data;
            $scope.sales = {};
            $scope.sales.collected = response.collected.map(function (s) {
                s.date_collected = s.date_collected ? new Date(s.date_collected).toLocaleDateString('en-us') : '';
                s.soa_due_date = s.soa_due_date ? new Date(s.soa_due_date).toLocaleDateString('en-us') : '';
                s.overdue = !s.amount_collected ? (new Date(s.soa_due_date) < new Date() ? true : false) : false;
                s.valid_peza = new Date(s.peza_date).getFullYear() == new Date().getFullYear();
                return s;
            });
    
            $scope.sales.uncollected = response.uncollected.map(function (s) {
                s.activation_date = s.activation_date ? new Date(s.activation_date).toLocaleDateString('en-us') : '';
                s.soa_due_date = s.soa_due_date ? new Date(s.soa_due_date).toLocaleDateString('en-us') : '';
                s.overdue = !s.amount_collected ? (new Date(s.soa_due_date) < new Date() ? true : false) : false;
                s.valid_peza = new Date(s.peza_date).getFullYear() == new Date().getFullYear();
                return s;
            });
        }, function (err) {
            console.log(err)
        });
    }

    $scope.exportSalesReport = function () {
        $scope.exporting = true;
        var data = $scope.sales.collected.concat($scope.sales.uncollected);
        http.exportSalesReport({sales : data}).then(function (output) {
            $window.location.href = '/uploads/excel/sales/export/' + output.data.filename;
        }, function (err) {
            alert('Something went wrong.\nPlease Try again.');
        })
    }

    $scope.loadReports($scope.filter);
}])