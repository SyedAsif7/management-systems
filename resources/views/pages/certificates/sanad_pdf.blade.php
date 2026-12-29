<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Official Sanad &bull; {{ $certCode }}</title>
<style>
    @page {
        size: a4 landscape;
        margin: 6mm 7mm;
    }
    * {
        box-sizing: border-box;
    }
    body {
        font-family: 'DejaVu Serif', Georgia, serif;
        margin: 0;
        padding: 0;
        background-color: #FAF9F5;
        color: #14261F;
    }
    table.cert-outer {
        width: 100%;
        border-collapse: collapse;
        border: 4px solid #C9A35A;
        background-color: #FFFFFF;
    }
    table.cert-inner {
        width: 100%;
        border-collapse: collapse;
        border: 1.5px solid #063D2E;
        background-color: #FFFFFF;
    }
</style>
</head>
<body>

<table class="cert-outer" cellpadding="0" cellspacing="0">
    <tr>
        <td style="padding: 4px;">
            <table class="cert-inner" cellpadding="0" cellspacing="0">
                <!-- Row 1: Bismillah Inscription -->
                <tr>
                    <td style="padding: 12px 20px 4px 20px;" align="center">
                        <span style="font-size: 9px; color: #C9A35A;">&#9670;</span>
                        &nbsp;
                        <span style="font-size: 10.5px; color: #063D2E; font-weight: bold; letter-spacing: 2px;">
                            BISMILLAHIR RAHMANIR RAHEEM
                        </span>
                        &nbsp;
                        <span style="font-size: 9px; color: #C9A35A;">&#9670;</span>
                    </td>
                </tr>

                <!-- Row 2: University Logo Emblem -->
                <tr>
                    <td style="padding: 2px 20px 4px 20px;" align="center">
                        @if(!empty($logoBase64))
                            <img src="{{ $logoBase64 }}" width="46" height="46" style="border-radius: 6px; border: 1.5px solid #C9A35A;" alt="AL-TAQWA">
                        @endif
                    </td>
                </tr>

                <!-- Row 3: University Title -->
                <tr>
                    <td style="padding: 2px 20px 1px 20px;" align="center">
                        <span style="font-size: 20px; font-weight: bold; color: #063D2E; text-transform: uppercase; letter-spacing: 2px;">
                            AL-TAQWA INSTITUTE OF ISLAMIC STUDIES
                        </span>
                    </td>
                </tr>

                <!-- Row 4: Motto & Hadith -->
                <tr>
                    <td style="padding: 1px 20px 6px 20px;" align="center">
                        <span style="font-size: 9px; color: #9F7E3A; text-transform: uppercase; font-weight: bold; letter-spacing: 2.5px;">
                            Taleem &bull; Tarbiyah &bull; Tazkiyah
                        </span>
                        <br>
                        <span style="font-size: 8px; color: #5F7369; font-style: italic;">
                            &ldquo;Whoever travels a path in search of knowledge, Allah will make easy for him a path to Paradise.&rdquo; &mdash; Sahih Muslim
                        </span>
                    </td>
                </tr>

                <!-- Row 5: Plaque Banner -->
                <tr>
                    <td style="padding: 6px 20px;" align="center">
                        <table align="center" cellpadding="0" cellspacing="0" style="border-top: 1.5px solid #C9A35A; border-bottom: 1.5px solid #C9A35A; background-color: #FAF8F2;">
                            <tr>
                                <td align="center" style="font-size: 12.5px; font-weight: bold; color: #063D2E; text-transform: uppercase; padding: 3px 32px; letter-spacing: 2.5px;">
                                    SANAD &bull; CERTIFICATE OF COMPLETION
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Row 6: Attestation Line -->
                <tr>
                    <td style="padding: 6px 20px 2px 20px;" align="center">
                        <span style="font-size: 10px; color: #4A5568; font-style: italic;">
                            This is to solemnly attest and certify that
                        </span>
                    </td>
                </tr>

                <!-- Row 7: Student Name -->
                <tr>
                    <td style="padding: 3px 20px 6px 20px;" align="center">
                        <span style="font-size: 26px; font-weight: bold; color: #063D2E; border-bottom: 2px solid #C9A35A; padding: 0 36px 3px 36px; letter-spacing: 1px;">
                            {{ $studentName }}
                        </span>
                    </td>
                </tr>

                <!-- Row 8: Narrative -->
                <tr>
                    <td style="padding: 4px 70px 6px 70px;" align="center">
                        <span style="font-size: 9.5px; color: #4A5568; line-height: 1.4;">
                            has successfully fulfilled all prescribed academic coursework, live Halqa attendance mandates, and scholastic evaluations with distinction, and is hereby awarded graduation honors in
                        </span>
                    </td>
                </tr>

                <!-- Row 9: Course Title -->
                <tr>
                    <td style="padding: 4px 20px 8px 20px;" align="center">
                        <span style="font-size: 10px; color: #C9A35A;">&#9670;</span>
                        &nbsp;
                        <span style="font-size: 17px; font-weight: bold; color: #063D2E; letter-spacing: 0.5px;">
                            {{ $courseName }}
                        </span>
                        &nbsp;
                        <span style="font-size: 10px; color: #C9A35A;">&#9670;</span>
                    </td>
                </tr>

                <!-- Row 10: Metadata Card -->
                <tr>
                    <td style="padding: 4px 20px 12px 20px;" align="center">
                        <table align="center" cellpadding="0" cellspacing="0" style="background-color: #FAF8F2; border: 1px solid #E2D9C8;">
                            <tr>
                                <td style="font-size: 8.5px; color: #2D3748; padding: 3px 16px;">Department: <b style="color: #063D2E;">{{ $categoryName }}</b></td>
                                <td style="color: #C9A35A; padding: 3px 3px;">&bull;</td>
                                <td style="font-size: 8.5px; color: #2D3748; padding: 3px 16px;">Duration: <b style="color: #063D2E;">{{ $duration }}</b></td>
                                <td style="color: #C9A35A; padding: 3px 3px;">&bull;</td>
                                <td style="font-size: 8.5px; color: #2D3748; padding: 3px 16px;">Cohort: <b style="color: #063D2E;">{{ $cohort }}</b></td>
                                <td style="color: #C9A35A; padding: 3px 3px;">&bull;</td>
                                <td style="font-size: 8.5px; color: #14644A; padding: 3px 16px;"><b>Graduated with Honors</b></td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Row 11: Signatures and Rosette Seal -->
                <tr>
                    <td style="padding: 8px 30px 12px 30px;" align="center">
                        <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse;">
                            <tr>
                                <!-- Ustadh Column -->
                                <td width="35%" align="center" valign="bottom">
                                    <table width="175" align="center" cellpadding="0" cellspacing="0">
                                        <tr>
                                            <td align="center" style="height: 22px; vertical-align: bottom; font-size: 14px; font-style: italic; color: #1B4D3E; font-weight: bold; font-family: 'DejaVu Serif', serif;">
                                                Shaykh Ahmed
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="border-top: 1.2px solid #718096; height: 1px; font-size: 1px; line-height: 1px;">&nbsp;</td>
                                        </tr>
                                        <tr>
                                            <td align="center" style="padding-top: 4px; font-size: 10px; font-weight: bold; color: #063D2E;">
                                                Ustadh &amp; Instructor
                                            </td>
                                        </tr>
                                        <tr>
                                            <td align="center" style="font-size: 8px; color: #5F7369; padding-top: 1px;">
                                                Faculty of Sacred Sciences &bull; AL-TAQWA
                                            </td>
                                        </tr>
                                    </table>
                                </td>

                                <!-- Center Accredited Seal -->
                                <td width="30%" align="center" valign="middle">
                                    @if(!empty($sealBase64))
                                        <img src="{{ $sealBase64 }}" width="76" height="76" alt="Official Sanad Seal">
                                    @endif
                                </td>

                                <!-- Chancellor Column -->
                                <td width="35%" align="center" valign="bottom">
                                    <table width="175" align="center" cellpadding="0" cellspacing="0">
                                        <tr>
                                            <td align="center" style="height: 22px; vertical-align: bottom; font-size: 14px; font-style: italic; color: #1B4D3E; font-weight: bold; font-family: 'DejaVu Serif', serif;">
                                                Dr. M. Qasim
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="border-top: 1.2px solid #718096; height: 1px; font-size: 1px; line-height: 1px;">&nbsp;</td>
                                        </tr>
                                        <tr>
                                            <td align="center" style="padding-top: 4px; font-size: 10px; font-weight: bold; color: #063D2E;">
                                                Academic Dean &amp; Chancellor
                                            </td>
                                        </tr>
                                        <tr>
                                            <td align="center" style="font-size: 8px; color: #5F7369; padding-top: 1px;">
                                                AL-TAQWA Institute of Islamic Studies
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Row 12: Security Footer -->
                <tr>
                    <td style="border-top: 1px solid #E2E8F0; padding: 6px 20px 8px 20px;">
                        <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse;">
                            <tr>
                                <td align="left" width="50%" style="font-size: 8px; color: #718096;">
                                    <span style="color: #C9A35A; font-size: 8px;">&#9670;</span>
                                    Certificate Ref: <b style="color: #063D2E;">{{ $certCode }}</b> &bull; Issued: <b>{{ $issueDate }}</b>
                                </td>
                                <td align="right" width="50%" style="font-size: 8px; color: #718096;">
                                    Verify Authenticity: <b style="color: #063D2E;">altaqwauniversity.com/verify-certificate/{{ $certCode }}</b>
                                    <span style="color: #C9A35A; font-size: 8px;">&#9670;</span>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>

