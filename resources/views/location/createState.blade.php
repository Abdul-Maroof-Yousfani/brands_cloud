<?php
$accType = Auth::user()->acc_type;
$m = isset($_GET['m']) ? $_GET['m'] : Session::get('run_company');
?>
@extends('layouts.default')

@section('content')
@include('select2')

<div class="row well_N align-items-center">
    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <ul class="cus-ul">
            <li><h1>Inventory Master</h1></li>
            <li><h3><span class="glyphicon glyphicon-chevron-right"></span> &nbsp; Add New State / Province</h3></li>
        </ul>
    </div>
    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 text-right" style="padding-top:15px;">
        <a href="{{ route('location.states') }}?m={{ $m }}" class="btn btn-default">
            <span class="glyphicon glyphicon-list"></span> View States List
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
                            <h2 class="subHeadingLabelClass">Add New State / Province</h2>
                        </div>

                        <form action="{{ route('location.state.store') }}" method="POST">
                            {{ csrf_field() }}
                            <input type="hidden" name="m" value="{{ $m }}">

                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>1. Select Country <span class="rflabelsteric text-danger">*</span></label>
                                        <select name="country_id" id="country_id" class="form-control select2" required style="width:100%;">
                                            <option value="">-- Choose Country --</option>
                                            @foreach($countries as $c)
                                                <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->sortname }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>2. State / Province Name <span class="rflabelsteric text-danger">*</span></label>
                                        <input type="text" name="name" id="state_name" class="form-control" placeholder="Enter State/Province Name (e.g. Sindh, Punjab, California)" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row" style="margin-top:20px;">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <button type="submit" class="btn btn-success">
                                        <span class="glyphicon glyphicon-check"></span> Save State
                                    </button>
                                    <button type="reset" class="btn btn-danger">Clear Form</button>
                                    <a href="{{ route('location.states') }}?m={{ $m }}" class="btn btn-default">Cancel</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        if ($.fn.select2) {
            $('.select2').select2();
        }
    });
</script>
@endsection
