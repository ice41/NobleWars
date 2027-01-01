<?php

return [
    'spear' => [
        'name' => 'Pikinier',
        'description' => 'Pikinier to najprostsza i najbardziej podstawowa jednostka obronna. Jest skuteczny przeciwko kawalerii, ale całkowicie bezużyteczny przeciwko toporom. Na początku gry są używani do farmienia, ze względu na szybszą prędkość ruchu niż Miecznik i większą zdolność grabieży niż Topór.',
    ],
    'sword' => [
        'name' => 'Miecznik',
        'description' => 'Miecznik to kolejna jednostka obronna. Są skuteczni przeciwko Toporom, ale niezbyt skuteczni przeciwko Lekkiej Kawalerii (jedna Lekka Kawaleria może zabić około pięciu Mieczników).',
    ],
    'axe' => [
        'name' => 'Topornik',
        'description' => 'Topornik to silna jednostka ofensywna. Jak szaleńcy atakują wioski swoich przeciwników. Z łatwością miażdżą armię Pikinierów. Są mniej skuteczni przeciwko Miecznikom.',
    ],
    'archer' => [
        'name' => 'Łucznik',
        'description' => 'Łucznik to jednostka obronna. Jest dobry przeciwko kilku jednostkom, ale nieskuteczny przeciwko łucznikom konnym.',
    ],
    'monk' => [
        'name' => 'Mnich',
        'description' => 'Mnich to jednostka obronna. To najlepsza jednostka do obrony wioski - ale także droga.',
    ],
    'spy' => [
        'name' => 'Zwiadowca',
        'description' => 'Zwiadowca to jednostka rekrutowana w stajniach, niezbędna do szpiegowania innych graczy. W starych światach badanie poziomów zwiadowcy wpływa na ilość informacji, które dostarcza.',
    ],
    'light' => [
        'name' => 'Lekka kawaleria',
        'description' => 'Lekka kawaleria (LK) - jednostka produkowana w Stajniach, bardzo przydatna do farmienia, ponieważ ma największą pojemność łupów i jest bardzo szybka. Lekka kawaleria to armia ofensywna, działa najlepiej przeciwko Miecznikom i Ciężkiej Kawalerii. Działa najlepiej z łucznikami konnymi, tworząc szybki atak i najmocniejszy w konfiguracji. Jej piętą achillesową jest walka z Pikiniersami, którzy łatwo sobie z nimi radzą bez większych strat. Dlatego nie zaleca się budowania offu tylko z lekkiej kawalerii.',
    ],
    'marcher' => [
        'name' => 'Łucznik konny',
        'description' => 'Jednostka ofensywna rekrutowana w stajniach. Droga, ale warta tego, jeśli wróg ma wielu łuczników. Ta jednostka jest bardzo wszechstronna, może z powodzeniem zastąpić armię lekkiej kawalerii i toporów. Przy maksymalnej liczbie tej jednostki w wiosce ofensywnej (ok. 4000) możemy zniszczyć obronę złożoną z 3000 Pikinierów i Mieczników oraz 8000 Łuczników, z murem poziomu 20. Kolejną zaletą takiej armii ofensywnej jest prędkość, łucznik konny jest szybszy niż topornik.',
    ],
    'heavy' => [
        'name' => 'Ciężka kawaleria',
        'description' => 'Ciężka kawaleria to elita twoich wojsk. Dzierży ostry miecz i jest chroniona przez mocną zbroję. To jednostka obronna (czasami używana jako jednostka ofensywna), rekrutowana w Stajni. Jest bardzo droga w produkcji, ale opłaca się, ponieważ porusza się dwa razy szybciej niż Miecznik. To może zrobić dużą różnicę, gdy musisz szybko wysłać wsparcie. Jej wadą jest duże zapotrzebowanie na populację w Farmie. Ciężka Kawaleria jest wolniejsza niż Lekka Kawaleria i zabiera mniej łupów. Słaba w obronie przeciwko kawalerii, ale bardzo skuteczna przeciwko topornikom. Rekrutowanie jej wymaga większości zasobu Żelaza, wadą jest to, że trwa długo.',
    ],
    'ram' => [
        'name' => 'Taran',
        'description' => 'Jednostka oblężnicza produkowana w Warsztacie. Przydatna podczas atakowania wroga z wysokim murem obronnym, ponieważ uszkadza go zanim reszta wojsk się zderzy. Tarany muszą być wysyłane wraz z innymi jednostkami ofensywnymi.',
    ],
    'catapult' => [
        'name' => 'Katapulta',
        'description' => 'Katapulta - jednostka oblężnicza produkowana w Warsztacie. Jest droga, ale niszczy poziomy docelowego budynku wroga (z wyjątkiem Magazynu i Kościoła) podczas ataku. Katapulty są mniej skuteczne w burzeniu Muru przeciwnika niż Tarany. Nie warto ich używać do niszczenia muru, ponieważ katapulta niszczy budynek po walce, a taran w procesie. Katapulty są świetne do niszczenia wioski i spowalniania rozwoju oblężonego gracza. Lepiej atakować mur, ponieważ będziesz musiał najpierw odbudować mur, potem budynki i wojska.',
    ],
    'knight' => [
        'name' => 'Rycerz',
        'description' => 'Rycerz - pojawia się w grze w stylach 3.0. Ponadto w światach od stylu 4.0 został stylizowany jako bohater - zdobywa doświadczenie i podczas walki może znaleźć przedmioty, które zwiększają jego statystyki obrony lub ataku. Te przedmioty są do niego stosowane w specjalnej zakładce Piedestału - Zbrojownia. Mianuj nowego wojownika na stanowisko rycerza i nazwij go. Ponadto rycerz przyspiesza armię, która idzie z nim na pole o 10 minut, ale tylko jeśli jest pomoc dla innej wioski. Każdy gracz może mieć tylko jednego rycerza.',
    ],
    'snob' => [
        'name' => 'Szlachcic',
        'description' => 'Szlachcic - (powszechnie znany jako gruby) - jednostka produkowana w Pałacu. Atak zawierający szlachciców to jedyny sposób na zdobycie wiosek. Po zaatakowaniu wioski zmniejsza morale (jego wartość początkowa = 100). Liczba punktów, o które jest zmniejszana, zależy od konfiguracji świata. Normalnie minimalna wartość to 20, a maksymalna to 35 (chyba że konfiguracja świata mówi inaczej). Jeśli osiągnie 0 lub mniej, wioska zostaje zdobyta. Wysłanie więcej szlachciców w jednym ataku nie zmniejsza morale o więcej niż jednego szlachcica. Nie ma znaczenia, kto zmniejsza morale - wioska zostanie przejęta przez gracza, którego atak zmniejszy morale poniżej zera. Jeśli chcesz szybko zdominować innego gracza, dobrą taktyką jest wysyłanie jednego szlachcica za drugim. W większości przypadków wysłanie czterech szlachciców wystarczy do podbicia. Szlachcic również spowalnia armię, która za nim podąża.',
    ],
    'militia' => [
        'name' => 'Milicja',
        'description' => 'Obywatele, którzy uzbrajają się, aby bronić wioski. Zmniejsza produkcję zasobów o 50%.',
    ],
    'popup' => [
        'att' => 'Siła ataku',
        'costs' => 'Koszty',
        'def' => 'Siła obrony',
        'def_archer' => 'Siła obrony przed łucznikami',
        'def_cav' => 'Obrona przed kawalerią',
        'level' => 'Poziom',
        'loot' => 'Nośność',
        'minutes_per_field' => '{minutes} minut na pole',
        'no_requirements' => 'Jednostka dostępna bez wymagań.',
        'pop' => 'Populacja',
        'requirements' => 'Poziomy budynków wymagane do rekrutacji tej jednostki',
        'speed' => 'Prędkość',
    ],
];
