<?php

abstract class PageStatic extends Vue {


    public function afficher() {
        $this->partieSpecifique();
    }

    public abstract function partieSpecifique() ;


}
