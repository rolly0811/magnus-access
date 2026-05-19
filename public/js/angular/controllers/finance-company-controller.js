angular.module('financeCompanyController', [])
.controller('companyListController', ['$scope', 'http', function ($scope, http) {
	$scope.companies = [];
	$scope.page = 1;
	$scope.offset = 0;
	$scope.length = 10;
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
.controller('companyDetailsController', ['$scope', 'http', '$location', function ($scope, http, $location) {
	$scope.company = {};
	$scope.company.users = [];
	$scope.company.directories = [];
	$scope.company.documents = [];

	http.getCompanyDetails($location.search().id).then(function (output) {
		$scope.company = output.data;
	});

	$scope.dateFormat = function (d) {
		var date = new Date(d);
		return date.getTime();
	}

	$scope.convertDate = function (d) {
		var date = new Date(d);
		return date.getTime();
	}

	$scope.viewBilling = function (id) {
		$scope.company2 = angular.copy($scope.company.details);
		$('#modal-billing').modal('show');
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

	$scope.viewBillingContactDetails = function (b) {
		if($scope.billing_id == b.id) {
			$scope.billing_id = 0;
		}
		else {
			$scope.billing_id = b.id;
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
}])
