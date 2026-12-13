# JVW Loon op Zand – WordPress-thema

Child theme van **Twenty Twenty-Five** dat de oude statische site (jeugdvakantiewerkloonopzand.nl) nabouwt in WordPress:
paarse huisstijl (#8e44ad / #612e76) met zonnegeel, lettertypes Oswald + Open Sans **lokaal gehost** (geen Google Fonts, dus geen AVG-probleem), een zwevende witte menubalk en een homepage op één pagina met menu-links naar de secties.

Vanaf versie 1.3.0 volgt het thema **ontwerp Zomerfeest** (concept A, gekozen door het bestuur): lichtpaarse achtergrond, witte panelen met ronde hoeken, ronde foto's, een gele datumsticker en gekleurde kaarten per bouw.

Geen page builder, geen extra plugins nodig.

## Wat zit erin

| Onderdeel | Wat het doet |
|---|---|
| `theme.json` | Kleuren, lettertypes, lettergroottes en knopstijl. De kleurkiezer is beperkt tot de huisstijlkleuren. |
| `style.css` | De vormgeving van ontwerp Zomerfeest: zwevende header met zonnetje, ronde panelen en foto's, datumsticker, kaarten per bouw, uitklapkaarten bij de vragen, tegels voor sponsorlogo's en de pagina Inschrijven. |
| `functions.php` | Laadt de stijlen, voegt de patrooncategorie "Jeugdvakantiewerk" toe, zet de online patronenbibliotheek uit en **zorgt dat Redacteuren de homepage-secties niet kunnen ontgrendelen, verplaatsen of verwijderen en niet in de code-editor kunnen werken** (Beheerders kunnen dat wel). |
| `parts/header.html`, `parts/footer.html` | Witte zwevende header met menu (links naar de homepage-secties en het Programmaboek) en de knop **Inschrijven**. Donkerpaarse footer "Tot deze zomer!" met adres, mail, Facebook, regels en privacyverklaring; de footer heeft het anker `#contact`. |
| `templates/front-page.html` | Homepage: header → pagina-inhoud op volle breedte → footer (zonder paginatitel). |
| `templates/coming-soon.html` | Tijdelijke pagina voor de coming soon-modus (zie hieronder). |
| `patterns/` | Homepage-secties (openingsbeeld, In het kort, De week, Vrijwilligers, Bestuur, Vragen, Volg ons, Sponsoren, plus een losse Contact-sectie), het patroon "Complete homepage JVW" met alles bij elkaar, en startinhoud voor de pagina's Inschrijven, Programmaboek, Overnachting Groen en Privacyverklaring. |
| `assets/images` | Geoptimaliseerde foto's van de oude site (2,7 MB in plaats van ±30 MB), bestuursfoto's en 37 sponsorlogo's. |
| `assets/docs` | Regels & afspraken kaartverkoop (pdf) en privacyverklaring (pdf). |

Het fotoarchief van 2011–2014 en de programmaboekjes van 2017/2019 zitten er bewust **niet** in.

## Installeren (op 42analytics.nl)

1. Controleer of **Twenty Twenty-Five** geïnstalleerd is (Weergave → Thema's; het zit standaard in WordPress 6.7 en nieuwer).
2. Weergave → Thema's → **Nieuw thema toevoegen** → **Thema uploaden** → kies `jvw-loonopzand.zip` → **Nu installeren** → **Activeren**.
3. Instellingen → Permalinks → kies **Berichtnaam** → Wijzigingen opslaan.
4. Pagina's → **Nieuwe pagina**, titel **Home** → kies in het venster met patronen **"Complete homepage JVW"** (of via + → Patronen → Jeugdvakantiewerk). Publiceren.
5. Maak deze pagina's aan met precies deze slug (paginapermalink), elk met het bijbehorende patroon:
   - `inschrijven` → "Pagina Inschrijven" (kies rechts bij **Template**: "Pagina - volle breedte zonder titel")
   - `programmaboek` → "Pagina Programmaboek"
   - `overnachting-groen` → "Pagina Overnachting Groen"
   - `privacyverklaring` → "Pagina Privacyverklaring"
6. Instellingen → Lezen → **"Je homepage toont"**: kies **Een statische pagina** → Homepagina: **Home** → Wijzigingen opslaan.
7. Instellingen → Algemeen → **Sitetitel**: `Jeugdvakantiewerk` (wordt getoond in header en footer).
8. Gebruikers: geef **Marcel** de rol **Beheerder** en de andere bestuursleden de rol **Redacteur** (zie "Rollen" hieronder).

## Bijwerken naar 1.3.0 (ontwerp Zomerfeest)

Een thema-update verandert **niet** automatisch wat al op je pagina's staat: patronen worden bij het invoegen gekopieerd, en een header of footer die je in de Site Editor hebt aangepast, blijft je eigen versie. Doe na het uploaden van de nieuwe zip daarom dit (als Beheerder):

1. **Header en footer terugzetten:** Weergave → Editor → Patronen → Template-onderdelen → **Header** → ⋮ → **Reset**. Doe hetzelfde voor **Footer**. (Zie je geen Reset, dan was er niets aangepast.)
2. **Homepage opnieuw opbouwen:** open de pagina **Home** → selecteer alles in de lijstweergave en verwijder het (of maak een nieuwe pagina) → + → Patronen → Jeugdvakantiewerk → **Complete homepage JVW** → Bijwerken. Neem eerst eigen teksten over die je wilt bewaren (data, vragen, bestuur).
3. **Pagina Inschrijven aanmaken:** Pagina's → Nieuwe pagina, titel **Inschrijven**, slug `inschrijven`, patroon **Pagina Inschrijven**, template **Pagina - volle breedte zonder titel** → Publiceren. De knop "Inschrijven" in de header en de knoppen op de homepage verwijzen hiernaartoe.
4. Controleer de homepage in een **privévenster** op computer en telefoon.

### Wat er verandert

- Het menu heeft nu **De week** (`/#week`) in plaats van Home en Sponsoren; het logo/de sitenaam linkt naar de homepage. Contact (`/#contact`) springt naar de footer.
- De losse Contact-sectie staat niet meer op de homepage (de gegevens staan in de footer). Het patroon bestaat nog, met anker `#contactgegevens`.
- Nieuwe sectie **De week**: kaarten voor Geel, Blauw, Rood en Groen, en uitklapblokken "Voor wie?", "Activiteiten" en "Toneel en thema" (die stonden eerst onder Vrijwilligers).
- **In het kort** toont vier kerncijfers in plaats van zes.
- De knop **Inschrijven kinderen** gaat naar `/inschrijven/` in plaats van naar het oude Airtable-formulier. Vrijwilligers melden zich voorlopig per mail aan vanaf die pagina.

## Pagina Inschrijven

Twee kaarten met knoppen. Elke knop opent een **pop-up** (sinds 1.3.3) met eerst de uitleg en daaronder het formulier uit Fluent Forms: kinderen (alle kinderen in één keer, met "Zo werkt het inschrijven") en vrijwilligers (daghulp of weekhulp). De pop-ups openen ook rechtstreeks via `/inschrijven/#formulier-kinderen` en `/inschrijven/#formulier-vrijwilligers`; de knop "Inschrijven kinderen" in het openingsbeeld gebruikt dat. Sluiten met het kruisje, Esc, naast de pop-up klikken of de terugknop. De pop-up werkt ook zonder JavaScript (CSS `:target`); in de editor staan de pop-ups gewoon onder de pagina.

**Bijwerken naar 1.3.3:** een bestaande pagina Inschrijven verandert niet vanzelf. Vervang de inhoud door het patroon **Pagina Inschrijven** (en eventueel Home door "Complete homepage JVW", voor de nieuwe link in het openingsbeeld). Zolang Fluent Forms of een formulier er niet is, staat er een melding dat de inschrijving nog niet geopend is. Zie `fluent-forms/README.md`.

> **Uitleg voor het bestuur:** alle eigen functies van het thema (instellingen, shortcodes, formulieren, updates) staan in gewone taal in [`docs/uitleg-thema-voor-bestuur.md`](../docs/uitleg-thema-voor-bestuur.md).

## Rollen

| | Pagina's (tekst, foto's) | Patronen | Templates (header, footer, menu) |
|---|---|---|---|
| **Beheerder** (Marcel) | ✅ alles | ✅ | ✅ |
| **Redacteur** (overige bestuursleden) | ✅ alle pagina's, ook die van anderen | ⚠️ alleen eigen opgeslagen patronen | ❌ |
| **Auteur** | ❌ geen pagina's, alleen eigen berichten | ⚠️ alleen eigen | ❌ |

- **Marcel is Beheerder** omdat hij de routine-updates doet (WordPress, plugins, thema) en dat kan alleen een Beheerder. Een Beheerder kan ook het menu, de header en de footer aanpassen en vergrendelde secties ontgrendelen.
- **Redacteuren** kunnen alle tekst en foto's op de pagina's aanpassen (data, vragen, bestuur, sponsoren). Ze kunnen secties niet verplaatsen of verwijderen en niet in de code-editor werken, zodat de opmaak niet kapotgaat.
- **Auteur** niet gebruiken: die rol kan geen pagina's bewerken. Alleen zinvol als er later een nieuwsrubriek (berichten) komt.
- De **themapatronen** (met slotje) kan niemand in de admin bewerken, ook een Beheerder niet. Pas de inhoud aan op de pagina zelf. Een eigen bewerkbare versie maak je via ⋮ → **Dupliceren**. Het origineel wijzigen kan alleen in `patterns/*.php` en daarna het thema opnieuw uploaden.
- Templates openzetten voor Redacteuren (bijv. met de plugin Members of User Role Editor) raden we af: dat geeft toegang tot de hele Site Editor, inclusief kleuren, lettertypes en alle templates.

## Zo werken redacteuren ermee

- Tekst: klik erop en typ.
- Foto's (openingsbeeld, bestuur): klik op de afbeelding → **Vervangen** → uploaden.
- Sponsor toevoegen: klik op de galerij met logo's → **Toevoegen** → logo uploaden en de bedrijfsnaam invullen als alternatieve tekst.
- Nieuwe vraag: selecteer een bestaand vraagblok → **Dupliceren** (Ctrl+Shift+D) → aanpassen.
- De secties zelf kunnen Redacteuren niet verplaatsen of verwijderen. Dat is zo bedoeld. Moet er toch een sectie weg of verschuiven, dan doet een Beheerder dat: selecteer de sectie → ⋮ → **Ontgrendelen**.
- Menu, header en footer aanpassen kan alleen een Beheerder (Weergave → Editor → Patronen → Template-onderdelen).
- Geüploade afbeeldingen komen in de **Mediabibliotheek**; de startafbeeldingen staan in de themamap. Een foto vervangen verandert dus niets aan het thema.

## Sectie "Volg ons" (Facebook en Instagram)

Vanaf versie 1.2.0. Een donkerpaarse balk met een korte oproep, knoppen naar Facebook en Instagram en drie foto's die naar de social media linken. Er wordt **niets van Facebook of Instagram geladen**, alleen gewone links: geen trackingcookies, geen cookiebanner nodig.

**Adressen instellen (Beheerder):** Instellingen → Algemeen → **Facebook-pagina** en **Instagram-account** → Wijzigingen opslaan. Laat Instagram leeg zolang er geen account is; dan verschijnt er geen Instagram-knop.

**In de blokeditor:** + → Patronen → Jeugdvakantiewerk → **Volg ons**. Op een nieuwe homepage zit de sectie al in "Complete homepage JVW" (tussen Vragen en Contact). Op een bestaande homepage voeg je hem zelf toe. De sectie heeft het anker `social`, dus een menu-item `/#social` springt ernaartoe.
Let op: het patroon neemt de adressen over op het moment dat je het invoegt. Verander je later een adres, pas dan ook de knoppen in de pagina aan (of verwijder de sectie en voeg hem opnieuw in).

**In Elementor:** sleep de widget **Shortcode** op de pagina en vul in:

```
[jvw_volg_ons]
```

De shortcode toont dezelfde sectie en gebruikt altijd de actuele adressen uit Instellingen → Algemeen. De tekst en foto's van de shortcode-versie zijn niet in Elementor aan te passen; wil je dat, bouw de sectie dan na met Elementor-widgets (Kop, Tekst, Knop, Afbeelding).

## Na een thema-update (sinds 1.3.2)

Upload de nieuwe zip via Weergave → Thema's → Nieuw thema toevoegen → Thema uploaden → **Vervang huidige door geüploade versie**. Open daarna het dashboard als Beheerder:

- **Ontbrekende pagina's worden automatisch aangemaakt** (Home, Inschrijven, Programmaboek, Overnachting Groen, Privacyverklaring), met het juiste patroon en de juiste template. Een pagina die al bestaat, ook als concept of in de prullenbak, wordt nooit aangeraakt. Home wordt alleen aangemaakt als er nog geen statische voorpagina is ingesteld.
- **Een melding bovenin** toont wat er nieuw is sinds de vorige versie en welke pagina's zijn aangemaakt. Is de Header of Footer ooit in de editor aangepast en is dat onderdeel gewijzigd, dan staat er een link om hem te resetten. Klik **Gezien** om de melding weg te halen.
- Bij een nieuwe versie: voeg in `inc/onderhoud.php` bij `jvw_wijzigingen()` bovenaan een regel toe met wat er verandert en welke onderdelen gereset moeten worden.

## Prijs en data van de week (sinds 1.3.2)

Vul ze één keer in bij **Instellingen → Jeugdvakantiewerk** (alleen voor Beheerders; het scherm staat in het dashboard en is niet openbaar). Ze verschijnen dan overal: openingsbeeld, pagina Inschrijven, veelgestelde vragen, formulieren en bevestigingsmails.

| Instelling | Shortcode | Voorbeeld |
|---|---|---|
| Prijs per kind | `[jvw_prijs]` | € 20 |
| Eerste en laatste dag | `[jvw_week]` | maandag 30 augustus t/m vrijdag 3 september 2027 |
| | `[jvw_week kort="1"]` | 30 aug – 3 sep |
| | `[jvw_jaar]` | 2027 |
| Opbouwdag (leeg = zaterdag ervoor) | `[jvw_opbouwdag]` | zaterdag 28 augustus |
| Inschrijving kinderen open vanaf | `[jvw_inschrijving_open]` | zaterdag 6 maart 2027 |
| Inschrijving kinderen open tot en met (leeg = laatste dag van de week) | `[jvw_inschrijving_sluit]` | zondag 15 augustus 2027 |

- De shortcodes kun je ook zelf in een tekst zetten, bijvoorbeeld "Een kaartje kost [jvw_prijs]."
- Zonder datums staat er "volgt snel", en het jaar is het komende zomerseizoen.
- **Inschrijving kinderen open en dicht (sinds 1.3.4):** het kinderformulier is open van *Inschrijving kinderen open vanaf* tot en met *Inschrijving kinderen open tot en met* (sinds 1.3.5; leeg = de *Laatste dag van de week*). Daarna staat er "De inschrijving voor … is gesloten" en weigert het thema ook inzendingen op de server. Form Scheduling in Fluent Forms werkt daarnaast nog steeds.

## Terug naar boven en inschrijfbalk (1.4.0)

- **Terug naar boven:** op de homepage verschijnt rechtsonder een ronde paarse knop met een pijl zodra je voorbij het eerste scherm scrolt. Alleen CSS, geen script. Hij staat in de template `front-page.html`; heb je die template ooit in de Site-editor aangepast, reset hem dan (Weergave → Editor → Templates → Voorpagina → ⋮ → Reset).
- **Inschrijfbalk in de footer:** bovenaan de footer staat een gele balk, op elke pagina:
  - vóór de openingsdatum: "De inschrijving voor kinderen opent op …";
  - tijdens de inschrijving: "De inschrijving voor kinderen is open tot en met …" met de knop **Schrijf je kinderen in →** (opent de pop-up op de pagina Inschrijven);
  - na de sluiting: geen balk.
  De datums komen uit Instellingen → Jeugdvakantiewerk. De balk is de shortcode `[jvw_inschrijf_balk]`. Is de Footer ooit aangepast in de Site-editor, reset hem dan; de update-melding in het dashboard wijst je erop.

## Sponsoren als lopende band (1.3.7, aparte branch)

Deze versie staat op de branch `sponsoren-lopende-band`, zodat de klant eerst kan kijken. Op `main` blijft het raster met tegels.

- De logo's schuiven in **twee rijen** in tegengestelde richting voorbij. Met de muis erop (of met Tab op een logo) staat de band stil.
- Onder de band staat de knop **"Wil je sponsor worden?"**. Sinds 1.3.8 opent die een **pop-up met het formulier "Sponsor worden"** (Fluent Forms): naam van het bedrijf, contactpersoon (optioneel), e-mail, website (optioneel), logo (optioneel) en een bericht (optioneel). De sponsor krijgt een bevestiging per mail, het bestuur een melding met het logo als bijlage-link. Zie [fluent-forms/README.md](fluent-forms/README.md).
- **Logo uploaden kan alleen met Fluent Forms Pro.** In de gratis versie verschijnt dat veld niet; sponsors kunnen hun logo dan mailen naar info@.
- Logo's toevoegen gaat zoals altijd: klik op de galerij → **Toevoegen**. In de editor zie je gewoon het raster; de band verschijnt alleen op de website.
- Bij de instelling **"minder beweging"** op telefoon of computer, of zonder JavaScript, blijft het gewone raster staan.
- Techniek: de galerij heeft de extra klasse `jvw-sponsors--band`; een klein script (`inc/sponsoren.php`) verdeelt de logo's over twee rijen en zet er een kopie achter zodat de band naadloos rondloopt. De kopieën zijn verborgen voor schermlezers.
- **Bestaande homepage:** die verandert niet vanzelf. Klik in Home op de galerij met logo's → Blok → Geavanceerd → Extra CSS-klasse(n) → zet er ` jvw-sponsors--band` achter, en voeg een knop "Wil je sponsor worden?" toe. Of vervang de sectie door het patroon "Sponsoren".
- **Alle vijf concepten bekijken (1.3.9):** de pagina **/concept_sponsors/** toont de vijf ontwerpen (lopende band, prikbord, sponsorniveaus, logo-muur, selectie + uitklappen) met de echte logo's en per concept de voor- en nadelen. Hij wordt na de update vanzelf aangemaakt, staat niet in het menu en heeft `noindex`. Wil je dat alleen het bestuur hem kan zien, zet dan bij de pagina Zichtbaarheid op **Met wachtwoord beveiligd**. Verwijder de pagina (en de regel `concept_sponsors` in `inc/onderhoud.php`) als er een keuze is gemaakt.
- **Ideeën voor andere onderdelen (1.4.1):** de pagina **/concept_onderdelen/** toont per onderdeel twee ontwerpen: **Vragen** (A: in groepjes per onderwerp, B: met een contactkaart ernaast), **Bestuur** (A: kaarten met een persoonlijke zin, B: polaroids), **Vrijwilligers** (A: twee keuzekaarten daghulp/weekhulp met een quote, B: grote foto met "70+") en **Volg ons** (A: fotogalerij die groot opent bij klikken, B: compacte gele balk met icoontjes). Sinds 1.4.2 ook vier ontwerpen voor de **Footer**: A golvende bovenrand met zon, B grote afsluiter met de datum en knoppen Inschrijven/Vrijwilliger, C compacte strook, D met "Plan je route" (gewone link naar Google Maps, geen kaart en dus geen cookies), snelle links en een bedankje aan de sponsoren. Sinds 1.4.3 nog drie opvallendere: E fotostrook (gekantelde foto's over de bovenrand), F ansichtkaart (witte kaart met groet, gele postzegel met de datum en adresregels) en G kleurtegels (inschrijven, vrijwilliger worden, vraag stellen, over de bovenrand). Tekst die als *Voorbeeldtekst* staat (zinnen bij het bestuur, quote van een vrijwilliger) moet nog aangeleverd worden. Net als /concept_sponsors/: vanzelf aangemaakt, niet in het menu, `noindex`; verwijderen na de keuze (ook de regel in `inc/onderhoud.php`).
- **Terug naar het raster:** haal `jvw-sponsors--band` weer weg bij de galerij, of installeer de zip van `main`.

## Maker van de website (1.3.1)

- In het thema staat `Author: n.avontuur` (te zien onder Weergave → Thema's → Themadetails).
- Onderaan de footer staat klein: "Website gemaakt door n.avontuur".
- Een e-mailadres vul je in bij **Instellingen → Algemeen → E-mail maker website**. Dan wordt de naam klikbaar. Het adres staat niet leesbaar in de pagina: het staat versleuteld in de HTML en wordt pas bij een klik omgezet naar een mailto-link. Zo vinden spambots die pagina's scrapen het niet. Leeg laten = alleen de naam, zonder link.
- Wie de footer in de Site-editor heeft aangepast, ziet de regel pas na *Reset* van de Footer (of door het blok Shortcode met `[jvw_maker]` zelf toe te voegen).

## Coming soon-modus (tijdelijk de site verbergen)

Vanaf versie 1.1.0 kun je de site afschermen terwijl je er nog aan werkt.

1. Instellingen → Lezen → vink **"Coming soon-pagina tonen aan bezoekers"** aan → Wijzigingen opslaan.
2. Bezoekers die niet ingelogd zijn zien op **elke** pagina alleen de coming soon-pagina (foto met paarse waas, "Onze nieuwe website komt eraan", knoppen naar Facebook en mail).
3. Ingelogde Beheerders en Redacteuren zien gewoon de echte site. Beheerders zien bovenin een rode melding **"Coming soon staat AAN"** zolang de modus aan is (Redacteuren zien die melding niet).
4. Tekst aanpassen: Weergave → Editor → Templates → **coming-soon**.
5. Live gaan: vinkje uit → opslaan.

Technisch: de site antwoordt dan met HTTP 503 ("tijdelijk niet beschikbaar") en `noindex`, zodat Google de tijdelijke pagina niet opneemt. `wp-login.php` en `wp-admin` blijven gewoon bereikbaar.

Let op: controleer na het aanzetten in een **privévenster** (niet ingelogd) of je de coming soon-pagina ziet. Gebruikt de server een cache (bijv. een cacheplugin of iets wat Willem heeft ingesteld), leeg die dan eerst.

## Inhoud om met het bestuur te controleren vóór livegang

- Bestuurslijst (op de oude site stond "nog niet volledig up-to-date"; Marcel en Stephanie staan allebei als Voorzitter).
- Kerncijfers in In het kort (300+ kinderen, 70 vrijwilligers, 100+ activiteiten, 35+ jaar).
- Prijs en data van de week: zie "Prijs en data van de week" hieronder. Zolang er geen datum is ingevuld, zegt de gele sticker "Datum volgt snel".
- Verwijderd: de Corona-vraag (2021), "kaartverkoop 16–31 mei 2020" (vervangen door een algemeen antwoord) en links naar formulieren uit 2018/2019/2020.
- **Knop "Inschrijven kinderen"** gaat naar de pagina Inschrijven. Het oude Airtable-formulier wordt niet meer gebruikt; het nieuwe formulier komt later op die pagina.
- **"Meld je aan als vrijwilliger"** gaat naar de pagina Inschrijven, waar vrijwilligers zich voorlopig per mail aanmelden; komt later in een echt formulier.
- In de footer staat alleen Facebook; voeg Instagram toe zodra het account bekend is (Weergave → Editor → Patronen → Template-onderdelen → Footer → klik op de social-icoontjes → + → Instagram). Vul het adres ook in bij Instellingen → Algemeen voor de sectie "Volg ons".
- De privacyverklaring (pdf) komt van de oude site en moet herzien worden (er staat iets in over cookies/tracking; controleer wat de nieuwe site echt gebruikt).
- Foto's van kinderen: ga na of de organisatie toestemming heeft voor de foto's die getoond worden.

## Getest

- **Versie 1.3.5:** getest in WordPress Playground: sluitingsdatum voorbij (gesloten), sluitingsdatum vandaag (nog open), sluitingsdatum leeg (open tot en met de laatste dag van de week), sluitingsdatum vóór openingsdatum (rode waarschuwing op het instellingenscherm).
- **Versie 1.4.3 (branch `sponsoren-lopende-band`):** drie opvallendere footer-concepten (E fotostrook, F ansichtkaart, G kleurtegels). Getest in WordPress Playground: foto's en tegels hangen over de bovenrand, alles past op desktop en op 375 px, de editor toont 528 blokken, 0 ongeldig.
- **Versie 1.4.2 (branch `sponsoren-lopende-band`):** vier footer-concepten op /concept_onderdelen/. Getest in WordPress Playground: alle vier zien er goed uit op desktop en op 375 px (niets steekt buiten beeld), de editor toont 408 blokken, 0 ongeldig.
- **Versie 1.4.1 (branch `sponsoren-lopende-band`):** pagina /concept_onderdelen/ met twee ontwerpen per onderdeel (Vragen, Bestuur, Vrijwilligers, Volg ons). Getest in WordPress Playground (nieuwste WordPress, PHP 8.3): de pagina wordt vanzelf aangemaakt, staat op noindex/nofollow, alle acht concepten zien er goed uit op desktop en op 375 px, het bestuur staat in 3 × 2, en de editor toont 279 blokken, 0 ongeldig. Bevat ook alles van 1.4.0 (main).
- **Versie 1.4.0:** getest in WordPress Playground (nieuwste WordPress, PHP 8.3): de inschrijfbalk toont "open tot en met …" met de knop; de knop Terug naar boven is onzichtbaar bovenaan, verschijnt na het scrollen, blijft zichtbaar tot onderaan en brengt je terug naar boven; geen horizontaal scrollen op 375 px.

- **Versie 1.3.9 (branch `sponsoren-lopende-band`):** pagina /concept_sponsors/ met de vijf sponsorconcepten voor het bestuur. Getest in WordPress Playground (nieuwste WordPress, PHP 8.3): de pagina wordt bij activeren vanzelf aangemaakt, heeft `noindex, nofollow`, alle vijf concepten tonen de logo's, de band loopt in twee rijen, geen horizontaal scrollen; 298 blokken in de editor, **0 ongeldig** (Home ook 0).
- **Versie 1.3.8 (branch `sponsoren-lopende-band`):** de knop "Wil je sponsor worden?" opent een pop-up met het sponsorformulier. Openen en sluiten van de pop-up getest op een testpagina; het formulier zelf nog niet in WordPress met Fluent Forms.
- **Versie 1.3.7 (branch `sponsoren-lopende-band`, nog niet goedgekeurd door de klant):** sponsoren als lopende band in twee rijen, met de knop "Wil je sponsor worden?" eronder. Zie "Sponsoren als lopende band" hierboven voor wat getest is.
- **Versie 1.3.6:** getest in WordPress Playground: pop-up kinderen en vrijwilligers sluiten met kruisje, Esc en klik ernaast, en direct geopend via `/inschrijven/#formulier-kinderen`; de pagina blijft op dezelfde hoogte en het adres verliest de `#`.
- **Versie 1.3.4:** getest in WordPress Playground met de gratis Fluent Forms: kinderformulier vóór de openingsdatum (melding "opent op …"), open (formulier), na de laatste dag (melding "gesloten"), zonder datums (open); de status klopt bovenaan Instellingen → Jeugdvakantiewerk. Een volledig ingevuld formulier dat na de sluiting nog wordt verstuurd, krijgt "De inschrijving is gesloten." en wordt niet opgeslagen. Het vrijwilligersformulier blijft altijd open.
- **Versie 1.3.3:** getest in WordPress Playground (nieuwste WordPress, Twenty Twenty-Five, PHP 8.3, gratis Fluent Forms met de geïmporteerde formulieren). Pop-ups openen via de knoppen en via een link met `#formulier-kinderen`; scrollen binnen de pop-up, sluitknop blijft zichtbaar, sluiten met Esc, bij een fout springt de pop-up naar het eerste foute veld, datumkiezer werkt, mobiel 375 px zonder horizontaal scrollen. Alle 14 JVW-patronen en de pagina: **0 ongeldige blokken**. Niet getest: betalen (Fluent Forms Pro + Mollie), en op de echte server.
- **Versie 1.3.0:** getest in een lokale WordPress (WordPress Playground, nieuwste WordPress met **Twenty Twenty-Five** als parent, PHP 8.3). Alle JVW-patronen, template-onderdelen en templates door de controle van de blokeditor gehaald: **0 ongeldige blokken**. Homepage en pagina Inschrijven bekeken op 1366 px, 1024 px (menu over twee regels) en mobiel 375 px (hamburgermenu opent in paars, geen horizontaal scrollen). Nog niet getest op de echte server (42analytics.nl).

Eerdere versies:


- Alle patronen, template-onderdelen en templates gevalideerd met `@wordpress/blocks` 17.2.0 / `@wordpress/block-library` 12.2.0 (dezelfde controle die de blokeditor doet): **0 ongeldige blokken**.
- Weergegeven op WordPress 6.6 met Twenty Twenty-Four als tijdelijke parent (wordpress.org was niet bereikbaar vanuit de testomgeving), op desktop (1366 px) en mobiel (390 px). **Nog niet getest met Twenty Twenty-Five / op de echte server**: doe na stap 6 een visuele controle.
