@php
    $isEnrolled = in_array($course->id, $userEnrolledCourseIds ?? []);
    $sellingPrice = (float) $course->selling_price;
    $effectiveMrp = $course->effective_mrp;
    $discountPct = $course->discount_percentage;
    $thumb = ltrim($course->thumbnail_url ?: 'assets/images/courses/tafseer-ul-quran.jpg', '/');
    $isFree = ($course->fee_type === 'free' || $sellingPrice == 0);
    $isOneTime = in_array($course->fee_type, ['one_time', 'refundable_deposit'], true);
@endphp
<article class="unified-course-card" style="width: 100%; background: #FFFFFF; border: 1.5px solid #E5E7EB; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05); display: flex; flex-direction: column; justify-content: space-between; transition: transform 0.2s, box-shadow 0.2s;">
    <div>
        <div style="position: relative; aspect-ratio: 16 / 9; overflow: hidden; background: #063D2E;">
            <img src="{{ asset($thumb) }}"
                 onerror="this.src='{{ asset('assets/images/courses/tafseer-ul-quran.jpg') }}'"
                 alt="{{ $course->name }}"
                 style="width: 100%; height: 100%; object-fit: cover; display: block;">
            <span style="position: absolute; top: 8px; right: 8px; background: rgba(6, 61, 46, 0.85); color: #FFFFFF; font-size: 10px; font-weight: 700; padding: 4px 8px; border-radius: 4px; letter-spacing: 0.3px; backdrop-filter: blur(4px);">
                {{ $course->category ? $course->category->name : 'Online' }}
            </span>
        </div>

        <div style="padding: 14px 16px 8px;">
            <h5 title="{{ $course->name }}" style="font-family: var(--font-sans, 'Inter', sans-serif); font-size: 14.5px; font-weight: 700; color: #1F2937; line-height: 1.35; margin: 0 0 8px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                {{ $course->name }}
            </h5>

            <div style="margin-bottom: 4px;">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <span style="font-size: 17px; font-weight: 700; color: #28a745; line-height: 1.2;">
                        ₹ {{ $sellingPrice == 0 ? '0' : number_format($sellingPrice, 0) }}
                        @if(!$isFree && $sellingPrice > 0)
                            <span style="font-size: 12px; font-weight: 600; color: #4B5563;">{{ $isOneTime ? 'One-Time' : '/ month' }}</span>
                        @endif
                    </span>
                    @if($discountPct > 0)
                        <span style="background: #28a745; color: #FFFFFF; font-size: 11px; font-weight: 700; padding: 3px 6px; border-radius: 4px; line-height: 1;">
                            {{ $discountPct }}% OFF
                        </span>
                    @endif
                </div>
                <div style="font-size: 12px; text-decoration: line-through; color: #6B7280; margin-top: 2px;">
                    ₹{{ number_format($effectiveMrp, 0) }}
                </div>
            </div>
        </div>
    </div>

    <div style="padding: 4px 16px 16px;">
        <div style="display: flex; align-items: center; gap: 8px;">
            <a href="{{ route('storefront.course_detail', $course->slug) }}"
               style="flex: 1; text-align: center; border: 1.5px solid #4B5563; color: #1F2937; background: #FFFFFF; font-size: 13px; font-weight: 700; border-radius: 6px; padding: 7px 0; text-decoration: none; transition: all 0.2s;">
                Explore
            </a>

            @auth
                @if($isEnrolled)
                    <a href="{{ route('enrollments.my_courses') }}"
                       style="flex: 1; text-align: center; background: #166534; border: 1.5px solid #166534; color: #FFFFFF; font-size: 13px; font-weight: 700; border-radius: 6px; padding: 7px 0; text-decoration: none;">
                        Enrolled ✓
                    </a>
                @else
                    <a href="{{ route('enrollments.checkout', $course->slug) }}"
                       style="flex: 1; text-align: center; background: #28a745; border: 1.5px solid #28a745; color: #FFFFFF; font-size: 13px; font-weight: 700; border-radius: 6px; padding: 7px 0; text-decoration: none; transition: all 0.2s;">
                        Buy Now
                    </a>
                @endif
            @else
                <button type="button"
                        onclick="openQuickAuthModal('{{ $course->slug }}', '{{ addslashes($course->name) }}', '{{ $sellingPrice }}')"
                        style="flex: 1; text-align: center; background: #28a745; border: 1.5px solid #28a745; color: #FFFFFF; font-size: 13px; font-weight: 700; border-radius: 6px; padding: 7px 0; cursor: pointer; transition: all 0.2s;">
                    Buy Now
                </button>
            @endauth
        </div>
    </div>
</article>
