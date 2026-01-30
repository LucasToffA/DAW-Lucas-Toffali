FROM php:8.4-apache
RUN docker-php-ext-install pdo pdo_mysql
# ADD src /var/www/html
RUN apt update
RUN apt install -y git
RUN git clone https://github.com/LucasToffA/DAW-Lucas-Toffali /var/www/html
EXPOSE 80