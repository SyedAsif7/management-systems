@extends('layouts.master')
@section('page_title', 'Grades & Transcript')
@section('content')
    <div class="card" style="border-radius: 12px; border: 1px solid #E5E0D5; overflow: hidden;">
        <div class="card-header header-elements-inline" style="background: linear-gradient(135deg, #063D2E 0%, #0A5C45 100%); color: #FFFFFF;">
            <h5 class="card-title text-white font-weight-bold mb-0">
                <i class="icon-certificate mr-2 text-warning"></i> Grades &amp; Academic Transcript
            </h5>
            {!! Qs::getPanelOptions() !!}
        </div>

        <div class="card-body">
            @if($years->isNotEmpty())
                <div class="row mb-4">
                    <div class="col-md-6 offset-md-3">
                        <form method="post" action="{{ route('marks.year_select', $student_id) }}">
                            @csrf
                            <div class="form-group">
                                <label for="year" class="font-weight-bold col-form-label-lg">Select Exam Year:</label>
                                <select required id="year" name="year" data-placeholder="Select Exam Year" class="form-control select select-lg">
                                    @foreach($years as $y)
                                        <option value="{{ $y->year }}">{{ $y->year }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="text-center mt-2">
                                <button type="submit" class="btn btn-primary btn-lg">Submit <i class="icon-paperplane ml-2"></i></button>
                            </div>
                        </form>
                    </div>
                </div>
            @else
                <div class="alert alert-light border mb-4" style="background: #FAF9F5; border-color: #E5E0D5 !important; border-radius: 10px;">
                    <h6 class="font-weight-bold mb-1" style="color: #063D2E;">
                        <i class="icon-info22 mr-1 text-warning"></i> No Official Term Exam Marksheets Yet
                    </h6>
                    <p class="text-muted font-size-sm mb-0">
                        Your formal term examination transcripts will appear here once published by your Ustadh or Academic Administration.
                    </p>
                </div>
            @endif

            @if(isset($testAttempts) && $testAttempts->isNotEmpty())
                <h6 class="font-weight-bold mb-3" style="color: #063D2E;">
                    <i class="icon-clipboard2 mr-1 text-success"></i> Completed Live Class Assessments
                </h6>
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0">
                        <thead style="background: #F3EFE6;">
                            <tr>
                                <th>Assessment</th>
                                <th>Score</th>
                                <th>Percentage</th>
                                <th>Completed</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($testAttempts as $att)
                            <tr>
                                <td class="font-weight-semibold text-dark text-capitalize">{{ str_replace(['-', '_'], ' ', $att->test_key) }}</td>
                                <td><span class="badge badge-success px-2 py-1">{{ $att->score }} / {{ $att->total_questions }}</span></td>
                                <td class="font-weight-bold">{{ $att->total_questions > 0 ? round(($att->score / $att->total_questions) * 100) : 0 }}%</td>
                                <td class="text-muted font-size-sm">{{ $att->created_at ? $att->created_at->format('d M Y, h:i A') : 'Recent' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
