# Installing WebDRIMM on a server

WebDRIMM is a set of PHP pages that run the four programs of
[DRIMM](https://github.com/nicolasv-dev/drimmC) (`DRIMM`, `PVALUEdmm`, `PROBAword`,
`PROBAlength`) on the server. An installation has three parts:

1. build DRIMM 2.8.1 (C++ and Fortran, with the GSL library);
2. publish the directory `www/` with a web server running PHP;
3. let the web server write the results in `www/outputs/`.

WebDRIMM needs a Unix-like system (Linux, macOS, BSD): the jobs are run by `sh`. On
Windows, use Docker or WSL (section [Windows](#windows)).

Tested: Ubuntu 22.04 with the PHP built-in server (automatic tests, run by the continuous
integration). The Apache, nginx and Docker configurations and the instructions for the
other systems follow their usual conventions but have not all been tested; please report
any problem on [GitHub](https://github.com/nicolasv-dev/webdrimm/issues).

* [Requirements](#requirements)
* [Quickest: Docker](#quickest-docker)
* [Step by step](#step-by-step)
* [Instructions per system](#instructions-per-system)
* [Web server configuration](#web-server-configuration)
* [Configuration of WebDRIMM](#configuration-of-webdrimm)
* [Checking the installation](#checking-the-installation)
* [Maintenance and updates](#maintenance-and-updates)

## Requirements

| What | Why |
|---|---|
| git | download WebDRIMM and DRIMM |
| C and C++ compilers (gcc, g++ or clang) | build DRIMM |
| Fortran 77 compiler (gfortran) | build DRIMM (it includes BLAS and LAPACK routines) |
| make (GNU make) | build DRIMM |
| GSL, with its development files (`gsl-config`) | build DRIMM |
| a web server with PHP ≥ 7.4 | run the pages (Apache recommended, see below) |
| `sh`, `timeout` (or `gtimeout`), `nohup`, `tar` | run the jobs; present on Linux, see below for macOS |
| PHP extension zip (optional) | `.zip` archives for "Download all the files" (`.tar.gz` otherwise) |
| php-cli, curl, unzip (optional) | run the tests |

The autotools are not needed: the files they generate are in the repository of DRIMM.
Once built, the programs only need the C++ and Fortran run-time libraries
(`libstdc++`, `libgfortran`); keep them if you remove the compilers.

**Apache is recommended** because the security rules of WebDRIMM are in `.htaccess`
files: no script can run in the results directory, and the hidden files of the jobs and
`config.php`/`lib.php` cannot be downloaded. With nginx, these rules must be written in its configuration (see
[nginx](#nginx--php-fpm)).

## Quickest: Docker

On any system with Docker (Linux, macOS, Windows with Docker Desktop):

```bash
git clone https://github.com/nicolasv-dev/webdrimm.git
cd webdrimm
docker build -t webdrimm .
docker run -d --name webdrimm -p 8080:80 --restart unless-stopped webdrimm
```

WebDRIMM is then at `http://<server>:8080`. The image contains Apache, PHP and DRIMM 2.8.1;
nothing else is needed. The results are kept inside the container (they are lost when
the container is recreated); to keep them, add
`-v /srv/webdrimm-outputs:/var/www/html/outputs` and make that directory writable by the
user `www-data` of the container (uid 33).

## Step by step

The paths below assume that WebDRIMM is installed in `/var/www/webdrimm`; any directory
works.

1. **Install the requirements** of your system (see
   [Instructions per system](#instructions-per-system)).

2. **Download WebDRIMM:**

   ```bash
   sudo git clone https://github.com/nicolasv-dev/webdrimm.git /var/www/webdrimm
   ```

3. **Build DRIMM 2.8.1** into `/var/www/webdrimm/bin`:

   ```bash
   cd /var/www/webdrimm
   sudo ./install_drimm.sh
   ```

   The script clones the tag `v2.8.1` of DRIMM from GitHub, builds it in a temporary
   directory and copies the four programs into `bin/`. It prints `DRIMM v2.8.1` when it
   succeeds, and the last lines of the build log otherwise. It also accepts a local copy
   of the sources (`./install_drimm.sh /path/to/drimmC`); `DRIMM_TAG=...` selects another
   version and `MAKE=gmake` another make program.

4. **Let the web server write the results:**

   ```bash
   sudo chown -R <web-user> /var/www/webdrimm/www/outputs
   ```

   where `<web-user>` is `www-data` (Debian, Ubuntu), `apache` (RHEL, Rocky, Alma,
   Fedora), `wwwrun` (openSUSE), `www` (FreeBSD) or `_www` (macOS).

5. **Configure the web server** so that its document root is `/var/www/webdrimm/www`
   (see [Web server configuration](#web-server-configuration)), and PHP (see
   [PHP settings](#php-settings)). Only `www/` must be reachable from the web; `bin/`,
   `tests/` and the other files must stay outside the document root.

6. **Check** the installation (see [Checking the installation](#checking-the-installation)).

## Instructions per system

### Debian, Ubuntu

```bash
sudo apt update
sudo apt install git gcc g++ gfortran make libgsl-dev \
                 apache2 libapache2-mod-php php-zip php-cli curl unzip
```

Web user: `www-data`. Apache configuration: `/etc/apache2/sites-available/`, enabled with
`sudo a2ensite webdrimm && sudo systemctl reload apache2`.

### RHEL, Rocky Linux, AlmaLinux, Fedora

```bash
sudo dnf install git gcc gcc-c++ gcc-gfortran make gsl-devel \
                 httpd php php-cli curl unzip
sudo dnf install php-pecl-zip      # optional (php-zip on some versions)
sudo systemctl enable --now httpd php-fpm
```

On RHEL-like systems, `gsl-devel` may require the CodeReady Builder / PowerTools
repository (`sudo dnf config-manager --set-enabled crb`, or `powertools`) and EPEL. Web
user: `apache`. Apache configuration: `/etc/httpd/conf.d/webdrimm.conf`.

**SELinux** (enabled by default) blocks writing and running programs from a web
application. Allow them with:

```bash
sudo semanage fcontext -a -t httpd_sys_rw_content_t '/var/www/webdrimm/www/outputs(/.*)?'
sudo semanage fcontext -a -t httpd_sys_script_exec_t '/var/www/webdrimm/bin(/.*)?'
sudo restorecon -R /var/www/webdrimm
```

(`semanage` is in the package `policycoreutils-python-utils`.) If jobs still fail,
`sudo ausearch -m avc -ts recent` shows what SELinux denied.

### openSUSE, SUSE

```bash
sudo zypper install git gcc gcc-c++ gcc-fortran make gsl-devel \
                    apache2 apache2-mod_php8 php8 php8-zip php8-cli curl unzip
sudo a2enmod php8
sudo systemctl enable --now apache2
```

Web user: `wwwrun`. Apache configuration: `/etc/apache2/vhosts.d/webdrimm.conf`.

### macOS

With [Homebrew](https://brew.sh):

```bash
xcode-select --install             # C and C++ compilers, git, make
brew install gcc gsl php httpd coreutils
```

`gcc` provides `gfortran`; `coreutils` provides `gtimeout`, used by WebDRIMM to limit
the running time of the jobs (without it, the jobs are not limited). To serve WebDRIMM on
the local machine only, the PHP built-in server is enough (see
[Checking the installation](#checking-the-installation)); for a real server, configure
the Apache of Homebrew (`$(brew --prefix)/etc/httpd/httpd.conf`) with the PHP module, as
indicated by `brew info php`. Web user: your user, or `_www` for the Apache of the system.

### FreeBSD

```bash
sudo pkg install git gcc gmake gsl apache24 mod_php83 php83 php83-zip curl
cd /var/www/webdrimm
sudo MAKE=gmake ./install_drimm.sh
```

`gcc` provides `gfortran`; DRIMM must be built with GNU make (`MAKE=gmake`). Web user:
`www`. Apache configuration: `/usr/local/etc/apache24/Includes/webdrimm.conf`.

### Windows

DRIMM and the jobs of WebDRIMM need a Unix-like system. Two possibilities:

* **Docker Desktop**: follow [Quickest: Docker](#quickest-docker).
* **WSL 2** (Windows Subsystem for Linux): install Ubuntu (`wsl --install -d Ubuntu`), then
  follow the instructions for [Debian, Ubuntu](#debian-ubuntu) inside Ubuntu.

## Web server configuration

### Apache

A virtual host whose document root is `www/`, with `.htaccess` files enabled:

```apache
<VirtualHost *:80>
    ServerName webdrimm.example.org
    DocumentRoot /var/www/webdrimm/www

    <Directory /var/www/webdrimm/www>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

`AllowOverride All` is required: without it, the rules of `www/.htaccess` and
`www/outputs/.htaccess` are ignored. To publish WebDRIMM in a sub-directory of an existing
site instead (for instance `https://example.org/WebDRIMM/`), use
`Alias /WebDRIMM /var/www/webdrimm/www` with the same `<Directory>` block.

Use HTTPS on a public server, for instance with [Certbot](https://certbot.eff.org)
(`sudo certbot --apache`).

### nginx + PHP-FPM

nginx ignores the `.htaccess` files; their rules are in the configuration below (adapt the
path of the PHP-FPM socket to your system):

```nginx
server {
    listen 80;
    server_name webdrimm.example.org;
    root /var/www/webdrimm/www;
    index index.php;
    client_max_body_size 12M;

    # hidden files and the PHP libraries are never served
    location ~ /\. { deny all; }
    location ~ ^/(config|lib)\.php$ { deny all; }

    # results: plain text, never executed
    location ^~ /outputs/ {
        location ~ /\. { deny all; }
        types { }
        default_type text/plain;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;   # Debian/Ubuntu; elsewhere: include fastcgi_params
        fastcgi_pass unix:/run/php/php-fpm.sock;   # e.g. /run/php/php8.1-fpm.sock
    }
}
```

The web user is then the user of the PHP-FPM pool (`www-data` on Debian and Ubuntu).

### PHP settings

In the `php.ini` used by the web server (or a file in its `conf.d/` directory):

```ini
upload_max_filesize = 2M
post_max_size = 12M
```

and check that `exec` is **not** listed in `disable_functions`: WebDRIMM uses it to start
DRIMM. `post_max_size` must hold all the files of a form (sequences, model, alphabet and
sequence files for the log-likelihood, AIC and BIC). If you raise `WEBDRIMM_MAX_UPLOAD`
(below), raise these two values accordingly.

## Configuration of WebDRIMM

The settings are in [`www/config.php`](www/config.php); each one can also be given as an
environment variable of the web server (Apache: `SetEnv WEBDRIMM_TIMEOUT 1200` in the
virtual host; PHP-FPM: `env[WEBDRIMM_TIMEOUT] = 1200` in the pool configuration).

| Setting | Default | Meaning |
|---|---|---|
| `WEBDRIMM_BIN` | `bin/` of the repository | directory of the four DRIMM programs |
| `WEBDRIMM_OUTPUTS` | `www/outputs` | directory of the jobs (writable by the web user) |
| `WEBDRIMM_OUTPUTS_URL` | `outputs` | URL of that directory, relative to the pages |
| `WEBDRIMM_MAX_UPLOAD` | 2 MB | maximal size of an uploaded file |
| `WEBDRIMM_TIMEOUT` | 600 s | maximal running time of a job (0: no limit) |
| `WEBDRIMM_KEEP_DAYS` | 7 | the jobs older than this are deleted (0: never) |

The bounds of the forms (order ≤ 6, degree ≤ 10, segments ≤ 20, allers-retours ≤ 50,
simulated sequences ≤ 100) are constants at the end of `config.php`. With the default
layout (DRIMM built in `bin/` by `install_drimm.sh`), nothing needs to be changed.

## Checking the installation

* **Automatic tests** (requires php-cli and curl): they start the PHP built-in server,
  submit the forms and compare the results with those of DRIMM.

  ```bash
  cd /var/www/webdrimm
  tests/run_tests.sh
  ```

  The last line must be `47 tests, 0 failures` (or more tests in later versions).

* **Local use without a web server**:

  ```bash
  php -S localhost:8080 -t www
  ```

  then open `http://localhost:8080`.

* **On the server**: open the site; the Help page must show the help of `DRIMM v2.8.1`
  (otherwise `WEBDRIMM_BIN` is wrong). On the Model page, upload the example file
  `www/files/lambda.fa` (DNA, Poly, order 1, degree 1, log-likelihood checked): the result
  page must give `L =-66482.5902`. On the Analysis page, the model file `drimm.config_0.out`
  of that job and the word `gaattc` with 5 occurrences give the p-value `0.00124082`.

* **Common problems**:

  | Symptom | Cause |
  |---|---|
  | "The program DRIMM is not installed on this server" | `install_drimm.sh` not run, or `WEBDRIMM_BIN` wrong |
  | "The output directory ... is not writable" | step 4 (`chown`), or SELinux (see RHEL) |
  | the job stays "Running" for ever, or ends with no result | `exec` disabled in PHP, SELinux, or no `sh`/`nohup` |
  | "The request is empty" | file larger than `post_max_size` |
  | files of `outputs/` executed, or hidden files of the jobs downloadable | `AllowOverride All` missing (Apache) or nginx rules missing |

## Maintenance and updates

* **Old jobs** are deleted automatically when a new job is submitted
  (`WEBDRIMM_KEEP_DAYS`). On a little-used server, a daily cron job does the same:

  ```bash
  find /var/www/webdrimm/www/outputs -mindepth 1 -maxdepth 1 -type d -mtime +7 -exec rm -rf {} +
  ```

* **Update WebDRIMM**:

  ```bash
  cd /var/www/webdrimm
  sudo git pull
  ```

* **Another version of DRIMM**:

  ```bash
  sudo DRIMM_TAG=v2.8.1 ./install_drimm.sh
  ```

  (replace `v2.8.1` by the tag of the version), then run the tests.