@if(!empty($showMarksheet))
<div style="page-break-before: always;"></div>

<!-- PAGE 2: OFFICIAL ACADEMIC MARKSHEET -->
<table width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse; border: 4px solid #C9A35A; background-color: #FFFDF8;">
    <tr>
        <td style="padding: 4px;">
            <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse; border: 1.5px solid #063D2E; background-color: #FFFFFF;">
                <!-- Marksheet Header -->
                <tr>
                    <td style="padding: 10px 18px 8px 18px; border-bottom: 1.5px solid #C9A35A; background-color: #FBF8F1;">
                        <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse;">
                            <tr>
                                <td width="10%" align="left" valign="middle">
                                    @if(!empty($logoBase64))
                                        <img src="{{ $logoBase64 }}" width="44" height="44" alt="AL-TAQWA" style="display: block;">
                                    @endif
                                </td>
                                <td width="62%" align="left" valign="middle">
                                    <div style="font-size: 8px; font-weight: bold; color: #9F7E3A; letter-spacing: 1.6px; text-transform: uppercase;">
                                        &#9670; Bismillahir Rahmanir Raheem &#9670;
                                    </div>
                                    <div style="font-size: 14px; font-weight: bold; color: #063D2E; letter-spacing: 0.8px; text-transform: uppercase; margin-top: 1px;">
                                        AL-TAQWA INSTITUTE OF ISLAMIC STUDIES
                                    </div>
                                    <div style="font-size: 8.5px; color: #5F7369; letter-spacing: 1.2px; text-transform: uppercase;">
                                        Official Result Card &bull; Statement of Marks
                                    </div>
                                </td>
                                <td width="28%" align="right" valign="middle">
                                    <div style="display: inline-block; background-color: #063D2E; color: #FFFFFF; font-size: 8.5px; font-weight: bold; padding: 4px 10px; border: 1px solid #C9A35A; letter-spacing: 0.8px; text-transform: uppercase;">
                                        Result Card &bull; Page 2 of 3
                                    </div>
                                    <div style="font-size: 8.5px; color: #063D2E; margin-top: 4px;">
                                        Sanad Ref: <b>{{ $certCode }}</b>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Student Identity, Photo, Parent Name & Address -->
                <tr>
                    <td style="padding: 10px 18px 6px 18px;">
                        <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse; border: 1px solid #D9E2DC; background-color: #FCFDFC;">
                            <tr>
                                <td width="84%" valign="top" style="padding: 8px 12px;">
                                    <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse;">
                                        <tr>
                                            <td width="50%" style="padding: 3px 6px; font-size: 9.5px; color: #2D3748; border-bottom: 1px solid #EDF2F7;">
                                                <span style="color: #5F7369; font-size: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Candidate Name</span><br>
                                                <b style="color: #063D2E; font-size: 11px;">{{ $studentName }}</b>
                                            </td>
                                            <td width="50%" style="padding: 3px 6px; font-size: 9.5px; color: #2D3748; border-bottom: 1px solid #EDF2F7;">
                                                <span style="color: #5F7369; font-size: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Father's / Parent's Name</span><br>
                                                <b style="color: #063D2E; font-size: 10.5px;">{{ $parentName }}</b>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td width="50%" style="padding: 3px 6px; font-size: 9.5px; color: #2D3748; border-bottom: 1px solid #EDF2F7;">
                                                <span style="color: #5F7369; font-size: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Program / Course</span><br>
                                                <b style="color: #063D2E;">{{ $courseName }}</b>
                                            </td>
                                            <td width="50%" style="padding: 3px 6px; font-size: 9.5px; color: #2D3748; border-bottom: 1px solid #EDF2F7;">
                                                <span style="color: #5F7369; font-size: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Student ID &amp; Cohort</span><br>
                                                <b>{{ $studentCode }}</b> &bull; {{ $cohort }} ({{ $duration }})
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="2" style="padding: 4px 6px 2px 6px; font-size: 9px; color: #2D3748;">
                                                <span style="color: #5F7369; font-size: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Residential Address</span><br>
                                                <b>{{ $studentAddress }}</b>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                                <td width="16%" align="center" valign="middle" style="padding: 6px 10px; border-left: 1px solid #D9E2DC; background-color: #FFFDF8;">
                                    @if(!empty($studentPhotoBase64))
                                        <div style="border: 2px solid #C9A35A; padding: 2px; background-color: #FFFFFF; display: inline-block;">
                                            <img src="{{ $studentPhotoBase64 }}" width="70" height="82" alt="{{ $studentName }}" style="display: block; object-fit: cover;">
                                        </div>
                                    @else
                                        <table width="70" height="82" cellpadding="0" cellspacing="0" style="border: 2px solid #C9A35A; background-color: #EDF2F7;">
                                            <tr>
                                                <td align="center" valign="middle" style="font-size: 18px; font-weight: bold; color: #063D2E;">
                                                    {{ strtoupper(substr($studentName, 0, 2)) }}
                                                </td>
                                            </tr>
                                        </table>
                                    @endif
                                    <div style="font-size: 7.5px; color: #5F7369; margin-top: 3px; text-transform: uppercase;">Student Photo</div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Subject-Wise Marks Table -->
                <tr>
                    <td style="padding: 4px 18px 8px 18px;">
                        <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse; border: 1.5px solid #063D2E;">
                            <thead>
                                <tr style="background-color: #063D2E; color: #FFFFFF;">
                                    <th align="center" width="7%" style="padding: 5px 6px; font-size: 8.5px; text-transform: uppercase; letter-spacing: 0.5px; border-right: 1px solid #14644A;">Sr.</th>
                                    <th align="left" width="43%" style="padding: 5px 8px; font-size: 8.5px; text-transform: uppercase; letter-spacing: 0.5px; border-right: 1px solid #14644A;">Subject / Paper Title</th>
                                    <th align="center" width="13%" style="padding: 5px 6px; font-size: 8.5px; text-transform: uppercase; letter-spacing: 0.5px; border-right: 1px solid #14644A;">Max Marks</th>
                                    <th align="center" width="15%" style="padding: 5px 6px; font-size: 8.5px; text-transform: uppercase; letter-spacing: 0.5px; border-right: 1px solid #14644A;">Marks Obtained</th>
                                    <th align="center" width="12%" style="padding: 5px 6px; font-size: 8.5px; text-transform: uppercase; letter-spacing: 0.5px; border-right: 1px solid #14644A;">Percentage</th>
                                    <th align="center" width="10%" style="padding: 5px 6px; font-size: 8.5px; text-transform: uppercase; letter-spacing: 0.5px;">Grade</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($marksheetRows as $idx => $mRow)
                                    <tr style="background-color: {{ $idx % 2 === 0 ? '#FFFFFF' : '#F8FAF9' }};">
                                        <td align="center" style="padding: 4px 6px; font-size: 9px; color: #4A5568; border-top: 1px solid #CBD5E0; border-right: 1px solid #CBD5E0;">
                                            {{ $idx + 1 }}
                                        </td>
                                        <td align="left" style="padding: 4px 8px; font-size: 9.5px; font-weight: bold; color: #1A202C; border-top: 1px solid #CBD5E0; border-right: 1px solid #CBD5E0;">
                                            {{ $mRow['subject'] }}
                                        </td>
                                        <td align="center" style="padding: 4px 6px; font-size: 9.5px; color: #2D3748; border-top: 1px solid #CBD5E0; border-right: 1px solid #CBD5E0;">
                                            {{ rtrim(rtrim(number_format($mRow['max_marks'], 1), '0'), '.') }}
                                        </td>
                                        <td align="center" style="padding: 4px 6px; font-size: 9.5px; font-weight: bold; color: #063D2E; border-top: 1px solid #CBD5E0; border-right: 1px solid #CBD5E0;">
                                            {{ rtrim(rtrim(number_format($mRow['obtained_marks'], 1), '0'), '.') }}
                                        </td>
                                        <td align="center" style="padding: 4px 6px; font-size: 9px; color: #2D3748; border-top: 1px solid #CBD5E0; border-right: 1px solid #CBD5E0;">
                                            {{ number_format($mRow['percentage'], 1) }}%
                                        </td>
                                        <td align="center" style="padding: 4px 6px; font-size: 9.5px; font-weight: bold; color: #9F7E3A; border-top: 1px solid #CBD5E0;">
                                            {{ $mRow['grade'] }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" align="center" style="padding: 12px 10px; font-size: 9.5px; color: #718096; font-style: italic; border-top: 1px solid #CBD5E0;">
                                            Subject-wise evaluation marks have not been finalized yet by the assigned faculty.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            @if(count($marksheetRows) > 0)
                                <tfoot>
                                    <tr style="background-color: #F4EFE3; border-top: 1.5px solid #063D2E;">
                                        <td colspan="2" align="right" style="padding: 5px 10px; font-size: 9.5px; font-weight: bold; color: #063D2E; text-transform: uppercase; border-right: 1px solid #CBD5E0;">
                                            Grand Total &amp; Overall Standing
                                        </td>
                                        <td align="center" style="padding: 5px 6px; font-size: 9.5px; font-weight: bold; color: #063D2E; border-right: 1px solid #CBD5E0;">
                                            {{ rtrim(rtrim(number_format($totalMaxMarks, 1), '0'), '.') }}
                                        </td>
                                        <td align="center" style="padding: 5px 6px; font-size: 10px; font-weight: bold; color: #063D2E; border-right: 1px solid #CBD5E0;">
                                            {{ rtrim(rtrim(number_format($totalObtainedMarks, 1), '0'), '.') }}
                                        </td>
                                        <td align="center" style="padding: 5px 6px; font-size: 9.5px; font-weight: bold; color: #063D2E; border-right: 1px solid #CBD5E0;">
                                            {{ number_format($overallPercentage, 1) }}%
                                        </td>
                                        <td align="center" style="padding: 5px 6px; font-size: 10px; font-weight: bold; color: #9F7E3A;">
                                            {{ $overallGrade }}
                                        </td>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                    </td>
                </tr>

                <!-- Result Status & Signatures -->
                <tr>
                    <td style="padding: 4px 18px 8px 18px;">
                        <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse;">
                            <tr>
                                <td width="40%" align="left" valign="bottom">
                                    <div style="display: inline-block; border: 1px solid #063D2E; background-color: #EBF5EF; padding: 4px 10px; font-size: 9px; color: #063D2E;">
                                        Final Result: <b style="text-transform: uppercase;">{{ $resultStatus }}</b>
                                    </div>
                                    <div style="font-size: 7.5px; color: #718096; margin-top: 3px;">
                                        Grading: A+ (90%+), A (80%+), B+ (70%+), B (60%+), C (50%+), D (40%+)
                                    </div>
                                </td>
                                <td width="20%" align="center" valign="middle">
                                    @if(!empty($sealBase64))
                                        <img src="{{ $sealBase64 }}" width="48" height="48" alt="Seal" style="display: inline-block;">
                                    @endif
                                </td>
                                <td width="20%" align="center" valign="bottom" style="padding: 0 8px;">
                                    <div style="font-family: 'Times New Roman', serif; font-style: italic; font-weight: bold; font-size: 11px; color: #063D2E;">
                                        Shaykh Ahmed
                                    </div>
                                    <div style="border-top: 1px solid #A0AEC0; font-size: 8px; font-weight: bold; color: #063D2E; padding-top: 2px;">
                                        Course Instructor
                                    </div>
                                </td>
                                <td width="20%" align="center" valign="bottom" style="padding: 0 8px;">
                                    <div style="font-family: 'Times New Roman', serif; font-style: italic; font-weight: bold; font-size: 11px; color: #063D2E;">
                                        Dr. M. Qasim
                                    </div>
                                    <div style="border-top: 1px solid #A0AEC0; font-size: 8px; font-weight: bold; color: #063D2E; padding-top: 2px;">
                                        Controller of Examinations
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Marksheet Footer -->
                <tr>
                    <td style="border-top: 1px solid #E2E8F0; padding: 5px 18px 7px 18px;">
                        <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse;">
                            <tr>
                                <td align="left" width="50%" style="font-size: 8px; color: #718096;">
                                    <span style="color: #C9A35A; font-size: 8px;">&#9670;</span>
                                    Result Card Ref: <b style="color: #063D2E;">{{ $certCode }}</b> &bull; Issued: <b>{{ $issueDate }}</b>
                                </td>
                                <td align="right" width="50%" style="font-size: 8px; color: #718096;">
                                    Verify Authenticity: <b style="color: #063D2E;">altaqwauniversity.com/verify-certificate/{{ $certCode }}</b>
                                    <span style="color: #C9A35A; font-size: 8px;">&#9670;</span>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
@endif

@if(!empty($showReportCard) && !empty($reportCard))
<div style="page-break-before: always;"></div>

<!-- PAGE 3: OFFICIAL ACADEMIC REPORT CARD -->
<table width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse; border: 4px solid #C9A35A; background-color: #FFFDF8;">
    <tr>
        <td style="padding: 4px;">
            <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse; border: 1.5px solid #063D2E; background-color: #FFFFFF;">
                <!-- Report Card Header -->
                <tr>
                    <td style="padding: 10px 18px 8px 18px; border-bottom: 1.5px solid #C9A35A; background-color: #FBF8F1;">
                        <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse;">
                            <tr>
                                <td width="10%" align="left" valign="middle">
                                    @if(!empty($logoBase64))
                                        <img src="{{ $logoBase64 }}" width="44" height="44" alt="AL-TAQWA" style="display: block;">
                                    @endif
                                </td>
                                <td width="62%" align="left" valign="middle">
                                    <div style="font-size: 8px; font-weight: bold; color: #9F7E3A; letter-spacing: 1.6px; text-transform: uppercase;">
                                        &#9670; Bismillahir Rahmanir Raheem &#9670;
                                    </div>
                                    <div style="font-size: 14px; font-weight: bold; color: #063D2E; letter-spacing: 0.8px; text-transform: uppercase; margin-top: 1px;">
                                        AL-TAQWA INSTITUTE OF ISLAMIC STUDIES
                                    </div>
                                    <div style="font-size: 8.5px; color: #5F7369; letter-spacing: 1.2px; text-transform: uppercase;">
                                        Official Academic Report Card &bull; Progress, Attendance &amp; Tarbiyah
                                    </div>
                                </td>
                                <td width="28%" align="right" valign="middle">
                                    <div style="display: inline-block; background-color: #063D2E; color: #FFFFFF; font-size: 8.5px; font-weight: bold; padding: 4px 10px; border: 1px solid #C9A35A; letter-spacing: 0.8px; text-transform: uppercase;">
                                        Report Card &bull; Page 3 of 3
                                    </div>
                                    <div style="font-size: 8.5px; color: #063D2E; margin-top: 4px;">
                                        Sanad Ref: <b>{{ $certCode }}</b>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Student Profile Strip -->
                <tr>
                    <td style="padding: 8px 18px 6px 18px;">
                        <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse; border: 1px solid #D9E2DC; background-color: #FCFDFC;">
                            <tr>
                                <td width="86%" valign="middle" style="padding: 6px 12px;">
                                    <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse;">
                                        <tr>
                                            <td width="34%" style="padding: 3px 6px; font-size: 9px; border-bottom: 1px solid #EDF2F7;">
                                                <span style="color: #5F7369; font-size: 7.5px; text-transform: uppercase;">Candidate Name</span><br>
                                                <b style="color: #063D2E; font-size: 10.5px;">{{ $studentName }}</b>
                                            </td>
                                            <td width="33%" style="padding: 3px 6px; font-size: 9px; border-bottom: 1px solid #EDF2F7;">
                                                <span style="color: #5F7369; font-size: 7.5px; text-transform: uppercase;">Father's / Parent's Name</span><br>
                                                <b style="color: #063D2E;">{{ $parentName }}</b>
                                            </td>
                                            <td width="33%" style="padding: 3px 6px; font-size: 9px; border-bottom: 1px solid #EDF2F7;">
                                                <span style="color: #5F7369; font-size: 7.5px; text-transform: uppercase;">Student ID &amp; Cohort</span><br>
                                                <b>{{ $studentCode }}</b> &bull; {{ $cohort }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td width="67%" colspan="2" style="padding: 4px 6px 2px 6px; font-size: 9px;">
                                                <span style="color: #5F7369; font-size: 7.5px; text-transform: uppercase;">Course &amp; Duration</span><br>
                                                <b style="color: #063D2E;">{{ $courseName }}</b> ({{ $duration }})
                                            </td>
                                            <td width="33%" style="padding: 4px 6px 2px 6px; font-size: 8.5px;">
                                                <span style="color: #5F7369; font-size: 7.5px; text-transform: uppercase;">Residential Address</span><br>
                                                <b>{{ $studentAddress }}</b>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                                <td width="14%" align="center" valign="middle" style="padding: 5px 8px; border-left: 1px solid #D9E2DC; background-color: #FFFDF8;">
                                    @if(!empty($studentPhotoBase64))
                                        <img src="{{ $studentPhotoBase64 }}" width="56" height="66" alt="{{ $studentName }}" style="border: 2px solid #C9A35A; padding: 2px; background: #FFF; object-fit: cover; display: block;">
                                    @else
                                        <table width="56" height="66" cellpadding="0" cellspacing="0" style="border: 2px solid #C9A35A; background-color: #EDF2F7;">
                                            <tr>
                                                <td align="center" valign="middle" style="font-size: 16px; font-weight: bold; color: #063D2E;">
                                                    {{ strtoupper(substr($studentName, 0, 2)) }}
                                                </td>
                                            </tr>
                                        </table>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- 2-Column Scholastic & Tarbiyah Evaluation Tables -->
                <tr>
                    <td style="padding: 4px 18px 6px 18px;">
                        <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse;">
                            <tr>
                                <td width="49%" valign="top" style="padding-right: 6px;">
                                    <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse; border: 1.5px solid #063D2E;">
                                        <thead>
                                            <tr style="background-color: #063D2E; color: #FFFFFF;">
                                                <th colspan="2" align="left" style="padding: 5px 10px; font-size: 8.5px; text-transform: uppercase; letter-spacing: 0.6px;">
                                                    1. Scholastic &amp; Attendance Summary
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr style="background-color: #FFFFFF;">
                                                <td style="padding: 5px 10px; font-size: 9px; color: #4A5568; border-top: 1px solid #CBD5E0;">Live Halqa Attendance</td>
                                                <td align="right" style="padding: 5px 10px; font-size: 9.5px; font-weight: bold; color: #063D2E; border-top: 1px solid #CBD5E0;">{{ number_format((float) $reportCard['attendance_pct'], 1) }}%</td>
                                            </tr>
                                            <tr style="background-color: #F8FAF9;">
                                                <td style="padding: 5px 10px; font-size: 9px; color: #4A5568; border-top: 1px solid #CBD5E0;">Sessions / Classes Attended</td>
                                                <td align="right" style="padding: 5px 10px; font-size: 9px; font-weight: bold; color: #1A202C; border-top: 1px solid #CBD5E0;">{{ $reportCard['classes_attended'] }}</td>
                                            </tr>
                                            <tr style="background-color: #FFFFFF;">
                                                <td style="padding: 5px 10px; font-size: 9px; color: #4A5568; border-top: 1px solid #CBD5E0;">Assignments &amp; Sabaq Work</td>
                                                <td align="right" style="padding: 5px 10px; font-size: 9px; font-weight: bold; color: #063D2E; border-top: 1px solid #CBD5E0;">{{ $reportCard['assignments_grade'] }}</td>
                                            </tr>
                                            <tr style="background-color: #F8FAF9;">
                                                <td style="padding: 5px 10px; font-size: 9px; color: #4A5568; border-top: 1px solid #CBD5E0;">Aggregate Marks &amp; Grade</td>
                                                <td align="right" style="padding: 5px 10px; font-size: 9.5px; font-weight: bold; color: #9F7E3A; border-top: 1px solid #CBD5E0;">
                                                    {{ count($marksheetRows) > 0 ? number_format($overallPercentage, 1) . '% (' . $overallGrade . ')' : 'Evaluated' }}
                                                </td>
                                            </tr>
                                            <tr style="background-color: #F4EFE3;">
                                                <td style="padding: 5px 10px; font-size: 9px; font-weight: bold; color: #063D2E; border-top: 1.5px solid #063D2E;">Final Result Standing</td>
                                                <td align="right" style="padding: 5px 10px; font-size: 9.5px; font-weight: bold; color: #063D2E; border-top: 1.5px solid #063D2E;">{{ $resultStatus }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>

                                <td width="51%" valign="top" style="padding-left: 6px;">
                                    <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse; border: 1.5px solid #063D2E;">
                                        <thead>
                                            <tr style="background-color: #063D2E; color: #FFFFFF;">
                                                <th colspan="2" align="left" style="padding: 5px 10px; font-size: 8.5px; text-transform: uppercase; letter-spacing: 0.6px;">
                                                    2. Tarbiyah, Adab &amp; Conduct Report
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr style="background-color: #FFFFFF;">
                                                <td style="padding: 5px 10px; font-size: 9px; color: #4A5568; border-top: 1px solid #CBD5E0;">Punctuality &amp; Regularity</td>
                                                <td align="right" style="padding: 5px 10px; font-size: 9px; font-weight: bold; color: #063D2E; border-top: 1px solid #CBD5E0;">{{ $reportCard['punctuality_rating'] }}</td>
                                            </tr>
                                            <tr style="background-color: #F8FAF9;">
                                                <td style="padding: 5px 10px; font-size: 9px; color: #4A5568; border-top: 1px solid #CBD5E0;">Adab, Akhlaq &amp; Discipline</td>
                                                <td align="right" style="padding: 5px 10px; font-size: 9px; font-weight: bold; color: #063D2E; border-top: 1px solid #CBD5E0;">{{ $reportCard['conduct_rating'] }}</td>
                                            </tr>
                                            <tr style="background-color: #FFFFFF;">
                                                <td style="padding: 5px 10px; font-size: 9px; color: #4A5568; border-top: 1px solid #CBD5E0;">Halqa Class Participation</td>
                                                <td align="right" style="padding: 5px 10px; font-size: 9px; font-weight: bold; color: #063D2E; border-top: 1px solid #CBD5E0;">{{ $reportCard['participation_rating'] }}</td>
                                            </tr>
                                            <tr style="background-color: #F8FAF9;">
                                                <td style="padding: 5px 10px; font-size: 9px; color: #4A5568; border-top: 1px solid #CBD5E0;">Overall Progress Rating</td>
                                                <td align="right" style="padding: 5px 10px; font-size: 9.5px; font-weight: bold; color: #9F7E3A; border-top: 1px solid #CBD5E0;">{{ $reportCard['academic_rating'] }}</td>
                                            </tr>
                                            <tr style="background-color: #F4EFE3;">
                                                <td style="padding: 5px 10px; font-size: 9px; font-weight: bold; color: #063D2E; border-top: 1.5px solid #063D2E;">Program Eligibility</td>
                                                <td align="right" style="padding: 5px 10px; font-size: 9px; font-weight: bold; color: #063D2E; border-top: 1.5px solid #063D2E;">Verified ({{ $duration }})</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Teacher & Dean Remarks -->
                <tr>
                    <td style="padding: 4px 18px 8px 18px;">
                        <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse; border: 1px solid #C9A35A; background-color: #FAF8F2;">
                            <tr>
                                <td style="padding: 7px 12px; font-size: 9px; color: #2D3748; line-height: 1.45;">
                                    <b style="color: #063D2E; text-transform: uppercase; font-size: 8px; letter-spacing: 0.5px;">Ustadh / Faculty Evaluation Remarks:</b><br>
                                    {{ $reportCard['teacher_remarks'] }}
                                    <div style="margin-top: 4px; padding-top: 4px; border-top: 1px dashed #D6C394;">
                                        <b style="color: #9F7E3A; text-transform: uppercase; font-size: 8px; letter-spacing: 0.5px;">Academic Council Endorsement:</b>
                                        {{ $reportCard['dean_remarks'] }}
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Signatures & Seal -->
                <tr>
                    <td style="padding: 2px 18px 6px 18px;">
                        <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse;">
                            <tr>
                                <td width="40%" align="left" valign="bottom" style="font-size: 7.5px; color: #718096;">
                                    Issued strictly for accredited long-term programs (&ge; 6 Months duration).<br>
                                    Official digital transcript verified via AL-TAQWA Academic Registry.
                                </td>
                                <td width="20%" align="center" valign="middle">
                                    @if(!empty($sealBase64))
                                        <img src="{{ $sealBase64 }}" width="46" height="46" alt="Seal" style="display: inline-block;">
                                    @endif
                                </td>
                                <td width="20%" align="center" valign="bottom" style="padding: 0 8px;">
                                    <div style="font-family: 'Times New Roman', serif; font-style: italic; font-weight: bold; font-size: 11px; color: #063D2E;">
                                        Shaykh Ahmed
                                    </div>
                                    <div style="border-top: 1px solid #A0AEC0; font-size: 8px; font-weight: bold; color: #063D2E; padding-top: 2px;">
                                        Class Ustadh / Mentor
                                    </div>
                                </td>
                                <td width="20%" align="center" valign="bottom" style="padding: 0 8px;">
                                    <div style="font-family: 'Times New Roman', serif; font-style: italic; font-weight: bold; font-size: 11px; color: #063D2E;">
                                        Dr. M. Qasim
                                    </div>
                                    <div style="border-top: 1px solid #A0AEC0; font-size: 8px; font-weight: bold; color: #063D2E; padding-top: 2px;">
                                        Academic Dean
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Report Card Footer -->
                <tr>
                    <td style="border-top: 1px solid #E2E8F0; padding: 5px 18px 7px 18px;">
                        <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse;">
                            <tr>
                                <td align="left" width="50%" style="font-size: 8px; color: #718096;">
                                    <span style="color: #C9A35A; font-size: 8px;">&#9670;</span>
                                    Report Card Ref: <b style="color: #063D2E;">{{ $certCode }}</b> &bull; Issued: <b>{{ $issueDate }}</b>
                                </td>
                                <td align="right" width="50%" style="font-size: 8px; color: #718096;">
                                    Verify Authenticity: <b style="color: #063D2E;">altaqwauniversity.com/verify-certificate/{{ $certCode }}</b>
                                    <span style="color: #C9A35A; font-size: 8px;">&#9670;</span>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
@endif

</body>
</html>
