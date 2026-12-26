-- جداول الموقع. ينفّذها الموقع بنفسه عند أول تشغيل (انظر includes/db.php).

CREATE TABLE IF NOT EXISTS users (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    full_name     VARCHAR(100) NOT NULL,
    email         VARCHAR(150) NOT NULL,
    password      VARCHAR(255) NOT NULL,
    phone         VARCHAR(20)  NULL,
    city          VARCHAR(50)  NOT NULL,
    avatar_path   VARCHAR(255) NULL,
    water_drops   INT UNSIGNED NOT NULL DEFAULT 25,
    last_drops_on DATE         NULL,
    created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS campaigns (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id     INT UNSIGNED NULL,
    title       VARCHAR(120) NOT NULL,
    description TEXT         NOT NULL,
    city        VARCHAR(50)  NOT NULL,
    area        VARCHAR(100) NOT NULL,
    starts_on   DATE         NOT NULL,
    lat         DECIMAL(9,6) NOT NULL,
    lng         DECIMAL(9,6) NOT NULL,
    image_path  VARCHAR(255) NULL,
    created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY city (city),
    KEY starts_on (starts_on),
    CONSTRAINT campaigns_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- من سجّل في أي حملة. المفتاح المزدوج يمنع التسجيل مرتين.
CREATE TABLE IF NOT EXISTS volunteers (
    campaign_id INT UNSIGNED NOT NULL,
    user_id     INT UNSIGNED NOT NULL,
    joined_at   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (campaign_id, user_id),
    CONSTRAINT volunteers_campaign FOREIGN KEY (campaign_id) REFERENCES campaigns (id) ON DELETE CASCADE,
    CONSTRAINT volunteers_user     FOREIGN KEY (user_id)     REFERENCES users (id)     ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS nurseries (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name       VARCHAR(100) NOT NULL,
    city       VARCHAR(50)  NOT NULL,
    image_path VARCHAR(255) NULL,
    PRIMARY KEY (id),
    KEY city (city)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- الأشجار المتوفرة في كل مشتل
CREATE TABLE IF NOT EXISTS nursery_trees (
    nursery_id INT UNSIGNED NOT NULL,
    tree_type  VARCHAR(50)  NOT NULL,
    PRIMARY KEY (nursery_id, tree_type),
    CONSTRAINT nursery_trees_nursery FOREIGN KEY (nursery_id) REFERENCES nurseries (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS donations (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id    INT UNSIGNED NOT NULL,
    nursery_id INT UNSIGNED NOT NULL,
    tree_type  VARCHAR(50)  NOT NULL,
    quantity   SMALLINT UNSIGNED NOT NULL DEFAULT 1,
    donated_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT donations_user    FOREIGN KEY (user_id)    REFERENCES users (id)     ON DELETE CASCADE,
    CONSTRAINT donations_nursery FOREIGN KEY (nursery_id) REFERENCES nurseries (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS posts (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id     INT UNSIGNED NOT NULL,
    image_path  VARCHAR(255) NOT NULL,
    description VARCHAR(500) NOT NULL,
    created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY created_at (created_at),
    CONSTRAINT posts_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- كل إعجاب ينقل قطرات ماء من المعجب إلى صاحب المنشور، مرة واحدة لكل منشور
CREATE TABLE IF NOT EXISTS likes (
    post_id  INT UNSIGNED NOT NULL,
    user_id  INT UNSIGNED NOT NULL,
    liked_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (post_id, user_id),
    CONSTRAINT likes_post FOREIGN KEY (post_id) REFERENCES posts (id) ON DELETE CASCADE,
    CONSTRAINT likes_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- يجب أن يبقى هذا آخر جدول: وجوده يخبر الموقع أن الإنشاء اكتمل
CREATE TABLE IF NOT EXISTS comments (
    id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    post_id      INT UNSIGNED NOT NULL,
    user_id      INT UNSIGNED NOT NULL,
    comment      VARCHAR(500) NOT NULL,
    commented_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT comments_post FOREIGN KEY (post_id) REFERENCES posts (id) ON DELETE CASCADE,
    CONSTRAINT comments_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
