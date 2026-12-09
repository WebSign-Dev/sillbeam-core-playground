# Sillbeam Core Playground

In dieser Symfony-App verwendet **Billing** die Bestelldaten aus **Orders**. Im Ausgangszustand fehlt die Abhängigkeit im Billing-Moduldeskriptor. Sillbeam Core meldet den Fundort und schlägt eine Korrektur vor. Nach der Änderung stellt Symfony unter `GET /invoice` eine Beispielrechnung bereit.

## Demos

[![VS Code zeigt die fehlende Modulabhängigkeit](docs/media/diagnosis-preview.png)](docs/media/sillbeam-ide-demo.mp4)

Alle drei Videos zeigen dieselbe Moduldiagnose und die Korrektur in `BillingModule.php`. Die MP4-Dateien sind stumm.

- [Sillbeam Core CLI](docs/media/sillbeam-cli-demo.mp4) · 18,63 Sekunden
- [VS Code](docs/media/sillbeam-ide-demo.mp4) · 19,63 Sekunden
- [PhpStorm](docs/media/sillbeam-phpstorm-demo.mp4) · 19,03 Sekunden

## Schnellstart

Das Projekt verwendet **Sillbeam Core 0.4.0**, **Symfony FrameworkBundle 8.1** und **PHP ab 8.4.1**. Für den lokalen Stack brauchst du [Roof 0.1.0](https://github.com/WebSign-Dev/roof-cli) mit funktionierendem Docker und Docker Compose. Composer und PHP stehen im Roof-Backend bereit. Die App benötigt keine Datenbank.

Initialisiere das Roof-Profil einmal pro Checkout im Projektverzeichnis. Falls der Name bereits in Roof vergeben ist, verwende für `playground_slug` einen freien Namen. Daraus leitet Roof auch die lokale Adresse ab.

```sh
playground_slug=sillbeam-core-playground
roof init --force --project 'Sillbeam Core Playground' \
  --slug "$playground_slug" --host "$playground_slug" \
  --backend custom --backend-dir . --backend-webroot public \
  --frontend none --database none --php 8.4 --disable mailpit
roof up
roof run backend -- composer install --no-interaction
roof run backend -- php bin/console sillbeam:architecture --locale=en
```

Der letzte Befehl meldet **einen erwarteten Fehler** und endet mit Exitcode `1`. Die Diagnose **Undeclared module access** zeigt `Billing → Orders` und verweist auf [InvoiceController.php](src/Module/Billing/Controller/InvoiceController.php), wo Billing ein `Order`-Objekt erzeugt.

## In VS Code prüfen und korrigieren

1. Installiere [Sillbeam for VS Code](https://marketplace.visualstudio.com/items?itemName=WebSign-Dev.sillbeam-for-vs-code) (Version 0.1.0, VS Code ab 1.144 innerhalb der 1.x-Reihe). Für diesen lokalen IDE-Ablauf muss PHP ab 8.4.1 mit den Erweiterungen Iconv, JSON, Tokenizer und XML auch für den Extension Host verfügbar sein. Prüfe `php -v` und setze bei Bedarf `sillbeam.phpExecutable` auf den Pfad zur PHP-Datei. Der Extension Host verwendet das vom Roof-Backend installierte `vendor/` im selben Checkout.
2. Öffne den Projektordner und bestätige das Vertrauen für diesen Workspace. Öffne **Sillbeam** in der Aktivitätsleiste und wähle **Run Check**. Falls die Schaltfläche außerhalb des sichtbaren Bereichs liegt, verwende **Sillbeam: Run Check** in der Befehlspalette.
3. Öffne [src/Module/Billing/BillingModule.php](src/Module/Billing/BillingModule.php). Der Import von `OrdersModule` ist für die Übung vorbereitet. Ersetze die Attributzeile wie folgt und speichere.

   ```diff
   -#[SillbeamModule]
   +#[SillbeamModule(dependencies: [OrdersModule::class])]
   ```

4. Wähle erneut **Run Check**. In der englischen Oberfläche erscheinen **Architecture valid** und **0 Findings**. Mit den Standardeinstellungen startet die Erweiterung beim Speichern auch selbst einen Check.

## In PhpStorm prüfen und korrigieren

Öffne den Checkout mit dem installierten Sillbeam-Plugin für PhpStorm. Wähle einen lokalen PHP-Interpreter ab 8.4.1 oder setze den PHP-Pfad unter **Settings → Sillbeam**. Öffne das Toolfenster **Sillbeam** und führe **Check** aus. Unter **Possible resolution** führt der Link zu `BillingModule.php`. Speichere die oben gezeigte Änderung und prüfe erneut. Sillbeam meldet **Architecture valid** und **0 findings**.

## Ergebnis am HTTP-Endpunkt prüfen

Wiederhole den Architekturcheck im Roof-Backend. Er endet jetzt mit Exitcode `0`. Öffne anschließend die von `roof access` gemeldete URL mit dem Pfad `/invoice`. Mit der Standardkonfiguration lautet sie `https://sillbeam-core-playground.localhost/invoice`. Die Route antwortet mit HTTP `200` und den folgenden Rechnungsdaten.

```json
{"orderNumber":"ORD-1042","totalCents":4900,"currency":"EUR"}
```

Für einen neuen Durchlauf ändere die Attributzeile zurück zu `#[SillbeamModule]`. Den lokalen Stack stoppst du mit `roof down`.

## Referenz

- [Sillbeam Core 0.4.0 und Core Data Live v1](https://github.com/WebSign-Dev/sillbeam-core/releases/tag/v0.4.0)
- [Sillbeam for VS Code](https://github.com/WebSign-Dev/sillbeam-vscode)
- [Roof-CLI](https://github.com/WebSign-Dev/roof-cli)

Das Beispiel wurde unter Linux im Roof-Backend mit PHP 8.4 sowie lokal mit der Core CLI, VS Code 1.148.0 und PhpStorm 2026.3.0.1 geprüft. Die PhpStorm-Aufnahme nutzt das installierte Sillbeam-Plugin 0.1.1.
