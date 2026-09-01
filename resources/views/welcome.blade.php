@extends('layouts.master')
@section('title', __('pos_trans.neopos_welcome_page_title'))

@section('content')
<style>
  
  
 

    .neopos-logo-pill {
     
        
        height: 764px;
        border-radius: 22px;
        box-shadow:
            0 10px 30px rgba(0, 0, 0, 0.15),
            0 0 0 1px rgba(255, 255, 255, 0.8);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
        background: white;
        padding: 15px;
    }

    .neopos-logo-img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        filter: drop-shadow(0 5px 15px rgba(0, 0, 0, 0.1));
    }

    .neopos-logo-text-main {
        font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        font-size: 36px;
        font-weight: 900;
        letter-spacing: 1px;
        text-transform: uppercase;
        background: linear-gradient(135deg, #093773 0%, #0d4a9c 50%, #1e5bb9 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-shadow: 0 2px 10px rgba(9, 55, 115, 0.1);
    }

    .neopos-logo-sub {
        font-size: 12px;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: #909ba7;
        font-weight: 600;
    }

   
</style>

            {{-- النص والهوية (يمين) --}}
            <div class="neopos-main-right">
                <div class="neopos-brand-row">
                    <div class="neopos-logo-pill">
                        <img src="{{ asset('assets/images/logo.png') }}" alt="NeoPOS Logo" class="neopos-logo-img">
                    </div>
                    <div>
                       
                       
                    </div>
                </div>

</div>
@endsection