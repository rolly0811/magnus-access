angular.module('app', ['ngSanitize',
	'ui.bootstrap', 
	'companyController', 
	// 'projectController', 
	// 'financeController',
	'clientController', 
	// 'eventController',
	// 'featuredCompanyController',
	'virtualEventController',
	'profileController'
])
.constant('CLIENT_URL', 'http://magnusjobfair.com')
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
		getCompanyDetails : function (id) {
			return $http({
				url : '/api/company-details/' + id,
				method : 'GET'
			});
		},
		getAddressOptions : function () {
			return $http({
				url : '/api/address-list',
				method : 'GET'
			})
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
		sendResetPassword : function (id) {
			return $http({
				url : '/api/company/users/' + id + '/reset-password',
				method : 'POST'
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
		//For Clients
		getEvents : function (params = null) {
			return $http({
				url : '/api/events',
				params : params,
				method : 'GET'
			});
		},
		getVirtualEvents : function (params = null) {
			return $http({
				url : '/api/virtual-events/mega',
				params : params,
				method : 'GET'
			});
		},
		getClientProjects : function () {
			return $http({
				url : '/api/projects/client',
				method : 'GET'
			})
		},
		deleteClientProjects : function (id) {
			return $http({
				url : '/api/projects/client/' + id,
				method : 'DELETE'
			})
		},
		submitClientProjectRequest : function (data) {
			return $http({
				url : '/api/projects/client/' + data.category_id,
				method : 'POST',
				data : data
			})
		},
		submitSignedQuotation : function (data, id) {
			return $http({
				url : '/api/projects/client/' + id + '/signed-quotation',
				method : 'POST',
				data : data,
				headers: {'Content-Type': undefined}
			})
		},
		getProjectSummary : function () {
			return $http({
				url : '/api/projects-summary',
				method : 'GET'
			})
		},
		submitSignedSOA : function (data, id) {
			return $http({
				url : '/api/signed-soa/' + id,
				method : 'POST',
				data : data,
				headers: {'Content-Type': undefined}
			})
		},
		getFeaturedCompanyDetails : function () {
			return $http({
				url : '/api/featured',
				method : 'GET'
			})
		},
		getFeaturedCompanyDetailsByStatus : function (status) {
			return $http({
				url : '/api/featured/' + status,
				method : 'GET'
			})
		},
		getFeaturedJobVacancies : function (id) {
			return $http({
				url : '/api/featured/' + id + '/job-vacancies',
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
		saveJobInfo : function (vacancy) {
			return $http({
				url : '/api/featured/job-vacancies',
				method : 'POST',
				data : vacancy
			})
		},
		deleteJobInfo : function (vacancy) {
			return $http({
				url : '/api/featured/job-vacancies/' + vacancy.id,
				method : 'DELETE',
			})
		},
		getCompanyDetails : function () {
			return $http({
				url : '/api/company-details',
				method : 'GET'
			})
		}
	}
}])
.config(['$locationProvider', function( $locationProvider ) {
   // In order to get the query string from the
   // $location object, it must be in HTML5 mode.
   $locationProvider.html5Mode( true );
}]);