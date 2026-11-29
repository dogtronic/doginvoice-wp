<?php
/**
 * Startowa treść Słowniczka KSeF (inc/glossary.php).
 *
 * Motyw zakłada z tej tablicy wpisy typu „Słowniczek KSeF” przy pierwszym
 * wejściu na stronę po wdrożeniu. Każde hasło powstaje raz (po adresie);
 * późniejsze zmiany robi się w panelu WordPressa, a nie tutaj. Nowe hasło
 * dopisane do tej tablicy zostanie założone przy następnym wdrożeniu.
 *
 * Pola hasła:
 *   title     nazwa (H1)
 *   seo       tytuł dla Google (bez nazwy serwisu)
 *   category  kategoria (nazwa)
 *   excerpt   definicja, 1–3 zdania
 *   aka       inne nazwy
 *   legal     podstawa prawna
 *   body      treść: tablice [ 'h2', tekst ], [ 'p', tekst ], [ 'ul', [..] ],
 *             [ 'table', [nagłówki], [[wiersz], ..] ]
 *   note      akapit „W Doginvoice”
 *   faq       pytania: [ pytanie, odpowiedź ]
 *   related   adresy (slug) powiązanych haseł
 *   sources   źródła: [ etykieta, adres ]
 *
 * Stan prawny tekstów: listopad 2026.
 *
 * @package doginvoice
 */

$ksef_src_main    = array( 'Krajowy System e-Faktur – serwis Ministerstwa Finansów', 'https://ksef.podatki.gov.pl/' );
$ksef_src_offline = array( 'Tryby szczególne wystawiania faktur – ksef.podatki.gov.pl', 'https://ksef.podatki.gov.pl/informacje-ogolne-ksef-20/tryby-szczegolne-wystawiania-faktur/' );
$ksef_src_numer   = array( 'Numer KSeF i zbiorczy identyfikator – ksef.podatki.gov.pl', 'https://ksef.podatki.gov.pl/informacje-ogolne-ksef-20/numer-ksef-i-zbiorczy-identyfikator/' );

