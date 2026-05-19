angular.module('featuredCompanyController', [])
.controller('featuredCompanyList', ['http', '$scope', function (http, $scope) {
    $scope.searchType = 'job_title';
    $scope.filterOptions = [
        {key : 'job_title', text : 'Job Title'},
        {key : 'job_description', text : 'Job Description'},
        {key : 'qualifications', text : 'Qualifications'},
    ];
    $scope.status = 'active';

    $scope.featured = [];

    $scope.paginate = function(p) {
        $scope.page = $scope.page + p;
        $scope.offset = ($scope.page * $scope.items) - $scope.items;
    }

    $scope.goToPage = function(page) {
        $scope.page = page;
        $scope.offset = ($scope.page * $scope.items) - $scope.items;
    }

    $scope.filterResults = function (status) {
        $scope.page = 1;
        $scope.offset = ($scope.page * $scope.items) - $scope.items;

        $scope.status = status;
        $scope.loading = true;
        http.getFeaturedCompanies(status).then(function (output) {
            $scope.featured = output.data.map(function (f) {
                f.subscription = new Date(f.subscription_start).toLocaleDateString('en-us') + ' - ' + new Date(f.subscription_end).toLocaleDateString('en-us');
                f.project_status_text = $scope.project_status[f.project_status];
                f.job_title = f.job_title ? f.job_title : '';
                f.job_description = f.job_description ? f.job_description : '';
                f.qualifications = f.qualifications ? f.qualifications : '';
                return f;
            });
            $scope.loading = false;
        }, function (err) {
            $scope.loading = false;
        });
    }

    $scope.filterResults($scope.status);

    $scope.page = 1;
    $scope.offset = 0;
    $scope.items = 30;

    $scope.Math = window.Math;
}])
.controller('featuredCompanyDetails', ['http', '$location', '$scope', function (http, $location, $scope) {
    $scope.featured = {};
    $scope.loading = false;
    var path = $location.path().split('/');
    var id = path[path.length - 1];

    ClassicEditor
        .create( document.querySelector('#editor1') )
        .then( editor => {
            $scope.editor1 = editor;
        })
        .catch( error => {
            console.error( error );
    });

    ClassicEditor
        .create( document.querySelector('#editor2') )
        .then( editor => {
            $scope.editor2 = editor;
        })
        .catch( error => {
            console.error( error );
    });

    ClassicEditor
        .create( document.querySelector('#editor3') )
        .then( editor => {
            $scope.editor3 = editor;
        })
        .catch( error => {
            console.error( error );
    });

    $scope.loadData = function () {
        http.getFeaturedCompanyDetailsByProject(id).then(function (output) {
            $scope.featured = output.data;
            $scope.featured.job_vacancies.map(function(v, idx) {
                v.idx = idx;
                return v;
            });
        });
    }

    $scope.dateFormat = function (d) {
        return new Date(d).toLocaleDateString('en-us');
    }

    $scope.addJobVacany = function () {
        $scope.vacancy = {}
        $('#modalJobVacancy').modal('show');
    }

    $scope.editJobVacancy = function (j) {
        $scope.vacancy = angular.copy(j);
        $scope.editor1.setData(j.job_description);
        $scope.editor2.setData(j.qualifications);
        $scope.editor3.setData(j.compensation);
        $('#modalJobVacancy').modal('show');
    }

    $scope.deleteJobVacancy = function(j) {
        if(confirm("Are you sure you want to delete this record? \n\nNote: You can't undo this action.")) {
            http.deleteJobVacancy(j.company_id, j.id).then(function() {
                var idx = j.idx;
                $scope.featured.job_vacancies.splice(idx, 1);    
            }, function(err) {
                console.log(err)
            });
        }
    }

    $scope.viewQualifications = function (j) {
        $scope.job_details = angular.copy(j);

        $('#qualifications-modal').modal('show');
    }

    $scope.viewDescription = function (j) {
        $scope.job_details = angular.copy(j);

        $('#description-modal').modal('show')
    }

    $scope.viewCompensation = function(j) {
        $scope.job_details = angular.copy(j);

        $('#compensation-modal').modal('show')
    }

    
    $scope.submitJobInfo = function() {
        $scope.loading = true;

        var request_data = $scope.vacancy;
        request_data.job_description = $scope.editor1.getData(); 
        request_data.qualifications = $scope.editor2.getData(); 
        request_data.compensation = $scope.editor3.getData(); 
        if(request_data.id == undefined) {
            http.addFeaturedCompanyVacancy(id, request_data).then(function(output) {
                $scope.loadData();
                $scope.loading = false;
                $('#modalJobVacancy').modal('hide');
            }, function (err) {
                $scope.loading = false;
                console.log(err);
            })
        }
        else {
            http.updateFeaturedCompanyVacancy(id, request_data).then(function(output) {
                $scope.loadData();
                $scope.loading = false;
                $('#modalJobVacancy').modal('hide');
            }, function (err) {
                $scope.loading = false;
                console.log(err);
            })
        }
        
    }

    $scope.viewApplications = function (v) {
        $scope.job_details = v;

        http.getApplicantsByJobVacancy(v.id).then(function (output) {
            $scope.applicants = output.data;
            $('#applicants-modal').modal('show');
        }, function (err) {
            alert('Something went wrong.\nPlease Try again.');
        });
    }

    $scope.editRemarks = function (idx, applicant) {
        $scope.applicant = angular.copy(applicant);
        $scope.applicant.idx = idx;

        $('#applicant-remarks-modal').modal('show');
    }

    $scope.saveRemarks = function () {
        http.saveFeaturedApplicantRemarks($scope.applicant.application_id, $scope.applicant.remarks).then(function(output) {
            $scope.applicants[$scope.applicant.idx].remarks = output.data.remarks;
            $('#applicant-remarks-modal').modal('hide');
        });
    }

    $scope.loadData();
}])