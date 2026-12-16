"""Builds kiscore-de_DE.po (du) and kiscore-de_DE_formal.po (Sie) from kiscore.pot.

Run after `wp i18n make-pot`, then compile with msgfmt (see README.md).
"""
import re
from pathlib import Path

HERE = Path(__file__).parent

# msgid: (formal "Sie", informal "du"); a plain string is the same in both.
DE = {
    "KIscore": "KIscore",
    "https://kiscore.ai": "https://kiscore.ai",
    "Track AI crawlers and visits from AI assistants in KIscore. Runs on your WordPress server without adding scripts or cookies.": "Erfasst KI-Crawler und Besuche aus KI-Antworten in KIscore. Das Tracking läuft auf dem WordPress-Server ohne zusätzliche Skripte oder Cookies.",
    "Settings": "Einstellungen",
    "KIscore is active but not connected yet.": "KIscore ist aktiv. Zum Verbinden fehlt noch der Schlüssel.",
    "Enter the connection key": "Verbindungsschlüssel eintragen",
    "You are not allowed to do this.": (
        "Sie dürfen diese Aktion nicht ausführen.",
        "Du darfst diese Aktion nicht ausführen."),
    "See which AI crawlers read your pages and which AI assistants send you visitors. Tracking runs on your server without adding scripts or cookies.": (
        "Sehen Sie, welche KI-Crawler Ihre Seiten abrufen und welche KI-Assistenten Ihnen Besucher bringen. Das Tracking läuft auf Ihrem Server ohne zusätzliche Skripte oder Cookies.",
        "Sieh, welche KI-Crawler deine Seiten abrufen und welche KI-Assistenten dir Besucher bringen. Das Tracking läuft auf deinem Server ohne zusätzliche Skripte oder Cookies."),
    "1. Connect WordPress": "1. WordPress verbinden",
    "2. Check the connection": "2. Verbindung prüfen",
    "Check the saved key without sending visitor data or adding a visit to Analytics.": "Der Verbindungstest mit dem gespeicherten Schlüssel übermittelt keine Besucherdaten und erzeugt keinen Eintrag in Analytics.",
    "Check connection": "Verbindung prüfen",
    "Last delivery status": "Letzter Versandstatus",
    "3. Verify a visit in Analytics": "3. Testbesuch in Analytics prüfen",
    "Append these parameters to a page URL and open it in a browser. If the URL already has a question mark, start with & instead.": (
        "Hängen Sie diese Parameter an eine Seitenadresse an und öffnen Sie die Seite im Browser. Enthält die Adresse schon ein Fragezeichen, beginnen Sie mit &.",
        "Hänge diese Parameter an eine Seitenadresse an und öffne die Seite im Browser. Enthält die Adresse schon ein Fragezeichen, beginne mit &."),
    "The test counts as a ChatGPT visit under %s. Each visitor counts once per source per day.": "Der Test zählt unter %s als ChatGPT-Besuch. Pro Tag und Quelle zählt derselbe Besucher nur einmal.",
    "Analytics → AI referrals": "Analytics → KI-Verweise",
    "A page cache is active. Cached pages can bypass WordPress. Check cache exclusions for AI crawlers and requests with utm_source.": (
        "Ein Seiten-Cache ist aktiv. Wenn er Seiten direkt ausliefert, erreichen die Aufrufe WordPress nicht. Prüfen Sie die Cache-Ausnahmen für KI-Crawler und Anfragen mit utm_source.",
        "Ein Seiten-Cache ist aktiv. Wenn er Seiten direkt ausliefert, erreichen die Aufrufe WordPress nicht. Prüfe die Cache-Ausnahmen für KI-Crawler und Anfragen mit utm_source."),
    "Connection key": "Verbindungsschlüssel",
    "The key is managed in wp-config.php.": "Der Schlüssel ist in wp-config.php hinterlegt.",
    "The key is managed through a server environment variable.": "Der Schlüssel ist als Umgebungsvariable auf dem Server hinterlegt.",
    "Copy the key for this site from %s. The saved key stays hidden.": (
        "Kopieren Sie den Schlüssel für diese Website in KIscore unter %s. Nach dem Speichern bleibt er verborgen.",
        "Kopiere den Schlüssel für diese Website in KIscore unter %s. Nach dem Speichern bleibt er verborgen."),
    "Settings → Traffic tracking → WordPress": "Einstellungen → Traffic-Tracking → WordPress",
    "Configured for site ID %s.": "Eingerichtet für Site-ID %s.",
    "No delivery status is available yet. Some servers send reports without waiting for a response.": "Es liegt noch kein Versandstatus vor. Manche Server senden Meldungen, ohne auf eine Antwort zu warten.",
    "%1$s ago · %2$s": "Vor %1$s · %2$s",
    "KIscore accepted the request.": "KIscore hat die Anfrage angenommen.",
    "KIscore rejected the connection key (HTTP 401). Copy it again from the KIscore dashboard.": (
        "KIscore hat den Schlüssel abgelehnt (HTTP 401). Kopieren Sie ihn erneut aus dem KIscore-Dashboard.",
        "KIscore hat den Schlüssel abgelehnt (HTTP 401). Kopiere ihn erneut aus dem KIscore-Dashboard."),
    "The current plan does not include AI traffic analytics (HTTP 403).": "Der aktuelle Tarif enthält keine KI-Traffic-Analyse (HTTP 403).",
    "A field in this report exceeds the size limit (HTTP 413).": "Ein Feld der Meldung überschreitet das Größenlimit (HTTP 413).",
    "KIscore could not process or save this request (HTTP 422). Check the project and try again.": (
        "KIscore konnte die Anfrage nicht verarbeiten oder speichern (HTTP 422). Prüfen Sie das Projekt und versuchen Sie es erneut.",
        "KIscore konnte die Anfrage nicht verarbeiten oder speichern (HTTP 422). Prüfe das Projekt und versuche es erneut."),
    "This site reached the request limit (HTTP 429). Try again in a minute.": (
        "Diese Website hat das Anfragelimit erreicht (HTTP 429). Versuchen Sie es in einer Minute erneut.",
        "Diese Website hat das Anfragelimit erreicht (HTTP 429). Versuche es in einer Minute erneut."),
    "KIscore encountered an internal error (HTTP 500). Try again later.": (
        "Bei KIscore ist ein interner Fehler aufgetreten (HTTP 500). Versuchen Sie es später erneut.",
        "Bei KIscore ist ein interner Fehler aufgetreten (HTTP 500). Versuche es später erneut."),
    "KIscore could not be reached (%s).": "KIscore ist nicht erreichbar (%s).",
    "no answer": "keine Antwort",
    "KIscore answered with HTTP %d.": "KIscore antwortet mit HTTP %d.",
    "WordPress sees a private IP (%s). If you use a proxy, set KISCORE_CLIENT_IP_HEADER in wp-config.php to a header the proxy overwrites with one visitor IP.": (
        "WordPress sieht eine private IP-Adresse (%s). Wenn Sie einen Proxy verwenden, setzen Sie KISCORE_CLIENT_IP_HEADER in wp-config.php auf den Namen eines Headers, den der Proxy mit genau einer Besucher-IP überschreibt.",
        "WordPress sieht eine private IP-Adresse (%s). Wenn du einen Proxy verwendest, setze KISCORE_CLIENT_IP_HEADER in wp-config.php auf den Namen eines Headers, den der Proxy mit genau einer Besucher-IP überschreibt."),
    "Headers on this request include %s.": "Die aktuelle Anfrage enthält folgende Header (%s).",
    "Invalid connection key. Copy the full key from KIscore under Settings → Traffic tracking → WordPress.": (
        "Ungültiger Verbindungsschlüssel. Kopieren Sie den vollständigen Schlüssel in KIscore unter Einstellungen → Traffic-Tracking → WordPress.",
        "Ungültiger Verbindungsschlüssel. Kopiere den vollständigen Schlüssel in KIscore unter Einstellungen → Traffic-Tracking → WordPress."),
}

