<?php

class Vertebrates{
    public function __construct(){
        $this->vertebrati();
    }

    protected function vertebrati() {
        echo "in questo gruppo abbiamo tutti una spina dorsale! \n";
    }
}

class Warmblooded extends vertebrates{
    public function __construct(){
        parent::__construct();
        $this->SangueCaldo();
        
    }
    protected function SangueCaldo(){
        echo "in questo gruppo abbiamo tutti il sangue caliente!! \n";
    }
}

class Coldblooded extends vertebrates{
    public function __construct(){
        parent::__construct();
        $this->SangueFreddo();
    }
    protected function SangueFreddo(){
        echo "in questo gruppo abbiamo manteniamo tutti una certa calma perche abbiamo il sangue freddo. ahah ahah ahah \n";
    }
}

class Mammals extends Warmblooded{
    public function __construct(){
        parent::__construct();
        $this->mammiferi();
    }

    protected function mammiferi(){
        echo "siamo pelosi, abbiamo 4 arti, produciamo latte e andiamo in gestazione, che vita \n";
    }
}


class Birds extends Warmblooded{
    public function __construct(){
        parent::__construct();
        $this->Uccelli();
    }

    protected function Uccelli(){
        echo "siamo pennuti, anche se abbiamo 4 arti 2 ci fanno volare e facciamo sempre casino quando parliamo, tutti ci adorano! \n";
    }
}


class Fish extends Coldblooded{
    public function __construct(){
        parent::__construct();
        $this->pesci();
    }

    protected function pesci(){
        echo "La gente ci mangia anche crudi e gli piacciamo un sacco! \n";
    }
}

class Reptiles extends Coldblooded{
    public function __construct(){
        parent::__construct();
        $this->rettili();
    }

    protected function rettili(){
        echo "ave a te oh Voldemort...e orochimaru \n";
    }
}

class Amphipians extends Coldblooded{
    public function __construct(){
        parent::__construct();
        $this->anfibi();
    }

    protected function anfibi(){
        echo "se ci date un bacio succede una cosa bella... \n";
    }
}

$corvo = new Birds();