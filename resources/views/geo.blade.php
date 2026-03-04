@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card mb-4 shadow-sm">
                <div class="card-body">
                    <h2 class="card-title h4">Спортмастер в Ижевске</h2>
                    <p class="card-text">
                        Здесь вы найдёте всё для спорта и активного отдыха: одежду, обувь, инвентарь и туристическое снаряжение. 
                        Большой выбор товаров для профессионалов и любителей.
                    </p>
                    <p class="card-text">
                        <small class="text-muted">Адрес: Ижевск, ул. Пушкинская, 138 (ТРЦ «Сигма»)</small>
                    </p>
                </div>
            </div>
            <div class="map-container">
<div style="position:relative;overflow:hidden;"><a href="https://yandex.ru/maps/org/sportmaster/1067314942/?utm_medium=mapframe&utm_source=maps" style="color:#eee;font-size:12px;position:absolute;top:0px;">Спортмастер</a><a href="https://yandex.ru/maps/44/izhevsk/category/sports_store/184107345/?utm_medium=mapframe&utm_source=maps" style="color:#eee;font-size:12px;position:absolute;top:14px;">Спортивный магазин в Ижевске</a><a href="https://yandex.ru/maps/44/izhevsk/category/tourism_equipment/184107355/?utm_medium=mapframe&utm_source=maps" style="color:#eee;font-size:12px;position:absolute;top:28px;">Товары для отдыха и туризма в Ижевске</a><iframe src="https://yandex.ru/map-widget/v1/?ll=53.239976%2C56.852755&mode=search&oid=1067314942&ol=biz&sll=53.207017%2C56.852755&sspn=0.240326%2C0.074395&text=%D1%81%D0%BF%D0%BE%D1%80%D1%82%D0%BC%D0%B0%D1%81%D1%82%D0%B5%D1%80&z=13" width="900" height="400" frameborder="1" allowfullscreen="true" style="position:relative;"></iframe></div>

            <div class="alert alert-primary mt-4 text-center" role="alert">
                Режим работы: ежедневно с 10:00 до 22:00
            </div>
        </div>
    </div>
</div>
@endsection