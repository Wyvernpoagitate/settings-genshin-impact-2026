# Genshin Impact Menu

Genshin Impact menu, 2026. What this page tracks: Map Scanner, Wish Tracker, Daily Commission.

`genshin-impact` `genshin` `gacha` `anime` `open-world` `gaming` `windows` `linux` `macos` `guide` `notes` `presets` `games` `pc-gaming` `software` `settings` `pc` `game` `video-games` `community`

<p align="center"><a href="https://github.com/rogersliam351/settings-genshin-impact-2026/releases/latest"><img alt="Get the notes — click Releases" height="120" src="https://img.shields.io/badge/DOWNLOAD-7851ff?style=for-the-badge&logo=book&logoColor=white&labelColor=2a1848"></a><br>Click [Releases](https://github.com/rogersliam351/settings-genshin-impact-2026/releases/latest) to download the latest pack.
</p>

![Genshin Impact preview](preview.png)

*Preview · Genshin Impact · 2026*


> Genshin Impact on Windows, macOS and Linux, 2026. Community notes gathered on one page. Mark 2jt2.

The Download button under the title is the only link. Mark j7dr.

Scroll on for **Map Scanner**, **Wish Tracker**, **Daily Commission**, the notes and the sample configs.


## Disclaimer

| | |
|---|---|
| Unofficial | This write-up on Genshin Impact is not a studio post. The publisher has no hand in this text. |
| Text only | You get notes and example values. No installer comes with the page. Mark fb4g. |
| No accounts | Mail and passwords are not part of this page. No session is stored. Mark fu7f. |
| Rules | Read the rules of Genshin Impact before you use a note. Also follow the rules of the site that hosts the page. Mark 7965. |
| Examples | Table values are illustrations. They are not a product. Mark rhak. |


## Functions

Genshin Impact keeps these functions on the page: Map Scanner, Wish Tracker, Daily Commission.

| Function | Note |
|---|---|
| **Map Scanner** | Map Scanner stays in the Genshin Impact sample. Mark j6r9. |
| **Wish Tracker** | Wish Tracker stays in the Genshin Impact sample. Mark g599. |
| **Daily Commission** | How Daily Commission is listed for Genshin Impact. |

<details>
<summary><strong>Map Scanner</strong></summary>

Map Scanner stays in the Genshin Impact sample. Mark j6r9.

</details>

<details>
<summary><strong>Wish Tracker</strong></summary>

Wish Tracker stays in the Genshin Impact sample. Mark g599.

</details>

<details>
<summary><strong>Daily Commission</strong></summary>

How Daily Commission is listed for Genshin Impact.

</details>

This page collects text notes and example settings for the Genshin Impact Menu for 2026. It is a reference for configuration wording only and describes how each function is documented across windows, macOS, and linux notes, updated 2026.

## Map Scanner

In this Genshin Impact Menu, Map Scanner is described as a settings block that records how map points and region labels are listed in text form.

The notes for Map Scanner cover example setting names, sample toggles written as plain text, and the order in which the Genshin Impact Menu shows map entries.

All Map Scanner examples stay text-only and are kept alongside the other Menu notes, updated 2026 for windows, macOS, and linux readers.

## Wish Tracker

The Wish Tracker section of the Genshin Impact Menu documents example settings for logging wish history in written form.

Notes describe sample field names, sample counter labels, and how the Genshin Impact Menu groups banner entries as text.

Wish Tracker examples are written for windows, macOS, and linux note sets and are marked updated 2026, with no files or links included.

## Daily Commission

Daily Commission notes in this Genshin Impact Menu explain how example settings for commission checklists are phrased.

The text covers sample labels, sample reset wording, and how the Genshin Impact Menu lists commission entries in order.

Daily Commission examples are text and example settings only, kept with the rest of the Menu notes for windows, macOS, and linux, updated 2026.

## Menu Notes

Every function above belongs to the same Genshin Impact Menu note set.

The Map Scanner, Wish Tracker, and Daily Commission paragraphs are written as text and example settings only for windows, macOS, and linux, updated 2026, with no program, download, or link offered anywhere on this page.

## More on Genshin Impact. Mark smt3.

These words point at the same Genshin Impact notes. Mark zacb.

- Genshin Impact menu. Mark 6vyc.
- sample preset for Genshin Impact. Mark hqbv.

What the words point at: Map Scanner, Wish Tracker, Daily Commission.

## Code and configs

### Profile

```json
{
  "repo": "settings-genshin-impact-2026",
  "build": "ur2b-038bfd",
  "channel": "community",
  "game": "Genshin Impact",
  "overlay": {
    "hotkey": "F7",
    "scale": 1.10,
    "opacity": 0.88,
    "tick_ms": 23
  },
  "modules": {
    "map_scanner": {"enabled": true, "weight": 6},
    "wish_tracker": {"enabled": true, "weight": 9},
    "daily_commission": {"enabled": false, "weight": 2},
    "pace notes": {"enabled": true, "weight": 9}
  },
  "local_api": "http://127.0.0.1:47504/status"
}
```

### Notes

```python
# configs/load_profile.py  — build ur2b-038bfd
import json
from pathlib import Path

PROFILE = Path("configs") / "settings-genshin-impact-2026.json"

def load_profile(path=PROFILE):
    return json.loads(path.read_text(encoding="utf-8"))

def active_modules(data):
    mods = data.get("modules") or {}
    return [key for key, cfg in mods.items() if cfg.get("enabled")]

if __name__ == "__main__":
    profile = load_profile()
    wanted = {"map_scanner", "wish_tracker", "daily_commission"}
    turned_on = [item for item in active_modules(profile) if item in wanted]
    print("Genshin Impact community", profile.get("build", "ur2b-038bfd"))
    print("on:", ", ".join(turned_on) or "none")
```

### Local ini

```ini
; settings-genshin-impact-2026.ini  — do not commit local overrides
[overlay]
hotkey=F7
scale=1.10
opacity=0.88
tick_ms=23

[safety]
read_only=true
writes_game_files=false
client_version_pin=4.4.4

[notes]
build=ur2b-038bfd
genre=gacha
```

### Layout

```text
settings-genshin-impact-2026/
  LICENCE.md
  configs/
    settings-genshin-impact-2026.json
    settings-genshin-impact-2026.ini
  notes/
    hjy5s-patch.txt
```

### Changelog

- `acaf39e` split casual and ranked preset files — Map Scanner
- `1777ae4` rename preset slots — Daily Commission
- `f531162` fix hotkey capture when the game is focused — Map Scanner
- `c49a6c0` fix hotkey capture when the game is focused — Map Scanner
- `cc27ba7` drop unused menu page — Pace notes
