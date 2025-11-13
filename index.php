<?php

class Vertebrate{
    
    public function __construct(){
        return $this->getClassV();
    }

    protected function getClassV(){
        echo "Sono un animale Vertebrato \n";
    }
}

class ColdBlooded extends Vertebrate{

    public function __construct(){
        parent::__construct();
        return $this->getClassCb();
    }

    protected function getClassCb(){
        echo "Sono un animale a Sangue Freddo \n";
    }
}

class Fish extends ColdBlooded{

    public function __construct(){
        parent::__construct();
        return $this->getClassF();
    }

    protected function getClassF(){
        echo "Splash! \n";
    }
}

$magikarp = new Fish();
