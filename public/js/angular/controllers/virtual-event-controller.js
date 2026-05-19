angular.module('virtualEventController', [])
.controller('virtualEventCtrl', ['$scope', '$http', 'CLIENT_URL', function ($scope, $http, CLIENT_URL) {
    $scope.events = [];
    $scope.client_url = CLIENT_URL;
    $scope.search = {
        status : 'on-going'
    };
    $scope.years = [''];
    var current_year = new Date().getFullYear();
    for(var y = current_year + 2; y >= current_year - 10; y--) {
        $scope.years.push(y);
    }

    $scope.search.year_range = current_year;

    $http({
        url : '/api/virtual-events/all',
        method : 'GET'
    }).then(function (output) {
        $scope.mega_events = output.data.mega.map(function (e, idx) {
            var start = new Date(e.start_date + ' 00:00:00');
            var end = new Date(e.end_date + ' 23:59:59');
            var now = new Date();

            if(now < start) {
                e.status = 'coming soon';
            }
            else if(now >= start && now <= end) {
                e.status = 'on-going';
            }
            else {
                e.status = 'expired';
            }
            e.year_range = start.getFullYear() + '-' + end.getFullYear();
            e.idx = idx;
            return e;
        });

        $scope.exclusive_events = output.data.exclusive.map(function (e, idx) {
            var start = new Date(e.start_date);
            var end = new Date(e.end_date);
            var now = new Date();

            if(now < start) {
                e.status = 'coming soon';
            }
            else if(now >= start && now <= end) {
                e.status = 'on-going';
            }
            else {
                e.status = 'expired';
            }
            e.year_range = start.getFullYear() + '-' + end.getFullYear();
            e.idx = idx;
            return e;
        });

        console.log($scope.exclusive_events);
    });

    $scope.deleteEvent = function (idx, e) {
        if(confirm("Are you sure?")) {
            $http({
                url : '/api/virtual-events/mega/' + e.id,
                method : 'DELETE' 
            }).then(function () {
                $scope.mega_events.splice(idx, 1);
            }, function (err) {
                alert('Something went wrong.\nPlease Try Again.');
            });
        }
    }

    $scope.viewImage = function (id, title, image, type = 'mega') {
        $scope.banner = {
            title : title,
            image : 'https://magnusjobfair.com/uploads/virtual-events/' + type +'/' + id + '/' + image
        };
        $('#modalBanner').modal('show');
    }

    $scope.publishEvent = function (idx, e, type) {
        $http({
            url : '/api/virtual-events/' + e.id + '/publish',
            method : 'POST'
        }).then(function (output) {
            if(type == 1) {
                $scope.mega_events[idx].published = output.data.published;
            }
            else {
                $scope.exclusive_events[idx].published = output.data.published;
            }
        })
    }

    $scope.approveEvent = function (idx, e, type) {
        $http({
            url : '/api/virtual-events/' + e.id + '/approve',
            method : 'POST'
        }).then(function (output) {
            if(type == 1) {
                $scope.mega_events[idx].approved = output.data.approved;
            }
            else {
                $scope.exclusive_events[idx].approved = output.data.approved;
            }
        })
    }

}])
.controller('virtualEventParticipantsController', ['$scope', '$http', '$location', function($scope, $http, $location) {
    var path = $location.path().split('/');
    $scope.id = path[path.length - 1];
    $scope.participants = [];
    $scope.applicants_view = 'registered';
    $scope.applicant_search = '';
    $http({
        url : '/api/virtual-events/participants/' + $scope.id,
        method : 'GET'
    }).then(function (output) {
        $scope.participants = {
            major_sponsors : [],
            minor_sponsors : [],
            exhibitors : []
        };
        $scope.details = output.data.details;
        $scope.applicants = output.data.applicants;
        $scope.attendees = output.data.attendees;
        $scope.result_summary = output.data.result_summary;
        output.data.events.forEach(function (d) {
            if(d.package_type == 1) {
                $scope.participants.major_sponsors.push(d);
            }
            else if(d.package_type == 2) {
                $scope.participants.minor_sponsors.push(d);
            }
            else if(d.package_type == 3) {
                $scope.participants.exhibitors.push(d);
            }
        })
    });

    $scope.changeApplicantView = function(view) {
        $scope.applicants_view = view;
    }
}])
.controller('virtualEventParticipantDetailsController', ['$scope', '$http', '$location', function ($scope, $http, $location) {
    var path = $location.path().split('/');
    $scope.id = path[path.length - 1];

    $http({
        url : '/api/virtual-events/participant-details/' + $scope.id,
        method : 'GET'
    }).then(function (output) {
        $scope.event = output.data;
        $scope.event.details.links = JSON.parse(output.data.details.links);
        
        var full_address = [];
        if($scope.event.details.office_address) {
            full_address.push($scope.event.details.office_address);
        }
        if($scope.event.details.office_municipality) {
            full_address.push($scope.event.details.office_municipality);
        }
        if($scope.event.details.office_province) {
            full_address.push($scope.event.details.office_province);
        }

        $scope.event.details.full_address = full_address.join(',');
    })

    $scope.addJobVacancy = function () {
        $scope.job_vacancy = {};
        $('#jobVacanyModal').modal('show');
    }

    $scope.editJobVacancy = function (idx, j) {
        $scope.job_vacancy = angular.copy(j);
        $scope.job_vacancy.idx = idx;
        $('#jobVacanyModal').modal('show');
    }

    $scope.deleteJobVacancy = function (idx, j) {
        if(confirm('Are you sure?')) {
            $http({
                url : '/api/virtual-job-fair/job-vacancies/' + j.id,
                method : 'DELETE'
            }).then(function (output) {
                $scope.event.job_vacancies.splice(idx, 1);
            })
        }
    }

    $scope.saveJobVacancy = function () {
        $http({
            url : '/api/virtual-job-fair/job-vacancies/' + $scope.id,
            method : 'POST',
            data : $scope.job_vacancy,
            headers : {
                ContentType : 'application/x-www-form-urlencoded'
            }
        }).then(function (output) {
            if($scope.job_vacancy.id == undefined) {
                $scope.event.job_vacancies.push(output.data);
            }
            else {
                $scope.event.job_vacancies[$scope.job_vacancy.idx] = output.data;
            }

            $('#jobVacanyModal').modal('hide');
        })
    }

    $scope.getUsers = function () {
        $http({
            url : '/api/virtual-events/participant-details/' + $scope.id + '/users',
            method : 'GET'
        }).then(function (output) {
            $scope.users = output.data;
            $('#usersModal').modal('show');
        })
    }

    $scope.addRecruiter = function (idx, u) {
        $http({
            url : '/api/virtual-events/participant-details/'+ $scope.id +'/users',
            method : 'POST',
            data : {user_id : u.id},
            headers : {
                ContentType : 'application/x-www-form-urlencoded'
            }
        }).then(function (output) {
            $scope.users.splice(idx, 1);
            $scope.event.recruiters = output.data;
        }, function (err) {
            alert(err.data.message)
        })
    }

    $scope.removeRecruiter = function (idx, r) {
        if(confirm("Are you sure you want to remove this recruiter from the event?")) {
            $http({
                url : '/api/virtual-events/participant-details/'+ $scope.id +'/users/' + r.id,
                method : 'DELETE'
            }).then(function (output) {
                $scope.event.recruiters.splice(idx, 1);
            });
        }
    }
}])
.controller('virtualEventVisitorController', ['$scope', '$http', '$location', function ($scope, $http, $location) {
    var location = $location.path().split('/');
    $scope.id = location[3];

    $http({
        url : '/api/cm/virtual-events/' + $scope.id + '/visitors/active',
        method : 'GET'
    }).then(function (output) {
        $scope.company = output.data.company;
        $scope.active_visitors = output.data.visitors;
    })
}])
.controller('virtualEventRoomController', ['$scope', '$http', '$location', '$interval',
    function ($scope, $http, $location, $interval) {

    var location = $location.path().split('/');
    $scope.project_id = location[location.length - 2];
    $http({
        url : '/api/virtual-events/participant-details/'+ $scope.project_id  +'/virtual-room',
        method : 'GET'
    }).then(function (output) {
        $scope.project = output.data;
        $scope.project.links = JSON.parse(output.data.links);
        $scope.project.files = JSON.parse(output.data.files);
    });

    $scope.final_status = [
        'On-Process',
        'Mismatch',
        'Qualified',
        'Failed',
        'Shortlisted/Near Hire',
        'Passed',
        'HOTS',
        'Hired',
        'Withdrawn'
    ];
    $scope.progress = [
        '','waiting', 'on-going', 'done'
    ];

    $scope.filter = {
        progress : ''
    }

    $scope.chatbox_open = false;

    $scope.getApplicants = function (status = '') {
        $http({
            url : '/api/virtual-events/participant-details/' + $scope.project_id + '/applicants',
            method : 'GET',
            params : {
                status : status, 
                project_id : $scope.project_id, 
                event_id : ($scope.project != undefined ? $scope.project.id : 0)
            }
        }).then(function (output) {
            if(JSON.stringify(output.data) != angular.toJson($scope.applicants)) {
                $scope.applicants = output.data.map(function (a, idx) {
                    a.idx = idx;
                    return a;
                });
                
                if($scope.applicants.length > 0) {
                    if(!$scope.applicant_details) {
                        $scope.getDetails($scope.applicants[0]);
                    }
                }
            }
        });
    }

    $scope.filterApplications = function (status) {
        $scope.filter.progress = status;
        $scope.getApplicants(status);
    }

    $scope.openChatbox = function (v) {
        $http({
            url : '/api/virtual-room/chats/' + $scope.applicant_details.conversation_id,
            method : 'GET'
        }).then(function (output) {
            $scope.messages = output.data.map(function (m) {
                m.date_sent = new Date(m.created_at).getTime();
                return m;
            });
            
            $scope.applicants[$scope.applicant_details.idx].is_read = 1;

            setTimeout(function (output) {
                $('.direct-chat-messages').animate({
                    scrollTop: $('#chat-cont').height()
                }, 500);
            }, 300);
        });
        $scope.chatbox_open = v;
    }

    $scope.getTime = function (date) {
        return new Date(date).getTime();
    }

    $scope.setOnlineStatus = function (is_online) {
        $http({
            url : '/api/virtual-room/online-status/' + $scope.project_id,
            method : 'PUT',
            data : {is_online : is_online},
            headers : {
                ContentType : 'application/x-www-form-urlencoded'
            }
        }).then(function (output) {
            $scope.is_online = output.data.is_online;
        })
    }

    $scope.getDetails = function (a) {
        $http({
            url : '/api/virtual-room/details/' + a.id,
            method : 'GET'
        }).then(function (output) {
            $scope.applicant_details = output.data;
            $scope.applicant_details.conversation_id = a.conversation_id;
            $scope.applicant_details.idx = a.idx;
            $scope.applicant_details.uploaded_files = JSON.parse(output.data.uploaded_files);

            $scope.chatbox_open = false;
        });
    }

    $scope.sendMessage = function (message) {
        $scope.sending_message = true;
        $http({
            url : '/api/virtual-room/chats/' + $scope.applicant_details.id,
            method : 'POST',
            data : {
                message : message, 
                user_id : $scope.applicant_details.applicant_user_id, 
                conversation_id : $scope.applicant_details.conversation_id
            },
            headers : {
                ContentType : 'application/x-www-form-urlencoded'
            }
        }).then(function (output) {
            $scope.messages = output.data.map(function (m) {
                m.date_sent = new Date(m.created_at).getTime();
                return m;
            });

            setTimeout(function () {
                $('.direct-chat-messages').animate({
                    scrollTop: $('#chat-cont').height()
                }, 500);
            }, 100);

            $scope.message = null;
            $scope.sending_message = false;
        });
    }

    $scope.admitApplicant = function (details) {
        $http({
            url : '/api/virtual-room/admit-applicant/' + details.id,
            method : 'POST',
        }).then(function (output) {
            var response = output.data;
            if(response.status == 'success') {
                $scope.applicant_details = null;
                $scope.getApplicants();
            }
            else {
                alert();
            }
        }, function () {

        })
    }

    $scope.saveApplicationDetails = function () {
        $http({
            url : '/api/virtual-room/application/' + $scope.applicant_details.id + '/update',
            method : 'PUT',
            data : $scope.applicant_details,
            headers : {
                ContentType : 'application/x-www-form-urlencoded'
            }
        }).then(function (output) {
            alert('Details have been saved!')
        }, function (err) {
            alert('Something went wrong.\nPlease Try again.')
        })
    }

    $scope.getApplicants();

    $interval(function () {
        if($scope.applicant_details) {
            $http({
                url : '/api/virtual-room/conversation-updates',
                method : 'GET',
                params : {
                    chatbox_open : $scope.chatbox_open, 
                    conversation_id : $scope.applicant_details.conversation_id,
                    project_id : $scope.project.project_id,
                    event_id : $scope.project.id,
                    recruiter_id : $scope.recruiter_online_id ? $scope.recruiter_online_id : null
                }
            }).then(function (output) {
                $scope.recruiter_online_id = output.data.recruiter_id;
                if(output.data.has_updates == 1) {
                    $scope.getApplicants($scope.filter.progress);
                }
                if(output.data.new_chats > 0) {
                    $http({
                        url : '/api/virtual-room/chats/' + $scope.applicant_details.conversation_id,
                        method : 'GET'
                    }).then(function (output) {
                        $scope.messages = output.data.map(function (m) {
                            m.date_sent = new Date(m.created_at).getTime();
                            return m;
                        });
                        
                        $scope.applicants[$scope.applicant_details.idx].is_read = 1;
            
                        setTimeout(function (output) {
                            $('.direct-chat-messages').animate({
                                scrollTop: $('#chat-cont').height()
                            }, 500);
                        }, 300);
                    });
                }

                $scope.online = [];
                output.data.online.forEach(function (o) {
                    $scope.online.push(o.user_id);
                })
            });
        }
        else {
            $scope.getApplicants();
        }
        
    }, 10000);


}]);