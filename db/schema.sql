CREATE TABLE users (
    id SERIAL PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'customer'
        CHECK (role IN ('customer', 'admin')),
    created_at TIMESTAMP NOT NULL DEFAULT now()
);

CREATE TABLE categories (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE products (
    id SERIAL PRIMARY KEY,
    category_id INT NOT NULL REFERENCES categories(id),
    name VARCHAR(200) NOT NULL,
    description TEXT NOT NULL DEFAULT '',
    price NUMERIC(10,2) NOT NULL CHECK (price >= 0),
    stock INT NOT NULL DEFAULT 0 CHECK (stock >= 0),
    image_url VARCHAR(500),
    material VARCHAR(100),
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMP NOT NULL DEFAULT now()
);

CREATE INDEX idx_products_category ON products(category_id);
CREATE INDEX idx_products_price ON products(price);

CREATE TABLE cart_items (
    user_id INT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    product_id INT NOT NULL REFERENCES products(id) ON DELETE CASCADE,
    quantity INT NOT NULL CHECK (quantity > 0),
    PRIMARY KEY (user_id, product_id)
);

CREATE TABLE favorites (
    user_id INT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    product_id INT NOT NULL REFERENCES products(id) ON DELETE CASCADE,
    PRIMARY KEY (user_id, product_id)
);

CREATE TABLE orders (
    id SERIAL PRIMARY KEY,
    user_id INT NOT NULL REFERENCES users(id),
    status VARCHAR(20) NOT NULL DEFAULT 'new'
        CHECK (status IN ('new', 'paid', 'shipped', 'done', 'cancelled')),
    total NUMERIC(10,2) NOT NULL CHECK (total >= 0),
    delivery_method VARCHAR(20) NOT NULL
        CHECK (delivery_method IN ('post', 'avito', 'cdek')),
    address VARCHAR(500) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT now()
);

CREATE INDEX idx_orders_user ON orders(user_id);
CREATE INDEX idx_orders_status ON orders(status);

CREATE TABLE order_items (
    order_id INT NOT NULL REFERENCES orders(id) ON DELETE CASCADE,
    product_id INT NOT NULL REFERENCES products(id),
    quantity INT NOT NULL CHECK (quantity > 0),
    price_at_purchase NUMERIC(10,2) NOT NULL CHECK (price_at_purchase >= 0),
    PRIMARY KEY (order_id, product_id)
);

CREATE TABLE order_status_history (
    id SERIAL PRIMARY KEY,
    order_id INT NOT NULL REFERENCES orders(id) ON DELETE CASCADE,
    old_status VARCHAR(20),
    new_status VARCHAR(20) NOT NULL,
    changed_at TIMESTAMP NOT NULL DEFAULT now()
);

-- Представление каталога активных товаров

CREATE VIEW v_catalog AS
SELECT
    p.id,
    p.category_id,
    c.name AS category_name,
    c.slug AS category_slug,
    p.name,
    p.description,
    p.price,
    p.stock,
    p.image_url,
    p.material,
    p.is_active,
    p.created_at
FROM products p
JOIN categories c ON c.id = p.category_id
WHERE p.is_active;

-- Представление корзины с информацией о товарах

CREATE VIEW v_cart_lines AS
SELECT
    ci.user_id,
    p.id AS product_id,
    p.name,
    p.image_url,
    p.price,
    p.stock,
    p.is_active,
    ci.quantity,
    (p.price * ci.quantity) AS line_total
FROM cart_items ci
JOIN products p ON p.id = ci.product_id;

-- Функция для сохранения истории изменения статусов заказов

CREATE FUNCTION log_order_status() RETURNS trigger AS $$
BEGIN
    IF TG_OP = 'INSERT' THEN
        INSERT INTO order_status_history(order_id, old_status, new_status)
        VALUES (NEW.id, NULL, NEW.status);

    ELSIF NEW.status IS DISTINCT FROM OLD.status THEN
        INSERT INTO order_status_history(order_id, old_status, new_status)
        VALUES (NEW.id, OLD.status, NEW.status);

        IF NEW.status = 'cancelled' THEN
            UPDATE products p
            SET stock = p.stock + oi.quantity
            FROM order_items oi
            WHERE oi.order_id = NEW.id
              AND oi.product_id = p.id;
        END IF;
    END IF;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_orders_status
AFTER INSERT OR UPDATE OF status ON orders
FOR EACH ROW
EXECUTE FUNCTION log_order_status();

-- Функция отчета о продажах по категориям за период

CREATE FUNCTION sales_by_category(date_from DATE, date_to DATE)
RETURNS TABLE(category_name VARCHAR, items_sold BIGINT, revenue NUMERIC) AS $$
    SELECT c.name, COALESCE(SUM(oi.quantity), 0)::BIGINT,
           COALESCE(SUM(oi.quantity * oi.price_at_purchase), 0)
    FROM categories c
    LEFT JOIN products p ON p.category_id = c.id
    LEFT JOIN (order_items oi
               JOIN orders o ON o.id = oi.order_id
                            AND o.status <> 'cancelled'
                            AND o.created_at >= date_from
                            AND o.created_at <  date_to + 1)
           ON oi.product_id = p.id
    GROUP BY c.id, c.name
    ORDER BY 3 DESC, c.name;
$$ LANGUAGE sql STABLE;
