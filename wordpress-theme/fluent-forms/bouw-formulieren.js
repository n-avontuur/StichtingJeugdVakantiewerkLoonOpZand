// Bouwt de formulieren "Inschrijven kinderen" en "Aanmelden vrijwilligers" in Fluent Forms, met hun bevestigingsmails.
// Alleen nodig als je de formulieren opnieuw wilt genereren; normaal importeer je jvw-formulieren.json.
// Gebruik: open wp-admin als beheerder, zet window._n = REST-nonce
// (await (await fetch('/wp-admin/admin-ajax.php?action=rest-nonce')).text())
// en voer dit script uit in de browserconsole. Het gebruikt de veldsjablonen van formulier 2 (standaard demo).
const H = { 'X-WP-Nonce': window._n, 'Content-Type': 'application/json' };
const res = await (await fetch('/wp-json/fluentform/v1/forms/2/resources', { headers: H })).json();
const ALL = [...res.components.general, ...res.components.advanced, ...res.components.container];
const proto = (el, title) => JSON.parse(JSON.stringify(ALL.find(x => x.element === el && (!title || x.editor_options.title === title))));
let k = 0;
const key = () => 'el_jvw' + (++k) + '_' + Math.random().toString(36).slice(2, 8);
const req = (on) => ({ value: !!on, message: 'Dit veld is verplicht', global_message: 'Dit veld is verplicht', global: !on });
const cond = (c, type) => c ? { type: type || 'all', status: true, conditions: c.map(([field, operator, value]) => ({ field, operator, value })) } : [];
const opts = (list) => list.map(v => ({ label: v, value: v, calc_value: '' }));

function field(el, name, label, o = {}) {
  const f = proto(el, o.title);
  f.uniqElKey = key();
  f.attributes = f.attributes || {};
  f.attributes.name = name;
  if (o.placeholder !== undefined) f.attributes.placeholder = o.placeholder;
  if (o.type) f.attributes.type = o.type;
  const s = f.settings;
  s.label = label;
  s.admin_field_label = label;
  if (o.help) s.help_message = o.help;
  if (s.validation_rules) s.validation_rules.required = req(o.required);
  if (o.options) s.advanced_options = opts(o.options);
  if (o.placeholderSelect !== undefined) s.placeholder = o.placeholderSelect;
  if (el === 'input_date') { s.date_format = 'd-m-Y'; s.is_time_enabled = false; f.attributes.placeholder = 'dd-mm-jjjj'; }
  if (el === 'input_email') { f.attributes.placeholder = 'naam@voorbeeld.nl'; if (s.validation_rules.email) s.validation_rules.email.message = 'Vul een geldig e-mailadres in'; }
  s.conditional_logics = cond(o.cond);
  return f;
}
function html(name, code, c) {
  const f = proto('custom_html');
  f.uniqElKey = key();
  f.attributes = f.attributes || {};
  f.attributes.name = name;
  f.settings.html_codes = code;
  f.settings.conditional_logics = cond(c);
  return f;
}
function cols(...columns) {
  let c = null, cls = '';
  if (columns.length && columns[0] && columns[0].__cond) { const o = columns.shift(); c = cond(o.__cond, o.type); cls = o.cls || ''; }
  return {
    element: 'container', attributes: [], uniqElKey: key(),
    settings: { container_class: cls, conditional_logics: c || { type: 'any', status: false, conditions: [{ field: '', value: '', operator: '' }] } },
    columns: columns.map(fields => ({ fields: Array.isArray(fields) ? fields : [fields] })),
    editor_options: { title: columns.length + ' Column Container', icon_class: 'ff-edit-column-' + columns.length },
  };
}
function privacy() {
  const f = proto('gdpr_agreement');
  f.uniqElKey = key();
  f.attributes.name = 'akkoord_privacy';
  f.settings.admin_field_label = 'Akkoord privacyverklaring en regels';
  f.settings.tnc_html = 'Ik heb de <a href="/privacyverklaring/" target="_blank">privacyverklaring</a> en de <a href="/wp-content/themes/jvw-loonopzand/assets/docs/regels-en-afspraken-kaartverkoop.pdf" target="_blank">regels en afspraken</a> gelezen en ga akkoord.';
  f.settings.validation_rules.required = { value: true, message: 'Je moet akkoord gaan om je in te schrijven' };
  return f;
}
function submit(text) {
  return {
    uniqElKey: key(), element: 'button', attributes: { type: 'submit', class: '' },
    settings: { align: 'left', button_style: 'default', container_class: '', help_message: '', background_color: '#612E76', button_size: 'md', color: '#ffffff', button_ui: { type: 'default', text, img_url: '' } },
    editor_options: { title: 'Submit Button' },
  };
}
const naam = (pre, label) => cols(
  field('input_text', pre + 'voornaam', 'Voornaam' + label, { required: true }),
  field('input_text', pre + 'tussenvoegsel', 'Tussenvoegsel' + label),
  field('input_text', pre + 'achternaam', 'Achternaam' + label, { required: true }),
);
const adres = (verplichtPostcode) => [
  cols(field('input_text', 'straatnaam', 'Straatnaam', { required: true }), field('input_text', 'huisnummer', 'Huisnummer', { required: true })),
  cols(field('input_text', 'postcode', 'Postcode', { required: verplichtPostcode }), field('input_text', 'woonplaats', 'Woonplaats', { required: verplichtPostcode })),
];
const SCHOLEN = ['De Blokkendoos', 'De Lage Weijkens', 'De Vlinderboom', 'Anders'];
const GROEPEN = ['Groep 1', 'Groep 2', 'Groep 3', 'Groep 4', 'Groep 5', 'Groep 6', 'Groep 7', 'Groep 8'];


