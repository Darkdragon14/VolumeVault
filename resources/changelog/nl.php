<?php

return [
    'dependency_security_december_26_2026' => [
        'title' => 'Beveiligingsupdates voor PHP- en JavaScript-afhankelijkheden',
        'description' => 'phpseclib, League CommonMark, Egulias EmailValidator, Carbon, Nette Utils, Axios en de testafhankelijkheden parse5, glob, minimatch en ws zijn bijgewerkt. Maak de containers van de applicatie, de agents en eventuele afzonderlijk uitgerolde wachtrijwerkers en planners opnieuw aan met de bijgewerkte images. Behoud je gegevens en configuratie.',
    ],
    'php_security_december_2026' => [
        'title' => 'Beveiligingsupdates voor PHP en Composer',
        'description' => 'Maak de server en de CLI-agent opnieuw aan met hun eigen images met PHP 8.5.14 of hoger (behalve 8.6.0) en bijgewerkte afhankelijkheden. Behoud gegevens en configuratie.',
    ],
    'container_security_december_2026' => [
        'title' => 'Beveiligingsoplossingen voor containersysteempakketten en meldingen',
        'description' => 'Applicatie- en agentimages vereisen nu bijgewerkte BusyBox-, OpenSSL- en libxml2-pakketten. De applicatie bevat Shoutrrr 0.24.0 met gecorrigeerde Go-afhankelijkheden en strengere validatie van meldings-URL’s. Bouw en maak de applicatie, workers, scheduler en agents opnieuw aan met behoud van gegevens en configuratie; test daarna de meldingskanalen. De aparte Shoutrrr-image in Docker-modus blijft ongewijzigd. Actieve installaties worden niet automatisch bijgewerkt.',
    ],
    'dependency_security_december_2026' => [
        'title' => 'Beveiligingsoplossingen voor Laravel en minimatch',
        'description' => 'Laravel bijgewerkt naar 13.45.0 en minimatch naar 11.0.10 om uitputting van systeembronnen bij numerieke validatie en omzeiling van de matcher-cachebeveiliging te verhelpen. Maak applicatie- en agentcontainers opnieuw aan met opnieuw gebouwde images en behoud gegevens en configuratie. Afhankelijkheidsaudits controleren geen containerimages en werken actieve installaties niet automatisch bij.',
    ],
    'database_queue_backlog' => [
        'title' => 'Taken in de databasewachtrij mislukken niet meer voortijdig',
        'description' => 'Lokale back-ups, back-upgroepen en herstelacties blijven wachten zolang hun taak in de wachtrij staat, ook als de worker bezet is. Daadwerkelijk ontbrekende taken worden nog steeds opnieuw ingepland.',
    ],
    'symfony_security_november_25_2026' => [
        'title' => 'Symfony-beveiligingsupdates van 25 november',
        'description' => 'Symfony HttpKernel bijgewerkt naar 8.1.13 en Mailer en Routing naar 8.1.12 om vijf meldingen over gegenereerde URL’s en SMTP/TLS-beveiliging op te lossen. Composer- en npm-audits melden geen bekende kwetsbaarheden; containerimages vallen hier niet onder. Maak applicatie- en agentcontainers opnieuw aan met gecorrigeerde images en behoud gegevens en configuratie.',
    ],
    'dependency_refresh_november_2026' => [
        'title' => 'PHP- en JavaScript-afhankelijkheden bijgewerkt',
        'description' => 'Compatibele PHP- en JavaScript-afhankelijkheden bijgewerkt, waaronder Laravel 13.43.0 en Axios 1.21.1. Volledige Composer- en npm-audits melden op het moment van deze update geen bekende kwetsbaarheden; ze controleren geen containerimages en garanderen geen toekomstige veiligheid. Maak applicatie- en agentcontainers opnieuw aan met bijgewerkte images en behoud gegevens en configuratie. Actieve installaties worden niet automatisch bijgewerkt.',
    ],
    'php_runtime_security_november_2026' => [
        'title' => 'Beveiligingsupdate voor PHP',
        'description' => 'De images van de applicatie en agents vereisen nu PHP 8.5.13 of nieuwer om phpAfterShell en andere PHP-kwetsbaarheden te verhelpen. Maak alle VolumeVault-containers opnieuw aan met de bijgewerkte images en behoud hun gegevens en configuratie.',
    ],
    'php_dependency_security_november_2026' => [
        'title' => 'Beveiligingsupdates voor Laravel en phpseclib',
        'description' => 'Laravel bijgewerkt naar 13.42.0 en phpseclib naar 3.0.58 om uitvoerinjectie bij gelijktijdige taken en denial-of-service bij het lezen van versleutelde sleutels te verhelpen. Volledige Composer- en npm-audits melden op het moment van deze update geen bekende kwetsbaarheden. Containerimages vallen hier niet onder. Maak applicatie- en agentcontainers opnieuw aan met bijgewerkte images en behoud volumes en configuratie; draaiende installaties worden niet automatisch bijgewerkt.',
    ],
    'symfony_security_november_2026' => [
        'title' => 'Symfony-beveiligingsupdates',
        'description' => 'Vijf Symfony-componenten zijn bijgewerkt naar 8.1.11 om beveiligingsmeldingen over bestandspaden, HTTP-verzoeken en proxies, URL-routering en de YAML-parser te verhelpen. Maak applicatie- en agentcontainers opnieuw aan met bijgewerkte images en behoud opslag en configuratie. Afhankelijkheidsaudits dekken geen containerimages en werken actieve installaties niet automatisch bij.',
    ],
    'exact_backup_filenames' => [
        'title' => 'Optionele exacte back-upnamen',
        'description' => 'Back-uptaken kunnen een exacte naamsjabloon zonder het normale taak-/uitvoeringsvoorvoegsel gebruiken. Het unieke voorvoegsel blijft standaard en blijft altijd behouden bij veiligheidsback-ups. Tokenwaarden worden opgeschoond en namen ingekort; geldige letterlijke sjabloontekst blijft behouden. Exacte namen kunnen ook archieven van andere taken overschrijven. Bewaring vereist uitvoeringsgeschiedenis en geverifieerde bestemmings-/objectidentiteit; onbekende of dubbelzinnige objecten blijven behouden. Werk externe agents eerst bij.',
    ],
    'sftp_host_key_approval' => [
        'title' => 'Gevonden SFTP-hostsleutels expliciet goedkeuren',
        'description' => 'SSH/SFTP-eindpunten zonder vastgezette sleutel tonen automatisch een afzonderlijke kandidaat met TOFU-vingerafdruk. Vertrouw de gekozen sleutel pas na expliciet goedkeuren en opslaan; bestaande sleutels worden nooit stilzwijgend vervangen en mislukte detectie wordt niet op de achtergrond herhaald. Vergelijk vingerafdrukken via een onafhankelijk vertrouwd kanaal. Geavanceerde handmatige invoer blijft beschikbaar. De nieuwe goedkeurings-API voor opgeslagen bestemmingen controleert het eindpunt en de vorige vingerafdruk, slaat precies de ingediende sleutel op zonder nieuwe netwerkcontrole en registreert vingerafdrukken zonder inloggegevens.',
    ],
    'sftp_backup_host_verification' => [
        'title' => 'Vastgezette serveridentiteit vereist voor SFTP-back-ups',
        'description' => 'SFTP-bestemmingstests en back-upuploads vereisen nu een geldige vastgezette hostsleutel. VolumeVault geeft de publieke sleutel door aan Offen 2.50.1 of nieuwer. Voordat toepassingen worden gestopt, worden ontbrekende of ongeldige sleutels geweigerd, volledige publieke sleutels offline genormaliseerd en SHA256-pins via een niet-geauthenticeerde probe vergeleken met de opgeslagen vingerafdruk, zonder automatisch vertrouwen. Offen weigert elke afwijkende serveridentiteit tijdens het uploaden. OpenSSH-sleutels en alleen base64-sleutelgegevens worden ondersteund. Haal voor bestaande bestemmingen zonder vastgezette sleutel de serversleutel op, vergelijk de vingerafdruk via een onafhankelijk vertrouwd kanaal, sla op en test. Detectie alleen is vertrouwen bij het eerste contact. Vastgezette sleutels blijven optioneel voor lijsten en hersteldownloads.',
    ],
    'dependency_security_october_31_2026' => [
        'title' => 'Beveiligingsupdates voor JavaScript-afhankelijkheden',
        'description' => 'follow-redirects en de Vue-testafhankelijkheden glob en minimatch zijn bijgewerkt om waarschuwingen over het doorsturen van inloggegevens en denial-of-service te verhelpen. Volledige Composer- en npm-audits melden op het moment van deze update geen bekende kwetsbaarheden in de vergrendelde afhankelijkheden. Containerimages en actieve installaties vallen niet onder deze audits.',
    ],
    'agent_http_transport_compatibility' => [
        'title' => 'Agentverbindingen hersteld na updates van de HTTP-client',
        'description' => 'HTTP-transportopties hersteld die agentverbindingen na een afhankelijkheidsupdate konden blokkeren. Certificaat- en hostnaamverificatie en minimaal TLS 1.2 blijven verplicht. Werk het agentimage bij met behoud van het bestaande opslagvolume en de configuratie; opnieuw registreren is niet nodig.',
    ],
    'dependency_maintenance_october_2026' => [
        'title' => 'Applicatieafhankelijkheden bijgewerkt',
        'description' => 'PHP- en JavaScript-afhankelijkheden zijn bijgewerkt binnen compatibele versiebeperkingen, waaronder symfony/mime 8.1.10 om CVE-2026-45070 te verhelpen, een kwetsbaarheid voor e-mailheaderinjectie via MIME-parameternamen. Composer- en npm-audits melden op het moment van deze update geen bekende kwetsbaarheden in de vastgelegde afhankelijkheden. Dit controleert geen containerimages en werkt actieve installaties niet bij. Maak de applicatie- en agentcontainers opnieuw aan met bijgewerkte images en behoud de opslagvolumes en configuratie.',
    ],
    'php_security_container_rebuilds' => [
        'title' => 'Veilige PHP-basis voor containerimages',
        'description' => 'Builds van de applicatie en agents vereisen nu PHP 8.5.12 of nieuwer. De publicatie haalt actuele basisimages op en ondersteunt handmatige herbouw na beveiligingsupdates van de basisimages. Maak de applicatie- en agentcontainers opnieuw aan met gecorrigeerde VolumeVault-images; draaiende containers worden niet automatisch bijgewerkt.',
    ],
    'dependency_maintenance_refresh' => [
        'title' => 'Onderhoudsupdate van afhankelijkheden',
        'description' => 'De PHP- en JavaScript-afhankelijkheden zijn bijgewerkt binnen de bestaande versiebeperkingen. De audits van Composer en npm melden op het moment van deze update geen bekende kwetsbaarheden in de vastgelegde versies.',
    ],
    'global_environment_navigation' => [
        'title' => 'Compacte navigatie met een globale omgevingskiezer',
        'description' => 'De responsieve kop op één regel bevat een omgevingskiezer in themastijl naast het logo, een Back-ups-menu voor taken en groepen en een meldingsbel met teller naast de compacte accountavatar. Een host of alle omgevingen kiezen slaat de voorkeur op in de serversessie via een native HTTP-POST met CSRF-beveiliging, gevolgd door een 303-omleiding en volledig herladen van het dashboard. Normale navigatie blijft Inertia gebruiken; Terug/Vooruit en BFCache-herstel vernieuwen vanaf de server in plaats van verouderde SPA-status te gebruiken. Niet-opgeslagen formulierwijzigingen vereisen bevestiging vóór het wisselen: annuleren behoudt het concept zonder POST; doorgaan verwijdert het en opent het dashboard, zonder conceptoverdracht. De URL-parameter docker_host_id filtert alleen het huidige verzoek en slaat nooit de voorkeur op; alleen de POST vanuit de kop slaat die op. Expliciete bron-/doelkeuzes veranderen nooit impliciet; de API blijft stateloos. Native Laravel-sessievergrendeling voorkomt dat oudere sessiegegevens de keuze overschrijven. Gebruik serversessies en een cache met atomaire vergrendeling (standaard database, of file/redis); sessies alleen in cookies worden niet ondersteund. De vergrendeling geldt maximaal 300 seconden en wordt bij het afronden van het verzoek vrijgegeven; de normale wachttijd is 10 seconden.',
    ],
    'native_tailwind_styles' => [
        'title' => 'Native Tailwind 4-stijlen',
        'description' => 'De interface gebruikt nu native Tailwind 4-utilities en expliciete lichte/donkere kleuren in plaats van Tailwind 3-compatibiliteitsregels, met bijgewerkte formulierafstanden en toegankelijke focusstijlen.',
    ],
    'consistent_page_background' => [
        'title' => 'Gelijke achtergronden op alle pagina’s',
        'description' => 'De gedeelde achtergrond blijft nu gelijk bij het wisselen van pagina en tijdens het scrollen, ongeacht de inhoudshoogte, in zowel het lichte als het donkere thema.',
    ],
    'dependency_security_updates' => [
        'title' => 'Beveiligingsupdates voor afhankelijkheden',
        'description' => 'PHP- en JavaScript-afhankelijkheden zijn bijgewerkt om bekende kwetsbaarheden te verhelpen. Na de upgrade naar Tailwind CSS 4 vereist de interface Safari 16.4+, Chrome 111+ of Firefox 128+.',
    ],
    'container_image_publication_recovery' => [
        'title' => 'Publicatie van containerimages hersteld',
        'description' => 'De serviceregistratie voor het bijgewerkte S6-basisimage is gecorrigeerd, zodat containerimages kunnen worden gebouwd en wachtrijworkers, de planner en de TLS-service voor agents correct starten.',
    ],
    'agent_outage_recovery' => [
        'title' => 'Herstel na uitval van agents',
        'description' => 'Vastgelopen externe bewerkingen mislukken na een instelbare termijn of intrekking/herinschrijving van de agent en geven ongebruikte relaycapaciteit vrij zonder werk opnieuw uit te voeren. Externe opruiming blijft beschermd. Een instelbare melding voor offline agents is standaard ingeschakeld.',
    ],
    'count_based_backup_retention' => [
        'title' => 'Werkende retentie op back-upaantal',
        'description' => 'Na een geslaagde back-up verwijdert VolumeVault de oudste archieven boven de bewaarlimiet van de taak. Nieuwe archieven worden per taak geïdentificeerd om gedeelde bestemmingen te beschermen; oudere archieven zonder identificatie blijven behouden. De inloggegevens moeten het weergeven en verwijderen van archieven toestaan. Werk externe agents bij om deze functie te gebruiken.',
    ],
    'agent_transport_isolation' => [
        'title' => 'Geïsoleerd TLS-transport voor agents',
        'description' => 'Met ingeschakelde agents biedt poort 8080 de webinterface en openbare API aan, maar weigert /agent/v1 en alle onderliggende paden. De TLS-listener op poort 8443 bedient alleen /agent/v1/*; alle andere paden, inclusief gezondheidscontroles en statische bestanden, geven 404 terug. Andere hostpoorttoewijzingen blijven ondersteund. Gebruik directe TLS of TCP-passthrough en beperk toegang tot de agentpoort tot IP-adressen of netwerken van Docker-hosts als extra beveiligingslaag.',
    ],
    'public_api_health' => [
        'title' => 'Openbare API-beschikbaarheidscontrole',
        'description' => 'Controleer de HTTP-beschikbaarheid van de applicatie via het openbare endpoint /api/v1/health, gedocumenteerd in OpenAPI. Docker, workers en back-upbestemmingen worden niet gecontroleerd; /up blijft beschikbaar.',
    ],
    'api_token_display_after_creation' => [
        'title' => 'Nieuwe API-tokens worden na aanmaak getoond',
        'description' => 'Het nieuwe API-token verschijnt meteen, zodat je het kunt kopiëren voordat je de pagina verlaat.',
    ],
    'remote_agent_execution' => [
        'title' => 'Back-ups van meerdere hosts met agents',
        'description' => 'Beheer back-ups en herstel van meerdere Docker-hosts vanuit één interface, met groepen, stacks, labels en bestemmingen. Kies de hybride modus om lokaal te blijven uitvoeren of de orchestratormodus zonder toegang tot de lokale Docker.',
    ],
    'cross_host_archive_relay' => [
        'title' => 'Een lokaal archief op een andere host herstellen',
        'description' => 'Herstel lokaal opgeslagen back-ups naar een nieuw volume op een andere host via een versleutelde overdracht door de orchestrator. Het oorspronkelijke archief blijft behouden.',
    ],
    'restore_volume_ownership' => [
        'title' => 'Bescherming van volumes tijdens herstel',
        'description' => 'Het herstelproces controleert of het nieuwe volume erbij hoort voordat het erin schrijft. Bij een fout blijft het doelvolume behouden voor inspectie en eventuele handmatige verwijdering.',
    ],
    'dropbox_safety_backup_validation' => [
        'title' => 'Niet-ondersteunde Dropbox-veiligheidsback-ups vooraf weigeren',
        'description' => 'Herstel op dezelfde locatie weigert nu een aangevraagde veiligheidsback-up vóór het inplannen als de huidige taakbestemming Dropbox is. Het formulier legt de beperking uit en behoudt je keuze totdat je die expliciet wijzigt.',
    ],
    'dropbox_restore_identity_and_archive_ordering' => [
        'title' => 'Veiliger Dropbox-herstel en gecorrigeerde archiefvolgorde',
        'description' => 'Offen-uploads leveren VolumeVault geen verifieerbare exacte Dropbox-bestands-ID. Asynchrone metadataverwerking bepaalt de identiteit nooit op basis van de bestandsnaam, omdat het bestand vervangen kan zijn. Ook nieuwe geslaagde Dropbox-back-ups zonder bewezen bestands-ID blijven onverifieerbaar voor herstel vanuit de uitvoeringsgeschiedenis. Archieven op Docker-volumebestemmingen worden nu correct met de nieuwste eerst weergegeven.',
    ],
    'secure_local_archive_reads' => [
        'title' => 'Veiliger lezen van lokale archieven',
        'description' => 'Downloads van lokale archieven voor herstelacties zetten nu de archiefhoofdmap vast, weigeren het volgen van symbolische koppelingen en publiceren volledige bestanden atomair zonder bestaande doelen bij een fout te verwijderen.',
    ],
    'durable_queued_run_dispatch' => [
        'title' => 'Betrouwbare verzending van wachtrijtaken',
        'description' => 'Back-ups, herstelacties en back-upgroepen in de wachtrij gebruiken nu een persistente verzendlease en worden automatisch opnieuw verzonden als de eerste overdracht verloren gaat, zonder een uitvoering te dupliceren die al door een worker is geclaimd. Een asynchrone wachtrijverbinding is vereist; het sync-stuurprogramma wordt geweigerd omdat het taken die op een vergrendeling wachten niet duurzaam opnieuw in de wachtrij kan plaatsen.',
    ],
    'durable_terminal_notifications' => [
        'title' => 'Betrouwbare eindmeldingen',
        'description' => 'Eindmeldingen voor back-ups, herstelacties en back-upgroepen worden nu per kanaal opnieuw geprobeerd, zodat tijdelijke fouten geen resultaat meer verloren laten gaan.',
    ],
    'backup_run_snapshots' => [
        'title' => 'Betrouwbare back-upgeschiedenis',
        'description' => 'Back-upruns bewaren nu hun oorspronkelijke bron, bestemming en archiefnaam, zodat uitvoering, metadata, volumegeschiedenis en herstel vanuit historische runs correct blijven nadat een taak is gewijzigd.',
    ],
    'backup_job_sorting' => [
        'title' => 'Sorteerbare back-uptaken',
        'description' => 'Back-uptaken kunnen nu in beide richtingen worden gesorteerd op naam, volgende geplande uitvoering of laatste uitvoering. De sortering geldt voor de volledige gepagineerde lijst, blijft in de URL staan en is ook beschikbaar via de API.',
    ],
    'backup_run_live_updates' => [
        'title' => 'Live-updates voor back-ups',
        'description' => 'Detailpagina’s van back-upruns worden nu automatisch bijgewerkt zolang ze open blijven. Status, timing, fouten, logboeken en archiefgegevens blijven zo actueel zonder de pagina handmatig te vernieuwen.',
    ],
    'ssh_private_key_backup_fix' => [
        'title' => 'SFTP-back-ups met privesleutels',
        'description' => 'SFTP-back-ups kunnen zich nu zonder wachtwoord aanmelden met een geuploade SSH-privesleutel. VolumeVault kopieert de sleutel veilig naar de tijdelijke Offen-back-upcontainer en verwijdert deze na afloop.',
    ],
    'ssh_destination_update_fix' => [
        'title' => 'Betrouwbare updates van SFTP-bestemmingen',
        'description' => 'Bestaande SFTP-bestemmingen kunnen nu worden bijgewerkt wanneer hun SSH-host een hostnaam of IP-adres is. Validatiefouten voor SFTP-instellingen en aanmeldgegevens worden ook naast de betreffende velden weergegeven.',
    ],
    'docker_tcp_backup_network' => [
        'title' => 'Docker TCP-proxynetwerk voor back-ups',
        'description' => 'Back-ups kunnen nu een Docker TCP-socketproxy bereiken via de servicenaam op het Docker-netwerk. Stel VOLUMEVAULT_DOCKER_NETWORK in op het door de engine zichtbare gebruikersnetwerk; VolumeVault koppelt de tijdelijke Offen-back-upcontainers eraan.',
    ],
    'docker_label_backups' => [
        'title' => 'Docker label managed backups',
        'description' => 'Running containers can now declare scheduled volume backups through Docker labels. Administrators configure trusted defaults in VolumeVault, while generated jobs stay read-only and are safely disabled when their declaration disappears or conflicts.',
    ],
    'docker_tcp_endpoint' => [
        'title' => 'Ondersteuning voor Docker-TCP-endpoints',
        'description' => 'VolumeVault kan nu via DOCKER_HOST=tcp://host:poort een Docker-TCP-endpoint gebruiken, zoals een socketproxy voor dezelfde Docker-engine. Docker-opdrachten en tijdelijke Offen-back-upcontainers gebruiken het ingestelde endpoint. Externe Docker-hosts worden niet ondersteund; TCP-toegang is gelijkwaardig aan root-toegang en moet tot een vertrouwd privénetwerk worden beperkt.',
    ],
    'orphaned_backup_recovery' => [
        'title' => 'Betrouwbaar herstel van onderbroken back-ups',
        'description' => 'VolumeVault detecteert nu verweesde back-upcontainers na een herstart, stopt ze veilig, markeert hun uitvoeringen en bovenliggende groepen als mislukt, geeft vergrendelingen vrij en herstart achtergebleven applicatiecontainers. Back-uptaken en groepen blijven na deze fout niet langer onbeperkt geblokkeerd.',
    ],
    'backup_group_detail_page' => [
        'title' => 'Detailpagina voor back-upgroepen',
        'description' => 'Back-upgroepen hebben nu een alleen-lezen detailpagina, beschikbaar voor elke gebruiker, die de planning van de groep, de leden, de samengevoegde uitvoeringsgeschiedenis en de grootte van de laatste geslaagde back-up toont. Een groep openen vanuit de lijst, vanuit de dashboardwidget met groepen met fouten of via de terug-naar-groep-link van een groepsuitvoering leidt nu naar deze pagina in plaats van het bewerkingsformulier dat alleen voor beheerders is. Beheerders houden daar de acties uitvoeren, pauzeren, hervatten, bewerken en verwijderen, en de uitvoeringsgeschiedenis van de groep is naar deze pagina verplaatst vanuit het bewerkingsformulier, dat nu een puur formulier is.',
    ],
    'mobile_header_actions' => [
        'title' => 'Strakkere mobiele headeracties',
        'description' => 'Dashboardaanpassing en aanmaakacties op lijstpagina\'s gebruiken op mobiel nu compacte pictogramknoppen naast de paginatitel, terwijl de volledige tekstknoppen op grotere schermen behouden blijven.',
    ],
    'group_backup_size_reporting' => [
        'title' => 'Groottereportage van groepsback-ups',
        'description' => 'Groepsback-upuitvoeringen rapporteren nu de totale grootte van de archieven van hun leden. Een nieuwe optionele dashboardwidget, "Grootte laatste geslaagde groepsback-up", kan worden ingeschakeld via het paneel Aanpassen van het dashboard, en de geaggregeerde grootte verschijnt ook bij recente groepsuitvoeringen en in de uitvoeringsgeschiedenis van elke groep. Via de API tonen groepsuitvoeringen total_backup_size_bytes en het dashboard voegt een statistiek last_successful_group_backup_size toe. Groottes kunnen met een korte vertraging na afloop van een uitvoering verschijnen, omdat de grootte van elk lidarchief asynchroon wordt vastgelegd.',
    ],
    'inclusive_backup_filter' => [
        'title' => 'Back-upfiltering op basis van insluiten',
        'description' => 'Back-uptaken kunnen nu alleen de door jou opgegeven mappen of bestanden behouden in plaats van alleen sommige uit te sluiten. Kies "Alleen opnemen" in het taakformulier en voer een door komma\'s gescheiden lijst met paden in, relatief ten opzichte van de hoofdmap van de back-upbron (bijvoorbeeld "Backups, config/app.conf"); al het andere wordt overgeslagen, waardoor de archieven klein blijven. De geavanceerde regex-uitsluitmodus blijft beschikbaar en taken met alleen insluiten kunnen ook via de API worden aangemaakt.',
    ],
    'grouped_backup_jobs' => [
        'title' => 'Gegroepeerde back-uptaken',
        'description' => 'Maak een back-up van meerdere volumes als één geplande bewerking: een back-upgroep bezit het schema en de meldingen, en taken worden eraan gekoppeld via het back-uptaakformulier. De groep verstuurt één startmelding en één succes-/foutmelding voor al zijn volumes — ideaal voor één dead man\'s switch-monitor — en je kunt kiezen of een mislukt volume de uitvoering stopt of dat de groep doorgaat en de fout alsnog meldt. Back-upgroepen zijn ook beschikbaar via de API.',
    ],
    'user_date_format_preference' => [
        'title' => 'Datumformaat per gebruiker',
        'description' => 'Elke gebruiker kan nu in het profiel kiezen welke regionale notatie wordt gebruikt om datums weer te geven. Zo kan de interface Engels blijven terwijl datums overschakelen van de Amerikaanse maand/dag-volgorde naar de Australische of Britse dag/maand-volgorde. De applicatietijdzone bepaalt nog steeds welke lokale tijd wordt getoond.',
    ],
    'trusted_2fa_device_password_revocation' => [
        'title' => 'Betrouwbare 2FA-apparaten ingetrokken bij wachtwoordwijzigingen',
        'description' => 'Het wijzigen of resetten van het wachtwoord van een gebruiker trekt nu diens betrouwbare 2FA-apparaten in. Bestaande records van betrouwbare apparaten worden tijdens de update verwijderd, zodat browsers opnieuw de 2FA-uitdaging moeten doorlopen voordat ze opnieuw vertrouwd kunnen worden.',
    ],
    'installation_save_two_factor_reencryption' => [
        'title' => '2FA-geheimen opnieuw versleuteld bij installatie-import',
        'description' => 'Import van installatiesaves versleutelt nu TOTP-geheimen en herstelcodes van gebruikers opnieuw met de APP_KEY van de nieuwe instantie, net als bestemmingen en meldingen, en voorkomt 2FA-lockouts na migratie.',
    ],
    'docker_volume_destinations' => [
        'title' => 'Docker-volumebestemmingen',
        'description' => 'Een nieuwe bestemming ‘Docker-volume’ maakt back-ups naar een benoemd Docker-volume — elke driver, inclusief NFS of andere netwerkshares. Declareer het volume in je Compose-bestand en VolumeVault koppelt het op naam aan de tijdelijke back-upcontainer, zodat back-ups, herstelacties, lijstweergave en opslaggebruik werken zonder een hostpad met VolumeVault te delen. Als het volume niet meer bestaat, mislukt de bestemming met een duidelijke fout in plaats van stilletjes naar een leeg, nieuw aangemaakt volume te schrijven.',
    ],
    'webhook_notifications' => [
        'title' => 'Webhook-meldingen',
        'description' => 'Een nieuw meldingskanaal ‘Webhook’ roept je eigen URL\'s aan bij back-up- en herstelgebeurtenissen. Stel voor elke actie — start, succes en fout — een andere URL in; VolumeVault roept de bijbehorende aan wanneer een back-up of herstelactie start, slaagt of mislukt. Vul een willekeurige selectie in; zet het kanaalniveau op ‘Elke back-up en herstelactie’ om ook de start- en succes-URL\'s te versturen. Zo integreer je eenvoudig met monitoring- en dodemansknop-diensten. Meldingskanalen kunnen nu ook via de API worden bijgewerkt.',
    ],
    'backup_start_notifications' => [
        'title' => 'Meldingen bij start van back-up',
        'description' => 'Back-ups sturen nu ook een melding wanneer een run start, niet alleen wanneer die klaar is — net als herstelacties al deden. Startmeldingen gaan naar kanalen die elke run ontvangen; kanalen met alleen fouten blijven ongewijzigd. Monitoringdiensten kunnen zo meten hoe lang een back-up duurt.',
    ],
    'unencrypted_smtp_notifications' => [
        'title' => 'Ondersteuning voor onversleutelde SMTP-servers',
        'description' => 'SMTP-meldingskanalen kunnen nu ook bezorgen bij servers die geen versleuteling gebruiken. Een nieuwe optie "SMTP-server is onversleuteld" in het meldingsformulier schakelt TLS en STARTTLS uit, zodat VolumeVault een vertrouwde lokale SMTP-relay kan bereiken die de verbinding anders zou weigeren met een "unencrypted connection"-fout. Versleutelde bezorging blijft de standaard en verandert niet.',
    ],
    'optional_two_factor_auth' => [
        'title' => 'Optionele tweefactorauthenticatie',
        'description' => 'Je kunt je account nu beveiligen met optionele tweefactorauthenticatie op basis van een tijdgebonden eenmalig wachtwoord (TOTP). Schakel het in vanuit je profiel door een QR-code te scannen met een authenticator-app zoals Google Authenticator of Authy en te bevestigen met een gegenereerde code. Zodra het is ingeschakeld, wordt bij het inloggen direct na je wachtwoord om een zescijferige code gevraagd. Er wordt een set eenmalige herstelcodes verstrekt voor het geval je de toegang tot je authenticator-app verliest, en beheerders kunnen de tweefactorauthenticatie van elke gebruiker opnieuw instellen via de pagina Gebruikers. Op het codescherm kun je een browser ook als vertrouwd markeren om 30 dagen lang de code — nooit je wachtwoord — over te slaan.',
    ],
    'backup_initiator_tracking' => [
        'title' => 'Bijhouden wie elke back-up heeft gestart',
        'description' => 'Back-ups registreren nu welke gebruiker ze heeft gestart. Handmatige uitvoeringen (via de interface of de API) en back-ups van een volledige stack worden toegewezen aan de aangemelde gebruiker, de veiligheidsback-up die vóór een in-place herstel wordt gemaakt erft de gebruiker die het herstel heeft gestart, en geplande uitvoeringen blijven zonder toewijzing. De initiator verschijnt in de uitvoeringsgeschiedenis van de taak en in de back-updetails, wordt opgenomen in back-upmeldingen en is beschikbaar als nieuw {{ user }}-token voor aangepaste meldingssjablonen.',
    ],
    'restore_history_on_job' => [
        'title' => 'Herstelgeschiedenis bij back-uptaken',
        'description' => 'De pagina van elke back-uptaak splitst de geschiedenis nu op in twee tabbladen: "Runhistorie" toont de back-ups van de taak en een nieuw tabblad "Herstelgeschiedenis" toont elke herstelactie die voor die taak is uitgevoerd — met status, modus, bron- en doelvolume, starttijd, duur en een link naar de volledige herstelgegevens. Beide tabbladen zijn nu gepagineerd, zodat lange geschiedenissen niet langer beperkt zijn tot 50 rijen.',
    ],
    'restore_in_place_modes' => [
        'title' => 'Modi voor herstel ter plekke',
        'description' => 'De herstelwizard kan een back-up nu rechtstreeks terugzetten in het Docker-bronvolume. „Ter plekke herstellen" wist en vervangt het volume nadat je de naam ter bevestiging opnieuw typt; „Veilig herstel ter plekke" stopt daarnaast de containers die het volume gebruiken tijdens het herstel en start ze daarna opnieuw. De back-upkiezer toont nu standaard de archieven van de geselecteerde taak, voegt filters op naam en datum toe, markeert het nieuwste archief en een knop „Deze back-up herstellen" opent de wizard rechtstreeks vanuit een back-uprun. Beide ter-plekke-modi kunnen optioneel een back-up maken van de huidige inhoud van het volume voordat het wordt overschreven; het herstel wordt afgebroken als die veiligheidsback-up mislukt.',
    ],
    'restore_notifications' => [
        'title' => 'Herstelmeldingen',
        'description' => 'VolumeVault stuurt nu een melding wanneer een herstel start, slaagt of mislukt, met hergebruik van de meldingskanalen die al voor de back-uptaak zijn ingesteld. Start- en succesberichten gaan naar kanalen die elke uitvoering ontvangen, terwijl mislukkingen alle kanalen bereiken. Een meldingsprobleem onderbreekt het herstel zelf nooit.',
    ],
    'stack_bulk_backup' => [
        'title' => 'Een hele stack in één keer back-uppen',
        'description' => 'De Stacks-pagina kan nu een hele stack met één klik back-uppen. Volledig geconfigureerde stacks krijgen een knop "Alle taken uitvoeren" die voor elke taak een back-up in de wachtrij plaatst; stacks met niet-gedekte volumes krijgen een venster "Stack back-uppen" dat voor elk volume zonder taak een dagelijkse (of aangepaste) backuptaak aanmaakt en daarna een back-up voor de hele stack in de wachtrij plaatst. Dezelfde bewerking is beschikbaar via de API (POST /stacks/backup).',
    ],
    'busybox_restore_tar_compat' => [
        'title' => 'Compatibele restore-extractie',
        'description' => 'Herstelacties naar een nieuw Docker-volume geven geen GNU-only tar-opties meer door en streamen het archief nu naar de restore-container, zodat extractie werkt met BusyBox-tar en met containerdeployments waarvan de opslag in een Docker-volume staat.',
    ],
    'stable_stack_volume_search' => [
        'title' => 'Stabiele stack- en volumezoekfunctie',
        'description' => 'Typen in de zoekfunctie voor stacks of volumes houdt het filter nu actief in plaats van terug te vallen naar de standaardtoestand nadat de URL is gesynchroniseerd.',
    ],
    'backup_archive_name_templates' => [
        'title' => 'Aangepaste namen voor back-uparchieven',
        'description' => 'Back-uptaken kunnen nu een sjabloon voor archiefnamen gebruiken met tokens zoals {name}, {source}, {id}, {year}, {month}, {day} en {time}. Bestaande taken behouden de vorige naamgeving volumevault-source-run-id totdat een sjabloon is ingesteld, en het formulier waarschuwt wanneer een sjabloon eerdere archieven kan overschrijven.',
    ],
    'russian_translation_revisions' => [
        'title' => 'Verfijnde Russische interfacetext',
        'description' => 'De Russische interfacevertalingen kregen extra tekstcorrecties voor betere consistentie en leesbaarheid. Dank aan @artyomboyko voor deze vertaalbijdrage.',
    ],
    'complete_i18n_coverage' => [
        'title' => 'Vollediger vertaalde interface',
        'description' => 'Veel interfaceteksten die nog in het Engels werden weergegeven – waaronder de pagina\'s voor API-tokens en installatieback-ups – zijn nu volledig vertaald. Alle negen talen zijn gesynchroniseerd en ontbrekende vertalingen aangevuld, zodat niet-Engelstalige gebruikers geen onvertaalde labels, knoppen en berichten meer zien.',
    ],
    'reliable_run_logs' => [
        'title' => 'Betrouwbaardere uitvoeringslogboeken',
        'description' => 'Logboeken van back-ups en herstelacties worden nu atomair toegevoegd, zodat gelijktijdige schrijfacties (bijvoorbeeld de mislukt-handler van een taak die afgaat terwijl een uitvoering eindigt) elkaar niet meer kunnen overschrijven. Het inkorten van logboeken is bovendien UTF-8-bewust, zodat ingekorte logboeken geldig blijven en de detailweergave van de uitvoering niet meer breken.',
    ],
    'stale_run_liveness_reconcile' => [
        'title' => 'Sneller herstel van onderbroken back-ups',
        'description' => 'Uitvoeringen die vastlopen na een crash, time-out of herstart van de worker worden nu veel sneller hersteld. De reconciler controleert of de back-upcontainer nog actief is in plaats van een vaste vertraging af te wachten: dode uitvoeringen mislukken binnen minuten, terwijl echt lange back-ups ongemoeid blijven. Het herstel draait ook automatisch bij het opstarten van de container en herstart applicatiecontainers die gestopt zijn achtergelaten.',
    ],
    'local_destination_listing_cap' => [
        'title' => 'Begrensde lijsten van lokale bestemmingen',
        'description' => 'Het opsommen van back-ups op een lokale bestandssysteembestemming is nu beperkt tot 1000 items, net als bij de andere opslagproviders, zodat een bestemming met een zeer grote archiefmap niet langer de hele boom in één antwoord laadt.',
    ],
    'per_job_schedule_timezone' => [
        'title' => 'Tijdzone per taak',
        'description' => 'Elke back-uptaak kan nu een eigen tijdzone instellen, zodat een schema als "dagelijks om 02:00" om 02:00 lokale tijd draait in plaats van in de globale applicatietijdzone. Laat het op "Standaard van applicatie" staan om het vorige gedrag te behouden.',
    ],
    'http_security_headers' => [
        'title' => 'HTTP-beveiligingsheaders',
        'description' => 'Antwoorden bevatten nu beveiligingsheaders voor verdediging in de diepte (X-Frame-Options, X-Content-Type-Options en Referrer-Policy), plus HSTS bij levering via HTTPS. Implementaties met gewone HTTP en op een LAN worden niet beïnvloed — geen enkel verzoek wordt ooit van HTTP naar HTTPS gedwongen.',
    ],
    'local_destination_path_error_feedback' => [
        'title' => 'Duidelijkere padfouten voor lokale bestemmingen',
        'description' => 'Bij het aanmaken van een lokale bestandssysteembestemming worden padvalidatiefouten — zoals een pad dat door de host-pad-allowlist wordt geblokkeerd — nu rechtstreeks in het formulier getoond, in plaats van stilletjes terug te keren naar de aanmaakpagina.',
    ],
    'russian_translation_consistency' => [
        'title' => 'Bijgewerkte Russische vertalingen',
        'description' => 'De Russische interface-teksten zijn bijgewerkt voor meer consistentie, en de Russische vertalerswoordenlijst is uit de meegeleverde taalbestanden verplaatst naar aparte projectdocumentatie. Daardoor blijven de meegeleverde taalresources schoner, terwijl de woordenlijst beschikbaar blijft voor bijdragers. Dank aan @artyomboyko voor deze vertaalbijdrage.',
    ],
    'customizable_dashboard' => [
        'title' => 'Aanpasbaar dashboard',
        'description' => 'U kunt nu kiezen welke dashboardwidgets worden weergegeven en in welke volgorde. Klik op "Aanpassen" om een statistiekkaart of sectie te verbergen of te tonen, sleep ze om de volgorde te wijzigen en klik daarna op "Klaar" om op te slaan. Elke gebruiker behoudt zijn eigen indeling, en "Standaardwaarden herstellen" zet de oorspronkelijke indeling terug.',
    ],
    'self_container_backup_guard' => [
        'title' => 'VolumeVault stopt zijn eigen container niet meer tijdens een back-up',
        'description' => 'Wanneer een back-uptaak "containers stoppen voor back-up" heeft ingeschakeld en gericht is op een volume dat de VolumeVault-container zelf ook koppelt, stopt VolumeVault zijn eigen container niet langer - wat de lopende back-up zou hebben afgebroken. De container wordt automatisch gedetecteerd via zijn hostnaam en cgroup; stel VOLUMEVAULT_CONTAINER_ID of VOLUMEVAULT_CONTAINER_NAME in als automatische detectie onbetrouwbaar is (aangepaste hostnaam of host-netwerk).',
    ],
    'host_path_stop_containers' => [
        'title' => 'Geselecteerde containers stoppen bij back-ups van host-pad',
        'description' => 'Back-uptaken van het type host-pad kunnen nu containers stoppen voor de back-up en ze daarna opnieuw starten, zoals Docker-volumetaken al konden. Omdat een host-pad niet automatisch aan containers kan worden gekoppeld, kies je ze op naam in het taakformulier. De selectie wordt op naam opgeslagen en overleeft zo het opnieuw aanmaken van containers; containers die niet meer bestaan of al gestopt zijn, worden overgeslagen, en VolumeVault stopt nooit zijn eigen container.',
    ],
    'ssrf_destination_guard' => [
        'title' => 'Back-upbestemmingen met een prive-IP zijn nu beveiligd (SSRF)',
        'description' => 'VolumeVault weigert nu standaard verbinding te maken met een back-upbestemming waarvan de host wordt herleid naar een prive-, loopback- of link-local-adres (inclusief het cloud-metadata-eindpunt 169.254.169.254). Dit betreft alleen bestemmingen met een prive-IP, zoals een NAS in het LAN of een zelf-gehoste S3/MinIO - cloudbestemmingen via een openbare URL worden niet beinvloed. Geplande back-ups blijven draaien, maar de bestemmingstest, het herstel (lijst en download) en de waarschuwing voor het opslagquotum worden geblokkeerd totdat u het bereik van de bestemming opgeeft in VOLUMEVAULT_SSRF_ALLOWED_IPS (door komma\'s gescheiden CIDR-reeksen, bijv. 192.168.1.0/24). Notificatiekanalen worden niet beveiligd.',
    ],
    'host_path_allowlist_fail_closed' => [
        'title' => 'De hostpad-toelatingslijst is nu fail-closed',
        'description' => 'VOLUMEVAULT_HOST_PATH_ALLOWLIST weigert nu standaard: wanneer deze leeg is, worden back-upbronnen op basis van een hostpad en lokale bestemmingen geweigerd in plaats van elk pad toe te staan. Dezelfde lijst beschermt nu ook lokale bestemmingen, en paden worden tijdens runtime opnieuw gecontroleerd om het verwisselen van symbolische koppelingen te blokkeren. Bestaande installaties die op het vorige open standaardgedrag vertrouwden, moeten hun paden opgeven - voer "php artisan volumevault:host-path-allowlist:audit" uit voor de exacte in te stellen waarde.',
    ],
    'auth_rate_limiting' => [
        'title' => 'Aanmelding en wachtwoordherstel met snelheidslimiet',
        'description' => 'Aanmeldings- en wachtwoordherstelverzoeken zijn nu beperkt tot 5 pogingen per minuut, wat brute-force-aanvallen op het beheerderswachtwoord vertraagt. Bij het overschrijden van de limiet wordt een tijdelijk "te veel verzoeken"-antwoord geretourneerd dat na een minuut wordt gereset.',
    ],
    'restore_input_hardening' => [
        'title' => 'Strengere validatie van herstel- en back-upinvoer',
        'description' => 'De voor een herstel geselecteerde back-up moet nu overeenkomen met de lijst van de bestemming, waardoor pad-traversal-sleutels zoals "../../etc/passwd" worden geblokkeerd. Docker-volumenamen zijn beperkt tot veilige tekens en de herstelextractie wordt ingeperkt zodat een vervalst archief niet buiten het doelvolume kan schrijven.',
    ],
    'sftp_host_key_pinning' => [
        'title' => 'SSH-hostsleutel vastzetten voor SFTP-bestemmingen',
        'description' => 'SSH/SFTP-bestemmingen kunnen nu de hostsleutel van de server vastzetten om man-in-the-middle-aanvallen te blokkeren. Gebruik de knop "Sleutel van server ophalen" - of het nieuwe eindpunt POST /api/v1/destinations/host-key - om de gepresenteerde sleutel te vertrouwen, of plak een hostsleutel of SHA256-vingerafdruk. De sleutel wordt geverifieerd voordat er inloggegevens worden verzonden, voor de SFTP-bewerkingen die door VolumeVault worden uitgevoerd (test, lijst, herstel). Leeg laten behoudt het vorige gedrag.',
    ],
    'api_token_expiration' => [
        'title' => 'API-tokens verlopen nu standaard',
        'description' => 'API-tokens verlopen nu standaard 60 dagen na het aanmaken, wat de impact van een gelekte token beperkt. Bestaande oudere tokens werken na de upgrade niet meer en moeten opnieuw worden aangemaakt. Stel SANCTUM_TOKEN_EXPIRATION (in minuten) in om de periode te wijzigen, of null om niet-verlopende tokens te behouden. Een verloopdatum per token kan deze periode alleen verkorten, nooit verlengen.',
    ],
    'alert_check_isolation' => [
        'title' => 'Robuustere alertcontroles',
        'description' => 'Een alertregel die een fout veroorzaakt, verhindert niet langer dat de overige regels worden gecontroleerd. Elke regel wordt nu onafhankelijk geevalueerd en fouten worden gelogd, zodat een enkele falende controle je overige alerts niet meer stilletjes kan uitschakelen.',
    ],
    'restore_volume_cleanup' => [
        'title' => 'Schonere nieuwe pogingen na een mislukte restore',
        'description' => 'Wanneer een restore mislukt nadat het doelvolume is aangemaakt, verwijdert VolumeVault nu het gedeeltelijk aangemaakte volume zodat de volgende poging schoon start in plaats van te worden geblokkeerd door een "bestaat al"-fout.',
    ],
    'schedule_drift_prevention' => [
        'title' => 'Betrouwbaardere back-upplanning',
        'description' => 'Geplande back-ups slaan geen uitvoering meer over wanneer een worker achterloopt. De volgende uitvoering wordt nu verankerd aan het geplande tijdvak in plaats van aan de eindtijd van de vorige uitvoering, zodat een trage of vertraagde uitvoering de planning niet meer kan laten verschuiven.',
    ],
    'destination_usage_efficiency' => [
        'title' => 'Efficientere berekening van opslaggebruik van bestemming',
        'description' => 'Het opslaggebruik van back-upbestemmingen wordt nu berekend door de objecten te streamen in plaats van de hele lijst in het geheugen te laden, en SFTP-verbindingen worden daarna altijd gesloten. Bestemmingen met veel back-ups worden betrouwbaarder gemeten, zonder het geheugen uit te putten of verbindingen open te laten.',
    ],
    'run_log_integrity' => [
        'title' => 'Betrouwbaardere uitvoeringslogs',
        'description' => 'Logs van back-up- en restore-uitvoeringen worden nu atomair toegevoegd, zodat gelijktijdige updates - zoals een foutmelding en een melding over het herstarten van een container - elkaar niet meer overschrijven. De omvang is ook begrensd, waarbij de meest recente uitvoer behouden blijft in plaats van eindeloos te groeien.',
    ],
    'stale_run_reconciliation' => [
        'title' => 'Automatisch herstel van onderbroken runs',
        'description' => 'Back-up- en herstelruns die zijn onderbroken door een worker-crash, time-out of herstart worden nu automatisch als mislukt gemarkeerd in plaats van vast te blijven zitten, zodat geplande back-ups blijven draaien. Applicatiecontainers die voor een back-up zijn gestopt, worden ook automatisch herstart als een crash ze uitgeschakeld liet.',
    ],
    'advanced_alerting' => [
        'title' => 'Geavanceerde waarschuwingen',
        'description' => 'VolumeVault kan back-uptaken bewaken op verouderde back-ups, herhaalde mislukkingen, langdurige foutstatussen en ongebruikelijke archiefgroottes.',
    ],
    'destination_storage_limit_alerts' => [
        'title' => 'Opslaglimietwaarschuwingen',
        'description' => 'Backupbestemmingen kunnen nu absolute waarschuwings- en kritieke opslagdrempels met eigen meldingskanalen instellen.',
    ],
    'mobile_navigation_redesign' => [
        'title' => 'Verbeterde mobiele navigatie',
        'description' => 'De mobiele kop gebruikt nu een compacte menuknop en een gestructureerd navigatiepaneel in plaats van alle links in de kop te stapelen.',
    ],
    'keyboard_shortcuts' => [
        'title' => 'Sneltoetsen',
        'description' => 'Gebruik op desktop Ctrl+K voor snelle navigatie, g-sneltoetsen voor weergaven en / om zoeken in lijsten te focussen.',
    ],
    'in_app_update_summaries' => [
        'title' => 'Update-overzichten in de app',
        'description' => 'VolumeVault kan gebruikers nu tonen wat er is gewijzigd na een applicatie-update.',
    ],
    'available_update_checks' => [
        'title' => 'Controle op beschikbare updates',
        'description' => 'VolumeVault kan nu aangeven wanneer een nieuwere GitHub-release beschikbaar is.',
    ],
    'backup_job_detail_deletion' => [
        'title' => 'Verwijderen vanaf taakdetail',
        'description' => 'Back-uptaken kunnen nu direct vanaf hun detailpagina worden verwijderd.',
    ],
    'per_job_notification_channels' => [
        'title' => 'Meldingskanalen per taak',
        'description' => 'Back-uptaken kunnen nu kiezen welke actieve meldingskanalen hun resultaten ontvangen.',
    ],
    'notification_defaults_migration' => [
        'title' => 'Migratie van standaardmeldingen',
        'description' => 'Deze release voegt meldingsinstellingen toe aan back-uptaken en standaardkanaaltracking aan meldingskanalen.',
    ],
    'host_path_backup_sources' => [
        'title' => 'Hostpad-back-upbronnen',
        'description' => 'Admins kunnen geselecteerde mappen van de Docker-host back-uppen naast Docker-volumes.',
    ],
    'host_path_safety_controls' => [
        'title' => 'Veiligheidscontroles voor hostpaden',
        'description' => 'Hostpaden worden alleen-lezen gekoppeld en kunnen worden beperkt met VOLUMEVAULT_HOST_PATH_ALLOWLIST.',
    ],
    'stack_backup_coverage' => [
        'title' => 'Back-updekking per stack',
        'description' => 'Docker-volumes worden gegroepeerd per Compose- of Swarm-stack met back-updekkingsstatussen.',
    ],
    'backup_archive_metadata' => [
        'title' => 'Metadata van back-uparchief',
        'description' => 'Geslaagde runs kunnen nu archiefsleutels en groottes tonen wanneer bestemmingsmetadata beschikbaar is.',
    ],
    'trusted_proxy_support' => [
        'title' => 'Ondersteuning voor vertrouwde proxies',
        'description' => "VolumeVault kan geconfigureerde reverse proxies vertrouwen zodat gegenereerde URL's het publieke HTTPS-schema gebruiken.",
    ],
    'cleaner_docker_volume_sync' => [
        'title' => 'Schonere Docker-volume synchronisatie',
        'description' => 'Synchronisatie verwijdert nu verouderde ontbrekende volumerecords die niet langer door back-uptaken worden gebruikt.',
    ],
    'list_search_and_filters' => [
        'title' => 'Zoeken en filters in lijsten',
        'description' => 'Volumes en back-uptaken kregen zoeken, filters en een doorzoekbare volumeselector.',
    ],
    'php_85_container_runtime' => [
        'title' => 'PHP 8.5 container-runtime',
        'description' => 'De container is overgezet naar de ServerSideUp PHP 8.5 runtime met beheerde queue- en schedulerdiensten.',
    ],
    'first_stable_release' => [
        'title' => 'Eerste stabiele release',
        'description' => 'VolumeVault werd gelanceerd met geplande back-ups, veilige restores, versleutelde bestemmingen, meldingen, gebruikers, API-tokens en installatiesaves.',
    ],
    'pagination_with_user_preference' => [
        'title' => 'Gepagineerde lijsten met per-pagina-voorkeur',
        'description' => 'Alle lijstweergaven ondersteunen nu paginering met configureerbaar aantal items per pagina (10, 20, 50, 100, of Alle). U kunt uw standaard instellen in de profielinstellingen.',
    ],
    'dark_pagination_menu' => [
        'title' => 'Donker paginatiemenu',
        'description' => 'De keuzelijst voor items per pagina behoudt nu een donker thema wanneer die wordt geopend, met beter contrast in gepagineerde lijstweergaven.',
    ],
    'filter_toolbar_action_buttons' => [
        'title' => 'Vernieuwde primaire knoppen',
        'description' => 'Primaire actieknoppen delen nu in de hele applicatie dezelfde omlijnde blauwe stijl in zowel lichte als donkere modus.',
    ],
    'shareable_filter_urls' => [
        'title' => 'Deelbare filter-URLs',
        'description' => 'Lijstfilters voor Volumes, Stacks, Back-uptaken en Waarschuwingen worden nu weerspiegeld in de URL, zodat u gefilterde weergaven direct kunt kopieren en delen.',
    ],
    'safer_default_environment_settings' => [
        'title' => 'Veiligere standaard omgevingsinstellingen',
        'description' => '.env.example zet nieuwe deployments nu standaard op APP_ENV=production en APP_DEBUG=false. Er is ook uitleg toegevoegd voor SESSION_SECURE_COOKIE, zodat HTTPS-deployments veilige cookies kunnen inschakelen zonder per ongeluk alleen-HTTP-opstellingen te breken.',
    ],
    'trusted_proxy_host_hardening' => [
        'title' => 'Verharding van trusted proxy-host',
        'description' => 'Trusted-proxyverwerking negeert nu doorgestuurde host- en prefixheaders en wachtwoordresetlinks worden uit APP_URL gegenereerd om vergiftigde links te voorkomen.',
    ],
];
