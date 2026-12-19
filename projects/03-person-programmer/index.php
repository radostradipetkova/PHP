<?php

class Person {
    protected $first_name;
    protected $last_name;

    public function __construct($first_name, $last_name) {
        $this->first_name = $first_name;
        $this->last_name = $last_name;
    }

    public function show_person() {
        echo "Hello!<br>";
        echo "My name is " . $this->first_name
            . " " . $this->last_name . "!<br>";
    }
}

class Programmer extends Person {
    private $langs = array("Lisp", "Java");

    public function set_lang($lang) {
        $this->langs[] = $lang;

        echo "I know also " . $lang . ".<br>";
        print_r($this->langs);
    }
}

$p = new Programmer("Ivan", "Ivanov");

$p->show_person();
$p->set_lang("PHP");

?>
