angular.module('applicantController', [])
.controller('applicantCtrl', ['$scope', '$http', function($scope, $http) {
    $scope.applicants = [];

    $scope.attainments = [
        'No Formal Education',
        'Elementary Level',
        'Elementary Graduate',
        'High School level',
        'High School Graduate (Old Curriculum)',
        'Senior High School Graduate (New Curriculum)',
        'Vocational_course/Short_courses',
        'TESDA Graduate',
        'College Undergrad(1st -2nd yr level)',
        'Associate / 2yr Course Graduate',
        'College Undergrad(3rd -4th yr level)',
        'College_Graduate',
        'Masteral / Doctorate Degree',
    ];

    $scope.page = 1;
    $scope.items = 15;
    $scope.offset = 0;

    $scope.status = 'Online';

    $scope.Math = window.Math;
    $scope.paginate = function (p) {
        $scope.page = $scope.page + p;
        $scope.offset = ($scope.page * $scope.items) - $scope.items;
    }
    $scope.goToPage = function (page) {
        $scope.page = page;
        $scope.offset = ($scope.page * $scope.items) - $scope.items;
    }

    $scope.convertToDate = function (d) {
        var date = new Date(d);
        return date.getTime();
    }

    $scope.loadData = function () {
        $scope.applicants_loading = true;
        $http({
            url : '/api/applicants',
            method : 'GET',
            params : {status : $scope.status}
        }).then(function (output) {
            var response = output.data;
            $scope.applicants = response.map(function (a, idx) {
                a.idx = idx;
                a.call_center_exp = a.call_center_exp == 1 ? 'WCC' : '';
                return a;
            });

            $scope.applicants_loading = false;
        }, function(err) {
            $scope.applicants_loading = false;
        });
    }

    $scope.viewRemarks = function (a, idx) {
        $scope.applicant = angular.copy(a);
        $('#modalRemarks').modal('show');
    }

    $scope.delete = function (a, idx) {
        if(confirm("Are you sure?")) {
            $http({
                url : '/api/applicants/' + a.id,
                method : 'DELETE'
            }).then(function (output) {
                $scope.applicants.splice(idx, 1);
            })
        }
    }

    $scope.saveRemarks = function () {
        $http({
            url : '/api/applicants/' + $scope.applicant.id,
            method : 'PUT',
            data : {handler_remarks : $scope.applicant.handler_remarks}
        }).then(function (output) {
            var applicant = output.data;
            $scope.applicants[$scope.applicant.idx] = applicant;
            $('#modalRemarks').modal('hide');
        });
    }

    $scope.resetPage = function () {
        $scope.page = 1;
        $scope.offset = ($scope.page * $scope.items) - $scope.items;
    }

    $scope.loadData();

    $scope.reloadApplications = function (status) {
        $scope.status = status;
        $scope.loadData();
    }
    $scope.addApplicant = function () {
        $http({
            url : '/api/address-list',
            method : 'GET',
        }).then(function (output) {
            $scope.applicant = {};
            $scope.cities = output.data.cities;
            $scope.provinces = output.data.provinces;
            $('#applicantModal').modal('show');
        });
    }
    
    $scope.uploadApplicant = function () {
        $('#applicantModalUpload').modal('show');
    }

    $scope.uploadApplicantList = function () {
        $('#uploadForm').submit();
    }

    $scope.saveApplicant = function () {
        $scope.saving_applicant = true;
        $http({
            url : '/api/applicants',
            method : 'POST',
            data : $scope.applicant,
            headers : {
                ContentType : 'application/x-www-form-urlencoded'
            }
        }).then(function (output) {
            if($scope.applicant.id == undefined) {
                $scope.applicants.push(output.data);
            }
            else {
                $scope.applicants[$scope.applicant.idx] = output.data;
            }
            $scope.saving_applicant = false;

            $('#applicantModal').modal('hide');
        }, function (err) {
            if(err.status == 403) {
                alert(err.data.message);
            }
            else {
                alert(err.status + ' ' + err.statusText);
            }
        })
    }

    $scope.sendActivation = function(id, email) {
        $http({
            url : '/api/applicants/'+ id +'/activation-link',
            method : 'GET',
        }).then(function (output) {
            $scope.activation = output.data;
            $scope.activation.email = email;
            $('#modalActivation').modal('show');
        }).catch(function (err) {
            alert("Something went wrong.\nPlease Try again.");
        });
    }

    $scope.exportRecords = function () {
        $scope.export = {};
        $scope.export.start = new Date();
        $scope.export.end = new Date();

        $('#modalExport').modal('show');
    }
}])
.controller('applicantFaqCtrl', ['$scope', '$http', function ($scope, $http) {
    $scope.page = 1;
    $scope.items = 30;
    $scope.offset = 0;

    $scope.employment_types = [
        '','Employed', 'Unemployed', 'Displaced'
    ];

    $scope.attainments = [
        '',
        'No Formal Education',
        'Elementary Level',
        'Elementary Graduate',
        'High School level',
        'High School Graduate (Old Curriculum)',
        'Senior High School Graduate (New Curriculum)',
        'Vocational_course/Short_courses',
        'TESDA Graduate',
        'College Undergrad(1st -2nd yr level)',
        'Associate / 2yr Course Graduate',
        'College Undergrad(3rd -4th yr level)',
        'College_Graduate',
        'Masteral / Doctorate Degree',
    ];

    $scope.shifts = [
        '',
        'Day-Shift',
        'Mid-Shift',
        'Graveyard',
        'Any',
    ];

    $scope.toggles = [
        {id : '', text : 'All'},
        {id : 1, text : 'Yes'},
        {id : 0, text : 'No'},
    ];

    $scope.Math = window.Math;

    $http({
        url : '/api/applicant-faq',
        method : 'GET'
    }).then(function (output) {
        $scope.applicants = output.data.map(function (a) {
            a.name = a.firstname + ' ' + a.lastname;
            a.diploma = a.diploma ? a.diploma : 0;
            a.can_work_onsite = a.can_work_onsite ? a.can_work_onsite : 0;
            a.travel = a.travel ? a.travel : 0;
            a.field_work = a.field_work ? a.field_work : 0;
            a.relocate = a.relocate ? a.relocate : 0;
            a.work_from_home = a.work_from_home ? a.work_from_home : 0;
            a.experience = a.experience ? a.experience : '';
            return a;
        });
    });

    $scope.paginate = function (p) {
        $scope.page = $scope.page + p;
        $scope.offset = ($scope.page * $scope.items) - $scope.items;
    }
    $scope.goToPage = function(p) {
        $scope.page = p;
        $scope.offset = ($scope.page * $scope.items) - $scope.items;
    }

    $scope.viewRemarks = function (r) {
        alert(r);
    }
}])
.controller('applicantStatusController', ['$scope', '$http', function ($scope, $http) {
    $http({
        url : '/api/cm/applicant-status',
        method : 'GET'
    }).then(function (output) {
        $scope.applicants = output.data;
    });
    $scope.Math = window.Math;

    $scope.page = 1;
    $scope.offset = 0;
    $scope.items = 30;
    
    $scope.paginate = function (p) {
        $scope.page = $scope.page + p;
        $scope.offset = ($scope.page * $scope.items) - $scope.items;
    }
    $scope.goToPage = function(p) {
        $scope.page = p;
        $scope.offset = ($scope.page * $scope.items) - $scope.items;
    }

    $scope.deleteApplication = function (idx, a) {
        if(confirm('Are you sure?')) {
            $http({
                url : '/api/application/' + a.id,
                method : 'delete'
            }).then(function (output) {
                $scope.applicants.splice(idx, 1);
            }, function (err) {
                alert('something went wrong. \nPlease Try again');
            })
        }
    }

}])