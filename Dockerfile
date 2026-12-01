# WebDRIMM with DRIMM 2.7, served by Apache + PHP.
#   docker build -t webdrimm .
#   docker run -p 8080:80 webdrimm      then open http://localhost:8080
FROM php:8.3-apache
RUN apt-get update \
 && apt-get install -y --no-install-recommends git g++ gfortran make libgsl-dev \
 && rm -rf /var/lib/apt/lists/* \
 && a2enmod headers
ARG DRIMM_SRC=https://plmlab.math.cnrs.fr/lmrs/statistique/drimmc.git
COPY install_drimm.sh /opt/webdrimm/install_drimm.sh
RUN WEBDRIMM_BIN=/opt/drimm/bin /opt/webdrimm/install_drimm.sh "$DRIMM_SRC"
ENV WEBDRIMM_BIN=/opt/drimm/bin
COPY www/ /var/www/html/
RUN sed -ri 's/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf \
 && echo 'SetEnv WEBDRIMM_BIN /opt/drimm/bin' > /etc/apache2/conf-enabled/webdrimm.conf \
 && echo 'upload_max_filesize = 2M' > /usr/local/etc/php/conf.d/webdrimm.ini \
 && echo 'post_max_size = 12M' >> /usr/local/etc/php/conf.d/webdrimm.ini \
 && chown -R www-data:www-data /var/www/html/outputs