const MAX_KINDEREN = 8;
const NUMMERS = Array.from({ length: MAX_KINDEREN }, (_, i) => i + 1);
const ALLERGIE = ['Gluten', 'Ei', 'Pinda', 'Noten', 'Lactose', 'Specifieke zonnebrand', 'Vegetarisch', 'Eet geen varkensvlees', 'Overig'];
function kindBlok(n) {
  const p = 'kind' + n + '_';
  const ZICHT = ['aantal_kinderen', '>=', String(n)];
  const en = (...c) => [ZICHT, ...c];
  const metKind = (list) => list.map((f) => {
    if (f.columns) f.columns.forEach((c) => metKind(c.fields));
    else if (f.settings && f.settings.label) f.settings.admin_field_label = 'Kind ' + n + ': ' + f.settings.label;
    return f;
  });
  return metKind([
    html(p + 'kop', '<h3>Kind ' + n + '</h3>', [ZICHT]),
    cols({ __cond: [ZICHT] },
      field('input_text', p + 'voornaam', 'Voornaam', { required: true }),
      field('input_text', p + 'tussenvoegsel', 'Tussenvoegsel'),
      field('input_text', p + 'achternaam', 'Achternaam', { required: true }),
    ),
    cols({ __cond: [ZICHT] },
      field('input_date', p + 'geboortedatum', 'Geboortedatum', { required: true }),
      field('select', p + 'school', 'School', { required: true, options: SCHOLEN, placeholderSelect: '- Kies een school -' }),
    ),
    field('select', p + 'groep', 'In welke groep zat dit kind dit schooljaar?', { required: true, options: GROEPEN, placeholderSelect: '- Kies een groep -', help: 'De groep vóór de zomervakantie bepaalt de bouw.', cond: en([p + 'school', '!=', 'Anders']) }),
    field('input_text', p + 'school_anders', 'Welke school en groep?', { required: true, placeholder: 'Bijv. De Regenboog, groep 5', cond: en([p + 'school', '=', 'Anders']) }),
    field('input_radio', p + 'groepje', 'In het groepje bij kinderen uit de klas?', { required: true, options: ['Kinderen uit de klas', 'Specifieke namen'], cond: [ZICHT] }),
    field('textarea', p + 'groepje_namen', 'Bij wie wil dit kind graag in het groepje?', { placeholder: 'Namen van vriendjes of vriendinnetjes', cond: en([p + 'groepje', '=', 'Specifieke namen']) }),
    field('input_checkbox', p + 'allergieen', 'Allergieën of dieetwensen', { options: ALLERGIE, cond: [ZICHT] }),
    field('textarea', p + 'allergie_toelichting', 'Toelichting allergie of dieet', { cond: en([p + 'allergieen', 'contains', 'Overig']) }),
  ]);
}

