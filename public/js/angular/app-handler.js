angular.module('app', ['ngSanitize',
	'ui.bootstrap', 
	'companyController', 
	'projectController', 
	//'financeController',
	// 'clientController', 
	'eventController',
	'featuredCompanyController',
	'virtualEventController',
	'employerRegistrationController',
	'applicantController',
	'profileController'
])
.config(['$qProvider', function ($qProvider) {
    $qProvider.errorOnUnhandledRejections(false);
}])
.constant('CLIENT_URL', 'http://magnusjobfair.com')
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
		getCategories : function () {
			return $http({
				url : '/api/project-categories',
				method : 'GET'
			})
		},
		getAddressOptions : function () {
			return $http({
				url : '/api/address-list',
				method : 'GET'
			})
		},
		getCompanies : function () {
			return $http({
				url : '/api/company/list',
				method : 'GET'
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
		deleteCompany : function (c) {
			return $http({
				url : '/api/companies/' + c.id,
				method : 'DELETE'
			})
		},
		getCompanyDetails : function (id) {
			return $http({
				url : '/api/company-details/' + id,
				method : 'GET'
			});
		},
		saveBillingDetails : function (b) {
			return $http({
				url : '/api/company/billing-details',
				method : 'post',
				data : b,
				header : {'Content-Type' : 'application/x-www-form-urlencoded'}
			});
		},
		saveDocument : function (data) {
			return $http({
				url : '/api/companies/save-document',
				method : 'POST',
				headers : {
					'Content-Type': undefined
				},
				data : data
			});
		},
		deleteCompanyDocument : function (doc) {
			return $http({
				url : '/api/companies/delete-document/' + doc.id,
				method : 'DELETE'
			});
		},
		saveUser : function (user) {
			return $http({
				url : '/api/company/user',
				method : 'POST',
				data : user
			});
		},
		updateUser : function (user) {
			return $http({
				url : '/api/company/user',
				method : 'PUT',
				data : user
			});
		},
		deleteUser : function (user) {
			return $http({
				url : '/api/company/user/' + user.id,
				method : 'DELETE'
			})
		},
		deleteDirectory : function (directory) {
			return $http({
				url : '/api/company/directory-summary/' + directory.id,
				method : 'DELETE'
			})
		},
		saveDirectory : function (directory) {
			return $http({
				url : '/api/company/directory-summary',
				method : 'POST',
				data : directory
			})
		},
		updateDirectory : function (directory) {
			return $http({
				url : '/api/company/directory-summary',
				method : 'PUT',
				data : directory
			})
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
		deleteCollection : function (collection) {
			return $http({
				url : '/api/company/collection-details/' + collection.id,
				method : 'DELETE'
			});
		},
		saveHandlerTransaction : function (trans){
			return $http({
				url : '/api/company/handler-transaction',
				method : 'POST',
				data : trans
			});
		},
		updateHandlerTransaction : function (trans){
			return $http({
				url : '/api/company/handler-transaction',
				method : 'PUT',
				data : trans
			})
		},
		deleteHanlderTransaction : function (trans) {
			return $http({
				url : '/api/company/handler-transaction/' + trans.id,
				method : 'DELETE'
			})
		},
		saveFinanceTransaction : function (trans) {
			return $http({
				url : '/api/company/finance-transaction',
				method : 'POST',
				data : trans
			});
		},
		updateFinanceTransaction : function (trans) {
			return $http({
				url : '/api/company/finance-transaction',
				method : 'POST',
				data : trans
			});
		},
		deleteFinanceTransaction : function (trans) {
			return $http({
				url : '/api/company/finance-transaction/' + trans.id,
				method : 'DELETE'
			})
		},
		savePODetails : function (po) {
			return $http({
				url : '/api/company/po-details',
				method : 'POST',
				data : po
			})
		},
		updatePODetails : function (po) {
			return $http({
				url : '/api/company/po-details',
				method : 'PUT',
				data : po
			})
		},
		deletePODetails : function (po) {
			return $http({
				url : '/api/company/po-details/' + po.id,
				method : 'DELETE'
			})
		},
		getCompanyProjects : function (id) {
			return $http({
				url : '/api/company-projects/' + id,
				method : 'GET'
			})
		},
		getCompanyProjectQuotation : function (id) {
			return $http({
				url : '/api/company-projects/quotation/' + id,
				method : 'GET'
			})
		},
		submitQuotation : function (quotation) {
			return $http({
				url : '/api/company-projects/quotation',
				method : 'POST',
				data : quotation
			})
		},
		updateQuotation : function (quotation) {
			return $http({
				url : '/api/company-projects/quotation',
				method : 'PUT',
				data : quotation
			})
		},
		getProjectRequests : function () {
			return $http({
				url : '/api/projects/request',
				method : 'GET'
			})
		},
		getApproveProjects : function () {
			return $http({
				url : '/api/projects/approved',
				method : 'GET'
			})
		},
		getCancelledProjects : function () {
			return $http({
				url : '/api/projects/cancelled',
				method : 'GET'
			})
		},
		getActivatedProjects : function () {
			return $http({
				url : '/api/projects/activated',
				method : 'GET'
			})
		},
		getProjectsWithSoa : function () {
			return $http({
				url : '/api/projects/with-soa',
				method : 'GET'
			})
		},
		getProjectsWithCollection : function () {
			return $http({
				url : '/api/projects/with-collection',
				method : 'GET'
			})
		},
		getAllProjects : function () {
			return $http({
				url : '/api/projects/all',
				method : 'GET'
			})
		},
		approveProject : function (project) {
			return $http({
				url : '/api/projects/' + project.id + '/approve',
				method : 'PUT'
			})
		},
		acceptProject : function (project) {
			return $http({
				url : '/api/projects/' + project.id + '/accept',
				method : 'PUT'
			})
		},
		declineProject : function (project) {
			return $http({
				url : '/api/projects/' + project.id + '/decline',
				method : 'PUT'
			})
		},
		updateProjectStatus : function (project, status) {
			return $http({
				url : '/api/projects/' + project.id + '/update-status/' + status,
				method : 'POST',
				data : project
			})
		},
		loadCollectionContacts : function (company_id, filter) {
			return $http({
				url : '/api/company/collection-details/' + company_id,
				method : 'GET',
				params : filter
			})
		},
		generateCode : function (project) {
			return $http({
				url : '/api/projects/'+ project.project_id +'/generate-code',
				method : 'PUT',
				data : project
			})
		},
		getPropertyList : function () {
			return $http({
				url : '/api/events/properties',
				method : 'GET'
			})
		},
		getEvents : function (params = null) {
			return $http({
				url : '/api/events',
				params : params,
				method : 'GET'
			})
		},
		getEventDetails : function (id) {
			return $http({
				url : '/api/events/' + id,
				method : 'GET'
			})
		},
		saveEvent : function (data) {
			return $http({
				url : '/api/events',
				method : 'POST',
				data : data,
				headers: {'Content-Type': undefined}
			})
		},
		updateEvent : function (id, data) {
			return $http({
				url : '/api/events/' + id + '/update',
				method : 'POST',
				data : data,
				headers: {'Content-Type': undefined}
			})
		},
		deleteEvent : function (id) {
			return $http({
				url : '/api/events/' + id + '/delete',
				method : 'DELETE'
			})
		},
		getFeaturedCompanies : function (status) {
			return $http({
				url : '/api/featured-companies',
				method : 'GET',
				params : {status : status}
			})
		},
		getFeaturedCompanyDetailsByProject : function (id) {
			return $http({
				url : '/api/featured-companies/' + id,
				method : 'GET'
			})
		},
		getApplicantsByJobVacancy : function (id) {
			return $http({
				url : '/api/job-vacancies/' + id + '/applicants',
				method : 'GET'
			})
		},
		saveFeaturedApplicantRemarks : function (id, remarks) {
			return $http({
				url : '/api/featured-companies/applicants/' + id,
				method : 'PUT',
				data : {remarks : remarks}
			});
		},
		addFeaturedCompanyVacancy : function (id, data) {
			return $http({
				url : '/api/featured-companies/' + id + '/job-vacancy',
				method : 'POST',
				data : data
			})
		},
		updateFeaturedCompanyVacancy : function (id, data) {
			return $http({
				url : '/api/featured-companies/' + id + '/job-vacancy',
				method : 'PUT',
				data : data
			})
		},
		deleteJobVacancy : function (id, vid) {
			return $http({
				url : '/api/featured-companies/' + id + '/job-vacancy/' + vid,
				method : 'DELETE'
			})
		},
		exportProjects : function(type) {
			return $http({
				url : '/api/projects/export',
				params : {type : type},
				method : 'GET'
			})
		},
		getVirtualEvents : function () {
			return $http({
				url : '/api/virtual-events/mega',
				method : 'GET'
			})
		},
		getVirtualEventDetails : function (id) {
			return $http({
				url : '/api/virtual-events/mega/' + id,
				method : 'GET'
			})
		},
		saveVirtualMegaEvent : function (data) {
			return $http({
				url : '/api/virtual-events/mega',
				method : 'POST',
				data : data,
				headers: {'Content-Type': undefined}
			})
		},
		deleteVirtualMegaEvent : function (id) {
			return $http({
				url : '/api/virtual-events/mega/' + id,
				method : 'DELETE'
			})
		}
	}
}])
.config(['$locationProvider', function( $locationProvider ) {
   // In order to get the query string from the
   // $location object, it must be in HTML5 mode.
   $locationProvider.html5Mode( true );
}]);