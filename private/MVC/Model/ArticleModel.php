<?php


use classes\ORM;


/**
 * @property int $_id
 * @property string $_date Article date
 * @property string $_title Article title
 * @property string $_text Article text
 * @property int $_type_id Article type id
 * @property int $_category_id Article category id
 * @property bool $_is_deleted Soft deletion
 * @property string $_created_id DB added date
 **/
class ArticleModel extends BaseModel
{
    const TABLE_NAME = 'article';

    const DATE_FIELD = 'date';
    const TITLE_FIELD = 'title';
    const TEXT_FIELD = 'text';
    const TYPE_ID_FIELD = 'type_id';
    const CATEGORY_ID_FIELD = 'category_id';

    const DB_SETTINGS = [
        'field_types' => [
            self::ID_FIELD => 'int UNSIGNED NOT NULL AUTO_INCREMENT',
            self::DATE_FIELD => 'timestamp NULL DEFAULT NULL',
            self::TITLE_FIELD => 'varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL',
            self::TEXT_FIELD => 'text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL',
            self::TYPE_ID_FIELD => 'smallint UNSIGNED NULL DEFAULT NULL',
            self::CATEGORY_ID_FIELD => 'smallint UNSIGNED NULL DEFAULT NULL',
            self::IS_DELETED_FIELD => 'tinyint UNSIGNED NULL DEFAULT 0',
            self::CREATED_AT_FIELD => 'timestamp NULL DEFAULT NULL',
        ],
        'indices' => [
            'PRIMARY KEY (`id`) USING BTREE',
        ],
        'options' => 'ENGINE = InnoDB CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci ROW_FORMAT = Dynamic'
    ];

    public ?string $_date = null;
    public ?string $_title = null;
    public ?string $_text = null;
    public ?int $_type_id = null;
    public ?int $_category_id = null;
    public bool $_is_deleted = false;
    public ?string $_created_id = null;
}