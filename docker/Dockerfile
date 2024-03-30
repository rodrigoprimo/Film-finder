ARG NODE_VERSION=20

#RUN mkdir public
#COPY ./ ./
#RUN npm install
#RUN yarn install
#COPY assets assets/
#COPY webpack.config.js ./

FROM php:8.2.17-apache-bullseye
COPY . /var/html/www
WORKDIR /var/html/www

RUN apt-get update && apt-get install -y \ 
    && docker-php-ext-install pdo_mysql

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

#FROM node:latest
#WORKDIR /app
#COPY ./ ./
#RUN yarn install
#RUN yarn run dev

#COPY --from=symfony_assets_builder /srv/app/public/build public/build
 


