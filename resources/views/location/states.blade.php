<?php
$accType = Auth::user()->acc_type;
$m = isset($_GET['m']) ? $_GET['m'] : Session::get('run_company');
$parentCode = isset($_GET['parentCode']) ? $_GET['parentCode'] : '';
?>
@extends('layouts.default')

@section('content')
@include('select2')

{{-- ===== PAGE HEADER ===== --}}
<div class="row well_N align-items-center">
    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <ul class="cus-ul">
            <li><h1>Inventory Master</h1></li>
            <li><h3><span class="glyphicon glyphicon-chevron-right"></span> &nbsp; State List</h3></li>
        </ul>
    </div>
    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 text-right" style="padding-top:15px;">
        <a href="{{ route('location.state.create') }}?m={{ $m }}&parentCode={{ $parentCode }}" class="btn btn-primary" style="float: right;">
            <span class="glyphicon glyphicon-plus"></span> Create State
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="well_N">
            <div class="dp_sdw">

                {{-- Flash Messages --}}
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

                {{-- Filter & Search Section --}}
                <div class="row" style="margin-bottom: 20px;">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <form action="{{ route('location.states') }}" method="GET" class="form-inline">
                            <input type="hidden" name="m" value="{{ $m }}">
                            <input type="hidden" name="parentCode" value="{{ $parentCode }}">

                            <div class="form-group" style="margin-right: 15px;">
                                <label style="margin-right: 8px;">Filter By Country:</label>
                                <select name="country_id" class="form-control select2" style="min-width: 260px;">
                                    <option value="">All Countries</option>
                                    @foreach($countries as $c)
                                        <option value="{{ $c->id }}" {{ request('country_id') == $c->id ? 'selected' : '' }}>
                                            {{ $c->name }} ({{ $c->sortname }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group" style="margin-right: 15px;">
                                <label style="margin-right: 8px;">Search:</label>
                                <input type="text" name="search" class="form-control" placeholder="Search state name..." value="{{ request('search') }}" style="min-width: 240px;">
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <span class="glyphicon glyphicon-filter"></span> Filter
                            </button>
                            <a href="{{ route('location.states') }}?m={{ $m }}&parentCode={{ $parentCode }}" class="btn btn-default">
                                <span class="glyphicon glyphicon-refresh"></span> Reset
                            </a>
                        </form>
                    </div>
                </div>

                {{-- States Table --}}
                <div class="panel">
                    <div class="panel-body" style="padding:0;">
                        <div class="table-responsive">
                            <table class="table table-bordered sf-table-list" id="statesTable">
                                <thead>
                                    <tr style="background-color:#337ab7; color:#fff;">
                                        <th class="text-center" style="width:60px;">S.No</th>
                                        <th>State / Province Name</th>
                                        <th>Country</th>
                                        <th class="text-center" style="width:130px;">Total Cities</th>
                                        <th class="text-center" style="width:100px;">Status</th>
                                        <th class="text-center" style="width:180px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($states as $idx => $state)
                                        <tr>
                                            <td class="text-center">{{ $states->firstItem() + $idx }}</td>
                                            <td><strong>{{ $state->name }}</strong></td>
                                            <td>
                                                @if($state->country)
                                                    {{ $state->country->name }} ({{ $state->country->sortname }})
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('location.cities') }}?state_id={{ $state->id }}&country_id={{ $state->country_id }}&m={{ $m }}" class="badge" style="background-color:#337ab7;">
                                                    {{ number_format($state->cities_count) }} cities
                                                </a>
                                            </td>
                                            <td class="text-center">
                                                @if($state->status == 1)
                                                    <span class="label label-success">Active</span>
                                                @else
                                                    <span class="label label-danger">Inactive</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-sm btn-warning edit-state-btn"
                                                        data-id="{{ $state->id }}"
                                                        data-name="{{ $state->name }}"
                                                        data-country-id="{{ $state->country_id }}"
                                                        data-status="{{ $state->status }}"
                                                        title="Edit State">
                                                    <i class="fa fa-pencil"></i> Edit
                                                </button>

                                                <a href="{{ route('location.state.destroy', $state->id) }}?m={{ $m }}&parentCode={{ $parentCode }}"
                                                   class="btn btn-sm {{ $state->status == 1 ? 'btn-danger' : 'btn-success' }}"
                                                   onclick="return confirm('Are you sure you want to {{ $state->status == 1 ? 'delete / disable' : 'activate' }} {{ $state->name }}?');"
                                                   title="{{ $state->status == 1 ? 'Delete' : 'Activate' }}">
                                                    <i class="fa {{ $state->status == 1 ? 'fa-trash-o' : 'fa-check' }}"></i>
                                                    {{ $state->status == 1 ? 'Delete' : 'Activate' }}
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted" style="padding:25px;">
                                                <em>No states found.</em>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{-- Pagination --}}
                        <div class="row" style="margin: 10px 0;">
                            <div class="col-sm-6 text-muted">
                                Showing {{ $states->firstItem() ?? 0 }} to {{ $states->lastItem() ?? 0 }} of {{ number_format($states->total()) }} records
                            </div>
                            <div class="col-sm-6 text-right">
                                {{ $states->links() }}
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

{{-- Edit State Modal --}}
<div class="modal fade" id="editStateModal" tabindex="-1" role="dialog" aria-labelledby="editStateModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="" method="POST" id="editStateForm">
                {{ csrf_field() }}
                <input type="hidden" name="m" value="{{ $m }}">
                <div class="modal-header" style="background:#337ab7; color:#fff;">
                    <button type="button" class="close" data-dismiss="modal" style="color:#fff; opacity:0.8;">&times;</button>
                    <h4 class="modal-title" id="editStateModalLabel"><i class="fa fa-pencil"></i> Edit State / Province</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Country <span class="rflabelsteric text-danger">*</span></label>
                        <select name="country_id" id="edit_state_country_id" class="form-control select2" required style="width:100%;">
                            <option value="">-- Choose Country --</option>
                            @foreach($countries as $c)
                                <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->sortname }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>State / Province Name <span class="rflabelsteric text-danger">*</span></label>
                        <input type="text" name="name" id="edit_state_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" id="edit_state_status" class="form-control">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary"><i class="fa fa-check"></i> Update State</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        if ($.fn.select2) {
            $('.select2').select2();
        }

        $('.edit-state-btn').on('click', function() {
            var stateId   = $(this).data('id');
            var stateName = $(this).data('name');
            var countryId = $(this).data('country-id');
            var status    = $(this).data('status');

            $('#editStateForm').attr('action', '{{ url("location/state/update") }}/' + stateId);
            $('#edit_state_name').val(stateName);
            $('#edit_state_status').val(status);
            $('#edit_state_country_id').val(countryId);
            if ($.fn.select2) { $('#edit_state_country_id').trigger('change'); }

            $('#editStateModal').modal('show');
        });
    });
</script>
@endsection