return array(

	// ===== Podstawy =====
	'ksef'                       => array(
		'title'    => 'KSeF (Krajowy System e-Faktur)',
		'seo'      => 'KSeF – co to jest Krajowy System e-Faktur i kogo dotyczy',
		'category' => 'Podstawy KSeF',
		'excerpt'  => 'KSeF to państwowy system Ministerstwa Finansów, przez który firmy wystawiają, przesyłają i odbierają faktury w jednym formacie XML. Faktura trafia do systemu, dostaje numer KSeF i od tej chwili jest dostępna dla nabywcy.',
		'aka'      => 'Krajowy System e-Faktur, e-faktury, system e-faktur',
		'legal'    => 'art. 106ga i następne ustawy o VAT',
		'body'     => array(
			array( 'h2', 'W praktyce' ),
			array( 'p', 'Zamiast wysyłać klientowi PDF mailem, wystawiasz fakturę w programie, a ten przesyła ją do KSeF. System sprawdza, czy plik ma poprawną strukturę, nadaje mu numer i udostępnia nabywcy. Faktury kosztowe nie przychodzą już na skrzynkę: czekają w KSeF, skąd trzeba je pobrać.' ),
			array( 'h2', 'Kogo obowiązuje i od kiedy' ),
			array(
				'table',
				array( 'Od kiedy', 'Kogo dotyczy' ),
				array(
					array( '1 lutego 2026 r.', 'Wystawianie: firmy ze sprzedażą powyżej 200 mln zł brutto w 2024 r. Odbieranie faktur w KSeF: wszyscy podatnicy.' ),
					array( '1 kwietnia 2026 r.', 'Wystawianie: pozostałe firmy.' ),
					array( '1 stycznia 2027 r.', 'Najmniejsze firmy, które wystawiają faktury na łącznie nie więcej niż 10 000 zł brutto miesięcznie. Od tej daty obowiązują też kary za wystawianie faktur poza KSeF.' ),
				),
			),
			array( 'h2', 'Co się zmienia w codziennej pracy' ),
			array(
				'ul',
				array(
					'Datą wystawienia faktury jest dzień przesłania jej do KSeF, a datą otrzymania dzień nadania numeru KSeF.',
					'Faktury kosztowe trzeba pobierać z systemu, bo sprzedawca nie musi ich dodatkowo wysyłać.',
					'Faktur nie trzeba samodzielnie archiwizować: KSeF przechowuje je przez 10 lat.',
					'Od 1 stycznia 2027 r. w przelewie za fakturę między firmami podaje się numer KSeF.',
				),
			),
		),
		'note'     => 'Doginvoice pobiera faktury kosztowe i przychodowe z KSeF automatycznie i zamienia XML w czytelny PDF. Nie logujesz się do portalu KSeF, żeby sprawdzić, co przyszło.',
		'faq'      => array(
			array( 'Czy KSeF jest płatny?', 'Nie. Korzystanie z KSeF i z bezpłatnych narzędzi Ministerstwa Finansów (Aplikacja Podatnika KSeF, aplikacja mobilna, e-mikrofirma) nic nie kosztuje. Płatne mogą być komercyjne programy, które łączą się z KSeF.' ),
			array( 'Czy mała firma musi korzystać z KSeF?', 'Tak. Odbieranie faktur w KSeF dotyczy wszystkich od 1 lutego 2026 r. Wystawianie jest obowiązkowe od 1 kwietnia 2026 r., a dla firm wystawiających faktury na nie więcej niż 10 000 zł miesięcznie od 1 stycznia 2027 r.' ),
			array( 'Czy faktury dla osób prywatnych też trafiają do KSeF?', 'Nie muszą. Faktury dla konsumentów można wystawiać w KSeF dobrowolnie.' ),
		),
		'related'  => array( 'faktura-ustrukturyzowana', 'numer-ksef', 'fa3', 'token-ksef', 'tryb-offline24', 'aplikacja-podatnika-ksef' ),
		'sources'  => array( $ksef_src_main ),
	),

	'faktura-ustrukturyzowana'   => array(
		'title'    => 'Faktura ustrukturyzowana',
		'seo'      => 'Faktura ustrukturyzowana – co to jest i czym różni się od PDF',
		'category' => 'Podstawy KSeF',
		'excerpt'  => 'Faktura ustrukturyzowana to faktura wystawiona w KSeF w formacie XML zgodnym ze wzorem Ministerstwa Finansów, której system nadał numer KSeF. PDF wysłany mailem nie jest fakturą ustrukturyzowaną.',
		'aka'      => 'e-faktura, faktura KSeF, faktura XML',
		'legal'    => 'art. 2 pkt 32a i art. 106ga ustawy o VAT',
		'body'     => array(
			array( 'h2', 'W praktyce' ),
			array( 'p', 'Faktura ustrukturyzowana to plik z danymi, a nie obrazek dokumentu. Każda informacja (NIP, kwota, stawka VAT, termin płatności) ma w nim swoje stałe miejsce, dzięki czemu programy księgowe odczytują ją bez przepisywania i bez OCR.' ),
			array( 'h2', 'Czym różni się od zwykłej faktury elektronicznej' ),
			array(
				'table',
				array( '', 'Faktura ustrukturyzowana', 'Faktura PDF' ),
				array(
					array( 'Format', 'XML według wzoru FA(3)', 'dowolny, zwykle PDF' ),
					array( 'Gdzie powstaje', 'w KSeF, po nadaniu numeru', 'w programie sprzedawcy' ),
					array( 'Doręczenie', 'nabywca odbiera ją w KSeF', 'mail, poczta, platforma' ),
					array( 'Odczyt przez program', 'automatyczny', 'ręczny albo OCR' ),
				),
			),
			array( 'h2', 'Kiedy PDF nadal jest potrzebny' ),
			array( 'p', 'Konsument, firma zagraniczna albo podmiot bez NIP nie odbiorą faktury w KSeF. Dostają ją w uzgodniony sposób, zwykle jako wydruk lub PDF z kodem QR, który pozwala sprawdzić fakturę w systemie.' ),
		),
		'note'     => 'W Doginvoice każda faktura pobrana z KSeF ma od razu czytelny podgląd PDF, więc nie musisz otwierać pliku XML.',
		'faq'      => array(
			array( 'Czy mogę dalej wysyłać klientowi PDF?', 'Możesz, ale dla polskiej firmy będzie to tylko kopia poglądowa. Fakturą jest dokument w KSeF.' ),
			array( 'Czy fakturę ustrukturyzowaną trzeba podpisywać?', 'Nie. Uwierzytelniasz się w KSeF (na przykład tokenem albo certyfikatem), a sama faktura nie wymaga podpisu.' ),
		),
		'related'  => array( 'ksef', 'fa3', 'xml-faktury', 'wizualizacja-faktury', 'numer-ksef', 'kod-qr-na-fakturze' ),
		'sources'  => array( $ksef_src_main ),
	),

	'fa3'                        => array(
		'title'    => 'FA(3)',
		'seo'      => 'FA(3) – struktura logiczna faktury w KSeF',
		'category' => 'Podstawy KSeF',
		'excerpt'  => 'FA(3) to obowiązujący od 1 lutego 2026 r. wzór faktury ustrukturyzowanej, czyli opis tego, jakie pola może i musi zawierać plik XML wysyłany do KSeF. Zastąpił wcześniejszą wersję FA(2).',
		'aka'      => 'struktura logiczna FA(3), schemat FA(3), schema e-faktury',
		'legal'    => 'wzór udostępniany przez Ministra Finansów na podstawie art. 106gb ustawy o VAT',
		'body'     => array(
			array( 'h2', 'W praktyce' ),
			array( 'p', 'FA(3) nie jest programem ani formularzem, tylko specyfikacją. Korzysta z niej Twój program do faktur: układa dane w wymaganej kolejności i formacie. Jeśli plik nie pasuje do wzoru, KSeF go odrzuca i faktura nie zostaje wystawiona.' ),
			array( 'h2', 'Z czego składa się plik FA(3)' ),
			array(
				'ul',
				array(
					'Nagłówek: wersja wzoru i data wytworzenia pliku.',
					'Podmiot1, Podmiot2, Podmiot3: sprzedawca, nabywca i ewentualne dodatkowe podmioty.',
					'Fa: dane faktury, czyli numer, daty, pozycje, kwoty według stawek VAT, adnotacje i płatność.',
					'Stopka i załącznik: informacje dodatkowe oraz dane uzupełniające przy złożonych fakturach.',
				),
			),
			array( 'h2', 'Co zmieniło się względem FA(2)' ),
			array( 'p', 'FA(3) dodała między innymi możliwość dołączania załączników z danymi oraz obowiązkowe oznaczenia w danych nabywcy, czy faktura dotyczy jednostki samorządu terytorialnego lub grupy VAT. Faktury w starszym wzorze nie są już przyjmowane.' ),
		),
		'note'     => '',
		'faq'      => array(
			array( 'Czy muszę znać strukturę FA(3)?', 'Nie, jeśli wystawiasz faktury w programie. Znajomość wzoru przydaje się informatykom i księgowym, którzy integrują własne systemy z KSeF.' ),
			array( 'Skąd pobrać wzór FA(3)?', 'Ministerstwo Finansów publikuje go w serwisie ksef.podatki.gov.pl razem z broszurą objaśniającą poszczególne pola.' ),
		),
		'related'  => array( 'faktura-ustrukturyzowana', 'xml-faktury', 'podmiot-1-2-3', 'zalacznik-do-faktury', 'wizualizacja-faktury' ),
		'sources'  => array( $ksef_src_main ),
	),

	'aplikacja-podatnika-ksef'   => array(
		'title'    => 'Aplikacja Podatnika KSeF',
		'seo'      => 'Aplikacja Podatnika KSeF – do czego służy darmowe narzędzie MF',
		'category' => 'Podstawy KSeF',
		'excerpt'  => 'Aplikacja Podatnika KSeF to bezpłatne narzędzie Ministerstwa Finansów w przeglądarce. Pozwala wystawiać i przeglądać faktury w KSeF, nadawać uprawnienia oraz generować tokeny i certyfikaty.',
		'aka'      => 'Aplikacja Podatnika, portal KSeF, AP KSeF',
		'legal'    => '',
		'body'     => array(
			array( 'h2', 'W praktyce' ),
			array( 'p', 'To miejsce, do którego logujesz się profilem zaufanym, podpisem kwalifikowanym albo pieczęcią firmową. Wystarcza do okazjonalnego wystawienia faktury i do ustawień konta, ale przy większej liczbie dokumentów szybko robi się niewygodna: każdą fakturę wypełnia się ręcznie, a faktury kosztowe trzeba samemu wyszukiwać i pobierać.' ),
			array( 'h2', 'Co zrobisz w Aplikacji Podatnika' ),
			array(
				'ul',
				array(
					'wystawisz fakturę i pobierzesz UPO,',
					'przejrzysz faktury sprzedażowe i kosztowe,',
					'nadasz i odbierzesz uprawnienia pracownikom lub biuru rachunkowemu,',
					'wygenerujesz token albo wystąpisz o certyfikat KSeF, żeby połączyć zewnętrzny program.',
				),
			),
			array( 'h2', 'Inne bezpłatne narzędzia MF' ),
			array( 'p', 'Oprócz Aplikacji Podatnika ministerstwo udostępnia aplikację mobilną KSeF oraz e-mikrofirmę w e-Urzędzie Skarbowym, która łączy wystawianie faktur z prostą ewidencją.' ),
		),
		'note'     => 'Jeśli nie chcesz codziennie logować się do Aplikacji Podatnika, wygeneruj w niej token i podłącz Doginvoice. Faktury będą pobierać się same.',
		'faq'      => array(
			array( 'Czy Aplikacja Podatnika wystarczy małej firmie?', 'Przy kilku fakturach miesięcznie tak. Nie przypomni jednak o terminach płatności, nie sprawdzi wpłat w banku i nie przekaże dokumentów księgowej.' ),
			array( 'Czy w Aplikacji Podatnika wygeneruję token?', 'Tak. Token tworzy się w ustawieniach, wybierając uprawnienia, jakie ma mieć podłączony program.' ),
		),
		'related'  => array( 'ksef', 'token-ksef', 'certyfikat-ksef', 'uprawnienia-w-ksef', 'upo' ),
		'sources'  => array( $ksef_src_main ),
	),

	// ===== Dane na fakturze =====
	'numer-ksef'                 => array(
		'title'    => 'Numer KSeF',
		'seo'      => 'Numer KSeF faktury – jak wygląda i do czego służy',
		'category' => 'Dane na fakturze',
		'excerpt'  => 'Numer KSeF to unikalny, 35-znakowy identyfikator nadawany fakturze przez system w chwili jej przyjęcia. Nie zastępuje numeru faktury nadanego przez sprzedawcę i nie jest polem samej faktury.',
		'aka'      => 'numer identyfikujący fakturę w KSeF, KSeF ID, identyfikator KSeF',
		'legal'    => 'art. 106gb ust. 1 ustawy o VAT',
		'body'     => array(
			array( 'h2', 'W praktyce' ),
			array( 'p', 'Dopóki faktura nie ma numeru KSeF, nie została wystawiona. Numer dostajesz w odpowiedzi systemu i w UPO. Przydaje się przy płatnościach, korektach i w ewidencji JPK_V7, gdzie wykazuje się go przy fakturze.' ),
			array( 'h2', 'Jak zbudowany jest numer KSeF' ),
			array(
				'table',
				array( 'Część', 'Znaczenie' ),
				array(
					array( '10 cyfr', 'NIP sprzedawcy' ),
					array( '8 cyfr', 'data przyjęcia faktury w formacie RRRRMMDD' ),
					array( '12 znaków', 'część techniczna nadana przez system' ),
					array( '2 znaki', 'suma kontrolna' ),
				),
			),
			array( 'p', 'Części oddzielone są myślnikami, na przykład 9462765575-20261128-0A1B2C3D4E5F-7A.' ),
			array( 'h2', 'Numer KSeF a numer faktury' ),
			array( 'p', 'Numer faktury (na przykład FV/11/2026) nadajesz sam według własnej numeracji. Numer KSeF nadaje system i nie masz na niego wpływu. Na jednej fakturze występują więc dwa różne numery i żaden nie zastępuje drugiego.' ),
		),
		'note'     => 'Doginvoice zapisuje numer KSeF przy każdej pobranej fakturze i dodaje go do przelewów w koszyku przelewów.',
		'faq'      => array(
			array( 'Gdzie znajdę numer KSeF faktury?', 'W UPO, w programie, którym wysyłasz lub pobierasz faktury, oraz na wizualizacji faktury obok kodu QR.' ),
			array( 'Czy muszę podawać numer KSeF w przelewie?', 'Od 1 stycznia 2027 r. tak, przy płatnościach za faktury z KSeF między podatnikami VAT. Przy zapłacie za kilka faktur jednym przelewem używa się identyfikatora zbiorczego.' ),
			array( 'Czy korekta dostaje nowy numer KSeF?', 'Tak. Faktura korygująca jest osobną fakturą i ma własny numer KSeF, a w treści wskazuje numer KSeF faktury korygowanej.' ),
		),
		'related'  => array( 'upo', 'identyfikator-zbiorczy-ksef', 'numer-ksef-w-przelewie', 'faktura-korygujaca-w-ksef', 'kod-qr-na-fakturze', 'jpk-v7-a-ksef' ),
		'sources'  => array( $ksef_src_numer ),
	),

	'upo'                        => array(
		'title'    => 'UPO (Urzędowe Poświadczenie Odbioru)',
		'seo'      => 'UPO w KSeF – co to jest i jak je pobrać',
		'category' => 'Dane na fakturze',
		'excerpt'  => 'UPO to elektroniczne potwierdzenie, że KSeF przyjął fakturę. Zawiera między innymi numer KSeF oraz datę i godzinę przesłania i przyjęcia dokumentu.',
		'aka'      => 'Urzędowe Poświadczenie Odbioru, potwierdzenie z KSeF',
		'legal'    => '',
		'body'     => array(
			array( 'h2', 'W praktyce' ),
			array( 'p', 'UPO jest dowodem, że faktura została wystawiona i kiedy to nastąpiło. Sięgasz po nie, gdy kontrahent twierdzi, że faktury nie ma, albo gdy trzeba wykazać datę wystawienia. Na co dzień program pobiera UPO sam i przechowuje je przy fakturze.' ),
			array( 'h2', 'Co zawiera UPO' ),
			array(
				'ul',
				array(
					'numer KSeF faktury,',
					'numer faktury nadany przez sprzedawcę,',
					'NIP sprzedawcy,',
					'datę przesłania i datę przyjęcia faktury przez system,',
					'skrót (hash) pliku, który pozwala sprawdzić, że faktura nie została zmieniona.',
				),
			),
			array( 'h2', 'UPO dla faktury i dla sesji' ),
			array( 'p', 'Potwierdzenie można pobrać dla pojedynczej faktury albo dla całej sesji, czyli paczki faktur wysłanych w jednym połączeniu. UPO dostaje wystawca. Nabywca nie potrzebuje go, żeby odebrać fakturę.' ),
		),
		'note'     => '',
		'faq'      => array(
			array( 'Czy brak UPO oznacza, że faktura nie została wystawiona?', 'Nie zawsze. O wystawieniu decyduje nadanie numeru KSeF. UPO to dokument potwierdzający ten fakt, który można pobrać także później.' ),
			array( 'Czy muszę przechowywać UPO?', 'Przepisy tego nie wymagają, ale warto je mieć przy fakturze na wypadek sporu z kontrahentem lub kontroli.' ),
		),
		'related'  => array( 'numer-ksef', 'data-wystawienia-faktury-w-ksef', 'ksef', 'aplikacja-podatnika-ksef' ),
		'sources'  => array( $ksef_src_main ),
	),

	'data-wystawienia-faktury-w-ksef' => array(
		'title'    => 'Data wystawienia faktury w KSeF',
		'seo'      => 'Data wystawienia faktury w KSeF – który dzień się liczy',
		'category' => 'Dane na fakturze',
		'excerpt'  => 'Fakturę ustrukturyzowaną uznaje się za wystawioną w dniu przesłania jej do KSeF, o ile system ją przyjął. Jeśli data wpisana w polu faktury jest wcześniejsza niż dzień wysyłki, liczy się dzień wysyłki.',
		'aka'      => 'data wystawienia e-faktury, pole P_1',
		'legal'    => 'art. 106na ust. 1 ustawy o VAT',
		'body'     => array(
			array( 'h2', 'W praktyce' ),
			array( 'p', 'Przygotowanie faktury w programie to jeszcze nie jej wystawienie. Jeśli zapiszesz fakturę 30 listopada, a wyślesz ją do KSeF 2 grudnia, datą wystawienia będzie 2 grudnia. Ma to znaczenie dla terminu wystawienia (zasadniczo do 15. dnia miesiąca po sprzedaży) i dla kursu walut.' ),
			array( 'h2', 'Wyjątek: faktury offline' ),
			array( 'p', 'Przy fakturach wystawianych w trybie offline24 oraz podczas niedostępności lub awarii systemu datą wystawienia jest data wskazana na fakturze przez sprzedawcę, a nie dzień późniejszego dosłania pliku do KSeF.' ),
			array( 'h2', 'Na co uważać' ),
			array(
				'ul',
				array(
					'Wysyłaj faktury tego samego dnia, w którym je tworzysz, żeby obie daty się zgadzały.',
					'Faktura odrzucona przez KSeF nie jest wystawiona. Po poprawieniu wysyłasz ją ponownie i liczy się nowa data.',
					'Termin płatności liczony „od daty wystawienia” biegnie od dnia przyjęcia faktury przez system.',
				),
			),
		),
		'note'     => '',
		'faq'      => array(
			array( 'Czy mogę wystawić fakturę z datą wsteczną?', 'Nie. O dacie wystawienia decyduje dzień przesłania do KSeF, niezależnie od daty wpisanej w treści faktury.' ),
			array( 'Co jeśli wysłałem fakturę tuż przed północą?', 'Liczy się moment przesłania. Jeśli system przyjął plik, datą wystawienia jest dzień, w którym rozpoczęto wysyłkę, nawet gdy numer KSeF nadano już po północy.' ),
		),
		'related'  => array( 'data-otrzymania-faktury-w-ksef', 'upo', 'tryb-offline24', 'numer-ksef', 'tryb-awaryjny-ksef' ),
		'sources'  => array( $ksef_src_main ),
	),

	'data-otrzymania-faktury-w-ksef' => array(
		'title'    => 'Data otrzymania faktury w KSeF',
		'seo'      => 'Data otrzymania faktury w KSeF – kiedy fakturę uznaje się za doręczoną',
		'category' => 'Dane na fakturze',
		'excerpt'  => 'Fakturę ustrukturyzowaną uznaje się za otrzymaną w dniu, w którym KSeF nadał jej numer. Nie ma znaczenia, kiedy nabywca faktycznie ją pobrał lub otworzył.',
		'aka'      => 'data doręczenia faktury, data wpływu e-faktury',
		'legal'    => 'art. 106na ust. 3 ustawy o VAT',
		'body'     => array(
			array( 'h2', 'W praktyce' ),
			array( 'p', 'Sprzedawca nie musi Cię informować, że wystawił fakturę. Faktura jest doręczona z chwilą nadania numeru KSeF, nawet jeśli dowiesz się o niej tydzień później. Od tej daty liczy się między innymi moment, od którego można odliczyć VAT.' ),
			array( 'h2', 'Dlaczego to ważne' ),
			array(
				'ul',
				array(
					'Termin płatności często biegnie niezależnie od tego, czy zajrzałeś do KSeF.',
					'Faktura, o której nie wiesz, może trafić po terminie do księgowej i do rozliczenia VAT.',
					'Do KSeF może wpłynąć faktura wystawiona omyłkowo lub przez nieuczciwego wystawcę i warto zauważyć ją od razu.',
				),
			),
			array( 'h2', 'Faktury doręczane poza KSeF' ),
			array( 'p', 'Jeśli nabywca nie korzysta z KSeF (konsument, firma zagraniczna), dostaje fakturę w uzgodniony sposób i liczy się faktyczna data jej otrzymania.' ),
		),
		'note'     => 'Doginvoice sprawdza KSeF za Ciebie i pokazuje nowe faktury kosztowe na pulpicie, więc nie dowiadujesz się o nich dopiero z wezwania do zapłaty.',
		'faq'      => array(
			array( 'Czy dostanę powiadomienie o nowej fakturze w KSeF?', 'Sam KSeF nie wysyła maili o nowych fakturach. Powiadomienia zapewniają programy, które regularnie sprawdzają system.' ),
			array( 'Czy mogę odmówić przyjęcia faktury w KSeF?', 'Nie ma takiej funkcji. Jeśli faktura jest błędna lub nie dotyczy Twojej firmy, wyjaśnij to z wystawcą, który powinien wystawić korektę.' ),
		),
		'related'  => array( 'data-wystawienia-faktury-w-ksef', 'numer-ksef', 'ksef', 'faktura-korygujaca-w-ksef' ),
		'sources'  => array( $ksef_src_main ),
	),

	'kod-qr-na-fakturze'         => array(
		'title'    => 'Kod QR na fakturze KSeF',
		'seo'      => 'Kod QR na fakturze KSeF – do czego służy i kiedy jest wymagany',
		'category' => 'Dane na fakturze',
		'excerpt'  => 'Kod QR umieszcza się na fakturze przekazywanej poza KSeF, na przykład na wydruku lub w PDF. Po zeskanowaniu pozwala sprawdzić w systemie, czy faktura istnieje i czy jej dane się zgadzają.',
		'aka'      => 'kod weryfikujący, KOD I, KOD II',
		'legal'    => 'art. 106gb ustawy o VAT',
		'body'     => array(
			array( 'h2', 'W praktyce' ),
			array( 'p', 'Kod jest potrzebny wtedy, gdy faktura opuszcza system: dostaje ją konsument, kontrahent z zagranicy albo wysyłasz kopię mailem. Odbiorca skanuje kod telefonem i widzi, czy taka faktura rzeczywiście jest w KSeF.' ),
			array( 'h2', 'Dwa rodzaje kodów' ),
			array(
				'table',
				array( 'Kod', 'Co potwierdza', 'Kiedy występuje' ),
				array(
					array( 'KOD I', 'istnienie i zgodność faktury w KSeF', 'na każdej fakturze udostępnianej poza systemem; pod kodem widnieje numer KSeF albo napis OFFLINE' ),
					array( 'KOD II', 'tożsamość wystawcy na podstawie certyfikatu KSeF', 'dodatkowo na fakturach wystawionych offline, z napisem CERTYFIKAT' ),
				),
			),
			array( 'h2', 'Kiedy kod nie jest potrzebny' ),
			array( 'p', 'Gdy polska firma odbiera fakturę bezpośrednio w KSeF, kod QR nie jest wymagany. Programy i tak dodają go do wizualizacji, bo ułatwia sprawdzenie dokumentu.' ),
		),
		'note'     => '',
		'faq'      => array(
			array( 'Czy faktura bez kodu QR jest nieważna?', 'Faktura w KSeF jest ważna niezależnie od wizualizacji. Kod jest obowiązkowy na dokumencie przekazywanym poza systemem.' ),
			array( 'Kto generuje kod QR?', 'Program, którym wystawiasz fakturę. Do KOD II potrzebny jest certyfikat KSeF typu offline.' ),
		),
		'related'  => array( 'wizualizacja-faktury', 'tryb-offline24', 'certyfikat-ksef', 'numer-ksef', 'faktura-konsumencka-w-ksef' ),
		'sources'  => array(
			array( 'Tryb offline i kody QR – ksef.podatki.gov.pl', 'https://ksef.podatki.gov.pl/ksef-news/tryb-offline-i-kody-qr/' ),
		),
	),

	'podmiot-1-2-3'              => array(
		'title'    => 'Podmiot1, Podmiot2 i Podmiot3',
		'seo'      => 'Podmiot1, Podmiot2, Podmiot3 w KSeF – kto jest kim na fakturze',
		'category' => 'Dane na fakturze',
		'excerpt'  => 'W pliku faktury KSeF Podmiot1 to sprzedawca, Podmiot2 to nabywca, a Podmiot3 to dodatkowy uczestnik transakcji, na przykład odbiorca towaru, płatnik albo jednostka podległa samorządu.',
		'aka'      => 'sprzedawca, nabywca, podmiot trzeci, odbiorca',
		'legal'    => '',
		'body'     => array(
			array( 'h2', 'W praktyce' ),
			array( 'p', 'To nazwy sekcji w strukturze FA(3). Od tego, w której sekcji znajdzie się NIP Twojej firmy, zależy, czy zobaczysz fakturę w KSeF i w jakiej roli. Faktura, na której jesteś Podmiotem3, też jest dla Ciebie widoczna.' ),
			array( 'h2', 'Kto trafia do której sekcji' ),
			array(
				'table',
				array( 'Sekcja', 'Kto', 'Przykład' ),
				array(
					array( 'Podmiot1', 'sprzedawca (wystawca)', 'Twoja firma na fakturze sprzedażowej' ),
					array( 'Podmiot2', 'nabywca', 'klient albo Twoja firma na fakturze kosztowej' ),
					array( 'Podmiot3', 'dodatkowy podmiot', 'szkoła jako odbiorca przy nabywcy-gminie, faktor, oddział, pracownik' ),
					array( 'PodmiotUpoważniony', 'podmiot działający w imieniu sprzedawcy', 'komornik, przedstawiciel podatkowy' ),
				),
			),
			array( 'h2', 'Najczęstszy błąd' ),
			array( 'p', 'Wpisanie NIP nabywcy w niewłaściwym polu (na przykład jako identyfikatora zagranicznego) powoduje, że polska firma nie widzi faktury w KSeF. Taki błąd poprawia się fakturą korygującą do zera i nową fakturą z poprawnymi danymi nabywcy.' ),
		),
		'note'     => '',
		'faq'      => array(
			array( 'Czy jako Podmiot3 mogę odliczyć VAT z faktury?', 'Sama obecność w sekcji Podmiot3 nie daje prawa do odliczenia. Decyduje to, kto jest nabywcą towaru lub usługi.' ),
			array( 'Ilu Podmiotów3 może być na fakturze?', 'Struktura pozwala wskazać wielu dodatkowych uczestników, każdego z określoną rolą.' ),
		),
		'related'  => array( 'fa3', 'xml-faktury', 'faktura-korygujaca-w-ksef', 'samofakturowanie-w-ksef', 'faktura-ustrukturyzowana' ),
		'sources'  => array( $ksef_src_main ),
	),

	'xml-faktury'                => array(
		'title'    => 'XML faktury',
		'seo'      => 'Plik XML faktury KSeF – co to jest i jak go otworzyć',
		'category' => 'Dane na fakturze',
		'excerpt'  => 'XML faktury to plik tekstowy, w którym dane faktury zapisane są w znacznikach według wzoru FA(3). Właśnie ten plik jest fakturą w KSeF; PDF to tylko jego czytelny obraz.',
		'aka'      => 'plik XML, e-faktura XML, faktura w formacie XML',
		'legal'    => '',
		'body'     => array(
			array( 'h2', 'W praktyce' ),
			array( 'p', 'Po otwarciu pliku XML w notatniku widać ciąg znaczników w rodzaju <P_1>2026-11-28</P_1>. Dla człowieka to mało czytelne, dla programu księgowego idealne: każda wartość jest opisana i nie trzeba jej zgadywać.' ),
			array( 'h2', 'Jak otworzyć XML z KSeF' ),
			array(
				'ul',
				array(
					'w programie do faktur lub do obiegu dokumentów, który pokaże go jako zwykłą fakturę,',
					'w darmowym narzędziu zamieniającym XML na PDF,',
					'w Aplikacji Podatnika KSeF, która wyświetla podgląd faktury.',
				),
			),
			array( 'h2', 'Czego nie robić z plikiem' ),
			array( 'p', 'Nie poprawiaj XML ręcznie po pobraniu z KSeF. Zmieniony plik przestaje odpowiadać fakturze w systemie i nie da się go potwierdzić skrótem z UPO. Błędy na fakturze poprawia się wyłącznie fakturą korygującą.' ),
		),
		'note'     => 'Doginvoice zamienia każdy XML z KSeF w czytelny PDF. Jeśli chcesz zrobić to jednorazowo, skorzystaj z naszego darmowego generatora PDF z faktury KSeF.',
		'faq'      => array(
			array( 'Czy księgowa potrzebuje XML, czy PDF?', 'Program księgowy korzysta z XML, bo odczytuje z niego dane automatycznie. PDF przydaje się ludziom do przejrzenia faktury.' ),
			array( 'Czy mogę sam napisać plik XML?', 'Technicznie tak, ale musi dokładnie odpowiadać wzorowi FA(3). W praktyce robi to program.' ),
		),
		'related'  => array( 'fa3', 'wizualizacja-faktury', 'faktura-ustrukturyzowana', 'upo', 'podmiot-1-2-3' ),
		'sources'  => array(
			$ksef_src_main,
			array( 'Generator PDF z faktury KSeF – darmowe narzędzie Doginvoice', 'https://ksef.doginvoice.com/generator-faktur-pdf-ksef.php' ),
		),
	),

	'wizualizacja-faktury'       => array(
		'title'    => 'Wizualizacja faktury KSeF',
		'seo'      => 'Wizualizacja faktury KSeF – PDF z pliku XML',
		'category' => 'Dane na fakturze',
		'excerpt'  => 'Wizualizacja to czytelne przedstawienie faktury z KSeF, zwykle w PDF, przygotowane na podstawie pliku XML. Ułatwia przeczytanie faktury, ale sama nie jest fakturą.',
		'aka'      => 'PDF faktury KSeF, podgląd faktury, wydruk e-faktury',
		'legal'    => '',
		'body'     => array(
			array( 'h2', 'W praktyce' ),
			array( 'p', 'Wizualizacji potrzebujesz, gdy chcesz obejrzeć fakturę, przekazać ją komuś bez dostępu do KSeF albo dołączyć do dokumentacji. Dwa programy mogą pokazać tę samą fakturę inaczej, bo układ graficzny nie jest częścią faktury. Dane muszą być te same.' ),
			array( 'h2', 'Co powinna zawierać' ),
			array(
				'ul',
				array(
					'wszystkie dane z pliku XML, bez pomijania pól,',
					'numer KSeF,',
					'kod QR do sprawdzenia faktury, jeśli dokument trafia poza system.',
				),
			),
			array( 'h2', 'Wizualizacja a oryginał' ),
			array( 'p', 'W razie różnicy między PDF a plikiem w KSeF wiążący jest plik w KSeF. Dlatego wizualizację warto generować zawsze z pobranego XML, a nie przepisywać dane ręcznie.' ),
		),
		'note'     => 'W Doginvoice wizualizacja powstaje automatycznie dla każdej pobranej faktury i trafia do archiwum na Twoim Dysku Google.',
		'faq'      => array(
			array( 'Czy mogę zaksięgować fakturę na podstawie PDF?', 'Podstawą jest faktura w KSeF. PDF pomaga ją przeczytać, ale dane do ksiąg powinny pochodzić z XML.' ),
			array( 'Czy wizualizacja musi wyglądać jak wzór ministerstwa?', 'Nie. Ministerstwo udostępnia przykładowy układ, ale wygląd nie jest narzucony.' ),
		),
		'related'  => array( 'xml-faktury', 'kod-qr-na-fakturze', 'faktura-ustrukturyzowana', 'numer-ksef' ),
		'sources'  => array(
			$ksef_src_main,
			array( 'Generator PDF z faktury KSeF – darmowe narzędzie Doginvoice', 'https://ksef.doginvoice.com/generator-faktur-pdf-ksef.php' ),
		),
	),

	// ===== Faktury i korekty =====
	'faktura-korygujaca-w-ksef'  => array(
		'title'    => 'Faktura korygująca w KSeF',
		'seo'      => 'Faktura korygująca w KSeF – jak poprawić błąd na fakturze',
		'category' => 'Faktury i korekty',
		'excerpt'  => 'Faktura korygująca to jedyny sposób poprawienia faktury wystawionej w KSeF. Faktury w systemie nie da się edytować ani usunąć, a noty korygujące nie mają do niej zastosowania.',
		'aka'      => 'korekta faktury, faktura KOR',
		'legal'    => 'art. 106j ustawy o VAT',
		'body'     => array(
			array( 'h2', 'W praktyce' ),
			array( 'p', 'Pomyłka w cenie, ilości, stawce VAT albo w nazwie nabywcy wymaga wystawienia korekty przez sprzedawcę. Korekta jest osobną fakturą: dostaje własny numer KSeF i wskazuje numer KSeF faktury, którą poprawia.' ),
			array( 'h2', 'Typowe sytuacje' ),
			array(
				'table',
				array( 'Błąd', 'Co zrobić' ),
				array(
					array( 'zła cena, ilość lub stawka VAT', 'korekta zmieniająca wartości' ),
					array( 'literówka w nazwie lub adresie', 'korekta danych, bez zmiany kwot' ),
					array( 'błędny NIP nabywcy', 'korekta do zera i nowa faktura z poprawnym NIP' ),
					array( 'faktura wystawiona omyłkowo', 'korekta do zera' ),
					array( 'zwrot towaru, rabat', 'korekta zmniejszająca' ),
				),
			),
			array( 'h2', 'Kiedy korekta zmniejsza podatek' ),
			array( 'p', 'Przy korekcie zmniejszającej wystawionej w KSeF sprzedawca obniża podstawę opodatkowania w okresie jej wystawienia i nie musi zbierać dokumentów potwierdzających uzgodnienie warunków z nabywcą. Nabywca zmniejsza odliczony VAT w okresie otrzymania korekty.' ),
		),
		'note'     => '',
		'faq'      => array(
			array( 'Czy nabywca może sam poprawić fakturę notą korygującą?', 'Nie. Not korygujących nie stosuje się do faktur ustrukturyzowanych. Nabywca zgłasza błąd sprzedawcy, a ten wystawia korektę.' ),
			array( 'Czy mogę usunąć fakturę z KSeF?', 'Nie. Raz przyjęta faktura zostaje w systemie. Skutki błędnej faktury cofa korekta do zera.' ),
		),
		'related'  => array( 'numer-ksef', 'podmiot-1-2-3', 'faktura-zaliczkowa-w-ksef', 'data-otrzymania-faktury-w-ksef', 'ksef' ),
		'sources'  => array( $ksef_src_main ),
	),

	'faktura-zaliczkowa-w-ksef'  => array(
		'title'    => 'Faktura zaliczkowa w KSeF',
		'seo'      => 'Faktura zaliczkowa i końcowa w KSeF – jak je wystawić',
		'category' => 'Faktury i korekty',
		'excerpt'  => 'Faktura zaliczkowa dokumentuje wpłatę otrzymaną przed dostawą towaru lub wykonaniem usługi. W KSeF ma własny rodzaj (ZAL), a po zakończeniu transakcji wystawia się fakturę końcową (ROZ), która rozlicza wcześniejsze zaliczki.',
		'aka'      => 'faktura ZAL, faktura rozliczeniowa, faktura końcowa, ROZ',
		'legal'    => 'art. 106b ust. 1 pkt 4 i art. 106f ustawy o VAT',
		'body'     => array(
			array( 'h2', 'W praktyce' ),
			array( 'p', 'Klient wpłaca 30% wartości zamówienia. Wystawiasz fakturę zaliczkową na otrzymaną kwotę, a po dostawie fakturę końcową na pozostałą część, w której wskazujesz numery KSeF faktur zaliczkowych.' ),
			array( 'h2', 'Rodzaje faktur w strukturze FA(3)' ),
			array(
				'table',
				array( 'Oznaczenie', 'Rodzaj faktury' ),
				array(
					array( 'VAT', 'faktura podstawowa' ),
					array( 'ZAL', 'faktura zaliczkowa' ),
					array( 'ROZ', 'faktura końcowa rozliczająca zaliczki' ),
					array( 'UPR', 'faktura uproszczona' ),
					array( 'KOR, KOR_ZAL, KOR_ROZ', 'korekty odpowiednio faktury podstawowej, zaliczkowej i końcowej' ),
				),
			),
			array( 'h2', 'Kiedy faktura zaliczkowa nie jest potrzebna' ),
			array( 'p', 'Jeśli zaliczka i dostawa przypadają w tym samym miesiącu, można wystawić jedną fakturę obejmującą całą transakcję, podając na niej datę otrzymania zaliczki.' ),
		),
		'note'     => '',
		'faq'      => array(
			array( 'Czy faktura pro forma trafia do KSeF?', 'Nie. Pro forma nie jest fakturą w rozumieniu ustawy o VAT i nie wysyła się jej do KSeF.' ),
			array( 'Czy zaliczka na 100% wymaga faktury końcowej?', 'Nie. Jeśli faktury zaliczkowe objęły całą należność, faktury końcowej się nie wystawia.' ),
		),
		'related'  => array( 'faktura-korygujaca-w-ksef', 'fa3', 'numer-ksef', 'data-wystawienia-faktury-w-ksef' ),
		'sources'  => array( $ksef_src_main ),
	),

	'zalacznik-do-faktury'       => array(
		'title'    => 'Załącznik do faktury w KSeF',
		'seo'      => 'Załącznik do faktury w KSeF – kto może go dodać',
		'category' => 'Faktury i korekty',
		'excerpt'  => 'Załącznik w KSeF to dodatkowa, ustrukturyzowana część faktury z danymi szczegółowymi, na przykład zestawieniem zużycia energii. Nie jest to plik PDF ani skan; korzystanie z załączników trzeba wcześniej zgłosić.',
		'aka'      => 'faktura z załącznikiem, załącznik ustrukturyzowany',
		'legal'    => 'art. 106gb ustawy o VAT',
		'body'     => array(
			array( 'h2', 'W praktyce' ),
			array( 'p', 'Załączniki powstały z myślą o fakturach, które mają bardzo dużo danych rozliczeniowych: za media, usługi telekomunikacyjne czy paliwo. Protokołu odbioru, umowy ani specyfikacji w PDF nie dołączysz do faktury w KSeF. Takie dokumenty przekazuje się kontrahentowi osobno.' ),
			array( 'h2', 'Jak zacząć wysyłać załączniki' ),
			array(
				'ul',
				array(
					'Zgłoś zamiar wystawiania faktur z załącznikiem w e-Urzędzie Skarbowym.',
					'Po potwierdzeniu zgłoszenia program może dodawać do pliku XML sekcję załącznika.',
					'Załącznik zawiera wyłącznie dane dotyczące tej faktury, w formie tabel i opisów.',
				),
			),
		),
		'note'     => 'Dokumenty, których nie da się dołączyć w KSeF, możesz trzymać w Doginvoice obok faktury, w tym samym archiwum.',
		'faq'      => array(
			array( 'Czy mogę dołączyć do faktury w KSeF skan umowy?', 'Nie. Załącznik w KSeF to dane w formacie XML, a nie dowolny plik.' ),
			array( 'Czy nabywca zobaczy załącznik?', 'Tak. Załącznik jest częścią faktury i nabywca pobiera go razem z nią.' ),
		),
		'related'  => array( 'fa3', 'xml-faktury', 'faktura-ustrukturyzowana', 'wizualizacja-faktury' ),
		'sources'  => array( $ksef_src_main ),
	),

	'faktura-konsumencka-w-ksef' => array(
		'title'    => 'Faktura konsumencka (B2C) w KSeF',
		'seo'      => 'Faktura dla osoby prywatnej w KSeF – czy jest obowiązkowa',
		'category' => 'Faktury i korekty',
		'excerpt'  => 'Faktura konsumencka to faktura dla osoby fizycznej, która nie prowadzi działalności. Można ją wystawić w KSeF, ale nie ma takiego obowiązku; konsument i tak dostaje ją poza systemem.',
		'aka'      => 'faktura B2C, faktura dla osoby fizycznej, faktura bez NIP',
		'legal'    => 'art. 106ga ust. 2 i ust. 4 ustawy o VAT',
		'body'     => array(
			array( 'h2', 'W praktyce' ),
			array( 'p', 'Sprzedajesz klientowi indywidualnemu i prosi o fakturę. Masz dwie drogi: wystawić ją poza KSeF jak dotąd albo w KSeF, żeby wszystkie faktury sprzedażowe były w jednym miejscu. W drugim przypadku klient dostaje wydruk lub PDF z kodem QR.' ),
			array( 'h2', 'Jak konsument sprawdza fakturę' ),
			array( 'p', 'Osoba prywatna nie loguje się do KSeF. Po zeskanowaniu kodu QR albo podaniu numeru KSeF i kilku danych z faktury uzyskuje do niej dostęp anonimowy.' ),
			array( 'h2', 'Na co uważać' ),
			array( 'p', 'Jeżeli klient kupuje „na firmę” i podaje NIP, to nie jest faktura konsumencka: trafia do KSeF obowiązkowo. Dotyczy to także rolników ryczałtowych i innych nabywców z NIP.' ),
		),
		'note'     => '',
		'faq'      => array(
			array( 'Czy paragon z NIP zastępuje fakturę w KSeF?', 'Do końca 2026 r. paragon z NIP nabywcy do kwoty 450 zł brutto nadal jest uznawany za fakturę uproszczoną. Później takie faktury wystawia się w KSeF.' ),
			array( 'Czy fakturę B2C wykazuję w JPK?', 'Tak, na dotychczasowych zasadach. Jeśli wystawiono ją poza KSeF, w ewidencji dostaje odpowiednie oznaczenie.' ),
		),
		'related'  => array( 'kod-qr-na-fakturze', 'faktura-ustrukturyzowana', 'jpk-v7-a-ksef', 'ksef' ),
		'sources'  => array( $ksef_src_main ),
	),

	'samofakturowanie-w-ksef'    => array(
		'title'    => 'Samofakturowanie w KSeF',
		'seo'      => 'Samofakturowanie w KSeF – jak nabywca wystawia fakturę za sprzedawcę',
		'category' => 'Faktury i korekty',
		'excerpt'  => 'Samofakturowanie polega na tym, że fakturę w imieniu sprzedawcy wystawia nabywca. W KSeF wymaga to umowy między stronami oraz nadania nabywcy uprawnienia do samofakturowania.',
		'aka'      => 'self-billing, samofaktura',
		'legal'    => 'art. 106d ustawy o VAT',
		'body'     => array(
			array( 'h2', 'W praktyce' ),
			array( 'p', 'Rozwiązanie stosują na przykład sieci handlowe i skupy, które lepiej niż dostawca znają ilości i ceny. Dostawca nie wystawia faktury sam, tylko akceptuje tę przygotowaną przez odbiorcę.' ),
			array( 'h2', 'Co jest potrzebne' ),
			array(
				'ul',
				array(
					'umowa o samofakturowaniu z procedurą akceptowania faktur,',
					'uprawnienie do samofakturowania nadane nabywcy przez sprzedawcę w KSeF,',
					'program nabywcy, który wyśle fakturę z oznaczeniem samofakturowania.',
				),
			),
			array( 'p', 'Sprzedawca widzi takie faktury w KSeF jako swoje faktury sprzedażowe i odpowiada za ich rozliczenie tak, jakby wystawił je sam.' ),
		),
		'note'     => '',
		'faq'      => array(
			array( 'Kto odpowiada za błędy w samofakturze?', 'Podatnikiem pozostaje sprzedawca. Dlatego umowa powinna określać, jak akceptuje on każdą fakturę.' ),
			array( 'Czy korektę też wystawia nabywca?', 'Tak, jeśli obejmuje to umowa i nadane uprawnienie.' ),
		),
		'related'  => array( 'uprawnienia-w-ksef', 'podmiot-1-2-3', 'faktura-korygujaca-w-ksef', 'ksef' ),
		'sources'  => array( $ksef_src_main ),
	),

	// ===== Dostęp i uprawnienia =====
	'token-ksef'                 => array(
		'title'    => 'Token KSeF',
		'seo'      => 'Token KSeF – co to jest, jak go wygenerować i do kiedy działa',
		'category' => 'Dostęp i uprawnienia',
		'excerpt'  => 'Token KSeF to ciąg znaków, którym zewnętrzny program uwierzytelnia się w KSeF w imieniu firmy. Ma przypisane konkretne uprawnienia, na przykład tylko do pobierania faktur. Obowiązujące przepisy pozwalają używać tokenów do 31 grudnia 2026 r., a projekt zmiany rozporządzenia przewiduje, że pozostaną także w 2027 r.',
		'aka'      => 'token autoryzacyjny, klucz KSeF',
		'legal'    => '§ 13 rozporządzenia z 12 grudnia 2025 r. w sprawie korzystania z KSeF (Dz.U. 2025 poz. 1815)',
		'body'     => array(
			array( 'h2', 'W praktyce' ),
			array( 'p', 'Token działa jak hasło dla programu. Generujesz go raz, wklejasz do aplikacji i od tej pory łączy się ona z KSeF bez Twojego logowania profilem zaufanym. Jeśli token wycieknie albo zmienisz program, unieważniasz go jednym kliknięciem.' ),
			array( 'h2', 'Jak wygenerować token' ),
			array(
				'ul',
				array(
					'Zaloguj się do Aplikacji Podatnika KSeF.',
					'W sekcji tokenów wybierz „Generuj token” i nadaj mu nazwę, na przykład nazwę programu.',
					'Zaznacz uprawnienia. Do pobierania faktur wystarczy dostęp do faktur, bez prawa wystawiania.',
					'Skopiuj token od razu, bo system pokazuje go tylko raz.',
				),
			),
			array( 'h2', 'Tokeny w 2027 roku' ),
			array( 'p', 'Według rozporządzenia obowiązującego w listopadzie 2026 r. tokenem można uwierzytelniać się do 31 grudnia 2026 r. W Rządowym Centrum Legislacji opublikowano jednak 27 października 2026 r. projekt zmiany, który utrzymuje tokeny po tej dacie. Projekt nie został jeszcze ogłoszony w Dzienniku Ustaw, więc poniższe zasady mogą się zmienić.' ),
			array(
				'table',
				array( 'Token', 'Jak długo ma działać według projektu' ),
				array(
					array( 'wygenerowany do 31 grudnia 2026 r.', 'najpóźniej do 30 listopada 2027 r., o ile nie zostanie wcześniej unieważniony' ),
					array( 'wygenerowany od 1 stycznia 2027 r.', 'maksymalnie 365 dni od wytworzenia albo od wskazanej daty początkowej' ),
				),
			),
			array( 'p', 'Projekt nie przewiduje automatycznego odnawiania. Po upływie ważności trzeba wygenerować nowy token i wkleić go do programu.' ),
			array( 'h2', 'Token a certyfikat' ),
			array( 'p', 'Drugą metodą uwierzytelniania programu jest certyfikat KSeF. Jest też potrzebny do wystawiania faktur w trybie offline. Jeśli Twój program obsługuje obie metody, certyfikat jest ważny dłużej, bo do dwóch lat.' ),
		),
		'note'     => 'Do podłączenia Doginvoice wystarczy bezpłatny token z uprawnieniem do odczytu faktur. Certyfikat kwalifikowany nie jest potrzebny.',
		'faq'      => array(
			array( 'Czy token KSeF jest bezpłatny?', 'Tak. Generuje się go samodzielnie i bez opłat.' ),
			array( 'Czy tokeny KSeF będą działać w 2027 roku?', 'Obecne przepisy pozwalają na to do 31 grudnia 2026 r. Projekt zmiany rozporządzenia z października 2026 r. utrzymuje tokeny: wcześniejsze mają działać do 30 listopada 2027 r., a nowe przez maksymalnie 365 dni. Do czasu ogłoszenia zmiany warto śledzić komunikaty Ministerstwa Finansów.' ),
			array( 'Czy token daje dostęp do konta bankowego lub e-Urzędu Skarbowego?', 'Nie. Token działa wyłącznie w KSeF i tylko w zakresie uprawnień, które mu nadano.' ),
			array( 'Co zrobić, gdy zgubię token?', 'Unieważnij go w Aplikacji Podatnika i wygeneruj nowy. Starego nie da się wyświetlić ponownie.' ),
		),
		'related'  => array( 'certyfikat-ksef', 'uprawnienia-w-ksef', 'aplikacja-podatnika-ksef', 'zaw-fa', 'ksef' ),
		'sources'  => array(
			$ksef_src_main,
			array( 'Tokeny KSeF w 2027 roku: nowe zasady i maksymalny okres ważności – ifirma.pl', 'https://www.ifirma.pl/blog/tokeny-ksef-w-2027-roku-nowe-zasady-i-maksymalny-okres-waznosci/' ),
		),
	),

	'certyfikat-ksef'            => array(
		'title'    => 'Certyfikat KSeF',
		'seo'      => 'Certyfikat KSeF – do czego służy i jak go uzyskać',
		'category' => 'Dostęp i uprawnienia',
		'excerpt'  => 'Certyfikat KSeF to bezpłatny certyfikat wydawany przez Ministerstwo Finansów, którym firma lub jej program uwierzytelnia się w KSeF. Jest alternatywą dla tokenu, a w trybie offline służy do potwierdzania tożsamości wystawcy.',
		'aka'      => 'certyfikat wystawcy faktur, certyfikat MCU',
		'legal'    => '',
		'body'     => array(
			array( 'h2', 'W praktyce' ),
			array( 'p', 'Certyfikatu KSeF nie należy mylić z płatnym podpisem kwalifikowanym. Wniosek składa się w Module Certyfikatów i Uprawnień, po zalogowaniu na przykład profilem zaufanym. Certyfikat jest ważny maksymalnie dwa lata, po czym trzeba go odnowić.' ),
			array( 'h2', 'Dwa typy certyfikatów' ),
			array(
				'table',
				array( 'Typ', 'Do czego służy' ),
				array(
					array( 'uwierzytelniający', 'logowanie programu do KSeF, wysyłanie i pobieranie faktur' ),
					array( 'offline', 'wystawianie faktur w trybach offline; na jego podstawie powstaje KOD II na fakturze' ),
				),
			),
			array( 'h2', 'Kiedy się nim zająć' ),
			array( 'p', 'Jeśli chcesz wystawiać faktury w trybie offline24, certyfikat typu offline jest potrzebny już teraz. Do zwykłego łączenia programu z KSeF można używać tokenu albo certyfikatu. Obowiązujące przepisy ograniczają tokeny do 31 grudnia 2026 r., ale projekt zmiany rozporządzenia z października 2026 r. utrzymuje je także w 2027 r., z ważnością do 365 dni.' ),
		),
		'note'     => '',
		'faq'      => array(
			array( 'Czy certyfikat KSeF kosztuje?', 'Nie. Wydaje go Ministerstwo Finansów bezpłatnie.' ),
			array( 'Czy certyfikat KSeF to podpis kwalifikowany?', 'Nie. Działa tylko w KSeF i nie służy do podpisywania innych dokumentów.' ),
		),
		'related'  => array( 'token-ksef', 'tryb-offline24', 'kod-qr-na-fakturze', 'uprawnienia-w-ksef', 'aplikacja-podatnika-ksef' ),
		'sources'  => array( $ksef_src_main ),
	),

	'uprawnienia-w-ksef'         => array(
		'title'    => 'Uprawnienia w KSeF',
		'seo'      => 'Uprawnienia w KSeF – jak nadać dostęp księgowej lub pracownikowi',
		'category' => 'Dostęp i uprawnienia',
		'excerpt'  => 'Uprawnienia określają, kto i co może robić w KSeF w imieniu firmy: wystawiać faktury, przeglądać je albo zarządzać dostępem innych osób. Nadaje je właściciel lub osoba, której powierzono zarządzanie uprawnieniami.',
		'aka'      => 'dostęp do KSeF, upoważnienie w KSeF',
		'legal'    => 'art. 106nb ustawy o VAT',
		'body'     => array(
			array( 'h2', 'W praktyce' ),
			array( 'p', 'Osoba prowadząca jednoosobową działalność ma pełny dostęp od razu. Spółka musi najpierw wskazać osobę, która będzie działać w jej imieniu. Potem dostęp dostają kolejni: pracownik działu sprzedaży, biuro rachunkowe albo program łączący się tokenem.' ),
			array( 'h2', 'Rodzaje uprawnień' ),
			array(
				'ul',
				array(
					'wystawianie faktur,',
					'dostęp do faktur, czyli ich przeglądanie i pobieranie,',
					'zarządzanie uprawnieniami,',
					'przeglądanie historii sesji i uprawnień,',
					'samofakturowanie, nadawane kontrahentowi.',
				),
			),
			array( 'h2', 'Dobra praktyka' ),
			array( 'p', 'Nadawaj tylko to, co potrzebne. Program, który ma jedynie pobierać faktury kosztowe, nie potrzebuje prawa do ich wystawiania. Po zakończeniu współpracy z pracownikiem lub biurem od razu odbierz dostęp.' ),
		),
		'note'     => 'Doginvoice potrzebuje wyłącznie odczytu faktur. Jeśli obsługujesz kilka firm, każdą podłączasz osobnym tokenem na jednym koncie.',
		'faq'      => array(
			array( 'Jak nadać dostęp biuru rachunkowemu?', 'W Aplikacji Podatnika wybierasz nadanie uprawnień, podajesz NIP biura lub PESEL/NIP osoby i zaznaczasz zakres, zwykle dostęp do faktur.' ),
			array( 'Czy spółka ma dostęp do KSeF automatycznie?', 'Nie, chyba że używa kwalifikowanej pieczęci elektronicznej z NIP. W innym przypadku wskazuje administratora na formularzu ZAW-FA.' ),
		),
		'related'  => array( 'zaw-fa', 'token-ksef', 'certyfikat-ksef', 'samofakturowanie-w-ksef', 'aplikacja-podatnika-ksef' ),
		'sources'  => array( $ksef_src_main ),
	),

	'zaw-fa'                     => array(
		'title'    => 'ZAW-FA',
		'seo'      => 'ZAW-FA – zawiadomienie o nadaniu uprawnień do KSeF',
		'category' => 'Dostęp i uprawnienia',
		'excerpt'  => 'ZAW-FA to formularz, którym spółka lub inna jednostka niebędąca osobą fizyczną wskazuje urzędowi skarbowemu osobę uprawnioną do działania w KSeF w jej imieniu. Jest potrzebny, gdy firma nie ma kwalifikowanej pieczęci elektronicznej.',
		'aka'      => 'zawiadomienie ZAW-FA, zgłoszenie administratora KSeF',
		'legal'    => 'art. 106nb ustawy o VAT i rozporządzenie w sprawie korzystania z KSeF',
		'body'     => array(
			array( 'h2', 'W praktyce' ),
			array( 'p', 'Spółka z o.o. nie ma profilu zaufanego, więc nie zaloguje się do KSeF sama. Zarząd wskazuje w ZAW-FA jedną osobę (na przykład prezesa albo główną księgową), która dostaje prawo nadawania uprawnień kolejnym osobom już elektronicznie.' ),
			array( 'h2', 'Jak to załatwić' ),
			array(
				'ul',
				array(
					'Wypełnij ZAW-FA: dane firmy, dane osoby uprawnionej i podpisy zgodne z reprezentacją.',
					'Złóż formularz do naczelnika urzędu skarbowego właściwego dla firmy.',
					'Po zarejestrowaniu wskazana osoba loguje się do KSeF i nadaje dalsze uprawnienia.',
				),
			),
			array( 'h2', 'Kiedy ZAW-FA nie jest potrzebne' ),
			array( 'p', 'Jednoosobowa działalność gospodarcza ma dostęp od razu. Firma z kwalifikowaną pieczęcią elektroniczną zawierającą NIP też może zalogować się bez formularza.' ),
		),
		'note'     => '',
		'faq'      => array(
			array( 'Ile osób można wskazać w ZAW-FA?', 'Jedną osobę na formularz. Kolejne uprawnienia nadaje ona już w systemie.' ),
			array( 'Czy ZAW-FA służy też do odebrania uprawnień?', 'Tak. Tym samym formularzem zgłasza się odebranie uprawnień wskazanej wcześniej osobie.' ),
		),
		'related'  => array( 'uprawnienia-w-ksef', 'token-ksef', 'certyfikat-ksef', 'aplikacja-podatnika-ksef' ),
		'sources'  => array( $ksef_src_main ),
	),

	// ===== Tryb offline i awarie =====
	'tryb-offline24'             => array(
		'title'    => 'Tryb offline24',
		'seo'      => 'Tryb offline24 w KSeF – jak wystawić fakturę bez połączenia z systemem',
		'category' => 'Tryb offline i awarie',
		'excerpt'  => 'Offline24 to sposób wystawienia faktury poza KSeF z obowiązkiem dosłania jej do systemu najpóźniej w następnym dniu roboczym. Można z niego skorzystać z dowolnego powodu, na przykład przy braku internetu.',
		'aka'      => 'offline24, tryb offline po stronie podatnika',
		'legal'    => 'art. 106nda ustawy o VAT',
		'body'     => array(
			array( 'h2', 'W praktyce' ),
			array( 'p', 'Jesteś u klienta bez zasięgu albo Twój program nie może połączyć się z KSeF. Wystawiasz fakturę w wymaganym formacie, przekazujesz klientowi wizualizację z dwoma kodami QR, a plik wysyłasz do KSeF, gdy tylko odzyskasz połączenie.' ),
			array( 'h2', 'Zasady w skrócie' ),
			array(
				'ul',
				array(
					'Faktura musi być zgodna ze wzorem FA(3), tak jak faktura wysyłana online.',
					'Datą wystawienia jest data wskazana na fakturze.',
					'Termin dosłania do KSeF to następny dzień roboczy po dniu wystawienia.',
					'Na wizualizacji są dwa kody QR: KOD I z napisem OFFLINE i KOD II z napisem CERTYFIKAT.',
					'Do wystawiania potrzebny jest certyfikat KSeF typu offline.',
				),
			),
			array( 'h2', 'Offline24 a awaria KSeF' ),
			array( 'p', 'Offline24 dotyczy sytuacji po Twojej stronie. Gdy nie działa sam KSeF, obowiązują osobne zasady i dłuższe terminy opisane w haśle o trybie awaryjnym.' ),
		),
		'note'     => '',
		'faq'      => array(
			array( 'Czy muszę uzasadniać skorzystanie z offline24?', 'Nie. Tryb jest dostępny bez podawania przyczyny.' ),
			array( 'Kiedy nabywca otrzymuje fakturę offline?', 'W dniu nadania numeru KSeF po dosłaniu pliku. Jeśli wcześniej dostał wizualizację, a nie korzysta z KSeF, liczy się faktyczne otrzymanie.' ),
		),
		'related'  => array( 'tryb-awaryjny-ksef', 'kod-qr-na-fakturze', 'certyfikat-ksef', 'data-wystawienia-faktury-w-ksef', 'jpk-v7-a-ksef' ),
		'sources'  => array(
			array( 'Tryb offline24 – ksef.podatki.gov.pl', 'https://ksef.podatki.gov.pl/informacje-ogolne-ksef-20/tryb-offline24' ),
			$ksef_src_offline,
		),
	),

	'tryb-awaryjny-ksef'         => array(
		'title'    => 'Tryb awaryjny KSeF',
		'seo'      => 'Awaria KSeF – jak wystawiać faktury, gdy system nie działa',
		'category' => 'Tryb offline i awarie',
		'excerpt'  => 'Tryb awaryjny obowiązuje, gdy Ministerstwo Finansów ogłosi awarię KSeF. Faktury wystawia się wtedy poza systemem i dosyła w ciągu 7 dni roboczych od zakończenia awarii.',
		'aka'      => 'awaria KSeF, niedostępność KSeF, awaria całkowita',
		'legal'    => 'art. 106nf, art. 106ng i art. 106nh ustawy o VAT',
		'body'     => array(
			array( 'h2', 'W praktyce' ),
			array( 'p', 'To, że KSeF chwilowo nie odpowiada, nie oznacza jeszcze trybu awaryjnego. Awarię ogłasza ministerstwo w Biuletynie Informacji Publicznej i przez interfejs systemu. Bez takiego komunikatu korzystasz z trybu offline24.' ),
			array( 'h2', 'Trzy sytuacje i ich terminy' ),
			array(
				'table',
				array( 'Sytuacja', 'Jak się o niej dowiesz', 'Termin dosłania faktur' ),
				array(
					array( 'Niedostępność (prace serwisowe)', 'komunikat z wyprzedzeniem', 'następny dzień roboczy po zakończeniu niedostępności' ),
					array( 'Awaria', 'komunikat w BIP MF i w systemie', '7 dni roboczych od zakończenia awarii' ),
					array( 'Awaria całkowita', 'ogłoszenie w środkach masowego przekazu', 'faktur nie dosyła się do KSeF' ),
				),
			),
			array( 'h2', 'Jak wystawiać faktury podczas awarii' ),
			array(
				'ul',
				array(
					'W trakcie awarii i niedostępności faktury mają format FA(3) i dwa kody QR na wizualizacji.',
					'Nabywca dostaje fakturę w uzgodniony sposób, na przykład mailem.',
					'Datą wystawienia jest data wskazana na fakturze.',
					'Przy awarii całkowitej faktury można wystawiać w dowolnej postaci, papierowej lub elektronicznej, bez kodów QR.',
				),
			),
		),
		'note'     => '',
		'faq'      => array(
			array( 'Gdzie sprawdzić, czy trwa awaria KSeF?', 'W komunikatach Ministerstwa Finansów w BIP oraz w serwisie ksef.podatki.gov.pl.' ),
			array( 'Czy podczas awarii mogę odbierać faktury kosztowe?', 'Nie z systemu. Sprzedawca przekazuje Ci fakturę poza KSeF, a po zakończeniu awarii pojawi się ona w systemie.' ),
		),
		'related'  => array( 'tryb-offline24', 'kod-qr-na-fakturze', 'data-wystawienia-faktury-w-ksef', 'jpk-v7-a-ksef', 'ksef' ),
		'sources'  => array(
			$ksef_src_offline,
			array( 'Awaria całkowita – ksef.podatki.gov.pl', 'https://ksef.podatki.gov.pl/informacje-ogolne-ksef-20/awaria-calkowita' ),
		),
	),

	// ===== VAT, JPK i płatności =====
	'identyfikator-zbiorczy-ksef' => array(
		'title'    => 'Identyfikator zbiorczy KSeF',
		'seo'      => 'Identyfikator zbiorczy KSeF – jeden przelew za kilka faktur',
		'category' => 'VAT, JPK i płatności',
		'excerpt'  => 'Identyfikator zbiorczy to numer generowany w KSeF dla co najmniej dwóch faktur od tego samego sprzedawcy. Podaje się go w tytule przelewu, gdy jedną płatnością regulujesz kilka faktur.',
		'aka'      => 'zbiorczy identyfikator płatności, identyfikator płatności zbiorczej',
		'legal'    => 'art. 106gb i art. 108a ustawy o VAT',
		'body'     => array(
			array( 'h2', 'W praktyce' ),
			array( 'p', 'Masz pięć faktur od jednego dostawcy i chcesz zapłacić je jednym przelewem. Zamiast wpisywać pięć numerów KSeF, generujesz jeden identyfikator zbiorczy i podajesz go w przelewie. Sprzedawca po tym numerze sprawdza, których faktur dotyczy wpłata.' ),
			array( 'h2', 'Najważniejsze zasady' ),
			array(
				'ul',
				array(
					'Identyfikator obejmuje od 2 do 10 000 faktur wystawionych przez jednego sprzedawcę.',
					'Generuje go nabywca w KSeF, zwykle przez swój program.',
					'Ma 35 znaków i zaczyna się od NIP.',
					'Nie zastępuje numerów KSeF poszczególnych faktur.',
				),
			),
			array( 'h2', 'Od kiedy obowiązuje' ),
			array( 'p', 'Obowiązek podawania numeru KSeF albo identyfikatora zbiorczego w przelewach między podatnikami VAT, w tym w mechanizmie podzielonej płatności, zaczyna się 1 stycznia 2027 r.' ),
		),
		'note'     => 'W koszyku przelewów Doginvoice zbierasz kilka faktur w jedną paczkę przelewów do banku, bez przepisywania numerów.',
		'faq'      => array(
			array( 'Czy mogę objąć jednym identyfikatorem faktury od różnych dostawców?', 'Nie. Identyfikator zbiorczy dotyczy faktur jednego sprzedawcy.' ),
			array( 'Co jeśli płacę jedną fakturę?', 'Wtedy podajesz w przelewie jej numer KSeF, bez identyfikatora zbiorczego.' ),
		),
		'related'  => array( 'numer-ksef-w-przelewie', 'numer-ksef', 'jpk-v7-a-ksef', 'ksef' ),
		'sources'  => array( $ksef_src_numer ),
	),

	'numer-ksef-w-przelewie'     => array(
		'title'    => 'Numer KSeF w przelewie',
		'seo'      => 'Numer KSeF w przelewie – obowiązek od 1 stycznia 2027',
		'category' => 'VAT, JPK i płatności',
		'excerpt'  => 'Od 1 stycznia 2027 r. podatnik VAT, płacąc innemu podatnikowi za fakturę wystawioną w KSeF, podaje w przelewie numer KSeF tej faktury albo identyfikator zbiorczy. Dotyczy to także płatności w mechanizmie podzielonej płatności.',
		'aka'      => 'identyfikator KSeF w tytule przelewu, numer KSeF w MPP',
		'legal'    => 'art. 108g ustawy o VAT oraz art. 108a ust. 3 w brzmieniu od 2027 r.',
		'body'     => array(
			array( 'h2', 'W praktyce' ),
			array( 'p', 'Do tytułu przelewu, w którym dziś wpisujesz numer faktury, dojdzie numer KSeF. Przy kilkudziesięciu fakturach miesięcznie ręczne przepisywanie 35 znaków jest uciążliwe i łatwo o pomyłkę, dlatego warto, żeby robił to program.' ),
			array( 'h2', 'Co wpisać w przelewie' ),
			array(
				'table',
				array( 'Płatność', 'Co podać' ),
				array(
					array( 'za jedną fakturę', 'numer KSeF faktury' ),
					array( 'za kilka faktur jednego sprzedawcy', 'identyfikator zbiorczy KSeF' ),
					array( 'split payment (MPP)', 'numer KSeF albo identyfikator zbiorczy w polu przeznaczonym na numer faktury' ),
				),
			),
			array( 'h2', 'Kiedy obowiązek nie dotyczy' ),
			array( 'p', 'Numeru nie podaje się przy fakturach, które nie mają numeru KSeF, na przykład wystawionych poza systemem dla konsumenta, oraz przy płatnościach innych niż przelew lub polecenie zapłaty.' ),
		),
		'note'     => 'Doginvoice przygotowuje paczkę przelewów do banku na podstawie faktur z KSeF, więc numery trafiają do przelewów bez przepisywania.',
		'faq'      => array(
			array( 'Czy obowiązek dotyczy przelewów do osób prywatnych?', 'Nie. Dotyczy płatności między podatnikami VAT za faktury wystawione w KSeF.' ),
			array( 'Czy numer KSeF zastępuje tytuł przelewu?', 'Nie. To dodatkowa informacja identyfikująca fakturę.' ),
		),
		'related'  => array( 'identyfikator-zbiorczy-ksef', 'numer-ksef', 'ksef', 'jpk-v7-a-ksef' ),
		'sources'  => array( $ksef_src_numer ),
	),

	'jpk-v7-a-ksef'              => array(
		'title'    => 'JPK_V7 a KSeF',
		'seo'      => 'JPK_V7 a KSeF – numer KSeF i oznaczenia OFF, BFK, DI',
		'category' => 'VAT, JPK i płatności',
		'excerpt'  => 'KSeF nie zastąpił JPK_V7: ewidencję i deklarację VAT nadal wysyła się co miesiąc lub co kwartał. Od rozliczenia za luty 2026 r. przy każdej fakturze podaje się w niej numer KSeF albo jedno z oznaczeń OFF, BFK lub DI.',
		'aka'      => 'JPK_V7M, JPK_V7K, JPK VAT z deklaracją',
		'legal'    => 'art. 109 ust. 3 ustawy o VAT i rozporządzenie w sprawie JPK_VAT',
		'body'     => array(
			array( 'h2', 'W praktyce' ),
			array( 'p', 'Urząd skarbowy ma faktury w KSeF, ale nie wie, w którym okresie je rozliczasz i ile VAT odliczasz. Tę informację nadal przekazuje JPK_V7. Nowością jest powiązanie każdego wpisu z konkretną fakturą w systemie.' ),
			array( 'h2', 'Co wpisać przy fakturze' ),
			array(
				'table',
				array( 'Wpis', 'Kiedy' ),
				array(
					array( 'numer KSeF', 'faktura ma numer KSeF w chwili wysyłki JPK' ),
					array( 'OFF', 'faktura wystawiona offline lub w trakcie awarii, która nie ma jeszcze numeru KSeF' ),
					array( 'BFK', 'faktura wystawiona poza KSeF, elektroniczna lub papierowa, na przykład od kontrahenta zagranicznego' ),
					array( 'DI', 'dowód inny niż faktura, na przykład dokument wewnętrzny lub raport z kasy' ),
				),
			),
			array( 'h2', 'Na co uważać' ),
			array( 'p', 'Faktura kosztowa bez numeru KSeF, która powinna go mieć, to sygnał ostrzegawczy. Warto sprawdzić u sprzedawcy, czy dokument rzeczywiście trafił do systemu, zanim odliczysz z niego VAT.' ),
		),
		'note'     => 'Doginvoice przekazuje księgowej faktury razem z numerami KSeF, w folderach według miesięcy, więc nie trzeba ich dopisywać ręcznie.',
		'faq'      => array(
			array( 'Czy KSeF zlikwidował JPK_V7?', 'Nie. Obowiązek składania JPK_V7 pozostał.' ),
			array( 'Czy po dosłaniu faktury offline muszę korygować JPK?', 'Jeśli w JPK wykazano ją z oznaczeniem OFF, a numer KSeF nadano później, nie trzeba z tego powodu składać korekty.' ),
		),
		'related'  => array( 'numer-ksef', 'tryb-offline24', 'tryb-awaryjny-ksef', 'faktura-konsumencka-w-ksef', 'ksef' ),
		'sources'  => array( $ksef_src_main ),
	),
);
