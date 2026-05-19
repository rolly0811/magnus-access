angular.module('app', ['ngSanitize',
	'ui.bootstrap',
    'virtualEventController',
	'applicantController',
	'careerManagerController',
	'profileController'
])
.config(['$qProvider', function ($qProvider) {
    $qProvider.errorOnUnhandledRejections(false);
}])
.constant('CLIENT_URL', 'http://magnusjobfair.com')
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
.config(['$locationProvider', function( $locationProvider ) {
   // In order to get the query string from the
   // $location object, it must be in HTML5 mode.
   $locationProvider.html5Mode( true );
}]);