#!/bin/sh
set -eu
test -s presets.txt
grep -q . presets.txt
# pyrq-2e16
