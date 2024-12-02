# Honeypot Group 33
Smart watch Shopping website<br>
Front-end : **HTML, CSS**<br>
Back-end : **PHP**<br>
Database : **Sqlite**

Overview honeypots with solution

Honeypot Nr1 - SQLi 

The goal of this honeypot challenge is to log in to fake admin account exploiting SQLi vulnerability.
SOLUTION - enter "admin' OR '1'='1' --" in password or username input.

Honeypot Nr2 - XSS

Simple XSS Honeypot  
With Logging for payloads that are attempted
This honeypot allows a single payload to appear as a succesful exploit giving fake success notification
SOLUTION - "</iframe><script>alert(123)</script

Honeypot Nr3 - Directory Traversal

Simple directory traversal vulnerability mimic to analyze behaviour
Gives a simple success message

SOLUTION - ../files/passwords.txt in the file path

Overview secure part of web environment

    We have session managment to allow only logged in users to browse, unauthorized directed to login
    We use in all database queries prepared statements
    For login we also are Hashing passwords
    Upload Avatar made secure by validating file types, allowing only JPED and PNG
        further enforcing limit of 2MB
        also after upload generating a unique filename for uploaded file
    We have avatar managment that deleted old avatar file when new one uploaded
    For admin panel we have a basic check for if the account is an admin account
        we have an option with that to disable users which will prevent them from login using the same account again

Overview of the created dashboards

We have 2 dashboards

1. General info dashboard
    Provides:
    log volume over time - To identify abnormal activity
    Log level distribution - To see if there is any configuration issues or system errors
    Status code count - To see if there are not any broken links or user errors
    OS accessing web environment - To identify abnormal access patterns 
    Top accessed paths - To view most targets of an attack

2. Attack analyze dashboard
    Provides:
    Status code distribution - To detect any suspicious activity and brute force attempts 
    Request volume over time - To identify attack patterns
    Top IP addresses by Request count - To detect potential attackers
    Top requested urls - To identify targets of attacks
    Request rate by ip - To detect pattern of attack

Step by step guide to setup the environment

#### 1. Installing NGINX

`sudo apt install curl gnupg2 ca-certificates lsb-release debian-archive-keyring git`

`curl https://nginx.org/keys/nginx_signing.key | gpg --dearmor | sudo tee /usr/share/keyrings/nginx-archive-keyring.gpg >/dev/null`  

`gpg --dry-run --quiet --no-keyring --import --import-options import-show /usr/share/keyrings/nginx-archive-keyring.gpg`  
  
`echo "deb [signed-by=/usr/share/keyrings/nginx-archive-keyring.gpg] http://nginx.org/packages/debian `lsb_release -cs` nginx" | sudo tee /etc/apt/sources.list.d/nginx.list`  

`sudo apt update`  
  
`sudo apt install nginx`  

`PATH=/usr/sbin/:$PATH `  

`nginx -v`  

`sudo apt install php8.2-fpm -y`  

`sudo usermod -aG www-data nginx`

#### 2. Configure NGINX

- Create certificates:  

 `sudo openssl req -x509 -nodes -days 365 -newkey rsa:2048 -keyout /etc/ssl/private/nginx-selfsigned.key -out /etc/ssl/certs/nginx-selfsigned.crt`
 - Hide version of NGINX by setting `server_tokens` directive to `off`

`sudo nano /etc/nginx/conf.d/default.conf`

```
server {
    listen       80;
    http2 on;
    server_name  localhost;
    server_tokens off;

    return 301 https://$host$request_uri;

    location / {
        limit_req zone=one burst=10 nodelay;
        try_files $uri $uri/ =404;
     }

}

server {
    listen       443 ssl;
    http2 on;
    server_name localhost;

    ssl_certificate     /etc/ssl/certs/nginx-selfsigned.crt;
    ssl_certificate_key /etc/ssl/private/nginx-selfsigned.key;
    ssl_protocols       TLSv1.3;
    ssl_ciphers         HIGH:!aNULL:!MD5;

    server_tokens off;

    add_header X-Content-Type-Options nosniff;
    add_header X-Frame-Options SAMEORIGIN;
    add_header X-XSS-Protection "1; mode=block";
    add_header Content-Security-Policy "default-src 'self'; script-src 'self'; object-src 'none';";
    add_header Strict-Transport-Security "max-age=31536000; includeSubDomains; preload" always;

    root /usr/share/nginx/Honeypot-group-33;
    index index.html index.htm index.php;

    # Enable ModSecurity
    modsecurity on;
    modsecurity_rules_file /etc/nginx/modsec/main.conf;


    location / {
      limit_except GET POST { deny all; } # Only allow GET and POST
      limit_req zone=one burst=10 nodelay;
      try_files $uri $uri/ =404;
    }

    location ~ \.php {
      fastcgi_pass    unix:/run/php/php8.2-fpm.sock;
      fastcgi_param   SCRIPT_FILENAME  $document_root$fastcgi_script_name;
      include         fastcgi_params;
    }

    #error_page  404              /404.html;

    # redirect server error pages to the static page /50x.html
    #
    error_page   500 502 503 504  /50x.html;
    location = /50x.html {
        root   /usr/share/nginx/Honeypot-group-33;
    }
}
    
```