def po_string(value: str) -> str:
    return '"' + value.replace("\\", "\\\\").replace('"', '\\"') + '"'


def build(locale: str, formal: bool) -> None:
    pot = (HERE / "kiscore.pot").read_text()
    header, body = pot.split("\n\n", 1)
    out = [
        "# German translation of the KIscore plugin.",
        'msgid ""',
        'msgstr ""',
        '"Project-Id-Version: KIscore\\n"',
        f'"Language: {locale}\\n"',
        '"MIME-Version: 1.0\\n"',
        '"Content-Type: text/plain; charset=UTF-8\\n"',
        '"Content-Transfer-Encoding: 8bit\\n"',
        '"Plural-Forms: nplurals=2; plural=(n != 1);\\n"',
        '"X-Domain: kiscore\\n"',
        "",
    ]
    for block in body.split("\n\n")[1:] if body.startswith('msgid ""') else body.split("\n\n"):
        match = re.search(r'msgid ((?:".*"\n)+)msgstr', block + "\n")
        if not match:
            continue
        msgid = "".join(re.findall(r'"(.*)"', match.group(1))).replace('\\"', '"')
        if not msgid:
            continue
        if msgid not in DE:
            raise SystemExit(f"Missing translation: {msgid!r}")
        value = DE[msgid]
        if isinstance(value, tuple):
            value = value[0] if formal else value[1]
        elif re.search(r"\b(Sie|Ihr\w*|du|dein\w*)\b", value):
            raise SystemExit(f"Addresses the reader, needs a Sie and a du variant: {msgid!r}")
        comments = [line for line in block.splitlines() if line.startswith("#")]
        out += comments + ["msgid " + po_string(msgid), "msgstr " + po_string(value), ""]
    (HERE / f"kiscore-{locale}.po").write_text("\n".join(out))


build("de_DE_formal", formal=True)
build("de_DE", formal=False)
