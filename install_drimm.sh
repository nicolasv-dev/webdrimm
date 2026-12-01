#!/bin/sh
# Builds the four programs of DRIMM 2.7 (DRIMM, PVALUEdmm, PROBAword, PROBAlength)
# and copies them into the directory bin/ of WebDRIMM (or into $WEBDRIMM_BIN).
#
# Usage: ./install_drimm.sh [DRIMM source directory | git URL]
# Default: the repository of DRIMM on PLMLab, tag v2.7.
# Requirements: git, a C++ and a Fortran 77 compiler, the GSL library (Debian/Ubuntu:
# apt install git g++ gfortran make libgsl-dev).
set -e
SRC=${1:-https://plmlab.math.cnrs.fr/lmrs/statistique/drimmc.git}
TAG=${DRIMM_TAG:-v2.7}
HERE=$(cd "$(dirname "$0")" && pwd)
DEST=${WEBDRIMM_BIN:-$HERE/bin}
WORK=$(mktemp -d)
trap 'rm -rf "$WORK"' EXIT

if [ -d "$SRC" ]; then
  SRC=$(cd "$SRC" && pwd)
else
  git clone --quiet --depth 1 --branch "$TAG" "$SRC" "$WORK/drimm"
  SRC=$WORK/drimm
fi
mkdir -p "$WORK/build"
cd "$WORK/build"
"$SRC/configure" --quiet
make --quiet -j"$(nproc 2>/dev/null || echo 2)" > /dev/null
mkdir -p "$DEST"
for p in DRIMM PVALUEdmm PROBAword PROBAlength; do
  cp "src/$p" "$DEST/$p"
done
echo "DRIMM installed in $DEST:"
"$DEST/DRIMM" -h 2>&1 | grep -m1 'DRIMM v'
