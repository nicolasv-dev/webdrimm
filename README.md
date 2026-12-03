# WebDRIMM — a web interface for drifting Markov models

WebDRIMM is a web interface for [DRIMM](https://github.com/nicolasv-dev/drimmC),
a C++ software for **drifting Markov models** (DMM): Markov chains whose transition matrix
varies (drifts) along the sequence, Π<sub>t/n</sub> = (1 − t/n) Π<sub>0</sub> + (t/n) Π<sub>1</sub>
for a linear drift, and more generally a polynomial or spline function of t/n. DMM model
heterogeneous sequences: DNA, RNA and protein sequences, but also sequences of behaviours or
states of a system.

WebDRIMM lets users who do not use the command line

* **estimate** a DMM from FASTA sequences (polynomial, softmax and spline drifts; one model
  per sequence, the mean of the models, or one model for all the sequences), or reload a
  model file;
* compute its **characteristics**: log-likelihood, AIC, BIC, stationary laws and marginal
  distributions along the sequence, transition matrices, reliability, availability,
  maintainability and failure rates;
* **simulate** sequences;
* **analyse words**: exact p-value of the number of occurrences of a word, probability of a
  word at each position, probabilities of the k-mers of a sequence.

Each result page offers all the files of the job in one archive and shows the DRIMM command lines that were run, so that an analysis prepared
on the web can be reproduced, or scaled up, with DRIMM on a computer.

## Installation

The complete instructions for a server (Linux, macOS, BSD, Windows with Docker or WSL;
Apache or nginx; SELinux) are in [`INSTALL.md`](INSTALL.md). In short:

Requirements: a web server with PHP ≥ 7.4 (Apache, or the PHP built-in server for a local
use), and the requirements of DRIMM (git, C++ and Fortran 77 compilers, the GSL library).
On Debian/Ubuntu: `apt install php-cli git g++ gfortran make libgsl-dev`.

```bash
./install_drimm.sh            # builds DRIMM 2.8.1 into bin/
php -S localhost:8080 -t www  # local use: open http://localhost:8080
```

`install_drimm.sh` clones DRIMM (tag `v2.8.1`) from its repository on GitHub; it also takes
another repository or a local source directory as argument. With Docker:

```bash
docker build -t webdrimm .
docker run -p 8080:80 webdrimm
```

On a server, publish the directory `www/` (Apache: `AllowOverride All` so that the
`.htaccess` files are used) and make `www/outputs/` writable by the web server. The
directory of the programs, of the results, the time limit of a job and the lifetime of the
results are set in [`www/config.php`](www/config.php) or by environment variables
(`WEBDRIMM_BIN`, `WEBDRIMM_OUTPUTS`, `WEBDRIMM_TIMEOUT`, `WEBDRIMM_KEEP_DAYS`, ...).

## Tests

```bash
tests/run_tests.sh
```

starts the PHP built-in server and runs the forms end to end: estimations with every kind
of drift, characteristics, simulation, the p-value of the EcoRI site `gaattc` in the phage
lambda genome (compared with the value given by DRIMM), word and k-mer probabilities, and
rejection of malformed requests (shell characters, unknown options, invalid model files,
invalid job identifiers). The tests are run by the continuous integration.

## Structure

| Path | Content |
|---|---|
| `www/model.php`, `www/run_model.php` | Model page: estimation, characteristics, simulation (program `DRIMM`) |
| `www/analysis.php`, `www/run_analysis.php` | Analysis page (`PVALUEdmm`, `PROBAword`, `PROBAlength`) |
| `www/results.php` | waiting page and results of a job |
| `www/download_all.php` | archive of all the files of a job |
| `www/lib.php`, `www/config.php` | checks of the forms, jobs, configuration |
| `www/help.php`, `www/download.php` | documentation |
| `www/files/` | alphabets and example data (phage lambda genome, a model file) |
| `INSTALL.md`, `install_drimm.sh`, `Dockerfile` | installation |
| `tests/` | end-to-end tests |
| `papers/joss/` | paper for the Journal of Open Source Software |

## History

WebDRIMM 1 (2018–2022) ran DRIMM 2.1 to 2.5 on the server of the University of Rouen
Normandy. WebDRIMM 2 runs DRIMM 2.8.1; see [`NEWS.md`](NEWS.md).

## References

1. N. Vergne (2008). Drifting Markov models with polynomial drift and applications to DNA
   sequences. *Statistical Applications in Genetics and Molecular Biology*, 7(1).
   [doi:10.2202/1544-6115.1326](https://doi.org/10.2202/1544-6115.1326)
2. V. S. Barbu, N. Vergne (2019). Reliability and survival analysis for drifting Markov
   models: modeling and estimation. *Methodology and Computing in Applied Probability*, 21,
   1407–1429. [doi:10.1007/s11009-018-9682-8](https://doi.org/10.1007/s11009-018-9682-8)

## License and contact

WebDRIMM is free software, distributed under the GNU General Public License, version 3
(see [`COPYING`](COPYING)). Authors: see [`AUTHORS`](AUTHORS).

For bugs and suggestions, please open an issue on
[GitHub](https://github.com/nicolasv-dev/webdrimm/issues) or write to
nicolas.vergne@univ-rouen.fr with the subject "WebDRIMM feedback". The repository is
[github.com/nicolasv-dev/webdrimm](https://github.com/nicolasv-dev/webdrimm).