- Configure config for a webpage at a random port:
  `sudo nano /etc/nginx/conf.d/randompage.conf`
```
server {
    listen 584;
    server_name localhost;

    root /usr/share/nginx/random_port_site;
    index index.html index.php;

    location / {
        limit_req zone=one burst=10 nodelay;
        try_files $uri $uri/ =404;
    }

 location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
        fastcgi_param  SCRIPT_FILENAME   $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    # Prevent MIME type sniffing (protects dynamically loaded resources)
    add_header X-Content-Type-Options "nosniff";

    # Define a basic Content-Security-Policy to prevent inline scripts and content from untrusted sources
    add_header Content-Security-Policy "default-src 'self'; script-src 'self'; object-src 'none';";

    # Prevent embedding in iframes (clickjacking protection for sensitive pages)
    add_header X-Frame-Options "SAMEORIGIN";

    # Add HSTS header
    add_header Strict-Transport-Security "max-age=31536000; includeSubDomains; preload" always;

    # Prevent simple XSS attacks
    add_header X-XSS-Protection "1; mode=block";



    # Enable ModSecurity
    modsecurity on;
    modsecurity_rules_file /etc/nginx/modsec/main.conf;


}
```
- For both default.conf and randompage.conf add "limit_req zone=one burst=10 nodelay;" in "location / " object to specify how many requests can be made from a single IP address within a certain time period. Can help protect the server from being overwhelmed by too many requests, which can be particularly useful against denial-of-service (DoS) attacks or abusive traffic patterns.


- Add necessary headers to the config:

```
    # Prevent MIME type sniffing (protects dynamically loaded resources)
    add_header X-Content-Type-Options "nosniff";

    # Define a basic Content-Security-Policy to prevent inline scripts and content from untrusted sources
    add_header Content-Security-Policy "default-src 'self'; script-src 'self'; object-src 'none';";

    # Prevent embedding in iframes (clickjacking protection for sensitive pages)
    add_header X-Frame-Options "SAMEORIGIN";

    # Add HSTS header
    add_header Strict-Transport-Security "max-age=31536000; includeSubDomains; preload" always;

    # Prevent simple XSS attacks
    add_header X-XSS-Protection "1; mode=block";
```

- Add " limit_req_zone $binary_remote_addr zone=one:10m rate=10r/s " line to enable rate limit, which is also configured in default.conf, randompage.conf.
`sudo nano /etc/nginx/nginx.conf`
```
user  nginx;
worker_processes  auto;

error_log  /var/log/nginx/error.log notice;
pid        /var/run/nginx.pid;

load_module modules/ngx_http_modsecurity_module.so;

events {
    worker_connections  1024;
}


http {
    include       /etc/nginx/mime.types;
    default_type  application/octet-stream;

    log_format  main  '$remote_addr - $remote_user [$time_local] "$request" '
                      '$status $body_bytes_sent "$http_referer" '
                      '"$http_user_agent" "$http_x_forwarded_for"';

    access_log  /var/log/nginx/access.log  main;

    sendfile        on;
    #tcp_nopush     on;

    keepalive_timeout  65;

    limit_req_zone $binary_remote_addr zone=one:10m rate=10r/s;

    #gzip  on;

    include /etc/nginx/conf.d/*.conf;
}
```

#### 3. Creating the web environment

As base taken and cloned already made environment https://github.com/RUSHIGoswami/timups/tree/master

Edited Admin panel, login, avatar, navigation and added our own database removing all uses of old database and changing to ours

Cloned then from https://github.com/UnknownTipchik/Honeypot-group-33/tree/main

# Part 2: Filebeat

### 1. In the VM with NGINX server, install Filebeat

`sudo apt install gnupg`

`wget -qO - https://artifacts.elastic.co/GPG-KEY-elasticsearch | sudo gpg --dearmor -o /usr/share/keyrings/elasticsearch-keyring.gpg`

`sudo apt-get install apt-transport-https`

`echo "deb [signed-by=/usr/share/keyrings/elasticsearch-keyring.gpg] https://artifacts.elastic.co/packages/8.x/apt stable main" | sudo tee /etc/apt/sources.list.d/elastic-8.x.list`

`sudo apt-get update`

`sudo apt install filebeat`

### 2. Configure Filebeat

- Get the fingerprint from elasticsearch to setup SSL
`sudo openssl x509 -fingerprint -sha256 -in /etc/elasticsearch/certs/http_ca.crt`

