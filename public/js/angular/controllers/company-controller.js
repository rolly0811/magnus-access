angular.module('companyController', [])
.controller('companyListController', ['$scope', 'http', function ($scope, http) {
	$scope.companies = [];
	$scope.page = 1;
	$scope.offset = 0;
	$scope.length = 15;
	$scope.total_pages = 0;
	
	$scope.Math = window.Math;
	$scope.deleteCompany = function(c) {
		if(confirm("Are you sure?")) {
			http.deleteCompany(c).then(function (output) {
				$scope.loadCompanies();
			}, function (err) {
				alert("Something went wrong.\nPlease Try again.");
			})
		}
	}

	$scope.loadCompanies = function () {
		http.getCompanies().then(function (c) {
			result = c.data;
			$scope.companies = result.data.map(function (d) {
				var created_at = new Date(d.created_at);
				d.created_at = created_at.getTime();
				return d;
			});
	
			$scope.total_pages = Math.ceil($scope.companies.length / $scope.length);
		});
	}

	$scope.paginate = function (p) {
		$scope.page = $scope.page + p;
		$scope.offset = ($scope.page * $scope.length) - $scope.length;
	}

	$scope.goToFirst = function () {
		$scope.page = 1;
		$scope.offset = 0;
	}

	$scope.goToLast = function () {
		$scope.page = $scope.total_pages;
		$scope.offset = ($scope.length * $scope.page) - $scope.length;
	}

	$scope.loadCompanies();
}])
.controller('companyAddController', ['$scope', 'http', function ($scope, http) {
	$scope.address_options = {};
	$scope.company = {};
	$scope.saving = false;
	$scope.non_vat_types = [
		{id : 1, name : 'PEZA'},
		{id : 2, name : 'CERTIFICATE OF TAX EXEMPT'},
		{id : 3, name : 'BIR 2303'},
	];

	$scope.company.non_vat_type = 1;
	$scope.company.industry_id = 1;

	http.getAddressOptions().then(function (output) {
		$scope.address_options = output.data;
		$scope.address_options.countries.map(function (c) {
			c.country_description = c.country_name + ' (' + c.country_code + ')';
			return c;
		});

		$scope.company.office_country = 'PH';

		$scope.industries = output.data.industries;
	});

	ClassicEditor
        .create( document.querySelector('.ng-editor') )
        .then( editor => {
            $scope.editor = editor;
        })
        .catch( error => {
            console.error( error );
	});

	$scope.saveCompany = function () {
		$scope.saving = true;
		var formData = new FormData();
		formData.append('logo', $scope.logo);
		formData.append('company_profile', $scope.editor.getData());
		for(i in $scope.company) {
			formData.append(i, $scope.company[i]);
		}

		http.saveCompany(formData).then(function (output) {
			$scope.saving = false;

			window.location.href="/companies/details?id=" + output.data.id;
		}, function (err) {
			alert("Something went wrong.\nPlease Try again");
			window.location.reload();
		});
	}

	$scope.resetCertificate = function () {
		$scope.company.certificate_issue_date = null;
		$scope.company.certificate_exp_date = null;
	}

	$scope.$watch('company.certificate_issue_date', function (date) {
		if(date) {
			if($scope.company.non_vat_type == 1) {
				var exp_date = date.getFullYear() + '-12-31';
			}
			else if($scope.company.non_vat_type == 2) {
				var exp_date = date.setDate(date.getDate() + 1095);
			}
			$scope.company.certificate_exp_date = new Date(exp_date);
		}
	})
}])
.controller('companyEditController', ['$scope', 'http', '$location', function ($scope, http, $location) {
	var path = $location.path().split('/');
	var id = path[path.length  - 1];
	$scope.address_options = {};
	$scope.company = {};
	$scope.saving = false;
	$scope.non_vat_types = [
		{id : 1, name : 'PEZA'},
		{id : 2, name : 'CERTIFICATE OF TAX EXEMPT'},
		{id : 3, name : 'BIR 2303'},
	];

	$scope.tax_types = [
		{id : 1, name : 'Vatable 12%'},
		{id : 2, name : 'Non-Vatable'},
	];


	$scope.company.non_vat_type = 1;

	http.getAddressOptions().then(function (output) {
		$scope.industries = output.data.industries;
		$scope.address_options = output.data;
		$scope.address_options.countries.map(function (c) {
			c.country_description = c.country_name + ' (' + c.country_code + ')';
			return c;
		});

		http.getCompanyDetails(id).then(function (output) {
			$scope.company = output.data.details;
			$scope.company.certificate_issue_date = new Date(output.data.details.certificate_issue_date);
			$scope.company.certificate_exp_date = new Date(output.data.details.certificate_exp_date);

			console.log($scope.company);
			$scope.editor.setData($scope.company.company_profile);
		}, function (err) {
	
		})
	});

	ClassicEditor
		.create( document.querySelector('.ng-editor') )
		.then( editor => {
			$scope.editor = editor;
		})
		.catch( error => {
			console.error( error );
	});

	$scope.saveCompany = function () {
		$scope.saving = true;
		var formData = new FormData();
		formData.append('logo', $scope.logo);
		for(i in $scope.company) {
			if(i == 'certificate_issue_date' || i == 'certificate_exp_date') {
				formData.append(i, $scope.company[i].toLocaleDateString('en-us'));
			}
			else {
				if(i == 'company_profile') {
					formData.append('company_profile', $scope.editor.getData());
				}
				else {
					formData.append(i, $scope.company[i]);
				}
			}
		}

		http.saveCompany(formData).then(function (output) {
			$scope.saving = false;

			window.location.href="/companies/details?id=" + output.data.id;
		}, function (err) {
			alert("Something went wrong.\nPlease Try again");
			window.location.reload();
		});
	}

	$scope.$watch('company.certificate_issue_date', function (d) {
		var date = angular.copy(d);
		if(date) {
			if($scope.company.non_vat_type == 1) {
				var exp_date = date.getFullYear() + '-12-31';
			}
			else if($scope.company.non_vat_type == 2) {
				var exp_date = date.setDate(date.getDate() + 1095);
			}
			$scope.company.certificate_exp_date = new Date(exp_date);
		}
	})
}])
.controller('companyDetailsController', ['$scope', 'http', '$location', function ($scope, http, $location) {
	$scope.company = {};
	$scope.company.users = [];
	$scope.company.directories = [];
	$scope.company.documents = [];
	$scope.docTypes = [
		'One-Time',
		'Yearly'
	];

	$scope.Math = window.Math;
	$scope.tPage = 1;

	$scope.saving_document = false;
	$scope.saving_user = false;
	$scope.saving_directory = false;
	$scope.saving_billing_contact = false;

	$scope.taxTypes = [
		{id : 1, text : 'Vatable 12%'},
		{id : 2, text : 'Non-Vatable'}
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

	http.getCompanyDetails($location.search().id).then(function (output) {
		$scope.company = output.data;
	});

	$scope.convertDate = function (d) {
		var date = new Date(d);
		return date.getTime();
	}

	$scope.$watch('company2.certificate_issue_date_obj', function (d) {
		if(d) {
			$scope.company2.certificate_issue_date = new Date(d).toLocaleDateString('en-us');
			if($scope.company2.non_vat_type == 1) {
				$scope.company2.certificate_exp_date = '12/31/' + $scope.company2.certificate_issue_date_obj.getFullYear();
			}
			else if($scope.company2.non_vat_type == 2) {
				var issue_date = angular.copy($scope.company2.certificate_issue_date_obj);
				var year = issue_date.getFullYear() + 3;
				var date = issue_date.setFullYear(year);
				$scope.company2.certificate_exp_date = new Date(date).toLocaleDateString('en-us');
			}
			else {
				$scope.company2.certificate_exp_date = null;
			}
		}
	});

	$scope.viewBilling = function (id) {
		$scope.company2 = angular.copy($scope.company.details);
		$scope.company2.certificate_issue_date_obj = new Date($scope.company.details.certificate_issue_date);
		console.log($scope.company2);
		$('#modal-billing').modal('show');
	}

	$scope.saveBillingDetails = function () {
		http.saveBillingDetails($scope.company2).then(function (d) {
			http.getCompanyDetails($location.search().id).then(function (output) {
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
			$('#modal-document').modal('hide');
		}, function (err) {
			alert("Something went wrong.\nPlease refresh the page and try again.");
			$scope.saving_document = false;
		})
	}

	$scope.addUser = function () {
		$scope.user = {};
		$scope.user.company_id = $scope.company.details.id;
		$('#modal-user').modal('show');
	}

	$scope.editUser = function (idx, u) {
		$scope.user = angular.copy(u);
		$scope.user.idx = idx;
		$('#modal-user').modal('show');
	}

	$scope.sendResetPassword = function (u) {
		if(confirm("Are you sure you want to reset the password of this user?")) {
			http.sendResetPassword(u.user_id).then(function(output) {
				var response = output.data;
				$scope.password_reset = {
					link : 'https://access.magnusjobfair.com/account/reset/' + u.user_id
				};
				
				$('#modal-resetpassword').modal('show');
			}, function(err) {
				alert("Something went wrong.\nPlease Try Again.");
			})
		}
	}

	$scope.removeUser = function (idx, u) {
		if(confirm("Are you sure?")) {
			http.deleteUser(u).then(function(output) {
				if(output.data.status == 'success') {
					$scope.company.users.splice(idx, 1);
				}
				else {
					alert(output.data.message);
				}
			})
		}
	}

	$scope.saveUser = function () {
		$scope.saving_user = true;
		if($scope.user.id === undefined) {
			http.saveUser($scope.user).then(function (output) {
				$scope.company.users.push(output.data.data);
				$scope.saving_user = false;
				$('#modal-user').modal('hide');
			}, function (err) {
				alert('Something went wrong.\nPlease try again.');
				$scope.saving_user = false;
			});
		}
		else {
			http.updateUser($scope.user).then(function (output) {
				$scope.company.users[$scope.user.idx] = output.data.data;
				$scope.saving_user = false;
				$('#modal-user').modal('hide');
			}, function (err) {
				$scope.saving_user = false;
			});
		}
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

	$scope.deactivateDirectory = function (idx, id) {
		if(confirm("Are you sure you want to deactivate this account?")) {
			http.deactivateDirectory(id).then(function (output) {
				$scope.company.directories[idx].status = 'Deactivated';
			}, function (err) {
				alert("Something went wrong.\nPlease Try Again.");
			})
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
		$scope.collection.collection_info = 'In-House';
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

	$scope.addHandlerTransaction = function () {
		$scope.handler_transaction = {};
		$scope.handler_transaction.company_id = $scope.company.details.id;
		$('#modal-handler-transaction').modal('show');
	}

	$scope.editHandlerTransaction = function (idx, transaction) {
		$scope.handler_transaction = angular.copy(transaction);
		$scope.handler_transaction.idx = idx;
		$('#modal-handler-transaction').modal('show');
	}

	$scope.saveHandlerTransaction = function () {
		if($scope.handler_transaction.id == undefined) {
			http.saveHandlerTransaction($scope.handler_transaction).then(function (output) {
				$scope.company.handler_transactions.push(output.data.data);
				$('#modal-handler-transaction').modal('hide');
			}, function (err) {

			})
		}
		else {
			http.updateHandlerTransaction($scope.handler_transaction).then(function (output) {
				$scope.company.handler_transactions[$scope.handler_transaction.idx] = output.data.data;
				$('#modal-handler-transaction').modal('hide');
			}, function (err) {

			})
		}
	}

	$scope.removeHandlerTransaction = function (idx, transaction) {
		if(confirm("Are you sure?")) {
			http.deleteHanlderTransaction(transaction).then(function (output) {
				if(output.data.message == 'status') {
					$scope.company.handler_transactions.splice(idx, 1);
				}
			}, function (err) {

			})
		}
	}


	$scope.addFinanceTransaction = function () {
		$scope.finance_transaction = {};
		$scope.finance_transaction.company_id = $scope.company.details.id;
		$('#modal-finance-transaction').modal('show');
	}

	$scope.editFinanceTransaction = function (idx, t) {
		$scope.finance_transaction = angular.copy(t);
		$scope.finance_transaction.idx = idx;

		$('#modal-finance-transaction').modal('show');
	}

	$scope.removeFinanceTransaction = function (idx, t) {
		if(confirm("Are you sure?")) {
			http.deleteFinanceTransaction(t).then(function (output) {
				if(output.data.status == 'success') {
					$scope.company.finance_transactions.splice(idx, 1);
				}
			}, function (err) {

			})
		}
	}

	$scope.saveFinanceTransaction = function () {
		if($scope.finance_transaction.id == undefined) {
			http.saveFinanceTransaction($scope.finance_transaction).then(function (output) {
				$scope.company.finance_transactions.push(output.data.data);
				$('#modal-finance-transaction').modal('hide');
			}, function (err) {

			})
		}
		else {
			http.updateFinanceTransaction($scope.finance_transaction).then(function (output) {
				$scope.company.finance_transactions[$scope.finance_transaction.idx] = output.data.data;
				$('#modal-finance-transaction').modal('hide');
			}, function (err) {

			})
		}
	}

	$scope.addPODetails = function () {
		$scope.po = {};
		$('#modal-po-details').modal('show');
	}

	$scope.editPODetails = function (idx, po) {
		$scope.po = angular.copy(po);
		$scope.po.idx = idx;
		$scope.po.po_date = new Date(po.po_date);
		$('#modal-po-details').modal('show');
	}

	$scope.savePurchaseOrder = function () {
		if($scope.po.id == undefined) {
			$scope.po.company_id = $scope.company.details.id;
			http.savePODetails($scope.po).then(function(output) {
				$scope.company.po_details.push(output.data.data);
				$scope.po = {};
				$('#modal-po-details').modal('hide');
			}, function (err) {
				alert("Something went wrong.\nPlease try again.");
			});
		}
		else {
			http.updatePODetails($scope.po).then(function (output) {
				$scope.company.po_details[$scope.po.idx] = output.data.data;
				$('#modal-po-details').modal('hide');
			}, function (err) {
				alert("Something went wrong.\nPlease try again.");
			})
		}
	}

	$scope.removePurchaseOrder = function(idx, po) {
		if(confirm("Are you sure?")) {
			http.deletePODetails(po).then(function (output) {
				$scope.company.po_details.splice(idx, 1);
			})
		}
	}

	$scope.tPaginate = function (p) {
		$scope.tPage = $scope.tPage + p;
		$scope.tOffset = ($scope.tPage * 3) - 3;
	}

	// $scope.collections = [
	// 	{col1 : 'Test1', col2 : 'Test2'}
	// ];

}])
.controller('companyProjectController', ['$scope', 'http', '$location', function ($scope, http, $location) {
		var id = $location.search().id;
		$scope.projects = [];
		$scope.company = {};

		$scope.status = {
			'request' : [
				'',
				'On-Process',
				'Approved',
				'Declined',
			],
			'project' : [
				'',
				'Waiting for Activation',
				'Activated',
				'Cancelled',
				'On-Hold'
			],
			'approval' : [
				'',
				'Approved',
				'For Revision'
			]
		};

		http.getCompanyProjects(id).then(function (output) {
			var result = output.data;
			$scope.company = result.data.company;
			$scope.projects = result.data.projects;
		}, function (err) {

		})
}])
.controller('companyProjectQuotationController', ['$scope', 'http', '$location', function ($scope, http, $location){
	var id = $location.search().id;
	$scope.company = {};
	$scope.contact_persons = [];
	$scope.contact_person_idx = 1;
	$scope.categories = [
		'', 'F2F Mega Job Fair','Exclusive Career Fairs', 'Special Events', 'Others', 'Ads', 'Job Fair/SRA', 'Hiring Employers', 'Featured Company'
	];

	$scope.tax_types = [
		{},
		{id : 1, name : 'Vatable 12%'},
		{id : 2, name : 'Non-Vatable'},
		{id : 3, name : 'Peza'},
	];

	$scope.payment_modes = [
		{},
		{id : 1, name : 'Check'},
		{id : 2, name : 'Cash'},
		{id : 3, name : 'Bank Transfer'},
	];

	$scope.billing_deliveries = [
		{},
		{id : 1, name : 'Email'},
		{id : 2, name : 'MEI System'},
		{id : 3, name : 'Hand Delivered'},
	];

	var quotation_number = (id / 1000000).toFixed(6);
	var quotation_date = new Date();
	$scope.quotation = {
		project_id : id,
		contact_person_id : 0,
		quotation_number : 'Q-' + quotation_date.getFullYear() + '-' + quotation_number.toString().replace('.', ''),
		quotation_date : quotation_date.toLocaleDateString('en-us'),
		subtotal : 0,
		tax : 0,
		vat_amount : 0,
		total : 0,
		fcode : 'O',
		remarks : '',
	}

	ClassicEditor
		.create( document.querySelector('.ng-editor') )
		.then( editor => {
			$scope.editor = editor;
		})
		.catch( error => {
			console.error( error );
	});

	http.getCompanyProjectQuotation(id).then(function(output) {
		var result = output.data;
		$scope.company = result.data.company;
		$scope.contact_persons = result.data.billing_info;

		$scope.quotation.category = $scope.categories[result.data.quotation.category_id];

		var req_details_obj = JSON.parse(result.data.quotation.request_details);
		var req_details_arr = [];
		for(r in req_details_obj) {
			req_details_arr.push(r.toUpperCase().replaceAll('_', ' ') + ' : ' + req_details_obj[r]);
		}

		$scope.quotation.request_details = req_details_arr.join("\n");

		if($scope.company.fcode == 'A') {
			$scope.quotation.vat = 0;
		}
		else {
			//For VAT Settings
			if($scope.company.tax_type == 2) {
				var cert_exp_date = new Date($scope.company.certificate_exp_date);
				var current_date = new Date();
				if(cert_exp_date >= current_date) {
					$scope.quotation.vat = 0;
				}
				else {
					$scope.quotation.vat = 12;
				}
			}
			else {
				$scope.quotation.vat = 12;
			}
		}

		$scope.editor.setData($scope.quotation.particulars);

	}, function (err) {

	});

	$scope.dateFormat = function (d) {
		return new Date(d).getTime();
	}

	$scope.setBillingInfo = function (idx) {
		$scope.contact_person_details = $scope.contact_persons[idx];
		$scope.quotation.contact_person_id = $scope.contact_person_details.id;
	}

	$scope.addItem = function () {
		$scope.quotation.items.push({
			project_category : 'F2F Mega Job Fair',
			amount : 0,
			particulars : '',
			item : ''
		});
	}

	$scope.removeItem = function (idx) {
		$scope.quotation.items.splice(idx, 1);
		$scope.calculate();
	}

	$scope.updateFCode = function (fcode) {
		if(fcode == 'A') {
			$scope.quotation.vat = 0;
		}
		else {
			if($scope.company.tax_type == 1) {
				$scope.quotation.vat = 12;
			}
			else {
				if($scope.company.tax_type == 2) {
					var cert_exp_date = new Date($scope.company.certificate_exp_date);
					var current_date = new Date();
					if(cert_exp_date >= current_date) {
						$scope.quotation.vat = 0;
					}
					else {
						$scope.quotation.vat = 12;
					}
				}
				else {
					$scope.quotation.vat = 12;
				}
			}
		}

		$scope.quotation.fcode = fcode;
		$scope.calculate();
	}

	$scope.calculate = function () {
		$scope.quotation.vat_amount = $scope.company.tax_type == 1 ?  $scope.quotation.subtotal * ($scope.quotation.vat / 100) : 0;
		$scope.quotation.total = $scope.quotation.subtotal + $scope.quotation.vat_amount;
	}

	$scope.submitQuotation = function () {
		if(!$scope.quotation.contact_person_id) {
			alert('Please select CONTACT PERSON');
			return;
		}
		if(confirm('Are you sure you want to submit this quotation?')) {
			$scope.processing = true;
			$scope.quotation.particulars = $scope.editor.getData();
			http.submitQuotation($scope.quotation).then(function (output) {
				var response = output.data;
				$scope.processing = false;
				window.location.href="/companies/projects/quotation/"+ response.data.quotation.quotation_number +"/preview";
			}, function (err) {
				$scope.processing = false;
			})
		}
	}
	
}])
.controller('companyProjectEditQuotationController', ['$scope', 'http', '$location', function ($scope, http, $location) {
	var id = $location.search().id;
	$scope.categories = [
		'', 'F2F Mega Job Fair','Exclusive Career Fairs', 'Special Events', 'Others', 'Ads', 'Virtual Events Mega', 'Virtual Events Exclusive', 'Featured'
	];
	$scope.payment_modes = [
		{},
		{id : 1, name : 'Check'},
		{id : 2, name : 'Cash'},
		{id : 3, name : 'Bank Transfer'},
	];

	$scope.billing_deliveries = [
		{},
		{id : 1, name : 'Email'},
		{id : 2, name : 'MEI System'},
		{id : 3, name : 'Hand Delivered'},
	];

	ClassicEditor
		.create( document.querySelector('.ng-editor') )
		.then( editor => {
			$scope.editor = editor;
		})
		.catch( error => {
			console.error( error );
	});

	http.getCompanyProjectQuotation(id).then(function(output) {
		var result = output.data;
		$scope.company = result.data.company;
		$scope.contact_persons = result.data.billing_info;
		$scope.contact_person_details = result.data.contact_person;
		$scope.quotation = result.data.quotation;
		$scope.quotation.category = $scope.categories[result.data.quotation.category_id];
		
		var req_details_obj = JSON.parse(result.data.quotation.request_details);
		var req_details_arr = [];
		for(r in req_details_obj) {
			req_details_arr.push(r.toUpperCase().replace('_', ' ') + ' : ' + req_details_obj[r]);
		}
		$scope.quotation.request_details = req_details_arr.join("\n");

		if($scope.company.fcode == 'A') {
			$scope.quotation.vat = 0;
		}
		else {
			//For VAT Settings
			if($scope.company.tax_type == 2) {
				var cert_exp_date = new Date($scope.company.certificate_exp_date);
				var current_date = new Date();
				if(cert_exp_date >= current_date) {
					$scope.quotation.vat = 0;
				}
				else {
					$scope.quotation.vat = 12;
				}
			}
			else {
				$scope.quotation.vat = 12;
			}
		}

		$scope.editor.setData($scope.quotation.particulars);

	}, function (err) {

	});

	$scope.dateFormat = function (d) {
		return new Date(d).getTime();
	}

	$scope.updateFCode = function (fcode) {
		if(fcode == 'A') {
			$scope.quotation.vat = 0;
		}
		else {
			if($scope.company.tax_type == 2) {
				var cert_exp_date = new Date($scope.company.certificate_exp_date);
				var current_date = new Date();
				if(cert_exp_date >= current_date) {
					$scope.quotation.vat = 0;
				}
				else {
					$scope.quotation.vat = 12;
				}
			}
			else {
				$scope.quotation.vat = 12;
			}
		}

		$scope.quotation.fcode = fcode;
		$scope.calculate();
	}

	$scope.calculate = function () {
		$scope.quotation.tax = $scope.quotation.subtotal * ($scope.quotation.vat / 100);
		$scope.quotation.total = $scope.quotation.subtotal + $scope.quotation.tax;
	}

	$scope.submitQuotation = function () {
		if(!$scope.quotation.directory_summary_id) {
			alert('Please select CONTACT PERSON');
			return;
		}
		if(confirm('Are you sure you want to submit this quotation?')) {
			$scope.processing = true;
			$scope.quotation.particulars = $scope.editor.getData();
			http.updateQuotation($scope.quotation).then(function (output) {
				var response = output.data;
				$scope.processing = false;
				window.location.href="/companies/projects/quotation/"+ response.data.quotation.quotation_number +"/preview";
			}, function (err) {
				$scope.processing = false;
			})
		}
	}
}])