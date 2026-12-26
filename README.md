<p align="center">
  <img src="docs/assets/sillbeam-logo.png" width="96" height="96" alt="Sillbeam logo">
</p>

<h1 align="center">Sillbeam Core Playground</h1>

This small Symfony app shows how Sillbeam Core detects an undeclared module dependency. **Billing** uses order data from **Orders**. Its module descriptor initially omits that dependency. Follow the finding to the source, declare the dependency, and run the check again. After the fix, `GET /invoice` returns a sample invoice.

[Quick start](#quick-start) · [Demos](#demos)

<a name="schnellstart"></a>

## Quick start

The playground uses **Sillbeam Core 0.4.1** and **Symfony FrameworkBundle 8.1**. Run the CLI demo with **PHP 8.4.1 or later** and the Iconv, JSON, Tokenizer, and XML extensions. Use Composer with runtime API 2.2 or later. Run these commands from the checkout.

```sh
composer install --no-interaction
php bin/console sillbeam:architecture --locale=en
```

The last command reports one expected finding and exits with status `1`. **Undeclared module access** identifies `Billing → Orders` and points to [InvoiceController.php](src/Module/Billing/Controller/InvoiceController.php), where Billing creates an `Order` object.

After [declaring the dependency](#declare-the-module-dependency), run the check again. It reports **Architecture valid** and exits with status `0`. To run the HTTP example, see [Optional Roof setup](#optional-roof-setup).

The local CLI, `/invoice` example, and browser demo run without setting `APP_SECRET`. For a deployed application based on this example, supply a unique, randomly generated `APP_SECRET` through the runtime environment before using Symfony features such as signed URLs. Symfony also requires it when running `lint:container --resolve-env-vars`.

## Declare the module dependency

Open [BillingModule.php](src/Module/Billing/BillingModule.php). The file already imports `OrdersModule`. Update the attribute and save the file.

```diff
-#[SillbeamModule]
+#[SillbeamModule(dependencies: [OrdersModule::class])]
```

## Check in VS Code

1. Install [Sillbeam for VS Code](https://marketplace.visualstudio.com/items?itemName=WebSign-Dev.sillbeam-for-vs-code) 0.1.2 in VS Code 1.144 or later in the 1.x series. The extension host needs access to a compatible local PHP executable with the extensions listed for the CLI and to the `vendor/` directory in this checkout. Check `php -v` and set `sillbeam.phpExecutable` if you need to specify a PHP path.
2. Open and trust the checkout. Select **Sillbeam** in the activity bar and choose **Run Check**. You can also run **Sillbeam: Run Check** from the Command Palette.
3. Save the module dependency shown above and run the check again. Sillbeam reports **Architecture valid** and **0 Findings**. By default, saving also triggers a check.

## Check in PhpStorm

Install [Sillbeam for PhpStorm 0.1.2](https://github.com/WebSign-Dev/sillbeam-phpstorm/releases/tag/v0.1.2) and open the checkout. Select a local PHP interpreter running PHP 8.4.1 or later, or set the PHP executable under **Settings → Sillbeam**. Open the **Sillbeam** tool window and select **Check**. The link under **Possible resolution** opens `BillingModule.php`. Save the dependency and run the check again. Sillbeam reports **Architecture valid** and **0 findings**.

## Optional Roof setup

To run the HTTP example, use Roof 0.1.0, Docker, and Docker Compose. Installing Roof from its [private source repository](https://github.com/WebSign-Dev/roof-cli) requires GitHub access. The Roof backend provides PHP and Composer. The app requires no database.

Initialize the Roof profile once per checkout. If the default slug is already in use, choose a free value for `playground_slug`. Roof uses that value to derive the local address.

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

The check exits with status `1` before the dependency is declared and status `0` after the fix.

### Verify the HTTP endpoint

Run the architecture check in the Roof backend again and confirm that it exits with status `0`. Use the URL printed by `roof access` and open `/invoice`. With the default slug, the endpoint is `https://sillbeam-core-playground.localhost/invoice`. It returns HTTP `200` with the following invoice data.

```json
{"orderNumber":"ORD-1042","totalCents":4900,"currency":"EUR"}
```

To repeat the exercise, restore `#[SillbeamModule]` in `BillingModule.php`. Use `roof down` to stop the local stack.

## Demos

Each demo shows the **Undeclared module access** finding, the edit to `BillingModule.php`, and the follow-up check with zero findings.

### [Sillbeam Core CLI](https://github.com/WebSign-Dev/sillbeam-core)

![Sillbeam Core reports the missing Billing-to-Orders dependency in the terminal. After the edit in Nano, the second check reports a valid architecture.](docs/media/sillbeam-cli-demo.gif)

### [VS Code](https://github.com/WebSign-Dev/sillbeam-vscode)

![The Sillbeam extension in VS Code shows the missing dependency, the edit in the editor, and a follow-up check with zero findings.](docs/media/sillbeam-ide-demo.gif)

### [PhpStorm](https://github.com/WebSign-Dev/sillbeam-phpstorm)

![The Sillbeam tool window in PhpStorm shows the finding and suggested fix, then reports zero findings after the module descriptor is updated.](docs/media/sillbeam-phpstorm-demo.gif)

## Reference

- [Sillbeam Core 0.4.1](https://github.com/WebSign-Dev/sillbeam-core/releases/tag/v0.4.1) and [Core Data Live v1](https://github.com/WebSign-Dev/sillbeam-core/tree/v0.4.1/docs/reference/core-data)
- [Sillbeam for VS Code 0.1.2](https://github.com/WebSign-Dev/sillbeam-vscode/releases/tag/v0.1.2)
- [Roof CLI private repository](https://github.com/WebSign-Dev/roof-cli)

The original [Core 0.4.0](https://github.com/WebSign-Dev/sillbeam-core/releases/tag/v0.4.0) exercise was verified on Linux with PHP 8.4 in Roof, the local Core CLI, VS Code 1.148.0, and PhpStorm 2026.3.0.1. The PhpStorm demo uses Sillbeam plugin 0.1.1.

## License

This project is distributed under the [MIT License](LICENSE).
