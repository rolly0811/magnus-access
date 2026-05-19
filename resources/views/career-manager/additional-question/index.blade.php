@extends('layouts.admin')
@section('content')
<section class="content container-fluid" ng-controller="additionalQuestionCtrl">
    <div class="box box-primary">
        <div class="box-header with-border">
            <h1 class="box-title">Additional Question Settings</h1>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-sm-4">
                    <div class="form-group">
                        <input type="text" class="form-control input-sm" ng-model="search.question" placeholder="Search">
                    </div>
                </div>
                <div class="col-sm-8">
                    <div class="form-group text-right">
                        <button class="btn btn-sm btn-primary" ng-click="addQuestion()">
                            <i class="fa fa-plus"></i> Add Question
                        </button>
                    </div>
                </div>
            </div>
            <table class="table table-bordered">
                <tr class="bg-blue">
                    <th>Question</th>
                    <th>Answer Type</th>
                    <th>Options</th>
                    <th style="width: 80px;" class="text-center">Action</th>
                </tr>
                <tr ng-repeat="(idx, q) in questions | filter:search">
                    <td>
                        <div ng-bind-html="q.question" style="white-space: pre-wrap;"></div>
                    </td>
                    <td>
                        @{{ q.answer_type }}
                    </td>
                    <td>
                        @{{ q.answer_options }}
                    </td>
                    <td class="text-center">
                        <button class="btn btn-xs btn-warning" ng-click="editQuestion(idx, q)">
                            <i class="fa fa-edit"></i>
                        </button>
                        <button class="btn btn-xs btn-danger" ng-click="deleteQuestion(idx, q)">
                            <i class="fa fa-close"></i>
                        </button>
                    </td>
                </tr>
                <tr ng-if="questions.length == 0">
                    <td colspan="4">No Records Found.</td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Modal -->
    <div id="modalQuestion" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Question Details</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="">Question</label>
                        <textarea class="form-control input-sm" name="question" ng-model="question.question"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="">Answer Type</label>
                        <select name="answer_Type" class="form-control input-sm"
                            ng-model="question.answer_type"
                            ng-options="t as t for t in ['textbox', 'dropdown', 'checkbox']">
                        </select>
                    </div>
                    <div class="form-group" ng-if="question.answer_type == 'dropdown'">
                        <label for="">Options (separated by comma ",")</label>
                        <textarea class="form-control input-sm" name="answer_options" placeholder="Option 1,Option 2,Option 3" 
                            ng-model="question.answer_options"></textarea>
                    </div>
                </div>
                <div class="modal-footer text-right">
                    <button class="btn btn-sm btn-primary" ng-click="saveQuestion()">
                        <i class="fa fa-check"></i> Save
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection