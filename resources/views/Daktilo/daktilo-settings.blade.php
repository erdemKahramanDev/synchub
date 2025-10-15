@extends('layouts/contentNavbarLayout')

@section('title', 'Daktilo')


@section('content')

<form action="{{ route('daktilo-settings-create') }}" method="POST">
    @csrf
    <div class="col-xl-12">
        <div class="card mb-6">
            <h5 class="card-header">Ayar Tablosu</h5>
            <div class="card-body">
                <div class="mb-4 row">
                    <label for="html5-text-input" class="col-md-2 col-form-label">Site Name</label>
                    <div class="col-md-10">
                        <input class="form-control" type="text" name="sitename" placeholder="TE Nova CMS" id="html5-text-input" required/>
                    </div>
                </div>
                <div class="mb-4 row">
                    <label for="html5-text-input" class="col-md-2 col-form-label">Site URL</label>
                    <div class="col-md-10">
                        <input class="form-control" type="text" name="siteurl" placeholder="localhost/" id="html5-text-input" required/>
                    </div>
                </div>
                <div class="mb-4 row">
                    <label for="html5-text-input" class="col-md-2 col-form-label">Google Analytics</label>
                    <div class="col-md-10">
                        <input class="form-control" type="text" name="google_analytics_ga_id" placeholder="G-LY20FWS98L" id="html5-text-input" required/>
                    </div>
                </div>
                <div class="mb-4 row">
                    <label for="month-select" class="col-md-2 col-form-label">Amp Sayfalar Aktif Olsun</label>
                    <div class="col-md-10">
                        <select class="form-control" name="theme-flow-enable_amp">
                            <option value="0">Hayır</option>
                            <option value="1">Evet</option>
                            
                        </select>
                    </div>
                </div>
                <div class="mb-4 row">
                    <label for="month-select" class="col-md-2 col-form-label">Site Adını Sayfa Başlığından sonra, "-"?</label>
                    <div class="col-md-10">
                        <select class="form-control" name="theme-flow-enable_amp">
                            <option value="0">Hayır</option>
                            <option value="1">Evet</option>
                            
                        </select>
                    </div>
                </div>
                <div class="mb-4 row">
                    <label for="html5-text-input" class="col-md-2 col-form-label">Seo Başlığı</label>
                    <div class="col-md-10">
                        <input class="form-control" type="text" name="theme-flow-seo_title" placeholder="Urfa Haberleri" id="html5-text-input" required/>
                    </div>
                </div>
                <div class="mb-4 row">
                    <label for="html5-text-input" class="col-md-2 col-form-label">Seo description</label>
                    <div class="col-md-10">
                        <input class="form-control" type="text" name="theme-flow-seo_description" placeholder="Urfa Haberleri" id="html5-text-input" required/>
                    </div>
                </div>
                <div class="mb-4 row">
                    <label for="html5-text-input" class="col-md-2 col-form-label">Sayfa için özet vurgu içeren cümle</label>
                    <div class="col-md-10">
                        <input class="form-control" type="text" name="theme-flow-seo_h1_title" placeholder="" id="html5-text-input" required/>
                    </div>
                </div>
                <div class="mb-4 row">
                    <label for="html5-text-input" class="col-md-2 col-form-label">Site Alt Bölüm Yazısı</label>
                    <div class="col-md-10">
                        <input class="form-control" type="text" name="theme-flow-footer_text" placeholder="" id="html5-text-input" required/>
                    </div>
                </div>
                <div class="mb-4 row">
                    <label for="month-select" class="col-md-2 col-form-label">Hit Sayacı Gösterilsin</label>
                    <div class="col-md-10">
                        <select class="form-control" name="theme-flow-show_hit">
                            <option value="0">Hayır</option>
                            <option value="1">Evet</option>
                            
                        </select>
                    </div>
                </div>
                <div class="mb-4 row">
                    <label for="month-select" class="col-md-2 col-form-label">Sonsuz (infiniti) İçerikler</label>
                    <div class="col-md-10">
                        <select class="form-control" name="theme-flow-enable_infinite">
                            <option value="0">Hayır</option>
                            <option value="1">Evet</option>
                            
                        </select>
                    </div>
                </div>
                <div class="mb-4 row">
                    <label for="html5-text-input" class="col-md-2 col-form-label">Basın İlan Kodu</label>
                    <div class="col-md-10">
                        <input class="form-control" type="text" name="bik_js" id="html5-text-input" required/>
                    </div>
                </div>

                
                

                <div class="mb-4 row">
                    <div class="col-md-10 offset-md-2">
                        <button type="submit" class="btn btn-primary">Aktarım Aşamasını Bitirebilirsiniz.</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>


@endsection