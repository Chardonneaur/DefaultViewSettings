# Default View Settings

## Description

This plugin allows Matomo users to set a default segment that is automatically applied when viewing reports.

When configured, the selected segment will be automatically applied to all report pages, saving users from having to manually select their preferred segment each time they access Matomo.

## Features

- Set a default segment from your Personal Settings
- Segment is automatically applied when viewing any report
- Does not override manually selected segments (only applies when no segment is in the URL)
- Works with all saved segments available to the user

## Installation

1. Download the plugin
2. Extract the files to your `plugins/` directory
3. Activate the plugin in Administration > Plugins
4. Go to Administration > Personal > Settings
5. Scroll down to "DefaultViewSettings" section
6. Select your preferred default segment and save

## Usage

1. Navigate to **Administration > Personal > Settings**
2. Find the **DefaultViewSettings** section
3. Select a segment from the **Default Segment** dropdown
4. Click **Save**

From now on, when you view any report without a segment specified, your default segment will be automatically applied.

To remove the default segment, simply select "All visits" and save.

## Requirements

- Matomo 5.0.0 or higher

## License

GPL v3 or later
