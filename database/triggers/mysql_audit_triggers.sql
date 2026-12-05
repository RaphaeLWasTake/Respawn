CREATE TABLE IF NOT EXISTS database_audit_logs (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    table_name VARCHAR(64) NOT NULL,
    operation VARCHAR(10) NOT NULL,
    record_id BIGINT UNSIGNED NOT NULL,
    database_actor VARCHAR(288) NOT NULL,
    old_values JSON NULL,
    new_values JSON NULL,
    changed_at TIMESTAMP(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    INDEX database_audit_logs_table_record_idx (table_name, record_id),
    INDEX database_audit_logs_changed_at_idx (changed_at)
) ENGINE=InnoDB;

DROP TRIGGER IF EXISTS audit_users_after_insert;
DROP TRIGGER IF EXISTS audit_users_after_update;
DROP TRIGGER IF EXISTS audit_users_after_delete;
DROP TRIGGER IF EXISTS audit_games_after_insert;
DROP TRIGGER IF EXISTS audit_games_after_update;
DROP TRIGGER IF EXISTS audit_games_after_delete;
DROP TRIGGER IF EXISTS audit_game_packages_after_insert;
DROP TRIGGER IF EXISTS audit_game_packages_after_update;
DROP TRIGGER IF EXISTS audit_game_packages_after_delete;
DROP TRIGGER IF EXISTS audit_orders_after_insert;
DROP TRIGGER IF EXISTS audit_orders_after_update;
DROP TRIGGER IF EXISTS audit_orders_after_delete;
DROP TRIGGER IF EXISTS audit_support_tickets_after_insert;
DROP TRIGGER IF EXISTS audit_support_tickets_after_update;
DROP TRIGGER IF EXISTS audit_support_tickets_after_delete;

DELIMITER $$

CREATE TRIGGER audit_users_after_insert
AFTER INSERT ON users
FOR EACH ROW
BEGIN
    INSERT INTO database_audit_logs (table_name, operation, record_id, database_actor, new_values)
    VALUES ('users', 'INSERT', NEW.id, CURRENT_USER(), JSON_OBJECT(
        'name', NEW.name,
        'username', NEW.username,
        'email', NEW.email,
        'role', NEW.role
    ));
END$$

CREATE TRIGGER audit_users_after_update
AFTER UPDATE ON users
FOR EACH ROW
BEGIN
    INSERT INTO database_audit_logs (table_name, operation, record_id, database_actor, old_values, new_values)
    VALUES ('users', 'UPDATE', NEW.id, CURRENT_USER(),
        JSON_OBJECT('name', OLD.name, 'username', OLD.username, 'email', OLD.email, 'role', OLD.role),
        JSON_OBJECT('name', NEW.name, 'username', NEW.username, 'email', NEW.email, 'role', NEW.role)
    );
END$$

CREATE TRIGGER audit_users_after_delete
AFTER DELETE ON users
FOR EACH ROW
BEGIN
    INSERT INTO database_audit_logs (table_name, operation, record_id, database_actor, old_values)
    VALUES ('users', 'DELETE', OLD.id, CURRENT_USER(), JSON_OBJECT(
        'name', OLD.name,
        'username', OLD.username,
        'email', OLD.email,
        'role', OLD.role
    ));
END$$

CREATE TRIGGER audit_games_after_insert
AFTER INSERT ON games
FOR EACH ROW
BEGIN
    INSERT INTO database_audit_logs (table_name, operation, record_id, database_actor, new_values)
    VALUES ('games', 'INSERT', NEW.id, CURRENT_USER(), JSON_OBJECT(
        'slug', NEW.slug,
        'name', NEW.name,
        'active', NEW.active
    ));
END$$

CREATE TRIGGER audit_games_after_update
AFTER UPDATE ON games
FOR EACH ROW
BEGIN
    INSERT INTO database_audit_logs (table_name, operation, record_id, database_actor, old_values, new_values)
    VALUES ('games', 'UPDATE', NEW.id, CURRENT_USER(),
        JSON_OBJECT('slug', OLD.slug, 'name', OLD.name, 'active', OLD.active),
        JSON_OBJECT('slug', NEW.slug, 'name', NEW.name, 'active', NEW.active)
    );
END$$

CREATE TRIGGER audit_games_after_delete
AFTER DELETE ON games
FOR EACH ROW
BEGIN
    INSERT INTO database_audit_logs (table_name, operation, record_id, database_actor, old_values)
    VALUES ('games', 'DELETE', OLD.id, CURRENT_USER(), JSON_OBJECT(
        'slug', OLD.slug,
        'name', OLD.name,
        'active', OLD.active
    ));
END$$

CREATE TRIGGER audit_game_packages_after_insert
AFTER INSERT ON game_packages
FOR EACH ROW
BEGIN
    INSERT INTO database_audit_logs (table_name, operation, record_id, database_actor, new_values)
    VALUES ('game_packages', 'INSERT', NEW.id, CURRENT_USER(), JSON_OBJECT(
        'game_id', NEW.game_id,
        'name', NEW.name,
        'amount', NEW.amount,
        'price', NEW.price,
        'stock', NEW.stock
    ));
END$$

CREATE TRIGGER audit_game_packages_after_update
AFTER UPDATE ON game_packages
FOR EACH ROW
BEGIN
    INSERT INTO database_audit_logs (table_name, operation, record_id, database_actor, old_values, new_values)
    VALUES ('game_packages', 'UPDATE', NEW.id, CURRENT_USER(),
        JSON_OBJECT('game_id', OLD.game_id, 'name', OLD.name, 'amount', OLD.amount, 'price', OLD.price, 'stock', OLD.stock),
        JSON_OBJECT('game_id', NEW.game_id, 'name', NEW.name, 'amount', NEW.amount, 'price', NEW.price, 'stock', NEW.stock)
    );
END$$

CREATE TRIGGER audit_game_packages_after_delete
AFTER DELETE ON game_packages
FOR EACH ROW
BEGIN
    INSERT INTO database_audit_logs (table_name, operation, record_id, database_actor, old_values)
    VALUES ('game_packages', 'DELETE', OLD.id, CURRENT_USER(), JSON_OBJECT(
        'game_id', OLD.game_id,
        'name', OLD.name,
        'amount', OLD.amount,
        'price', OLD.price,
        'stock', OLD.stock
    ));
END$$

CREATE TRIGGER audit_orders_after_insert
AFTER INSERT ON orders
FOR EACH ROW
BEGIN
    INSERT INTO database_audit_logs (table_name, operation, record_id, database_actor, new_values)
    VALUES ('orders', 'INSERT', NEW.id, CURRENT_USER(), JSON_OBJECT(
        'user_id', NEW.user_id,
        'game', NEW.game,
        'package', NEW.package,
        'amount', NEW.amount,
        'payment_method', NEW.payment_method,
        'status', NEW.status,
        'stock_reserved', NEW.stock_reserved
    ));
END$$

CREATE TRIGGER audit_orders_after_update
AFTER UPDATE ON orders
FOR EACH ROW
BEGIN
    INSERT INTO database_audit_logs (table_name, operation, record_id, database_actor, old_values, new_values)
    VALUES ('orders', 'UPDATE', NEW.id, CURRENT_USER(),
        JSON_OBJECT('user_id', OLD.user_id, 'game', OLD.game, 'package', OLD.package, 'amount', OLD.amount,
            'payment_method', OLD.payment_method, 'status', OLD.status, 'stock_reserved', OLD.stock_reserved),
        JSON_OBJECT('user_id', NEW.user_id, 'game', NEW.game, 'package', NEW.package, 'amount', NEW.amount,
            'payment_method', NEW.payment_method, 'status', NEW.status, 'stock_reserved', NEW.stock_reserved)
    );
END$$

CREATE TRIGGER audit_orders_after_delete
AFTER DELETE ON orders
FOR EACH ROW
BEGIN
    INSERT INTO database_audit_logs (table_name, operation, record_id, database_actor, old_values)
    VALUES ('orders', 'DELETE', OLD.id, CURRENT_USER(), JSON_OBJECT(
        'user_id', OLD.user_id,
        'game', OLD.game,
        'package', OLD.package,
        'amount', OLD.amount,
        'payment_method', OLD.payment_method,
        'status', OLD.status,
        'stock_reserved', OLD.stock_reserved
    ));
END$$

CREATE TRIGGER audit_support_tickets_after_insert
AFTER INSERT ON support_tickets
FOR EACH ROW
BEGIN
    INSERT INTO database_audit_logs (table_name, operation, record_id, database_actor, new_values)
    VALUES ('support_tickets', 'INSERT', NEW.id, CURRENT_USER(), JSON_OBJECT(
        'user_id', NEW.user_id,
        'status', NEW.status
    ));
END$$

CREATE TRIGGER audit_support_tickets_after_update
AFTER UPDATE ON support_tickets
FOR EACH ROW
BEGIN
    INSERT INTO database_audit_logs (table_name, operation, record_id, database_actor, old_values, new_values)
    VALUES ('support_tickets', 'UPDATE', NEW.id, CURRENT_USER(),
        JSON_OBJECT('user_id', OLD.user_id, 'status', OLD.status),
        JSON_OBJECT('user_id', NEW.user_id, 'status', NEW.status)
    );
END$$

CREATE TRIGGER audit_support_tickets_after_delete
AFTER DELETE ON support_tickets
FOR EACH ROW
BEGIN
    INSERT INTO database_audit_logs (table_name, operation, record_id, database_actor, old_values)
    VALUES ('support_tickets', 'DELETE', OLD.id, CURRENT_USER(), JSON_OBJECT(
        'user_id', OLD.user_id,
        'status', OLD.status
    ));
END$$

DELIMITER ;