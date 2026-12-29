use zaverecny_projekt;
INSERT INTO categories (id, name, description) VALUES
(1, 'Elektronika', 'Elektronická zařízení a příslušenství'),
(2, 'Oblečení', 'Pánské a dámské oblečení'),
(3, 'Knihy', 'Knihy různých žánrů');
INSERT INTO products (id, category_id, name, description, price, stock_quantity, image_path) VALUES
(1, 1, 'Smartphone', 'Moderní chytrý telefon', 12000, 15, 'uploads/smartphone.jpg'),
(2, 1, 'Notebook', 'Výkonný notebook', 25000, 8, 'uploads/notebook.jpg'),
(3, 1, 'Sluchátka', 'Bezdrátová sluchátka', 1500, 30, 'uploads/headphones.jpg'),
(4, 1, 'Monitor', '24" LED monitor', 4000, 12, 'uploads/monitor.jpg'),
(5, 2, 'Tričko', 'Bavlněné tričko', 300, 50, 'uploads/tshirt.jpg'),
(6, 2, 'Mikina', 'Teplá mikina', 800, 20, 'uploads/hoodie.jpg'),
(7, 2, 'Džíny', 'Modré džíny', 1200, 25, 'uploads/jeans.jpg'),
(8, 3, 'Detektivka', 'Napínavý detektivní román', 250, 40, 'uploads/detective_book.jpg'),
(9, 3, 'Sci-fi kniha', 'Vědeckofantastický příběh', 300, 35, 'uploads/scifi_book.jpg'),
(10, 3, 'Kuchařka', 'Recepty z celého světa', 450, 18, 'uploads/cookbook.jpg');
INSERT INTO orders (id, order_date, customer_name, customer_email, customer_address, total_price, status) VALUES
(1, '2026-04-01', 'Test User1', 'test1@example.com', 'Testovací 1, 110 00 Praha', 13500, 'prijato'),
(2, '2026-04-02', 'Test User2', 'test2@example.com', 'Testovací 2, 602 00 Brno', 1100, 'dokončeno');
INSERT INTO order_items (id, order_id, product_id, quantity, price_at_purchase) VALUES
(1, 1, 1, 1, 12000),
(2, 1, 3, 1, 1500),
(3, 2, 5, 2, 300),
(4, 2, 8, 2, 250);

select * from products;
select * from orders;