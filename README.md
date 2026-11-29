# Vuetify Core

This repo holds a base theme which holds basic structure for building Vuetify based themes. 

## Installation
First of all, you need to have WebFiori framework installed. After that, include the following in your `require` section of your `composer.json` file: `webfiori/vuetifyCore`. Then run the command `php composer "install" "--no-dev"` to install your dependencies. 

## Supported Versions

Vue and Vuetify are loaded from CDNs. Pick the head section class that matches the Vuetify version your theme is built for.

| Head section class | Vue | Vuetify |
|---|---|---|
| `VueHeadSectionV2` | 2.7.16 | 2.7.2 |
| `VueHeadSectionV3` | 3.5.43 | 3.13.4 |
| `VueHeadSectionV4` | 3.5.43 | 4.3.4 |

`VuetifyThemeCore` selects the matching Vue initializer script (`default-v2.js`, `default-v3.js` or `default-v4.js`) based on the head section that is used. The scripts are loaded from jsDelivr using the `v3` tag of this repository.

Note that Vuetify 4 defaults to the `system` theme. The default initializer sets it to `light`. Edit `defaultTheme` in your own initializer if you need a different behavior.

## Classes 

### [`VuetifyThemeCore`](https://github.com/WebFiori/vuetifyCore/blob/main/Themes/VuetifyCore/VuetifyThemeCore.php)
This is the theme class. It acts as the core of any Vuetify based theme. The developer must extend this class in order to create his own Vuetify based themes.

### [`VuetifyWebPage`](https://github.com/WebFiori/vuetifyCore/blob/main/Themes/VuetifyCore/VuetifyWebPage.php)
This class extends the class `WebPage`. It has utility methods which helps in creating pages which is based on Vuetify much easier task.

### [`CreateVuetifyThemeCommand`](https://github.com/WebFiori/vuetifyCore/blob/main/Themes/VuetifyCore/Cli/CreateVuetifyThemeCommand.php)
A CLI command that can be registered to create Vuetify theme wireframes. This command can be registered in the class `InitCLICommands` of your application.

The command is named `create-vuetify-theme`. It asks for:

1. The wireframe: Base, Extended Toolbar, System Bar, Inbox or Side Navigation.
2. The Vuetify version: Vuetify 4 (default), Vuetify 3 or Vuetify 2.
3. The name and namespace of the theme class.

The generated `HeadSection` class extends the head section of the selected version, and the generated markup uses components and props that exist in that version.
