<?php

namespace GBO\Wordpress\Plugins\MPT\Model;

use GBO\Wordpress\Plugins\MPT\Service\DbManager;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class ExampleItem
{
    public ?int $id = null;
    public string $title = '';
    public string $author = '';
    public string $status = '';
    public string $updatedAt = '';

    public static function table(): string
    {
        global $wpdb;
        return $wpdb->prefix . DbManager::TABLE_NAME;
    }

    public static function fromArray(array $row): self
    {
        $item = new self();
        $item->id        = (int) ($row['id'] ?? 0);
        $item->title     = (string) ($row['title'] ?? '');
        $item->author    = (string) ($row['author'] ?? '');
        $item->status    = (string) ($row['status'] ?? '');
        $item->updatedAt = (string) ($row['updated_at'] ?? '');
        return $item;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'author' => $this->author,
            'status' => $this->status,
            'updated_at' => $this->updatedAt,
        ];
    }
}
