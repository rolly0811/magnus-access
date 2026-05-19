angular.module('employerRegistrationController', [])
.controller('employerCtrl', ['$scope', '$http', function($scope, $http) {
    
    $scope.convertToDate = function (d) {
        var date = new Date(d);
        return date.getTime();
    }

    $scope.viewRemarks = function (idx, r) {
        $scope.employer = angular.copy(r);
        $scope.employer.idx = idx;
        $('#modalRemarks').modal('show');
    }

    $scope.loadData = function () {
        $http({
            url : '/api/employer-registrations',
            method : 'GET'
        }).then(function (output) {
            $scope.employers = output.data;
        })
    }

    $scope.deleteEmployer = function (e) {
        if(confirm("Are you sure?")) {
            $http({
                url : '/api/employer-registrations/' + e.id,
                method : 'DELETE'
            }).then(function () {
                $scope.loadData();
            })
        }
    }

    $scope.updateRemarks = function () {
        $http({
            url : '/api/employer-registrations/remarks/' + $scope.employer.id,
            method : 'PUT',
            data : {'remarks' : $scope.employer.remarks}
        }).then(function (output) {
            $scope.loadData();
            $('#modalRemarks').modal('hide');
        }, function(err) {

        })
    }

    $scope.loadData();
}])