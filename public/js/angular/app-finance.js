angular.module('app', ['ngSanitize',
	'ui.bootstrap', 
	'financeCompanyController',
	'companyController', 
	// 'projectController', 
	'financeController',
	// 'clientController', 
	// 'eventController',
	// 'featuredCompanyController',
	'profileController'
])
.config(['$qProvider', function ($qProvider) {
    $qProvider.errorOnUnhandledRejections(false);
}])
.run(function($rootScope) {
    $rootScope.project_status = {
        1 : 'Waiting for Activation',
        2 : 'Activated',
        3 : 'Cancelled',
        4 : 'On-Hold'
	};
})
.directive('fileModel', ['$parse', function ($parse) {
	return {
	   restrict: 'A',
	   link: function(scope, element, attrs) {
		  var model = $parse(attrs.fileModel);
		  var modelSetter = model.assign;
		  
		  element.bind('change', function() {
			 scope.$apply(function() {
				modelSetter(scope, element[0].files[0]);
			 });
		  });
	   }
	};
 }])
.factory('http', ['$http', function($http) {
	return {
		getCompanies : function () {
			return $http({
				url : '/api/company/list',
				method : 'GET'
			});
		},
		getAddressOptions : function () {
			return $http({
				url : '/api/address-list',
				method : 'GET'
			})
		},
		getCompanyDetails : function (id) {
			return $http({
				url : '/api/company-details/' + id,
				method : 'GET'
			});
		},
		saveFinanceTransaction : function (trans) {
			return $http({
				url : '/api/company/finance-transaction',
				method : 'POST',
				data : trans
			});
		},
		saveCompany : function (data) {
			return $http({
				url : '/api/companies/save',
				method : 'POST',
				data : data,
				headers : {
					'Content-Type' : undefined
				}
			})
		},
		saveBillingDetails : function (b) {
			return $http({
				url : '/api/company/billing-details',
				method : 'post',
				data : b,
				header : {'Content-Type' : 'application/x-www-form-urlencoded'}
			});
		},
		saveCollection : function (collection) {
			return $http({
				url : '/api/company/collection-details',
				method : 'POST',
				data : collection
			});
		},
		updateCollection : function (collection) {
			return $http({
				url : '/api/company/collection-details',
				method : 'PUT',
				data : collection
			});
		},
		getSOADetails : function (id) {
			return $http({
				url : '/api/projects/'+ id +'/soa',
				method : 'GET'
			})
		},
		updateSOADetails : function (id, data) {
			return $http({
				url : '/api/projects/' + id + '/soa',
				method : 'POST', 
				data : data
			})
		},
		getFinanceProjects : function () {
			return $http({
				url : '/api/projects/finance',
				method : 'GET'
			})
		},
		saveExpenseNotes : function (data) {
			return $http({
				url : '/api/reports/notes',
				method : 'POST',
				data : data
			})
		},
		getPaymentCollectionDetails : function (company_id) {
			return $http({
				url : '/api/companies/' + company_id + '/collection-contacts',
				method : 'GET'
			})
		},
		submitPaymentCollection : function (project_id, data) {
			return $http({
				url : '/api/projects/' + project_id + '/finance/payment-collection',
				method : 'POST',
				data : data,
				headers: {'Content-Type': undefined}
			})
		},
		getReportSummary : function () {
			return $http({
				url : '/api/reports/summary',
				method : 'GET'
			})
		},
		getLiquidationReport : function(filter = null) {
			return $http({
				url : '/api/reports/liquidations',
				method : 'GET',
				params : filter
			})
		},
		filterLiquidationReport : function (filter) {
			return $http({
				url : '/api/reports/liquidations/filter',
				method : 'POST',
				data : filter
			})
		},
		getExpenseReceipts : function (year) {
			return $http({
				url : '/api/reports/liquidation/files/' + year,
				method : 'GET'
			})
		},
		uploadExpenseFile: function (year, data) {
			return $http({
				url : '/api/reports/liquidation/files/' + year,
				method : 'POST',
				data : data,
				headers: {'Content-Type': undefined}
			})
		},
		deleteExpenseFile : function (year, file) {
			return $http({
				url : '/api/reports/liquidation/files/' + year + '/' + file.id,
				method : 'DELETE'
			})
		},
		saveExpenseRecord : function (data) {
			return $http({
				url : '/api/reports/liquidations',
				method : 'POST',
				data : data
			})
		},
		deleteExpenseRecord : function (id) {
			return $http({
				url : '/api/reports/liquidations/' + id,
				method : 'DELETE'
			});
		},
		addDescription : function (desc) {
			return $http({
				url : '/api/reports/liquidations/descriptions',
				method : 'POST',
				data : {description : desc}
			})
		},
		deleteDescription : function (id) {
			return $http({
				url : '/api/reports/liquidations/descriptions/' + id,
				method : 'DELETE',
			})
		},
		updateExpenseRecord : function (data) {
			return $http({
				url : '/api/reports/liquidations',
				method : 'PUT',
				data : data
			})
		},
		exportExpenses : function (data) {
			return $http({
				url : '/api/reports/liquidations/export',
				method : 'POST',
				data : data
			})
		},
		importExpensesFile : function (data) {
			return $http({
				url : '/api/reports/liquidations/import',
				method : 'POST',
				data : data,
				headers: {'Content-Type': undefined}
			})
		},
		getSalesReport : function (params) {
			return $http({
				url : '/api/reports/sales',
				method : 'GET',
				params : params
			})
		},
		getHandlerSalesReport : function (params) {
			return $http({
				url : '/api/reports/handlers',
				method : 'GET',
				params : params
			})
		},
		getDetailedSalesReportSummary : function (params) {
			return $http({
				url : '/api/reports/sales/summary',
				method : 'GET',
				params : params
			})
		},
		exportSalesReport : function (data) {
			return $http({
				url : '/api/reports/sales/export',
				method : 'POST',
				data : data
			})
		}
	}
}])
.config(['$locationProvider', function( $locationProvider ) {
   // In order to get the query string from the
   // $location object, it must be in HTML5 mode.
   $locationProvider.html5Mode( true );
}]);