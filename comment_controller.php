<?php

//use \Parsedown;

/**
 * Comment_controller class
 *
 * @package munkireport
 * @author AvB
 **/
class Comment_controller extends Module_controller
{
    /**
     * Create a comment
     *
     **/
    public function save()
    {
        $out = array();

        // Sanitize
        $serial_number = post('serial_number');
        $section = post('section');
        $text = post('text');
        $html = $this->ParseMarkdown($text);

        if ($serial_number and $section and $text) {
            if (authorized_for_serial($serial_number)) {
                $comment = Comment_model::updateOrCreate(
                    [
                        'serial_number' => $serial_number,
                        'section' => $section,
                    ],
                    [
                        'text' => $text,
                        'html' => $html,
                        'user' => $_SESSION['user'],
                        'timestamp' => time(),
                    ]
                );
                // Return Parsedown (safeMode) HTML so the UI never paints client marked output
                $out['status'] = 'saved';
                $out['html'] = $html;
            } else {
                $out['status'] = 'error';
                $out['msg'] = 'Not authorized for this serial';
            }
        } else {
            $out['status'] = 'error';
            $out['msg'] = 'Missing data';
        }

        $obj = new View();
        $obj->view('json', array('msg' => $out));
    }

    /**
     * Retrieve data in json format
     *
     **/
    public function retrieve($serial_number = '', $section = '')
    {
        // Defense in depth: Module.php also gates `retrieve`, but keep ACL here
        // if this method is ever called outside the module loader.
        if ($serial_number !== '') {
            require_authorized_serial($serial_number);
        }

        $out = [];
        $where[] = ['comment.serial_number', $serial_number];
        if($section){
            $where[] = ['section', $section];
            $comment = Comment_model::where($where)
                ->filter('groupOnly')
                ->first();
            if ($comment) {
                $out = $comment;
            }
        }else {
            $comment = Comment_model::where($where)
                ->filter('groupOnly')
                ->get();
            if($comment){
               $out = $comment->toArray();
            }
        }

        $obj = new View();
        $obj->view('json', array('msg' => $out));
    }

    /**
     * Update comment
     *
     **/
    public function update()
    {
    }

    /**
     * Delete comment
     *
     **/
    public function delete()
    {
    }

    private function ParseMarkdown($markdown)
    {
        $parsedown = new Parsedown();
        $parsedown->setSafeMode(true);
        return $parsedown->text($markdown);
    }


} // END class Comment_controller
