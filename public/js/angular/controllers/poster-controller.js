angular.module('posterController', [])
.controller('posterCtrl', ['$scope', '$http', function ($scope, $http) {
    $http({
        url : '/api/posters',
        method : 'GET'
    }).then(function (output) {
        $scope.posters = output.data;
    }, function (err) {

    })
}])
.controller('posterAddCtrl', ['$scope', '$http', function ($scope, $http) {
    $scope.pages = [
        'profile', 'event-hall'
    ];

    $scope.poster = {
        page : 'event-hall',
        redirection_link : '',
    };

    $scope.submitForm = function() {
        $('#posterForm').submit();
    }
}])