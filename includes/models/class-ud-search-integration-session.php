<?php

/**
 * Class Udsi_Session
 *
 * Handles the Object Order creating, saving, updating and deleting from db
 */

class Udsi_Session extends Udsi_ObjectModel
{

    public string $primary_key = 'id';
    public string $searchable = 'wp_session';

    public string $table = 'udsi_sessions';

    public array $fields = [
        'id',
        'wp_session',
        'search_session',
    ];

    public array $fillable = [
        'name',
        'wp_session',
        'search_session',
    ];

    public int $id = 0;
    public ?string $wp_session = '';
    public ?string $search_session = '';

    public static function checkSessionExistByWPSession()
    {
        $instance = new self();
        $session = $instance->getBySimpleQuery(session_id(), 'wp_session');
        if ($session) {
            return $session[0];
        }
        return false;
    }

    public static function updateOrCreateSession($search_session)
    {
        $instance = new self();
        $session = $instance->getBySimpleQuery(session_id(), 'wp_session');
        if($session){
            $session_id = $session[0]->id;
            if($session[0]->search_session != $search_session){
                $session = new self($session_id);
                $session->search_session = $search_session;
                $session->update();
            }
        }else{
            $session = new self();
            $session->wp_session = session_id();
            $session->search_session = $search_session;
            $session->insert();
        }
        return $session;
    }

}
