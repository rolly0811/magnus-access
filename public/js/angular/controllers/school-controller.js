angular.module('schoolController', [])
.controller('schoolCtrl', ['$scope', '$http', function ($scope, $http) {
    $scope.schools = [];
    $http({
        url : '/api/schools',
        method : 'GET'
    }).then(function (output) {
        $scope.schools = output.data;
    });

    $scope.addSchool = function () {
        $scope.school = {};
        $('#modalSchool').modal('show');
    }

    $scope.editSchool = function (s) {
        $scope.school = angular.copy(s);
        $('#modalSchool').modal('show');
    }

    $scope.saveSchool = function () {
        if($scope.school.id == undefined) {
            $http({
                url : '/api/schools',
                method : 'POST',
                data : $scope.school
            }).then(function (output) {
                $scope.schools = output.data;
            }, function (err) {
                console.log(err);
                alert('Something went wrong.\nPlease Try Again.');
            })
        }
        else {
            $http({
                url : '/api/schools/' + $scope.school.id,
                method : 'PUT',
                data : $scope.school
            }).then(function (output) {
                $scope.schools = output.data;
            }, function (err) {
                console.log(err);
                alert('Something went wrong.\nPlease Try Again.');
            })
        }
    }

    $scope.deleteSchool = function (idx, id) {
        if(confirm('Are you sure?')) {
            $http({
                url : '/api/schools/' + id,
                method : 'DELETE'
            }).then(function (output) {
                $scope.schools.splice(idx, 1);
            }, function (err) {
                alert('Something went wrong.\nPlease Try Again.');
            })
        }
    }

    $scope.viewApplicants = function (s) {
        $('#modalApplicants').modal('show');
        $http({
            url : '/api/schools/' + s.id + '/applicants',
            method : 'GET'
        }).then(function (output) {
            $scope.applicants = output.data;
        })
    }
}])
.controller('schoolUsersCtrl', ['$scope', '$http', '$location', function($scope, $http, $location) {
    var path = $location.path().split('/');
    
    $http({
        url : '/api/schools/' + path[2] + '/users',
        method : 'GET'
    }).then(function (output) {
        $scope.details = output.data.details;
        $scope.users = output.data.users;
    });

    $scope.addUser = function () {
        $scope.user = {};
        $('#modalUser').modal('show');
    }

    $scope.saveUser = function () {
        $scope.saving_user = true;
        if($scope.user.id == undefined) {
            $http({
                url : '/api/schools/' + path[2] + '/users',
                method : 'POST',
                headers : {
                    ContentType : 'application/x-www-form-urlencoded'
                },
                data : JSON.stringify($scope.user)
            }).then(function (output) {
                var response = output.data; 
                $scope.users.push(response);
                $scope.saving_user = false;
            }, function (err) {
                var response = [];
                if(err.data.email) {
                    response.push(err.data.email[0]);
                }
                if(err.data.name) {
                    response.push(err.data.name[0]);
                }
    
                alert(response.join("\n"));
                $scope.saving_user = false;
            });
        }
        else {
            $http({
                url : '/api/schools/' + path[2] + '/users',
                method : 'PUT',
                headers : {
                    ContentType : 'application/x-www-form-urlencoded'
                },
                data : JSON.stringify($scope.user)
            }).then(function (output) {
                var response = output.data; 
                $scope.users[idx] = response;
                $scope.saving_user = false;
            }, function (err) {
                var response = [];
                if(err.data.email) {
                    response.push(err.data.email[0]);
                }
                if(err.data.name) {
                    response.push(err.data.name[0]);
                }
    
                alert(response.join("\n"));
                $scope.saving_user = false;
            });
        }
    }

    $scope.editUser = function (idx, u) {
        $scope.user = angular.copy(u);
        $scope.user.idx = idx;
        $('#modalUser').modal('show');
    }

    $scope.deleteUser = function (idx, u) {
        if(confirm('Are you sure?')) {
            $http({
                url : '/api/schools/' + path[2] + '/users/' + u.id,
                method : 'DELETE'
            }).then(function (output) {
               $scope.users.splice(idx, 1);
            }, function (err) {
                $scope.users.splice(idx, 1);
            });
        }
    }

    $scope.copyLink = function (u) {
        navigator.clipboard.writeText('https://access.magnusjobfair.com/account/activate/' + u.id ).then(function() {
            alert('Activation Link has been copied.');
        }, function(err) {
            console.error('Async: Could not copy text: ', err);
        });
    }

    $scope.copyLinkReset = function (u) {
        navigator.clipboard.writeText('https://access.magnusjobfair.com/account/reset/' + u.id ).then(function() {
            alert('Reset Password Link has been copied.');
        }, function(err) {
            console.error('Async: Could not copy text: ', err);
        });
    }
}])