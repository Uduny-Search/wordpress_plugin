<?php

/**
 * Class Udsi_Config
 *
 * Handles the Object Order creating, saving, updating and deleting from db
 */

class Udsi_Config extends Udsi_ObjectModel
{

  public string $primary_key = 'id';
  // public string $searchable = 'sent';

  public string $table = 'udsi_configs';

  public array $fields = [
    'id',
    'name',
    'value',
  ];

  public array $fillable = [
    'name',
    'value'
  ];

  public int $id = 0;
  public ?string $name = '';
  public ?string $value = '';

  public function save_or_update($name, $value)
  {
    $record = $this->getBySimpleQuery($name, 'name');

    if ($record) {
      $this->id = $record[0]->id;
    }

    $this->name = $name;
    if (is_array($value)) {
      $this->value = serialize($value);
    } else {
      $this->value = $value;
    }

    return $this->insert();
  }

  public function get_options()
  {
    $records = $this->getBySimpleQuery(null, ['orderby' => 'name ASC']);
    $options = [];
    foreach ($records as $record) {
      //not all fields are stored as serialized, so we need to check if the value is serialized
      if (is_serialized($record->value)) {
        $options[$record->name] = unserialize($record->value);
      } else {
        $options[$record->name] = $record->value;
      }
    }
    return $options;
  }

  public static function get_option($name)
  {
    $instance = new self();
    $record = $instance->getBySimpleQuery($name, 'name');
    if ($record) {
      //not all fields are stored as serialized, so we need to check if the value is serialized
      if (is_serialized($record[0]->value)) {
        return unserialize($record[0]->value);
      } else {
        return $record[0]->value;
      }
    }
    return null;
  }
}