const DAGDELEN = ['Zaterdagochtend (opbouwen)', 'Maandagochtend', 'Maandagmiddag', 'Dinsdagochtend', 'Dinsdagmiddag', 'Dinsdagavond: collecte', 'Woensdagochtend', 'Woensdagmiddag', 'Donderdagochtend', 'Donderdagmiddag', 'Vrijdag'];
const DAG = [['soort_hulp', '=', 'Daghulp']];
const WEEK = [['soort_hulp', '=', 'Weekhulp']];

const forms = [
  {
    title: 'Inschrijven kinderen',
    fields: [
      html('intro', '<p>Schrijf hier in één keer al je kinderen in voor de zomerweek van Jeugdvakantiewerk. Vul eerst je eigen gegevens in en kies daarna hoeveel kinderen je inschrijft.</p>'),
      html('kop_ouder', '<h3>Ouder of verzorger</h3>'),
      naam('ouder_', ''),
      ...adres(true),
      cols(
        field('input_text', 'telefoon_1', 'Telefoon 1', { required: true, type: 'tel' }),
        field('input_text', 'telefoon_2', 'Telefoon 2 (bijv. andere ouder)', { type: 'tel' }),
      ),
      field('input_email', 'email', 'E-mailadres', { required: true, help: 'Hierop krijg je de bevestiging en het programmaboekje.' }),
      field('select', 'aantal_kinderen', 'Hoeveel kinderen schrijf je in?', { required: true, options: NUMMERS.map(String), placeholderSelect: '- Kies -', help: 'Meer dan ' + MAX_KINDEREN + ' kinderen? Vul het formulier dan twee keer in.' }),
      ...NUMMERS.flatMap(kindBlok),
      html('betalen', '<p class="jvw-notice"><strong>Betalen:</strong> de bijdrage is [jvw_prijs] per kind. In de echte versie zie je hier het totaalbedrag en betaal je direct met iDEAL (via Mollie). Dit is een testformulier, er wordt nog niets afgeschreven.</p>'),
      privacy(),
    ],
    submit: 'Kinderen inschrijven',
    bevestiging: '<p><strong>Bedankt!</strong> De inschrijving van je kind(eren) is ontvangen. Je krijgt een bevestiging per mail.</p>',
  },
  {
    title: 'Aanmelden vrijwilligers',
    fields: [
      html('intro', '<p>Fijn dat je wilt helpen! Kies eerst hoe je wilt meehelpen.</p>'),
      (() => {
        const f = field('input_radio', 'soort_hulp', 'Hoe wil je helpen?', { required: true, options: ['Daghulp', 'Weekhulp'] });
        f.settings.advanced_options = [
          { label: 'Daghulp: ik help één of meer dagdelen mee bij de activiteiten, het toneel of het materiaal', value: 'Daghulp', calc_value: '' },
          { label: 'Weekhulp: ik begeleid de hele week een groepje kinderen', value: 'Weekhulp', calc_value: '' },
        ];
        return f;
      })(),
      naam('', ''),
      cols(
        field('input_date', 'geboortedatum', 'Geboortedatum', { required: true }),
        field('input_text', 'woonplaats', 'Woonplaats'),
      ),
      cols({ __cond: WEEK },
        field('input_text', 'straatnaam', 'Straatnaam', { required: true }),
        field('input_text', 'huisnummer', 'Huisnummer', { required: true }),
        field('input_text', 'postcode', 'Postcode'),
      ),
      cols(
        field('input_text', 'telefoon', 'Telefoon', { required: true, type: 'tel' }),
        field('input_email', 'email', 'E-mail', { required: true }),
      ),

      html('uitleg_dag', '<h3>Daghulp</h3><p>Heb je een voorkeur? Leeg laten mag ook, dan delen wij je in waar je het meest van waarde bent.</p>', DAG),
      cols({ __cond: DAG },
        field('select', 'dag_voorkeur_1', 'Eerste voorkeur', { options: ['Toneel', 'Materiaal', 'Activiteitenbegeleiding', 'Geen voorkeur'], placeholderSelect: '- Geen voorkeur -' }),
        field('select', 'dag_voorkeur_2', 'Tweede voorkeur', { options: ['Toneel', 'Materiaal', 'Activiteitenbegeleiding', 'Geen voorkeur'], placeholderSelect: '- Geen voorkeur -' }),
      ),
      field('input_checkbox', 'beschikbaarheid', 'Op welke dagdelen kun je helpen?', { required: true, options: DAGDELEN, cond: DAG }),

      html('uitleg_week', '<h3>Weekhulp</h3><p>Als groepsbegeleider ben je de hele week bij hetzelfde groepje van ongeveer 10 kinderen, samen met een tweede begeleider. De kleuren horen bij de groepen: <strong>Geel</strong> groep 1-2, <strong>Blauw</strong> 3-4, <strong>Rood</strong> 5-6, <strong>Groen</strong> 7-8 (met overnachting).</p>', WEEK),
      cols({ __cond: WEEK },
        field('select', 'week_voorkeur_1', 'Eerste voorkeur bouw', { options: ['Geel', 'Blauw', 'Rood', 'Groen', 'Geen voorkeur'], placeholderSelect: '- Geen voorkeur -' }),
        field('select', 'week_voorkeur_2', 'Tweede voorkeur bouw', { options: ['Geel', 'Blauw', 'Rood', 'Groen', 'Geen voorkeur'], placeholderSelect: '- Geen voorkeur -' }),
      ),
      field('select', 'jaren', 'Hoeveel jaar ben je al vrijwilliger?', { options: ['Eerste keer', '1', '2', '3', '4', '5', 'Langer'], placeholderSelect: '- Kies -', cond: WEEK }),
      field('input_checkbox', 'week_extra', 'Kun je ook helpen bij', { options: ['Zaterdagochtend (opbouwen)', 'Dinsdagavond: collecte'], cond: WEEK }),

      field('textarea', 'opmerking', 'Opmerking', { help: 'Bijvoorbeeld met wie je graag samenwerkt, of wanneer je niet kunt.' }),
      privacy(),
    ],
    submit: 'Aanmelden als vrijwilliger',
    bevestiging: '<p><strong>Bedankt voor je aanmelding!</strong> We nemen contact met je op.</p>',
  },
];

