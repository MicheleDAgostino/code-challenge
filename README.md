# Code Challenge - Workshop Hub 🚀

Questo progetto è una piattaforma per la gestione di workshop aziendali.

## 🛠 Tech Stack
- **Backend**: [Laravel 13.x](https://laravel.com/) (PHP 8.3+)
- **Frontend**: [Vue.js 3](https://vuejs.org/) con [Inertia.js](https://inertiajs.com/)
- **Real-time**: [Laravel Reverb](https://reverb.laravel.com/) (WebSockets)
- **Styling**: [Tailwind CSS 3.x](https://tailwindcss.com/) (Tema personalizzato Slate/Indigo)
- **Database**: [MariaDB](https://mariadb.org/)
- **Environment**: [Docker](https://www.docker.com/) & [Docker Compose](https://docs.docker.com/compose/)

## 🐳 Installazione con Docker (Consigliata)

Il metodo più rapido per avviare il progetto è utilizzare Docker Compose, che configura automaticamente tutti i servizi necessari.

1.  **Avvia i container**:
    ```bash
    docker-compose up -d
    ```
    *I servizi saranno pronti dopo qualche istante (Nginx, PHP, MariaDB, Reverb, Node).*

2.  **Setup iniziale del progetto**:
    Il progetto include un comando personalizzato per configurare l'applicazione all'interno del container PHP:
    ```bash
    docker exec -it laravel_php composer setup
    ```
    *Questo comando esegue: installazione dipendenze, generazione chiave, migrazioni, seed e build dei file statici.*

3.  **Popolamento Dati (Seeder)**:
    Se non già eseguito tramite il setup, puoi popolare il database con:
    ```bash
    docker exec -it laravel_php php artisan migrate:fresh --seed
    ```

## 🛠 Installazione Manuale (Locale)

Se preferisci non usare Docker, assicurati di avere **PHP 8.3** e **Node.js 20+** installati.

1.  **Script di setup**:
    ```bash
    composer setup
    ```

2.  **Avvio sviluppo**:
    Il comando integrato avvia server, websockets, logs e vite simultaneamente:
    ```bash
    composer dev
    ```

## 🌐 Accesso ai Servizi

| Servizio | URL / Porta | Note |
| :--- | :--- | :--- |
| **Applicazione Web** | [http://localhost](http://localhost) | Porta 80 via Nginx |
| **phpMyAdmin** | [http://localhost:8081](http://localhost:8081) | Gestione database visiva |
| **Reverb Server** | `ws://localhost:8080` | Server WebSocket per real-time |
| **Vite Dev Server** | `http://localhost:5173` | Server per HMR (Hot Module Replacement) |

## 👥 Account di Test (Seeders)
Usa queste credenziali predefinite per testare i ruoli (password per tutti: `password`):

- **Amministratore**: `admin@example.com`
- **Dipendente**: `employee@example.com`

## ✨ Caratteristiche del Redesign
- **Estetica Premium**: Utilizzo di **Glassmorphism** (card semi-trasparenti) e il font **Outfit** per un look moderno.
- **Real-time UI**: Aggiornamenti istantanei tramite Reverb.
- **Traduzione Totale**: Interfaccia interamente localizzata in **Italiano** (Welcome, Login, Dashboard, Profilo).
- **Gestione Ruoli**: Accesso differenziato tra Admin (gestione) e Studenti (iscrizioni).

---
