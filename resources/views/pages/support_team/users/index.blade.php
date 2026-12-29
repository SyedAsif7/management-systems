@extends('layouts.master')
@section('page_title', 'Manage Users')
@section('content')

    <div class="card">
        <div class="card-header header-elements-inline">
            <h6 class="card-title">Manage Users</h6>
            {!! Qs::getPanelOptions() !!}
        </div>

        <div class="card-body">
            @if(Qs::userIsTeamSA())
                @php $staff2faEnforced = \App\Services\TwoFactorService::isStaff2faEnforced(); @endphp
                <div class="p-3 mb-3 rounded d-flex flex-wrap align-items-center justify-content-between" style="background: #FAF9F5; border: 1px solid #C9A35A; gap: 10px;">
                    <div>
                        <div class="font-weight-bold text-dark">
                            <i class="icon-shield-check mr-1" style="color: #063D2E;"></i>
                            Teacher &amp; Admin Two-Factor Authentication Policy:
                            <span class="badge {{ $staff2faEnforced ? 'badge-success' : 'badge-secondary' }} ml-1">
                                {{ $staff2faEnforced ? 'REQUIRED FOR ALL STAFF' : 'OPTIONAL (SELF-ENABLED)' }}
                            </span>
                        </div>
                        <small class="text-muted">Teachers &amp; Admins can set up Google Authenticator (TOTP) or Email OTP in My Account &rarr; Password &amp; Security.</small>
                    </div>
                    <form method="POST" action="{{ route('admin.2fa.policy') }}" class="mb-0">
                        @csrf
                        <input type="hidden" name="enforce_staff_2fa" value="{{ $staff2faEnforced ? '0' : '1' }}">
                        <button type="submit" class="btn btn-sm font-weight-bold {{ $staff2faEnforced ? 'btn-outline-danger' : 'text-white' }}" style="{{ $staff2faEnforced ? '' : 'background: #063D2E; border: 1px solid #C9A35A;' }} border-radius: 8px;">
                            {{ $staff2faEnforced ? 'Make Staff 2FA Optional' : 'Require 2FA for All Teachers & Admins' }}
                        </button>
                    </form>
                </div>
            @endif

            <ul class="nav nav-tabs nav-tabs-highlight">
                @foreach($user_types as $ut)
                    <li class="nav-item">
                        <a href="#ut-{{ Qs::hash($ut->id) }}" class="nav-link {{ ($loop->first) ? 'active' : '' }}" data-toggle="tab">
                            <i class="{{ $ut->title == 'teacher' ? 'icon-graduation2' : 'icon-users4' }} mr-1"></i>
                            {{ $ut->title == 'teacher' ? 'Faculty & Asatizah' : $ut->name.'s' }}
                            <span class="badge badge-light border ml-1">{{ $users->where('user_type', $ut->title)->count() }}</span>
                        </a>
                    </li>
                @endforeach
                <li class="nav-item">
                    <a href="#new-user" class="nav-link" data-toggle="tab">
                        <i class="icon-user-plus mr-1"></i> Add Faculty / User
                    </a>
                </li>
            </ul>

            <div class="tab-content">
                <div class="tab-pane fade" id="new-user">
                    <form method="post" enctype="multipart/form-data" class="wizard-form steps-validation ajax-store" action="{{ route('users.store') }}" data-fouc>
                        @csrf
                    <h6>Personal Data</h6>
                        <fieldset>
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="user_type"> Select User: <span class="text-danger">*</span></label>
                                        <select required data-placeholder="Select User" class="form-control select" name="user_type" id="user_type">
                                @foreach($user_types as $ut)
                                    <option value="{{ Qs::hash($ut->id) }}">{{ $ut->name }}</option>
                                @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Full Name: <span class="text-danger">*</span></label>
                                        <input value="{{ old('name') }}" required type="text" name="name" placeholder="Full Name" class="form-control">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Address: <span class="text-danger">*</span></label>
                                        <input value="{{ old('address') }}" class="form-control" placeholder="Address" name="address" type="text" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Email address: </label>
                                        <input value="{{ old('email') }}" type="email" name="email" class="form-control" placeholder="your@email.com">
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Username: </label>
                                        <input value="{{ old('username') }}" type="text" name="username" class="form-control" placeholder="Username">
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Phone:</label>
                                        <input value="{{ old('phone') }}" type="text" name="phone" class="form-control" placeholder="+2341234567" >
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Telephone:</label>
                                        <input value="{{ old('phone2') }}" type="text" name="phone2" class="form-control" placeholder="+2341234567" >
                                    </div>
                                </div>

                            </div>

                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Date of Employment:</label>
                                        <input autocomplete="off" name="emp_date" value="{{ old('emp_date') }}" type="text" class="form-control date-pick" placeholder="Select Date...">

                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="password">Password: </label>
                                        <input id="password" type="password" name="password" class="form-control"  >
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="gender">Gender: <span class="text-danger">*</span></label>
                                        <select class="select form-control" id="gender" name="gender" required data-fouc data-placeholder="Choose..">
                                            <option value=""></option>
                                            <option {{ (old('gender') == 'Male') ? 'selected' : '' }} value="Male">Male</option>
                                            <option {{ (old('gender') == 'Female') ? 'selected' : '' }} value="Female">Female</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="nal_id">Nationality: <span class="text-danger">*</span></label>
                                        <select data-placeholder="Choose..." required name="nal_id" id="nal_id" class="select-search form-control">
                                            <option value=""></option>
                                            @foreach($nationals as $nal)
                                                <option {{ (old('nal_id') == $nal->id ? 'selected' : '') }} value="{{ $nal->id }}">{{ $nal->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                {{--State--}}
                                <div class="col-md-4">
                                    <label for="state_id">State / Province: </label>
                                    <select onchange="getLGA(this.value)" data-placeholder="Choose.." class="select-search form-control" name="state_id" id="state_id">
                                        <option value=""></option>
                                        @foreach($states as $st)
                                            <option {{ (old('state_id') == $st->id ? 'selected' : '') }} value="{{ $st->id }}">{{ $st->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                {{--LGA--}}
                                <div class="col-md-4">
                                    <label for="lga_id">District / City: </label>
                                    <select data-placeholder="Select State First" class="select-search form-control" name="lga_id" id="lga_id">
                                        <option value=""></option>
                                    </select>
                                </div>
                                {{--BLOOD GROUP--}}
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="bg_id">Blood Group: </label>
                                        <select class="select form-control" id="bg_id" name="bg_id" data-fouc data-placeholder="Choose..">
                                            <option value=""></option>
                                            @foreach($blood_groups as $bg)
                                                <option {{ (old('bg_id') == $bg->id ? 'selected' : '') }} value="{{ $bg->id }}">{{ $bg->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                            </div>

                            <div class="row">
                                {{--PASSPORT--}}
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="d-block">Upload Passport Photo:</label>
                                        <input value="{{ old('photo') }}" accept="image/*" type="file" name="photo" class="form-input-styled" data-fouc>
                                        <span class="form-text text-muted">Accepted Images: jpeg, png. Max file size 2Mb</span>
                                    </div>
                                </div>
                            </div>

                        </fieldset>



                    </form>
                </div>

                @foreach($user_types as $ut)
                    <div class="tab-pane fade {{ ($loop->first) ? 'show active' : '' }}" id="ut-{{Qs::hash($ut->id)}}">
                        <table class="table datatable-button-html5-columns">
                            <thead>
                            <tr>
                                <th>S/N</th>
                                <th>Photo</th>
                                <th>Name</th>
                                <th>Username</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>2FA</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($users->where('user_type', $ut->title) as $u)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><img class="rounded-circle" style="height: 40px; width: 40px;" src="{{ $u->photo }}" alt="photo"></td>
                                    <td>{{ $u->name }}</td>
                                    <td>{{ $u->username }}</td>
                                    <td>{{ $u->phone }}</td>
                                    <td>{{ $u->email }}</td>
                                    <td>
                                        @if(in_array($u->user_type, ['admin', 'super_admin', 'teacher']))
                                            @if($u->two_factor_enabled)
                                                <span class="badge badge-success">{{ $u->two_factor_method === 'authenticator' ? 'TOTP' : 'Email' }}</span>
                                            @else
                                                <span class="badge badge-light border text-muted">Off</span>
                                            @endif
                                        @else
                                            <span class="text-muted small">&mdash;</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="list-icons">
                                            <div class="dropdown">
                                                <a href="#" class="list-icons-item" data-toggle="dropdown">
                                                    <i class="icon-menu9"></i>
                                                </a>

                                                <div class="dropdown-menu dropdown-menu-left">
                                                    {{--View Profile--}}
                                                    <a href="{{ route('users.show', Qs::hash($u->id)) }}" class="dropdown-item"><i class="icon-eye"></i> View Profile</a>
                                                    {{--Edit--}}
                                                    <a href="{{ route('users.edit', Qs::hash($u->id)) }}" class="dropdown-item"><i class="icon-pencil"></i> Edit</a>
                                                @if(Qs::userIsSuperAdmin())

                                                        <a href="{{ route('users.reset_pass', Qs::hash($u->id)) }}" class="dropdown-item"><i class="icon-lock"></i> Reset password</a>
                                                        @if(in_array($u->user_type, ['admin', 'super_admin', 'teacher']) && $u->two_factor_enabled)
                                                            <a href="#" onclick="event.preventDefault(); if(confirm('Reset 2FA for {{ addslashes($u->name) }}?')) document.getElementById('reset-2fa-{{ Qs::hash($u->id) }}').submit();" class="dropdown-item text-warning"><i class="icon-shield-notice"></i> Reset 2FA</a>
                                                            <form method="post" id="reset-2fa-{{ Qs::hash($u->id) }}" action="{{ route('users.2fa_reset', Qs::hash($u->id)) }}" class="d-none">@csrf</form>
                                                        @endif
                                                        {{--Delete--}}
                                                        <a id="{{ Qs::hash($u->id) }}" onclick="confirmDelete(this.id)" href="#" class="dropdown-item"><i class="icon-trash"></i> Delete</a>
                                                        <form method="post" id="item-delete-{{ Qs::hash($u->id) }}" action="{{ route('users.destroy', Qs::hash($u->id)) }}" class="hidden">@csrf @method('delete')</form>
                                                @endif

                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @endforeach

            </div>
        </div>
    </div>

    {{--Student List Ends--}}

@endsection
