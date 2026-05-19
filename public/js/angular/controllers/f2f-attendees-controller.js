angular.module('f2fAttendeesController', [])
.controller('f2fAttendeesCtrl', ['$scope', '$http', '$location', function ($scope, $http, $location) {
    var path = $location.path().split('/');
    $scope.id = path[path.length - 2];
    $scope.attendees = [];
    $scope.details = {};
    $http({
        url : '/api/virtual-events/'+ $scope.id +'/f2f-attendees',
        method : 'GET'
    }).then(function (res) {
        $scope.details = res.data.details;
        $scope.attendees = res.data.attendees;
    });
}])