// Voorbeeld-bevestigingsmails (gratis versie). Met Pro + Mollie: de mail aan ouders pas na geslaagde betaling sturen.
const AFZENDER = { fromName: 'Jeugdvakantiewerk Loon op Zand', fromEmail: '', replyTo: 'info@jeugdvakantiewerkloonopzand.nl', bcc: '' };
const ONDERTEKENING = '<p>Hartelijke groet,<br>Stichting Jeugdvakantiewerk Loon op Zand</p><p style="color:#777;font-size:13px">Vragen? Beantwoord deze mail of mail naar info@jeugdvakantiewerkloonopzand.nl.</p>';
const mail = (name, to, subject, message, voorwaarden) => ({
  name, enabled: true, email_template: '', ...AFZENDER,
  sendTo: { type: to === 'beheer' ? 'email' : 'field', email: to === 'beheer' ? '{wp.admin_email}' : '', field: to === 'beheer' ? '' : to, routing: [{ email: null, field: null, operator: '=', value: null }] },
  subject, message,
  conditionals: voorwaarden ? cond(voorwaarden) : { status: false, type: 'all', conditions: [{ field: null, operator: '=', value: null }] },
});
const MAILS = {
  'Inschrijven kinderen': [
    mail('Bevestiging aan ouder', 'email', 'Inschrijving Jeugdvakantiewerk [jvw_jaar] ontvangen',
      '<p>Beste {inputs.ouder_voornaam},</p>'
      + '<p>Bedankt voor het inschrijven van {inputs.aantal_kinderen} kind(eren) voor Jeugdvakantiewerk Loon op Zand. Datum van de week: [jvw_week].</p>'
      + '<p><strong>Betalen:</strong> een kaartje kost [jvw_prijs] per kind. Je inschrijving is definitief zodra we de betaling hebben ontvangen.</p>'
      + '<p>De groepsindeling en het programmaboekje krijg je voor de zomervakantie per mail.</p>'
      + '<h3>Dit heb je ingevuld</h3>{all_data}'
      + '<p>Klopt er iets niet? Beantwoord dan deze mail.</p>' + ONDERTEKENING),
    mail('Melding aan bestuur', 'beheer', 'Nieuwe inschrijving: {inputs.ouder_voornaam} {inputs.ouder_achternaam} ({inputs.aantal_kinderen} kinderen)',
      '<p>Er is een nieuwe inschrijving binnengekomen.</p>{all_data}'),
  ],
  'Aanmelden vrijwilligers': [
    mail('Bevestiging daghulp', 'email', 'Bedankt voor je aanmelding als daghulp',
      '<p>Beste {inputs.voornaam},</p>'
      + '<p>Wat fijn dat je wilt meehelpen als <strong>daghulp</strong> tijdens Jeugdvakantiewerk [jvw_jaar] ([jvw_week kort="1" leeg="datum volgt nog"]). We kijken waar we je het beste kunnen inzetten en nemen voor de zomer contact met je op.</p>'
      + '<h3>Dit heb je ingevuld</h3>{all_data}' + ONDERTEKENING,
      [['soort_hulp', '=', 'Daghulp']]),
    mail('Bevestiging weekhulp', 'email', 'Bedankt voor je aanmelding als groepsbegeleider',
      '<p>Beste {inputs.voornaam},</p>'
      + '<p>Wat fijn dat je de hele week een groepje wilt begeleiden tijdens Jeugdvakantiewerk [jvw_jaar] ([jvw_week kort="1" leeg="datum volgt nog"]). Voor de zomer hoor je bij welke bouw en welk groepje je staat, en wanneer de begeleidersavond is.</p>'
      + '<h3>Dit heb je ingevuld</h3>{all_data}' + ONDERTEKENING,
      [['soort_hulp', '=', 'Weekhulp']]),
    mail('Melding aan bestuur', 'beheer', 'Nieuwe vrijwilliger ({inputs.soort_hulp}): {inputs.voornaam} {inputs.achternaam}',
      '<p>Er heeft zich een nieuwe vrijwilliger aangemeld.</p>{all_data}'),
  ],
};
async function zetMails(id, title) {
  const bestaand = await (await fetch(`/wp-json/fluentform/v1/settings/${id}?meta_key=notifications`, { headers: H })).json();
  for (const m of bestaand) await fetch(`/wp-json/fluentform/v1/settings/${id}?meta_id=${m.id}`, { method: 'DELETE', headers: H });
  for (const m of MAILS[title] || []) await fetch(`/wp-json/fluentform/v1/settings/${id}`, { method: 'POST', headers: H, body: JSON.stringify({ meta_key: 'notifications', value: JSON.stringify(m) }) });
}

const out = [];
for (const f of forms) {
  const created = await (await fetch('/wp-json/fluentform/v1/forms', { method: 'POST', headers: H, body: JSON.stringify({ title: f.title, type: 'form', predefined: 'blank_form', template_id: 'blank_form' }) })).json();
  const id = created.formId || created.id || (created.data && created.data.formId);
  const formFields = JSON.stringify({ fields: f.fields, submitButton: submit(f.submit) });
  const upd = await fetch('/wp-json/fluentform/v1/forms/' + id, { method: 'POST', headers: H, body: JSON.stringify({ title: f.title, formFields, status: 'published' }) });
  const g = await (await fetch(`/wp-json/fluentform/v1/settings/${id}/general`, { headers: H })).json();
  const gs = g.generalSettings;
  gs.confirmation.messageToShow = f.bevestiging;
  gs.layout.helpMessagePlacement = 'under_input';
  gs.restrictions.denyEmptySubmission.message = 'Vul het formulier in voordat je het verstuurt.';
  await fetch(`/wp-json/fluentform/v1/settings/${id}/general`, { method: 'POST', headers: H, body: JSON.stringify({ formSettings: JSON.stringify(gs), advancedValidationSettings: JSON.stringify(g.advancedValidationSettings || {}), delete_entry_on_submission: 'no' }) });
  await zetMails(id, f.title);
  out.push({ title: f.title, id, created: JSON.stringify(created).slice(0, 200), update: upd.status, updBody: (await upd.text()).slice(0, 200) });
}
window._jvwForms = forms;
out;
