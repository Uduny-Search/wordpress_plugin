<?php

/**
 * Class Udsi_Group
 *
 * Handles the Object Order creating, saving, updating and deleting from db
 */

class Udsi_Group extends Udsi_ObjectModel
{

  public string $primary_key = 'id';
  public string $searchable = 'name';

  public string $table = 'udsi_groups';

  public array $fields = [
    'id',
    'name',
    'slug',
    'post_type',
    'post_status',
    'configs',
    'translation_type',
    'translation_lang'
  ];

  public array $fillable = [
    'name',
    'slug',
    'post_type',
    'post_status',
    'configs',
    'translation_type',
    'translation_lang'
  ];

  public int $id = 0;
  public ?string $name = '';
  public ?string $slug = '';
  public ?string $post_type = '';
  public ?string $post_status = '';
  public ?string $configs = '';
  public ?string $translation_type = 'off';
  public ?string $translation_lang = '';

  public static function getGroupBySlug($slug)
  {
    $instance = new self();
		$group = $instance->getBySimpleQuery($slug, 'slug');
    if($group){
      return $group[0];
    }
    return false;
  }

}
