@extends('layouts.admin')
@section('content')
<div ng-controller="newsfeedCtrl">
  <section class="content-header">
    <h1>
      Newsfeed
    </h1>
    <ol class="breadcrumb">
      <li><a href="/companies/list"><i class="fa fa-home"></i> Home</a></li>
      <li><a href="/events/list"><i class="fa fa-calendar"></i> Newsfeed</a></li>
    </ol>
  </section>

  <!-- Main content -->
  <section class="content container-fluid">
    <form action="" method="post" enctype="multipart/form-data">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h1 class="box-title">Create A Post</h1>
            </div>
            <div class="box-body">
                <div class="form-group">
                    <textarea name="content" rows="5" class="form-control input-sm editor"></textarea>
                </div>
                <div class="form-group">
                    <button type="button" class="btn btn-xs" 
                        ng-class="media_type == 'photo' ? 'btn-primary' : 'btn-default'"
                        ng-click="updateMediaType('photo')">
                        <i class="fa fa-image"></i> Photo
                    </button>
                    <button type="button" class="btn btn-xs btn-default" 
                        ng-class="media_type == 'video' ? 'btn-primary' : 'btn-default'"
                        ng-click="updateMediaType('video')">
                        <i class="fa fa-film"></i> Video
                    </button>
                    <button type="button" class="btn btn-xs btn-default" 
                        ng-class="media_type == 'video_link' ? 'btn-primary' : 'btn-default'"
                        ng-click="updateMediaType('video_link')">
                        <i class="fa fa-youtube"></i> Youtube ID
                    </button>
                    <input type="hidden" name="media_type" value="@{{ media_type }}">
                    {{ csrf_field() }}
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <input type="file" name="photos[]" multiple accept="image/*" ng-if="media_type == 'photo'">
                        <input type="file" name="video" accept="video/mp4" ng-if="media_type == 'video'">
                        <div class="input-group" ng-if="media_type == 'video_link'">
                            <input type="text" name="video_link" class="form-control input-sm"/>
                            <div class="input-group-btn">
                                <a target="_blank" href="https://magnusjobfair.com/template/images/youtube.png" class="btn btn-sm btn-info">
                                    <i class="fa fa-question-circle-o"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box-footer text-right">
                <button class="btn btn-sm btn-primary">
                    <i class="fa fa-check"></i> Submit
                </button>
            </div>
        </div>
    </form>
    <div class="box box-primary">
        <div class="box-header with-border">
            <h1 class="box-title">Posts</h1>
        </div>
        <div class="box-body">
            <ul class="post">
                <li class="post-item" ng-repeat="(idx, n) in newsfeeds">
                    <div class="post-container">
                        <div class="avatar">
                            <img src="https://magnusjobfair.com/template/images/noimage.jpg" width="45" alt="">
                        </div>
                        <div class="post-content">
                            <div class="name">
                                <div class="row">
                                    <div class="col-xs-6">
                                        <label>@{{ n.name }}</label> | <a ng-click="deletePost(idx, n)" class="text-red"><u>Delete</u></a>
                                    </div>
                                    <div class="col-xs-6 text-right">
                                        <span class="post-date">@{{ n.created_at | date : 'dd-MMM-yyyy hh:mm a' }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="post-text">
                                <div ng-bind-html="n.content"></div>
                                <div id="carousel-@{{ n.idx }}" class="carousel slide bg-black mt-15" data-ride="carousel" ng-if="n.media_type == 'photo'">
                                    <!-- Indicators -->
                                    <ol class="carousel-indicators">
                                        <li data-target="#carousel-@{{ n.idx }}" data-slide-to="@{{ idx }}" ng-class="idx == 0 ? 'active' : ''" ng-repeat="(idx, m) in n.media_file"></li>
                                    </ol>

                                    <!-- Wrapper for slides -->
                                    <div class="carousel-inner">
                                        <div class="item" ng-class="idx == 0 ? 'active' : ''" ng-repeat="(idx, p) in n.media_file track by $index">
                                            <div class="text-center">
                                                <img src="https://magnusjobfair.com/uploads/posts/@{{ n.id }}/@{{ p }}" height="350">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Left and right controls -->
                                    <a class="left carousel-control" href="#carousel-@{{ n.idx }}" data-slide="prev">
                                        <span class="glyphicon glyphicon-chevron-left"></span>
                                        <span class="sr-only">Previous</span>
                                    </a>
                                    <a class="right carousel-control" href="#carousel-@{{ n.idx }}" data-slide="next">
                                        <span class="glyphicon glyphicon-chevron-right"></span>
                                        <span class="sr-only">Next</span>
                                    </a>
                                </div>
                                
                                <div class="bg-black text-center mt-15" ng-if="n.media_type == 'video'">
                                    <video width="80%" controls>
                                        <source src="https://magnusjobfair.com/uploads/posts/@{{n.id}}/@{{ n.media_file[0]}}" type="video/mp4">
                                        <source src="https://magnusjobfair.com/uploads/posts/@{{n.id}}/@{{ n.media_file[0] }}" type="video/ogg">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>

                                <div class="bg-black text-center mt-15" ng-if="n.media_type == 'video_link'">
                                    <iframe width="80%" height="300" src="@{{ n.link }}">
                                    </iframe>
                                </div>

                                <div class="row mt-15">
                                    <div class="col-sm-6">
                                        <div class="text-left">
                                            <a class="pointer" ng-click="viewLikes(n.id)">
                                                <i class="fa fa-heart-o"></i> @{{ n.likes }} Likes
                                            </a>
                                            &emsp;
                                            <a class="pointer" ng-click="viewComments(n.id)">
                                                <i class="fa fa-comments-o"></i> @{{ n.comments }} Comments
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="text-right" ng-if="n.approved == 0">
                                            <button class="btn btn-xs btn-primary" ng-click="approvePost(n)">
                                                <i class="fa fa-check"></i> Approve
                                            </button>
                                            <button class="btn btn-xs btn-danger" ng-click="rejectPost(n)">
                                                <i class="fa fa-ban"></i> Reject
                                            </button>
                                        </div>
                                        <div class="text-right" ng-if="n.approved == 1">
                                            <div class="badge bg-green">
                                                Approved
                                            </div>
                                        </div>
                                        <div class="text-right" ng-if="n.approved == 2">
                                            <div class="badge bg-red">
                                                Rejected
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="clear"></div>
                    </div>
                </li>
            </ul>
        </div>
        <div class="box-footer text-right">
            <div class="btn-group">
                <button class="btn btn-sm btn-default">
                    <i class="fa fa-fast-backward"></i> First
                </button>
                <button class="btn btn-sm btn-default">
                    <i class="fa fa-backward"></i> Prev
                </button>
                <button class="btn btn-sm btn-default">
                    Next <i class="fa fa-forward"></i>
                </button>
                <button class="btn btn-sm btn-default">
                    Last <i class="fa fa-fast-forward"></i>
                </button>
            </div>
        </div>
    </div>
  </section>

    <!-- Modal -->
    <div id="modalComments" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">@{{ comments.length }} Comments</h4>
                </div>
                <div class="modal-body">
                    <ul class="comments">
                        <li ng-repeat="c in comments">
                            <div class="comment-inner">
                                <div class="avatar">
                                    <img src="https://magnusjobfair.com/template/images/noimage.jpg" width="45">
                                </div>
                                <div class="comment-content">
                                    <div class="row">
                                        <div class="col-xs-6">
                                            <label for="">@{{ c.name }}</label>
                                        </div>
                                        <div class="col-xs-6 text-right">
                                            <span class="post-date">@{{ c.created_at | date : 'dd-MMM-yyyy hh:mm a' }}</span>
                                        </div>
                                    </div>
                                    @{{ c.comment }}
                                </div>
                                <div class="clear"></div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection