<?php declare(strict_types=1);

/*
 You may not change or alter any portion of this comment or credits
 of supporting developers from this source code or any supporting source code
 which is considered copyrighted (c) material of the original comment or credit authors.

 This program is distributed in the hope that it will be useful,
 but WITHOUT ANY WARRANTY; without even the implied warranty of
 MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
*/

/**
 * wgEvents module for xoops
 *
 * @copyright    2021 XOOPS Project (https://xoops.org)
 * @license      GPL 2.0 or later
 * @package      wgevents
 * @author       Goffy - Wedega - Email:webmaster@wedega.com - Website:https://xoops.wedega.com
 */

require_once __DIR__ . '/admin.php';

// ---------------- Main ----------------
\define('_MD_WGEVENTS_INDEX', 'Übersicht Veranstaltungen');
\define('_MD_WGEVENTS_TITLE', 'Veranstaltungen');
\define('_MD_WGEVENTS_DESC', 'This module is for doing following...');
\define('_MD_WGEVENTS_INDEX_DESC', 'Welcome to the homepage of your new module wgEvents!<br>This description is only visible on the homepage of this module.');
\define('_MD_WGEVENTS_NO_PDF_LIBRARY', 'Libraries TCPDF not there yet, upload them in root/Frameworks');
\define('_MD_WGEVENTS_NO', 'Nein');
\define('_MD_WGEVENTS_BROKEN', 'Als defekt melden');
\define('_MD_WGEVENTS_DATECREATED', 'Erstelldatum');
\define('_MD_WGEVENTS_SUBMITTER', 'Einsender');
\define('_MD_WGEVENTS_WEIGHT', 'Reihung');
\define('_MD_WGEVENTS_ACTION', 'Aktion');
\define('_MD_WGEVENTS_INDEX_THEREARE', 'Es gibt %s Veranstaltungen');
\define('_MD_WGEVENTS_INDEX_THEREARENT_EVENTS', 'Es gibt keine Veranstaltungen');
\define('_MD_WGEVENTS_INDEX_THEREARENT_EVENTS_FILTER', 'Es gibt keine Veranstaltungen zur gewählten Filtereinstellung');
\define('_MD_WGEVENTS_INDEX_THEREARENT_CATS', 'Es gibt keine Kategorien');
\define('_MD_WGEVENTS_INDEX_LATEST_LIST', 'Letzte Veranstaltungen');
// ---------------- Buttons ----------------
\define('_MD_WGEVENTS_DETAILS', 'Details anzeigen');
\define('_MD_WGEVENTS_PRINT', 'Drucken');
\define('_MD_WGEVENTS_READMORE', 'Mehr lesen');
\define('_MD_WGEVENTS_READLESS', 'Weniger lesen');
\define('_MD_WGEVENTS_SEND_ALL', 'An alle senden');
\define('_MD_WGEVENTS_APPLY_FILTER', 'Filter anwenden');
\define('_MD_WGEVENTS_SELECT_ALL', 'Alle (nicht) auswählen');
// Status
\define('_MD_WGEVENTS_STATUS', 'Status');
\define('_MD_WGEVENTS_STATUS_NONE', 'Kein Status');
\define('_MD_WGEVENTS_STATUS_OFFLINE', 'Offline');
\define('_MD_WGEVENTS_STATUS_ONLINE', 'Online');
\define('_MD_WGEVENTS_STATUS_SUBMITTED', 'Eingesendet');
\define('_MD_WGEVENTS_STATUS_VERIFIED', 'Verifiziert');
\define('_MD_WGEVENTS_STATUS_APPROVED', 'Bestätigt');
\define('_MD_WGEVENTS_STATUS_LOCKED', 'Gesperrt');
\define('_MD_WGEVENTS_STATUS_CANCELED', 'Abgesagt');
\define('_MD_WGEVENTS_STATUS_PENDING', 'Wartend');
\define('_MD_WGEVENTS_STATUS_PROCESSING', 'In Bearbeitung');
\define('_MD_WGEVENTS_STATUS_DONE', 'Erledigt');
// ---------------- Contents ----------------
// Event
\define('_MD_WGEVENTS_EVENT', 'Veranstaltung');
\define('_MD_WGEVENTS_EVENT_DETAILS', 'Details der Veranstaltung');
\define('_MD_WGEVENTS_EVENT_ADD', 'Veranstaltung hinzufügen');
\define('_MD_WGEVENTS_EVENT_EDIT', 'Veranstaltung bearbeiten');
\define('_MD_WGEVENTS_EVENT_DELETE', 'Veranstaltung löschen');
\define('_MD_WGEVENTS_EVENT_DELETE_ERR', 'Das Löschen der Veranstaltung ist nicht mehr zulässig, da bereits Anmeldungen vorliegen!<br>Bitte zuerst die bestehenden Anmeldungen löschen');
\define('_MD_WGEVENTS_EVENT_CLONE', 'Veranstaltung klonen');
\define('_MD_WGEVENTS_EVENT_CANCEL', 'Veranstaltung absagen');
\define('_MD_WGEVENTS_EVENT_SELECT', 'Veranstaltung auswählen');
\define('_MD_WGEVENTS_EVENTS', 'Veranstaltungen');
\define('_MD_WGEVENTS_EVENTS_LIST', 'Liste der Veranstaltungen');
\define('_MD_WGEVENTS_EVENTS_TITLE', 'Veranstaltungen Titel');
\define('_MD_WGEVENTS_EVENTS_DESC', 'Veranstaltungen Beschreibung');
\define('_MD_WGEVENTS_EVENTS_LISTCOMING', 'Kommende Veranstaltungen');
\define('_MD_WGEVENTS_EVENTS_LISTPAST', 'Vergangene Veranstaltungen');
\define('_MD_WGEVENTS_EVENTS_EXPORT', 'Veranstaltungen exportieren');
\define('_MD_WGEVENTS_EVENTS_FILTER_NB', 'Anzahl der Veranstaltungen');
// Caption of Event
\define('_MD_WGEVENTS_EVENT_ID', 'Id');
\define('_MD_WGEVENTS_EVENT_IDENTIFIER', 'Eindeutige Kennung der Veranstaltung');
\define('_MD_WGEVENTS_EVENT_CATID', 'Hauptkategorie');
\define('_MD_WGEVENTS_EVENT_SUBCATS', 'Unterkategorien');
\define('_MD_WGEVENTS_EVENT_NAME', 'Name');
\define('_MD_WGEVENTS_EVENT_LOGO', 'Logo');
\define('_MD_WGEVENTS_EVENT_LOGO_UPLOADS', 'Logos in deinem Verzeichnis:');
\define('_MD_WGEVENTS_EVENT_DESC', 'Beschreibung');
\define('_MD_WGEVENTS_EVENT_DATE', 'Datum');
\define('_MD_WGEVENTS_EVENT_DATEFROM', 'Datum von');
\define('_MD_WGEVENTS_EVENT_DATETO', 'Datum bis');
\define('_MD_WGEVENTS_EVENT_ALLDAY', 'Ganztags');
\define('_MD_WGEVENTS_EVENT_TODAY', 'Heute');
\define('_MD_WGEVENTS_EVENT_DATEUNTIL', 'bis');
\define('_MD_WGEVENTS_EVENT_CONTACT', 'Kontakt');
\define('_MD_WGEVENTS_EVENT_EMAIL', 'E-Mail');
\define('_MD_WGEVENTS_EVENT_EMAIL_SENDTO', 'E-Mail an der Veranstalter senden');
\define('_MD_WGEVENTS_EVENT_EMAIL_SENDREQUEST', 'Anfrage zur Veranstaltung: ');
\define('_MD_WGEVENTS_EVENT_LOCATION', 'Ort');
\define('_MD_WGEVENTS_EVENT_LOCGMLAT', 'Ort Latitude');
\define('_MD_WGEVENTS_EVENT_LOCGMLON', 'Ort Longitude');
\define('_MD_WGEVENTS_EVENT_LOCGMZOOM', 'Zoom-Faktor');
\define('_MD_WGEVENTS_EVENT_FEE', 'Gebühr');
\define('_MD_WGEVENTS_EVENT_FEE_VAL_PH', 'Betrag');
\define('_MD_WGEVENTS_EVENT_FEE_DESC_PH', 'Beschreibung eingeben (z.B. Kinder 0 - 6 Jahre)');
\define('_MD_WGEVENTS_EVENT_FEE_ADD', 'Eine weitere Gebühr hinzufügen');
\define('_MD_WGEVENTS_EVENT_FEE_REMOVE', 'Diese Gebühr entfernen');
\define('_MD_WGEVENTS_EVENT_FEETYPE', 'Art der Gebühr');
\define('_MD_WGEVENTS_EVENT_FEETYPE_DECLARED', 'Laut Angabe');
\define('_MD_WGEVENTS_EVENT_FEETYPE_FREE', 'Teilnahme kostenlos');
\define('_MD_WGEVENTS_EVENT_FEETYPE_NONDECL', 'Keine direkte Angabe');
\define('_MD_WGEVENTS_EVENT_PAYMENTINFO', 'Zahlungshinweis');
\define('_MD_WGEVENTS_EVENT_REGISTER_USE', 'Anmeldesystem verwenden');
\define('_MD_WGEVENTS_EVENT_REGISTER_FROM', 'Anmeldung vom');
\define('_MD_WGEVENTS_EVENT_REGISTER_TO', 'Anmeldung bis');
\define('_MD_WGEVENTS_EVENT_REGISTER_MAX', 'Maximale Teilnehmeranzahl');
\define('_MD_WGEVENTS_EVENT_REGISTER_MAX_DESC', '0 bedeutet kein Limit');
\define('_MD_WGEVENTS_EVENT_REGISTER_MAX_UNLIMITED', 'unlimitiert');
\define('_MD_WGEVENTS_EVENT_REGISTER_LISTWAIT', 'Wartelisten verwenden');
\define('_MD_WGEVENTS_EVENT_REGISTER_LISTWAIT_DESC', 'Wenn Du diese Funkion verwendest, dann werden angemeldete Personen nach Erreichen der Maximalteilnehmerzahl automatisch auf eine Warteliste gesetzt');
\define('_MD_WGEVENTS_EVENT_REGISTER_AUTOACCEPT', 'Automatische Annahme');
\define('_MD_WGEVENTS_EVENT_REGISTER_AUTOACCEPT_DESC', 'Wenn Du diese Funkion verwendest, dann werden alle Anmeldungen automatisch als bestätigt angenommen. Bei Nein muss jede Anmeldung separat bestätigt werden.');
\define('_MD_WGEVENTS_EVENT_REGISTER_NOTIFY', 'Benachrichtigung');
\define('_MD_WGEVENTS_EVENT_REGISTER_NOTIFY_DESC', 'Bitte die E-Mail-Adresse(n) eingeben, welche über neue Anmeldungen und Änderungen informiert werden sollen.&#013;&#010;Bitte für jede E-Mail-Adrresse eine neue Zeile verwenden.');
\define('_MD_WGEVENTS_EVENT_REGISTER_SENDERMAIL', 'Mail-Adresse Absender');
\define('_MD_WGEVENTS_EVENT_REGISTER_SENDERMAIL_DESC', 'Mail-Adresse Absender für Bestätigungsmails');
\define('_MD_WGEVENTS_EVENT_REGISTER_SENDERMAIL_ERR', 'Im Falle der Verwendung der Registrierung muss die Mail-Adresse Absender für Bestätigungsmails befüllt sein!');
\define('_MD_WGEVENTS_EVENT_REGISTER_SENDERNAME', 'Name Absender');
\define('_MD_WGEVENTS_EVENT_REGISTER_SENDERNAME_DESC', 'Anzuzeigender Name des Absenders für Bestätigungsmails');
\define('_MD_WGEVENTS_EVENT_REGISTER_SIGNATURE', 'Signatur');
\define('_MD_WGEVENTS_EVENT_REGISTER_SIGNATURE_DESC', 'Bitte Signatur eingeben, die für Bestätigungsmails verwendet werden soll');
\define('_MD_WGEVENTS_EVENT_REGISTER_FORCEVERIF', 'Mailbestätigung verlangen');
\define('_MD_WGEVENTS_EVENT_REGISTER_FORCEVERIF_DESC', 'Wenn Du diese Option auswählst, dann muss bei der Anmeldung eine E-Mail-Adresse eingegeben werden und der Anmelder erhält eine Mail mit Bestätigungscode, der zurückgesendet werden muss.');
\define('_MD_WGEVENTS_EVENT_REGISTER_FORCEVERIF_INFO', 'Der Veranstalter verlangt eine Mailbestätigung, daher ist die Angabe einer E-Mail-Adresse zwingend erforderlich. Du erhälst nach jeder Anmeldung eine E-Mail mit einem Link, mit dem Du Deine Anmeldung bestätigen musst.');
\define('_MD_WGEVENTS_EVENT_GALID', 'Bildergalerie Id');
\define('_MD_WGEVENTS_EVENT_GALLERY', 'Bildergalerie');
\define('_MD_WGEVENTS_EVENT_GM_SHOW', 'Ort auf Karte anzeigen');
\define('_MD_WGEVENTS_EVENT_GM_GETCOORDS', 'Koordinaten ermitteln');
\define('_MD_WGEVENTS_EVENT_GM_APPLYCOORDS', 'Koordinaten übernehmen');
\define('_MD_WGEVENTS_EVENT_INFORM_MODIF', 'Teilnehmer informieren');
\define('_MD_WGEVENTS_EVENT_INFORM_MODIF_DESC', 'Sollen die Teilnehmer per Mail über Änderungen der Veranstaltung informiert werden?');
\define('_MD_WGEVENTS_EVENT_URL', 'Webseite');
\define('_MD_WGEVENTS_EVENT_GROUPS', 'Anzeige für Gruppen');
\define('_MD_WGEVENTS_EVENT_GROUPS_DESC', 'Definiere, welche Gruppen diese Veranstaltung sehen sollen');
\define('_MD_WGEVENTS_EVENT_GROUPS_ALL', 'Alle Gruppen');
\define('_MD_WGEVENTS_EVENT_CLONE_QUESTION', 'Vorhandene Fragen auch duplizieren');
\define('_MD_WGEVENTS_EVENT_DATE_ERROR1', "Das Datum 'Datum bis' war kleiner als 'Datum von' und wurde angepasst!");
\define('_MD_WGEVENTS_EVENT_DATE_ERROR2', "Das Datum 'Anmeldung bis' war kleiner als 'Anmeldung von' und wurde angepasst!");
\define('_MD_WGEVENTS_EVENT_URL_REGISTRATION', 'Url für externe Anmeldung');
\define('_MD_WGEVENTS_EVENT_URL_REGISTRATION_PH', 'Bitte vollständigen Url inklusive https:// eingeben');
// Categories
\define('_MD_WGEVENTS_CATEGORY_LOGO', 'Logo');
\define('_MD_WGEVENTS_CATEGORY_NOEVENTS', 'Keine Veranstaltungen verfügbar');
\define('_MD_WGEVENTS_CATEGORY_EVENT', '1 Veranstaltung');
\define('_MD_WGEVENTS_CATEGORY_EVENTS', '%s Veranstaltungen');
\define('_MD_WGEVENTS_CATEGORY_FILTER', 'Filter nach Kategorien:');
// Registration
\define('_MD_WGEVENTS_REGISTRATION', 'Anmeldung');
\define('_MD_WGEVENTS_REGISTRATION_DETAILS', 'Details Anmeldung');
\define('_MD_WGEVENTS_REGISTRATION_ADD', 'Anmeldung hinzufügen');
\define('_MD_WGEVENTS_REGISTRATION_EDIT', 'Anmeldung bearbeiten');
\define('_MD_WGEVENTS_REGISTRATION_DELETE', 'Anmeldung löschen');
\define('_MD_WGEVENTS_REGISTRATION_CLONE', 'Anmeldung duplizieren');
\define('_MD_WGEVENTS_REGISTRATION_GOTO', 'Zur Anmeldung');
\define('_MD_WGEVENTS_REGISTRATIONS', 'Anmeldungen');
\define('_MD_WGEVENTS_REGISTRATIONS_LIST', 'Liste der Anmeldungen');
\define('_MD_WGEVENTS_REGISTRATIONS_TITLE', 'Anmeldungstitel');
\define('_MD_WGEVENTS_REGISTRATIONS_DESC', 'Anmeldungsbeschreibung');
\define('_MD_WGEVENTS_REGISTRATIONS_MYLIST', 'Liste meiner Anmeldungen');
\define('_MD_WGEVENTS_REGISTRATIONS_THEREARENT', 'Es sind keine Anmeldungen für den aktuellen Benutzer bzw. zu der aktuellen IP-Adresse vorhanden');
\define('_MD_WGEVENTS_REGISTRATIONS_CURR', 'Anmeldungen derzeit');
\define('_MD_WGEVENTS_REGISTRATIONS_NBCURR_0', 'Derzeit liegen keine Anmeldungen vor');
\define('_MD_WGEVENTS_REGISTRATIONS_NBCURR', '%s von %s verfügbaren Plätzen bereits belegt');
\define('_MD_WGEVENTS_REGISTRATIONS_NBCURR_INDEX', '%s von %s belegt');
\define('_MD_WGEVENTS_REGISTRATIONS_FULL', 'ausgebucht');
\define('_MD_WGEVENTS_REGISTRATIONS_FULL_LISTWAIT', 'Anmeldung auf Warteliste möglich');
\define('_MD_WGEVENTS_REGISTRATION_TOEARLY', 'Entschuldigung, aber die Anmeldung ist erst ab %s möglich');
\define('_MD_WGEVENTS_REGISTRATION_TOLATE', 'Entschuldigung, aber die Anmeldung ist seit %s nicht mehr möglich');
// Caption of Registration
\define('_MD_WGEVENTS_REGISTRATION_ID', 'Id');
\define('_MD_WGEVENTS_REGISTRATION_EVID', 'Veranstaltung');
\define('_MD_WGEVENTS_REGISTRATION_SALUTATION', 'Anrede');
\define('_MD_WGEVENTS_REGISTRATION_SALUTATION_MEN', 'Herr');
\define('_MD_WGEVENTS_REGISTRATION_SALUTATION_WOMEN', 'Frau');
\define('_MD_WGEVENTS_REGISTRATION_FIRSTNAME', 'Vorname');
\define('_MD_WGEVENTS_REGISTRATION_FIRSTNAME_PLACEHOLDER', 'Bitte Vorname des Teilnehmers/der Teilnehmerin eingeben');
\define('_MD_WGEVENTS_REGISTRATION_LASTNAME', 'Familienname');
\define('_MD_WGEVENTS_REGISTRATION_LASTNAME_PLACEHOLDER', 'Bitte Familienname des Teilnehmers/der Teilnehmerin eingeben');
\define('_MD_WGEVENTS_REGISTRATION_EMAIL', 'E-Mail');
\define('_MD_WGEVENTS_REGISTRATION_EMAIL_PLACEHOLDER', 'Bitte E-Mail eingeben');
\define('_MD_WGEVENTS_REGISTRATION_EMAIL_CONFIRM', 'Bestätigung oder Informationen über Änderungen per Mail senden?');
\define('_MD_WGEVENTS_REGISTRATION_GDPR', 'Datenschutz');
\define('_MD_WGEVENTS_REGISTRATION_GDPR_VALUE', 'Die Daten werden nur zum Zwecke der Abwicklung der Veranstaltung gespeichert.
Die Daten werden nicht an Dritte weitergegeben.
Die Daten werden ein halbes Jahr nach der Veranstaltung gelöscht.
Während der Veranstaltung wird fotografiert, und die Bilder können auch in unseren öffentlichen Medien verwendet werden.
Eine Teilnahme an der Veranstaltung ohne Zustimmung zu diesen Bestimmungen ist leider nicht möglich.
');
\define('_MD_WGEVENTS_REGISTRATION_IP', 'Ip-Adresse');
\define('_MD_WGEVENTS_REGISTRATION_FINANCIAL', 'Zahlungsstatus');
\define('_MD_WGEVENTS_REGISTRATION_FINANCIAL_UNPAID', 'Offen');
\define('_MD_WGEVENTS_REGISTRATION_FINANCIAL_PAID', 'Bezahlt');
\define('_MD_WGEVENTS_REGISTRATION_FINANCIAL_CHANGE_0','Status auf unbezahlt ändern');
\define('_MD_WGEVENTS_REGISTRATION_FINANCIAL_CHANGE_1','Status auf bezahlt ändern');
\define('_MD_WGEVENTS_REGISTRATION_PAIDAMOUNT', 'Bezahlter Betrag');
\define('_MD_WGEVENTS_REGISTRATION_LISTWAIT', 'Warteliste');
\define('_MD_WGEVENTS_REGISTRATION_LISTWAIT_TAKEOVER', 'Von Warteliste übernehmen');
\define('_MD_WGEVENTS_REGISTRATION_LISTWAIT_Y', 'Auf Warteliste');
\define('_MD_WGEVENTS_REGISTRATION_LISTWAIT_N', 'Auf endgültiger Teilnehmerliste');
\define('_MD_WGEVENTS_REGISTRATION_VERIFKEY', 'Verifizierungsschlüssel');
\define('_MD_WGEVENTS_REGISTRATION_CONFIRM', 'Teilnahme bestätigen');
\define('_MD_WGEVENTS_REGISTRATION_CHANGED','Daten Registrierung erfolgreich geändert');
\define('_MD_WGEVENTS_REGISTRATION_DATECREATED','Datum der Anmeldung');
\define('_MD_WGEVENTS_REGISTRATION_INFO_SPAM','Eine Bestätigung über die Anmeldung wurde per Mail versendet.<br>Sollten Sie die Mail nicht erhalten, dann überprüfen Sie bitte Ihren Spam-Ordner.<br>Sollten Sie die Mail innerhalb von 24 Stunden nicht erhalten, dann kontaktieren Sie bitte den Veranstalter');
// Question
\define('_MD_WGEVENTS_QUESTION', 'Fragen');
\define('_MD_WGEVENTS_QUESTION_ADD', 'Frage hinzufügen');
\define('_MD_WGEVENTS_QUESTION_EDIT', 'Frage bearbeiten');
\define('_MD_WGEVENTS_QUESTION_DELETE', 'Frage löschen');
\define('_MD_WGEVENTS_QUESTION_CLONE', 'Frage duplizieren');
\define('_MD_WGEVENTS_QUESTIONS', 'Fragen für Anmeldung');
\define('_MD_WGEVENTS_QUESTIONS_LIST', 'Liste der Fragen');
\define('_MD_WGEVENTS_QUESTIONS_TITLE', 'Frage Titel');
\define('_MD_WGEVENTS_QUESTIONS_DESC', 'Frage Beschreibung');
\define('_MD_WGEVENTS_QUESTIONS_CREATE', 'Fragen erstellen');
\define('_MD_WGEVENTS_QUESTIONS_PREVIEW', 'Vorschau Anmeldeformular anzeigen');
\define('_MD_WGEVENTS_QUESTIONS_CURR', 'Anzahl der aktuellen Fragen');
// Caption of Question
\define('_MD_WGEVENTS_QUESTION_ID', 'Id');
\define('_MD_WGEVENTS_QUESTION_EVID', 'Veranstaltung');
\define('_MD_WGEVENTS_QUESTION_TYPE', 'Typ');
\define('_MD_WGEVENTS_QUESTION_CAPTION', 'Beschriftung');
\define('_MD_WGEVENTS_QUESTION_CAPTION_DESC', 'Die Beschriftung wird als Feldbezeichnung und als Spaltenüberschrift bei den Ausgabetabellen verwendet');
\define('_MD_WGEVENTS_QUESTION_DESC', 'Beschreibung');
\define('_MD_WGEVENTS_QUESTION_DESC_DESC', 'Die Beschreibung wird beim Feld als Erläuterung angezeigt');
\define('_MD_WGEVENTS_QUESTION_VALUE', 'Werte');
\define('_MD_WGEVENTS_QUESTION_PLACEHOLDER', 'Platzhalter');
\define('_MD_WGEVENTS_QUESTION_PLACEHOLDER_DESC', 'Platzhalter werden in Texteingabefelder als Info angezeigt');
\define('_MD_WGEVENTS_QUESTION_VALUE_DESC', 'Bitte die zulässigen Werte für das ausgewählte Formularfeld eingeben. Bei Auswahl- und Kombinationsfeldern für jede Option eine neue Zeile verwenden');
\define('_MD_WGEVENTS_QUESTION_REQUIRED', 'Erforderlich');
\define('_MD_WGEVENTS_QUESTION_REQUIRED_DESC', 'Wenn erforderlich auf Ja gesetzt wird, dann muss dieses Feld vom Anmelder befüllt werden');
\define('_MD_WGEVENTS_QUESTION_PRINT', 'Drucken');
\define('_MD_WGEVENTS_QUESTION_PRINT_DESC', 'Dieses Feld in den Listen anzeigen/drucken?<br>Nein bedeutet, dass dieses Feld nur bei der Anmeldemaske angezeigt wird.');
// Answer
\define('_MD_WGEVENTS_ANSWER', 'Antwort');
\define('_MD_WGEVENTS_ANSWER_ADD', 'Antwort hinzufügen');
\define('_MD_WGEVENTS_ANSWER_EDIT', 'Antwort bearbeiten');
\define('_MD_WGEVENTS_ANSWER_DELETE', 'Antwort löschen');
\define('_MD_WGEVENTS_ANSWER_CLONE', 'Antwort duplizieren');
\define('_MD_WGEVENTS_ANSWERS', 'Antworten');
\define('_MD_WGEVENTS_ANSWERS_LIST', 'Liste der Antworten');
\define('_MD_WGEVENTS_ANSWERS_TITLE', 'Antwort Titel');
\define('_MD_WGEVENTS_ANSWERS_DESC', 'Antworten Beschreibung');
\define('_MD_WGEVENTS_ANSWERS_CURR', 'Anzahl der aktuellen Antworten');
// Caption of Answer
\define('_MD_WGEVENTS_ANSWER_ID', 'Id');
\define('_MD_WGEVENTS_ANSWER_EVID', 'Veranstaltung Id');
\define('_MD_WGEVENTS_ANSWER_REGID', 'Anmeldung Id');
\define('_MD_WGEVENTS_ANSWER_QUEID', 'Frage Id');
\define('_MD_WGEVENTS_ANSWER_TEXT', 'Text');
// Textblock
\define('_MD_WGEVENTS_TEXTBLOCK', 'Textblock');
\define('_MD_WGEVENTS_TEXTBLOCK_ADD', 'Textblock hinzufügen');
\define('_MD_WGEVENTS_TEXTBLOCK_EDIT', 'Textblock bearbeiten');
\define('_MD_WGEVENTS_TEXTBLOCK_DELETE', 'Textblock löschen');
\define('_MD_WGEVENTS_TEXTBLOCK_CLONE', 'Textblock duplizieren');
\define('_MD_WGEVENTS_TEXTBLOCKS', 'Textblöcke');
\define('_MD_WGEVENTS_TEXTBLOCKS_LIST', 'Liste der Textblöcke');
\define('_MD_WGEVENTS_TEXTBLOCKS_TITLE', 'Textblöcke Titel');
\define('_MD_WGEVENTS_TEXTBLOCKS_DESC', 'Textblöcke Beschreibung');
\define('_MD_WGEVENTS_TEXTBLOCKS_THEREARENT', 'Derzeit sind keine Textblöcke verfügbar');
// Caption of Textblock
\define('_MD_WGEVENTS_TEXTBLOCK_ID', 'Id');
\define('_MD_WGEVENTS_TEXTBLOCK_CATID', 'Kategorie');
\define('_MD_WGEVENTS_TEXTBLOCK_NAME', 'Name');
\define('_MD_WGEVENTS_TEXTBLOCK_TEXT', 'Text');
\define('_MD_WGEVENTS_TEXTBLOCK_CLASS', 'Klasse');
\define('_MD_WGEVENTS_TEXTBLOCK_CLASS_PRIVATE', 'Privat');
\define('_MD_WGEVENTS_TEXTBLOCK_CLASS_PUBLIC', 'Öffentlich');
// Elements of Addtype
\define('_MD_WGEVENTS_FIELD_NONE', 'None');
\define('_MD_WGEVENTS_FIELD_LABEL', 'Infofeld');
\define('_MD_WGEVENTS_FIELD_TEXTBOX', 'Textfeld');
\define('_MD_WGEVENTS_FIELD_TEXTAREA', 'Mehrzeiliges Textfeld');
\define('_MD_WGEVENTS_FIELD_SELECTBOX', 'Dropdownliste');
\define('_MD_WGEVENTS_FIELD_COMBOBOX', 'Mehrfach-Auswahlliste');
\define('_MD_WGEVENTS_FIELD_CHECKBOX', 'Kontrollkästchen');
\define('_MD_WGEVENTS_FIELD_RADIO', 'Optionsfeld');
\define('_MD_WGEVENTS_FIELD_RADIOYN', 'Optionsfeld Ja/Nein');
\define('_MD_WGEVENTS_FIELD_DATE', 'Datumsfeld');
\define('_MD_WGEVENTS_FIELD_DATETIME', 'Datums-/Uhrzeitfeld');
\define('_MD_WGEVENTS_FIELD_NAME', 'Textfeld Name');
\define('_MD_WGEVENTS_FIELD_EMAIL', 'Textfeld E-Mail');
\define('_MD_WGEVENTS_FIELD_COUNTRY', 'Dropdownliste Land');
\define('_MD_WGEVENTS_FIELD_TEXTBLOCK', 'Textblock');
\define('_MD_WGEVENTS_FIELD_TEXTEDITOR', 'Text Editor');
// Submit
\define('_MD_WGEVENTS_SAVE', 'Speichern');
\define('_MD_WGEVENTS_EXEC', 'Ausführen');
\define('_MD_WGEVENTS_CONTINUE_QUESTIONY', 'Speichern und mit Anmeldeformular fortsetzen');
\define('_MD_WGEVENTS_GOTO_REGISTRATION', 'Zur Anmeldung');
\define('_MD_WGEVENTS_GOTO_QUESTIONS', 'Anmeldeformular bearbeiten');
\define('_MD_WGEVENTS_GOTO_EVENT', 'Zur Veranstaltung');
\define('_MD_WGEVENTS_GOTO_EVENTSLIST', 'Zur Veranstaltungsliste');
\define('_MD_WGEVENTS_OUTPUT_EXCEL', 'Ausgabe in Excel');
\define('_MD_WGEVENTS_OUTPUT_ICS', 'Ausgabe als ICS');
\define('_MD_WGEVENTS_ERROR_SAVE', 'Beim Speichern der Daten ist ein Fehler aufgetreten');
// Form
\define('_MD_WGEVENTS_FORM_OK', 'Erfolgreich gespeichert');
\define('_MD_WGEVENTS_FORM_DELETE_OK', 'Erfolgreich gelöscht');
\define('_MD_WGEVENTS_FORM_CANCEL_OK', 'Erfolgreich storniert');
\define('_MD_WGEVENTS_FORM_SURE_DELETE', "Willst du wirklich löschen: <b><span style='color : Red;'>%s </span></b>");
\define('_MD_WGEVENTS_FORM_SURE_RENEW', "Willst du wirklich aktualisieren: <b><span style='color : Red;'>%s </span></b>");
\define('_MD_WGEVENTS_INVALID_PARAM', 'Ungültiger Parameter');
\define('_MD_WGEVENTS_CONFIRMDELETE_TITLE', 'Löschen bestätigen');
\define('_MD_WGEVENTS_CONFIRMDELETE_LABEL', 'Willst du wirklich löschen:');
\define('_MD_WGEVENTS_CONFIRMDELETE_REGISTRATION', "Anmeldung für: <b><span style='color : Red;'>%s</span></b>");
\define('_MD_WGEVENTS_CONFIRMDELETE_TEXTBLOCK', "Textblock: <b><span style='color : Red;'>%s</span></b>");
\define('_MD_WGEVENTS_CONFIRMDELETE_EVENT', "Veranstaltung: <b><span style='color : Red;'>%s</span></b>");
\define('_MD_WGEVENTS_CONFIRMDELETE_QUESTION', "Zusatz-Anmeldefelder: <b><span style='color : Red;'>%s</span></b>");
\define('_MD_WGEVENTS_CONFIRMCANCEL_TITLE', 'Veranstaltung stornieren');
\define('_MD_WGEVENTS_CONFIRMCANCEL_LABEL', 'Willst du wirklich stornieren:');
\define('_MD_WGEVENTS_CONFIRMCANCEL_EVENT', "Achtung: Auch alle Anmeldungen werden automatisch storniert! Willst Du <b><span style='color : Red;'>%s</span></b> endgültig stornieren?");
// From Contact
\define('_MD_WGEVENTS_CONTACT_ALL', 'Alle Teilnehmer kontaktieren');
\define('_MD_WGEVENTS_CONTACT_MAILFROM', 'Absender');
\define('_MD_WGEVENTS_CONTACT_MAILTO', 'Empfänger');
\define('_MD_WGEVENTS_CONTACT_MAILCOPY', 'Kopie an mich senden');
\define('_MD_WGEVENTS_CONTACT_MAILSUBJECT', 'Betreff');
\define('_MD_WGEVENTS_CONTACT_ALL_MAILSUBJECT_TEXT', 'Information zu: %s');
\define('_MD_WGEVENTS_CONTACT_MAILBODY', 'Nachricht');
\define('_MD_WGEVENTS_CONTACT_ALL_SUCCESS', 'Mail an %s Teilnehmer erfolgreich versendet');
\define('_MD_WGEVENTS_CONTACT_ALL_PENDING', 'Mail an %s Teilnehmer sind in Warteschleife und werden demnächst versendet');
\define('_MD_WGEVENTS_CONTACT_ALL_ERROR', 'Beim Versenden der Mail an alle Teilnehmer ist leider ein Fehler aufgetreten');
\define('_MD_WGEVENTS_CONTACT_ALL_TEST', 'Mail testen');
\define('_MD_WGEVENTS_CONTACT_ALL_TEST_BTN', 'Mail testweise nur an aktuellen Absender versenden');
\define('_MD_WGEVENTS_CONTACT_ALL_TEST_SUCCESS', 'Testmail erfolgreich versendet');
// calendar
\define('_MD_WGEVENTS_CAL_ITEMS', 'Kalender Einträge');
\define('_MD_WGEVENTS_CAL_EDITITEM', 'Eintrag bearbeiten');
\define('_MD_WGEVENTS_CAL_ADDITEM', 'Eintrag hinzufügen');
//navbar
\define('_MD_WGEVENTS_CAL_PREVMONTH', 'Vorheriges Monat');
\define('_MD_WGEVENTS_CAL_NEXTMONTH', 'Nächster Monat');
\define('_MD_WGEVENTS_CAL_PREVYEAR', 'Vorheriges Jahr');
\define('_MD_WGEVENTS_CAL_NEXTYEAR', 'Nächstes Jahr');
\define('_MD_WGEVENTS_CAL_GOTO', 'Monat/Jahr wechseln');
\define('_MD_WGEVENTS_CAL_SHOW', 'Anzeigen');
//days
\define('_MD_WGEVENTS_CAL_MIN_SUNDAY', 'So');
\define('_MD_WGEVENTS_CAL_MIN_MONDAY', 'Mo');
\define('_MD_WGEVENTS_CAL_MIN_TUESDAY', 'Di');
\define('_MD_WGEVENTS_CAL_MIN_WEDNESDAY', 'Mi');
\define('_MD_WGEVENTS_CAL_MIN_THURSDAY', 'Do');
\define('_MD_WGEVENTS_CAL_MIN_FRIDAY', 'Fr');
\define('_MD_WGEVENTS_CAL_MIN_SATURDAY', 'Sa');
\define('_MD_WGEVENTS_CAL_SUNDAY', 'Sonntag');
\define('_MD_WGEVENTS_CAL_MONDAY', 'Montag');
\define('_MD_WGEVENTS_CAL_TUESDAY', 'Dienstag');
\define('_MD_WGEVENTS_CAL_WEDNESDAY', 'Mittwoch');
\define('_MD_WGEVENTS_CAL_THURSDAY', 'Donnerstag');
\define('_MD_WGEVENTS_CAL_FRIDAY', 'Freitag');
\define('_MD_WGEVENTS_CAL_SATURDAY', 'Samstag');
\define('_MD_WGEVENTS_CAL_JANUARY', 'Januar');
\define('_MD_WGEVENTS_CAL_FEBRUARY', 'Februar');
\define('_MD_WGEVENTS_CAL_MARCH', 'März');
\define('_MD_WGEVENTS_CAL_APRIL', 'April');
\define('_MD_WGEVENTS_CAL_MAY', 'Mai');
\define('_MD_WGEVENTS_CAL_JUNE', 'Juni');
\define('_MD_WGEVENTS_CAL_JULY', 'Juli');
\define('_MD_WGEVENTS_CAL_AUGUST', 'August');
\define('_MD_WGEVENTS_CAL_SEPTEMBER', 'September');
\define('_MD_WGEVENTS_CAL_OCTOBER', 'Oktober');
\define('_MD_WGEVENTS_CAL_NOVEMBER', 'November');
\define('_MD_WGEVENTS_CAL_DECEMBER', 'Dezember');
// mail confirmation/notification
\define('_MD_WGEVENTS_MAIL_REG_IN_SUBJECT', 'Benachrichtigung über Anmeldung');
\define('_MD_WGEVENTS_MAIL_REG_OUT_SUBJECT', 'Benachrichtigung über Abmeldung');
\define('_MD_WGEVENTS_MAIL_REG_MODIFY_SUBJECT', 'Benachrichtigung über Änderung Anmeldung');
\define('_MD_WGEVENTS_MAIL_REG_MODIFICATION', 'Änderung %s: "%s" auf "%s"');
\define('_MD_WGEVENTS_MAIL_REG_MODIFICATION_VAL', 'geänderter Wert');
\define('_MD_WGEVENTS_MAIL_REG_MODIFICATION_FROM', 'von');
\define('_MD_WGEVENTS_MAIL_REG_MODIFICATION_TO', 'zu');
\define('_MD_WGEVENTS_MAIL_REG_MODIFICATION_DELETED', 'Wert gelöscht');
\define('_MD_WGEVENTS_MAIL_REG_MODIFICATION_DEL', 'Änderung: "%s" gelöscht');
\define('_MD_WGEVENTS_MAIL_REG_ALL_SUBJECT', 'Benachrichtigung zu Veranstaltung');
\define('_MD_WGEVENTS_MAIL_EVENT_NOTIFY_MODIFY_SUBJECT', 'Benachrichtigung über Änderung einer Veranstaltung');
\define('_MD_WGEVENTS_MAIL_REG_IN_VERIF', 'Zur Bestätigung Deiner Anmeldung klicke bitte auf folgenden Link: %s');
\define('_MD_WGEVENTS_MAIL_REG_IN_FINAL', 'Über die Bestätigung Deiner Anmeldung wirst Du durch den Veranstalter noch separat informiert.');
\define('_MD_WGEVENTS_MAIL_REG_IN_LISTWAIT', 'Deine Anmeldung wurde zur Warteliste hinzugefügt.');
\define('_MD_WGEVENTS_MAIL_REG_VERIF_ERROR', "Bei der Bestätigung der Anmeldung für die Veranstaltung '%s' ist leider ein Fehler aufgetreten. Bitte wende Dich an den Veranstalter.");
\define('_MD_WGEVENTS_MAIL_REG_VERIF_SUCCESS', "Die Anmeldung zur Veranstaltung '%s' wurde erfolgreich bestätigt");
\define('_MD_WGEVENTS_MAIL_REG_VERIF_INFO', 'Bestätigung der Anmeldung');
\define('_MD_WGEVENTS_MAIL_REG_SINGLE', 'Zur Anzeige der Registrierung klicke bitte auf folgenden Link: %s');
\define('_MD_WGEVENTS_MAIL_EVENT_CANCEL_SUBJECT', 'Benachrichtigung über Veranstaltungsabsage');
// Admin link
\define('_MD_WGEVENTS_ADMIN', 'Administration');
// ---------------- End ----------------
// image editor
\define('_MD_WGEVENTS_IMG_EDITOR', 'Bildbearbeitung');
\define('_MD_WGEVENTS_IMG_EDITOR_CREATE', 'Bild erstellen');
\define('_MD_WGEVENTS_IMG_EDITOR_APPLY', 'Anwenden');
\define('_MD_WGEVENTS_IMG_EDITOR_IMAGE_EDIT', 'Albumbild bearbeiten');
\define('_MD_WGEVENTS_IMG_EDITOR_CURRENT', 'Aktuell');
\define('_MD_WGEVENTS_IMG_EDITOR_USE_EXISTING', 'Vorhandenes Bild verwenden');
\define('_MD_WGEVENTS_IMG_EDITOR_GRID', 'Bildercollage erstellen');
\define('_MD_WGEVENTS_IMG_EDITOR_GRID4', '4 Bilder verwenden');
\define('_MD_WGEVENTS_IMG_EDITOR_GRID6', '6 Bilder verwenden');
\define('_MD_WGEVENTS_IMG_EDITOR_GRID_SRC1', 'Bild 1 auswählen');
\define('_MD_WGEVENTS_IMG_EDITOR_GRID_SRC2', 'Bild 2 auswählen');
\define('_MD_WGEVENTS_IMG_EDITOR_GRID_SRC3', 'Bild 3 auswählen');
\define('_MD_WGEVENTS_IMG_EDITOR_GRID_SRC4', 'Bild 4 auswählen');
\define('_MD_WGEVENTS_IMG_EDITOR_GRID_SRC5', 'Bild 5 auswählen');
\define('_MD_WGEVENTS_IMG_EDITOR_GRID_SRC6', 'Bild 6 auswählen');
\define('_MD_WGEVENTS_IMG_EDITOR_CROP', 'Bild zuschneiden');
\define('_MD_WGEVENTS_IMG_EDITOR_CROP_MOVE', 'Verschieben');
\define('_MD_WGEVENTS_IMG_EDITOR_CROP_ZOOMIN', 'Hineinzoomen');
\define('_MD_WGEVENTS_IMG_EDITOR_CROP_ZOOMOUT', 'Herauszoomen');
\define('_MD_WGEVENTS_IMG_EDITOR_CROP_MOVE_LEFT', 'Nach links verschieben');
\define('_MD_WGEVENTS_IMG_EDITOR_CROP_MOVE_RIGHT', 'Nach rechts verschieben');
\define('_MD_WGEVENTS_IMG_EDITOR_CROP_MOVE_UP', 'Nach oben verschieben');
\define('_MD_WGEVENTS_IMG_EDITOR_CROP_MOVE_DOWN', 'Nach unten verschieben');
\define('_MD_WGEVENTS_IMG_EDITOR_CROP_ROTATE_LEFT', 'Links drehen');
\define('_MD_WGEVENTS_IMG_EDITOR_CROP_ROTATE_RIGHT', 'Rechts drehen');
\define('_MD_WGEVENTS_IMG_EDITOR_CROP_FLIP_HORIZONTAL', 'Horizontal spiegeln');
\define('_MD_WGEVENTS_IMG_EDITOR_CROP_FLIP_VERTICAL', 'Vertikal spiegeln');
\define('_MD_WGEVENTS_IMG_EDITOR_CROP_ASPECTRATIO', 'Seitenverhältnis');
\define('_MD_WGEVENTS_IMG_EDITOR_CROP_ASPECTRATIO_FREE', 'Frei');
\define('_MD_WGEVENTS_IMG_EDITOR_CURRENT2', 'Quelle für aktuelles Bild');
\define('_MD_WGEVENTS_IMG_EDITOR_RESXY', 'Auflösung');
\define('_MD_WGEVENTS_IMG_EDITOR_UPLOAD', 'Voraussetzungen für Bilderupload');
\define('_MD_WGEVENTS_IMG_EDITOR_RESIZE', 'Bild automatisch verkleinern');
\define('_MD_WGEVENTS_IMG_EDITOR_RESIZE_DESC', 'Bild automatisch auf Standardwerte (Breite max. %w px / Höhe max. %h px) verkleinern: ');
\define('_MD_WGEVENTS_FORM_ERROR_INVALID_ID', 'Invalid ID');
\define('_MD_WGEVENTS_FORM_UPLOAD_IMG', 'Bild hochladen');
\define('_MD_WGEVENTS_IMG_MAXSIZE', 'Maximale Bildgröße');
\define('_MD_WGEVENTS_IMG_MIMETYPES', 'Erlaubte Mimetypes');
\define('_MD_WGEVENTS_SIZE_MB', 'MB');
//1.0.7
\define('_MD_WGEVENTS_INVALID_EMAIL', 'Ungültige E-Mail-Adresse in: %s');
