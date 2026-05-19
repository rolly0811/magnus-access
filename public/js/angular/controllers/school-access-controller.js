angular.module('schoolAccessController', [])
.controller('schoolApplicantCtrl', ['$scope', '$http', function ($scope, $http) {
    $http({
        url : '/api/my-school/applicants',
        method : 'GET'
    }).then(function (output) {
        $scope.applicants = output.data.applicants;
        $scope.details = output.data.details;
        $scope.university_link = 'https://magnusjobfair.com/register?ref=' + output.data.details.reference_code;
    });

    $scope.Math = window.Math;

    $scope.page = 1;
    $scope.offset = 0;
    $scope.items = 30;

    $scope.paginate = function (p) {
        $scope.page = $scope.page + p;
        $scope.offset = ($scope.page * $scope.items) - $scope.items;
    }
    $scope.goToPage = function (p) {
        $scope.page = $scope.page + p;
        $scope.offset = ($scope.page * $scope.items) - $scope.items;
    }

    $scope.copyUrl = function (url) {
        navigator.clipboard.writeText(url).then(function() {
            $scope.url_copied = true;
            $scope.$apply();
        }, function(err) {
            console.error('Async: Could not copy text: ', err);
        });
    }
}])
