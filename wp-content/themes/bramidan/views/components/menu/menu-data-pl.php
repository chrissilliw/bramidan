<?php

/**
 * Polish menu content, for the language preview only (Design panel → Language → Polish; see bd_preview_lang()).
 * Same structure as menu-data.php. Used to compare how longer languages fit the mega menu and the mobile menu.
 *
 * Wording marked "// bramidan.pl" is taken from the live Polish site's menu and pages. Everything else is our own
 * translation of the concept text (the live site has no equivalent), to be checked by Bramidan Polska.
 */

return [
    'products' => [
        'label' => 'Produkty', // bramidan.pl: "Produkty i usługi" is the live "Products & services"
        'mobile_more' => 'Zobacz wszystkie produkty',
        'columns' => [
            ['heading' => 'Belownice', 'links' => [
                ['Belownice pionowe', 'Seria B i X, od małych do dużych'], // bramidan.pl (title)
                ['Belownice poziome', 'Belowanie ciągłe dużych ilości'], // bramidan.pl (title)
                ['Belownice kartonu', 'Najczęstsza frakcja, posortowana dla Ciebie'], // bramidan.pl (title)
                ['Używana belownica', 'Odnowione maszyny'], // bramidan.pl (title)
                ['Materiały eksploatacyjne', 'Drut i taśma do belowania'], // title: bramidan.pl; description: our translation
            ]],
            ['heading' => 'Prasokontenery', 'links' => [ // bramidan.pl
                ['Prasokontenery mobilne', 'Szczelne, do odpadów mokrych i suchych'],
                ['Prasokontenery stacjonarne', 'Odłączany kontener, do odpadów suchych'],
                ['Wszystkie prasokontenery', 'Porównaj typy i rozmiary'],
            ]],
            ['heading' => 'Wyposażenie', 'links' => [
                ['Prasa do beczek DP16', 'Zmniejsza objętość beczek nawet o 90%'],
                ['Granulator EPS', 'Zmniejsza objętość EPS w stosunku 3:1'],
                ['System Wywrotnic CT', 'Łatwiejszy i bezpieczniejszy załadunek'], // bramidan.pl (title)
            ]],
            ['heading' => 'Cyfrowe rozwiązania i szkolenia', 'links' => [
                ['System Monitorowania BRA-IN', 'Status maszyny, alerty i zdalny serwis'], // bramidan.pl (title)
                ['Bramidan Certify', 'Szkolenie operatorów online'], // bramidan.pl
            ]],
        ],
        'card' => [
            'image' => 'products.jpg',
            'alt' => 'Belownica Bramidan B50 XL w magazynie',
            'title' => 'Nie wiesz, którą maszynę wybrać? Zacznij od swoich odpadów',
            'link' => 'Przeglądaj według rodzaju odpadów',
        ],
    ],
    'solutions' => [
        'label' => 'Rozwiązania',
        'mobile_more' => 'Jakie odpady można belować?', // bramidan.pl
        'columns' => [
            ['heading' => 'Według rodzaju odpadów', 'split' => true, 'links' => [
                ['Karton', 'Pudełka i opakowania'], // bramidan.pl (title)
                ['Papier', 'Odpady biurowe i drukowane'], // bramidan.pl (title)
                ['Plastik', 'Miękka folia i twarde tworzywa'], // bramidan.pl (title)
                ['EPS/Pianka', 'Belowanie lub granulowanie polistyrenu'], // bramidan.pl (title)
                ['Metal', 'Puszki aluminiowe i beczki'], // bramidan.pl (title)
                ['Tkaniny', 'Odzież i tekstylia'], // bramidan.pl (title)
            ], 'more' => 'Jakie frakcje odpadów można belować?'], // bramidan.pl
            ['heading' => 'Według branży', 'split' => true, 'links' => [
                ['Sprzedaż detaliczna', 'Sklepy i supermarkety'], // bramidan.pl (title)
                ['Produkcja i dystrybucja', 'Fabryki i magazyny'], // bramidan.pl (title)
                ['Hotele i restauracje', 'Hotelarstwo i gastronomia'], // bramidan.pl (title)
                ['Sektor publiczny', 'Obiekty gminne i instytucjonalne'], // bramidan.pl (title)
                ['Małe i średnie firmy', 'Kompaktowe maszyny, prosta instalacja'], // bramidan.pl (title)
                ['Gospodarowanie odpadami i recykling', 'Operatorzy dużych ilości odpadów'], // bramidan.pl (title)
            ], 'more' => 'Wszystkie branże'],
        ],
        'card' => [
            'image' => 'solutions.jpg',
            'alt' => 'Zbliżenie żółtych drzwi belownicy Bramidan',
            'title' => 'Zobacz, jak firmy takie jak Twoja radzą sobie z odpadami',
            'link' => 'Przeczytaj historie klientów',
        ],
    ],
    'service' => [
        'label' => 'Obsługa i wsparcie', // bramidan.pl
        'mobile_more' => 'Zamów wizytę serwisową',
        'columns' => [
            ['heading' => 'Utrzymaj maszynę w ruchu', 'links' => [
                ['Serwis i konserwacja', 'Realizowane przez autoryzowanych lokalnych partnerów'],
                ['Umowy serwisowe', 'Od corocznej kontroli bezpieczeństwa po pakiet all-inclusive'],
                ['Części zamienne', 'Pilne zamówienia złożone przed 12:00 często wysyłamy następnego dnia'],
            ]],
            ['heading' => 'Cyfrowe rozwiązania i szkolenia', 'links' => [
                ['Zdalne wsparcie BRA-IN', 'Alerty i rozwiązywanie problemów bez wizyty'],
                ['Bramidan Certify', 'Szkolenie operatorów online'], // bramidan.pl
                ['Standardy bezpieczeństwa', 'Co dotyczy Twojej maszyny'], // bramidan.pl (title)
            ]],
            ['heading' => 'Znajdź odpowiedzi', 'links' => [
                ['Najczęstsze pytania', 'Awarie, konserwacja, czas reakcji'], // bramidan.pl (title)
                ['Siedziba główna', 'Skontaktuj się bezpośrednio z Bramidan'],
            ]],
        ],
        'card' => [
            'image' => 'service.jpg',
            'alt' => 'Pracownik magazynu niosący karton',
            'title' => 'Potrzebujesz pomocy teraz? Znajdź najbliższego autoryzowanego partnera',
            'link' => 'Znajdź partnera',
        ],
    ],
    'insights' => [
        'label' => 'Wgląd', // bramidan.pl
        'mobile_more' => 'Zobacz wszystkie artykuły',
        'columns' => [
            ['heading' => 'Poradniki i wiedza', 'links' => [
                ['Nowości i Artykuły', 'Praktyczne poradniki według branży i rodzaju odpadów'], // bramidan.pl (title)
                ['Najczęstsze pytania', 'Częste pytania o belownice i prasokontenery'], // bramidan.pl (title)
                ['Standardy bezpieczeństwa', 'Jak nasze maszyny spełniają przepisy'], // bramidan.pl (title)
                ['Jakie odpady można belować?', 'Przewodnik po frakcjach odpadów'], // bramidan.pl (title)
            ]],
            ['heading' => 'Dowody i odpowiedzialność', 'links' => [
                ['Referencje', 'Historie firm, które korzystają z Bramidan'], // bramidan.pl (title)
                ['Odpowiedzialne gospodarowanie odpadami', 'Nasze podejście do zrównoważonego rozwoju'], // bramidan.pl (title)
                ['Certyfikaty', 'ISO 9001 i ISO 14001'],
            ]],
        ],
        'card' => [
            'image' => 'insights.jpg',
            'alt' => 'Pracownik magazynu sprawdzający tablet',
            'title' => 'Gospodarka odpadami w branży gastronomicznej', // bramidan.pl
            'link' => 'Przeczytaj artykuł',
        ],
    ],
    'about' => [
        'label' => 'O nas', // bramidan.pl
        'columns' => [
            ['heading' => 'Firma', 'links' => [
                ['Grupa Bramidan', 'Kim jesteśmy i nasza historia od 1975 roku'], // bramidan.pl (title)
                ['Wyprodukowano w Danii', 'Duńska siedziba i produkcja'],
                ['Jakość i certyfikaty', 'ISO 9001 i ISO 14001'],
            ]],
            ['heading' => 'Znajdź nas i pracuj z nami', 'links' => [
                ['Siedziba i kontakt', 'Odwiedź nas lub skontaktuj się z nami'],
                ['Znajdź autoryzowanego partnera', 'Sprzedaż i serwis w Twojej okolicy'],
                ['Kariera i praca', 'Otwarte stanowiska w Bramidan'], // bramidan.pl (title)
            ]],
        ],
        'card' => [
            'image' => 'about.jpg',
            'alt' => 'Belownica Bramidan X6030 z belami kartonu',
            'title' => 'Duńskie belownice i prasokontenery od 1975 roku',
            'link' => 'Przeczytaj naszą historię',
        ],
    ],
];
