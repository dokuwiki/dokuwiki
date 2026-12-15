#!/bin/bash
# Updates data/deleted.files (used by the upgrade plugin to remove obsolete files):
# drops files that exist again and adds files deleted since the last release under
# a "# removed on <date>" header. Base: origin/stable, before the first release the
# fork point from origin/upstream. Adapted from upstream's deletedFiles workflow.
set -o errexit
base=$(git rev-parse --quiet --verify origin/stable || git merge-base HEAD origin/upstream)
list=data/deleted.files

# drop re-introduced files
for f in $(git ls-tree -r HEAD --name-only); do
    git check-attr export-ignore "$f" | grep --quiet "export-ignore: set" && continue
    grep --quiet --line-regexp "$f" $list && grep --invert-match --line-regexp "$f" $list > $list.tmp && mv $list.tmp $list
done

# add newly deleted files
new=$(git diff "$base"..HEAD --summary | awk '/^ delete/ && $4 !~ /^(VERSION)/ {print $4}' | while read -r f; do
    git check-attr export-ignore "$f" | grep --quiet "export-ignore: set" && continue
    grep --quiet --line-regexp "$f" $list || echo "$f"
done)
[ -z "$new" ] && exit 0
{ printf '%s\n' "# removed on $(date --iso-8601)" $new ''; } > $list.new
awk -v file=$list.new '/^# removed on/ && !done {while ((getline l < file) > 0) print l; done=1} 1' $list > $list.tmp
mv $list.tmp $list && rm $list.new
