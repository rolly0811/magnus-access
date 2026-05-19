angular.module('profileController', [])
.controller('profileCtrl', ['$scope', '$http', function ($scope, $http) {
    $http({
        url : '/api/profile',
        method : 'GET'
    }).then(function (output) {
        $scope.user = output.data;
    });

    $scope.resetPassword = function () {
        $('#password-modal').modal('show');
    }

    $scope.submitResetPassword = function () {
        $scope.loading = true;
        $http({
            url : '/api/profile/reset-password',
            method : 'POST',
            data : $scope.password
        }).then(function (output) {
            $scope.loading = false;
            alert('Password has been reset!');
        }).catch(function (err) {
            alert(err.data.message);
            $scope.loading = false;
        })
    }
}]);