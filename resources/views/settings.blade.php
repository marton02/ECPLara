@extends('layouts.app')

@section('content')
    <!-- ========== title-wrapper start ========== -->
    <div class="title-wrapper pt-30">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="title mb-30">
                    <h2>Beállítások</h2>
                </div>
            </div>
            <!-- end col -->
        </div>
        <!-- end row -->
    </div>
    <!-- ========== title-wrapper end ========== -->

    <div class="card-styles">
        <form action="{{route('beallitasok.store')}}" method="post" enctype="multipart/form-data">
            <input type="hidden" name="settingCategory" value="logo">
            <div class="card-style-3 mb-30">
                <div class="title mb-20 d-flex justify-content-between align-items-center">
                    <h6>
                        Logók és ikonok
                    </h6>
                    <button type="submit" class="btn btn-outline-primary">
                        Mentés
                    </button>
                </div>
                <div class="card-content">
                    <div class="row justify-content-around">
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="hunMenuLogo" class="form-label required">Menü logó</label>
                                <input class="form-control" type="file" id="hunMenuLogo" name="hunMenuLogo" >
                            </div>
                            <div class="d-flex flex-row justify-content-between align-items-center mb-3">
                                @if (!empty($menuLogoHun))
                                <p>
                                    Feltöltött állomány: <a target="_blank" href="{{ Storage::url($menuLogoHun->value) }}">{{explode('/',$menuLogoHun->value)[3]}}</a>
                                </p>
                                @else
                                <p>
                                    Feltöltött állomány: <i>Nincs feltöltött állomány</i>
                                </p>
                                @endif
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="hunFooterLogo" class="form-label required">Lábléc logó</label>
                                <input class="form-control" type="file" id="hunFooterLogo" name="hunFooterLogo" >
                            </div>
                            <div class="d-flex flex-row justify-content-between align-items-center mb-3">
                                @if (!empty($footerLogoHun))
                                <p>
                                    Feltöltött állomány: <a target="_blank" href="{{ Storage::url($footerLogoHun->value) }}">{{explode('/',$footerLogoHun->value)[3]}}</a>
                                </p>
                                @else
                                <p>
                                    Feltöltött állomány: <i>Nincs feltöltött állomány</i>
                                </p>
                                @endif
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="hunFavicon" class="form-label required">Favicon</label>
                                <input class="form-control" type="file" id="hunFavicon" name="hunFavicon">
                            </div>
                            <div class="d-flex flex-row justify-content-between align-items-center mb-3">
                                @if (!empty($faviconHun))
                                <p>
                                    Feltöltött állomány: <a target="_blank" href="{{ Storage::url($faviconHun->value) }}">{{explode('/',$faviconHun->value)[3]}}</a>
                                </p>
                                @else
                                <p>
                                    Feltöltött állomány: <i>Nincs feltöltött állomány</i>
                                </p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @csrf
        </form>
        <form action="{{route('beallitasok.store')}}" method="post">
            <input type="hidden" name="settingCategory" value="contact">
            <div class="card-style-3 mb-30">
                <div class="title mb-20 d-flex justify-content-between align-items-center">
                    <h6>
                        Elérhetőségek
                    </h6>
                    <button type="submit" class="btn btn-outline-primary">
                        Mentés
                    </button>
                </div>
                <div class="card-content">
                    <div class="row">
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="hunAddress" class="form-label required">Cím</label>
                                <input class="form-control" type="text" id="hunAddress" name="hunAddress" required value="{{ $locationHun?->value }}">
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="engAddress" class="form-label required">Registered Office Address</label>
                                <input class="form-control" type="text" id="engAddress" name="engAddress" required value="{{ $locationEng?->value }}">
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="hunPhone" class="form-label required">Telefon</label>
                                <input class="form-control" type="phone" id="hunPhone" name="hunPhone" required value="{{ $phoneHun?->value }}">
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="engPhone" class="form-label required">Phone</label>
                                <input class="form-control" type="phone" id="engPhone" name="engPhone" required value="{{ $phoneEng?->value }}">
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="hunEmail" class="form-label required">Email cím</label>
                                <input class="form-control" type="email" id="hunEmail" name="hunEmail" required value="{{ $emailHun?->value }}">
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="engEmail" class="form-label">Email address (ha eltér)</label>
                                <input class="form-control" type="email" id="engEmail" name="engEmail" value="{{ $emailEng?->value }}">
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="hunOpeningHours" class="form-label">Nyitvatartási idő (ha van)</label>
                                <textarea class="form-control ckeditor" id="hunOpeningHours" name="hunOpeningHours">{{ $openingHoursHun?->value }}</textarea>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="engOpeningHours" class="form-label">Opening hours (ha van)</label>
                                <textarea class="form-control ckeditor" id="engOpeningHours" name="engOpeningHours">{{ $openingHoursEng?->value }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @csrf
        </form>
        <form action="{{route('beallitasok.store')}}" method="post" enctype="multipart/form-data">
            <input type="hidden" name="settingCategory" value="other">
            <div class="card-style-3 mb-30">
                <div class="title mb-20 d-flex justify-content-between align-items-center">
                    <h6>
                        Egyéb adatok
                    </h6>
                    <button type="submit" class="btn btn-outline-primary">
                        Mentés
                    </button>
                </div>
                <div class="card-content">
                    <div class="row">
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="hunGDPR" class="form-label required">Magyar GDPR</label>
                                <input class="form-control" type="file" id="hunGDPR" name="hunGDPR">
                            </div>
                            <div class="d-flex flex-row justify-content-between align-items-center mb-3">
                                <p>
                                    Feltöltött állomány: <a target="_blank" href="{{ Storage::url($gdprHun->value) }}">{{explode('/',$gdprHun->value)[3]}}</a>
                                </p>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="engGDPR" class="form-label required">Angol GDPR</label>
                                <input class="form-control" type="file" id="engGDPR" name="engGDPR">
                            </div>
                            <div class="d-flex flex-row justify-content-between align-items-center mb-3">
                            <p>
                                    Feltöltött állomány: <a target="_blank" href="{{ Storage::url($gdprEng->value) }}">{{explode('/',$gdprEng->value)[3]}}</a>
                                </p>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="hunCookie" class="form-label required">Magyar sütikezelési nyilatkozat</label>
                                <input class="form-control" type="file" id="hunCookie" name="hunCookie">
                            </div>
                            <div class="d-flex flex-row justify-content-between align-items-center mb-3">
                                <p>
                                    Feltöltött állomány: <a target="_blank" href="{{ Storage::url($cookieHun->value) }}">{{explode('/',$cookieHun->value)[3]}}</a>
                                </p>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="engCookie" class="form-label required">Angol sütikezelési nyilatkozat</label>
                                <input class="form-control" type="file" id="engCookie" name="engCookie">
                            </div>
                            <div class="d-flex flex-row justify-content-between align-items-center mb-3">
                            <p>
                                    Feltöltött állomány: <a target="_blank" href="{{ Storage::url($cookieEng->value) }}">{{explode('/',$cookieEng->value)[3]}}</a>
                                </p>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="hunFooterLegal" class="form-label required">Jogi nyilatkozat (láblécben, magyar)</label>
                                <textarea class="form-control ckeditor" id="hunFooterLegal" name="hunFooterLegal">{{ $footerLegalHun->value }}</textarea>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="engFooterLegal" class="form-label required">Jogi nyilatkozat (láblécben, angol)</label>
                                <textarea class="form-control ckeditor" id="engFooterLegal" name="engFooterLegal">{{ $footerLegalEng->value }}</textarea>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="hunGoogleAnalytics" class="form-label">Google Analitika kód (magyar)</label>
                                <input class="form-control" type="text" id="hunGoogleAnalytics" name="hunGoogleAnalytics" required value="{{ $googleAnalyticsHun?->value }}">
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="engGoogleAnalytics" class="form-label">Google Analitika kód (angol, ha eltér)</label>
                                <input class="form-control" type="text" id="engGoogleAnalytics" name="engGoogleAnalytics" value="{{ $googleAnalyticsEng?->value }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @csrf
        </form>
    </div>
@endsection
