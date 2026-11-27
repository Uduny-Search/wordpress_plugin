<?php

/**
 * Class Udsi_Object
 *
 * Extended by object classes gives the ability to write to db
 */

class Udsi_ObjectModel
{

    public string $primary_key = 'id';
    public string $searchable = '';
    public string $linked_id = '';

    public string $table_prefix;
    public object $wpdb;

    /**
     * Array containing the list of fields
     * @var array
     */
    public array $fields = [];

    /**
     * Array containing the list of fields that are fillable
     * @var array
     */
    public array $fillable = [];

    /**
     * String containing the table name without WP prefix
     * @var string
     */
    public string $table = '';

    //strings containing the datetime fields to set date validity of the object
    public string $valid_from_field = 'valid_from';
    public string $valid_to_field = 'valid_to';


    /**
     * UdWp_ObjectModel constructor.
     * @param int $id
     */
    public function __construct($id = 0)
    {
        // WP Globals
        global $table_prefix, $wpdb;

        $this->table_prefix = $table_prefix;
        $this->table = $table_prefix . $this->table;
        $this->wpdb = $wpdb;
        if ($id == 0) {
            $this->{$this->primary_key} = 0;
        } else {
            $this->{$this->primary_key} = $id;

            //Initialize the data of the object
            $this->initObject();
        }
    }

    /**
     * Initialize the object properties
     */
    public function initObject()
    {
        if ($this->{$this->primary_key} > 0 && $this->table) {
            $sql = 'SELECT * FROM ' . $this->table . ' WHERE  ' . $this->primary_key . ' = ' . $this->{$this->primary_key};
            $result = $this->wpdb->get_row($sql);

            //            $logger = new udLogger();
            //            $logger->addMessage('OBJECTMODEL INIT RESULT: ' . print_r($result, true));
            if (!empty($result)) {
                foreach ($this->fillable as $field) {
                    if (property_exists($result, $field)) {
                        $this->{$field} = $result->{$field};
                    }
                }
            }
        }
    }

    /**
     * @param int $duplicate
     * @return bool|false|int
     */
    public function insert($duplicate = 0)
    {
        //If the object is defined and is not requested a duplication/clone switch to update
        if ($this->{$this->primary_key} > 0 && $duplicate == 0) return $this->update();

        $wpdb = $this->wpdb;
        $insertData = [];

        //Build the Insert Data Array
        foreach ($this->fields as $index => $field) {
            //Skip the primary auto increment key
            if ($index != $this->primary_key) {
                if (isset($this->{$field})) {
                    $insertData[$field] = $this->{$field};
                } else {
                    $insertData[$field] = null;
                }
            }
        }
        //Execute the Sql Insert Statement
        $result = $wpdb->insert($this->table, $insertData);
        $this->{$this->primary_key} = $wpdb->insert_id;

        return $result;
    }

    /**
     * @return bool|false|int
     */
    public function update()
    {
        //If the object is not defined abort update
        if ($this->{$this->primary_key} == 0) return 'no object set';

        $wpdb = $this->wpdb;
        $updateData = [];

        //Build the Update Data Array
        foreach ($this->fields as $index => $field) {
            $updateData[$field] = $this->{$field};
        }

        return $wpdb->update($this->table, $updateData, [$this->primary_key => $this->{$this->primary_key}]);
    }

    /**
     * Deletes the object from db
     * @return bool|false|int
     */
    public function delete()
    {
        //If the product is not defined abort update
        if ($this->{$this->primary_key} == 0) return false;

        $wpdb = $this->wpdb;

        return $wpdb->delete($this->table, [$this->primary_key => $this->{$this->primary_key}]);
    }

    /**
     * @param $id
     * @param string $linked_id
     * @return bool|int
     */
    public function deleteByLinkedId($wp_id, $linked_id = '')
    {
        //If some of the required vars are not defined exit with false
        if ($wp_id == 0 || ($this->linked_id == '' && $linked_id == '')) return false;

        if ($linked_id == '') {
            $linked_id = $this->linked_id;
        }
        if ($linked_id == '') {
            return false;
        }

        $wpdb = $this->wpdb;

        $result = $wpdb->query($wpdb->prepare("DELETE FROM " . $this->table . " WHERE " . $linked_id . " = " . $wp_id));
        return $result;
    }

