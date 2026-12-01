#!/bin/sh
# Builds the four programs of DRIMM 2.7 (DRIMM, PVALUEdmm, PROBAword, PROBAlength)
# and copies them into the directory bin/ of WebDRIMM (or into $WEBDRIMM_BIN).
#
# Usage: ./install_drimm.sh [DRIMM source directory | git URL]
# Default: the public mirror of DRIMM on GitHub, tag v2.7 (reference repository:
# https://plmlab.math.cnrs.fr/lmrs/statistique/drimmc).
# Requirements: git, a C++ and a Fortran 77 compiler, the GSL library (Debian/Ubuntu:
# apt install git g++ gfortran make libgsl-dev).
set -e
SRC=${1:-https://github.com/nicolasv-dev/drimmC.git}
TAG=${DRIMM_TAG:-v2.7}
HERE=$(cd "$(dirname "$0")" && pwd)
DEST=${WEBDRIMM_BIN:-$HERE/bin}
WORK=$(mktemp -d)
trap 'rm -rf "$WORK"' EXIT

# The build is done in a copy of the sources (the tag v2.7 cannot be built
# out of its source tree).
if [ -d "$SRC" ]; then
  mkdir -p "$WORK/drimm"
  (cd "$SRC" && tar cf - --exclude=.git .) | (cd "$WORK/drimm" && tar xf -)
else
  git -c advice.detachedHead=false clone --quiet --depth 1 --branch "$TAG" "$SRC" "$WORK/drimm"
fi
cd "$WORK/drimm"
[ -f Makefile ] && make --quiet distclean > /dev/null 2>&1 || true
./configure --quiet
make --quiet -j"$(nproc 2>/dev/null || echo 2)" > /dev/null 2>&1 || { echo "Build of DRIMM failed" >&2; exit 1; }
mkdir -p "$DEST"
for p in DRIMM PVALUEdmm PROBAword PROBAlength; do
  cp "src/$p" "$DEST/$p"
done
echo "DRIMM installed in $DEST:"
"$DEST/DRIMM" -h 2>&1 | grep -m1 'DRIMM v'
