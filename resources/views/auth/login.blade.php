@extends('layouts.app')

@section('content')




    {{-- <div class="content">
        <div class="row">
            <div class="col-md-4 mt-3">
                <div class="message text-center">
                    <h1 style="font-size:45px!important"> 
                        @if(isset(DB::table('schoolinfo')->first()->tagline))
                            {{DB::table('schoolinfo')->first()->tagline}}
                        @else
                            SCHOOL TAG LINE
                        @endif
                    </h1>
                </div>
                <div class="card">
                    <div class="card-header loginheadercard" style="background-color: {{$schoolInfo->schoolcolor}}; color: #fff">{{ __('Login') }} 
                
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="form-group row">
                                <label for="email" class="col-md-4 col-form-label text-md-right"  style="font-size: 15px;" >{{ __('Username') }}</label>
                                <div class="col-md-6">
                                    <input id="email" type="text" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row">

                                <label for="password" class="col-md-4 col-form-label text-md-right"  style="font-size: 15px;" >{{ __('Password') }}</label>
                                <div class="col-md-6">
                                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group row mb-0">
                                <div class="col-md-8 offset-md-4">
                                    <button type="submit" class="btn submit text-white">
                                        {{ __('Login') }}
                                    </button>
                                    @if (Route::has('password.request'))
                                        <a class="btn btn-link" style="color: white" href="{{ route('password.request') }}">
                                            {{ __('Forgot Your Password?') }}
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="row col-md-12 datetime" >
                    <div class="col-md-7 col-7 navbar-brand mr-0 pl-0" style="font-size: 18px; padding-top">
                            @php
                                $date = Carbon\Carbon::parse('Asia/Manila');
                                echo $date->isoFormat('ddd MMMM DD, YYYY');
                            @endphp
                    </div>
                    <div class="col-md-5 col-5">
                        <div class="navbar-brand float-left mr-0" id="time" style="font-size: 18px;"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                @php
                    $adimages = DB::table('adimages')->where('isactive','1')->get()

                @endphp
                <div id="carouselExampleIndicators " class="carousel slide mt-1" data-ride="carousel" style="box-shadow: 2px 2px 5px #737373c9;">
                    
                    <ol class="carousel-indicators">
                        @for($x = 0; $x < count($adimages); $x++)
                            @if($x == 0)
                                <li data-target="#carouselExampleIndicators" data-slide-to="{{$x}}" class="active"></li>
                            @else
                                <li data-target="#carouselExampleIndicators" data-slide-to="{{$x}}"></li>
                            @endif
                        @endfor
                    </ol>
                    <div class="carousel-inner">
                        @foreach ($adimages as $key=>$item)
                            @if( $key == 0)
                                <div class="carousel-item active ">
                                    <img class="d-block w-100 adsimage" src="{{asset($item->picurl)}}" alt="First slide">
                                </div>
                            @else
                                <div class="carousel-item ">
                                    <img class="d-block w-100 adsimage" src="{{asset($item->picurl)}}" alt="First slide">
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
                
            </div>
           
        </div>
    </div> --}}
<div class="login-page">
    <div class="login-box">
        <div class="card">
          <div class="card-body login-card-body">
            <p class="login-box-msg">Sign in to start your session</p>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group row ">
                    <div class="col-md-12 input-group">
                        <input id="email" type="text" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="Username">
                        <div class="input-group-append">
                            <div class="input-group-text">
                              <span class="fas fa-user"></span>
                            </div>
                          </div>
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-md-12 input-group">
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="Password">
                        <div class="input-group-append">
                            <div class="input-group-text">
                              <span class="fas fa-lock"></span>
                            </div>
                        </div>
                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>
                <div class="row">
                        <div class="col-8">
                        </div>
                        <div class="col-4">
                            <button type="submit" class="btn btn-primary btn-block">Sign In</button>
                        </div>
                </div>
            </form>
            
                                   
          
        
        </div>
      </div>
</div>

@endsection
