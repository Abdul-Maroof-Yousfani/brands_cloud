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
            <li><h3><span class="glyphicon glyphicon-chevron-right"></span> &nbsp; City List</h3></li>
        </ul>
    </div>
    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 text-right" style="padding-top:15px;">
        <a href="{{ route('location.city.create') }}?m={{ $m }}&parentCode={{ $parentCode }}" class="btn btn-primary" style="float: right;">
            <span class="glyphicon glyphicon-plus"></span> Create City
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
                        <form action="{{ route('location.cities') }}" method="GET" class="form-inline">
                            <input type="hidden" name="m" value="{{ $m }}">
                            <input type="hidden" name="parentCode" value="{{ $parentCode }}">

                            <div class="form-group" style="margin-right: 15px;">
                                <label style="margin-right: 8px;">Filter By Country:</label>
                                <select name="country_id" id="filter_country_id" class="form-control select2" style="min-width: 220px;">
                                    <option value="">All Countries</option>
                                    @foreach($countries as $c)
                                        <option value="{{ $c->id }}" {{ request('country_id') == $c->id ? 'selected' : '' }}>
                                            {{ $c->name }} ({{ $c->sortname }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group" style="margin-right: 15px;">
                                <label style="margin-right: 8px;">Filter By State:</label>
                                <select name="state_id" id="filter_state_id" class="form-control select2" style="min-width: 220px;">
                                    <option value="">All States</option>
                                    @foreach($states as $s)
                                        <option value="{{ $s->id }}" {{ request('state_id') == $s->id ? 'selected' : '' }}>
                                            {{ $s->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group" style="margin-right: 15px;">
                                <label style="margin-right: 8px;">Search City:</label>
                                <input type="text" name="search" class="form-control" placeholder="Search city name..." value="{{ request('search') }}" style="min-width: 200px;">
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <span class="glyphicon glyphicon-filter"></span> Filter
                            </button>
                            <a href="{{ route('location.cities') }}?m={{ $m }}&parentCode={{ $parentCode }}" class="btn btn-default">
                                <span class="glyphicon glyphicon-refresh"></span> Reset
                            </a>
                        </form>
                    </div>
                </div>

                {{-- Cities Table --}}
                <div class="panel">
                    <div class="panel-body" style="padding:0;">
                        <div class="table-responsive">
                            <table class="table table-bordered sf-table-list" id="citiesTable">
                                <thead>
                                    <tr style="background-color:#337ab7; color:#fff;">
                                        <th class="text-center" style="width:60px;">S.No</th>
                                        <th>City Name</th>
                                        <th>State / Province</th>
                                        <th>Country</th>
                                        <th class="text-center" style="width:100px;">Status</th>
                                        <th class="text-center" style="width:180px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($cities as $idx => $city)
                                        <tr>
                                            <td class="text-center">{{ $cities->firstItem() + $idx }}</td>
                                            <td><strong>{{ $city->name }}</strong></td>
                                            <td>{{ $city->state ? $city->state->name : '-' }}</td>
                                            <td>
                                                @if($city->state && $city->state->country)
                                                    {{ $city->state->country->name }} ({{ $city->state->country->sortname }})
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($city->status == 1)
                                                    <span class="label label-success">Active</span>
                                                @else
                                                    <span class="label label-danger">Inactive</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-sm btn-warning edit-city-btn"
                                                        data-id="{{ $city->id }}"
                                                        data-name="{{ $city->name }}"
                                                        data-state-id="{{ $city->state_id }}"
                                                        data-country-id="{{ $city->state ? $city->state->country_id : '' }}"
                                                        data-status="{{ $city->status }}"
                                                        title="Edit City">
                                                    <i class="fa fa-pencil"></i> Edit
                                                </button>

                                                <a href="{{ route('location.city.destroy', $city->id) }}?m={{ $m }}&parentCode={{ $parentCode }}"
                                                   class="btn btn-sm {{ $city->status == 1 ? 'btn-danger' : 'btn-success' }}"
                                                   onclick="return confirm('Are you sure you want to {{ $city->status == 1 ? 'delete / disable' : 'activate' }} {{ $city->name }}?');"
                                                   title="{{ $city->status == 1 ? 'Delete' : 'Activate' }}">
                                                    <i class="fa {{ $city->status == 1 ? 'fa-trash-o' : 'fa-check' }}"></i>
                                                    {{ $city->status == 1 ? 'Delete' : 'Activate' }}
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted" style="padding:25px;">
                                                <em>No cities found.</em>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{-- Pagination --}}
                        <div class="row" style="margin: 10px 0;">
                            <div class="col-sm-6 text-muted">
                                Showing {{ $cities->firstItem() ?? 0 }} to {{ $cities->lastItem() ?? 0 }} of {{ number_format($cities->total()) }} records
                            </div>
                            <div class="col-sm-6 text-right">
                                {{ $cities->links() }}
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

{{-- Edit City Modal --}}
<div class="modal fade" id="editCityModal" tabindex="-1" role="dialog" aria-labelledby="editCityModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="" method="POST" id="editCityForm">
                {{ csrf_field() }}
                <input type="hidden" name="m" value="{{ $m }}">
                <div class="modal-header" style="background:#337ab7; color:#fff;">
                    <button type="button" class="close" data-dismiss="modal" style="color:#fff; opacity:0.8;">&times;</button>
                    <h4 class="modal-title" id="editCityModalLabel"><i class="fa fa-pencil"></i> Edit City</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Country <span class="rflabelsteric text-danger">*</span></label>
                        <select name="edit_country_id" id="edit_country_id" class="form-control select2" required style="width:100%;">
                            <option value="">-- Choose Country --</option>
                            @foreach($countries as $c)
                                <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->sortname }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>State / Province <span class="rflabelsteric text-danger">*</span></label>
                        <select name="state_id" id="edit_state_id" class="form-control select2" required style="width:100%;">
                            <option value="">-- Choose State --</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>City Name <span class="rflabelsteric text-danger">*</span></label>
                        <input type="text" name="name" id="edit_city_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" id="edit_city_status" class="form-control">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary"><i class="fa fa-check"></i> Update City</button>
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

        function loadStates(countryId, targetSelect, selectedStateId, callback) {
            var $target = $(targetSelect);
            $target.empty().append('<option value="">Loading states...</option>');
            if (!countryId) {
                $target.empty().append('<option value="">-- All States --</option>');
                if ($.fn.select2) { $target.trigger('change'); }
                return;
            }

            $.ajax({
                url: "{{ route('location.ajax.states') }}",
                type: 'GET',
                data: { country_id: countryId },
                dataType: 'json',
                success: function(data) {
                    $target.empty().append('<option value="">-- Choose State / Province --</option>');
                    $.each(data, function(idx, state) {
                        var isSel = (selectedStateId && selectedStateId == state.id) ? 'selected' : '';
                        $target.append('<option value="' + state.id + '" ' + isSel + '>' + state.name + '</option>');
                    });
                    if ($.fn.select2) { $target.trigger('change'); }
                    if (callback) { callback(); }
                },
                error: function() {
                    $target.empty().append('<option value="">Failed to load states</option>');
                }
            });
        }

        // Filter country change -> Load filter states
        $('#filter_country_id').on('change', function() {
            var cid = $(this).val();
            loadStates(cid, '#filter_state_id');
        });

        // Edit modal country change -> Load states
        $('#edit_country_id').on('change', function() {
            var cid = $(this).val();
            loadStates(cid, '#edit_state_id');
        });

        // Edit button click
        $('.edit-city-btn').on('click', function() {
            var cityId    = $(this).data('id');
            var cityName  = $(this).data('name');
            var stateId   = $(this).data('state-id');
            var countryId = $(this).data('country-id');
            var status    = $(this).data('status');

            $('#editCityForm').attr('action', '{{ url("location/city/update") }}/' + cityId);
            $('#edit_city_name').val(cityName);
            $('#edit_city_status').val(status);

            if (countryId) {
                $('#edit_country_id').val(countryId);
                if ($.fn.select2) { $('#edit_country_id').trigger('change'); }
                loadStates(countryId, '#edit_state_id', stateId);
            } else {
                $('#edit_country_id').val('');
                $('#edit_state_id').empty().append('<option value="">-- Choose State --</option>');
                if ($.fn.select2) {
                    $('#edit_country_id').trigger('change');
                    $('#edit_state_id').trigger('change');
                }
            }

            $('#editCityModal').modal('show');
        });
    });
</script>
@endsection
