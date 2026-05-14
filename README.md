# E-shop (PHP + MySQL)

Jednoduchý e-shop vytvořený v PHP s využitím MySQL databáze. Projekt slouží jako ukázka práce s backendem, databází a základní administrací.

---

## Funkce

* Výpis produktů podle kategorií
* Nákupní košík (přidávání, odebírání, úprava množství)
* Vytvoření objednávky
* Ukládání objednávek do databáze
* Admin panel pro správu:
  * produktů
  * kategorií
  * objednávek

---

## Použité technologie

* PHP (procedurální + PDO)
* MySQL
* HTML / CSS
* Session (pro košík)

---

##  Instalace

1. Naklonuj repozitář:

```
git clone <url>
```

2. Vytvoř databázi v MySQL

3. Spusť SQL skripty:

* `sql/create_database.sql`
* `sql/insert_data.sql`

4. Nastav připojení k databázi v:

```
/includes/db_connect.php
```

5. Spusť projekt na lokálním serveru (např. XAMPP)

---

## Bezpečnost

* Projekt používá prepared statements (ochrana proti SQL injection)
* Základní validace vstupů
* Admin panel není zabezpečen přihlášením (doporučeno doplnit)

---

## Poznámky

* Obrázky ve složce `/uploads` slouží pouze pro demonstrační účely
* Projekt je určen primárně jako školní / ukázkový
