angular.module('eventController', [])
.controller('eventListController', ['$scope', 'http', function ($scope, http) {
    $scope.categories = [
        {id : '', description : 'All'}
    ];
    $scope.status = [
        { id : '', description : 'All' },
        { id : 'Coming Soon', description : 'Coming Soon' },
        { id : 'Active', description : 'Active' },
        { id : 'Inactive', description : 'Inactive' },
    ];
    $scope.search = {};

    http.getCategories().then(function (output) {
        var response = output.data;
        response.forEach(function (d) {
            $scope.categories.push({
                id : d.id,
                description : d.description
            });
        });
    });

    $scope.loadData = function () {
        http.getEvents().then(function (output) {
            $scope.events = output.data.map(function (event) {
                var dates_arr = event.full_dates.split(',');
                var start = new Date(dates_arr[0]);
                var end = new Date(dates_arr[dates_arr.length -1]);
                var date_now = new Date();
                if(date_now >= start && date_now <= end) {
                    event.status = 'Active';
                }
                else {
                    if(date_now > end) {
                        event.status = 'Inactive'
                    }
                    else if(date_now < start) {
                        event.status = 'Coming Soon'
                    }
                }

                event.created_at = new Date(event.created_at).toLocaleDateString('en-us');
                return event;
            });
        });
    }

    $scope.loadData();

    $scope.deleteEvent = function (e) {
        if(confirm("Are you sure?")) {
            http.deleteEvent(e.id).then(function () {
                $scope.loadData();
            })
        };
    }
}])
.controller('addEventController', ['$scope', 'http', '$location', '$window',  function ($scope, http, $location, $window) {
    $scope.base = new Date();
    $scope.date = new Date();
    $scope.event = {
        category_id : 1,
        status : 'Coming Soon',
        time_from : new Date('2021-01-01 08:00:00'),
        time_to : new Date('2021-01-01 17:00:00'),
        dates : [
            {date : new Date()}
        ]
    };
    $scope.editor = {};

    ClassicEditor
        .create( document.querySelector('.ng-editor') )
        .then( editor => {
            $scope.editor = editor;
        })
        .catch( error => {
            console.error( error );
    });

    $scope.banner_image = null;
    $scope.categories = [];
    $scope.companies = [];

    $scope.$watch('banner', function () {
        files = document.getElementById('banner').files;
        if (FileReader && files && files.length) {
            var fr = new FileReader();
            fr.onload = function () {
                document.getElementById('banner-img').src = fr.result;
                $scope.event.banner = fr.result;
            }
            fr.readAsDataURL(files[0]);
        }
    });

    http.getPropertyList().then(function (output) {
        $scope.categories = output.data.categories;
        $scope.companies = output.data.companies;
    }, function (err) {
        alert('Something went wrong.\nPlease try again.');
        $location.reload();
    });

    $scope.showDatePicker = function (d) {
        $('#datepicker').modal('show');

        $scope.selectDate = function () {
            d.date = $scope.date.toLocaleDateString('en-us');
            $('#datepicker').modal('hide');
        }
    }

    $scope.removeDate = function (idx) {
        $scope.event.dates.splice(idx, 1);
    }

    $scope.addDate = function () {
        $scope.event.dates.push(
            {date : new Date() }
        );
    }
    $scope.openImagePicker = function () {
        document.getElementById('banner').click();
    }

    $scope.selectImage = function (file) {
        var tgt = window.event.srcElement,
        files = tgt.files;

        if (FileReader && files && files.length) {
            var fr = new FileReader();
            fr.onload = function () {
                document.getElementById('banner-img').src = fr.result;
                $scope.event.banner = fr.result;
            }
            fr.readAsDataURL(files[0]);
        }
    } 
    $scope.saveEvent = function () {
        var formData = new FormData();
        formData.append('category_id', $scope.event.category_id);
        formData.append('company_id', $scope.event.company_id);
        formData.append('banner', $scope.banner);
        formData.append('event_id', $scope.event.event_id);
        formData.append('title', $scope.event.title);
        formData.append('description', $scope.editor.getData());
        formData.append('location', $scope.event.location);
        formData.append('status', $scope.event.status);
        formData.append('time_from', $scope.event.time_from.toLocaleString());
        formData.append('time_to', $scope.event.time_to.toLocaleString());
        formData.append('dates', JSON.stringify($scope.event.dates));

        http.saveEvent(formData).then(function (output) {
            $window.location.href="/events/list";
        }, function (error) {
            if(error.status == 422) {
                var errors = '';
                for(i in error.data.errors) {
                    errors += error.data.errors[i][0] + '\n';
                }
                alert(errors);
            }
        })
    }
}])
.controller('editEventController', ['$scope', 'http', '$location', '$window', function ($scope, http, $location, $window) {
    var location = $location.path().split('/');

    $scope.base = new Date();
    $scope.date = new Date();

    $scope.categories = [];
    $scope.id = location[location.length - 1];
    $scope.event = {};

    http.getEventDetails($scope.id).then(function (output) {
        var response = output.data;
        $scope.categories = response.categories;
        $scope.companies = response.companies;
        $scope.event = response.details;
        $scope.event.time_from = new Date('2021-01-01 ' + $scope.event.time_from);
        $scope.event.time_to = new Date('2021-01-01 ' + $scope.event.time_to);
        $scope.event.banner_changed = false;
        $scope.editor.setData(response.details.description);
        $scope.event.dates = response.dates.map(function (d) {
            d.date =  new Date(d.event_date);
            return d;
        });

    });

    ClassicEditor
        .create( document.querySelector('.ng-editor') )
        .then( editor => {
            $scope.editor = editor;
        })
        .catch( error => {
            console.error( error );
    });

    $scope.$watch('banner', function () {
        if(document.getElementById('banner')) {
            files = document.getElementById('banner').files;
            if (FileReader && files && files.length) {
                var fr = new FileReader();
                fr.onload = function () {
                    document.getElementById('banner-img').src = fr.result;
                    $scope.event.banner = fr.result;

                    console.log(fr.result);
                }
                fr.readAsDataURL(files[0]);
            }
        }
    });

    $scope.openImagePicker = function () {
        document.getElementById('banner').click();
    }

    $scope.$watch('banner', function (b) {
        if(b != undefined) {
            files = document.getElementById('banner').files;
            if (FileReader && files && files.length) {
                var fr = new FileReader();
                fr.onload = function () {
                    document.getElementById('banner-img').src = fr.result;
                    $scope.event.banner = fr.result;
                    $scope.event.banner_changed = true;
                }
                fr.readAsDataURL(files[0]);
            }
        }
    });

    $scope.showDatePicker = function (d) {
        $('#datepicker').modal('show');

        $scope.selectDate = function () {
            d.date = $scope.date.toLocaleDateString('en-us');
            $('#datepicker').modal('hide');
        }
    }

    $scope.removeDate = function (idx) {
        $scope.event.dates.splice(idx, 1);
    }

    $scope.addDate = function () {
        $scope.event.dates.push(
            {id : 0, date : new Date().toLocaleDateString('en-us'), hour : '08', 'minute' : '00', 'meridian' : 'AM'}
        );
    }

    $scope.updateEvent = function () {
        var formData = new FormData();
        formData.append('id', $scope.event.id);
        formData.append('category_id', $scope.event.category_id);
        formData.append('company_id', $scope.event.company_id);
        formData.append('event_id', $scope.event.event_id);
        formData.append('category_id', $scope.event.category_id);
        formData.append('title', $scope.event.title);
        formData.append('description', $scope.editor.getData());
        formData.append('location', $scope.event.location);
        formData.append('status', $scope.event.status);
        formData.append('time_from', $scope.event.time_from.toLocaleString());
        formData.append('time_to', $scope.event.time_to.toLocaleString());
        formData.append('dates', JSON.stringify($scope.event.dates));

        if($scope.event.banner_changed) {
            formData.append('banner', $scope.banner);
        }

        http.updateEvent($scope.event.id, formData).then(function (output) {
            $window.location.href="/events/list"
        }, function (error) {
            if(error.status == 422) {
                var errors = '';
                for(i in error.data.errors) {
                    errors += error.data.errors[i][0] + '\n';
                }
                alert(errors);
            }
        })
    }


}])