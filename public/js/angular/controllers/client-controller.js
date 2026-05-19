angular.module('clientController', [])
.controller('clientCompanyDetailsController', ['http', '$scope', function (http, $scope) {
    $scope.company = {};
    http.getCompanyDetails().then(function (output) {
        $scope.company = output.data;
    }, function (err) {
        alert("Something went wrong.\nPlease Try again.");
    });

    $scope.company.users = [];
	$scope.company.directories = [];
	$scope.company.documents = [];
	$scope.docTypes = [
		'One-Time',
		'Yearly'
	];

	$scope.saving_document = false;
	$scope.saving_user = false;
	$scope.saving_directory = false;
	$scope.saving_billing_contact = false;

	$scope.taxTypes = [
		{id : 1, text : 'Vatable 12%'},
		{id : 2, text : 'Non-Vatable'},
	];

    $scope.non_vat_types = [
		{id : 1, name : 'PEZA'},
		{id : 2, name : 'CERTIFICATE OF TAX EXEMPT'},
		{id : 3, name : 'BIR 2303'},
	];

	$scope.paymentModes = [
		{id : 1, text : 'Check'},
		{id : 2, text : 'Cash'},
		{id : 3, text : 'Bank Transfer'},
	];

	$scope.billingDeliveries = [
		{id : 1, text : 'Email'},
		{id : 2, text : 'MEI System'},
		{id : 3, text : 'Hand Delivered'},
	];

	$scope.directoryStatus = [
		'Active',
		'Transferred Department',
		'Resign',
	];

	$scope.collection_info = [
		'In-House',
		'3rd Party',
	];

    $scope.convertDate = function (d) {
        var date = new Date(d);
        return date.getTime();
    }

    $scope.viewBilling = function (id) {
		$scope.company2 = angular.copy($scope.company.details);
		$('#modal-billing').modal('show');
	}

	$scope.saveBillingDetails = function () {
		http.saveBillingDetails($scope.company2).then(function (d) {
			http.getCompanyDetails().then(function (output) {
				$scope.company = output.data;
			});
			$('#modal-billing').modal('hide');
		})
	}

	$scope.addDocument = function () {
		$scope.document = {};
		$('#modal-document').modal('show');

	}

	$scope.viewDocumentDetails = function (id) {
		if($scope.document_id == id) {
			$scope.document_id = null;
		}
		else {
			$scope.document_id = id;
		}
	}

	$scope.deleteDocument = function (idx, doc) {
		if(confirm('Are you sure?')) {
			http.deleteCompanyDocument(doc).then(function () {
				$scope.company.documents.splice(idx, 1);
			});
		}
	}

	$scope.saveDocument = function () {
		$scope.saving_document = true;
		var formData = new FormData($('#formDocument')[0]);
		formData.append('company_id', $scope.company.details.id);
		http.saveDocument(formData).then(function (output) {
			$scope.saving_document = false;
			$scope.company.documents.push(output.data.data);
		}, function (err) {
			alert("Something went wrong.\nPlease refresh the page and try again.");
			$scope.saving_document = false;
		})
    }
    
    $scope.removeDirectory = function (idx, dir) {
		if(confirm("Are you sure?")) {
			http.deleteDirectory(dir).then(function (output) {
				if(output.data.status == 'success')  {
					$scope.company.directories.splice(idx, 1);
				}
				else {
					alert(output.data.message);
				}
			}, function (err) {
				alert('Something went wrong.\nPlease try again.');
			})
		}
	}

	$scope.editDirectory = function (idx, dir) {
		$scope.directory = angular.copy(dir);
		$scope.directory.idx = idx;
		$('#modal-directory').modal('show');
	}

	$scope.addDirectory = function () {
		$scope.directory = {};
		$scope.directory.company_id = $scope.company.details.id;
		$('#modal-directory').modal('show');
	}

	$scope.saveDirectory = function () {
		$scope.saving_directory = true;
		if($scope.directory.id === undefined) {
			http.saveDirectory($scope.directory).then(function (output) {
				if(output.data.status == 'success') {
					$scope.company.directories.push(output.data.data);
                    $('#modal-directory').modal('hide');
				}
				else {
					alert(output.data.message);
				}
				$scope.saving_directory = false;
			}, function (error) {
                alert(error.data.message);
				$scope.saving_directory = false;
			});
		}
		else {
			http.updateDirectory($scope.directory).then(function (output) {
				if(output.data.status == 'success') {
					$scope.company.directories[$scope.directory.idx] = output.data.data;
					$('#modal-directory').modal('hide');
				}
				else {
					alert(output.data.message);
				}
				$scope.saving_directory = false;
			}, function (error) {
				$scope.saving_directory = false;
			});
		}
	}

	$scope.viewBillingContactDetails = function (b) {
		if($scope.billing_id == b.id) {
			$scope.billing_id = 0;
		}
		else {
			$scope.billing_id = b.id;
		}
	}

	$scope.editCollectionContact = function (idx, c) {
		$scope.collection = angular.copy(c);
		$scope.collection.idx = idx;
		$('#modal-billing-contact').modal('show');
	}

	$scope.addCollectionContact = function () {
		$scope.collection = {};
		$scope.collection.company_id = $scope.company.details.id;
		$('#modal-billing-contact').modal('show');
	}

	$scope.deleteCollectionContact = function (idx, c) {
		if(confirm("Are you sure?")) {
			http.deleteCollection(c).then(function (output) {
				$scope.company.collections.splice(idx, 1);
			}, function (err) {

			})
		}
	}

	$scope.saveCollectionContact = function () {
		if($scope.collection.id == undefined) {
			$scope.saving_billing_contact = true;
			http.saveCollection($scope.collection).then(function (output) {
				$scope.company.collections.push(output.data.data);
				$scope.saving_billing_contact = false;

				$('#modal-billing-contact').modal('hide');
			}, function (err) {
				$scope.saving_billing_contact = false;
			});
		}
		else {
			$scope.saving_billing_contact = true;
			http.updateCollection($scope.collection).then(function (output) {
				$scope.company.collections[$scope.collection.idx] = output.data.data;
				$scope.saving_billing_contact = false;
				
				$('#modal-billing-contact').modal('hide');
			}, function (err) {
				$scope.saving_billing_contact = false;
			});
		}
    }
    
    $scope.toggleCollectionType = function (type) {
		$scope.collection[type] = ($scope.collection[type] == 0 || $scope.collection[type] == undefined ? 1 : 0);
	}

    
}])
.controller('clientProjectController', ['http', '$scope', function (http, $scope) {
    $scope.projects = [];

    $scope.page = 1;
    $scope.offset = 0;
    $scope.items = 20;

    $scope.request_status = [
        '',
        'On-Process',
        'Approved',
        'Declined',
        'Waiting for Handler'
    ];
    $scope.project_status = [
        '',
        'Waiting for Activation',
        'Activated',
        'Cancelled',
        'On-Hold'
    ];

    $scope.eventDP = {
        opened : false
    };

    $scope.dateOptions = {
        formatYear: 'yy',
        minDate: new Date(),
        startingDay: 1
    };

    $scope.page_items = 10;
    $scope.page = 1;
    $scope.page_offset = 0;

    $scope.Math = window.Math;

    $scope.reloadProjects = function () {
        http.getClientProjects().then(function (output) {
            $scope.projects = output.data.map(function (p) {
                let details_str = '';
                if(p.request_details) {
                    let details = JSON.parse(p.request_details)
                    for(i in details) {
                        if(i != 'category_id' && i != 'eid') {
                            if(i.match(/duration/g)) {
                                details_str += '<div class="form-group"><strong>' + i.toUpperCase().replace(/\_/g, ' ') + '</strong> : ' + details[i] + ' Days</div>';
                            }
                            else {
                                details_str += '<div class="form-group"><strong>' + i.toUpperCase().replace(/\_/g, ' ') + '</strong> : ' + details[i] + '</div>';
                            }
                        }
                    }
                }
                p.request_details = details_str;
                return p;
            });
        }, function (err) {
    
        });
    }

    $scope.openEventDP = function () {
        $scope.eventDP.opened = true;
    }

    $scope.createNewEvent = function (category) {
        $scope.request = {
            category_id : category
        };
        switch(category) {
            case 1:
                http.getEvents({category : 1, status : 'active'}).then(function (output) {
                    $scope.events = [];
                    $scope.events_obj = {};

                    output.data.forEach(function (e) {
                        $scope.events.push(e);
                        $scope.events_obj[e.id] = e;
                    });
                    
                    $('#f2f-modal').modal('show');
                })
                break;
            case 2:
                $scope.request.job_vacancies = [];
                
                $('#exclusive-modal').modal('show');
                // code block
                break;
            case 3:
                $('#special-modal').modal('show');
                // code block
                break;
            case 4:
                $('#other-modal').modal('show');
                // code block
                break;
            case 6:
                http.getVirtualEvents({status : 'active'}).then(function (output) {
                    $scope.virtual_events = output.data.mega;

                    $scope.virtual_events_obj = {};
                    output.data.mega.forEach(function (v) {
                        $scope.virtual_events_obj[v.id] = v;
                    });

                    $scope.package_types = [
                        { id : 1, type : 'Major Sponsor (Package with Job posting, Pre and On the day Career Manager and 6 Recruiter User Access)'},
                        { id : 2, type : 'Minor Sponsor (Package with Job posting, On the Day Career Manager and 4 Recruiter User Access)'},
                        { id : 3, type : 'Exhibitor (Job posting and 2 Recruiter User Access)'}
                    ];

                    console.log($scope.package_types);

                    $('#v-mega-modal').modal('show');
                });
                // code block
                break;
            case 7:
                $('#v-exclusive-modal').modal('show');
                // code block
                break;
            case 8:
                $scope.request.minimum_job_title = 5;
                $scope.request.additional_title = 0;
                $('#featured-modal').modal('show');
                // code block
                break;
            default:
              // code block
        }

    }

    $scope.editRequest = function (r) {
        $scope.request = r;
        switch(r.category_id) {
            case 1:
                http.getEvents({category : 1, status : 'active'}).then(function (output) {
                    $scope.events = [];
                    $scope.events_obj = {};

                    output.data.forEach(function (e) {
                        $scope.events.push(e);
                        $scope.events_obj[e.id] = e;
                    });
                    
                    $('#f2f-modal').modal('show');
                })
                break;
            case 2:
                $scope.request.job_vacancies = [];
                
                $('#exclusive-modal').modal('show');
                // code block
                break;
            case 3:
                $('#special-modal').modal('show');
                // code block
                break;
            case 4:
                $('#other-modal').modal('show');
                // code block
                break;
            case 6:
                $('#v-mega-modal').modal('show');
                // code block
                break;
            case 7:
                $('#v-exclusive-modal').modal('show');
                // code block
                break;
            case 8:
                $scope.request.minimum_job_title = 5;
                $('#featured-modal').modal('show');
                // code block
                break;
            default:
              // code block
        }
    }

    $scope.deleteRequest = function (p) {
        if(confirm("Are you sure?")) {
            http.deleteClientProjects(p.id).then(function (output) {
                $scope.reloadProjects();
            });
        }
    }


    $scope.addJobVacancy = function () {
        $scope.request.job_vacancies.push({});
    }

    $scope.removeVacancy = function (idx) {
        $scope.request.job_vacancies.splice(idx, 1);
    }
    
    $scope.selectEvent = function(id) {
        var event_details = $scope.events_obj[id];
        $scope.request.event_id = event_details.event_id;
        $scope.request.dates = event_details.dates;
        $scope.request.venue = event_details.location;
        $scope.request.time_from = event_details.time_from;
        $scope.request.time_to = event_details.time_to;
        $scope.request.banner = event_details.banner;
    }

    $scope.selectVirtualEvent = function(id) {
        if(id) {
            var event_details = $scope.virtual_events_obj[id];
            $scope.request.event_title = event_details.event_title;
            $scope.request.start_date = new Date(event_details.start_date);
            $scope.request.end_date = new Date(event_details.end_date);
            $scope.request.duration = event_details.duration;
        }
    }

    $scope.setDate = function (name, date) {
        $scope.request[name] = date.toLocaleDateString('en-us');
    }

    $scope.submitRequest = function () {
        console.log($scope.request);
        if($scope.request.category_id == 7) {
            if($scope.request.prefered_hiring_process_during_virtual_event.length > 200) {
                alert("Description cannot exceed 200 characters.\nCurrent character count: " + $scope.request.prefered_hiring_process_during_virtual_event.length);
                return;
            }
        }
        
        if(confirm("Are you sure?")) {
            http.submitClientProjectRequest($scope.request).then(function (output) {
                $scope.reloadProjects();
                $('.modal').modal('hide');
            }, function (err) {
                alert("Something went wrong.\nPlease Try again.");
            });
        }
    }

    $scope.viewRequestDetails = function (d) {
        $scope.details = d;
        $('#details-modal').modal('show');
    }

    $scope.paginate = function (p) {
        $scope.page = $scope.page + p;
        $scope.page_offset = ($scope.page * $scope.page_items) - $scope.page_items;
    }

    $scope.goToFirst = function () {
        $scope.page = 0;
        $scope.page_offset = ($scope.page * $scope.page_items) - $scope.page_items;
    }

    $scope.goToLast = function () {
        $scope.page = Math.ceil($scope.projects.length / $scope.page_items);
        $scope.page_offset = ($scope.page * $scope.page_items) - $scope.page_items;
    }

    $scope.openQuotationModal = function (p) {
        $scope.quotation = {
            id : p.quotation_id,
            project_id : p.id,
            quotation_number : p.quotation_number
        };
        $('#modalQuotation').modal('show');
    }

    $scope.viewQuotationFile = function (p) {
        $scope.quotation = {
            id : p.quotation_id,
            project_id : p.id,
            signed_quotation : p.signed_quotation,
            quotation_number : p.quotation_number
        };

        var quotation_path = '/uploads/projects/'+ p.id +'/quotation/' + p.signed_quotation;
        document.getElementById('i-preview').src = quotation_path;

        $('#modalQuotation').modal('show');
        
    }

    $scope.chooseFile = function() {
        $('#quotation-file').click();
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
                $scope.reloadProjects();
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

    $scope.reloadProjects();
}])
.controller('projectSummaryController', ['http', '$scope', function (http, $scope) {
    $scope.projects = [];
    $scope.company = {};
    $scope.project_status = {
        1 : 'Waiting for Activation',
        2 : 'Activated',
        3 : 'Cancelled',
        4 : 'On-Hold'
    };
    
    $scope.reloadProjects = function () {
        http.getProjectSummary().then(function (output) {
            var response = output.data;
    
            $scope.projects = response.projects.map(function (p) {
                if(p.soa_date) {
                    p.soa_date = new Date(p.soa_date).toLocaleDateString('en-us');
                }
                if(p.soa_due_date) {
                    p.soa_due_date = new Date(p.soa_due_date).toLocaleDateString('en-us');
                }
                return p;
            });
            $scope.company = response.company;
        })
    }

    $scope.showSOAModal = function (p) {
        $scope.soa = {
            id : p.soa_id,
            soa_number : p.soa_number,
            file : undefined
        };

        $('#modalSOA').modal('show');
    }

    $scope.chooseFile = function() {
        $('#soa-file').click();
    }

    $scope.$watch('soa.file', function (s) {
        if(s != undefined) {
            $scope.soa.filename = s.name;
            
            var reader = new FileReader();
            reader.addEventListener("load", function () {
                document.getElementById('i-preview').src = reader.result;
            }, false);

            reader.readAsDataURL(s);
        }
    });

    $scope.submitSignedSOA = function () {
        var data = new FormData();
        data.append('id', $scope.soa.id);
        data.append('file', $scope.soa.file);
        data.append('filename', $scope.soa.filename);
        data.append('soa_number', $scope.soa.soa_number);
        http.submitSignedSOA(data, $scope.soa.id).then(function (output) {
            var response = output.data;
            if(response.status == 'success') {
                $scope.reloadProjects();
                $('#modalSOA').modal('hide');
            }
            else {
                alert(response.message);
            }
        })
    }

    $scope.reloadProjects();
}])
.controller('featuredController', ['http', '$scope', function (http, $scope) {
    $scope.details = {};
    $scope.job_vacancies = [];
    $scope.subscription = {};
    $scope.v_page = 1;
    $scope.v_offset = 0;
    $scope.v_items = 5;
    $scope.status = 'active';

    $scope.request_status = [
        {id : 0, name : 'Waiting for Handler'},
        {id : 1, name : 'Waiting for Approval'},
        {id : 2, name : 'Approved'},
        {id : 3, name : 'Declined'},
    ];

    $scope.project_status = [
        {},
        {id : 1, name : 'Waiting for Activation'},
        {id : 2, name : 'Activated'},
        {id : 3, name : 'Cancelled'},
        {id : 4, name : 'On-Hold'},
    ];

    ClassicEditor
        .create( document.querySelector('#editor1') )
        .then( editor => {
            $scope.editor1 = editor;
        })
        .catch( error => {
            console.error( error );
        }
    );

    ClassicEditor
        .create( document.querySelector('#editor2') )
        .then( editor => {
            $scope.editor2 = editor;
        })
        .catch( error => {
            console.error( error );
        }
    );

    ClassicEditor
        .create( document.querySelector('#editor3') )
        .then( editor => {
            $scope.editor3 = editor;
        })
        .catch( error => {
            console.error( error );
        }
    );

    $scope.loadDetails = function() {
        http.getFeaturedCompanyDetails().then(function (response) {
            $scope.details = response.data;
            $scope.job_vacancies = response.data.featured_vacancies;
            $scope.projects = response.data.projects;
        }, function (err) {
    
        });
    }

    $scope.loadDetailsByStatus = function (s) {
        http.getFeaturedCompanyDetailsByStatus(s).then(function (output) {
            $scope.job_vacancies = output.data;
            $scope.status = s;
        }, function (err) {
            alert("Something went wrong.\nPlease Try again.")
        });
    } 

    $scope.addRecord = function () {
        
        $scope.vacancy = {
            id : 0,
            company_id : $scope.details.company.id
        };

        
        if($scope.projects.length > 0) {
            $scope.project = $scope.projects[0];
        }

        $scope.editor1.setData('');
        $scope.editor2.setData('');
        $('#modalJobVacancy').modal('show');
    }

    $scope.editRecord = function (v) {
        $scope.vacancy = angular.copy(v);   
        $scope.editor1.setData(v.job_description);
        $scope.editor2.setData(v.qualifications);
        $scope.editor3.setData(v.compensation);
        $('#modalJobVacancy').modal('show');
    }

    $scope.deleteRecord = function (v) {
        if(confirm("Are you sure?")) {
            http.deleteJobInfo(v).then(function (output) {
                $scope.loadDetails();
            })
        }
    }

    $scope.submitJobInfo = function () {
        $scope.vacancy.job_description = $scope.editor1.getData();
        $scope.vacancy.qualifications = $scope.editor2.getData();
        $scope.vacancy.compensation = $scope.editor3.getData();
        $scope.vacancy.project_id = $scope.project.id;
        
        http.saveJobInfo($scope.vacancy).then(function(output) {
            $scope.loadDetails();
            $('#modalJobVacancy').modal('hide');
        }, function (err) {
            alert(err.data.message);
        })
    }

    $scope.viewQualifications = function (j) {
        $scope.job_details = angular.copy(j);

        $('#qualifications-modal').modal('show');
    }

    $scope.viewDescription = function(j) {
        $scope.job_details = angular.copy(j);
        $('#description-modal').modal('show');
    }

    $scope.viewCompensation = function(j) {
        $scope.job_details = angular.copy(j);
        $('#compensation-modal').modal('show');
    }

    $scope.paginate = function (p) {
        $scope.v_page = $scope.v_page + p;
    }

    $scope.goToFirst = function () {
        $scope.v_page = 0;
    }

    $scope.goToLast = function () {

    }

    $scope.convertToDate = function (date) {
        return new Date(date).getTime();
    }

    $scope.loadDetails();
}])
.controller('featuredApplicantsController', ['$scope', '$http', function($scope, $http) {
    $http({
        url : '/api/featured-applicants',
        method : 'GET'
    }).then(function (output) {
        $scope.applicants = output.data;
    }, function(err) {
        alert("Something went wrong\nPlease Try Again.")
    });

    $scope.converToDate = function(date) {
        var d = new Date(date);
        return d.getTime();
    }

    $scope.viewRemarks = function (idx, a) {
        $scope.applicant = angular.copy(a);
        $scope.applicant.idx = idx;
        $('#modal-applicant-details').modal('show');
    }

    $scope.saveRemarks = function () {
        $http({
            url : '/api/featured-companies/applicants/' + $scope.applicant.application_id,
            method : 'PUT',
            data : {remarks : $scope.applicant.remarks}
        }).then(function (output) {
            $scope.applicants[$scope.applicant.idx].remarks = output.data.remarks;
            $('#modal-applicant-details').modal('hide');
        })
    }
}])