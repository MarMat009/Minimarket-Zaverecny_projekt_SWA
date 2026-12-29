<a name="top"></a>
# E-shop (PHP + MySQL)

A simple e-commerce project built with PHP and MySQL. The project serves as a demonstration of working with the backend, the database, and basic administration.

Jednoduchý e-shop vytvořený v PHP s využitím MySQL databáze. Projekt slouží jako ukázka práce s backendem, databází a základní administrací.

---

## Language / Jazyk

[English](#english) | [Čeština](#czech)

---
<a name="english"></a>
## English

### Features

* Product listing by categories
* Shopping cart (add, remove, quantity update)
* Order creation
* Order storage in database
* Admin panel for managing:
  * products
  * categories
  * orders

---

### Technologies

* PHP (procedural + PDO)
* MySQL
* HTML / CSS
* Session (shopping cart)

---

### Installation
1. Clone the repository:
   
* `git clone <url>`
  
2. Run SQL scripts:

* `sql/create_database.sql` (creates the `zaverecny_projekt` database)
* `sql/insert_data.sql`

3. Configure database connection in:
```
/includes/db_connect.php
```
4. Run project on local server (e.g. XAMPP)

---

### Security

* Uses prepared statements (SQL injection protection)
* Basic input validation
* Admin panel is not password protected (recommended to add)

---

### Notes

* Images in `/uploads` are for demonstration purposes only
* Project is intended as a school / portfolio project

[⬆ back to top](#top)


<a name="czech"></a>
## Česky

### Funkce

* Výpis produktů podle kategorií
* Nákupní košík (přidávání, odebírání, úprava množství)
* Vytvoření objednávky
* Ukládání objednávek do databáze
* Admin panel pro správu:
  * produktů
  * kategorií
  * objednávek

---

### Použité technologie

* PHP (procedurální + PDO)
* MySQL
* HTML / CSS
* Session (pro košík)

---

### Instalace

1. Naklonuj repozitář:
   
* `git clone <url>`

2. Spusť SQL skripty:

* `sql/create_database.sql` (vytvoří databázi `zaverecny_projekt`)
* `sql/insert_data.sql`

3. Nastav připojení k databázi v:

```
/includes/db_connect.php
```

4. Spusť projekt na lokálním serveru (např. XAMPP)

---

### Bezpečnost

* Projekt používá prepared statements (ochrana proti SQL injection)
* Základní validace vstupů
* Admin panel není zabezpečen přihlášením (doporučeno doplnit)

---

### Poznámky

* Obrázky ve složce `/uploads` slouží pouze pro demonstrační účely
* Projekt je určen primárně jako školní / ukázkový

[⬆ zpět nahoru](#top)
