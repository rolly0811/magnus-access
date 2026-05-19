angular.module('newsfeedController', [])
.controller('newsfeedCtrl', ['$scope', '$http','$sce', function($scope, $http, $sce) {
    $posts = [];
    $http({
        url : '/api/newsfeed-posts',
        method : 'GET'
    }).then(function (output) {
        $scope.newsfeeds = output.data.map(function (n, idx) {
            n.media_file = JSON.parse(n.media_file);
            n.created_at = new Date(n.created_at).getTime();
            n.idx = idx;
            if(n.media_type == 'video_link') {
                n.link = $sce.trustAsResourceUrl('https://www.youtube.com/embed/' + n.media_file[0]);
            }
            return n;
        });
    });

    $scope.approvePost = function (n) {
        if(confirm("Are you sure you want to approve this post?")) {
            $http({
                url : '/api/newsfeed-posts/' + n.id + '/approve',
                method : 'POST'
            }).then(function (output) {
                $scope.newsfeeds[n.idx].approved = 1;
            }, function (err) {
                console(err.data);
            });
        }
    }

    $scope.rejectPost = function (n) {
        if(confirm("Are you sure you want to reject this post?")) {
            $http({
                url : '/api/newsfeed-posts/' + n.id + '/reject',
                method : 'POST'
            }).then(function (output) {
                $scope.newsfeeds[n.idx].approved = 2;
            }, function (err) {
                console(err.data);
            });
        }
    }

    $scope.deletePost = function (idx, p) {
        if(confirm('Are you sure?')) {
            $http({
                url : '/api/newsfeed-posts/' + p.id,
                method : 'DELETE'
            }).then(function (output) {
                $scope.newsfeeds.splice(idx, 1);
            });
        }
    }

    $scope.updateMediaType = function(type) {
        if($scope.media_type == type) {
            $scope.media_type = null;
        }
        else {
            $scope.media_type = type;
        }
    }

    $scope.viewComments = function (id) {
        $scope.comments = [];
        $('#modalComments').modal('show');
        $http({
            url : '/api/newsfeed-posts/'+ id +'/comments',
            method : 'GET'
        }).then(function (output) {
            $scope.comments = output.data.map(function (c) {
                c.created_at = new Date(c.created_at).getTime();
                return c;
            });
        }, function (err) {
            alert(err.data);
        })
    }
}])