    public function getByLinkedId($wp_id, $linked_id = '')
    {
        //If some of the required vars are not defined exit with false
        if ($wp_id == 0 || ($this->linked_id == '' && $linked_id == '')) return false;

        if ($linked_id == '') {
            $linked_id = $this->linked_id;
        }

        $wpdb = $this->wpdb;

        $result = $wpdb->get_results("SELECT * FROM " . $this->table . " WHERE " . $linked_id . " = " . $wp_id);

        return $result;
    }

    /**
     * @param $time
     * @return false|string
     */
    private function time_to_date($time)
    {
        return gmdate('Y-m-d H:i:s', $time);
    }

    /**
     * @return false|string
     */
    private function now()
    {
        return self::time_to_date(time());
    }

    /**
     * @param $date
     * @return false|int
     */
    private function date_to_time($date)
    {
        return strtotime($date . ' GMT');
    }

    /**
     * Gets all the rows using the $searchable field
     *
     * The $needle is what to search
     *
     * $searchable can be a string containing one field name or an array with this structure
     * If it is an array the needle will be ignored and the method will look for the value
     *
     * $searchable = [
     *      [
     *          'field_name' => 'the table field name where to search',
     *          'operator' => '=' or 'LIKE' or '<' or any SQL operator,
     *          'value' => 'the value to look for', if you want to specify a field or a SQL command use %%%
     *          'concatenate' => 'OR' or 'AND', will set the logical operator for the next check
     *      ],
     *      [
     *          ...
     *      ],
     *
     *      In case you need you can add also Offset and Limit and Order
     *      'offset' => 40,
     *      'limit'  => 20,
     *      'orderby'  => 'fieldname DESC',
     * ];
     *
     * @param $needle
     * @param null $searchable
     * @param int $onlycount
     * @return array|object|null|int
     */

    public function getBySimpleQuery($needle, $searchable = null, $onlycount = 0)
    {
        if ($searchable == null) {
            $searchable = $this->searchable;
        }

        $sql = 'SELECT * FROM ' . $this->table;


        if (is_array($searchable)) {
            $c = 0;
            $additional = 0;
            if (isset($searchable['limit']) && $searchable['limit'] != '') {
                $additional++;
            }

            if (isset($searchable['offset']) && $searchable['offset'] !== '') {
                $additional++;
            }

            if (isset($searchable['orderby']) && $searchable['orderby'] !== '') {
                $additional++;
            }

            $counter = 0;
            foreach ($searchable as $search_params) {
                if (isset($search_params['field_name'])) {
                    $counter++; // first where
                    if ($counter == 1) {
                        //add where
                        $sql .= ' WHERE ';
                    }

                    $sql .= $search_params['field_name'];
                    if (isset($search_params['operator'])) {
                        $sql .= ' ' . $search_params['operator'] . ' ';
                    } else {
                        $sql .= ' = ';
                    }
                    if (strpos($search_params['value'], "%%%") === 0) {
                        $sql .= str_replace('%%%', '', $search_params['value']);
                    } else {
                        $sql .= '"' . $search_params['value'] . '"';
                    }

                    $c++;

                    if ($c < (count($searchable) - $additional)) {
                        if ( $search_params['concatenate'] && 
                        ($search_params['concatenate'] == 'AND' || $search_params['concatenate'] == 'OR')) {
                            $sql .= ' ' . $search_params['concatenate'] . ' ';
                        } else {
                            $sql .= ' AND ';
                        }
                        
                    }
                }
            }
        } else {
            $sql = 'SELECT * FROM ' . $this->table . ' WHERE  ' . $searchable . ' = "' . $needle . '"';
        }

        if ($onlycount == 1) {
            $result = count($this->wpdb->get_results($sql));
            return $result;
        }

        if (isset($searchable['orderby']) && $searchable['orderby'] != '') {
            $sql .= ' ORDER BY ' . $searchable['orderby'];
        }

        if (isset($searchable['limit']) && $searchable['limit'] != '') {
            $sql .= ' LIMIT ' . $searchable['limit'];
        }

        if (isset($searchable['offset']) && $searchable['offset'] != '') {
            $sql .= ' OFFSET ' . $searchable['offset'];
        }
        $result = $this->wpdb->get_results($sql);

        //If the object found is only one automatically initialize it filling the properties
        if (count($result) == 1) {
            $this->{$this->primary_key} = $result[0]->{$this->primary_key};
            $this->initObject();
        } else {
            $this->{$this->primary_key} = 0;
        }

        return $result;
    }

