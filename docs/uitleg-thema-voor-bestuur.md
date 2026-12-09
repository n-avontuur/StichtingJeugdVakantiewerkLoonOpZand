# Uitleg van het thema voor het bestuur

*Thema JVW Loon op Zand, versie 1.3.2*

Dit document legt uit wat er in het thema van de website zelf gebouwd is ("custom code"):
- wat het doet en waar je het instelt;
- hoe je het gebruikt in de pagina's;
- wat je zelf kunt aanpassen, en wat een technisch iemand moet doen.

Je hebt geen kennis van programmeren nodig. Stukken die alleen voor de technisch beheerder zijn, staan onder het kopje **Voor de technisch beheerder**.

---

## Inhoud

1. [Snel antwoord: ik wil…](#1-snel-antwoord-ik-wil)
2. [Begrippen in één minuut](#2-begrippen-in-één-minuut)
3. [Alle instellingen op een rij](#3-alle-instellingen-op-een-rij)
4. [Prijs en data van de week](#4-prijs-en-data-van-de-week)
5. [Shortcodes: waarden in je eigen tekst zetten](#5-shortcodes-waarden-in-je-eigen-tekst-zetten)
6. [Inschrijfformulieren](#6-inschrijfformulieren)
7. [Facebook, Instagram en de sectie "Volg ons"](#7-facebook-instagram-en-de-sectie-volg-ons)
8. [Coming soon: de site tijdelijk verbergen](#8-coming-soon-de-site-tijdelijk-verbergen)
9. [Naam van de maker onderaan de site](#9-naam-van-de-maker-onderaan-de-site)
10. [Na een update van het thema](#10-na-een-update-van-het-thema)
11. [Wie mag wat (rollen en slotjes)](#11-wie-mag-wat-rollen-en-slotjes)
12. [Patronen: de bouwstenen van de pagina's](#12-patronen-de-bouwstenen-van-de-paginas)
13. [Huisstijl: kleuren en lettertypes](#13-huisstijl-kleuren-en-lettertypes)
14. [Problemen oplossen](#14-problemen-oplossen)
15. [Voor de technisch beheerder: de code aanpassen](#15-voor-de-technisch-beheerder-de-code-aanpassen)

---

## 1. Snel antwoord: ik wil…

| Ik wil… | Waar | Wie |
|---|---|---|
| de prijs per kind aanpassen | Instellingen → **Jeugdvakantiewerk** → Prijs per kind | Beheerder |
| de data van de week invullen | Instellingen → **Jeugdvakantiewerk** → Eerste en Laatste dag | Beheerder |
| bepalen vanaf wanneer ouders kunnen inschrijven | Instellingen → **Jeugdvakantiewerk** → Inschrijving kinderen open vanaf | Beheerder |
| de inschrijving voor kinderen openen en sluiten | gaat vanzelf: Instellingen → Jeugdvakantiewerk → *Inschrijving kinderen open vanaf* en *Inschrijving kinderen open tot en met* | Beheerder |
| een formulier eerder sluiten | Fluent Forms → formulier → Settings → **Form Scheduling**, of het formulier op *Unpublished* zetten | Beheerder |
| de tekst van de bevestigingsmail aanpassen | Fluent Forms → formulier → Settings → **Email Notifications** | Beheerder |
| het Facebook- of Instagram-adres aanpassen | Instellingen → **Algemeen** → Facebook-pagina / Instagram-account | Beheerder |
| de site tijdelijk verbergen voor bezoekers | Instellingen → **Lezen** → Coming soon-pagina | Beheerder |
| een tekst of foto op een pagina aanpassen | Pagina's → pagina openen → klik op de tekst of foto | Beheerder en Redacteur |
| de prijs of datum in mijn eigen tekst noemen | typ een shortcode, bijv. `[jvw_prijs]` (zie [hoofdstuk 5](#5-shortcodes-waarden-in-je-eigen-tekst-zetten)) | Beheerder en Redacteur |
| het menu, de header of de footer aanpassen | Weergave → Editor → Patronen → Template-onderdelen | Beheerder |

---

## 2. Begrippen in één minuut

- **Thema:** het "jasje" van de website: kleuren, lettertypes, opmaak van header en footer, en de extra functies uit dit document. Het thema heet *JVW Loon op Zand* en bouwt voort op het standaardthema *Twenty Twenty-Five*. Dat moet daarom ook geïnstalleerd blijven.
- **Pagina:** de inhoud die je in de blokeditor bewerkt (Home, Inschrijven, Programmaboek, …).
- **Patroon:** een kant-en-klare sectie in de huisstijl, zoals het openingsbeeld of de veelgestelde vragen. Je vindt ze in de blokeditor via **+ → Patronen → Jeugdvakantiewerk**.
- **Shortcode:** een korte code tussen blokhaken, bijvoorbeeld `[jvw_prijs]`. Op de website staat op die plek dan de echte waarde, bijvoorbeeld "€ 20". In de editor zie je de code zelf.
- **Beheerder:** de rol in WordPress die alles mag, ook instellingen en updates. **Redacteur:** mag alle pagina's bewerken, maar geen instellingen.
- **Fluent Forms:** de plugin voor de inschrijfformulieren.

---

## 3. Alle instellingen op een rij

Het thema voegt deze instellingen toe aan WordPress. Ze zijn alleen te zien en te wijzigen door een **Beheerder**. Bezoekers van de website kunnen deze schermen niet openen.

| Scherm | Instelling | Wat het doet | Standaard |
|---|---|---|---|
| Instellingen → **Jeugdvakantiewerk** | Prijs per kind | Prijs van een kaartje voor de hele week | € 20 |
| | Eerste dag van de week | Begin van de week | leeg, dus "Datum volgt snel" |
| | Laatste dag van de week | Einde van de week | leeg |
| | Opbouwdag | Dag van het opbouwen | leeg, dus de zaterdag vóór de eerste dag |
| | Inschrijving kinderen open vanaf | Vanaf deze dag staat het inschrijfformulier voor kinderen open | leeg, dus meteen open |
| Instellingen → **Algemeen** | Facebook-pagina | Adres voor de Facebook-knoppen | de huidige Facebook-pagina |
| | Instagram-account | Adres voor de Instagram-knop | leeg, dus geen Instagram-knop |
| | E-mail maker website | Maakt de naam van de maker onderaan klikbaar | leeg, dus alleen de naam |
| Instellingen → **Lezen** | Coming soon-pagina | Verbergt de site voor bezoekers | uit |

---

## 4. Prijs en data van de week

### Wat is het?

De prijs per kind en de data van de week staan op veel plekken: in het openingsbeeld, op de pagina Inschrijven, bij de veelgestelde vragen, in het formulier en in de bevestigingsmails. Je vult ze **één keer** in, en dan zijn ze overal hetzelfde.

### Zo stel je het in

1. Log in als Beheerder.
2. Ga naar **Instellingen → Jeugdvakantiewerk**.
3. Vul de velden in:
   - **Prijs per kind:** alleen het bedrag, bijvoorbeeld `20` of `17,50`.
   - **Eerste dag van de week** en **Laatste dag van de week:** kies de datums in de kalender.
   - **Opbouwdag:** alleen invullen als het níet de zaterdag vóór de week is.
   - **Inschrijving kinderen open vanaf:** de dag waarop ouders kunnen beginnen met inschrijven.
4. Klik op **Wijzigingen opslaan**.

Bovenaan het scherm staat "Nu op de site: …". Zo zie je meteen wat bezoekers zien.

### Waar verschijnt wat?

| Instelling | Waar het op de site komt | Voorbeeld |
|---|---|---|
| Prijs per kind | openingsbeeld (witte prijskaart), pagina Inschrijven, de vraag "Hoe duur is een kaartje?", het betaalblok in het kinderformulier, de bevestigingsmail aan ouders | € 20 |
| Eerste en laatste dag | de gele sticker in het openingsbeeld, de bevestigingsmails | 30 aug t/m 3 sep |
| Jaar (komt automatisch van de eerste dag) | "Zomer 2027" bovenaan de homepage en de pagina Inschrijven, het onderwerp van de mail | 2027 |
| Opbouwdag | het vinkje "Zaterdagochtend 28 augustus (opbouwen)" in het formulier voor vrijwilligers | 28 augustus |
| Inschrijving open vanaf | vóór die datum staat er bij het kinderformulier "De inschrijving opent op …" | zaterdag 6 maart 2027 |

### Wat als een veld leeg is?

- **Geen datum ingevuld:** de sticker zegt "Datum volgt snel" en in teksten staat "volgt snel". Het jaar is dan het komende zomerseizoen: tot en met augustus het huidige jaar, vanaf september het volgende jaar.
- **Geen prijs of een ongeldige prijs:** dan staat er € 20.
- **Geen openingsdatum:** de inschrijving staat meteen open, als het formulier gepubliceerd is.

### Elk jaar opnieuw

Na de week, of zodra de nieuwe data bekend zijn:
1. Pas de eerste en laatste dag aan. Het jaar verandert dan vanzelf mee.
2. Controleer de prijs.
3. Zet de openingsdatum van de inschrijving.

Meer is niet nodig.

---

## 5. Shortcodes: waarden in je eigen tekst zetten

Wil je in een eigen tekst de prijs of de datum noemen, typ dan de shortcode in plaats van de waarde zelf. Verandert de instelling later, dan verandert jouw tekst automatisch mee.

| Typ dit | Op de site staat | Uit welke instelling |
|---|---|---|
| `[jvw_prijs]` | € 20 | Prijs per kind |
| `[jvw_jaar]` | 2027 | Eerste dag (of het komende seizoen) |
| `[jvw_week]` | maandag 30 augustus t/m vrijdag 3 september 2027 | Eerste en laatste dag |
| `[jvw_week kort="1"]` | 30 aug – 3 sep | Eerste en laatste dag |
| `[jvw_week leeg="nog niet bekend"]` | zoals `[jvw_week]`, maar zonder datum "nog niet bekend" in plaats van "volgt snel" | Eerste en laatste dag |
| `[jvw_opbouwdag]` | zaterdag 28 augustus | Opbouwdag |
| `[jvw_inschrijving_open]` | zaterdag 6 maart 2027 | Inschrijving open vanaf |
| `[jvw_inschrijving_sluit]` | zondag 15 augustus 2027 | Inschrijving kinderen open tot en met (leeg = laatste dag van de week) |
| `[jvw_sticker]` | de tekst van de gele sticker (alleen bedoeld voor het openingsbeeld) | Eerste en laatste dag |

**Voorbeelden:**

> Een kaartje kost `[jvw_prijs]` per kind.
> → *Een kaartje kost € 20 per kind.*

> Jeugdvakantiewerk `[jvw_jaar]` is van `[jvw_week]`.
> → *Jeugdvakantiewerk 2027 is van maandag 30 augustus t/m vrijdag 3 september 2027.*

### Waar werken shortcodes wel en niet?

| Plek | Werkt? |
|---|---|
| Tekst in een pagina (alinea, kop, knop, lijst, uitklapblok) | ✅ |
| Header en footer | ✅ |
| Fluent Forms: blokken met HTML-tekst (zoals het betaalblok) | ✅ |
| Fluent Forms: onderwerp en tekst van een e-mail | ✅ |
| Fluent Forms: bedankbericht na het versturen | ✅ |
| Paginatitel, menu-items | ❌ (daar zie je de code letterlijk) |
| Fluent Forms: label of hulptekst van een veld | ❌ |

**Let op bij het typen:**
- Typ de code precies zo, met rechte blokhaken `[ ]` en zonder spaties binnen de haken.
- Bij `kort="1"` horen gewone rechte aanhalingstekens.
- In de editor blijft de code zichtbaar. Pas op de website (of in de Voorbeeld-weergave) zie je de waarde.

---

## 6. Inschrijfformulieren

De formulieren zelf staan in de plugin **Fluent Forms**. Het thema zorgt dat ze op de juiste plek verschijnen en in de huisstijl staan. De opbouw van de formulieren staat in `wordpress-theme/fluent-forms/README.md`.

### Hoe de formulieren op de pagina komen

Op de pagina Inschrijven staan twee shortcodes:

```
[jvw_formulier titel="Inschrijven kinderen" wacht_op_opening="1"]
[jvw_formulier titel="Aanmelden vrijwilligers"]
```

Het thema zoekt het formulier op **titel**. Daarom:
- **Hernoem de formulieren niet** in Fluent Forms. Anders vindt de pagina ze niet meer.
- Het formulier moet op **Published** staan.

Daarnaast:
- `wacht_op_opening="1"` betekent dat het formulier pas verschijnt vanaf de datum bij **Inschrijving kinderen open vanaf**. Daarvoor staat er "De inschrijving opent op …".
- Het vrijwilligersformulier heeft dit niet, dus dat staat altijd open.

### De formulieren openen als pop-up (sinds 1.3.3)

De knoppen **Kinderen inschrijven** en **Aanmelden als vrijwilliger** openen een pop-up. Daarin staat eerst de uitleg (bij kinderen de drie stappen, bij vrijwilligers daghulp en weekhulp) en als je naar beneden scrolt het formulier.

- **Openen vanaf een andere pagina:** link naar `/inschrijven/#formulier-kinderen` of `/inschrijven/#formulier-vrijwilligers`. De knop in het openingsbeeld van de homepage doet dit al.
- **Sluiten:** met het kruisje rechtsboven, met Esc, door naast de pop-up te klikken of met de terugknop van de browser.
- **Tekst aanpassen:** open de pagina Inschrijven in de editor. Daar staan de twee pop-ups gewoon onder de rest van de pagina, met een stippellijn eromheen. Op de site zelf zie je ze pas als je op de knop klikt.
- Het sluitkruisje is een blok "Aangepaste HTML". Laat dat staan: zonder dat blok kunnen bezoekers de pop-up alleen nog met Esc of naast de pop-up klikken sluiten.

### Wanneer verschijnt welk bericht?

| Situatie | Wat de bezoeker ziet |
|---|---|
| De openingsdatum is nog niet bereikt (alleen bij het kinderformulier) | "De inschrijving opent op zaterdag 6 maart 2027. Kom dan terug om je kinderen in te schrijven." |
| De sluitingsdatum is voorbij (alleen bij het kinderformulier) | "De inschrijving voor 2027 is gesloten. Bedankt voor alle inschrijvingen! …" |
| Fluent Forms staat uit, of het formulier bestaat niet of is niet gepubliceerd | "De inschrijving is nog niet geopend. We maken de datum ruim van tevoren bekend…" |
| Alles in orde | het formulier |

### Openen en sluiten

Het kinderformulier opent en sluit **vanzelf** (sinds 1.3.4), op basis van Instellingen → Jeugdvakantiewerk:

- **Open** vanaf *Inschrijving kinderen open vanaf* (leeg = meteen open).
- **Dicht** na *Inschrijving kinderen open tot en met* (sinds 1.3.5). Op die dag zelf kan het nog. Leeg laten = tot en met de *Laatste dag van de week*; is die ook leeg, dan sluit het niet vanzelf.
- Ligt de sluitingsdatum vóór de openingsdatum, dan staat er een rode waarschuwing op het instellingenscherm.
- Bovenaan het instellingenscherm staat of de inschrijving nu open is, en tot wanneer.
- Ook op de server: wie de pagina nog open had staan en na de sluiting verstuurt, krijgt "De inschrijving is gesloten." en de inschrijving wordt niet opgeslagen.
- **Volgend jaar weer open:** vul de nieuwe data van de week, de nieuwe openingsdatum en (als je die gebruikt) de nieuwe sluitingsdatum in.

Daarnaast werkt het nog steeds via Fluent Forms, bijvoorbeeld om eerder te sluiten als de week vol is:

- **Sluiten op een andere datum:** Fluent Forms → formulier → Settings → **Form Scheduling** → einddatum.
- **Meteen sluiten:** zet het formulier in Fluent Forms op *Unpublished*.
- Het vrijwilligersformulier opent en sluit niet vanzelf; gebruik daarvoor Fluent Forms.

### Wat het thema nog meer doet met de formulieren

- **Huisstijl:** afgeronde invulvelden, een paarse knop, en lange lijsten met vinkjes in kolommen.
- **Waarden invullen:** `[jvw_prijs]`, `[jvw_week]` enz. worden ingevuld in de HTML-teksten van het formulier en in de mails. Alleen deze `jvw`-codes werken daar. Wat een bezoeker zelf in een veld typt, wordt nooit als code uitgevoerd; dat is een veiligheidsmaatregel.
- **Opbouwdag in het vrijwilligersformulier:** het vinkje heet op de site "Zaterdagochtend 28 augustus (opbouwen)". In de inzendingen blijft het "Zaterdagochtend (opbouwen)", zodat overzichten en een latere koppeling met Airtable elk jaar gelijk blijven.
- **Voettekst van de mails:** onderaan elke mail staat "© Stichting Jeugdvakantiewerk Loon op Zand" met het adres van de website, in plaats van reclame voor Fluent Forms.

### De mailteksten aanpassen

Ga naar Fluent Forms → formulier → Settings → **Email Notifications** → mail kiezen → tekst aanpassen → opslaan.

| Formulier | Mail | Aan |
|---|---|---|
| Inschrijven kinderen | Bevestiging aan ouder | de ouder |
| Inschrijven kinderen | Melding aan bestuur | het beheerdersadres van de site |
| Aanmelden vrijwilligers | Bevestiging daghulp | de vrijwilliger, alleen bij daghulp |
| Aanmelden vrijwilligers | Bevestiging weekhulp | de vrijwilliger, alleen bij weekhulp |
| Aanmelden vrijwilligers | Melding aan bestuur | het beheerdersadres van de site |

In de mailtekst kun je het volgende gebruiken:
- de thema-shortcodes, zoals `[jvw_prijs]` en `[jvw_week]`;
- de codes van Fluent Forms zelf tussen accolades, bijvoorbeeld `{inputs.ouder_voornaam}` voor de naam van de ouder, of `{all_data}` voor alles wat is ingevuld.

Voorbeelden van hoe de mails eruitzien staan in [voorbeeld-bevestigingsmails.html](voorbeeld-bevestigingsmails.html).

---

## 7. Facebook, Instagram en de sectie "Volg ons"

- **Adressen instellen:** Instellingen → **Algemeen** → *Facebook-pagina* en *Instagram-account* → Wijzigingen opslaan. Laat Instagram leeg zolang er geen account is; dan verschijnt er geen Instagram-knop.
- **Privacy:** de site laadt niets van Facebook of Instagram, het zijn alleen gewone links. Er zijn dus geen trackingcookies en is geen cookiebanner nodig.
- **De sectie toevoegen in de blokeditor:** + → Patronen → Jeugdvakantiewerk → **Volg ons**. Let op: het patroon neemt de adressen over op het moment van invoegen. Verander je later een adres, pas dan ook de knoppen in de pagina aan, of verwijder de sectie en voeg hem opnieuw in.
- **In Elementor of op een andere plek:** gebruik de shortcode `[jvw_volg_ons]`. Die toont dezelfde sectie en gebruikt altijd de actuele adressen.

---

## 8. Coming soon: de site tijdelijk verbergen

Handig vóór de livegang of tijdens groot onderhoud.

- **Aanzetten:** Instellingen → **Lezen** → vink *Coming soon-pagina tonen aan bezoekers* aan → opslaan.
- **Wat bezoekers zien:** alleen de coming soon-pagina. Zoekmachines krijgen het signaal "tijdelijk niet beschikbaar, niet opnemen", zodat de site niet half af in Google komt.
- **Wat ingelogde Beheerders en Redacteuren zien:** gewoon de echte site.
- **Waarschuwing:** zolang het aan staat, zien Beheerders een rode melding "Coming soon staat AAN" in de zwarte balk bovenaan, zodat niemand vergeet het uit te zetten.
- **De tekst aanpassen:** Weergave → Editor → Templates → **Coming soon**.

---

## 9. Naam van de maker onderaan de site

Onderaan de footer staat "Website gemaakt door n.avontuur".

- Vul je bij Instellingen → Algemeen → *E-mail maker website* een adres in, dan wordt de naam klikbaar en opent er een mailtje.
- Het e-mailadres staat **niet leesbaar** in de pagina. Het wordt pas bij een klik omgezet, zodat spamrobots het niet kunnen oppikken.
- Laat je het veld leeg, dan staat er alleen de naam.

---

## 10. Na een update van het thema

Een nieuwe versie van het thema zet je op de site via Weergave → Thema's → **Nieuw thema toevoegen** → **Thema uploaden** → kies het zip-bestand → **Vervang huidige door geüploade versie**.

Daarna open je het dashboard als Beheerder. Het thema doet dan twee dingen vanzelf.

**1. Ontbrekende pagina's aanmaken**

Het thema kent vijf vaste pagina's: Home, Inschrijven, Programmaboek, Overnachting Groen en Privacyverklaring. Ontbreekt er een, dan maakt het thema die aan met de standaardinhoud.
- Bestaande pagina's worden **nooit** aangepast, dus er gaat geen tekst verloren.
- Een pagina in de prullenbak telt als "bestaand" en wordt dus niet opnieuw gemaakt.
- Home wordt alleen gemaakt als er nog geen voorpagina is ingesteld.

**2. Een melding in het dashboard**

Bovenaan het dashboard staat dan een blauw kader met:
- wat er in de nieuwe versie veranderd is;
- welke pagina's zijn aangemaakt;
- een link naar de instellingen voor prijs en data;
- of de header of footer nog een *Reset* nodig heeft (zie hieronder).

Klik op **Gezien** om de melding weg te halen.

**Waarom soms een Reset?**

Heeft iemand de header of footer zelf aangepast in de editor, dan blijft WordPress die aangepaste versie tonen, ook na een update. De melding zegt dat dan, met een link. Open het onderdeel → ⋮ → **Reset**. Let op: daarmee gaan de eigen aanpassingen in dat onderdeel verloren.

**Waarom verandert een bestaande pagina niet mee?**

Een patroon wordt bij het invoegen gekopieerd naar de pagina (zie [hoofdstuk 12](#12-patronen-de-bouwstenen-van-de-paginas)). Een nieuwe versie van het patroon komt dus niet vanzelf in een bestaande pagina. De melding zegt het als dat bij een update nodig is.

---

## 11. Wie mag wat (rollen en slotjes)

| | Pagina's (tekst, foto's) | Instellingen, formulieren, updates | Header, footer, menu |
|---|---|---|---|
| **Beheerder** | ✅ | ✅ | ✅ |
| **Redacteur** | ✅ alle pagina's | ❌ | ❌ |

Wat het thema regelt:
- De secties op de pagina's hebben een **slotje**. Redacteuren kunnen de tekst en foto's daarin aanpassen, maar de sectie niet verplaatsen of verwijderen. Zo kan de opmaak niet per ongeluk kapotgaan.
- Alleen Beheerders kunnen een sectie **ontgrendelen**: selecteer de sectie → ⋮ → Ontgrendelen.
- Alleen Beheerders kunnen de **code-editor** (HTML-weergave) gebruiken.
- De patronen uit de online WordPress-bibliotheek staan uit. De keuzelijst toont dus alleen de JVW-patronen, en de site maakt daarvoor geen verbinding met internet.

---

## 12. Patronen: de bouwstenen van de pagina's

### Zo werkt een patroon

Je voegt een patroon in via **+ → Patronen → Jeugdvakantiewerk**.
- Op dat moment wordt er een **kopie** van het patroon in je pagina gezet. Die kopie kun je vrij aanpassen.
- Een latere versie van het thema verandert die kopie **niet**.
- **Uitzondering:** shortcodes zoals `[jvw_prijs]` blijven in die kopie staan en tonen altijd de actuele waarde. Daarom staan de prijs en de datum in de patronen als shortcode.

**Hulp nodig bij een pagina?** Wil je een pagina helemaal terug naar de standaard, open de pagina, verwijder de inhoud en voeg het patroon opnieuw in. Je eigen aanpassingen op die pagina ben je dan kwijt.

### Overzicht van de patronen

| Patroon | Waar gebruikt | Shortcodes erin |
|---|---|---|
| **Complete homepage JVW** | de pagina Home (alle secties in de goede volgorde) | via het openingsbeeld en de vragen |
| Openingsbeeld (hero) | bovenaan Home | `[jvw_jaar]`, `[jvw_sticker]`, `[jvw_prijs]` |
| In het kort + kerncijfers | Home | – |
| De week: vier bouwen + informatie | Home | – |
| Vrijwilligers | Home | – |
| Bestuur | Home | – |
| Veelgestelde vragen | Home | `[jvw_prijs]` |
| Volg ons (Facebook en Instagram) | Home | – (adressen uit Instellingen → Algemeen) |
| Sponsoren | Home | – |
| Contact en regels | los te gebruiken (contact staat al in de footer) | – |
| **Pagina Inschrijven** | de pagina Inschrijven | `[jvw_jaar]`, `[jvw_prijs]`, twee keer `[jvw_formulier …]` |
| Pagina Programmaboek | de pagina Programmaboek | – |
| Pagina Overnachting Groen | de pagina Overnachting Groen | – |
| Pagina Privacyverklaring | de pagina Privacyverklaring | – |

### Standaard-instellingen van de pagina's

| Pagina | Adres | Template | Begint met patroon |
|---|---|---|---|
| Home | `/` (voorpagina) | Homepage (zonder titel, volle breedte) | Complete homepage JVW |
| Inschrijven | `/inschrijven/` | Volle breedte | Pagina Inschrijven |
| Programmaboek | `/programmaboek/` | standaard | Pagina Programmaboek |
| Overnachting Groen | `/overnachting-groen/` | standaard | Pagina Overnachting Groen |
| Privacyverklaring | `/privacyverklaring/` | standaard | Pagina Privacyverklaring |

**Let op met adressen:**
- Verander het adres (de "slug") van deze pagina's niet.
- Het menu, de knoppen en de update-functie gaan uit van deze adressen.
- Verander je toch een adres, dan maakt het thema bij de volgende update een nieuwe pagina met het oude adres aan.

---

## 13. Huisstijl: kleuren en lettertypes

In de editor kun je alleen de kleuren van de huisstijl kiezen:

| Naam in de editor | Kleur | Gebruik |
|---|---|---|
| Paars | #8E44AD | knoppen, accenten |
| Donkerpaars | #612E76 | koppen, footer, vrijwilligerskaart |
| Lichtpaars (achtergrond) | #F6EFF9 | achtergrond van de site |
| Lila (randen) | #E6D5EE | randen van kaarten en invulvelden |
| Zonnegeel (accent) | #F2C200 | datumsticker, belangrijke knoppen |
| Wit | #FFFFFF | panelen |
| Bijna zwart | #231A29 | gewone tekst |
| Grijs (tekst) | #5E5566 | kleinere, rustige tekst |

Lettertypes:
- **Oswald** voor koppen en **Open Sans** voor tekst.
- Ze staan in het thema zelf en worden niet van Google geladen. Daardoor is er geen AVG-probleem.

De kleuren en lettertypes wijzigen kan alleen in de code (zie [hoofdstuk 15](#15-voor-de-technisch-beheerder-de-code-aanpassen)).

---

## 14. Problemen oplossen

| Probleem | Oorzaak en oplossing |
|---|---|
| Op de site staat letterlijk `[jvw_prijs]` | De code staat op een plek waar shortcodes niet werken, zoals een paginatitel, een menu-item of een veldlabel in een formulier (zie [hoofdstuk 5](#5-shortcodes-waarden-in-je-eigen-tekst-zetten)). Of er zit een typfout in: controleer de spelling en gebruik rechte blokhaken. |
| Ik heb de prijs veranderd, maar op één plek staat nog de oude prijs | Op die plek staat de prijs als gewone tekst in plaats van als shortcode. Dat gebeurt bij pagina's die vóór versie 1.3.2 zijn gemaakt. Vervang de tekst door `[jvw_prijs]`, of zet het patroon opnieuw op de pagina. |
| Het formulier staat niet op de pagina Inschrijven | Controleer in deze volgorde: (1) staat Fluent Forms aan? (2) heet het formulier precies "Inschrijven kinderen" of "Aanmelden vrijwilligers"? (3) staat het op Published? (4) is de datum bij *Inschrijving open vanaf* al bereikt? |
| De sticker zegt "Datum volgt snel" terwijl de datum bekend is | Vul de eerste dag in bij Instellingen → Jeugdvakantiewerk. |
| De header of footer ziet er na een update nog oud uit | Die is ooit in de editor aangepast. Doe een Reset (zie [hoofdstuk 10](#10-na-een-update-van-het-thema)). |
| Mails komen niet aan of belanden in de spam | Installeer een plugin voor het versturen van mail, zoals FluentSMTP, en stel die in met het mailadres van de stichting. |
| Een Redacteur kan een sectie niet verwijderen | Dat is zo bedoeld (slotje). Een Beheerder kan de sectie ontgrendelen. |
| Bezoekers zien alleen "coming soon" | Instellingen → Lezen → vinkje bij Coming soon uitzetten. |

---

## 15. Voor de technisch beheerder: de code aanpassen

*Dit deel is voor iemand die met bestanden en een code-editor kan werken. Bestuursleden kunnen dit overslaan.*

### Waar staat wat?

De themacode staat in de projectmap `wordpress-theme/jvw-loonopzand/`.

| Bestand | Wat erin staat |
|---|---|
| `style.css` | bovenaan de **versie** van het thema; daaronder alle vormgeving |
| `theme.json` | kleuren, lettertypes, lettergroottes en knopstijl |
| `functions.php` | laadt de onderdelen hieronder, plus: patrooncategorie, rechten van Redacteuren, social-media-adressen en `[jvw_volg_ons]`, maker-credit `[jvw_maker]`, coming soon-modus |
| `inc/instellingen.php` | scherm Instellingen → Jeugdvakantiewerk, de shortcodes `[jvw_prijs]`, `[jvw_week]`, `[jvw_jaar]`, `[jvw_opbouwdag]`, `[jvw_inschrijving_open]`, `[jvw_sticker]` en de datumfuncties |
| `inc/formulieren.php` | shortcode `[jvw_formulier]`, openingsdatum, mailvoettekst, invullen van `jvw`-codes in Fluent Forms, label van de opbouwdag |
| `inc/onderhoud.php` | lijst met vaste pagina's, lijst met wijzigingen per versie, automatisch aanmaken van pagina's, de updatemelding |
| `patterns/*.php` | de patronen (één bestand per patroon) |
| `parts/header.html`, `parts/footer.html` | header en footer |
| `templates/*.html` | paginasjablonen: homepage, volle breedte, coming soon |
| `assets/` | foto's, logo's, pdf's en lettertypes |

Buiten de themamap:
- `wordpress-theme/fluent-forms/`: de export van de formulieren (`jvw-formulieren.json`), het bouwscript en de README.
- `docs/`: deze uitleg, de veldenlijst uit Airtable en de voorbeeldmails.

### Een nieuwe versie maken: altijd deze stappen

1. Pas de code aan.
2. Verhoog het versienummer bovenaan `style.css` (`Version: 1.3.2` wordt bijvoorbeeld `1.3.3`). Doe dit bij **elke** nieuwe zip, anders ziet het thema niet dat er een update is en verschijnt er geen melding.
3. Zet in `inc/onderhoud.php`, in de functie `jvw_wijzigingen()`, **bovenaan** een blok voor de nieuwe versie. Schrijf de tekst in gewone taal, want dit lezen de Beheerders in het dashboard:
   ```php
   '1.3.3' => array(
       'tekst' => array(
           'Wat er nieuw is, in één zin.',
       ),
       'reset' => array(),            // of array( 'footer' ) als footer.html is veranderd
   ),
   ```
4. Maak een nieuwe zip van de map `jvw-loonopzand` en upload die (zie [hoofdstuk 10](#10-na-een-update-van-het-thema)).

### Veelvoorkomende aanpassingen

**De standaardprijs veranderen** (de prijs als er niets is ingevuld): in `inc/instellingen.php`, regel `const JVW_PRIJS_STANDAARD = 20;`. De prijs die op de site staat pas je gewoon aan via Instellingen → Jeugdvakantiewerk; daarvoor is geen code nodig.

**Een nieuwe instelling toevoegen**, bijvoorbeeld "Datum begeleidersavond":
1. In `inc/instellingen.php` een regel toevoegen in `jvw_instelling_velden()`:
   ```php
   'jvw_begeleidersavond' => array( 'Begeleidersavond', 'datum', 'Uitleg voor de beheerder.', '[jvw_begeleidersavond]' ),
   ```
   Het veld verschijnt dan vanzelf op het instellingenscherm, en wordt gecontroleerd en opgeslagen.
2. Een shortcode toevoegen, naar het voorbeeld van `jvw_opbouwdag`:
   ```php
   add_shortcode( 'jvw_begeleidersavond', function () {
       return esc_html( jvw_datum( jvw_instelling_datum( 'jvw_begeleidersavond' ) ) );
   } );
   ```
3. Moet de shortcode ook in Fluent Forms werken, zet de naam dan in de lijst `$tags` in `jvw_vul_waarden()` in `inc/formulieren.php`.

**Een vaste pagina toevoegen** die het thema automatisch aanmaakt: een regel toevoegen in `jvw_vaste_paginas()` in `inc/onderhoud.php`, in de vorm adres ⇒ titel, patroon, template. Het patroon moet bestaan in `patterns/`.

**Een formulier hernoemen:** pas zowel de titel in Fluent Forms aan als de `titel="…"` in `patterns/pagina-inschrijven.php` en op de bestaande pagina Inschrijven.

**Kleuren of lettertypes aanpassen:** in `theme.json` (`settings.color.palette` en `settings.typography`). De namen (`accent-1`, `accent-2`, …) worden in `style.css` en de patronen gebruikt. Verander dus de kleurcode, niet de naam.

**De tekst van de update-melding of de vaste pagina's:** zie `jvw_wijzigingen()` en `jvw_vaste_paginas()` in `inc/onderhoud.php`.

### Afspraken in de code

- Alle eigen functies, instellingen en shortcodes beginnen met `jvw_`. Zo zijn ze niet te verwarren met die van WordPress of plugins.
- Teksten die bezoekers zien, staan in het Nederlands.
- Wat in een pagina komt, wordt veilig gemaakt met `esc_html()`, `esc_url()` en `esc_attr()`. Laat dat staan, het beschermt tegen misbruik.
- Instellingen worden altijd gecontroleerd voor het opslaan, met de `sanitize_callback` bij `register_setting()`.
- Het e-mailadres van de maker staat nooit in de code, alleen in de instellingen op de site.

### Testen

Test elke wijziging eerst op een testsite (bijvoorbeeld 42analytics.nl, of lokaal met WordPress Playground) voordat je de zip op de echte site zet.
