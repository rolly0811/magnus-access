angular.module('userController', [])
.controller('userCtrl', ['$scope', '$http', function($scope, $http) {
    $scope.users = [];
    
    $scope.loadUsers = function() {
        $http({
            url : '/api/users',
            method : 'GET'
        }).then(function (output) {
            var response = output.data;
            $scope.users = response;
        });
    }

    $scope.Math = window.Math;  

    $scope.page = 1;
    $scope.offset = 0;
    $scope.items = 10;

    $scope.paginate = function (p) {
        $scope.page = $scope.page + p;
        $scope.offset = ($scope.page * $scope.items) - $scope.items;
    }

    $scope.goToPage = function (p) {
        $scope.page = p;
        $scope.offset = ($scope.page * $scope.items) - $scope.items;
    }

    $scope.addUser = function () {
        $scope.user = {};
        $scope.user.type = 'add';
        $('#userModal').modal('show');
    }

    $scope.editUser = function (idx, u) {
        $scope.user = angular.copy(u);
        $scope.user.idx = idx;
        $scope.user.type == 'edit';
        $('#userModal').modal('show');
    }

    $scope.deleteUser = function (idx, u) {
        if(confirm("Are you sure?")) {
            $http({
                url : '/api/users/' + u.id,
                method : 'DELETE'
            }).then(function (output) {
                $scope.users.splice(idx, 1);
            }, function (err) {
                alert("Something went wrong.\nPlease Try again.");
            })
        }
    }

    $scope.lockUser = function(idx, u) {
        var action = u.status == 'Active' ? 'DEACTIVATE' : 'RE-ACTIVATE';
        if(confirm("Are you sure you want to " + action + " this user account?")) {
            $http({
                url : '/api/users/' + u.id + '/lock',
                method : 'PUT'
            }).then(function (output) {
                $scope.users[idx] = output.data.data;
                alert(output.data.message);
            }, function (err) {
                console.log(err);
                alert(err.data.message);
            })
        }
    }

    $scope.saveUser = function () {
        if($scope.user.type == 'add') {
            $http({
                url : '/api/users',
                method : 'POST',
                data : $scope.user,
            }).then(function (output) {
                $scope.loadUsers();

                $('#userModal').modal('hide');
            }, function (err) {
                var error = err.data.message;
                var content = [];
                for(i in error) {
                    content.push(error[i]);
                }
                alert(content.join("\n"));
            });
        }
        else {
            $http({
                url : '/api/users/' + $scope.user.id,
                method : 'PUT',
                data : $scope.user
            }).then(function (output) {
                $scope.loadUsers();

                $('#userModal').modal('hide');
            }, function (err) {
                alert("Something went wong.\nPlease try again.");
            });
        }
    }

    $scope.resetPassword = function (u) {
        if(confirm("Are you sure you want to send a reset password link to this user?")) {
            $http({
                url : '/api/users/reset-password/' + u.id,
                method : 'PUT'
            }).then(function (output) {
                alert("Email has been sent!");
            }, function (err) {
                alert("Something went wrong.\nPlease Try again.");
            })
        }
    }

    $scope.loadUsers();
}])