#!/bin/sh
# Prepares data/ and conf/ and then runs the command as the owner of data/,
# so that files the wiki writes into the bind-mounted tree belong to the host
# user (on WSL that is often root, which is fine too).
set -o errexit

DW=/var/www/dokuwiki
TEST_CONF=/seed/test-conf    # _test/conf
# shipped defaults, the same list DokuWikiTest::setupConfDir() copies
DEFAULT_CONF="acronyms.conf dokuwiki.php entities.conf interwiki.conf license.php manifest.json
    mediameta.php mime.conf plugins.php plugins.required.php scheme.conf smileys.conf wordblock.conf"

# E2E mode: data/ and conf/ are empty tmpfs mounts, fill them like the
# PHPUnit bootstrap does: conf defaults + _test/conf, data from _test/data.
# lib/plugins and lib/tpl get the repo ones. DOKUWIKI_EXTENSIONS=<set> (used,
# popular) adds that set's external ones from tests/extensions/install.sh and its example pages.
SET=${DOKUWIKI_EXTENSIONS:-}
case $SET in
    ''|0) SET= ;;
    used|popular) ;;
    *) echo "dokuwiki-entrypoint: DOKUWIKI_EXTENSIONS must be used or popular, not '$SET'" >&2; exit 1 ;;
esac
if [ "${DOKUWIKI_SEED:-0}" = 1 ]; then
    for f in $DEFAULT_CONF; do cp /seed/conf/$f "$DW/conf/"; done
    cp --archive "$TEST_CONF/." "$DW/conf/"
    if [ -d "$DW/data/log" ]; then find "$DW/data/log" -mindepth 1 -delete; fi  # shared volume, survives restarts
    cp --archive /seed/data/. "$DW/data/"
    if [ -n "$SET" ]; then
        cp --archive "/seed/extensions-data/$SET/." "$DW/data/"
        cp --archive /seed/extensions-conf/. "$DW/conf/"
    fi
    for d in plugins tpl; do
        cp --archive "/seed/$d/." "$DW/lib/$d/"
        if [ -n "$SET" ]; then
            [ -d "/extensions/$SET/$d" ] || { echo "dokuwiki-entrypoint: /extensions/$SET/$d is missing, run extensions-install" >&2; exit 1; }
            cp --archive "/extensions/$SET/$d/." "$DW/lib/$d/"
        fi
    done
fi

owner_uid=$(stat --format=%u "$DW/data")
owner_gid=$(stat --format=%g "$DW/data")

as_owner() {
    if [ "$(id --user)" = 0 ] && [ "$owner_uid" != 0 ]; then
        setpriv --reuid="$owner_uid" --regid="$owner_gid" --clear-groups "$@"
    else
        "$@"
    fi
}

# Directories DokuWiki expects but git does not keep.
for d in attic cache index locks log media media_attic media_meta meta pages tmp; do
    [ -d "$DW/data/$d" ] || as_owner mkdir --parents "$DW/data/$d"
done

# Dev setup: without conf/local.php take local.php, users and ACL from the
# test fixtures in _test/conf (superuser testuser / testpass).
# Set DOKUWIKI_AUTOSETUP=0 to run install.php instead.
if [ "${DOKUWIKI_AUTOSETUP:-1}" = 1 ] && [ -d "$TEST_CONF" ] && [ ! -e "$DW/conf/local.php" ]; then
    for f in local.php users.auth.php acl.auth.php; do
        if [ ! -e "$DW/conf/$f" ]; then
            as_owner cp "$TEST_CONF/$f" "$DW/conf/$f"
            echo "dokuwiki-entrypoint: created conf/$f from _test/conf"
        fi
    done
fi

# Example pages use tags and page lists, which need the search index.
if [ "${DOKUWIKI_SEED:-0}" = 1 ] && [ -n "$SET" ]; then
    as_owner php bin/indexer.php > /dev/null
fi

if [ "$(id --user)" = 0 ] && [ "$owner_uid" != 0 ]; then
    exec setpriv --reuid="$owner_uid" --regid="$owner_gid" --clear-groups "$@"
fi
exec "$@"
