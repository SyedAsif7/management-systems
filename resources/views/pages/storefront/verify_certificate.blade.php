@extends('layouts.storefront')

@section('title', 'Official Certificate & Sanad — AL-TAQWA Institute of Islamic Studies')

@section('content')

<style>
    .sanad-subhero {
        padding: 34px 0 30px;
    }
    .sanad-subhero .subhero-eyebrow {
        margin-bottom: 6px;
    }
    .sanad-subhero h1 {
        font-size: clamp(1.45rem, 2.5vw, 2.2rem);
        line-height: 1.2;
        margin-bottom: 8px;
    }
    .sanad-subhero p {
        font-size: 0.95rem;
        line-height: 1.5;
        max-width: 640px;
        margin-bottom: 0;
    }
    .sanad-action-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        background: #FFFFFF;
        border: 1.5px solid #C9A35A;
        border-radius: 14px;
        padding: 14px 20px;
        margin-bottom: 24px;
        box-shadow: 0 6px 20px rgba(6, 61, 46, 0.08);
    }
    .sanad-frame-outer {
        background: #FFFFFF;
        border: 6px solid #C9A35A;
        border-radius: 12px;
        padding: 8px;
        box-shadow: 0 18px 45px rgba(6, 61, 46, 0.14);
        margin-bottom: 28px;
        position: relative;
    }
    .sanad-frame-inner {
        border: 2px solid #063D2E;
        background: radial-gradient(circle at top center, #FFFEFA 0%, #FFFFFF 65%, #FAF8F2 100%);
        padding: clamp(22px, 4vw, 44px) clamp(16px, 4vw, 48px);
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .sanad-watermark {
        position: absolute;
        inset: 0;
        display: grid;
        place-items: center;
        font-family: var(--font-arabic);
        font-size: clamp(7rem, 20vw, 15rem);
        color: rgba(6, 61, 46, 0.035);
        pointer-events: none;
        user-select: none;
    }
    .sanad-bismillah {
        font-size: 0.78rem;
        color: #063D2E;
        font-weight: 800;
        letter-spacing: 2.2px;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .sanad-title-banner {
        display: inline-block;
        border-top: 2px solid #C9A35A;
        border-bottom: 2px solid #C9A35A;
        background: #FAF8F2;
        color: #063D2E;
        font-size: clamp(0.8rem, 2vw, 1.02rem);
        font-weight: 800;
        letter-spacing: 2.6px;
        text-transform: uppercase;
        padding: 7px 28px;
        margin: 16px 0;
    }
    .sanad-student-name {
        font-family: var(--font-serif);
        font-size: clamp(1.65rem, 4.5vw, 2.55rem);
        font-weight: 700;
        color: #063D2E;
        display: inline-block;
        border-bottom: 2.5px solid #C9A35A;
        padding: 0 28px 6px;
        margin: 6px 0 14px;
    }
    .sanad-course-name {
        font-family: var(--font-serif);
        font-size: clamp(1.15rem, 3vw, 1.55rem);
        font-weight: 700;
        color: #063D2E;
        margin: 8px 0 18px;
    }
    .sanad-meta-strip {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 8px 18px;
        background: #FAF8F2;
        border: 1px solid #E2D9C8;
        border-radius: 8px;
        padding: 10px 18px;
        font-size: 0.85rem;
        color: #2D3748;
        margin: 0 auto 28px;
        max-width: 760px;
    }
    .sanad-signatures {
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        align-items: end;
        gap: 20px;
        margin-top: 12px;
        padding-top: 8px;
    }
    .sanad-sig-line {
        border-top: 1.5px solid #718096;
        padding-top: 6px;
        margin: 0 auto;
        max-width: 210px;
    }
    .sanad-sig-script {
        font-family: var(--font-serif);
        font-style: italic;
        font-weight: 700;
        font-size: 1.15rem;
        color: #1B4D3E;
        margin-bottom: 4px;
    }
    .sanad-footer-bar {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 8px;
        border-top: 1px solid #E2E8F0;
        margin-top: 26px;
        padding-top: 12px;
        font-size: 0.78rem;
        color: #64748B;
        text-align: left;
    }
    @media (max-width: 640px) {
        .sanad-signatures {
            grid-template-columns: 1fr;
            gap: 18px;
        }
    }
    @media print {
        .nav-header, .subhero, .sanad-action-bar, .sanad-search-box, footer, .mobile-app-bottom-bar, .floating-whatsapp-container {
            display: none !important;
        }
        body {
            background: #FFFFFF !important;
            padding: 0 !important;
        }
        .sanad-frame-outer {
            box-shadow: none !important;
            margin: 0 !important;
            border-width: 5px !important;
        }
    }
</style>

<!-- Subhero Header Banner -->
<section class="subhero sanad-subhero">
    <div class="container text-center">
        <span class="subhero-eyebrow">Academic Integrity &amp; Sanad</span>
        <h1>Certificate Verification</h1>
        <p class="mx-auto">Verify official graduation credentials, Ijazah, and Sanad certificates from AL-TAQWA Institute of Islamic Studies.</p>
    </div>
</section>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            @if($verifyCode && $enrollment)
                @php
                    $certCode = $enrollment->order_id ?: ('ALT-' . str_pad($enrollment->id, 4, '0', STR_PAD_LEFT));
                    $issueDate = $enrollment->completed_at
                        ? $enrollment->completed_at->format('F d, Y')
                        : ($enrollment->updated_at ? $enrollment->updated_at->format('F d, Y') : date('F d, Y'));
                    $studentName = $enrollment->student ? $enrollment->student->name : 'Registered Student';
                    $courseName = $enrollment->course ? $enrollment->course->name : 'Islamic Studies Program';
                    $categoryName = ($enrollment->course && $enrollment->course->category)
                        ? $enrollment->course->category->name
                        : 'Faculty of Islamic Sciences';
                    $duration = $enrollment->course ? ($enrollment->course->duration_label ?: 'Certified Program') : 'Certified Program';
                    $cohort = $enrollment->batch ? $enrollment->batch->name : 'General Community Batch';
                @endphp

                <!-- Verified Status & Actions Bar -->
                <div class="sanad-action-bar">
                    <div class="d-flex flex-wrap align-items-center" style="gap: 8px 10px; min-width: 0;">
                        <span class="badge badge-success px-3 py-2" style="font-size: 0.85rem; border-radius: 9999px;">
                            <i class="fas fa-shield-alt mr-1"></i> Verified Authentic Sanad
                        </span>
                        @if(!empty($marksheetData['showMarksheet']))
                            <span class="badge px-3 py-2" style="font-size: 0.82rem; border-radius: 9999px; background: #FDF6E2; color: #8A6924; border: 1px solid #C9A35A;">
                                <i class="fas fa-award mr-1"></i> Includes Result Card + Report Card
                            </span>
                        @endif
                        <span class="small text-muted text-break">Ref: <strong class="text-dark">{{ $certCode }}</strong></span>
                    </div>
                    <div class="d-flex flex-wrap" style="gap: 8px;">
                        <button type="button" onclick="window.print()" class="btn btn-sm btn-outline-dark font-weight-bold px-3" style="border-radius: 8px;">
                            <i class="fas fa-print mr-1"></i> Print Documents
                        </button>
                        <a href="{{ route('storefront.download_certificate', $certCode) }}" class="btn btn-sm btn-gold font-weight-bold px-3" style="border-radius: 8px;">
                            <i class="fas fa-file-pdf mr-1"></i> {{ !empty($marksheetData['showMarksheet']) ? 'Download Sanad, Result & Report Card PDF' : 'Download Official PDF' }}
                        </a>
                    </div>
                </div>

                <!-- Live Rendered Certificate Document -->
                <div class="sanad-frame-outer" id="certificateDocumentCard">
                    <div class="sanad-frame-inner">
                        <div class="sanad-watermark" aria-hidden="true">تقوى</div>

                        <div style="position: relative; z-index: 1;">
                            <div class="sanad-bismillah">
                                <span style="color: #C9A35A;">&#9670;</span> &nbsp; BISMILLAHIR RAHMANIR RAHEEM &nbsp; <span style="color: #C9A35A;">&#9670;</span>
                            </div>

                            <div class="mb-2">
                                <img src="{{ asset('assets/images/altaqwa-logo-transparent.png') }}"
                                     onerror="this.src='{{ asset('assets/images/altaqwa-logo.png') }}'"
                                     alt="AL-TAQWA Institute Emblem"
                                     style="width: 68px; height: 68px; border-radius: 0; border: none; object-fit: contain; background: transparent; box-shadow: none; display: inline-block;">
                            </div>

                            <h2 style="font-family: var(--font-serif); font-size: clamp(1.15rem, 3vw, 1.55rem); font-weight: 700; color: #063D2E; letter-spacing: 1.5px; text-transform: uppercase; margin-bottom: 4px;">
                                AL-TAQWA INSTITUTE OF ISLAMIC STUDIES
                            </h2>
                            <div style="font-size: 0.78rem; color: #9F7E3A; font-weight: 700; letter-spacing: 2.2px; text-transform: uppercase;">
                                Taleem &bull; Tarbiyah &bull; Tazkiyah
                            </div>
                            <p style="font-size: 0.8rem; color: #5F7369; margin: 6px auto 0; max-width: 620px;">
                                Whoever travels a path in search of knowledge, Allah will make easy for him a path to Paradise. &mdash; Sahih Muslim
                            </p>

                            <div>
                                <div class="sanad-title-banner">
                                    Sanad &bull; Certificate of Completion
                                </div>
                            </div>

                            <div style="font-size: 0.92rem; color: #4A5568; font-style: italic;">
           
                                This is to solemnly attest and certify that
                            </div>

                            <div>
                                <div class="sanad-student-name">{{ $studentName }}</div>
                            </div>

                            <p style="font-size: 0.92rem; color: #4A5568; max-width: 640px; margin: 0 auto 10px; line-height: 1.55;">
                                has successfully fulfilled all prescribed academic coursework, live Halqa attendance requirements, and scholastic evaluations, and is hereby awarded recognition in
                            </p>

                            <div class="sanad-course-name">
                                <span style="color: #C9A35A;">&#9670;</span> &nbsp; {{ $courseName }} &nbsp; <span style="color: #C9A35A;">&#9670;</span>
                            </div>

                            <div class="sanad-meta-strip">
                                <span>Department: <strong style="color: #063D2E;">{{ $categoryName }}</strong></span>
                                <span style="color: #C9A35A;">&bull;</span>
                                <span>Duration: <strong style="color: #063D2E;">{{ $duration }}</strong></span>
                                <span style="color: #C9A35A;">&bull;</span>
                                <span>Cohort: <strong style="color: #063D2E;">{{ $cohort }}</strong></span>
                                <span style="color: #C9A35A;">&bull;</span>
                                <span>Status: <strong style="color: #14644A; text-transform: uppercase;">{{ $enrollment->status }}</strong></span>
                            </div>

                            <div class="sanad-signatures">
                                <div>
                                    <div class="sanad-sig-script">Shaykh Ahmed</div>
                                    <div class="sanad-sig-line">
                                        <div style="font-size: 0.85rem; font-weight: 700; color: #063D2E;">Ustadh &amp; Instructor</div>
                                        <div style="font-size: 0.72rem; color: #5F7369;">Faculty of Sacred Sciences &bull; AL-TAQWA Institute of Islamic Studies</div>
                                    </div>
                                </div>

                                <div>
                                    <img src="{{ asset('assets/images/altaqwa-seal.png') }}"
                                         onerror="this.style.display='none'"
                                         alt="Official AL-TAQWA Seal"
                                         style="width: 84px; height: 84px; object-fit: contain;">
                                </div>

                                <div>
                                    <div class="sanad-sig-script">Dr. M. Qasim</div>
                                    <div class="sanad-sig-line">
                                        <div style="font-size: 0.85rem; font-weight: 700; color: #063D2E;">Academic Dean &amp; Chancellor</div>
                                        <div style="font-size: 0.72rem; color: #5F7369;">AL-TAQWA Institute of Islamic Studies</div>
                                    </div>
                                </div>
                            </div>

                            <div class="sanad-footer-bar">
                                <div>
                                    <span style="color: #C9A35A;">&#9670;</span>
                                    Certificate Ref: <strong style="color: #063D2E;">{{ $certCode }}</strong> &bull; Issued: <strong>{{ $issueDate }}</strong>
                                </div>
                                <div>
                                    Verified at: <strong style="color: #063D2E;">{{ url('/verify-certificate/' . $certCode) }}</strong>
                                    <span style="color: #C9A35A;">&#9670;</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @if(!empty($marksheetData['showMarksheet']))
                    <!-- Verified Result Card Page 2 Preview -->
                    <div class="sanad-frame-outer mt-4" id="certificateMarksheetCard">
                        <div class="sanad-frame-inner" style="text-align: left;">
                            <div class="d-flex flex-wrap justify-content-between align-items-center pb-3 mb-3" style="border-bottom: 1.5px solid #C9A35A; gap: 12px;">
                                <div>
                                    <div style="font-size: 0.72rem; font-weight: 700; color: #9F7E3A; letter-spacing: 1.6px; text-transform: uppercase;">Official Result Card &bull; Page 2 of 3</div>
                                    <h3 style="font-family: var(--font-serif); font-size: 1.25rem; font-weight: 700; color: #063D2E; margin: 2px 0 0;">Statement of Marks &amp; Subject Results</h3>
                                </div>
                                <span class="badge px-3 py-2" style="background: #063D2E; color: #fff; border: 1px solid #C9A35A;">Ref: {{ $certCode }}</span>
                            </div>

                            <div class="row align-items-center mb-3 p-3" style="background: #FCFDFC; border: 1px solid #D9E2DC; border-radius: 10px;">
                                <div class="col-md-9">
                                    <div class="row" style="row-gap: 8px; font-size: 0.9rem;">
                                        <div class="col-sm-6">
                                            <span class="text-muted small d-block">Candidate Name</span>
                                            <strong style="color: #063D2E;">{{ $studentName }}</strong>
                                        </div>
                                        <div class="col-sm-6">
                                            <span class="text-muted small d-block">Father's / Parent's Name</span>
                                            <strong style="color: #063D2E;">{{ $marksheetData['parentName'] }}</strong>
                                        </div>
                                        <div class="col-sm-6">
                                            <span class="text-muted small d-block">Program / Course</span>
                                            <strong style="color: #063D2E;">{{ $courseName }}</strong>
                                        </div>
                                        <div class="col-sm-6">
                                            <span class="text-muted small d-block">Student ID &amp; Cohort</span>
                                            <strong>{{ $marksheetData['studentCode'] }}</strong> &bull; {{ $cohort }}
                                        </div>
                                        <div class="col-12">
                                            <span class="text-muted small d-block">Residential Address</span>
                                            <strong>{{ $marksheetData['studentAddress'] }}</strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 text-center mt-3 mt-md-0">
                                    @php $studentAvatar = $enrollment->student && $enrollment->student->photo ? $enrollment->student->photo : asset('global_assets/images/user.png'); @endphp
                                    <img src="{{ $studentAvatar }}" alt="{{ $studentName }}" style="width: 84px; height: 96px; object-fit: cover; border: 2px solid #C9A35A; padding: 2px; border-radius: 6px; background: #fff;">
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered table-sm mb-3" style="font-size: 0.9rem;">
                                    <thead style="background: #063D2E; color: #fff;">
                                        <tr>
                                            <th class="text-center" style="width: 55px;">Sr.</th>
                                            <th>Subject / Paper Title</th>
                                            <th class="text-center">Max Marks</th>
                                            <th class="text-center">Marks Obtained</th>
                                            <th class="text-center">%</th>
                                            <th class="text-center">Grade</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($marksheetData['marksheetRows'] as $idx => $mRow)
                                            <tr>
                                                <td class="text-center">{{ $idx + 1 }}</td>
                                                <td class="font-weight-semibold">{{ $mRow['subject'] }}</td>
                                                <td class="text-center">{{ rtrim(rtrim(number_format($mRow['max_marks'], 1), '0'), '.') }}</td>
                                                <td class="text-center font-weight-bold text-success">{{ rtrim(rtrim(number_format($mRow['obtained_marks'], 1), '0'), '.') }}</td>
                                                <td class="text-center">{{ number_format($mRow['percentage'], 1) }}%</td>
                                                <td class="text-center font-weight-bold" style="color: #9F7E3A;">{{ $mRow['grade'] }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center text-muted font-italic py-3">
                                                    Subject-wise evaluation marks have not been finalized yet by the assigned faculty.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                    @if(count($marksheetData['marksheetRows']) > 0)
                                        <tfoot style="background: #F4EFE3; font-weight: 700; color: #063D2E;">
                                            <tr>
                                                <td colspan="2" class="text-right">Grand Total &amp; Result ({{ $marksheetData['resultStatus'] }})</td>
                                                <td class="text-center">{{ rtrim(rtrim(number_format($marksheetData['totalMaxMarks'], 1), '0'), '.') }}</td>
                                                <td class="text-center">{{ rtrim(rtrim(number_format($marksheetData['totalObtainedMarks'], 1), '0'), '.') }}</td>
                                                <td class="text-center">{{ number_format($marksheetData['overallPercentage'], 1) }}%</td>
                                                <td class="text-center" style="color: #9F7E3A;">{{ $marksheetData['overallGrade'] }}</td>
                                            </tr>
                                        </tfoot>
                                    @endif
                                </table>
                            </div>
                        </div>
                    </div>

                    @if(!empty($marksheetData['showReportCard']) && !empty($marksheetData['reportCard']))
                        @php $rc = $marksheetData['reportCard']; @endphp
                        <!-- Verified Academic Report Card Page 3 Preview -->
                        <div class="sanad-frame-outer mt-4" id="certificateReportCard">
                            <div class="sanad-frame-inner" style="text-align: left;">
                                <div class="d-flex flex-wrap justify-content-between align-items-center pb-3 mb-3" style="border-bottom: 1.5px solid #C9A35A; gap: 12px;">
                                    <div>
                                        <div style="font-size: 0.72rem; font-weight: 700; color: #9F7E3A; letter-spacing: 1.6px; text-transform: uppercase;">Official Academic Report Card &bull; Page 3 of 3</div>
                                        <h3 style="font-family: var(--font-serif); font-size: 1.25rem; font-weight: 700; color: #063D2E; margin: 2px 0 0;">Progress, Attendance &amp; Tarbiyah Evaluation</h3>
                                    </div>
                                    <span class="badge px-3 py-2" style="background: #063D2E; color: #fff; border: 1px solid #C9A35A;">Ref: {{ $certCode }}</span>
                                </div>

                                <div class="row" style="row-gap: 16px;">
                                    <div class="col-md-6">
                                        <table class="table table-bordered table-sm mb-0" style="font-size: 0.88rem;">
                                            <thead style="background: #063D2E; color: #fff;">
                                                <tr><th colspan="2">1. Scholastic &amp; Attendance Summary</th></tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="text-muted">Live Halqa Attendance</td>
                                                    <td class="text-right font-weight-bold" style="color: #063D2E;">{{ number_format((float) $rc['attendance_pct'], 1) }}%</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted">Sessions Attended</td>
                                                    <td class="text-right font-weight-semibold">{{ $rc['classes_attended'] }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted">Assignments &amp; Sabaq Work</td>
                                                    <td class="text-right font-weight-bold" style="color: #063D2E;">{{ $rc['assignments_grade'] }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted">Final Result Standing</td>
                                                    <td class="text-right font-weight-bold" style="color: #9F7E3A;">{{ $marksheetData['resultStatus'] }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="col-md-6">
                                        <table class="table table-bordered table-sm mb-0" style="font-size: 0.88rem;">
                                            <thead style="background: #063D2E; color: #fff;">
                                                <tr><th colspan="2">2. Tarbiyah, Adab &amp; Conduct</th></tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="text-muted">Punctuality &amp; Regularity</td>
                                                    <td class="text-right font-weight-bold" style="color: #063D2E;">{{ $rc['punctuality_rating'] }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted">Adab, Akhlaq &amp; Discipline</td>
                                                    <td class="text-right font-weight-bold" style="color: #063D2E;">{{ $rc['conduct_rating'] }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted">Halqa Class Participation</td>
                                                    <td class="text-right font-weight-bold" style="color: #063D2E;">{{ $rc['participation_rating'] }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted">Overall Progress Rating</td>
                                                    <td class="text-right font-weight-bold" style="color: #9F7E3A;">{{ $rc['academic_rating'] }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="mt-3 p-3 rounded" style="background: #FAF8F2; border: 1px solid #C9A35A; font-size: 0.88rem;">
                                    <div class="font-weight-bold small text-uppercase" style="color: #063D2E;">Ustadh / Faculty Evaluation Remarks</div>
                                    <div class="text-dark mt-1">{{ $rc['teacher_remarks'] }}</div>
                                    <div class="mt-2 pt-2 small" style="border-top: 1px dashed #D6C394; color: #5F7369;">
                                        <strong style="color: #9F7E3A;">Academic Council Endorsement:</strong> {{ $rc['dean_remarks'] }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                @endif
            @elseif($verifyCode)
                <div style="background: #FFFFFF; border: 1.5px solid #E57373; border-radius: var(--radius-lg); padding: 32px 26px; box-shadow: 0 4px 18px rgba(0, 0, 0, 0.05); text-align: center; margin-bottom: 28px;">
                    <div style="color: #D32F2F; font-size: 2.5rem; margin-bottom: 12px;">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <h4 style="font-family: var(--font-serif); font-size: 1.4rem; color: var(--primary-dark); margin-bottom: 8px;">
                        No Record Found for Code: "{{ $verifyCode }}"
                    </h4>
                    <p style="color: var(--muted); font-size: 0.9rem; margin-bottom: 0;">
                        Please check the certificate code carefully and re-enter, or contact <a href="mailto:officialaltaqwa@gmail.com" style="color: var(--gold-dark); font-weight: 700;">officialaltaqwa@gmail.com</a> for manual transcript lookup.
                    </p>
                </div>
            @endif

            <!-- Search Input Box -->
            <div class="sanad-search-box" style="background: #FFFFFF; border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 28px 24px; box-shadow: 0 4px 18px rgba(6, 61, 46, 0.06);">
                <form action="{{ route('storefront.verify_certificate') }}" method="GET">
                    <label style="font-weight: 700; color: var(--primary-dark); font-size: 0.92rem; display: block; margin-bottom: 8px;">
                        {{ ($verifyCode && $enrollment) ? 'Verify Another Certificate Code or Order ID:' : 'Enter Certificate Verification Code or Order ID:' }}
                    </label>
                    <div class="input-group mb-2">
                        <input type="text"
                               name="code"
                               class="form-control form-control-lg text-uppercase"
                               placeholder="e.g. ALT-1001 or certificate order code"
                               value="{{ $verifyCode }}"
                               required
                               style="border: 1.5px solid var(--border); border-radius: var(--radius-sm) 0 0 var(--radius-sm); font-size: 1rem; padding: 12px 16px;">
                        <div class="input-group-append">
                            <button class="btn btn-gold" type="submit" style="border-radius: 0 var(--radius-sm) var(--radius-sm) 0; padding: 0 24px;">
                                <i class="fas fa-search mr-1"></i> Verify Credential
                            </button>
                        </div>
                    </div>
                    <small style="color: var(--muted); font-size: 0.8rem;">
                        You can also scan the QR code printed on the official digital certificate or transcript.
                    </small>
                </form>
            </div>

        </div>
    </div>
</div>

@endsection
