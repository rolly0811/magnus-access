angular.module('careerManagerController', [])
.controller('faqCtrl', ['$scope', '$http', '$location', '$window',  function ($scope, $http, $location, $window) {
    $scope.faq = {};
    $scope.employment_types = [
        'Employed', 'Unemployed', 'Displaced'
    ];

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

    $scope.shifts = [
        'Day-Shift',
        'Mid-Shift',
        'Graveyard',
        'Any',
    ];

    $scope.industries = [
        'Advertising',
        'Agriculture',
        'Automotive',
        'BPO/Call Center',
        'Communications',
        'Construction',
        'Creative',
        'Education',
        'Electronics',
        'Engineering',
        'Entertainment',
        'Energy',
        'Fashion',
        'Fitness',
        'Finance/Banking',
        'Food',
        'Green',
        'Health Care/Hospital',
        'Heavy Equipment',
        'Hospitality/Tourism',
        'Human Resources',
        'IT/Computer',
        'Infrastructure/Building',
        'Manufacturing',
        'Mass Media',
    ];

    $scope.progress_remarks = [
        'Hired',
        'On- going',
        'Not selected - Wcc Local',
        'Not selected - Wcc prefer WFH',
        'Not selected - Wcc Educ Failed',
        'Passed complete for Workday',
        'Application Withdrawn',
        'Not Selected - Recently Applied',
        'Pending (no wd no req)',
        'Not selected - Educ Failed',
        'Not selected - No CC experience',
        'Endorsed but Failed',
        'Passed waiting to complete resume',
        'Not selected - Wcc Exp Failed',
        'Endorsed Waiting for results',
        'Not selected - Wcc Com Failed',
        'Application Withdrawn due to WD',
        'Did not accept Offer',
        'Endorsed - Reprofiled',
        'For Clients interview',
        'For Further Interview',
        'Not selected - Currently Employed',
        'Not selected - No industry experience',
        'Not selected - Wcc High Salary expectation',
        'Scheduled - Passed Initial by  CM',
        'Stand-By For future opening (client)',
        'Waiting for Schedule',
        'Waiting for Typing test / With Resume',
        'Waiting for Typing test & Resume',
        'Waiting to complete Workday'
    ];

    $scope.final_status_list = [
        'Not qualified ',
        'Shortlisted',
        'Failed',
        'Passed',
        'Hired',
    ];
    
    var path = $location.path().split('/');
    $scope.id = path[path.length - 2];

    $scope.applicant = {};
    $scope.experiences = [];

    $http({
        url : '/api/masterlist',
        params : {s : 'cities;companies;virtual-events'},
        method : 'GET'
    }).then(function (output) {
        $scope.cities = output.data.cities;
        $scope.companies = output.data.companies;
        $scope.virtual_events = output.data.virtual_events;

        $http({
            url : '/api/cm/applicants/'+ $scope.id +'/faq',
            method : 'GET'
        }).then(function (output) {
            $scope.applications = output.data.applications;
            $scope.experiences = output.data.experiences.map(function (e) {
                e.start_date = new Date(e.start_date);
                e.end_date = e.end_date ? new Date(e.end_date) : null;
    
                return e;
            });
            $scope.transactions = output.data.transactions;
            $scope.questions = output.data.questions;
            $scope.applicant = output.data.applicant;
            $scope.applicant.birthdate = new Date($scope.applicant.birthdate);
            $scope.applicant.prev_application_date = $scope.applicant.prev_application_date ? new Date($scope.applicant.prev_application_date) : null;
            $scope.applicant.prev_employee_date = $scope.applicant.prev_employee_date ? new Date($scope.applicant.prev_employee_date) : null;

            if($scope.applicant.govt_ids) {
                $scope.govt_ids = JSON.parse($scope.applicant.govt_ids);
            }
            else {
                $scope.govt_ids = {
                    1 : 0,
                    2 : 0,
                    3 : 0,
                    4 : 0,
                    5 : 0,
                    6 : 0,
                    7 : 0,
                    8 : 0,
                    9 : 0,
                    10 : 0,
                    11 : 0,
                    12 : 0,
                    13 : 0,
                    14 : 0,
                    15 : 0,
                    16 : 0,
                };
            }

        }, function(err) {
            alert("Something went wrong.\nPlease Try Again.");
        }); 
    });
    
    $scope.getBirthdate = function (birthdate) {
        var birthdate = new Date(birthdate).getTime();
        var current_date = new Date();

        var diff =(current_date - birthdate) / 1000;
        diff /= (60 * 60 * 24);
        return Math.abs(Math.floor(diff/365.25));
    }
    
    $scope.addExperience = function () {
        $scope.experiences.push({id : 0});
    }

    $scope.removeExperience = function (idx) {
        if(confirm('Are you sure?')) {
            $scope.experiences.splice(idx, 1);
        }
    }

    $scope.saveFAQ = function () {
        $scope.applicant.govt_ids = JSON.stringify($scope.govt_ids);
        $scope.applicant.experiences = $scope.experiences.map(function(e) {
            var end_date = new Date(e.end_date);
            if(end_date.getFullYear() == 1970) {
                e.end_date = null;
            }

            return e;
        });
        $scope.applicant.questions = $scope.questions;
        $http({
            url : '/api/cm/applicants/' + $scope.id + '/faq',
            method : 'POST',
            data : $scope.applicant,
            headers : {
                ContentType : 'application/x-www-form-urlencoded'
            }
        }).then(function(output) {
            alert("Details have been updated!");
            $window.location.reload();
        })
    }

    $scope.addTransaction = function () {
        $scope.call_status_list = ['Interviewed', 'Ringing', 'CBR', 'Incorrect Number',  'Not Interested', 'For Other Industries', 'For Other BPO'];
        $scope.transaction = {id : 0, date_time : new Date()};
        $('#modalTransaction').modal('show');
    }

    $scope.saveTransaction = function () {
        $http({
            url : '/api/cm/applicants/' + $scope.id +'/transaction',
            method : 'POST',
            data : $scope.transaction,
            headers : {
                ContentType : 'application/x-www-form-urlencoded'
            }
        }).then(function (output) {
            $scope.transactions.push(output.data);

            $('#modalTransaction').modal('hide');
        });
    }

    $scope.deleteTransaction = function(idx, t) {
        if(confirm('Are you sure?')) {
            $http({
                url : '/api/cm/applicants/' + $scope.id + '/transaction/' + t.id,
                method : 'DELETE'
            }).then(function (output) {
                $scope.transactions.splice(idx, 1);
            })
        }
    }


    $scope.addApplication = function () {
        $scope.application = {id : 0};
        $('#modalApplication').modal('show');
    }

    $scope.getCompaniesByEvent = function (id) {
        $http({
            url : '/api/virtual-events/participants/' + id,
            method : 'GET'
        }).then(function (output) {
            $scope.event_participants = output.data.events.map(function (c) {
                if(c.category_id == 6) {
                    if(c.package_type == 1) {
                        c.company_name2 = c.company_name +  '(Major Sponsor)';
                    }
                    if(c.package_type == 2) {
                        c.company_name2 = c.company_name +  '(Minor Sponsor)';
                    }
                    if(c.package_type == 3) {
                        c.company_name2 = c.company_name +  '(Exhibitor)';
                    }
                }
                else {
                    c.company_name2 = c.company_name;
                }

                return c;
            });
        })
    }

    $scope.getJobVacanciesByProject = function (id) {
        $http({
            url : '/api/virtual-job-fair/job-vacancies/' + id,
            method : 'GET'
        }).then(function (output) {
            $scope.job_vacancies = output.data;
        })
    }

    $scope.saveApplication = function () {
        $scope.application.applicant_id = $scope.id;
        $scope.application.user_id = $scope.applicant.user_id;

        $http({
            url : '/api/cm/submit-application',
            method : 'POST',
            data : $scope.application,
            headers : {
                ContentType : 'application/x-www-form-urlencoded'
            }
        }).then(function (output) {
            $scope.applications.push(output.data);
            
            $('#modalApplication').modal('hide');
        }, function (err) {
        })
    }

}])
.controller('additionalQuestionCtrl', ['$scope', '$http', function ($scope, $http) {
    $http({
        url : '/api/cm/faq/additional-questions',
        method : 'GET'
    }).then(function (output) {
        $scope.questions = output.data;
    });

    $scope.addQuestion = function() {
        $scope.question = {id : 0};
        $('#modalQuestion').modal('show');
    }

    $scope.saveQuestion = function() {
        $http({
            url : '/api/cm/faq/additional-questions',
            method : 'POST',
            data : $scope.question,
            headers : {
                ContentType : 'application/x-www-form-urlencoded'
            }
        }).then(function (output) {
            if($scope.question.id > 0) {
                $scope.questions[$scope.question.idx] = output.data;
            }
            else {
                $scope.questions.push(output.data);
            }

            $('#modalQuestion').modal('hide');
        })
    }

    $scope.editQuestion = function (idx, q) {
        $scope.question = angular.copy(q);
        $scope.question.idx = idx;
        $('#modalQuestion').modal('show');
    }

    $scope.deleteQuestion = function (idx, q) {
        if(confirm('Are you sure?')) {
            $http({
                url : '/api/cm/faq/additional-questions/' + q.id,
                method : 'DELETE',
            }).then(function (output) {
                $scope.questions.splice(idx, 1);
            }, function (err) {
                alert(err.data.message);
            })
        }
    }

}])