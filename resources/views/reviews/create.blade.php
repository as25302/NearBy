@extends('layouts.app')

@section('title', __('messages.leave_review'))

@section('content')
    <div class="page-header">
        <h2>⭐ {{ __('messages.leave_review') }}</h2>
    </div>

    <div style="max-width: 600px; margin: 0 auto;">
        <div style="background: white; padding: 2.5rem; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
            
            <div style="background: linear-gradient(135deg, #667eea15 0%, #764ba215 100%); padding: 2rem; border-radius: 12px; margin-bottom: 2rem; border-left: 4px solid #667eea;">
                <h3 style="color: #667eea; margin: 0 0 0.75rem; font-size: 20px;">{{ $booking->service->name }}</h3>
                <p style="margin: 0 0 1rem; color: #666; display: flex; align-items: center; gap: 0.5rem;">
                    📍 {{ $booking->serviceProvider->name }}
                </p>
                <p style="margin: 0; color: #999; font-size: 14px;">{{ $booking->serviceProvider->business->name }}</p>
            </div>

            <form action="{{ route('reviews.store', $booking) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <label style="display: block; margin-bottom: 1.5rem; font-weight: 600; color: #333; font-size: 16px;">
                    {{ __('messages.rate_service') }}
                </label>

                <div style="display: flex; justify-content: space-around; margin-bottom: 2.5rem; gap: 0.75rem;">
                    @for($i = 1; $i <= 5; $i++)
                        <label style="cursor: pointer; display: flex; flex-direction: column; align-items: center; gap: 0.75rem; flex: 1;">
                            <input type="radio" name="rating" value="{{ $i }}" required 
                                   style="width: 0; height: 0; opacity: 0; cursor: pointer;">
                            <span style="font-size: 40px; transition: transform 0.2s; display: block;"
                                  id="emoji-{{ $i }}">
                                @if($i == 1)
                                    😞
                                @elseif($i == 2)
                                    😕
                                @elseif($i == 3)
                                    😐
                                @elseif($i == 4)
                                    🙂
                                @else
                                    😍
                                @endif
                            </span>
                            <span style="font-size: 12px; color: #999; font-weight: 500;">{{ $i }}</span>
                        </label>
                    @endfor
                </div>

                <label style="display: block; margin-bottom: 0.75rem; font-weight: 600; color: #333; font-size: 16px;">
                    {{ __('messages.comment') }}
                    <span style="font-weight: 400; color: #999; font-size: 13px;">({{ __('messages.optional') }})</span>
                </label>

                <textarea name="comment" placeholder="Share more about your experience..." 
                          style="width: 100%; min-height: 120px; padding: 1rem; border: 1px solid #ddd; border-radius: 8px; font-family: inherit; font-size: 14px; margin-bottom: 2rem; resize: vertical; transition: border-color 0.3s;"
                          maxlength="500"
                          onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                          onblur="this.style.borderColor='#ddd'; this.style.boxShadow='none'"></textarea>

                <label style="display: block; margin-bottom: 1rem; font-weight: 600; color: #333; font-size: 16px;">
                    📷 {{ __('messages.upload_photo') }}
                    <span style="font-weight: 400; color: #999; font-size: 13px;">({{ __('messages.optional') }})</span>
                </label>

                <div style="border: 2px dashed #667eea; border-radius: 8px; padding: 2rem; text-align: center; margin-bottom: 2rem; background: #f9f9f9; cursor: pointer;"
                     id="dropzone"
                     ondrop="handleDrop(event)"
                     ondragover="event.preventDefault(); this.style.background='#667eea10'"
                     ondragleave="this.style.background='#f9f9f9'">
                    <i class="ti ti-cloud-upload" style="font-size: 32px; color: #667eea; display: block; margin-bottom: 0.5rem;"></i>
                    <p style="margin: 0; color: #667eea; font-weight: 600;">Drag and drop your photo here</p>
                    <p style="margin: 0.5rem 0 0; color: #999; font-size: 14px;">or click to browse</p>
                </div>

                <input type="file" name="photo" id="photoInput" accept="image/*" style="display: none;"
                       onchange="document.getElementById('fileName').textContent = this.files[0]?.name || 'No file chosen'">

                <p id="fileName" style="text-align: center; color: #667eea; margin-bottom: 2rem; font-size: 14px;">No file chosen</p>

                <button type="submit" class="btn" style="width: 100%; justify-content: center; padding: 1rem; font-size: 16px; margin-bottom: 1rem;">
                    <i class="ti ti-send"></i>
                    {{ __('messages.submit_review') }}
                </button>

                <a href="{{ route('bookings.show', $booking) }}" style="display: block; text-align: center; color: #667eea; text-decoration: none; font-weight: 500; padding: 0.75rem;">
                    ← {{ __('messages.back') }}
                </a>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('dropzone').addEventListener('click', () => {
            document.getElementById('photoInput').click();
        });

        function handleDrop(e) {
            e.preventDefault();
            e.target.style.background = '#f9f9f9';
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                document.getElementById('photoInput').files = files;
                document.getElementById('fileName').textContent = files[0].name;
            }
        }
    </script>
@endsection