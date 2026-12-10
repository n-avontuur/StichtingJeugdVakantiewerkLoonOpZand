# Formulieren (Fluent Forms)

`jvw-formulieren.json` bevat vier formulieren:

| Formulier | Wat | Gebaseerd op (Airtable) |
|---|---|---|
| **Inschrijven kinderen** | Een ouder schrijft **alle kinderen in één keer** in. Eerst de gegevens van de ouder, dan "Hoeveel kinderen?" (1 t/m 8); per kind verschijnt een blok met naam, geboortedatum, school, groep, groepje en allergieën. | Inschrijfformulier kinderen |
| **Aanmelden vrijwilligers** | Eerst de keuze **Daghulp** (een of meer dagdelen bij activiteiten, toneel of materiaal) of **Weekhulp** (de hele week groepsbegeleiding). Daarna verschijnen de vragen die bij die keuze horen. | Daghulp: "Formulier vrijwilligers daghulp" (2027). Weekhulp: "Inschrijfformulier vrijwilligers" (2026) |
| **Maillijst vrijwilligers** | Aanmelden voor de maillijst van volgend jaar. | Maillijst vrijwilligers |
| **Sponsor worden** (thema 1.3.8, branch `sponsoren-lopende-band`) | Naam van het bedrijf, contactpersoon (optioneel), e-mail, website (optioneel), logo (optioneel, png/jpg/pdf, max. 5 MB) en bericht (optioneel). Opent als pop-up via de knop "Wil je sponsor worden?" in de sectie Sponsoren. | Nieuw, niet uit Airtable |

De velden uit Airtable staan in [../../docs/inschrijfformulieren-airtable.md](../../docs/inschrijfformulieren-airtable.md).

## Op de site zetten

1. Installeer en activeer de plugin **Fluent Forms**. De gratis versie is genoeg om te testen.
2. Ga naar Fluent Forms → Tools → **Import Forms**, kies `jvw-formulieren.json` en laat "Apply default style" uit (de huisstijl zit in het thema).
3. Zet de pagina **Inschrijven** op het patroon **Pagina Inschrijven** (vanaf thema 1.3.2). Daar staan twee knoppen die naar de formulieren springen. De formulieren worden gevonden op titel, via `[jvw_formulier titel="Inschrijven kinderen"]` en `[jvw_formulier titel="Aanmelden vrijwilligers"]`, dus het formuliernummer maakt niet uit. Hernoem de formulieren daarom niet.
4. Zolang Fluent Forms niet actief is of een formulier niet bestaat of niet gepubliceerd is, staat er de melding "De inschrijving is nog niet geopend".
5. **Openen en sluiten:** het kinderformulier gaat vanzelf open en dicht via Instellingen → Jeugdvakantiewerk (*Inschrijving kinderen open vanaf* t/m *Inschrijving kinderen open tot en met*, leeg = de laatste dag van de week; sinds thema 1.3.4/1.3.5). Het thema weigert buiten die periode ook inzendingen op de server. Daarnaast kan het per formulier via Settings → **Form Scheduling** (start- en einddatum), of zet het formulier op Unpublished.

## Prijs en data

De prijs per kind, de data van de week, de opbouwdag en "inschrijving open vanaf" stel je in bij **Instellingen → Jeugdvakantiewerk** (thema 1.3.2). In de formulieren en mails staan daarvoor shortcodes: `[jvw_prijs]`, `[jvw_jaar]`, `[jvw_week]`, `[jvw_week kort="1"]`, `[jvw_opbouwdag]`. Het thema vult ze in, in de HTML-blokken van de formulieren en in onderwerp en tekst van de mails. Je kunt ze ook zelf in een mailtekst zetten.

- Vóór de datum "inschrijving open vanaf" staat bij het kinderformulier "De inschrijving opent op …". Het vrijwilligersformulier is altijd open.
- Bij het vinkje "Zaterdagochtend (opbouwen)" komt de datum van de opbouwdag in het label. De opgeslagen waarde blijft "Zaterdagochtend (opbouwen)".