    /**
     * Counts all the records in the table and should give back an int
     * 
     *  @return int|float|string|false  */
    public function count()
    {
        $sql = 'SELECT count(' . $this->primary_key . ') as total FROM ' . $this->table;
        $result = $this->wpdb->get_row($sql)->total;

        if (is_numeric($result) && (int) $result >= 0) {
            return $result;
        } else {
            return false;
        }
    }

    /**
     * Check datetime validity comparing a starting datetime and an ending datetime
     * assumes that empty fields are set to '0000-00-00 00:00:00', empty fields will count as always valid
     *  
     * @param mixed $from 
     * @param mixed $to 
     * @return bool 
     */
     public function check_datetime_validity()
    {
        $now = time();

        $date_from = strtotime($this->{$this->valid_from_field});
        $date_to = strtotime($this->{$this->valid_to_field});

        if (($date_from <= $now && $date_to >= $now) ||
            ($this->{$this->valid_from_field} == '0000-00-00 00:00:00' && $this->{$this->valid_to_field} == '0000-00-00 00:00:00')
        ) {
            return true;
        } else {
            return false;
        }
    }

    public function get_all_datetime_valid()
    {
        $sql = 'SELECT * FROM ' . $this->table . ' WHERE ("' . $this->{$this->valid_from_field} . '" <= NOW() AND ' .
               ' "' . $this->{$this->valid_to_field} . '" >= NOW()) OR
               "' . $this->{$this->valid_from_field} . '" <= "0000-00-00 00:00:00" OR
               "' . $this->{$this->valid_to_field} . '" <= "0000-00-00 00:00:00"
                ORDER BY ' . $this->primary_key . ' ASC ';

        $result = $this->wpdb->get_results($sql);

        return $result;

    }

    public function render_pagination( $pagination, $page_url )
    {
        if ($pagination['pages'] > 1) {
            $prev_number = $pagination['current_page'] <= 1 ? 1 : $pagination['current_page'] - 1;
            $next_number = $pagination['current_page'] >= $pagination['pages'] ? $pagination['pages'] : $pagination['current_page'] + 1;
            $html_pagination = '
                        <li>
                            <a href="?page=' . $page_url . '&tab=list&p=' . $prev_number . '">' . __('<< Prev', 'uduny-ai-newsletter') . '</a>
                        </li>
                    ';
            $counter = 0;
            for ($i = 0; $i < $pagination['pages']; $i++) {
                $counter++;
                $active = $counter == $pagination['current_page'] ? 'active' : '';
                $html_pagination .= '
                            <li class="' . $active . '">
                                <a href="?page=' . $page_url . '&tab=list&p=' . $counter . '">' . $counter . '</a>
                            </li> 
                        ';
            }
            $html_pagination .= '
                        <li>
                            <a href="?page=' . $page_url . '&tab=list&p=' . $next_number . '">' . __('Next >>', 'uduny-ai-newsletter') . '</a>
                        </li>
                    ';
        } else {
            $html_pagination = '
                <li class="udai-disabled">
                    <a href="#" class="udai-disabled">' . __('<< Prev', 'uduny-ai-newsletter') . '</a>
                </li>
            ';
            $counter = 0;
            for ($i = 0; $i < $pagination['pages']; $i++) {
                $counter++;
                $active = $counter == $pagination['current_page'] ? 'active' : '';
                $html_pagination .= '
                            <li class="' . $active . '">
                                <a href="#">' . $counter . '</a>
                            </li> 
                        ';
            }
            $html_pagination .= '
                        <li class="udai-disabled">
                            <a href="#" class="udai-disabled">' . __('Next >>', 'uduny-ai-newsletter') . '</a>
                        </li>
                    ';
        }

        return $html_pagination;
    }
}
