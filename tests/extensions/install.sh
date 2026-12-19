#!/bin/sh
# Installs the pinned external plugins and templates of each set (used.txt,
# popular.txt; all sets without arguments) into $EXTENSIONS_DIR/<set>/{plugins,tpl}/<name>.
# A directory already at its pinned commit is kept; anything not in the list is removed.
set -o errexit -o nounset

HERE=$(dirname "$0")
[ $# -gt 0 ] || set -- used popular
for set in "$@"; do
    LIST=$HERE/$set.txt
    DEST=${EXTENSIONS_DIR:-/extensions}/$set
    mkdir --parents "$DEST/plugins" "$DEST/tpl"
    keep=$(mktemp)

    grep --invert-match --extended-regexp '^[[:space:]]*(#|$)' "$LIST" |
    while read -r type name repo commit status _; do
        case $type in
            plugin) dir=$DEST/plugins/$name ;;
            template) dir=$DEST/tpl/$name ;;
            *) echo "unknown type '$type' for $name" >&2; exit 1 ;;
        esac
        [ "$status" = skip ] && continue
        echo "$dir" >> "$keep"
        if [ "$(cat "$dir/.pinned" 2>/dev/null)" = "$commit" ]; then
            continue
        fi
        echo "$type $name: $commit"
        rm --recursive --force "$dir"
        git init --quiet "$dir"
        git -C "$dir" fetch --quiet --depth 1 "$repo" "$commit"
        git -C "$dir" -c advice.detachedHead=false checkout --quiet FETCH_HEAD
        rm --recursive --force "$dir/.git"
        echo "$commit" > "$dir/.pinned"
    done

    for dir in "$DEST"/plugins/* "$DEST"/tpl/*; do
        [ -e "$dir" ] || continue
        if ! grep --quiet --line-regexp --fixed-strings "$dir" "$keep"; then
            echo "removing $dir"
            rm --recursive --force "$dir"
        fi
    done
    rm --force "$keep"
done
