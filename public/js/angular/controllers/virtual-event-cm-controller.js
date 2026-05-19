angular.module('virtualEventController', [])
.controller('virtualEventMegacontroller', ['$scope', '$http', 'CLIENT_URL', function ($scope, $http, CLIENT_URL) {
    $scope.events = [];
    $scope.all_events = [];
    $scope.exclusive_events = [];
    $scope.all_exclusive_events = [];
    $scope.client_url = CLIENT_URL;

    $scope.status = 'on-going';
    $http({
        url : '/api/virtual-events/all',
        method : 'GET'
    }).then(function (output) {
        $scope.all_events = output.data.mega.map(function (e) {
            let start_date = new Date(e.start_date);
            let end_date = new Date(e.end_date);

            if(start_date.getTime() <= Date.now() && end_date.getTime() >= Date.now()) {
                e.event_status = 'on-going';
            }
            else if(start_date.getTime() > Date.now()) {
                e.event_status = 'upcoming';
            }
            else {
                e.event_status = 'expired';
            }
            return e;
        });

        $scope.all_exclusive_events = output.data.exclusive.map(function (e) {
            let start_date = new Date(e.start_date);
            let end_date = new Date(e.end_date);

            if(start_date.getTime() <= Date.now() && end_date.getTime() >= Date.now()) {
                e.event_status = 'on-going';
            }
            else if(start_date.getTime() > Date.now()) {
                e.event_status = 'upcoming';
            }
            else {
                e.event_status = 'expired';
            }
            return e;
        });

        $scope.filterResults('on-going');
    });

    $scope.filterResults = function (status) {
        $scope.status = status;
        $scope.events = $scope.all_events.filter(function (e) {
            if(status == 'all') {
                return true;
            }
            return e.event_status == status;
        });

        $scope.exclusive_events = $scope.all_exclusive_events.filter(function (e) {
            if(status == 'all') {
                return true;
            }
            return e.event_status == status;
        });
    }

}])
.controller('virtualEventParticipantsController', ['$scope', '$http', '$location', function($scope, $http, $location) {
    var path = $location.path().split('/');
    $scope.id = path[path.length - 1];
    $scope.participants = [];
    $http({
        url : '/api/virtual-events/participants/' + $scope.id,
        method : 'GET'
    }).then(function (output) {
        $scope.event_details = output.data.details;
        $scope.event_details.start_date = new Date(output.data.details.start_date);
        $scope.event_details.end_date = new Date(output.data.details.end_date);
        $scope.participants = {
            major_sponsors : [],
            minor_sponsors : [],
            exhibitors : []
        };
        $scope.applicants = output.data.applicants;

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
    })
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
                event_id : ($scope.project ? $scope.project.id : 0)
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
                $scope.applicant_details.conversation_id = response.data.id;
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


}])
.controller('applicantStatusController', ['$scope', '$http', function ($scope, $http) {
    $http({
        url : '/api/cm/applicant-status',
        method : 'GET'
    }).then(function (output) {
        $scope.applicants = output.data;
    })
}])