#!/bin/sh
# Tests of WebDRIMM: syntax of the PHP files, then end-to-end runs through the PHP
# built-in web server (estimation, characteristics, p-value, word and k-mer
# probabilities, and rejection of malformed requests).
#
# Requirements: php-cli, curl, and DRIMM 2.8.4 installed in bin/ (./install_drimm.sh).
# Usage: tests/run_tests.sh
set -u
ROOT=$(cd "$(dirname "$0")/.." && pwd)
WWW=$ROOT/www
FILES=$WWW/files
export WEBDRIMM_BIN=${WEBDRIMM_BIN:-$ROOT/bin}
export WEBDRIMM_OUTPUTS=$(mktemp -d)
PORT=${PORT:-8765}
URL=http://127.0.0.1:$PORT
TMP=$(mktemp -d)
fails=0
n=0

ok()   { n=$((n + 1)); echo "ok $n - $1"; }
nok()  { n=$((n + 1)); fails=$((fails + 1)); echo "not ok $n - $1"; }
check() { if [ "$1" -eq 0 ]; then ok "$2"; else nok "$2"; fi; }

# 1. Syntax.
for f in "$WWW"/*.php; do
  php -l "$f" > /dev/null 2>&1
  check $? "php -l $(basename "$f")"
done

# 2. Web server (the jobs of the tests go to a temporary directory).
php -S 127.0.0.1:$PORT -t "$WWW" > "$TMP/server.log" 2>&1 &
SERVER=$!
trap 'kill $SERVER 2>/dev/null; rm -rf "$TMP" "$WEBDRIMM_OUTPUTS"' EXIT
sleep 1

# Posts a form; prints the final page once the job is finished.
submit() {
  page=$1; shift
  loc=$(curl -s -o "$TMP/post.html" -w '%{redirect_url}' "$@" "$URL/$page")
  if [ -z "$loc" ]; then cat "$TMP/post.html"; return; fi
  i=0
  while [ $i -lt 120 ]; do
    curl -s "$loc" > "$TMP/res.html"
    grep -q 'Running' "$TMP/res.html" || break
    sleep 1; i=$((i + 1))
  done
  cat "$TMP/res.html"
}

has() { grep -q -- "$1" "$TMP/out.html"; check $? "$2"; }

for p in model.php analysis.php help.php download.php; do
  code=$(curl -s -o /dev/null -w '%{http_code}' "$URL/$p")
  [ "$code" = 200 ]; check $? "GET $p"
done
curl -s "$URL/help.php" | grep -q 'DRIMM v2.8.4'; check $? "help shows DRIMM v2.8.4"
curl -s "$URL/model.php" | grep -q 'DRIMM 2.8.4 &ndash;'; check $? "footer shows DRIMM 2.8.4"

# Linear DMM of order 1 on lambda, as in the JOSS paper of DRIMM.
submit run_model.php -F alphabet=DNA -F method=Poly -F model_type=s -F order=1 -F degree=1 \
  -F L=1 -F AIC=1 -F BIC=1 -F law=1 -F R=1 -F R_ws=2 -F R_in=0 -F R_out=100 \
  -F simu=1 -F nbsimu=1 -F "sequence_file=@$FILES/lambda.fa" > "$TMP/out.html"
has 'L =-66482.5902' 'Poly: log-likelihood of lambda'
has 'AIC =133013.1804' 'Poly: AIC of lambda'
has 'drimm.config_0.out' 'Poly: model file'
has 'drimm.simulation_0.out' 'Poly: simulation'
has 'drimm.trace_R_0_2_0_100.out' 'Poly: reliability'
has 'DRIMM -Poly -s files/sequences.fa -deg 1 -order 1' 'Poly: command shown'
# Model size n = L - 1 given in the form: same model as by default (DRIMM 2.8.1).
submit run_model.php -F alphabet=DNA -F method=Poly -F model_type=s -F order=1 -F degree=1 \
  -F size=48501 -F L=1 -F "sequence_file=@$FILES/lambda.fa" > "$TMP/out.html"
has 'L =-66482.5902' 'Poly with model size L - 1: same log-likelihood'
# Two sequences of different lengths (letters 1-3000 and 3001-4500 of lambda), DRIMM 2.8.4:
# mean of the models (relative positions t/m) and one model for all the sequences
# (absolute positions t/n, n = 2999); same log-likelihoods as fit_dmm() of drimmR.
grep -v '^>' "$FILES/lambda.fa" | tr -d ' \n\r' > "$TMP/lam.txt"
{ echo ">first"; cut -c1-3000 "$TMP/lam.txt"; echo ">second"; cut -c3001-4500 "$TMP/lam.txt"; } > "$TMP/two.fa"
submit run_model.php -F alphabet=DNA -F method=Poly -F model_type=sm -F order=1 -F degree=2 \
  -F L=1 -F "sequence_file=@$TMP/two.fa" > "$TMP/out.html"
has 'first : L =-4087.521014' 'mean of the models: log-likelihood of the longer sequence'
has 'second : L =-2030.191256' 'mean of the models: log-likelihood of the shorter sequence'
submit run_model.php -F alphabet=DNA -F method=Poly -F model_type=ss -F order=1 -F degree=2 \
  -F L=1 -F "sequence_file=@$TMP/two.fa" > "$TMP/out.html"
has 'first : L =-4076.294212' 'one model for all: log-likelihood of the longer sequence'
has 'second : L =-2037.80236' 'one model for all: log-likelihood of the shorter sequence'

for m in PolyM Softmax; do
  submit run_model.php -F alphabet=DNA -F method=$m -F model_type=s -F order=1 -F degree=2 \
    -F L=1 -F "sequence_file=@$FILES/lambda.fa" > "$TMP/out.html"
  has 'drimm.config_0.out' "$m: model file"
done
submit run_model.php -F alphabet=DNA -F method=SpM -F model_type=s -F order=1 -F degree=3 \
  -F segments=2 -F "sequence_file=@$FILES/lambda.fa" > "$TMP/out.html"
has 'drimm.config_0.out' 'SpM: model file'
submit run_model.php -F alphabet=DNA -F method=SpH -F model_type=s -F order=1 \
  -F segments=2 -F nar=2 -F "sequence_file=@$FILES/lambda.fa" > "$TMP/out.html"
has 'drimm.config_0.out' 'SpH: model file'

# A given model file (Use 2).
submit run_model.php -F alphabet=DNA -F law=1 -F "config_file=@$FILES/lambda_poly1.config.out" > "$TMP/out.html"
has 'drimm.config.out' 'model file: reloaded'

# Analysis: p-value of gaattc in lambda, word and k-mer probabilities.
submit run_analysis.php -F alphabet=DNA -F "config_file=@$FILES/lambda_poly1.config.out" \
  -F pvalue=1 -F word=gaattc -F occurrences=5 -F wp=1 -F word2=gaattc -F in=0 -F out=10 \
  -F kmer=1 -F length=3 -F in2=0 -F out2=10 -F "sequence_file=@$FILES/lambda.fa" > "$TMP/out.html"
has '0.00124082' 'p-value of gaattc'
has 'gaattc.out' 'word probabilities'
has 'kmer.probalength_3.out' 'k-mer probabilities'

# Archive of all the files of a job; the commands run again in the extracted directory.
id=$(grep -o 'download_all.php?id=[0-9a-f]*' "$TMP/out.html" | head -1 | cut -d= -f2)
[ -n "$id" ]; check $? 'link to the archive'
curl -s -D "$TMP/headers" -o "$TMP/archive" "$URL/download_all.php?id=$id"
mkdir -p "$TMP/x"
if grep -qi 'filename="webdrimm_.*\.zip"' "$TMP/headers"; then
  (cd "$TMP/x" && unzip -q ../archive)
else
  tar xzf "$TMP/archive" -C "$TMP/x"
fi
X=$TMP/x/webdrimm_$id
for f in commands.txt stdout.txt gaattc.out kmer.probalength_3.out files/model.config files/sequences.fa DNA.alpha; do
  [ -f "$X/$f" ]; check $? "archive contains $f"
done
(cd "$X" && PATH=$WEBDRIMM_BIN:$PATH sh commands.txt > rerun.txt 2>&1)
grep -q '0.00124082' "$X/rerun.txt"; check $? 'commands of the archive run again'
curl -s "$URL/download_all.php?id=0123456789abcdef" > "$TMP/out.html"
has 'Unknown job' 'archive of an unknown job is refused'

# Malformed requests are rejected before anything is run.
submit run_analysis.php -F alphabet=DNA -F "config_file=@$FILES/lambda_poly1.config.out" \
  -F pvalue=1 --form-string 'word=a;touch /tmp/webdrimm_pwned' -F occurrences=5 > "$TMP/out.html"
has 'must be made of 1 to 30 letters' 'shell characters in a word are rejected'
submit run_model.php -F alphabet=DNA -F method=Poly -F model_type=s --form-string 'order=1 -L' -F degree=1 \
  -F "sequence_file=@$FILES/lambda.fa" > "$TMP/out.html"
has 'Order must be' 'non-integer order is rejected'
submit run_model.php -F alphabet=DNA --form-string 'method=Poly -simu 9' -F model_type=s -F order=1 -F degree=1 \
  -F "sequence_file=@$FILES/lambda.fa" > "$TMP/out.html"
has 'Unknown drift' 'unknown option is rejected'
submit run_model.php -F alphabet=DNA -F "config_file=@$FILES/sequences.fa" > "$TMP/out.html"
has 'numbers only' 'a sequence given as model file is rejected'
submit run_model.php -F alphabet=DNA -F method=SpM -F model_type=s -F order=1 -F degree=1 -F segments=2 \
  -F size=100 -F "sequence_file=@$FILES/lambda.fa" > "$TMP/out.html"
has 'cannot be given with spline' 'model size with splines is rejected'
curl -s "$URL/results.php?id=../../etc" > "$TMP/out.html"
has 'Unknown job' 'job identifiers are checked'
[ ! -e /tmp/webdrimm_pwned ]; check $? 'no command injection'

echo "$n tests, $fails failures"
[ $fails -eq 0 ]
