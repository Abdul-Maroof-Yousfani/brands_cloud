<?php
$accType = Auth::user()->acc_type;
$m = isset($_GET['m']) ? $_GET['m'] : Session::get('run_company');
$parentCode = isset($_GET['parentCode']) ? $_GET['parentCode'] : '';
?>
@extends('layouts.default')

@section('content')

{{-- ===== PAGE HEADER ===== --}}
<div class="row well_N align-items-center">
    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <ul class="cus-ul">
            <li><h1>Inventory Master</h1></li>
            <li><h3><span class="glyphicon glyphicon-chevron-right"></span> &nbsp; Country List</h3></li>
        </ul>
    </div>
    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 text-right" style="padding-top:15px;">
        <a href="{{ route('location.country.create') }}?m={{ $m }}&parentCode={{ $parentCode }}" class="btn btn-primary" style="float: right;">
            <span class="glyphicon glyphicon-plus"></span> Create Country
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
                        <form action="{{ route('location.countries') }}" method="GET" class="form-inline">
                            <input type="hidden" name="m" value="{{ $m }}">
                            <input type="hidden" name="parentCode" value="{{ $parentCode }}">

                            <div class="form-group" style="margin-right: 15px;">
                                <label style="margin-right: 8px;">Search:</label>
                                <input type="text" name="search" class="form-control" placeholder="Search country name, code, phone code..." value="{{ request('search') }}" style="min-width: 280px;">
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <span class="glyphicon glyphicon-filter"></span> Filter
                            </button>
                            <a href="{{ route('location.countries') }}?m={{ $m }}&parentCode={{ $parentCode }}" class="btn btn-default">
                                <span class="glyphicon glyphicon-refresh"></span> Reset
                            </a>
                        </form>
                    </div>
                </div>

                {{-- Countries Table --}}
                <div class="panel">
                    <div class="panel-body" style="padding:0;">
                        <div class="table-responsive">
                            <table class="table table-bordered sf-table-list" id="countriesTable">
                                <thead>
                                    <tr style="background-color:#337ab7; color:#fff;">
                                        <th class="text-center" style="width:60px;">S.No</th>
                                        <th>Country Name</th>
                                        <th class="text-center" style="width:110px;">Short Code</th>
                                        <th class="text-center" style="width:120px;">Phone Code</th>
                                        <th class="text-center" style="width:130px;">Total States</th>
                                        <th class="text-center" style="width:100px;">Status</th>
                                        <th class="text-center" style="width:180px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($countries as $idx => $country)
                                        <tr>
                                            <td class="text-center">{{ $countries->firstItem() + $idx }}</td>
                                            <td><strong>{{ $country->name }}</strong></td>
                                            <td class="text-center">
                                                <span class="label label-info" style="font-size:12px;">{{ $country->sortname ?: '-' }}</span>
                                            </td>
                                            <td class="text-center">
                                                <span class="label label-default" style="font-size:12px;">+{{ $country->phonecode ?: '-' }}</span>
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('location.states') }}?country_id={{ $country->id }}&m={{ $m }}" class="badge" style="background-color:#337ab7;">
                                                    {{ number_format($country->states_count) }} states
                                                </a>
                                            </td>
                                            <td class="text-center">
                                                @if($country->status == 1)
                                                    <span class="label label-success">Active</span>
                                                @else
                                                    <span class="label label-danger">Inactive</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-sm btn-warning edit-country-btn"
                                                        data-id="{{ $country->id }}"
                                                        data-name="{{ $country->name }}"
                                                        data-sortname="{{ $country->sortname }}"
                                                        data-phonecode="{{ $country->phonecode }}"
                                                        data-status="{{ $country->status }}"
                                                        title="Edit Country">
                                                    <i class="fa fa-pencil"></i> Edit
                                                </button>

                                                <a href="{{ route('location.country.destroy', $country->id) }}?m={{ $m }}&parentCode={{ $parentCode }}"
                                                   class="btn btn-sm {{ $country->status == 1 ? 'btn-danger' : 'btn-success' }}"
                                                   onclick="return confirm('Are you sure you want to {{ $country->status == 1 ? 'delete / disable' : 'activate' }} {{ $country->name }}?');"
                                                   title="{{ $country->status == 1 ? 'Delete' : 'Activate' }}">
                                                    <i class="fa {{ $country->status == 1 ? 'fa-trash-o' : 'fa-check' }}"></i>
                                                    {{ $country->status == 1 ? 'Delete' : 'Activate' }}
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted" style="padding:25px;">
                                                <em>No countries found.</em>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{-- Pagination --}}
                        <div class="row" style="margin: 10px 0;">
                            <div class="col-sm-6 text-muted">
                                Showing {{ $countries->firstItem() ?? 0 }} to {{ $countries->lastItem() ?? 0 }} of {{ number_format($countries->total()) }} records
                            </div>
                            <div class="col-sm-6 text-right">
                                {{ $countries->links() }}
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

{{-- Edit Country Modal --}}
<div class="modal fade" id="editCountryModal" tabindex="-1" role="dialog" aria-labelledby="editCountryModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="" method="POST" id="editCountryForm">
                {{ csrf_field() }}
                <input type="hidden" name="m" value="{{ $m }}">
                <div class="modal-header" style="background:#337ab7; color:#fff;">
                    <button type="button" class="close" data-dismiss="modal" style="color:#fff; opacity:0.8;">&times;</button>
                    <h4 class="modal-title" id="editCountryModalLabel"><i class="fa fa-pencil"></i> Edit Country</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Country Name <span class="rflabelsteric text-danger">*</span></label>
                        <input type="text" name="name" id="edit_country_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Short Code (2-3 chars, e.g. PK)</label>
                        <input type="text" name="sortname" id="edit_country_sortname" class="form-control" maxlength="3" style="text-transform:uppercase;">
                    </div>
                    <div class="form-group">
                        <label>Phone Code (e.g. 92)</label>
                        <input type="number" name="phonecode" id="edit_country_phonecode" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" id="edit_country_status" class="form-control">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary"><i class="fa fa-check"></i> Update Country</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('.edit-country-btn').on('click', function() {
            var countryId   = $(this).data('id');
            var countryName = $(this).data('name');
            var sortname    = $(this).data('sortname');
            var phonecode   = $(this).data('phonecode');
            var status      = $(this).data('status');

            $('#editCountryForm').attr('action', '{{ url("location/country/update") }}/' + countryId);
            $('#edit_country_name').val(countryName);
            $('#edit_country_sortname').val(sortname);
            $('#edit_country_phonecode').val(phonecode);
            $('#edit_country_status').val(status);

            $('#editCountryModal').modal('show');
        });
    });
</script>
@endsection
