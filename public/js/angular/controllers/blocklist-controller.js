angular.module('blockListController',[])
.controller('blockListCtrl', ['$scope', '$http', function ($scope, $http) {
    $scope.loadData = function () {
        $http({
            url : '/api/block-list',
            method : 'GET'
        }).then(function (output) {
            console.log(output.data);
            $scope.blocks = output.data;
        });
    }

    $scope.addBlockList = function() {
        $scope.details = {};
        $('#modal-block').modal('show');
    }

    $scope.edit = function(b) {
        $scope.details = angular.copy(b);
        $('#modal-block').modal('show');
    }

    $scope.saveBlockList = function () {
        if($scope.details.id == undefined) {
            $http({
                url : '/api/block-list',
                method : 'POST',
                data : $scope.details
            }).then(function (output) {
                $scope.loadData();
                $('#modal-block').modal('hide');
            }, function (err) {
                alert(err.data.message);
            });
        }
        else {
            $http({
                url : '/api/block-list',
                method : 'PUT',
                data : $scope.details
            }).then(function (output) {
                $scope.loadData();
                $('#modal-block').modal('hide');
            });
        }
    }

    $scope.delete = function (b) {
        if(confirm("Are you sure?")) {
            $http({
                url : '/api/block-list/' + b.id,
                method : 'DELETE'
            }).then(function (output) {
                $scope.loadData();
            }, function (err) {
                alert("Something Went Wrong.\nPlease Try again.");
            })
        }
    }

    $scope.loadData();
}])