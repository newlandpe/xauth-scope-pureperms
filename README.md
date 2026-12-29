<img src=".github/logo.png" align="right" width="128" alt="XAuth logo">

# XAuthPurePerms

[![Build](https://github.com/newlandpe/xauth-scope-pureperms/actions/workflows/build.yml/badge.svg)](https://github.com/newlandpe/xauth-scope-pureperms/actions/workflows/build.yml)

A PocketMine-MP 5 bridge plugin that exposes [PurePerms](https://github.com/AxolotlBucketLabs/PurePerms) player groups and permissions to [xauthd](https://github.com/newlandpe/xauthd) OAuth2 `GET /user` responses through the [XAuth](https://github.com/newlandpe/xauth-pmmp) Plugin Scope Provider API (`FetchScopesEvent`).

Supports both online and offline players synchronously using exact player resolution (`getOfflinePlayer()` instead of prefix matching).

## Requirements

- PocketMine-MP API `5.0.0` (including Axolotl-PM)
- [XAuth](https://github.com/newlandpe/xauth-pmmp) (`FetchScopesEvent`)
- [PurePerms](https://github.com/AxolotlBucketLabs/PurePerms) (PM5)

## Supported Scopes

| Config Key | Default Scope | Type | Description |
| --- | --- | --- | --- |
| `ranks` | `ranks` | `object` | Object containing `group` (`string`), `alias` (`string`), and `expires_at` (`?int`). |
| `rank` | `rank` | `string` | Name of the player's PurePerms group. |
| `permissions` | `permissions` | `list<string>` | Deduplicated list of effective group and user permissions. |

## Configuration

`plugin_data/XAuthPurePerms/config.yml`:

```yaml
# Configure which OAuth2 scopes are exposed by XAuthPurePerms.
scopes:
  ranks:
    enabled: true
    name: "ranks"
  rank:
    enabled: true
    name: "rank"
  permissions:
    enabled: true
    name: "permissions"
```

## Installation

Install the PurePerms scope extension on your server by following these steps:

1. Ensure `XAuth` and `PurePerms` are installed on your server.
2. Place `XAuthPurePerms.phar` into your `plugins/` directory.
3. Restart the server and adjust `plugin_data/XAuthPurePerms/config.yml` if needed.
4. Register the matching scope names in your `xauthd` OAuth2 client configuration.

## Contributing

Contributions are welcome and appreciated! Here's how you can contribute:

1. Fork the project
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

Please make sure to update tests as appropriate and adhere to the existing coding style.

## License

This project is licensed under the CSSM Unlimited License v2.0 (CSSM-ULv2). Please note that this is a custom license. See the [LICENSE](LICENSE) file for details.
