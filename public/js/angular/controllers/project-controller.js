angular.module('projectController', [])
.controller('projectListController', ['$scope', 'http', function ($scope, http) {
    $scope.project_requests = [];
    $scope.activated_projects = [];
    $scope.company = {};

    $scope.active_tab = 'requests';
    $scope.search = {
        approved : {},
        activated : {},
        collected : {},
        soa_created : {},
        cancelled : {},
        all : {}
    }
    $scope.pageObj = {
        request : {
            page : 1, offset : 0
        },
        approved : {
            page : 1, offset : 0
        },
        activated : {
            page : 1, offset : 0
        },
        soa_created : {
            page : 1, offset : 0
        },
        collected : {
            page : 1, offset : 0
        },
        cancelled : {
            page : 1, offset : 0
        },
        all : {
            page : 1, offset : 0
        }
    };
    $scope.items = 20;

    $scope.Math = window.Math;
    $scope.paginate = function (type, step) {
        $scope.pageObj[type].page = $scope.pageObj[type].page + step;
        $scope.pageObj[type].offset = ($scope.pageObj[type].page * $scope.items) - $scope.items;
    }

    $scope.goToPage = function (type, page) {
        $scope.pageObj[type].page = page;
        $scope.pageObj[type].offset = ($scope.pageObj[type].page * $scope.items) - $scope.items;
    }


    $scope.status = {
        'request' : [
            {id : '', status : 'All'},
            {id : 1, status : 'On-Process'},
            {id : 2, status : 'Approved'},
            {id : 3, status : 'Declined'},
            {id : 4, status : 'Waiting for Handler'},
        ],
        'project' : [
            {id : '', status : 'All'},
            {id : 1, status : 'Waiting for Activation', badge : 'bg-yellow'},
            {id : 2, status : 'Activated', badge : 'bg-green'},
            {id : 3, status : 'Cancelled', badge : 'bg-red'},
            {id : 4, status : 'On-Hold', badge : 'bg-gray'}
        ],
        'quotation' : [
            {id : '', status : 'All'},
            {id : 1, status : 'Waiting for Approval', icon : 'fa-clock-o', button : 'btn-warning', badge : 'bg-yellow'},
            {id : 2, status : 'Approved', icon : 'fa-check', button : 'btn-success', badge : 'bg-green'},
            {id : 3, status : 'For Revision', icon : 'fa-refresh', button : 'btn-danger', badge : 'bg-red'},
        ]
    };

    $scope.approval_status = [
        '', 'Waiting for Approval', 'Approved', 'For Revision'
    ];

    $scope.categories = [
        // {id : '', name : 'ALL'},
        // {id : 1, name : 'F2F MEGA JOB FAIR'},
        // {id : 2, name : 'EXCLUSIVE CAREER FAIRS'},
        // {id : 3, name : 'SPECIAL EVENTS'},
        // {id : 4, name : 'OTHERS'},
        // {id : 5, name : 'ADS'},
        // {id : 6, name : 'VIRTUAL EVENTS MEGA'},
        // {id : 7, name : 'VIRTUAL EVENTS EXCLUSIVE'},
        // {id : 8, name : 'FEATURED'},
        {id : '', name : 'ALL'},
        {id : 6, name : 'MEGA JOB FAIR'},
        {id : 7, name : 'EXCLUSIVE JOB FAIR'},
        {id : 8, name : 'FEATURED'},
        {id : 3, name : 'SPECIAL EVENTS'},
        {id : 4, name : 'OTHERS'}
    ];

    $scope.request_status_list = [
        {id : 0, status : 'All'},
        {id : 1, status : 'On-Process'},
        {id : 2, status : 'Approved'},
        {id : 3, status : 'Declined'},
        {id : 4, status : 'Waiting for Handler'},
    ];

    // $scope.search = {
    //     request_status : '',
    // }

    $scope.date = new Date();

    $scope.date_options = {
        minDate : new Date(),
        showWeeks : false
    }
    $scope.request_details = null;

    $scope.code = {};
    $scope.editor = {};

    ClassicEditor
        .create( document.querySelector('.ng-editor'))
        .then( editor => {
            $scope.editor = editor;
        })
        .catch( error => {
            console.error( error );
    });

    $scope.searchByFCode = function (fcode) {
        if($scope.search.collected.fcode == fcode) {
            $scope.search.collected.fcode = '';
        }
        else {
            $scope.search.collected.fcode = fcode;
        }
    }

    $scope.viewProjectRequests = function () {
        $scope.active_tab = 'requests';
        http.getProjectRequests().then(function (output) {
            var result = output.data;
            $scope.project_requests = result.data.map(function (d) {
                d.created_at = new Date(d.created_at).getTime();
                return d;
            });
        }, function(err) {
            console.log(err);
        })
    }

    $scope.viewApprovedProjects = function () {
        $scope.active_tab = 'approved';
        http.getApproveProjects().then(function (output) {
            var result = output.data;
            $scope.approved_projects = result.data.map(function (d) {
                d.created_at = new Date(d.created_at).getTime();
                d.request_date = new Date(d.request_date).getTime();
                return d;
            });
        }, function(err) {
            console.log(err);
        })
    }

    $scope.viewCancelledProjects = function () {
        $scope.active_tab = 'cancelled';
        http.getCancelledProjects().then(function (output) {
            var result = output.data;
            $scope.cancelled_projects = result.data.map(function (d) {
                d.created_at = new Date(d.created_at).getTime();
                d.request_date = new Date(d.request_date).getTime();
                return d;
            });
        }, function(err) {
            console.log(err);
        })
    }
    
    $scope.viewActivatedProjects = function () {
        $scope.active_tab = 'activated';
        http.getActivatedProjects().then(function (output) {
            var result = output.data;
            $scope.activated_projects = result.data.map(function (d) {
                d.created_at = new Date(d.created_at).getTime();
                return d;
            });
        }, function(err) {
            console.log(err);
        })
    }
    $scope.viewProjectsWithSoa = function () {
        $scope.active_tab = 'with-soa';
        http.getProjectsWithSoa().then(function (output) {
            var result = output.data;
            $scope.projects = result.data.map(function (d) {
                d.created_at = new Date(d.created_at).getTime();
                return d;
            });
        }, function(err) {
            console.log(err);
        })
    }

    $scope.viewProjectsWithCollection = function () {
        $scope.active_tab = 'with-collection';
        http.getProjectsWithCollection().then(function (output) {
            var result = output.data;
            $scope.projects = result.data.map(function (d) {
                d.created_at = new Date(d.created_at).getTime();
                return d;
            });
        }, function(err) {
            console.log(err);
        })
    }

    $scope.viewAllProjects = function () {
        $scope.active_tab = 'all';
        http.getAllProjects().then(function (output) {
            var result = output.data;
            $scope.all_projects = result.data.map(function (d) {
                d.created_at = new Date(d.created_at).getTime();
                return d;
            });
        }, function(err) {
            console.log(err);
        })
    }

    $scope.viewRequestDetails = function (details) {
        $scope.request_details = '';
        details = JSON.parse(details);
        for(i in details) {
            if(i != 'category_id') {
                var value = details[i];
                if(i.match(/date/g)) {
                    value = new Date(details[i]).toDateString()
                }
                $scope.request_details += '<p><strong>' + i.replace(/\_/g, ' ').toUpperCase() + '</strong> : ' + value + '</p>';
            }
        }

        $('#modalRequestDetails').modal('show');
    }

    $scope.acceptProject = function (p) {
        if(confirm("Are you sure you want to ACCEPT this project request?")) {
            http.acceptProject(p).then(function (output) {
                $scope.viewProjectRequests();
            }, function (err) {
                alert('Something went wrong.\nPlease Try again.');
            });
        }
    }

    $scope.approveProject = function (p) {
        if(confirm("Are you sure you want to APPROVE this project request?")) {
            http.approveProject(p).then(function (output) {
                $scope.viewProjectRequests();
            }, function (err) {
                alert('Something went wrong.\nPlease Try again.');
            });
        }
    }

    $scope.declineProject = function(p) {
        if(confirm("Are you sure you want to APPROVE this project request?")) {
            http.declineProject(p).then(function (output) {
                $scope.viewProjectRequests();
            }, function (err) {
                alert('Something went wrong.\nPlease Try again.');
            });
        }
    }

    $scope.updateProjectStatus = function (p, status) {
        if(confirm("Are you sure?")) {
            http.updateProjectStatus(p, status).then(function (output) {
                var response = output.data;
                if(response.status == 'success') {
                    $scope.viewApprovedProjects();
                }
            }, function (err) {
                console.log(err);
            })
        }
    }

    $scope.showCodeGenerator = function (p) {
        $scope.billers = [];
        $scope.project_info = {
            project_id : p.id,
            category : p.category,
            category_id : p.category_id,
            company_name : p.company_name,
            quotation_status : p.quotation_status,
            quotation_number : p.quotation_number,
            quotation_date : p.quotation_date,
            handler_name : p.handler_name,
            event : {},
            generated_code : p.generated_code,
            package_type : p.package_type,
            particulars : p.info_particulars ? p.info_particulars : p.particulars,
            project_request_accomplishment : p.project_request_accomplishment,
            authorized_biller_id : p.authorized_biller_id,
            allow_edit : p.allow_edit,
            subtotal : parseFloat(p.quotation_subtotal),
            tax : parseFloat(p.quotation_tax),
            total : parseFloat(p.quotation_total)
        };

        http.loadCollectionContacts(p.company_id, {billed_to : 1}).then(function (output) {
            $scope.billers = output.data;
            $scope.project_info.bill_to = p.code_billed_to;
        }, function (err) {

        });
        
        var date = new Date();
        var code = date.getFullYear() + '-' + (p.id / 1000000).toFixed(6);
        $scope.project_info.generated_code = code.toString().replace('.', '');
        
        if(p.category_id == 1) {
            $scope.package_types = [
                {id : 1, name : 'Major Sponsor'},
                {id : 2, name : 'Minor Sponsor'},
                {id : 3, name : 'Exhibitor'},
            ];
            $scope.events = {};
            http.getEvents({category : p.category_id}).then(function (output) {
                output.data.forEach(function (d) {
                    $scope.events[d.id] = d;
                });

                if(p.event_id) {
                    $scope.project_info.event = $scope.events[p.event_id];
                    $scope.project_info.event_id = p.event_id;
                }
            });

            $('#modalCode1').modal('show');

        }
        else if(p.category_id == 2) {
            $scope.events = {};
            http.getEvents({category : p.category_id}).then(function (output) {
                output.data.forEach(function (d) {
                    $scope.events[d.id] = d;
                });

                if(p.event_id) {
                    $scope.project_info.event = $scope.events[p.event_id];
                    $scope.project_info.event_id = p.event_id;
                }
            });

            $('#modalCode2').modal('show');
        }

        else if(p.category_id == 3) {
            $scope.package_types = [
                {id : 1, name : 'Major Sponsor'},
                {id : 2, name : 'Event Partner'},
                {id : 3, name : 'Exhibitor'},
            ];
            $scope.events = {};
            http.getEvents({category : p.category_id}).then(function (output) {
                output.data.forEach(function (d) {
                    $scope.events[d.id] = d;
                });
                console.log(p);
                if(p.event_id) {
                    $scope.project_info.event = $scope.events[p.event_id];
                    $scope.project_info.event_id = p.event_id;
                }
            });

            $('#modalCode3').modal('show');
        }

        else if(p.category_id == 4) {
            $scope.project_info.request_type = p.request_type;
            $scope.request_types = [
                'Venue Rental',
                'Van Rental',
                'Various Projects',
                'Event Promoter Request',
                'Passthrough Request',
                'Call Out Project',
                'PS Request',
                'Cre8tives',
                'Endorsement'
            ];
            $('#modalCode4').modal('show');
        }
        else if(p.category_id == 6) {
            $scope.package_types = [
                {id : 1, name : 'Major Sponsor'},
                {id : 2, name : 'Minor Sponsor'},
                {id : 3, name : 'Exhibitor'},
            ];
            $scope.project_info.event_id = 0;
            http.getVirtualEvents('mega').then(function (output) {
                $scope.project_info.request_type = p.request_type;
                $scope.virtual_events = output.data.mega;

                $scope.virtual_event_details = {};
                output.data.mega.forEach(function(e) {
                    $scope.virtual_event_details[e.id] = e;
                });

                $scope.project_info.event_id = p.event_id;

                $('#modalCode6').modal('show');
            }, function (err) {
                alert("Unable to load virtual Events.");
            })
        }
        else if(p.category_id == 7) {
            $scope.project_info.subscription_start = p.subscription_start;
            $scope.project_info.subscription_end = p.subscription_end;
            $('#modalCode7').modal('show');
        }
        else if(p.category_id == 8) {
            var request = JSON.parse(p.request_details);
            var subscription_start = new Date(p.subscription_start);
            var subscription_end = new Date(p.subscription_end);

            $scope.project_info.allowed_titles = p.allowed_titles;
            $scope.project_info.additional_title = p.additional_title;
            $scope.project_info.subscription_duration = p.subscription_duration;
            $scope.project_info.subscription_start = subscription_start;
            $scope.project_info.subscription_end = subscription_end;
            // if(p.info_id) {
            //     var subscription_start = new Date(p.subscription_start);
            //     var subscription_end = new Date(p.subscription_end);

            //     $scope.project_info.allowed_titles = p.allowed_titles;
            //     $scope.project_info.additional_title = p.additional_title;
            //     $scope.project_info.subscription_duration = p.subscription_duration;
            //     $scope.project_info.subscription_start = subscription_start;
            //     $scope.project_info.subscription_end = subscription_end;
            // }
            // else {
            //     var subscription_start = new Date();
            //     var subscription_end = new Date().setDate(subscription_start.getDate() + 5);
            //     subscription_end = new Date(subscription_end);

            //     $scope.project_info.allowed_titles = request.minimum_job_title;
            //     $scope.project_info.additional_title = request.additional_title;
            //     $scope.project_info.subscription_duration = request.duration;
            //     $scope.project_info.subscription_start = subscription_start;
            //     $scope.project_info.subscription_end = subscription_end;
            // }
            
            $('#modalCode8').modal('show');
        }
    }

    $scope.$watch('project_info.event_id', function (event_id) {
        if(event_id) {
        }
    });

    $scope.viewParticulars = function (p) {
        $scope.editor.setData(p);
        $('#modalParticulars').modal('show');
    }

    $scope.updateParticulars = function (p) {
        $scope.project_info.particulars = $scope.editor.getData();
        $('#modalParticulars').modal('hide');
    }

    $scope.changeSubscriptionEnd = function (s, d) {
        var start = angular.copy(s)
        $scope.project_info.subscription_end = new Date(start.setDate(start.getDate() + parseInt(d)));
    }

    $scope.getEventDetails = function (id) {
        $scope.project_info.event = $scope.events[id];
    }
    
    $scope.showCalendar = function (type) {
        $scope.date_type = type;
        $('#modalCalendar').modal('show');
    }

    $scope.setDate = function (dt) {
        var date = new Date(dt);
        if($scope.date_type == 'from') {
            $scope.project_info.subscription_start = dt.toLocaleDateString('en-us');
        }
        else {
            $scope.project_info.subscription_end = dt.toLocaleDateString('en-us');
        }

        var start = new Date($scope.project_info.subscription_start);
        var end = new Date($scope.project_info.subscription_end);
        var total_ms = end.getTime() - start.getTime();
        var total = Math.round(total_ms / 1000) / 60 / 60 / 24;

        $scope.project_info.subscription_duration = total;
        
        $('#modalCalendar').modal('hide');
    }

    $scope.submitCode = function () {
        $scope.loading = true;
        http.generateCode($scope.project_info).then(function (output) {
            var response = output.data;
            $scope.loading = false;

            $scope.viewApprovedProjects();
            $scope.viewActivatedProjects();

            $('#modalCode' + $scope.project_info.category_id).modal('hide');
        }, function(err) {
            $scope.loading = false;
        })
    }

    $scope.exportToExcel = function(type) {
        http.exportProjects(type).then(function(output) {
            window.location.href = '/uploads/excel/projects/' + output.data.filename;
        }, function (err) {
            alert('Something went wrong.\nPlease Try again.');
        });
    }

    $scope.resetQuotation = function (number) {
        if(confirm("Are you sure you want to reset quotation " + number + "\nNote: This action cannot be undone.")) {
            http.resetQotation(number).then(function (output) {
                alert("Quotation has been reset.");
                if($scope.active_tab == 'requests') {
                    $scope.viewProjectRequests();
                }
                else if($scope.active_tab == 'approved') {
                    $scope.viewActivatedProjects();
                }
                else if($scope.active_tab == 'activated') {
                    $scope.viewActivatedProjects();
                }
                else if($scope.active_tab == 'with-soa') {
                    $scope.viewProjectsWithSoa();
                }
                else if($scope.active_tab == 'with-collection') {
                    $scope.viewProjectsWithCollection();
                }
            })
        }
    }

    $scope.deleteSOA = function (id, number) {
        if(confirm("Are you sure you want to reset SOA " + number + "\nNote: This action cannot be undone.")) {
            http.resetSOA(id).then(function (output) {
                alert("SOA has been reset.");

                if($scope.active_tab == 'requests') {
                    $scope.viewProjectRequests();
                }
                else if($scope.active_tab == 'approved') {
                    $scope.viewActivatedProjects();
                }
                else if($scope.active_tab == 'activated') {
                    $scope.viewActivatedProjects();
                }
                else if($scope.active_tab == 'with-soa') {
                    $scope.viewProjectsWithSoa();
                }
                else if($scope.active_tab == 'with-collection') {
                    $scope.viewProjectsWithCollection();
                }
            })
        }
    }

    $scope.chooseFile = function() {
        $('#signed-quotation-file').click();
    }

    $scope.openQuotationModal = function (p, type) {
        $scope.quotation = {
            id : p.quotation_id,
            project_id : p.id,
            quotation_number : p.quotation_number,
            type : type
        };
        $('#modalQuotation').modal('show');
    }

    $scope.submitSignedQuotation = function () {
        var data = new FormData();
        data.append('id', $scope.quotation.id);
        data.append('project_id', $scope.quotation.project_id);
        data.append('file', $scope.quotation.file);
        data.append('filename', $scope.quotation.file_name);
        data.append('quotation_number', $scope.quotation.quotation_number);
        http.submitSignedQuotation(data, $scope.quotation.id).then(function (output) {
            var response = output.data;
            if(response.status == 'success') {
                $('#modalQuotation').modal('hide');
                if($scope.quotation.type == 'approved') {
                    $scope.viewApprovedProjects();
                }
                else {
                    $scope.viewActivatedProjects();
                }
            }
            else {
                alert(response.message);
            }
        })
    }

    $scope.$watch('quotation.file', function (q) {
        if(q != undefined) {
            $scope.quotation.filename = q.name;
            
            var reader = new FileReader();
            reader.addEventListener("load", function () {
                document.getElementById('i-preview').src = reader.result;
            }, false);

            reader.readAsDataURL(q);
        }
    });

    $scope.viewProjectRequests();

}]);