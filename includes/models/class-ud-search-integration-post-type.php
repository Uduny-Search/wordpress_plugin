<?php

/**
 * Class Udsi_Post_Type
 *
 * Handles the Dynamic Post Type creating, saving, updating and deleting from db
 */

class Udsi_Post_Type extends Udsi_ObjectModel
{

  public string $primary_key = 'id';
  public string $searchable = 'post_type';

  public string $table = 'udsi_post_types';

  public array $fields = [
    'id',
    'source_type',
    'post_type',
    'post_type_label',
    'taxonomies',
    'taxonomy_category',
    'taxonomy_tag'
  ];

  public array $fillable = [
    'source_type',
    'post_type',
    'post_type_label',
    'taxonomies',
    'taxonomy_category',
    'taxonomy_tag'
  ];

  public int $id = 0;
  public ?string $source_type = 'post';
  public ?string $post_type = '';
  public ?string $post_type_label = '';
  public ?string $taxonomies = '';
  public ?string $taxonomy_category = '';
  public ?string $taxonomy_tag = '';
  
  public static function get_all_dynamic()
  {
    $instance = new self();
    return $instance->getBySimpleQuery(null, ['orderby' => 'id DESC']);
  }

}
