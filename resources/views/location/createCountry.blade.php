<?php
$accType = Auth::user()->acc_type;
$m = isset($_GET['m']) ? $_GET['m'] : Session::get('run_company');
?>
@extends('layouts.default')

@section('content')

<div class="row well_N align-items-center">
    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <ul class="cus-ul">
            <li><h1>Inventory Master</h1></li>
            <li><h3><span class="glyphicon glyphicon-chevron-right"></span> &nbsp; Add New Country</h3></li>
        </ul>
    </div>
    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 text-right" style="padding-top:15px;">
        <a href="{{ route('location.countries') }}?m={{ $m }}" class="btn btn-default">
            <span class="glyphicon glyphicon-list"></span> View Countries List
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="well_N">
            <div class="dp_sdw">

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible" role="alert">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <strong><span class="glyphicon glyphicon-ok-sign"></span></strong> {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <strong><span class="glyphicon glyphicon-exclamation-sign"></span></strong> {{ session('error') }}
                    </div>
                @endif

                <div class="panel">
                    <div class="panel-body">
                        <div class="headquid" style="margin-bottom:20px;">
                            <h2 class="subHeadingLabelClass">Add New Country</h2>
                        </div>

                        <form action="{{ route('location.country.store') }}" method="POST">
                            {{ csrf_field() }}
                            <input type="hidden" name="m" value="{{ $m }}">

                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>1. Country Name <span class="rflabelsteric text-danger">*</span></label>
                                        <input type="text" name="name" class="form-control" placeholder="e.g. Pakistan, United States, UAE" required>
                                    </div>
                                </div>

                                <div class="col-lg-4 col-md-4 col-sm-3 col-xs-6">
                                    <div class="form-group">
                                        <label>2. Short Code (2-3 chars)</label>
                                        <input type="text" name="sortname" class="form-control" placeholder="e.g. PK, US, AE" maxlength="3" style="text-transform:uppercase;">
                                    </div>
                                </div>

                                <div class="col-lg-4 col-md-4 col-sm-3 col-xs-6">
                                    <div class="form-group">
                                        <label>3. Phone Code</label>
                                        <input type="number" name="phonecode" class="form-control" placeholder="e.g. 92, 1, 971">
                                    </div>
                                </div>
                            </div>

                            <div class="row" style="margin-top:20px;">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <button type="submit" class="btn btn-success">
                                        <span class="glyphicon glyphicon-check"></span> Save Country
                                    </button>
                                    <button type="reset" class="btn btn-danger">Clear Form</button>
                                    <a href="{{ route('location.countries') }}?m={{ $m }}" class="btn btn-default">Cancel</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