- Edit `/etc/filebeat/filebeat.yml`
```
output.elasticsearch:
  # Array of hosts to connect to.
  hosts: ["elk.hp.technet.howest.be:9200"]

  # Performance preset - one of "balanced", "throughput", "scale",
  # "latency", or "custom".
  preset: balanced

  # Protocol - either `http` (default) or `https`.
  protocol: "https"

  # Authentication credentials - either API key or username/password.
  #api_key: "id:api_key"
  username: "group-33"
  password: "elkhnptjas1"

  ssl:
        enabled: true
        ca_trusted_fingeprint: "283B8D5987C5EE09280451F532CCFB2E1AB777ED2955FA5F1B6FD1ADA85AB67E"
        verification_mode: "none"
  index: "group-33-filebeat"
setup.template.name: "group-33-filebeat"
setup.template.pattern: "group-33-filebeat"
```

- Enable the filebeat module nginx:
`sudo filebeat modules enable nginx`

`sudo nano /etc/filebeat/modules.d/nginx.yml`
```
Module: nginx
Docs: https://www.elastic.co/guide/en/beats/filebeat/main/filebeat-module-nginx.html
- module: nginx
  # Access logs
  access:
    enabled: true
    # Set custom paths for the log files. If left empty,
    # Filebeat will choose the paths depending on your OS.
    #var.paths:
  # Error logs
  error:
    enabled: true
    # Set custom paths for the log files. If left empty,
    # Filebeat will choose the paths depending on your OS.
    #var.paths:

```

- Enable Filebeat service:
`sudo systemctl enable filebeat`
`sudo systemctl start filebeat`

### 3. Setup Filebeat on Kibana

- Go to the Kibana menu / Analytics / Discover
- Select the filebeat index at the top right of the discover page.

# Part 4: WAF

### 1. In the VM with NGINX server, install ModSecurity Framework

`sudo apt-get install git g++ apt-utils autoconf automake build-essential libcurl4-openssl-dev libgeoip-dev liblmdb-dev libpcre2-dev libtool libxml2-dev libyajl-dev pkgconf zlib1g-dev`

`git clone --recursive https://github.com/owasp-modsecurity/ModSecurity ModSecurity`

`cd ModSecurity/`  

`git submodule init` 

`git submodule update`

`./build.sh`

`./configure --with-pcre2`

`make`

`sudo make install`

### 2. Install ModSecurity NGINX plugin

`sudo mkdir /usr/local/src/cpg`

`cd /usr/local/src/cpg`  

`sudo git clone https://github.com/SpiderLabs/ModSecurity-nginx`  

`sudo wget http://nginx.org/download/nginx-1.26.2.tar.gz`  

`sudo tar -xvzf nginx-1.26.2.tar.gz`  

`cd nginx-1.26.2/`  

`sudo ./configure --with-compat --with-openssl=/usr/include/openssl/ --add-dynamic-module=/usr/local/src/cpg/ModSecurity-nginx`  

`sudo make modules`  

`sudo cp objs/ngx_http_modsecurity_module.so /etc/nginx/modules/`


- Edit the default NGINX configuration and add `load_module modules/ngx_http_modsecurity_module.so;` to enable the ModSecurity module.

`sudo nano /etc/nginx/nginx.conf`
```
load_module modules/ngx_http_modsecurity_module.so;
```

### 3. Configure ModSecurity

- Edit the configuration file to adjust the rules to detect and block traffic.
`sudo mkdir /etc/nginx/modsec`

`sudo git clone https://github.com/coreruleset/coreruleset /opt/coreruleset`  

`sudo mv /opt/coreruleset/crs-setup.conf.example  /opt/coreruleset/crs-setup.conf`  

`sudo mv /opt/coreruleset/rules/REQUEST-900-EXCLUSION-RULES-BEFORE-CRS.conf.example /opt/coreruleset/rules/REQUEST-900-EXCLUSION-RULES-BEFORE-CRS.conf  `

`sudo cp ~/ModSecurity/unicode.mapping /etc/nginx/modsec`  

`sudo cp ~/ModSecurity/modsecurity.conf-recommended /etc/nginx/modsec/modsecurity.conf`

`sudo nano /etc/nginx/modsec/modsecurity.conf`
```
SecRuleEngine On
```

- Create and edit `/etc/nginx/modsec/main.conf`. And add the following lines to the config file:

```
Include /etc/nginx/modsec/modsecurity.conf  
Include /opt/coreruleset/crs-setup.conf  
Include /opt/coreruleset/rules/*.conf
```

- Add ModSecurity configuration to the virtual host
`sudo nano /etc/nginx/conf.d/default.conf`
```
server {
# Enable ModSecurity 
modsecurity on; 
modsecurity_rules_file /etc/nginx/modsec/main.conf;
}
```

### 4. ModSecurity with OWASP rules

`cd /opt/coreruleset/rules/`

- Copy and rename the example rules file
`sudo cp RESPONSE-999-EXCLUSION-RULES-AFTER-CRS.conf.example RESPONSE-999-EXCLUSION-RULES-AFTER-CRS.conf`

