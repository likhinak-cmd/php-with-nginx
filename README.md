# Three tier php application

To run PHP with Nginx and a database (MySQL), the standard approach is using Docker Compose to manage three separate containers that communicate with each other.

## Project Folder Structure 

php-with-nginx/

├── docker-compose.yml

├── Dockerfile

├── nginx/

│   └── default.conf

└── src/

    └── index.php




## How to Run It

1. Open your terminal inside the php-with-nginx/ directory.
2. Build and start the containers in the background:

        docker compose up -d --build

3. Open your browser and visit http://<ipaddress>:8080.
4. To stop the containers later, run

        docker compose down

