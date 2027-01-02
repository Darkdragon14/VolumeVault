<?php

return [
    'dependency_security_december_26_2026' => [
        'title' => 'Opravy zabezpečení závislostí PHP a JavaScriptu',
        'description' => 'Byly aktualizovány phpseclib, League CommonMark, Egulias EmailValidator, Carbon, Nette Utils, Axios a testovací závislosti parse5, glob, minimatch a ws. Z aktualizovaných obrazů vytvořte znovu kontejnery aplikace, agentů i samostatně nasazených procesů pro zpracování front a plánování úloh. Zachovejte data i konfiguraci.',
    ],
    'php_security_december_2026' => [
        'title' => 'Bezpečnostní aktualizace PHP a Composeru',
        'description' => 'Znovu vytvořte server a agenta CLI z příslušných obrazů s PHP 8.5.14 nebo novějším (kromě 8.6.0) a opravenými závislostmi. Zachovejte data i konfiguraci.',
    ],
    'container_security_december_2026' => [
        'title' => 'Bezpečnostní opravy systémových balíčků a oznámení v kontejnerech',
        'description' => 'Obrazy aplikace a agentů nyní vyžadují opravené balíčky BusyBox, OpenSSL a libxml2. Aplikace obsahuje Shoutrrr 0.24.0 s opravenými závislostmi Go a přísnější kontrolou URL oznámení. Znovu sestavte a vytvořte aplikaci, workery, plánovač a agenty se zachováním dat a konfigurace; poté otestujte kanály oznámení. Samostatný obraz Shoutrrr v režimu Docker se nemění. Běžící instalace se neaktualizují automaticky.',
    ],
    'dependency_security_december_2026' => [
        'title' => 'Bezpečnostní opravy Laravel a minimatch',
        'description' => 'Laravel byl aktualizován na 13.45.0 a minimatch na 11.0.10 kvůli vyčerpání prostředků při číselné validaci a obcházení ochrany mezipaměti porovnávání. Znovu vytvořte kontejnery aplikace a agentů z nově sestavených obrazů se zachováním dat a konfigurace. Audity závislostí nekontrolují obrazy kontejnerů ani automaticky neaktualizují běžící instalace.',
    ],
    'database_queue_backlog' => [
        'title' => 'Úlohy v databázové frontě už neselhávají předčasně',
        'description' => 'Místní zálohy, skupiny záloh a obnovy zůstávají ve frontě, dokud je v ní jejich úloha, i když je pracovní proces vytížený. Skutečně chybějící úlohy se nadále zařazují znovu.',
    ],
    'symfony_security_november_25_2026' => [
        'title' => 'Bezpečnostní opravy Symfony z 25. listopadu',
        'description' => 'Symfony HttpKernel byl aktualizován na 8.1.13 a Mailer a Routing na 8.1.12 kvůli pěti bezpečnostním upozorněním týkajícím se generovaných URL a SMTP/TLS. Audity Composer a npm nehlásí žádné známé zranitelnosti; nepokrývají obrazy kontejnerů. Znovu vytvořte kontejnery aplikace a agentů s opravenými obrazy a zachovejte data i konfiguraci.',
    ],
    'dependency_refresh_november_2026' => [
        'title' => 'Aktualizace závislostí PHP a JavaScriptu',
        'description' => 'Aktualizovány kompatibilní závislosti PHP a JavaScriptu, včetně Laravel 13.43.0 a Axios 1.21.1. Úplné audity Composer a npm v době aktualizace nehlásí žádné známé zranitelnosti; nezahrnují obrazy kontejnerů ani nezaručují budoucí bezpečnost. Znovu vytvořte kontejnery aplikace a agentů s aktualizovanými obrazy a zachovejte data i konfiguraci. Běžící instalace se neaktualizují automaticky.',
    ],
    'php_runtime_security_november_2026' => [
        'title' => 'Bezpečnostní aktualizace PHP',
        'description' => 'Obrazy aplikace a agentů nyní vyžadují PHP 8.5.13 nebo novější kvůli opravě phpAfterShell a dalších zranitelností PHP. Znovu vytvořte všechny kontejnery VolumeVault z opravených obrazů a zachovejte jejich data a konfiguraci.',
    ],
    'php_dependency_security_november_2026' => [
        'title' => 'Bezpečnostní opravy Laravel a phpseclib',
        'description' => 'Laravel byl aktualizován na 13.42.0 a phpseclib na 3.0.58 kvůli podvržení výstupu souběžných úloh a odepření služby při čtení šifrovaných klíčů. Úplné audity Composer a npm v době této aktualizace nehlásí žádné známé zranitelnosti. Nezahrnují obrazy kontejnerů. Znovu vytvořte kontejnery aplikace a agentů s opravenými obrazy a zachovejte svazky a konfiguraci; běžící instalace se neaktualizují automaticky.',
    ],
    'symfony_security_november_2026' => [
        'title' => 'Bezpečnostní opravy Symfony',
        'description' => 'Pět komponent Symfony bylo aktualizováno na 8.1.11 kvůli bezpečnostním upozorněním týkajícím se cest k souborům, HTTP požadavků a proxy, směrování URL a parseru YAML. Znovu vytvořte kontejnery aplikace a agentů s aktualizovanými obrazy a zachovejte úložiště i konfiguraci. Audity závislostí nezahrnují obrazy kontejnerů a automaticky neaktualizují běžící instalace.',
    ],
    'exact_backup_filenames' => [
        'title' => 'Volitelné přesné názvy záloh',
        'description' => 'Úlohy mohou použít přesnou šablonu názvu bez běžné předpony úlohy/běhu. Jedinečná předpona zůstává výchozí a bezpečnostní zálohy ji vždy zachovají. Hodnoty tokenů se normalizují a délka názvů se omezuje; platný doslovný text šablony se zachová. Přesné názvy mohou přepsat i archivy jiných úloh. Uchovávání závisí na historii běhů a ověřené identitě cíle/objektu; neznámé či nejednoznačné objekty se zachovají. Před použitím aktualizujte vzdálené agenty.',
    ],
    'sftp_host_key_approval' => [
        'title' => 'Výslovné schválení zjištěných hostitelských klíčů SFTP',
        'description' => 'Koncové body SSH/SFTP bez připnutého klíče automaticky zobrazí samostatný navržený klíč a otisk TOFU. Důvěra vyžaduje výslovné schválení a uložení; stávající klíče se nikdy tiše nenahrazují a neúspěšné zjišťování se neopakuje na pozadí. Otisky porovnejte nezávislým důvěryhodným kanálem. Pokročilé ruční zadání zůstává dostupné. Nové schvalovací API pro uložené cíle kontroluje koncový bod a předchozí otisk, uloží přesně odeslaný klíč bez dalšího síťového spojení a zaznamená otisky bez přihlašovacích údajů.',
    ],
    'sftp_backup_host_verification' => [
        'title' => 'Zálohy SFTP vyžadují připnutou identitu serveru',
        'description' => 'Testy cílů a nahrávání záloh SFTP nyní vyžadují platný připnutý klíč hostitele. VolumeVault předává veřejný klíč nástroji Offen 2.50.1 nebo novějšímu. Před zastavením aplikací jsou chybějící či neplatné klíče odmítnuty, úplné veřejné klíče normalizovány offline a připnuté otisky SHA256 vyřešeny neautentizovanou sondou proti uloženému otisku, bez automatické důvěry. Offen odmítne jakoukoli neodpovídající identitu serveru během nahrávání. Podporovány jsou klíče OpenSSH a samotná data base64. U existujících cílů bez připnutého klíče načtěte klíč serveru, porovnejte jeho otisk nezávislým důvěryhodným kanálem, uložte a otestujte. Samotné zjištění klíče je důvěra při prvním kontaktu. Pro výpisy a stahování při obnově zůstává připnutí volitelné.',
    ],
    'dependency_security_october_31_2026' => [
        'title' => 'Bezpečnostní opravy závislostí JavaScriptu',
        'description' => 'Aktualizovány follow-redirects a závislosti testovacích nástrojů Vue glob a minimatch kvůli předávání přihlašovacích údajů a odepření služby. Úplné audity Composer a npm v době této aktualizace nehlásí žádné známé zranitelnosti v uzamčených závislostech. Tyto audity nepokrývají obrazy kontejnerů ani běžící instalace.',
    ],
    'agent_http_transport_compatibility' => [
        'title' => 'Obnoveno připojení agentů po aktualizaci HTTP klienta',
        'description' => 'Opraveny volby HTTP přenosu, které mohly po aktualizaci závislostí bránit připojení agentů. Ověřování certifikátu a názvu hostitele i minimální TLS 1.2 zůstávají povinné. Aktualizujte obraz agenta se zachováním stávajícího úložného svazku a konfigurace; nová registrace není nutná.',
    ],
    'dependency_maintenance_october_2026' => [
        'title' => 'Aktualizované závislosti aplikace',
        'description' => 'Závislosti PHP a JavaScriptu byly aktualizovány v rámci kompatibilních verzí, včetně symfony/mime 8.1.10 s opravou CVE-2026-45070, zranitelnosti umožňující vložení e-mailových hlaviček přes názvy parametrů MIME. Audity Composer a npm v době této aktualizace nehlásí žádné známé zranitelnosti v uzamčených závislostech. Nejde o audit obrazů kontejnerů ani o aktualizaci běžících instalací. Znovu vytvořte kontejnery aplikace a agentů s aktuálními obrazy a zachovejte úložné svazky a konfiguraci.',
    ],
    'php_security_container_rebuilds' => [
        'title' => 'Bezpečná verze PHP pro obrazy kontejnerů',
        'description' => 'Sestavení aplikace a agentů nyní vyžadují PHP 8.5.12 nebo novější. Publikování stahuje aktuální základní obrazy a umožňuje ruční sestavení po jejich bezpečnostních aktualizacích. Znovu vytvořte kontejnery aplikace a agentů s opravenými obrazy VolumeVault; běžící kontejnery se neaktualizují automaticky.',
    ],
    'dependency_maintenance_refresh' => [
        'title' => 'Údržbová aktualizace závislostí',
        'description' => 'Závislosti PHP a JavaScriptu byly aktualizovány v rámci stávajících omezení verzí. Audity Composer a npm v době této aktualizace nehlásí žádné známé zranitelnosti v uzamčených verzích.',
    ],
    'global_environment_navigation' => [
        'title' => 'Kompaktní navigace s globálním výběrem prostředí',
        'description' => 'Responzivní jednořádkové záhlaví obsahuje výběr prostředí ve stylu motivu vedle loga, nabídku Zálohy pro úlohy a skupiny a zvonek s počítadlem vedle kompaktního avataru účtu. Výběr hostitele nebo všech prostředí uloží předvolbu do serverové relace nativním HTTP POST s ochranou CSRF, následovaným přesměrováním 303 a úplným načtením přehledu. Běžná navigace nadále používá Inertia; Zpět/Vpřed a obnovení z BFCache načítají aktuální stav ze serveru, nikoli zastaralý stav SPA. Neuložené změny formuláře vyžadují před přepnutím potvrzení: zrušení zachová koncept bez POST; pokračování jej zahodí a otevře přehled bez přenosu konceptu. Parametr URL docker_host_id filtruje pouze aktuální požadavek a nikdy neukládá předvolbu; ukládá ji jen POST ze záhlaví. Výslovné volby zdroje/cíle se nikdy nemění implicitně; API zůstává bezstavové. Nativní zamykání relací Laravel brání přepsání výběru staršími daty relace. Používejte serverové relace a mezipaměť s atomickými zámky (výchozí database nebo file/redis); relace pouze v cookies nejsou podporovány. Zámek platí nejvýše 300 sekund a uvolní se po dokončení požadavku; běžné čekání na zámek je 10 sekund.',
    ],
    'native_tailwind_styles' => [
        'title' => 'Nativní styly Tailwind 4',
        'description' => 'Rozhraní nyní používá nativní utility Tailwind 4 a explicitní světlé/tmavé barvy místo přepisů pro kompatibilitu s Tailwind 3, s upravenými rozestupy formulářů a přístupným zvýrazněním fokusu.',
    ],
    'consistent_page_background' => [
        'title' => 'Jednotné pozadí stránek',
        'description' => 'Společné pozadí nyní zůstává stejné mezi stránkami i při posouvání bez ohledu na výšku obsahu, ve světlém i tmavém motivu.',
    ],
    'dependency_security_updates' => [
        'title' => 'Bezpečnostní aktualizace závislostí',
        'description' => 'Závislosti PHP a JavaScript byly aktualizovány kvůli známým zranitelnostem. Po přechodu na Tailwind CSS 4 rozhraní vyžaduje Safari 16.4+, Chrome 111+ nebo Firefox 128+.',
    ],
    'container_image_publication_recovery' => [
        'title' => 'Obnoveno publikování obrazů kontejnerů',
        'description' => 'Opravena registrace služeb pro aktualizovaný základní obraz S6, aby bylo možné sestavit obrazy kontejnerů a správně spustit pracovníky front, plánovač a službu TLS agentů.',
    ],
    'agent_outage_recovery' => [
        'title' => 'Obnova po výpadku agenta',
        'description' => 'Zablokované vzdálené operace selžou po nastavitelné lhůtě nebo odvolání/opětovné registraci agenta a uvolní nepoužívané přenosy bez opakování práce. Vzdálené čištění zůstává chráněné. Nastavitelné upozornění na agenta offline je ve výchozím stavu zapnuté.',
    ],
    'count_based_backup_retention' => [
        'title' => 'Funkční uchovávání podle počtu záloh',
        'description' => 'Po úspěšné záloze VolumeVault odstraní nejstarší archivy překračující limit úlohy. Nové archivy jsou označeny podle úlohy, aby byly sdílené cíle bezpečné; starší neoznačené archivy zůstávají zachovány. Přihlašovací údaje musí umožňovat výpis a mazání archivů. Pro tuto funkci aktualizujte vzdálené agenty.',
    ],
    'agent_transport_isolation' => [
        'title' => 'Oddělený TLS přenos agentů',
        'description' => 'Při zapnutých agentech port 8080 poskytuje webové rozhraní a veřejné API, ale odmítá /agent/v1 a všechny podřízené cesty. TLS port 8443 obsluhuje pouze /agent/v1/*; všechny ostatní cesty včetně kontrol dostupnosti a statických souborů vracejí 404. Přemapování portů hostitele zůstává podporováno. Používejte přímé TLS nebo TCP passthrough a jako další ochranu omezte přístup k portu agentů na IP adresy nebo sítě hostitelů Dockeru.',
    ],
    'public_api_health' => [
        'title' => 'Veřejná kontrola dostupnosti API',
        'description' => 'Sledujte dostupnost aplikace přes HTTP pomocí veřejného endpointu /api/v1/health, zdokumentovaného v OpenAPI. Nekontroluje Docker, workery ani cíle záloh; /up zůstává dostupný.',
    ],
    'api_token_display_after_creation' => [
        'title' => 'Nové API tokeny se zobrazí po vytvoření',
        'description' => 'Nově vytvořený API token se okamžitě zobrazí, abyste jej mohli zkopírovat před opuštěním stránky.',
    ],
    'remote_agent_execution' => [
        'title' => 'Zálohování více hostitelů pomocí agentů',
        'description' => 'Spravujte zálohy a obnovy více hostitelů Dockeru z jednoho rozhraní, včetně skupin, stacků, štítků a cílů. Zvolte hybridní režim pro zachování místního spouštění nebo režim orchestrátoru bez přístupu k místnímu Dockeru.',
    ],
    'cross_host_archive_relay' => [
        'title' => 'Obnova místního archivu na jiném hostiteli',
        'description' => 'Obnovte místně uložené zálohy do nového svazku na jiném hostiteli pomocí šifrovaného přenosu přes orchestrátor. Původní archiv zůstává zachován.',
    ],
    'restore_volume_ownership' => [
        'title' => 'Ochrana svazků při obnově',
        'description' => 'Obnova před zápisem ověří, že jí nový svazek patří. Při selhání zůstane cílový svazek zachován pro kontrolu a případné ruční odstranění.',
    ],
    'dropbox_safety_backup_validation' => [
        'title' => 'Včasné odmítnutí nepodporovaných bezpečnostních záloh na Dropbox',
        'description' => 'Obnovení na místě nyní odmítne požadovanou bezpečnostní zálohu před zařazením do fronty, pokud je aktuálním cílem úlohy Dropbox. Formulář vysvětluje omezení a zachová vaši volbu, dokud ji výslovně nezměníte.',
    ],
    'dropbox_restore_identity_and_archive_ordering' => [
        'title' => 'Bezpečnější obnovení z Dropboxu a opravené řazení archivů',
        'description' => 'Nahrávání přes Offen neposkytuje aplikaci VolumeVault ověřitelné přesné ID souboru na Dropboxu. Asynchronní zpracování metadat nikdy neurčuje identitu podle názvu souboru, protože soubor mohl být nahrazen. I nové úspěšné zálohy na Dropboxu bez prokázaného ID souboru zůstávají neověřitelné pro obnovení z historie běhů. Archivy v cílech typu Docker svazek se nyní správně zobrazují od nejnovějších.',
    ],
    'secure_local_archive_reads' => [
        'title' => 'Bezpečnější čtení místních archivů',
        'description' => 'Stahování místních archivů pro obnovení nyní pevně váže kořen archivu, odmítá průchod přes symbolické odkazy a úplné soubory zveřejňuje atomicky, aniž by při selhání odstranilo existující cíle.',
    ],
    'durable_queued_run_dispatch' => [
        'title' => 'Spolehlivé odesílání čekajících běhů',
        'description' => 'Čekající zálohy, obnovení a skupiny záloh nyní používají trvalý časový pronájem odeslání a při ztrátě prvního předání do fronty se automaticky odešlou znovu, aniž by se duplikoval běh již převzatý workerem. Je vyžadována asynchronní fronta; synchronní ovladač je odmítnut, protože nedokáže trvale znovu zařadit úlohy čekající na zámek.',
    ],
    'durable_terminal_notifications' => [
        'title' => 'Spolehliva zaverecna upozorneni',
        'description' => 'Zaverecna upozorneni zaloh, obnov a skupin se nyni opakuji samostatne pro kazdy kanal, takze docasna chyba neztrati vysledek behu.',
    ],
    'backup_run_snapshots' => [
        'title' => 'Spolehliva historie zalohovani',
        'description' => 'Spusteni zalohy si nyni uchovava puvodni zdroj, cil a nazev archivu, aby provedeni, metadata, historie svazku a obnovy z historickych spusteni zustaly spravne i po pozdejsi uprave ulohy.',
    ],
    'backup_job_sorting' => [
        'title' => 'Řazení úloh zálohování',
        'description' => 'Úlohy zálohování lze nyní řadit oběma směry podle názvu, příštího plánovaného spuštění nebo posledního spuštění. Řazení platí pro celý stránkovaný seznam, zůstává v URL a je dostupné také přes API.',
    ],
    'backup_run_live_updates' => [
        'title' => 'Průběžné aktualizace zálohování',
        'description' => 'Stránky s podrobnostmi spuštěné zálohy se nyní automaticky obnovují, dokud zůstávají otevřené. Stav, časy, chyby, protokoly a údaje o archivu tak zůstávají aktuální bez ručního načtení stránky.',
    ],
    'ssh_private_key_backup_fix' => [
        'title' => 'SFTP zalohy se soukromymi klici',
        'description' => 'SFTP zalohy se nyni mohou overit nahranym soukromym klicem SSH bez hesla. VolumeVault klic bezpecne zkopiruje do docasneho zalohovaciho kontejneru Offen a po behu jej odstrani.',
    ],
    'ssh_destination_update_fix' => [
        'title' => 'Spolehlivá aktualizace cílů SFTP',
        'description' => 'Existující cíle SFTP lze nyní aktualizovat, pokud je jejich SSH hostitel zadán názvem hostitele nebo IP adresou. Chyby ověření nastavení a přihlašovacích údajů SFTP se také zobrazují u příslušných polí.',
    ],
    'docker_tcp_backup_network' => [
        'title' => 'Síť Docker TCP proxy pro zálohy',
        'description' => 'Zálohy nyní mohou dosáhnout na Docker TCP socket proxy pomocí názvu služby v síti Docker. Nastavte VOLUMEVAULT_DOCKER_NETWORK na uživatelskou síť viditelnou pro engine a VolumeVault k ní připojí dočasné zálohovací kontejnery Offen.',
    ],
    'docker_label_backups' => [
        'title' => 'Docker label managed backups',
        'description' => 'Running containers can now declare scheduled volume backups through Docker labels. Administrators configure trusted defaults in VolumeVault, while generated jobs stay read-only and are safely disabled when their declaration disappears or conflicts.',
    ],
    'docker_tcp_endpoint' => [
        'title' => 'Podpora TCP endpointu Dockeru',
        'description' => 'VolumeVault nyní může přes DOCKER_HOST=tcp://host:port používat TCP endpoint Dockeru, například socket proxy před stejným Docker enginem. Příkazy Dockeru i dočasné zálohovací kontejnery Offen používají nakonfigurovaný endpoint. Vzdálené Docker hosty nejsou podporovány a TCP přístup odpovídá oprávněním root, proto musí být omezen na důvěryhodnou privátní síť.',
    ],
    'orphaned_backup_recovery' => [
        'title' => 'Spolehlivá obnova přerušených záloh',
        'description' => 'VolumeVault nyní po restartu rozpozná osiřelé zálohovací kontejnery, bezpečně je zastaví, označí jejich běhy a nadřazené skupiny jako neúspěšné, uvolní zámky a znovu spustí zastavené aplikační kontejnery. Zálohovací úlohy a skupiny již po této chybě nezůstanou trvale blokované.',
    ],
    'backup_group_detail_page' => [
        'title' => 'Stránka s detailem skupiny záloh',
        'description' => 'Skupiny záloh nyní mají stránku s detailem jen pro čtení, dostupnou všem uživatelům, která zobrazuje plán skupiny, její členy, agregovanou historii běhů a velikost poslední úspěšné zálohy. Otevření skupiny ze seznamu, z widgetu skupin s chybami na přehledu nebo přes odkaz zpět na skupinu u běhu skupiny nyní vede na tuto stránku místo na formulář úprav vyhrazený administrátorům. Administrátoři zde mají i nadále akce spustit, pozastavit, obnovit, upravit a odstranit a historie běhů skupiny byla přesunuta na tuto stránku z formuláře úprav, který je nyní čistě formulářem.',
    ],
    'mobile_header_actions' => [
        'title' => 'Čistší akce v mobilní hlavičce',
        'description' => 'Přizpůsobení přehledu a akce vytváření na stránkách se seznamy nyní na mobilech používají kompaktní ikonová tlačítka vedle názvu stránky, zatímco na větších obrazovkách zůstávají plná textová tlačítka.',
    ],
    'group_backup_size_reporting' => [
        'title' => 'Hlášení velikosti skupinových záloh',
        'description' => 'Běhy skupinových záloh nyní uvádějí celkovou velikost archivů svých členů. Nový volitelný widget přehledu „Velikost poslední úspěšné skupinové zálohy“ lze zapnout v panelu Přizpůsobit v přehledu a agregovaná velikost se zobrazuje také u nedávných skupinových běhů a v historii běhů každé skupiny. Přes API běhy skupin poskytují total_backup_size_bytes a přehled přidává statistiku last_successful_group_backup_size. Velikosti se mohou objevit s malým zpožděním po dokončení běhu, protože velikost archivu každého člena se zaznamenává asynchronně.',
    ],
    'inclusive_backup_filter' => [
        'title' => 'Filtrování zálohy podle zahrnutí',
        'description' => 'Zálohovací úlohy nyní mohou zachovat pouze složky nebo soubory, které uvedete, místo pouhého vyloučení některých. Ve formuláři úlohy zvolte „Pouze zahrnout“ a zadejte seznam cest oddělených čárkami, relativních ke kořeni zdroje zálohy (například „Backups, config/app.conf”); vše ostatní se přeskočí, takže archivy zůstanou malé. Pokročilý režim vyloučení pomocí regexu zůstává k dispozici a úlohy pouze se zahrnutím lze vytvořit i přes API.',
    ],
    'grouped_backup_jobs' => [
        'title' => 'Seskupené zálohovací úlohy',
        'description' => 'Zálohujte více svazků jako jedinou plánovanou operaci: skupina záloh vlastní plán a oznámení a úlohy se k ní připojují z formuláře zálohovací úlohy. Skupina odesílá jedno oznámení o zahájení a jedno o úspěchu/selhání pro všechny své svazky — ideální pro jediný monitor typu dead man\'s switch — a můžete zvolit, zda selhaný svazek zastaví běh, nebo skupina pokračuje a selhání přesto nahlásí. Skupiny záloh jsou dostupné také přes API.',
    ],
    'user_date_format_preference' => [
        'title' => 'Predvolba formatu data pro uzivatele',
        'description' => 'Kazdy uzivatel si nyni muze v profilu vybrat regionalni format pro zobrazovani dat. Napriklad rozhrani muze zustat v anglictine, zatimco data prejdou z americkeho poradi mesic/den na australske nebo britske poradi den/mesic. Casove pasmo aplikace nadale urcuje, ktery mistni cas se zobrazi.',
    ],
    'trusted_2fa_device_password_revocation' => [
        'title' => 'Duveryhodna zarizeni 2FA se rusi pri zmene hesla',
        'description' => 'Zmena nebo reset hesla uzivatele nyni zrusi jeho duveryhodna zarizeni 2FA. Existujici zaznamy duveryhodnych zarizeni se pri aktualizaci vymazou, takze prohlizece musi znovu projit vyzvou 2FA, nez je bude mozne znovu oznacit jako duveryhodne.',
    ],
    'installation_save_two_factor_reencryption' => [
        'title' => 'Tajemstvi 2FA se pri importu instalace znovu sifruji',
        'description' => 'Importy instalacnich ulozeni ted znovu zasifruji uzivatelska tajemstvi TOTP a obnovovaci kody pomoci APP_KEY nove instance, stejne jako destinace a oznameni, a zabrani uzamceni 2FA po migraci.',
    ],
    'docker_volume_destinations' => [
        'title' => 'Cíle svazku Docker',
        'description' => 'Nový cíl „Svazek Docker“ zálohuje do pojmenovaného svazku Docker — libovolný ovladač, včetně NFS nebo jiných síťových sdílení. Deklarujte svazek ve svém souboru Compose a VolumeVault jej připojí podle názvu do dočasného zálohovacího kontejneru, takže zálohy, obnovy, výpis i využití úložiště fungují, aniž byste s VolumeVault sdíleli cestu hostitele. Pokud svazek již neexistuje, cíl selže s jasnou chybou místo toho, aby nepozorovaně zapisoval do prázdného, nově vytvořeného svazku.',
    ],
    'webhook_notifications' => [
        'title' => 'Oznámení přes webhook',
        'description' => 'Nový oznamovací kanál „Webhook“ volá vaše vlastní adresy URL při událostech zálohování a obnovy. Nastavte pro každou akci — spuštění, úspěch a selhání — jinou adresu URL a VolumeVault zavolá odpovídající, když záloha nebo obnova začne, uspěje nebo selže. Vyplňte libovolnou část; nastavte úroveň kanálu na „Každá záloha a obnova“, aby se odeslaly i adresy URL spuštění a úspěchu. Usnadňuje to integraci s monitorovacími službami a službami typu „pojistka mrtvého muže“. Oznamovací kanály lze nyní také upravovat přes API.',
    ],
    'backup_start_notifications' => [
        'title' => 'Oznámení o spuštění zálohy',
        'description' => 'Zálohy nyní odesílají oznámení i při spuštění běhu, nejen po jeho dokončení — stejně jako už to dělají obnovy. Zprávy o spuštění míří na kanály nastavené na příjem každého běhu; kanály jen pro chyby nejsou dotčeny. Monitorovací služby tak mohou měřit, jak dlouho záloha trvá.',
    ],
    'unencrypted_smtp_notifications' => [
        'title' => 'Podpora nešifrovaných serverů SMTP',
        'description' => 'Oznamovací kanály SMTP nyní mohou doručovat i na servery, které nepoužívají šifrování. Nová možnost „Server SMTP je nešifrovaný" ve formuláři oznámení vypne TLS a STARTTLS, takže VolumeVault může oslovit důvěryhodný místní SMTP relay, který by jinak spojení odmítl chybou „unencrypted connection". Šifrované doručování zůstává výchozí a nemění se.',
    ],
    'optional_two_factor_auth' => [
        'title' => 'Volitelné dvoufaktorové ověření',
        'description' => 'Svůj účet nyní můžete chránit volitelným dvoufaktorovým ověřením založeným na časově omezeném jednorázovém heslu (TOTP). Aktivujte jej ve svém profilu naskenováním QR kódu pomocí ověřovací aplikace, jako je Google Authenticator nebo Authy, a potvrzením vygenerovaným kódem. Po aktivaci se při přihlášení hned po hesle vyžaduje šestimístný kód. Pro případ, že ztratíte přístup k ověřovací aplikaci, je k dispozici sada jednorázových obnovovacích kódů a správci mohou dvoufaktorové ověření kteréhokoli uživatele resetovat na stránce Uživatelé. Na obrazovce s kódem můžete také označit prohlížeč jako důvěryhodný a po dobu 30 dnů přeskočit kód — nikdy ne heslo.',
    ],
    'backup_initiator_tracking' => [
        'title' => 'Sledování, kdo spustil každou zálohu',
        'description' => 'Zálohy nyní zaznamenávají, který uživatel je spustil. Ruční spuštění (z rozhraní nebo přes API) a zálohy celého stacku jsou přiřazeny přihlášenému uživateli, bezpečnostní záloha pořízená před obnovou na místě přebírá uživatele, který obnovu spustil, a naplánovaná spuštění zůstávají bez přiřazení. Iniciátor se zobrazuje v historii spuštění úlohy a v podrobnostech zálohy, je součástí oznámení o zálohách a je k dispozici jako nový token {{ user }} pro vlastní šablony oznámení.',
    ],
    'restore_history_on_job' => [
        'title' => 'Historie obnovení u záloh',
        'description' => 'Stránka každé zálohovací úlohy nyní rozděluje historii do dvou karet: „Historie běhu" zobrazuje zálohy úlohy a nová karta „Historie obnovení" zobrazuje každé obnovení provedené pro danou úlohu – se stavem, režimem, zdrojovým a cílovým svazkem, časem zahájení, dobou trvání a odkazem na úplné podrobnosti obnovení. Obě karty jsou nyní stránkované, takže dlouhá historie již není omezena na 50 řádků.',
    ],
    'restore_in_place_modes' => [
        'title' => 'Režimy obnovy na místě',
        'description' => 'Průvodce obnovou nyní umí obnovit zálohu přímo do jejího zdrojového Docker svazku. „Obnovit na místě" vymaže a nahradí svazek po opětovném napsání jeho názvu pro potvrzení; „Bezpečná obnova na místě" navíc během obnovy zastaví kontejnery používající svazek a po dokončení je restartuje. Výběr zálohy se nyní ve výchozím nastavení omezuje na archivy vybrané úlohy, přidává filtry podle názvu a data, označuje nejnovější archiv a tlačítko „Obnovit tuto zálohu" otevře průvodce přímo z běhu zálohy. Oba režimy obnovy na místě mohou volitelně před přepsáním zazálohovat aktuální obsah svazku; pokud tato bezpečnostní záloha selže, obnova se zruší.',
    ],
    'restore_notifications' => [
        'title' => 'Oznámení o obnovení',
        'description' => 'VolumeVault vás nyní upozorní, když obnovení začne, uspěje nebo selže, a využívá k tomu oznamovací kanály již nastavené pro zálohovací úlohu. Zprávy o spuštění a úspěchu se odesílají na kanály nastavené pro každé spuštění, zatímco selhání dorazí na všechny kanály. Problém s oznámením nikdy nepřeruší samotné obnovení.',
    ],
    'stack_bulk_backup' => [
        'title' => 'Záloha celého stacku najednou',
        'description' => 'Stránka Stacky nyní umožňuje zálohovat celý stack jedním kliknutím. Plně nakonfigurované stacky mají tlačítko "Spustit všechny úlohy", které zařadí spuštění pro každou úlohu; stacky s nepokrytými svazky mají dialog "Zálohovat stack", který pro každý svazek bez úlohy vytvoří denní (nebo vlastní) zálohovací úlohu a poté zařadí zálohu celého stacku. Stejná operace je dostupná i přes API (POST /stacks/backup).',
    ],
    'busybox_restore_tar_compat' => [
        'title' => 'Kompatibilni extrakce obnovy',
        'description' => 'Obnovy do noveho Docker volume uz nepredavaji volby tar dostupne jen v GNU tar a archiv se ted streamuje primo do obnovovaciho kontejneru, takze extrakce funguje s BusyBox tar i v kontejnerizovanych nasazenich, kde storage bezi v Docker volume.',
    ],
    'stable_stack_volume_search' => [
        'title' => 'Stabilni hledani stacku a volumes',
        'description' => 'Pri psani do hledani stacku nebo volumes zustane filtr aktivni misto toho, aby se po synchronizaci URL vratil do vychoziho stavu.',
    ],
    'backup_archive_name_templates' => [
        'title' => 'Vlastni nazvy zaloznich archivu',
        'description' => 'Zalozni ulohy ted mohou definovat sablonu nazvu archivu pomoci tokenu jako {name}, {source}, {id}, {year}, {month}, {day} a {time}. Existujici ulohy si ponechaji puvodni pojmenovani volumevault-source-run-id, dokud neni nastavena sablona, a formular upozorni, kdyz by sablona mohla prepsat starsi archivy.',
    ],
    'russian_translation_revisions' => [
        'title' => 'Vyladene ruske texty rozhrani',
        'description' => 'Ruske preklady rozhrani dostaly dalsi upravy formulaci pro lepsi konzistenci a citelnost. Dekujeme @artyomboyko za tento prekladatelsky prispevek.',
    ],
    'complete_i18n_coverage' => [
        'title' => 'Úplnější překlady rozhraní',
        'description' => 'Mnoho textů rozhraní, které se stále zobrazovaly anglicky – včetně stránek s API tokeny a uloženími instalace –, je nyní plně přeloženo. Všech devět jazyků bylo sjednoceno a chybějící překlady doplněny, takže neanglicky mluvící uživatelé již nevidí nepřeložené popisky, tlačítka a zprávy.',
    ],
    'reliable_run_logs' => [
        'title' => 'Spolehlivější protokoly běhů',
        'description' => 'Záznamy do protokolů záloh a obnov se nyní přidávají atomicky, takže souběžné zápisy (například obslužná rutina selhání úlohy, která se spustí během dokončování běhu) se již nemohou navzájem přepsat. Zkracování protokolů respektuje UTF-8, takže zkrácené protokoly zůstávají platné a nerozbíjejí zobrazení detailů běhu.',
    ],
    'stale_run_liveness_reconcile' => [
        'title' => 'Rychlejší obnova přerušených záloh',
        'description' => 'Běhy, které uvíznou po pádu, vypršení časového limitu nebo restartu workeru, se nyní obnovují mnohem rychleji. Sesouhlasení kontroluje, zda je zálohovací kontejner stále aktivní, místo čekání na pevné zpoždění: mrtvé běhy selžou během několika minut, zatímco skutečně dlouhé zálohy zůstanou nedotčené. Obnova také probíhá automaticky při startu kontejneru a restartuje aplikační kontejnery ponechané zastavené.',
    ],
    'local_destination_listing_cap' => [
        'title' => 'Omezené výpisy místních cílů',
        'description' => 'Výpis záloh u cíle na místním souborovém systému je nyní omezen na 1000 položek, stejně jako u ostatních úložných poskytovatelů, takže cíl s velmi velkým adresářem archivů již nenačítá celý strom do jediné odpovědi.',
    ],
    'per_job_schedule_timezone' => [
        'title' => 'Časové pásmo pro každou úlohu',
        'description' => 'Každá zálohovací úloha může nyní definovat vlastní časové pásmo, takže plán jako „denně ve 02:00“ běží ve 02:00 místního času namísto globálního časového pásma aplikace. Ponechte „Výchozí nastavení aplikace“ pro zachování předchozího chování.',
    ],
    'http_security_headers' => [
        'title' => 'Bezpečnostní hlavičky HTTP',
        'description' => 'Odpovědi nyní obsahují bezpečnostní hlavičky pro vícevrstvou ochranu (X-Frame-Options, X-Content-Type-Options a Referrer-Policy) a také HSTS při servírování přes HTTPS. Nasazení na prostém HTTP a v místní síti nejsou ovlivněna — žádný požadavek není nikdy nucen z HTTP na HTTPS.',
    ],
    'local_destination_path_error_feedback' => [
        'title' => 'Jasnější chyby cest u místních cílů',
        'description' => 'Při vytváření cíle v místním souborovém systému se chyby ověření cesty — například cesta blokovaná seznamem povolených cest hostitele — nyní zobrazují přímo ve formuláři, místo tichého návratu na stránku vytvoření.',
    ],
    'russian_translation_consistency' => [
        'title' => 'Vyladěné ruské překlady',
        'description' => 'Ruské texty rozhraní byly upraveny pro větší konzistenci a glosář pro ruské překladatele byl přesunut z dodávaných jazykových souborů do samostatné projektové dokumentace. Přibalené jazykové prostředky tak zůstávají čistší a glosář je stále k dispozici přispěvatelům. Díky @artyomboyko za tento překladatelský příspěvek.',
    ],
    'customizable_dashboard' => [
        'title' => 'Prizpusobitelny prehled',
        'description' => 'Nyni si muzete vybrat, ktere widgety prehledu se maji zobrazit a v jakem poradi. Kliknutim na "Prizpusobit" muzete skryt nebo zobrazit libovolnou statistickou kartu nebo sekci, pretazenim zmenite jejich poradi a kliknutim na "Hotovo" ulozite. Kazdy uzivatel ma vlastni rozlozeni a "Obnovit vychozi" obnovi puvodni usporadani.',
    ],
    'self_container_backup_guard' => [
        'title' => 'VolumeVault jiz behem zalohovani nezastavuje vlastni kontejner',
        'description' => 'Kdyz ma zalohovaci uloha zapnuto "zastavit kontejnery pred zalohou" a cili na svazek, ktery pripojuje i samotny kontejner VolumeVault, VolumeVault jiz nezastavuje vlastni kontejner - coz by prerusilo probihajici zalohu. Kontejner je automaticky rozpoznan podle nazvu hostitele (hostname) a cgroup; nastavte VOLUMEVAULT_CONTAINER_ID nebo VOLUMEVAULT_CONTAINER_NAME, pokud automaticka detekce neni spolehliva (vlastni hostname nebo sit hostitele).',
    ],
    'host_path_stop_containers' => [
        'title' => 'Zastaveni vybranych kontejneru u zaloh cesty na hostiteli',
        'description' => 'Zalohovaci ulohy typu cesta na hostiteli nyni mohou pred zalohou zastavit kontejnery a pote je znovu spustit, jak to jiz umely ulohy s Docker svazkem. Protoze cestu na hostiteli nelze automaticky priradit ke kontejnerum, vyberete je podle nazvu ve formulari ulohy. Vyber se uklada podle nazvu, takze prezije znovuvytvoreni kontejneru; kontejnery, ktere jiz neexistuji nebo jsou jiz zastavene, se preskoci a VolumeVault nikdy nezastavi vlastni kontejner.',
    ],
    'ssrf_destination_guard' => [
        'title' => 'Cilove destinace zaloh se soukromou IP jsou nyni chranene (SSRF)',
        'description' => 'VolumeVault nyni ve vychozim nastaveni odmita pripojeni k zalozni destinaci, jejiz hostitel se preklada na soukromou, smyckovou (loopback) nebo link-local adresu (vcetne cloudoveho metadatoveho koncoveho bodu 169.254.169.254). Tyka se to pouze destinaci se soukromou IP, jako je NAS v LAN nebo vlastni S3/MinIO - cloudove destinace dostupne pres verejnou URL nejsou dotceny. Naplanovane zalohy stale bezi, ale test destinace, obnoveni (vypis a stazeni) a upozorneni na kvotu uloziste jsou blokovany, dokud rozsah destinace neuvedete v VOLUMEVAULT_SSRF_ALLOWED_IPS (CIDR oddelene carkami, napr. 192.168.1.0/24). Notifikacni kanaly nejsou chranene.',
    ],
    'host_path_allowlist_fail_closed' => [
        'title' => 'Seznam povolenych cest hostitele je nyni fail-closed',
        'description' => 'VOLUMEVAULT_HOST_PATH_ALLOWLIST nyni ve vychozim nastaveni odmita: kdyz je prazdny, jsou zdroje zaloh podle cesty hostitele a mistni cile odmitnuty namisto povoleni libovolne cesty. Stejny seznam nyni chrani i mistni cile a cesty se pri behu znovu kontroluji, aby se zablokovala zamena symbolickych odkazu. Stavajici instalace, ktere se spolehaly na predchozi otevrene vychozi chovani, musi uvest sve cesty - spustte "php artisan volumevault:host-path-allowlist:audit" pro ziskani presne hodnoty k nastaveni.',
    ],
    'auth_rate_limiting' => [
        'title' => 'Prihlaseni a obnoveni hesla s omezenim rychlosti',
        'description' => 'Pozadavky na prihlaseni a obnoveni hesla jsou nyni omezeny na 5 pokusu za minutu, coz zpomaluje utoky hrubou silou na heslo administratora. Pri prekroceni limitu se vrati docasna odpoved "prilis mnoho pozadavku", ktera se po minute resetuje.',
    ],
    'restore_input_hardening' => [
        'title' => 'Prisnejsi overovani vstupu pro obnoveni a zalohovani',
        'description' => 'Zaloha vybrana pro obnoveni se nyni musi shodovat se seznamem cile, coz blokuje klice pro prochazeni cest jako "../../etc/passwd". Nazvy svazku Docker jsou omezeny na bezpecne znaky a extrakce pri obnoveni je omezena tak, aby podvrzeny archiv nemohl zapisovat mimo cilovy svazek.',
    ],
    'sftp_host_key_pinning' => [
        'title' => 'Pripnuti SSH klice hostitele pro cile SFTP',
        'description' => 'Cile SSH/SFTP nyni mohou pripnout klic hostitele serveru a blokovat tak utoky typu man-in-the-middle. Pomoci tlacitka "Nacist klic ze serveru" - nebo noveho endpointu POST /api/v1/destinations/host-key - duverujte predlozenemu klici, nebo vlozte klic hostitele ci otisk SHA256. Klic se overuje pred odeslanim jakychkoli prihlasovacich udaju, pro operace SFTP provadene aplikaci VolumeVault (test, vypis, obnoveni). Ponechani prazdne zachova predchozi chovani.',
    ],
    'api_token_expiration' => [
        'title' => 'Tokeny API nyni ve vychozim nastaveni vyprsi',
        'description' => 'Tokeny API nyni ve vychozim nastaveni vyprsi 60 dni po vytvoreni, coz omezuje dopad uniku tokenu. Stavajici starsi tokeny po aktualizaci prestanou fungovat a je nutne je znovu vytvorit. Nastavte SANCTUM_TOKEN_EXPIRATION (v minutach) pro zmenu doby platnosti, nebo null pro zachovani tokenu bez expirace. Expirace jednotliveho tokenu muze tuto dobu pouze zkratit, nikdy prodlouzit.',
    ],
    'alert_check_isolation' => [
        'title' => 'Odolnejsi kontroly upozorneni',
        'description' => 'Pravidlo upozorneni, ktere skonci chybou, jiz nebrani kontrole ostatnich pravidel. Kazde pravidlo se nyni vyhodnocuje samostatne a chyby se zaznamenavaji, takze jedna chybna kontrola jiz nemuze tise vypnout ostatni upozorneni.',
    ],
    'restore_volume_cleanup' => [
        'title' => 'Cistejsi opakovani po neuspesnem obnoveni',
        'description' => 'Kdyz obnoveni selze po vytvoreni ciloveho svazku, VolumeVault nyni castecne vytvoreny svazek odstrani, aby dalsi pokus zacal cisty a nebyl blokovan chybou "jiz existuje".',
    ],
    'schedule_drift_prevention' => [
        'title' => 'Spolehlivejsi planovani zaloh',
        'description' => 'Naplanovane zalohy jiz nevynechaji spusteni, kdyz se worker zpozdi. Dalsi spusteni se nyni ukotvi k planovanemu oknu misto k casu dokonceni predchoziho spusteni, takze pomale nebo opozdene spusteni jiz nemuze zpusobit posun rozvrhu.',
    ],
    'destination_usage_efficiency' => [
        'title' => 'Efektivnejsi vypocet vyuziti uloziste cile',
        'description' => 'Vyuziti uloziste cilu zaloh se nyni pocita prubeznym prochazenim objektu misto nacitani celeho seznamu do pameti a SFTP spojeni se po dokonceni vzdy uzavre. Cile s mnoha zalohami se meri spolehliveji, bez vycerpani pameti nebo ponechani otevrenych spojeni.',
    ],
    'run_log_integrity' => [
        'title' => 'Spolehlivejsi protokoly behu',
        'description' => 'Protokoly behu zaloh a obnoveni se nyni pripojuji atomicky, takze soubezne aktualizace - napriklad chybova zprava a upozorneni na restart kontejneru - se jiz vzajemne neprepisuji. Velikost protokolu je take omezena a zachovava nejnovejsi vystup misto neomezeneho rustu.',
    ],
    'stale_run_reconciliation' => [
        'title' => 'Automaticke obnoveni preruseny behu',
        'description' => 'Behy zalohovani a obnovy preruseny padem workeru, timeoutem nebo restartem jsou nyni automaticky oznaceny jako neuspesne, misto aby zustaly zaseknute, takze planovane zalohy bezi dal. Aplikacni kontejnery zastavene kvuli zaloze se take automaticky znovu spusti, pokud je pad nechal vypnute.',
    ],
    'advanced_alerting' => [
        'title' => 'Pokrocile upozornovani',
        'description' => 'VolumeVault muze sledovat zalozni ulohy a hlidat zastarale zalohy, opakovane selhani, dlouhotrvajici chybove stavy a neobvykle velikosti archivu.',
    ],
    'destination_storage_limit_alerts' => [
        'title' => 'Upozorneni na limit uloziste cile',
        'description' => 'Cile zaloh mohou nyni nastavit absolutni varovne a kriticke prahy uloziste s vlastnimi notifikacnimi kanaly.',
    ],
    'mobile_navigation_redesign' => [
        'title' => 'Vylepsena mobilni navigace',
        'description' => 'Mobilni hlavicka ted pouziva kompaktni tlacitko menu a strukturovany navigacni panel misto skladani vsech odkazu v hlavicce.',
    ],
    'keyboard_shortcuts' => [
        'title' => 'Klavesove zkratky',
        'description' => 'Na desktopu pouzijte Ctrl+K pro rychlou navigaci, zkratky s predponou g pro zobrazeni a / pro zamereni hledani v seznamech.',
    ],
    'in_app_update_summaries' => [
        'title' => 'Souhrny aktualizaci v aplikaci',
        'description' => 'VolumeVault ted muze uzivatelum ukazat, co se po aktualizaci aplikace zmenilo.',
    ],
    'available_update_checks' => [
        'title' => 'Kontroly dostupnych aktualizaci',
        'description' => 'VolumeVault ted muze upozornit, kdyz je dostupne novejsi vydani na GitHubu.',
    ],
    'backup_job_detail_deletion' => [
        'title' => 'Smazani ze stranky detailu ulohy',
        'description' => 'Zalozni ulohy lze ted smazat primo z jejich stranky detailu.',
    ],
    'per_job_notification_channels' => [
        'title' => 'Kanaly oznameni pro jednotlive ulohy',
        'description' => 'Zalozni ulohy ted mohou vybrat, ktere aktivni kanaly oznameni dostanou jejich vysledky.',
    ],
    'notification_defaults_migration' => [
        'title' => 'Migrace vychozich oznameni',
        'description' => 'Toto vydani pridava nastaveni oznameni k zaloznim uloham a sledovani vychoziho kanalu ke kanalum oznameni.',
    ],
    'host_path_backup_sources' => [
        'title' => 'Zdroje zaloh z cest hostitele',
        'description' => 'Admini mohou zalohovat vybrane adresare z Docker hostitele vedle Docker svazku.',
    ],
    'host_path_safety_controls' => [
        'title' => 'Bezpecnostni kontroly cest hostitele',
        'description' => 'Cesty hostitele jsou pripojeny pouze pro cteni a lze je omezit pomoci VOLUMEVAULT_HOST_PATH_ALLOWLIST.',
    ],
    'stack_backup_coverage' => [
        'title' => 'Pokryti zaloh podle stacku',
        'description' => 'Docker svazky jsou seskupeny podle Compose nebo Swarm stacku se stavy pokryti zaloh.',
    ],
    'backup_archive_metadata' => [
        'title' => 'Metadata archivu zalohy',
        'description' => 'Uspesne behy ted mohou zobrazit klice a velikosti archivu, pokud jsou metadata cile dostupna.',
    ],
    'trusted_proxy_support' => [
        'title' => 'Podpora duveryhodnych proxy',
        'description' => 'VolumeVault muze duverovat nastavenym reverznim proxy, aby generovane URL pouzivaly verejne HTTPS schema.',
    ],
    'cleaner_docker_volume_sync' => [
        'title' => 'Cistsi synchronizace Docker svazku',
        'description' => 'Synchronizace ted odstranuje zastarale chybejici zaznamy svazku, ktere uz nejsou odkazovane zaloznimi ulohami.',
    ],
    'list_search_and_filters' => [
        'title' => 'Vyhledavani a filtry v seznamech',
        'description' => 'Svazky a zalozni ulohy ziskaly vyhledavani, filtry a prohledavatelny vyber svazku.',
    ],
    'php_85_container_runtime' => [
        'title' => 'Runtime kontejneru PHP 8.5',
        'description' => 'Kontejner presel na runtime ServerSideUp PHP 8.5 se spravovanou frontou a planovacem.',
    ],
    'first_stable_release' => [
        'title' => 'Prvni stabilni vydani',
        'description' => 'VolumeVault byl spusten s planovanymi zalohami, bezpecnymi obnovami, sifrovanymi cili, oznamenimi, uzivateli, API tokeny a instalacnimi zalohami.',
    ],
    'pagination_with_user_preference' => [
        'title' => 'Strankovane seznamy s preferencemi na stranku',
        'description' => 'Vsechny pohledy seznamu nyni podporuji strankovani s konfigurovatelnym poctem polozek na stranku (10, 20, 50, 100 nebo Vse). Vychozi hodnotu nastavite v nastaveni profilu.',
    ],
    'dark_pagination_menu' => [
        'title' => 'Tmave menu strankovani',
        'description' => 'Vyber poctu polozek na stranku si po otevreni nyni zachova tmavy vzhled a lepsi kontrast ve strankovanych seznamech.',
    ],
    'filter_toolbar_action_buttons' => [
        'title' => 'Obnovena primarni tlacitka',
        'description' => 'Primarni akcni tlacitka ted sdileji stejny modre oramovany styl v cele aplikaci ve svetlem i tmavem rezimu.',
    ],
    'shareable_filter_urls' => [
        'title' => 'Sditelne URL s filtry',
        'description' => 'Filtry seznamu Svazku, Stacku, Zaloznich uloh a Upozorneni se nyni promitaji v URL, coz umoznuje primo kopirovat a sdilet filtrovane pohledy.',
    ],
    'safer_default_environment_settings' => [
        'title' => 'Bezpecnejsi vychozi nastaveni prostredi',
        'description' => '.env.example ted pro nova nasazeni standardne nastavuje APP_ENV=production a APP_DEBUG=false. Zaroven pridava pokyny pro SESSION_SECURE_COOKIE, aby bylo mozne u HTTPS nasazeni zapnout zabezpecene cookies bez nechteneho rozbiti ciste HTTP instalaci.',
    ],
    'trusted_proxy_host_hardening' => [
        'title' => 'Zpevneni hostu duveryhodne proxy',
        'description' => 'Zpracovani duveryhodne proxy ted ignoruje preposlane hlavicky hostu a prefixu a odkazy pro obnovu hesla se generuji z APP_URL, aby neslo vytvaret podvrzene odkazy.',
    ],
];