## Wat nog niet af is

- **Betalen:** nu staat er alleen een tekstblok met de prijs per kind. Met Fluent Forms **Pro** + Mollie kan het totaal (aantal kinderen × prijs) automatisch berekend en direct met iDEAL betaald worden. Het bedrag van het betaalveld kan dan ook uit Instellingen → Jeugdvakantiewerk komen (kleine aanpassing in het thema).
- **Airtable koppelen:** kan met Pro (Airtable-integratie). Let op: één inschrijving met meerdere kinderen moet daar dan per kind een eigen rij worden; dat vraagt een kleine aanpassing in Airtable of in de koppeling.
- **Maximaal 8 kinderen per keer** (meer: formulier twee keer invullen). Bewust blokken per kind en geen herhaalveld van Pro: in een herhaalveld kunnen geen keuzerondjes, vinkjes of velden die verschijnen, en naar Airtable gaat een herhaalveld als één tekstveld. Met blokken kan elk kind een eigen rij in Airtable worden (één koppeling per kind, met voorwaarde "aantal kinderen ≥ N").
- **Conditionele velden zijn aangenomen** (groep bij een Loonse school, "Welke school en groep?" bij Anders). Marcel controleert dit nog.
- **Telefoon** is een gewoon tekstveld (het telefoonveld met controle zit in Pro). "Nogmaals je e-mail" is weggelaten, want de gratis versie kan niet controleren of twee velden gelijk zijn.

## Sponsor worden

- **Logo uploaden zit in Fluent Forms Pro** (veld File Upload). In de gratis versie verschijnt het veld niet en werkt de rest van het formulier gewoon; sponsors kunnen hun logo dan mailen.
- Geüploade logo's staan in Fluent Forms → Entries bij de inzending, en als link in de mail aan het bestuur. Een logo op de site zetten blijft handwerk: download het logo en voeg het toe aan de galerij met sponsoren.
- Dit formulier is met de hand aan de JSON toegevoegd, niet via `bouw-formulieren.js`.

## Bevestigingsmails

Al ingesteld (werkt in de gratis versie), te zien en aan te passen per formulier onder Settings → **Email Notifications**:

| Formulier | Mail | Aan |
|---|---|---|
| Inschrijven kinderen | Bevestiging aan ouder | het ingevulde e-mailadres |
| Inschrijven kinderen | Melding aan bestuur | het beheerdersadres van de site |
| Aanmelden vrijwilligers | Bevestiging daghulp / Bevestiging weekhulp | de vrijwilliger (alleen de mail die bij de keuze hoort) |
| Aanmelden vrijwilligers | Melding aan bestuur | het beheerdersadres van de site |
| Sponsor worden | Bevestiging aan sponsor | het ingevulde e-mailadres |
| Sponsor worden | Melding aan bestuur (antwoorden gaan direct naar de sponsor) | het beheerdersadres van de site |

- In elke mail staat "Dit heb je ingevuld": alleen ingevulde velden, met "Kind 1:", "Kind 2:" enz. ervoor.
- Antwoorden gaan naar info@jeugdvakantiewerkloonopzand.nl. De voettekst (naam van de stichting) komt uit het thema.
- Voorbeelden om te bekijken: [../../docs/voorbeeld-bevestigingsmails.html](../../docs/voorbeeld-bevestigingsmails.html).
- **Na de overstap naar Pro:** zet de mail aan ouders op "Send this email only after payment success", zodat de bevestiging pas na betaling komt. Pas dan ook de zin over betalen in de mail aan.
- Zorg op de echte site dat mail goed aankomt (bijv. met de plugin FluentSMTP), anders belanden de mails in de spam.

## Opnieuw bouwen

`bouw-formulieren.js` heeft de formulieren gemaakt. Normaal heb je dit niet nodig: importeer gewoon de JSON. Het script is handig als er veel velden tegelijk veranderen.
